<?php
// fix_uploads.php — ลบออกหลังใช้งาน!
$dir = __DIR__ . '/uploads/assignments/';
$up  = __DIR__ . '/uploads/';

// ลอง chmod 0777 (เปิดกว้างสุด)
chmod($up,  0777);
chmod($dir, 0777);

// ทดสอบ write จริง
$test = $dir . '.test_' . time() . '.tmp';
$can_write = (file_put_contents($test, 'ok') !== false);
if ($can_write) { unlink($test); }

echo '<pre>';
echo 'uploads/ perm:      ' . substr(sprintf('%o', fileperms($up)),  -4) . "\n";
echo 'assignments/ perm:  ' . substr(sprintf('%o', fileperms($dir)), -4) . "\n";
echo 'writable (before):  ' . (is_writable($dir) ? 'YES' : 'NO')  . "\n";
echo 'write test (actual):' . ($can_write ? 'PASS' : 'FAIL') . "\n";
echo 'php_process_user:   ' . get_current_user() . "\n";
echo 'dir_owner uid:      ' . fileowner($dir) . "\n";
echo '</pre>';

if ($can_write) {
    echo '<b style="color:green">SUCCESS — uploads พร้อมใช้งานแล้ว!</b>';
} else {
    echo '<b style="color:red">FAILED — ต้องแก้ Permission ผ่าน cPanel หรือ SSH</b><br>';
    echo '<pre>วิธีแก้ผ่าน SSH:
chmod 777 ' . $dir . '
chmod 777 ' . $up . '

หรือ cPanel File Manager:
คลิกขวาโฟลเดอร์ uploads และ assignments
เลือก Change Permissions → ติ๊ก 777 ทุกช่อง</pre>';
}
echo '<br>Delete this file now!';
?>
