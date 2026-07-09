<?php
/**
 * ระบบนับยอดดาวน์โหลดจริง + สถิติการอ่าน สำหรับชุดหนังสือฟิสิกส์พื้นฐาน
 * ไฟล์นี้อยู่ใน shared/ — หนังสือจริงอยู่ที่ ../books/<รหัสเล่ม>/book.pdf|book.epub
 * เก็บสถิติในไฟล์ JSON แบบ flat database (downloads.json ในโฟลเดอร์เดียวกัน)
 */

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

$jsonFile = __DIR__ . '/downloads.json';
$booksDir = __DIR__ . '/../books';

// ชื่อไฟล์ที่ใช้แสดงตอนดาวน์โหลด (id => ชื่อสวย ๆ ไม่มีนามสกุล)
// เพิ่มเล่มใหม่ที่นี่เมื่อเพิ่มหนังสือเล่มใหม่ในเว็บ (ให้ id ตรงกับ shared/books-data.js)
$bookNames = [
    'micro-th'  => 'ฟิสิกส์พื้นฐานสำหรับจุลชีววิทยา',
    'micro-en'  => 'Fundamental-Physics-for-Microbiology-EN',
    'envsci'    => 'ฟิสิกส์พื้นฐานสำหรับวิทยาศาสตร์สิ่งแวดล้อม',
    'homeecon'  => 'ฟิสิกส์พื้นฐานสำหรับคหกรรมศาสตร์',
    'micro-zh'  => 'Fundamental-Physics-for-Microbiology-ZH',
    'ai-python' => 'ปัญญาประดิษฐ์และไพทอนสำหรับฟิสิกส์พื้นฐาน',
];

$defaultData = [
    'micro-th' => 0,
    'micro-en' => 0,
    'envsci' => 0,
    'homeecon' => 0,
    'micro-zh' => 0,
    'ai-python' => 0,
    'total_downloads' => 0,
    'reads' => [], // id => ['opens'=>N, 'completions'=>N]
];

if (!file_exists($jsonFile)) {
    file_put_contents($jsonFile, json_encode($defaultData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

$data = json_decode(file_get_contents($jsonFile), true);
if (!$data) {
    $data = $defaultData;
}
foreach ($defaultData as $k => $v) {
    if (!isset($data[$k])) $data[$k] = $v;
}
if (!isset($data['reads']) || !is_array($data['reads'])) {
    $data['reads'] = [];
}

$action = isset($_GET['action']) ? $_GET['action'] : '';
$id = isset($_GET['id']) ? $_GET['id'] : '';
$fmt = isset($_GET['fmt']) && $_GET['fmt'] === 'epub' ? 'epub' : 'pdf';

// 1. Stats endpoint — คืนยอดดาวน์โหลด + สถิติการอ่านปัจจุบันทั้งหมด
if ($action === 'stats') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

// 2. Download endpoint — เพิ่มยอด แล้วส่งไฟล์ PDF/EPUB จริงกลับไป
if ($action === 'download') {
    if (!isset($bookNames[$id])) {
        http_response_code(400);
        echo "Error: Invalid book id.";
        exit;
    }

    $srcFile = $booksDir . '/' . $id . '/book.' . $fmt;

    if (!file_exists($srcFile)) {
        http_response_code(404);
        echo "Error: File not found on server.";
        exit;
    }

    // นับยอดดาวน์โหลดรวมทุกฟอร์แมตเข้าด้วยกันต่อเล่ม (ไม่แยก pdf/epub)
    $data[$id] = ($data[$id] ?? 0) + 1;
    $data['total_downloads'] = ($data['total_downloads'] ?? 0) + 1;
    file_put_contents($jsonFile, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    while (ob_get_level() > 0) {
        ob_end_clean();
    }

    $fname = $bookNames[$id] . '.' . $fmt;
    $mime = $fmt === 'epub' ? 'application/epub+zip' : 'application/pdf';

    header('Content-Description: File Transfer');
    header('Content-Type: ' . $mime);
    header('Content-Disposition: attachment; filename="book.' . $fmt . '"; filename*=UTF-8\'\'' . rawurlencode($fname));
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($srcFile));

    readfile($srcFile);
    exit;
}

// 3. Read-event endpoint — บันทึกสถิติการเปิดอ่าน/อ่านจบ (จากตัวอ่านแบบพลิกหน้า)
if ($action === 'read_event') {
    $event = isset($_GET['event']) ? $_GET['event'] : '';
    if (!isset($bookNames[$id]) || !in_array($event, ['open', 'complete'], true)) {
        http_response_code(400);
        echo "Error: Invalid read_event parameters.";
        exit;
    }
    if (!isset($data['reads'][$id])) {
        $data['reads'][$id] = ['opens' => 0, 'completions' => 0];
    }
    if ($event === 'open') {
        $data['reads'][$id]['opens'] = ($data['reads'][$id]['opens'] ?? 0) + 1;
    } else {
        $data['reads'][$id]['completions'] = ($data['reads'][$id]['completions'] ?? 0) + 1;
    }
    file_put_contents($jsonFile, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => true]);
    exit;
}

// Default: คืนสถิติปัจจุบัน
header('Content-Type: application/json; charset=utf-8');
echo json_encode($data, JSON_UNESCAPED_UNICODE);
exit;
