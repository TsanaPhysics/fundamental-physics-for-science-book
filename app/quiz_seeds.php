<?php
/**
 * FPHY 2569 — Quiz Seeds for Chapters 2 to 12 (Trilingual Support)
 * พัฒนาแบบทดสอบแบบเลือกตอบ (MCQ) และจับคู่ (Matching) เพิ่มเติมสำหรับบทเรียนที่ 2 - 12
 */

// Helper to seed a single chapter's quiz
function seed_chapter_quiz($db, $chapter_num, $mcqs, $matching_terms, $matching_defs) {
    // Check if already seeded
    $chk = $db->prepare("SELECT COUNT(*) FROM fphy_questions WHERE chapter_num = ?");
    $chk->execute([$chapter_num]);
    if ($chk->fetchColumn() > 0) return;

    $db->beginTransaction();
    try {
        // Seed MCQs
        $stmt = $db->prepare("INSERT INTO fphy_questions 
            (chapter_num, question_type, correct_answer, question_text_th, question_text_en, question_text_zh, options_th, options_en, options_zh) 
            VALUES (?, 'mcq', ?, ?, ?, ?, ?, ?, ?)");
        foreach ($mcqs as $q) {
            $stmt->execute([
                $chapter_num,
                $q['correct'],
                $q['q_th'],
                $q['q_en'],
                $q['q_zh'],
                json_encode($q['opts_th'], JSON_UNESCAPED_UNICODE),
                json_encode($q['opts_en'], JSON_UNESCAPED_UNICODE),
                json_encode($q['opts_zh'], JSON_UNESCAPED_UNICODE)
            ]);
        }

        // Seed Matching terms
        $stmt_m = $db->prepare("INSERT INTO fphy_questions 
            (chapter_num, question_type, correct_answer, question_text_th, question_text_en, question_text_zh) 
            VALUES (?, 'matching', ?, ?, ?, ?)");
        foreach ($matching_terms as $t) {
            $stmt_m->execute([
                $chapter_num,
                $t['correct'],
                $t['th'],
                $t['en'],
                $t['zh']
            ]);
        }

        // Seed Matching definitions
        $stmt_d = $db->prepare("INSERT INTO fphy_matching_definitions 
            (chapter_num, letter_key, def_text_th, def_text_en, def_text_zh) 
            VALUES (?, ?, ?, ?, ?)");
        foreach ($matching_defs as $letter => $d) {
            $stmt_d->execute([
                $chapter_num,
                $letter,
                $d['th'],
                $d['en'],
                $d['zh']
            ]);
        }
        $db->commit();
    } catch (Exception $e) {
        $db->rollBack();
        throw $e;
    }
}

// ──────────────────────────────────────────────────────────────────
// CHAPTER 2: เวกเตอร์และการนำทางของจุลินทรีย์ (Vectors & Microbe Navigation)
// ──────────────────────────────────────────────────────────────────
function seed_chapter_2_quiz($db) {
    $mcqs = [
        [
            'correct' => 'A',
            'q_th' => '1. การเคลื่อนที่แบบเดินสุ่มเชิงเคมี (Chemotactic random walk) ของแบคทีเรีย สามารถอธิบายได้ด้วยแนวคิดเวกเตอร์ข้อใด?',
            'q_en' => '1. The chemotactic random walk of bacteria can be modeled using which vector concept?',
            'q_zh' => '1. 细菌的趋化性随机游走（Chemotactic random walk）可以用哪个向量概念来建模？',
            'opts_th' => ['A' => 'ผลรวมของเวกเตอร์การกระจัดย่อย (Sum of displacement vectors)', 'B' => 'ผลคูณเชิงสเกลาร์ (Dot product)', 'C' => 'ผลคูณเชิงเวกเตอร์ (Cross product)', 'D' => 'ทริปเปิลโปรดักต์ (Triple product)'],
            'opts_en' => ['A' => 'Sum of displacement vectors', 'B' => 'Dot product', 'C' => 'Cross product', 'D' => 'Triple product'],
            'opts_zh' => ['A' => '位移向量的累加 (Sum of displacement vectors)', 'B' => '点积 (Dot product)', 'C' => '叉积 (Cross product)', 'D' => '三重积 (Triple product)']
        ],
        [
            'correct' => 'C',
            'q_th' => '2. หากจุลินทรีย์ว่ายจากจุดกำเนิดไปยังพิกัด (3, 4) ไมโครเมตร ขนาดของเวกเตอร์การกระจัดมีค่าเท่าใด?',
            'q_en' => '2. If a microbe swims from the origin to coordinates (3, 4) micrometers, what is the magnitude of its displacement?',
            'q_zh' => '2. 如果一个微生物从原点游泳到坐标 (3, 4) 微米处，其位移向量的大小是多少？',
            'opts_th' => ['A' => '7 ไมโครเมตร', 'B' => '12 ไมโครเมตร', 'C' => '5 ไมโครเมตร', 'D' => '25 ไมโครเมตร'],
            'opts_en' => ['A' => '7 micrometers', 'B' => '12 micrometers', 'C' => '5 micrometers', 'D' => '25 micrometers'],
            'opts_zh' => ['A' => '7 微米', 'B' => '12 微米', 'C' => '5 微米', 'D' => '25 微米']
        ],
        [
            'correct' => 'B',
            'q_th' => '3. ตัวดำเนินการเวกเตอร์ใดใช้ในการวิเคราะห์ความตั้งฉากระหว่างแรงหมุนของเกลียวแฟลเจลลัม (Flagellum) กับแกนหมุน?',
            'q_en' => '3. Which vector operator is used to analyze the perpendicularity between the rotational force of flagella and the axis of rotation?',
            'q_zh' => '3. 哪种向量运算符用于分析鞭毛的旋转力与旋转轴之间的垂直性？',
            'opts_th' => ['A' => 'ผลคูณเชิงสเกลาร์ (Dot product)', 'B' => 'ผลคูณเชิงเวกเตอร์ (Cross product)', 'C' => 'การบวกเวกเตอร์เชิงเส้น', 'D' => 'การหาเกรเดียนต์'],
            'opts_en' => ['A' => 'Dot product', 'B' => 'Cross product', 'C' => 'Linear vector addition', 'D' => 'Gradient calculation'],
            'opts_zh' => ['A' => '点积 (Dot product)', 'B' => '叉积 (Cross product)', 'C' => '线性向量加法', 'D' => '梯度计算']
        ],
        [
            'correct' => 'D',
            'q_th' => '4. ข้อใดคือความหมายที่ถูกต้องที่สุดของเวกเตอร์หนึ่งหน่วย (Unit Vector)?',
            'q_en' => '4. Which is the most accurate definition of a unit vector?',
            'q_zh' => '4. 以下哪项是单位向量（Unit Vector）最准确的定义？',
            'opts_th' => ['A' => 'เวกเตอร์ที่ระบุตำแหน่งพิกัดเฉพาะ', 'B' => 'เวกเตอร์ที่มีทิศทางชี้ขึ้นด้านบนเสมอ', 'C' => 'เวกเตอร์ศูนย์ที่มีการกำหนดทิศทาง', 'D' => 'เวกเตอร์ที่มีขนาดหนึ่งหน่วยและชี้บอกทิศทาง'],
            'opts_en' => ['A' => 'A vector indicating a specific coordinate', 'B' => 'A vector that always points upward', 'C' => 'A zero vector with direction', 'D' => 'A vector with a magnitude of exactly one, pointing in a specific direction'],
            'opts_zh' => ['A' => '指示特定坐标的向量', 'B' => '始终指向上的向量', 'C' => '有方向的零向量', 'D' => '大小正好为一、指向特定方向的向量']
        ],
        [
            'correct' => 'B',
            'q_th' => '5. หากแบคทีเรียเดินทางด้วยความเร็วเวกเตอร์ $v = 2i - 2j$ ไมโครเมตร/วินาที ทิศทางมุมของการเคลื่อนเทียบกับแกน X ในทิศทวนเข็มนาฬิกาคือเท่าใด?',
            'q_en' => '5. If a bacterium swims with a velocity vector $v = 2i - 2j$ micrometers/second, what is its angle relative to the positive x-axis?',
            'q_zh' => '5. 如果细菌以速度向量 $v = 2i - 2j$ 微米/秒游泳，它相对于正 x 轴的角度是多少？',
            'opts_th' => ['A' => '45 องศา', 'B' => '315 องศา', 'C' => '135 องศา', 'D' => '225 องศา'],
            'opts_en' => ['A' => '45 degrees', 'B' => '315 degrees', 'C' => '135 degrees', 'D' => '225 degrees'],
            'opts_zh' => ['A' => '45 度', 'B' => '315 度', 'C' => '135 度', 'D' => '225 度']
        ],
        [
            'correct' => 'A',
            'q_th' => '6. ข้อมูลตำแหน่งอะตอมในไฟล์ชีวโมเลกุล Protein Data Bank (PDB) ถูกระบุในลักษณะพิกัดใด?',
            'q_en' => '6. How are atom positions represented in standard Protein Data Bank (PDB) coordinates?',
            'q_zh' => '6. 蛋白质数据库 (PDB) 坐标中原子位置是如何表示的？',
            'opts_th' => ['A' => 'เวกเตอร์ตำแหน่งสามมิติ (3D Position Vectors)', 'B' => 'สเกลาร์ความหนาแน่นมวล', 'C' => 'พิกัดเชิงขั้วสองมิติ', 'D' => 'เวกเตอร์แรงตึงผิวสะสม'],
            'opts_en' => ['A' => '3D Position Vectors', 'B' => 'Scalar mass density', 'C' => '2D polar coordinates', 'D' => 'Cumulative surface tension vectors'],
            'opts_zh' => ['A' => '三维位置向量 (3D Position Vectors)', 'B' => '标量质量密度', 'C' => '二维极坐标', 'D' => '累积表面张力向量']
        ],
        [
            'correct' => 'B',
            'q_th' => '7. การหาทิศทางการเคลื่อนไหวของสปอร์ภายใต้แรงโน้มถ่วงและแรงลมกระโชกพร้อมกัน ต้องอาศัยวิธีการใดทางเวกเตอร์?',
            'q_en' => '7. Determining spore movement under gravity and sudden wind gusts requires which vector operation?',
            'q_zh' => '7. 确定孢子在重力和突发风力作用下的运动需要哪种向量运算？',
            'opts_th' => ['A' => 'ผลคูณเชิงเวกเตอร์ (Cross Product)', 'B' => 'การรวมเวกเตอร์แบบพีชคณิต (Vector Addition)', 'C' => 'ผลคูณเชิงสเกลาร์ (Dot Product)', 'D' => 'การแยกพิกัดสเกลาร์'],
            'opts_en' => ['A' => 'Vector Cross Product', 'B' => 'Algebraic Vector Addition', 'C' => 'Vector Dot Product', 'D' => 'Scalar coordinate separation'],
            'opts_zh' => ['A' => '向量叉积', 'B' => '代数向量加法 (Vector Addition)', 'C' => '向量点积', 'D' => '标量坐标分离']
        ],
        [
            'correct' => 'A',
            'q_th' => '8. ผลคูณเชิงสเกลาร์ (Dot Product) ของเวกเตอร์หนึ่งหน่วย $i$ และ $j$ มีค่าเท่าใด?',
            'q_en' => '8. What is the dot product of unit vectors $i$ and $j$?',
            'q_zh' => '8. 单位向量 $i$ 和 $j$ 的点积是多少？',
            'opts_th' => ['A' => '0', 'B' => '1', 'C' => 'ไม่มีนิยาม', 'D' => '-1'],
            'opts_en' => ['A' => '0', 'B' => '1', 'C' => 'Undefined', 'D' => '-1'],
            'opts_zh' => ['A' => '0', 'B' => '1', 'C' => '未定义', 'D' => '-1']
        ],
        [
            'correct' => 'B',
            'q_th' => '9. การคำนวณงานที่เกิดจากแรงดันของเหลวเฉือนที่ผลักเซลล์ให้เคลื่อนที่ในทิศทางเอียง ต้องอาศัยตัวดำเนินการทางเวกเตอร์ข้อใด?',
            'q_en' => '9. Calculating the work done by shear fluid force pushing a cell obliquely uses which vector operator?',
            'q_zh' => '9. 计算液体剪切力倾斜推送细胞所做的功使用哪个向量运算符？',
            'opts_th' => ['A' => 'ผลคูณเชิงเวกเตอร์ (Cross Product)', 'B' => 'ผลคูณเชิงสเกลาร์ (Dot Product)', 'C' => 'การบวกเวกเตอร์', 'D' => 'เกรเดียนต์ดิฟเฟอเรนเชียล'],
            'opts_en' => ['A' => 'Vector Cross Product', 'B' => 'Vector Dot Product', 'C' => 'Vector Addition', 'D' => 'Differential Gradient'],
            'opts_zh' => ['A' => '向量叉积', 'B' => '向量点积 (Dot product)', 'C' => '向量加法', 'D' => '微分梯度']
        ],
        [
            'correct' => 'B',
            'q_th' => '10. ข้อใดคือความแตกต่างทางฟิสิกส์ระหว่าง "สเกลาร์" และ "เวกเตอร์"?',
            'q_en' => '10. What is the fundamental physical difference between a scalar and a vector?',
            'q_zh' => '10. 标量和向量之间最根本 of 物理区别是什么？',
            'opts_th' => ['A' => 'สเกลาร์มีทิศทางแต่ไม่มีขนาด', 'B' => 'เวกเตอร์มีทั้งขนาดและทิศทาง ส่วนสเกลาร์มีแต่ขนาด', 'C' => 'เวกเตอร์มีขนาดใหญ่กว่าสเกลาร์เสมอ', 'D' => 'สเกลาร์ใช้กับฟิสิกส์ดั้งเดิม เวกเตอร์ใช้กับจุลชีววิทยา'],
            'opts_en' => ['A' => 'Scalars have direction but no magnitude', 'B' => 'Vectors have both magnitude and direction, while scalars have only magnitude', 'C' => 'Vectors always have larger magnitude than scalars', 'D' => 'Scalars are for classical physics, vectors for microbiology'],
            'opts_zh' => ['A' => '标量有方向但没有大小', 'B' => '向量既有大小又有方向，而标量只有大小', 'C' => '向量的大小总是大于标量', 'D' => '标量用于经典物理，向量用于微生物学']
        ]
    ];

    $matching_terms = [
        ['correct' => 'A', 'th' => '1. Displacement Vector', 'en' => '1. Displacement Vector', 'zh' => '1. 位移向量'],
        ['correct' => 'B', 'th' => '2. Dot Product', 'en' => '2. Dot Product', 'zh' => '2. 点积 (Dot Product)'],
        ['correct' => 'C', 'th' => '3. Cross Product', 'en' => '3. Cross Product', 'zh' => '3. 叉积 (Cross Product)'],
        ['correct' => 'D', 'th' => '4. Unit Vector', 'en' => '4. Unit Vector', 'zh' => '4. 单位向量'],
        ['correct' => 'E', 'th' => '5. Cartesian Coordinate', 'en' => '5. Cartesian Coordinate', 'zh' => '5. 笛卡尔坐标'],
        ['correct' => 'F', 'th' => '6. Chemotaxis Gradient', 'en' => '6. Chemotaxis Gradient', 'zh' => '6. 趋化性梯度'],
        ['correct' => 'G', 'th' => '7. Position Vector', 'en' => '7. Position Vector', 'zh' => '7. 位置向量'],
        ['correct' => 'H', 'th' => '8. Random Walk Vector', 'en' => '8. Random Walk Vector', 'zh' => '8. 随机游走向量'],
        ['correct' => 'I', 'th' => '9. Vector Decomposition', 'en' => '9. Vector Decomposition', 'zh' => '9. 向量正交分解'],
        ['correct' => 'J', 'th' => '10. Torque Vector', 'en' => '10. Torque Vector', 'zh' => '10. 力矩向量']
    ];

    $matching_defs = [
        'A' => ['th' => 'เวกเตอร์ชี้ตรงจากจุดเริ่มต้นไปยังจุดสุดท้ายของการเคลื่อนที่', 'en' => 'Vector pointing directly from starting position to ending position', 'zh' => '直接指向运动起点到终点的位置变化量向量'],
        'B' => ['th' => 'การคูณเวกเตอร์ได้ผลลัพธ์เป็นสเกลาร์ เช่น การคำนวณงานทางฟิสิกส์', 'en' => 'Multiplication of vectors yielding a scalar, e.g. mechanical work', 'zh' => '向量乘积得到标量，常用于做功计算'],
        'C' => ['th' => 'การคูณเวกเตอร์ได้เวกเตอร์ใหม่ที่ตั้งฉากกับสองเวกเตอร์เดิม เช่น การคำนวณทอร์ก', 'en' => 'Multiplication of vectors yielding a vector perpendicular to both, e.g. torque', 'zh' => '两向量相乘得到与它们都垂直的新向量，如力矩'],
        'D' => ['th' => 'เวกเตอร์ที่มีขนาดหนึ่งหน่วย ใช้บอกเฉพาะทิศทางในอวกาศ', 'en' => 'Vector with magnitude of one, used solely to represent direction in space', 'zh' => '大小为1的向量，在空间中仅用于指示方向'],
        'E' => ['th' => 'ระบบพิกัดที่แกนอ้างอิงทุกแกนตั้งฉากซึ่งกันและกัน (x, y, z)', 'en' => 'Coordinate system where reference axes are mutually perpendicular', 'zh' => '基准轴线互垂直的三维坐标系统'],
        'F' => ['th' => 'เวกเตอร์ชี้ทิศทางของระดับความเข้มข้นสารเคมีที่แบคทีเรียใช้เดินทาง', 'en' => 'Vector pointing in the direction of the highest chemical concentration gradient', 'zh' => '指示微生物趋向性游走的最高化学物质浓度梯度向量'],
        'G' => ['th' => 'เวกเตอร์ที่ลากจากจุดกำเนิดไปยังพิกัดของอะตอมในโมเลกุลโปรตีน', 'en' => 'Vector from origin to the specific coordinates of an atom in space', 'zh' => '自坐标原点指向空间中特定原子坐标位置的向量'],
        'H' => ['th' => 'แบบจำลองเวกเตอร์การเคลื่อนที่แบบสุ่มในระยะทางสั้นๆ ของเซลล์', 'en' => 'Vector model representing short, randomized steps of cell migration', 'zh' => '描述微生物细胞进行短距离、无规则随机游动的向量模型'],
        'I' => ['th' => 'การแยกเวกเตอร์ใดๆ ออกเป็นเวกเตอร์ย่อยตามแกนมุมฉาก', 'en' => 'Breaking a vector down into its perpendicular components (i, j, k)', 'zh' => '将单一向量拆分为沿各正交坐标轴的分量向量'],
        'J' => ['th' => 'ผลคูณไขว้ระหว่างเวกเตอร์รัศมีกับแรงที่หมุนหางแบคทีเรีย', 'en' => 'Cross product of position vector and force causing flagellar rotation', 'zh' => '位置向量与作用力向量叉乘，驱动鞭毛旋转的力矩向量']
    ];

    seed_chapter_quiz($db, 2, $mcqs, $matching_terms, $matching_defs);
}

// ──────────────────────────────────────────────────────────────────
// CHAPTER 3: จลนศาสตร์และการวิเคราะห์การเคลื่อนที่ดิจิทัล (Kinematics & Digital Motion Analysis)
// ──────────────────────────────────────────────────────────────────
function seed_chapter_3_quiz($db) {
    $mcqs = [
        [
            'correct' => 'A',
            'q_th' => '1. ปริมาณใดทางจลนศาสตร์ที่อธิบายอัตราการเปลี่ยนแปลงตำแหน่งของเซลล์จุลินทรีย์ต่อหนึ่งหน่วยเวลา?',
            'q_en' => '1. Which kinematic quantity describes the rate of change of a microbe\'s position per unit time?',
            'q_zh' => '1. 运动学中哪个量描述了微生物细胞单位时间内位置的变化率？',
            'opts_th' => ['A' => 'ความเร็ว (Velocity)', 'B' => 'ความเร่ง (Acceleration)', 'C' => 'โมเมนตัม (Momentum)', 'D' => 'มวล (Mass)'],
            'opts_en' => ['A' => 'Velocity', 'B' => 'Acceleration', 'C' => 'Momentum', 'D' => 'Mass'],
            'opts_zh' => ['A' => '速度 (Velocity)', 'B' => '加速度 (Acceleration)', 'C' => '动量 (Momentum)', 'D' => '质量 (Mass)']
        ],
        [
            'correct' => 'B',
            'q_th' => '2. ในการวิเคราะห์การเคลื่อนไหวของออร์แกเนลล์ผ่านโปรแกรมติดตามอนุภาค (Particle Tracking) ปัจจัยดิจิทัลใดส่งผลโดยตรงต่อความแม่นยำของการคำนวณความเร็ว?',
            'q_en' => '2. In particle tracking analysis of organelle movement, which digital factor directly affects the accuracy of velocity calculation?',
            'q_zh' => '2. 在细胞器运动的粒子追踪分析（Particle Tracking）中，哪个数字化因素直接影响速度计算的准确性？',
            'opts_th' => ['A' => 'ความละเอียดของสเปกตรัมสี', 'B' => 'อัตราเฟรมเรตของกล้อง (Camera Frame Rate - FPS)', 'C' => 'ความกว้างของฟิลด์รับภาพ', 'D' => 'กำลังขยายของช่องส่องตา'],
            'opts_en' => ['A' => 'Color spectral resolution', 'B' => 'Camera frame rate (FPS)', 'C' => 'Field of view width', 'D' => 'Eyepiece magnification'],
            'opts_zh' => ['A' => '颜色光谱分辨率', 'B' => '相机帧率 (FPS)', 'C' => '视场宽度', 'D' => '目镜放大倍数']
        ],
        [
            'correct' => 'B',
            'q_th' => '3. เมื่อพิจารณาเซลล์ที่มีการเคลื่อนที่ด้วยอัตราเร่งคงที่ ($a$) สูตรทางจลนศาสตร์ข้อใดใช้คำนวณการกระจัดเชิงเส้น ($s$)?',
            'q_en' => '3. For a cell moving with constant acceleration ($a$), which kinematic equation calculates its linear displacement ($s$)?',
            'q_zh' => '3. 对于以恒定加速度（$a$）运动的细胞，哪个运动学公式可以计算其线性位移（$s$）？',
            'opts_th' => ['A' => '$s = vt$', 'B' => '$s = ut + \\frac{1}{2}at^2$', 'C' => '$s = \frac{v-u}{t}$', 'D' => '$s = u^2 + 2as$'],
            'opts_en' => ['A' => '$s = vt$', 'B' => '$s = ut + \\frac{1}{2}at^2$', 'C' => '$s = \frac{v-u}{t}$', 'D' => '$s = u^2 + 2as$'],
            'opts_zh' => ['A' => '$s = vt$', 'B' => '$s = ut + \\frac{1}{2}at^2$', 'C' => '$s = \frac{v-u}{t}$', 'D' => '$s = u^2 + 2as$']
        ],
        [
            'correct' => 'C',
            'q_th' => '4. การยิงสปอร์ของเห็ดราบางชนิดในลักษณะวิถีโค้งสองมิติ (Projectile Motion) มีแรงภายนอกข้อใดที่เป็นปัจจัยหลักในการหน่วงการเคลื่อนที่ทางตรง?',
            'q_en' => '4. In the 2D projectile motion of fungal spore discharge, which external factor is the main deceleration driver in the air?',
            'q_zh' => '4. 在真菌孢子发射的二维抛体运动（Projectile Motion）中，哪个外部因素是空气中减速的主要驱动力？',
            'opts_th' => ['A' => 'สนามแม่เหล็กโลก', 'B' => 'แรงตึงผิวของสปอร์', 'C' => 'แรงต้านของอากาศ (Air resistance/drag)', 'D' => 'ความดันสถิตของของไหล'],
            'opts_en' => ['A' => 'Earth\'s magnetic field', 'B' => 'Surface tension of the spore', 'C' => 'Air resistance/drag', 'D' => 'Static fluid pressure'],
            'opts_zh' => ['A' => '地磁场', 'B' => '孢子的表面张力', 'C' => '空气阻力 (Air resistance/drag)', 'D' => '流体静压力']
        ],
        [
            'correct' => 'A',
            'q_th' => '5. หากแบคทีเรียตัวหนึ่งว่ายน้ำเป็นเส้นตรงด้วยความเร็วคงที่ 20 ไมโครเมตร/วินาที เป็นเวลา 5 วินาที จะมีการกระจัดลัพธ์เท่าใด?',
            'q_en' => '5. If a bacterium swims in a straight line at a constant speed of 20 micrometers/second for 5 seconds, what is its displacement?',
            'q_zh' => '5. 如果一个细菌以 20 微米/秒的恒定速度沿直线游动 5 秒，它的位移是多少？',
            'opts_th' => ['A' => '100 ไมโครเมตร', 'B' => '4 ไมโครเมตร', 'C' => '25 ไมโครเมตร', 'D' => '0.25 ไมโครเมตร'],
            'opts_en' => ['A' => '100 micrometers', 'B' => '4 micrometers', 'C' => '25 micrometers', 'D' => '0.25 micrometers'],
            'opts_zh' => ['A' => '100 微米', 'B' => '4 微米', 'C' => '25 微米', 'D' => '0.25 微米']
        ],
        [
            'correct' => 'B',
            'q_th' => '6. ปริมาณใดที่คำนวณจากอัตราส่วนการกระจัดทั้งหมดต่อช่วงเวลาที่ใช้ในการเคลื่อนที่?',
            'q_en' => '6. Which quantity is calculated from the ratio of total displacement to the elapsed time interval?',
            'q_zh' => '6. 哪个量是由总位移与所用时间间隔的比值计算得出的？',
            'opts_th' => ['A' => 'ความเร็วเชิงมุม', 'B' => 'ความเร็วเฉลี่ย (Average Velocity)', 'C' => 'ความเร็วขณะใดขณะหนึ่ง', 'D' => 'ความเร่งขณะใดขณะหนึ่ง'],
            'opts_en' => ['A' => 'Angular velocity', 'B' => 'Average Velocity', 'C' => 'Instantaneous velocity', 'D' => 'Instantaneous acceleration'],
            'opts_zh' => ['A' => '角速度', 'B' => '平均速度 (Average Velocity)', 'C' => '瞬时速度', 'D' => '瞬时加速度']
        ],
        [
            'correct' => 'A',
            'q_th' => '7. การหาทิศทางความเร่งของเซลล์จุลินทรีย์ที่กำลังว่ายน้ำโค้งไปมา ต้องพิจารณาความชันของกราฟใดเป็นหลัก?',
            'q_en' => '7. To find the acceleration direction of a microbe swimming along a curved path, which graph slope is evaluated?',
            'q_zh' => '7. 为了寻找沿曲线游泳的微生物的加速度方向，主要评估哪个图的斜率？',
            'opts_th' => ['A' => 'กราฟความเร็วกับเวลา (v-t graph)', 'B' => 'กราฟการกระจัดกับเวลา (s-t graph)', 'C' => 'กราฟความดันกับปริมาตร', 'D' => 'กราฟพลังงานจลน์กับมวล'],
            'opts_en' => ['A' => 'Velocity-time graph (v-t)', 'B' => 'Displacement-time graph (s-t)', 'C' => 'Pressure-volume graph', 'D' => 'Kinetic energy-mass graph'],
            'opts_zh' => ['A' => '速度-时间图 (v-t graph)', 'B' => '位移-时间图 (s-t graph)', 'C' => '压力-体积图', 'D' => '动能-质量图']
        ],
        [
            'correct' => 'D',
            'q_th' => '8. การวิเคราะห์ภาพถ่ายวิดีโอแบบไทม์แลปส์ (Time-lapse Imaging) ช่วยให้นักวิจัยสามารถติดตามปริมาณทางจลนศาสตร์ข้อใดของเซลล์มะเร็ง?',
            'q_en' => '8. What kinematic behavior of cancer cells does time-lapse imaging allow researchers to track?',
            'q_zh' => '8. 时间流逝成像（Time-lapse Imaging）能让研究人员追踪癌细胞的哪些运动学行为？',
            'opts_th' => ['A' => 'การแลกเปลี่ยนประจุประตูดิจิทัล', 'B' => 'โครงสร้างนิวเคลียสภายในเซลล์', 'C' => 'ความดันออสโมติกสูงสุด', 'D' => 'วิถีการกระจัดเชิงพิกัดเวลา (Coordinate-Time Trajectory)'],
            'opts_en' => ['A' => 'Digital gate charge transfer', 'B' => 'Intracellular nuclear structure', 'C' => 'Peak osmotic pressure', 'D' => 'Coordinate-Time Trajectory'],
            'opts_zh' => ['A' => '数字门电荷转移', 'B' => '细胞内细胞核结构', 'C' => '渗透压峰值', 'D' => '坐标-时间轨迹 (Coordinate-Time Trajectory)']
        ],
        [
            'correct' => 'B',
            'q_th' => '9. ความเร่ง (Acceleration) มีหน่วยสากล (SI) เป็นอย่างไร?',
            'q_en' => '9. What is the International System of Units (SI) unit of acceleration?',
            'q_zh' => '9. 加速度的国际单位制（SI）单位是什么？',
            'opts_th' => ['A' => 'เมตรต่อวินาที ($m/s$)', 'B' => 'เมตรต่อวินาทีกำลังสอง ($m/s^2$)', 'C' => 'กิโลกรัม-เมตรต่อวินาที', 'D' => 'จูลต่อวินาที'],
            'opts_en' => ['A' => 'Meters per second ($m/s$)', 'B' => 'Meters per second squared ($m/s^2$)', 'C' => 'Kilogram-meters per second', 'D' => 'Joules per second'],
            'opts_zh' => ['A' => '米/秒 ($m/s$)', 'B' => '米/秒平方 ($m/s^2$)', 'C' => '千克-米/秒', 'D' => '焦耳/秒']
        ],
        [
            'correct' => 'C',
            'q_th' => '10. หากของไหลเคลื่อนที่ผ่านช่องไมโครฟลูอิดิกส์ (Microfluidics) ด้วยอัตราเร็วที่เสถียร อนุภาคที่ไหลตามจะมีพฤติกรรมจลนศาสตร์แบบใด?',
            'q_en' => '10. If fluid flows through a microfluidic channel at a stable rate, what kinematic behavior do the suspended particles show?',
            'q_zh' => '10. 如果流体以稳定速率流过微流控通道，其中的悬浮颗粒会表现出什么运动学行为？',
            'opts_th' => ['A' => 'มีความเร่งเป็นอนันต์', 'B' => 'มีความเร็วสุ่มเชิงกลศาสตร์ควอนตัม', 'C' => 'เคลื่อนที่ด้วยความเร็วคงที่ในบริเวณท่อแคบ', 'D' => 'การหยุดนิ่งสมบูรณ์'],
            'opts_en' => ['A' => 'Infinite acceleration', 'B' => 'Quantum random velocity', 'C' => 'Constant velocity in narrow regions', 'D' => 'Complete standstill'],
            'opts_zh' => ['A' => '无限加速度', 'B' => '量子随机速度', 'C' => '在窄区域内恒速运动', 'D' => '完全静止']
        ]
    ];

    $matching_terms = [
        ['correct' => 'A', 'th' => '1. Velocity', 'en' => '1. Velocity', 'zh' => '1. 速度'],
        ['correct' => 'B', 'th' => '2. Acceleration', 'en' => '2. Acceleration', 'zh' => '2. 加速度'],
        ['correct' => 'C', 'th' => '3. Displacement', 'en' => '3. Displacement', 'zh' => '3. 位移'],
        ['correct' => 'D', 'th' => '4. Average Speed', 'en' => '4. Average Speed', 'zh' => '4. 平均速率'],
        ['correct' => 'E', 'th' => '5. Particle Tracking', 'en' => '5. Particle Tracking', 'zh' => '5. 粒子追踪'],
        ['correct' => 'F', 'th' => '6. Projectile Motion', 'en' => '6. Projectile Motion', 'zh' => '6. 抛体运动'],
        ['correct' => 'G', 'th' => '7. Microfluidic Flow', 'en' => '7. Microfluidic Flow', 'zh' => '7. 微流控流'],
        ['correct' => 'H', 'th' => '8. Motility', 'en' => '8. Motility', 'zh' => '8. 运动力'],
        ['correct' => 'I', 'th' => '9. Brownian Motion', 'en' => '9. Brownian Motion', 'zh' => '9. 布朗运动'],
        ['correct' => 'J', 'th' => '10. Frame Rate (FPS)', 'en' => '10. Frame Rate (FPS)', 'zh' => '10. 帧率']
    ];

    $matching_defs = [
        'A' => ['th' => 'อัตราการเปลี่ยนแปลงการกระจัดของวัตถุต่อหน่วยเวลา มีทิศทางเดียวกับการกระจัด', 'en' => 'Rate of change of displacement over time, carrying directional property', 'zh' => '单位时间内物体位移的变化率，具有方向性'],
        'B' => ['th' => 'อัตราการเปลี่ยนแปลงความเร็วของวัตถุในช่วงเวลาใดช่วงเวลาหนึ่ง', 'en' => 'Rate of change of velocity over a time interval', 'zh' => '在特定时间间隔内物体速度的变化率'],
        'C' => ['th' => 'เวกเตอร์ชี้พิกัดจากจุดเริ่มต้นการเคลื่อนตรงไปยังจุดสุดท้ายของการเคลื่อนที่', 'en' => 'Vector pointing from initial position directly to final position', 'zh' => '指向自运动起点直接到终点的坐标向量'],
        'D' => ['th' => 'อัตราส่วนของระยะทางรวมตามวิถีจริงต่อระยะเวลาที่ใช้ในการเคลื่อนที่ทั้งหมด', 'en' => 'Ratio of total path distance traveled to the total elapsed time', 'zh' => '实际总路程与所用总时间的比值'],
        'E' => ['th' => 'เทคโนโลยีคอมพิวเตอร์วิเคราะห์ติดตามระบุพิกัดการกระจัดตามลำดับวิดีโอเฟรม', 'en' => 'Digital analysis technique to track coordinates and displacement frame-by-frame', 'zh' => '利用计算机分析图像序列，逐帧追踪特定粒子位移的数字化技术'],
        'F' => ['th' => 'การเคลื่อนที่โค้งพาราโบลาภายใต้แรงโน้มถ่วง เช่น การยิงสปอร์ของเห็ดรา', 'en' => 'Two-dimensional motion under gravity, forming a parabolic trajectory', 'zh' => '重力作用下的二维曲线运动，如某些孢子的抛射过程'],
        'G' => ['th' => 'การเคลื่อนที่ของของไหลในท่อระดับไมโครเมตรที่แรงหนืดมีอิทธิพลหลัก', 'en' => 'Fluid kinetics in micrometer-scale channels dominated by viscous forces', 'zh' => '在微米尺度通道内受粘滞力主导的液体流动行为'],
        'H' => ['th' => 'ความสามารถของจุลชีพในการเคลื่อนที่ขับเคลื่อนตนเองเชิงจลนศาสตร์', 'en' => 'Ability of microorganisms to move spontaneously using metabolic energy', 'zh' => '微生物依靠自身能量进行主动运动的运动学能力'],
        'I' => ['th' => 'การเคลื่อนที่สุ่มเปลี่ยนทิศทางตลอดเวลาจากการชนกับโมเลกุลรอบข้าง', 'en' => 'Random, erratic movement of small particles caused by molecular collisions', 'zh' => '悬浮微粒因受周围流体分子碰撞而产生的无规则运动'],
        'J' => ['th' => 'จำนวนเฟรมภาพที่บันทึกได้ต่อหนึ่งวินาทีของการประมวลผลข้อมูลการเคลื่อนที่', 'en' => 'Number of image frames captured per second in digital tracking analytics', 'zh' => '视频追踪分析中每秒捕获的数字图像帧数']
    ];

    seed_chapter_quiz($db, 3, $mcqs, $matching_terms, $matching_defs);
}

// ──────────────────────────────────────────────────────────────────
// CHAPTER 4: พลศาสตร์ การควบคุมแรงและกฎของนิวตัน (Dynamics & Newton\'s Laws)
// ──────────────────────────────────────────────────────────────────
function seed_chapter_4_quiz($db) {
    $mcqs = [
        [
            'correct' => 'A',
            'q_th' => '1. กฎข้อแรกของนิวตัน (กฎของความเฉื่อย) เกี่ยวข้องกับสภาพทางกายภาพของเซลล์ในสถานการณ์ใดมากที่สุด?',
            'q_en' => '1. Newton\'s First Law (Law of Inertia) is most relevant to cells under which condition?',
            'q_zh' => '1. 牛顿第一定律（惯性定律）在什么情况下最适用于细胞的物理状态？',
            'opts_th' => ['A' => 'การคงสถานะหยุดนิ่งเมื่อไม่มีแรงลัพธ์มากระทำ', 'B' => 'การระเบิดตัวของถุงเก็บอาหาร', 'C' => 'การเร่งความเร็วอย่างรวดเร็วหลังชนสิ่งกีดขวาง', 'D' => 'การสลายตัวของกระดูก'],
            'opts_en' => ['A' => 'Remaining at rest when net external force is zero', 'B' => 'Bursting of vacuoles under pressure', 'C' => 'Rapid acceleration after hitting an obstacle', 'D' => 'Bone degradation rates'],
            'opts_zh' => ['A' => '当净外力为零时保持静止状态', 'B' => '液泡在压力下破裂', 'C' => '碰撞障碍物后迅速加速', 'D' => '骨质流失降解速度']
        ],
        [
            'correct' => 'B',
            'q_th' => '2. จากกฎข้อสองของนิวตัน ($F = ma$) หากแรงกระทำคงที่เท่าเดิม แต่มวลของเซลล์ลดลงครึ่งหนึ่ง ความเร่งจะเป็นอย่างไร?',
            'q_en' => '2. According to Newton\'s Second Law ($F = ma$), if the force is constant but the cell\'s mass decreases by half, what happens to acceleration?',
            'q_zh' => '2. 根据牛顿第二定律（$F = ma$），如果作用力恒定但细胞质量减少一半，加速度会发生什么变化？',
            'opts_th' => ['A' => 'ลดลงครึ่งหนึ่ง', 'B' => 'เพิ่มขึ้นเป็น 2 เท่า', 'C' => 'เท่าเดิม', 'D' => 'เพิ่มขึ้นเป็น 4 เท่า'],
            'opts_en' => ['A' => 'Halved', 'B' => 'Doubled', 'C' => 'Unchanged', 'D' => 'Quadrupled'],
            'opts_zh' => ['A' => '减半', 'B' => '翻倍', 'C' => '保持不变', 'D' => '翻四倍']
        ],
        [
            'correct' => 'C',
            'q_th' => '3. กฎข้อสามของนิวตัน (แรงกิริยาเท่ากับแรงปฏิกิริยา) อธิบายกลไกการเคลื่อนที่ของแบคทีเรียอย่างไร?',
            'q_en' => '3. How does Newton\'s Third Law (Action-Reaction) explain bacterial locomotion?',
            'q_zh' => '3. 牛顿第三定律（作用力与反作用力）如何解释细菌的游动推进？',
            'opts_th' => ['A' => 'เซลล์จะหดสั้นลงเมื่อความร้อนเพิ่มขึ้น', 'B' => 'น้ำจะดันหัวแบคทีเรียโดยไม่ต้องอาศัยเกลียวหาง', 'C' => 'เกลียวหางดันของเหลวไปข้างหลัง ของเหลวจึงออกแรงปฏิกิริยาดันเซลล์ไปข้างหน้า', 'D' => 'แบคทีเรียว่ายน้ำได้เฉพาะในกรอบอ้างอิงที่ไม่เฉื่อย'],
            'opts_en' => ['A' => 'Cells contract when temperature rises', 'B' => 'Water pushes the head without tail rotation', 'C' => 'The flagella push water backward, and water exerts an equal reaction force pushing the cell forward', 'D' => 'Bacteria swim only in non-inertial reference frames'],
            'opts_zh' => ['A' => '当温度升高时细胞会收缩', 'B' => '水推动头部而无需鞭毛旋转', 'C' => '鞭毛向后推液体，液体则施加相等反作用力推动细胞向前', 'D' => '细菌仅在非惯性参考系中游泳']
        ],
        [
            'correct' => 'B',
            'q_th' => '4. เครื่องมือวัดแรงระดับนาโนอย่างเครื่อง Atomic Force Microscope (AFM) อาศัยกฎข้อใดในการวัดแรงต้านของผนังเซลล์?',
            'q_en' => '4. Atomic Force Microscopy (AFM) utilizes which physical law to measure cell wall resistance?',
            'q_zh' => '4. 原子力显微镜（AFM）利用哪种物理定律来测量细胞壁的机械阻力？',
            'opts_th' => ['A' => 'กฎการอนุรักษ์โมเมนตัม', 'B' => 'กฎของฮุคเกี่ยวกับการยืดหยุ่นของสปริง (Hooke\'s Law)', 'C' => 'กฎของเบอร์นูลลี', 'D' => 'กฎการนำความร้อนของฟูริเยร์'],
            'opts_en' => ['A' => 'Law of conservation of momentum', 'B' => 'Hooke\'s Law of spring elasticity', 'C' => 'Bernoulli\'s principle', 'D' => 'Fourier\'s heat conduction law'],
            'opts_zh' => ['A' => '动量守恒定律', 'B' => '弹簧弹性的胡克定律 (Hooke\'s Law)', 'C' => '伯努利原理', 'D' => '傅里叶热传导定律']
        ],
        [
            'correct' => 'A',
            'q_th' => '5. ในโลกจุลภาคที่มีเลขเรย์โนลด์ต่ำ (Low Reynolds Number) แรงต้านทานชนิดใดที่มีอิทธิพลควบคุมเหนือกว่าแรงเฉื่อย?',
            'q_en' => '5. In the low Reynolds number micro-world, which resistance force dominates over inertia?',
            'q_zh' => '5. 在低雷诺数（Low Reynolds Number）的微观世界中，哪种阻力主导并压倒了惯性力？',
            'opts_th' => ['A' => 'แรงหนืดของของไหล (Viscous Drag Force)', 'B' => 'แรงโน้มถ่วงลัพธ์', 'C' => 'แรงผลักจากลม', 'D' => 'แรงนิวเคลียร์อย่างเข้ม'],
            'opts_en' => ['A' => 'Viscous drag force', 'B' => 'Net gravitational force', 'C' => 'Wind thrust force', 'D' => 'Strong nuclear force'],
            'opts_zh' => ['A' => '流体粘滞阻力 (Viscous Drag Force)', 'B' => '净重力', 'C' => '风力推进力', 'D' => '强核力']
        ],
        [
            'correct' => 'D',
            'q_th' => '6. แรงต้านทานชนิดใดที่อธิบายปฏิสัมพันธ์ขณะเซลล์เม็ดเลือดแดงครูดไปกับผนังหลอดเลือดฝอย?',
            'q_en' => '6. Which force describes the interaction when red blood cells scrape against capillary walls?',
            'q_zh' => '6. 哪种力描述了红细胞擦过毛细血管壁时的相互作用？',
            'opts_th' => ['A' => 'แรงผลักไฟฟ้าสถิตเปล่า', 'B' => 'แรงแม่เหล็กย้อนกลับ', 'C' => 'แรงโน้มถ่วงในแนวตั้ง', 'D' => 'แรงเสียดทานจลน์เชิงกล (Kinetic Friction Force)'],
            'opts_en' => ['A' => 'Electrostatic repulsion only', 'B' => 'Reverse magnetic force', 'C' => 'Vertical gravitational force', 'D' => 'Kinetic mechanical friction force'],
            'opts_zh' => ['A' => '仅静电排斥力', 'B' => '反向磁力', 'C' => '垂直重力', 'D' => '动摩擦力 (Kinetic Friction Force)']
        ],
        [
            'correct' => 'B',
            'q_th' => '7. แรงยึดติดของเซลล์ (Cell Adhesion Force) มีความจำเป็นอย่างยิ่งในห้องปฏิบัติการเพื่อทำความเข้าใจอะไร?',
            'q_en' => '7. Measuring cell adhesion forces is critical in laboratories to understand which biological process?',
            'q_zh' => '7. 在实验室中测量细胞粘附力对于理解什么生物学过程至关重要？',
            'opts_th' => ['A' => 'การแปลงพิกัดของเวกเตอร์ความเร็ว', 'B' => 'การเกาะกลุ่มสร้างแผ่นฟิล์มชีวภาพ (Biofilm formation)', 'C' => 'การฆ่าเชื้อด้วยแสงยูวี', 'D' => 'การหมุนควงในเครื่องปั่นหมุนเหวี่ยง'],
            'opts_en' => ['A' => 'Velocity vector transformation', 'B' => 'Biofilm formation and colonization', 'C' => 'UV light sterilization', 'D' => 'Rotational precession in centrifuges'],
            'opts_zh' => ['A' => '速度向量变换', 'B' => '生物被膜形成与定殖 (Biofilm formation)', 'C' => '紫外线灭菌', 'D' => '离心机中的旋转进动']
        ],
        [
            'correct' => 'C',
            'q_th' => '8. เมื่อเซลล์ตกตะกอนในอาหารเลี้ยงเชื้อด้วยความเร็วคงตัว (Terminal Velocity) ความสัมพันธ์ของแรงลัพธ์ที่กระทำต่อเซลล์เป็นอย่างไร?',
            'q_en' => '8. When a cell settles in a medium at terminal velocity, what is the relation of net forces acting on it?',
            'q_zh' => '8. 当细胞以终端速度（Terminal Velocity）在培养基中沉降时，作用于其上的净外力关系是什么？',
            'opts_th' => ['A' => 'แรงหนืดมากกว่าแรงลอยตัวรวมกับแรงดึงดูด', 'B' => 'แรงดึงดูดมีค่าเป็นศูนย์', 'C' => 'แรงลัพธ์รวมมีค่าเท่ากับศูนย์ (Net Force = 0)', 'D' => 'ความเฉื่อยมีทิศทางชี้ขึ้น'],
            'opts_en' => ['A' => 'Viscous drag exceeds buoyancy and gravity combined', 'B' => 'Gravitational pull drops to zero', 'C' => 'Net force equals zero (Net Force = 0)', 'D' => 'Inertia points upward'],
            'opts_zh' => ['A' => '粘滞阻力超过浮力与重力的总和', 'B' => '引力降至零', 'C' => '净外力等于零 (Net Force = 0)', 'D' => '惯性指向向上']
        ],
        [
            'correct' => 'A',
            'q_th' => '9. แรงเค้นเฉือน (Shear Stress) ที่ของไหลกระทำต่อเซลล์บุผนังหลอดเลือด คำนวณจากความสัมพันธ์ในข้อใด?',
            'q_en' => '9. The shear stress exerted by fluid on vascular endothelial cells is calculated as:',
            'q_zh' => '9. 液体施加于血管内皮细胞的剪切应力（Shear Stress）计算为：',
            'opts_th' => ['A' => 'แรงขนานต่อหนึ่งหน่วยพื้นที่ผิว', 'B' => 'แรงตั้งฉากคูณกับมวลเชิงปริมาตร', 'C' => 'งานลัพธ์หารด้วยระยะทางสากล', 'D' => 'มวลของเซลล์คูณกับความหนาแน่น'],
            'opts_en' => ['A' => 'Parallel force per unit surface area', 'B' => 'Normal force times volumetric mass', 'C' => 'Net work divided by distance', 'D' => 'Cell mass times density'],
            'opts_zh' => ['A' => '单位表面积上的平行作用力 (Parallel force per unit surface area)', 'B' => '法向力乘以体积质量', 'C' => '净功除以距离', 'D' => '细胞质量乘以密度']
        ],
        [
            'correct' => 'B',
            'q_th' => '10. เครื่องมือใดที่ใช้วัดแรงดึงผ่านการบิดงอของเจลโพลีเมอร์ เพื่อจำลองแรงกระทำของเซลล์ต่อเนื้อเยื่อรอบข้าง?',
            'q_en' => '10. Which technique measures cell forces by tracking polymer gel deformation under cellular traction?',
            'q_zh' => '10. 哪种技术通过追踪细胞拉力下聚合物凝胶的变形来测量细胞作用力？',
            'opts_th' => ['A' => 'เครื่องหมุนเหวี่ยงความเร็วสูง', 'B' => 'กล้องจุลทรรศน์วัดแรงดึงระดับเซลล์ (Traction Force Microscopy)', 'C' => 'เซ็นเซอร์วัดการนำไฟฟ้าสะสม', 'D' => 'โครมาโทกราฟีของเหลว'],
            'opts_en' => ['A' => 'Ultra-speed centrifuge', 'B' => 'Traction Force Microscopy (TFM)', 'C' => 'Cumulative electrical conductivity sensor', 'D' => 'Liquid chromatography'],
            'opts_zh' => ['A' => '超速离心机', 'B' => '牵引力显微镜 (Traction Force Microscopy)', 'C' => '累积电导率传感器', 'D' => '液相色谱仪']
        ]
    ];

    $matching_terms = [
        ['correct' => 'A', 'th' => '1. Inertia', 'en' => '1. Inertia', 'zh' => '1. 惯性'],
        ['correct' => 'B', 'th' => '2. Viscous Drag', 'en' => '2. Viscous Drag', 'zh' => '2. 粘滞阻力'],
        ['correct' => 'C', 'th' => '3. AFM Cantilever', 'en' => '3. AFM Cantilever', 'zh' => '3. AFM 微cantilever'],
        ['correct' => 'D', 'th' => '4. Shear Stress', 'en' => '4. Shear Stress', 'zh' => '4. 剪切应力'],
        ['correct' => 'E', 'th' => '5. Action-Reaction', 'en' => '5. Action-Reaction', 'zh' => '5. 作用力与反作用力'],
        ['correct' => 'F', 'th' => '6. Friction Coefficient', 'en' => '6. Friction Coefficient', 'zh' => '6. 摩擦系数'],
        ['correct' => 'G', 'th' => '7. Cell Adhesion', 'en' => '7. Cell Adhesion', 'zh' => '7. 细胞粘附力'],
        ['correct' => 'H', 'th' => '8. Terminal Velocity', 'en' => '8. Terminal Velocity', 'zh' => '8. 终端速度'],
        ['correct' => 'I', 'th' => '9. Traction Force', 'en' => '9. Traction Force', 'zh' => '9. 细胞牵引力'],
        ['correct' => 'J', 'th' => '10. Hooke\'s Law', 'en' => '10. Hooke\'s Law', 'zh' => '10. 胡克定律']
    ];

    $matching_defs = [
        'A' => ['th' => 'สมบัติของวัตถุในการต้านการเปลี่ยนแปลงสภาพการเคลื่อนที่ (กฎข้อที่ 1)', 'en' => 'Property of matter to resist changes in its state of motion (Newton\'s 1st Law)', 'zh' => '物质抵抗其运动状态改变的性质（牛顿第一定律）'],
        'B' => ['th' => 'แรงต้านการเคลื่อนที่ของวัตถุภายในของเหลวหนืด มีผลสูงมากในระดับไมครอน', 'en' => 'Frictional resistance force acting against cells in highly viscous fluids', 'zh' => '在粘性液体中阻碍微观细胞运动的摩擦阻力'],
        'C' => ['th' => 'คานรับแรงขนาดเล็กที่เบนตัวได้เพื่อวัดแรงผลักระดับพิโกนิวตัน', 'en' => 'Micro-scale beam that deflects to record pico-Newton forces', 'zh' => '发生微弯曲以记录皮牛级微弱作用力的微型悬臂梁'],
        'D' => ['th' => 'แรงเค้นที่กระทำขนานกับผิวสัมผัส เช่น เลือดไหลผ่านหลอดเลือด', 'en' => 'Parallel force component acting per unit area of a cell surface', 'zh' => '作用于细胞表面单位面积上的平行应力，如血管壁受血液冲刷'],
        'E' => ['th' => 'แรงสองแรงที่มีขนาดเท่ากันแต่ทิศตรงข้ามเมื่อสองวัตถุมีปฏิสัมพันธ์กัน (กฎข้อที่ 3)', 'en' => 'Simultaneous equal and opposite forces between interacting objects (Newton\'s 3rd Law)', 'zh' => '相互作用物体之间同时产生的等值反向力对（牛顿第三定律）'],
        'F' => ['th' => 'อัตราส่วนเชิงตัวเลขระหว่างแรงเสียดทานกับแรงกดในแนวตั้งฉาก', 'en' => 'Dimensionless ratio of friction force to normal force in joints or interfaces', 'zh' => '摩擦力与垂直法向力之比，用于表征界面摩擦特征'],
        'G' => ['th' => 'แรงชีวภาพที่ตรึงให้โครงสร้างของเซลล์ยึดติดกับวัสดุรองรับ', 'en' => 'Biological force binding a cell to the extracellular matrix or surfaces', 'zh' => '使细胞能够固定附着于基质表面或相邻细胞的生物学作用力'],
        'H' => ['th' => 'ความเร็วคงที่ขณะตกตะกอนภายใต้แรงลัพธ์ที่เป็นศูนย์', 'en' => 'Constant velocity reached when drag forces balance gravity and buoyancy', 'zh' => '当粘滞阻力、重力和浮力达到平衡时达到的恒定沉降速度'],
        'I' => ['th' => 'แรงเชิงกลที่เซลล์ส่งผ่านไปยังรอบข้างเพื่อคืบคลานหรือยึดเกาะ', 'en' => 'Force exerted by a migrating cell onto its matrix substratum', 'zh' => '迁移中的细胞对周围细胞外基质施加的机械牵引力'],
        'J' => ['th' => 'แรงคืนตัวของคานสปริงแปรผันตรงเชิงเส้นกับการกระจัดที่เบนไป', 'en' => 'Physical principle where spring restoring force scales linearly with displacement', 'zh' => '弹簧（如AFM悬臂）恢复力与形变量成正比的物理定律']
    ];

    seed_chapter_quiz($db, 4, $mcqs, $matching_terms, $matching_defs);
}

// ──────────────────────────────────────────────────────────────────
// CHAPTER 5: โมเมนตัม การดล และการชนในระดับจุลภาค (Momentum, Impulse & Collisions)
// ──────────────────────────────────────────────────────────────────
function seed_chapter_5_quiz($db) {
    $mcqs = [
        [
            'correct' => 'A',
            'q_th' => '1. ปริมาณใดที่บอกความพยายามในการเคลื่อนที่ของเซลล์ เกิดจากผลคูณระหว่างมวลของเซลล์กับความเร็วของมัน?',
            'q_en' => '1. Which physical quantity represents the moving effort of a cell, defined as the product of cell mass and its velocity?',
            'q_zh' => '1. 哪个物理量表示细胞的运动冲力，定义为细胞质量与其速度的乘积？',
            'opts_th' => ['A' => 'โมเมนตัมเชิงเส้น (Linear Momentum)', 'B' => 'การดล (Impulse)', 'C' => 'พลังงานศักย์', 'D' => 'ความดันเลือด'],
            'opts_en' => ['A' => 'Linear Momentum', 'B' => 'Impulse', 'C' => 'Potential energy', 'D' => 'Blood pressure'],
            'opts_zh' => ['A' => '线性动量 (Linear Momentum)', 'B' => '冲量 (Impulse)', 'C' => '势能', 'D' => '血压']
        ],
        [
            'correct' => 'B',
            'q_th' => '2. ในเครื่อง Flow Cytometer การจัดเรียงเซลล์ให้ไหลทีละเซลล์ตรงกลางลำของไหล (Hydrodynamic Focusing) อาศัยโมเมนตัมของอะไรช่วยบีบรูปร่างการไหล?',
            'q_en' => '2. In a Flow Cytometer, aligning cells in a single file down the center (Hydrodynamic Focusing) relies on the momentum of which fluid?',
            'q_zh' => '2. 在流式细胞仪中，将细胞对齐在流束中心单列流动（流体动力学聚焦）主要依赖于哪种流体的动量来挤压流态？',
            'opts_th' => ['A' => 'ของไหลตัวอย่างเซลล์', 'B' => 'ของไหลห่อหุ้มภายนอก (Sheath Fluid)', 'C' => 'น้ำมันปิโตรเลียมหนัก', 'D' => 'ก๊าซฮีเลียมแรงดันสูง'],
            'opts_en' => ['A' => 'Cell sample fluid', 'B' => 'Sheath Fluid', 'C' => 'Heavy petroleum oil', 'D' => 'High-pressure helium gas'],
            'opts_zh' => ['A' => '细胞样本流体', 'B' => '鞘流液 (Sheath Fluid)', 'C' => '重石油重油', 'D' => '高压氦气']
        ],
        [
            'correct' => 'A',
            'q_th' => '3. การชนกันระหว่างสองอนุภาคเล็กในตัวกลางหนืดแล้วเด้งแยกกันโดยพลังงานจลน์ลัพธ์ไม่สูญเสีย จัดเป็นการชนประเภทใด?',
            'q_en' => '3. A collision between two microscopic particles in a medium where they bounce off with no net loss in kinetic energy is classified as:',
            'q_zh' => '3. 两个微观粒子在介质中碰撞并弹开，且总动能无损失，这种碰撞被归类为：',
            'opts_th' => ['A' => 'การชนแบบยืดหยุ่นสมบูรณ์ (Elastic Collision)', 'B' => 'การชนแบบไม่ยืดหยุ่น', 'C' => 'การชนแบบละลายตัว', 'D' => 'การสลายตัวของนิวเคลียส'],
            'opts_en' => ['A' => 'Perfect Elastic Collision', 'B' => 'Inelastic Collision', 'C' => 'Dissolving collision', 'D' => 'Nuclear decay'],
            'opts_zh' => ['A' => '完全弹性碰撞 (Elastic Collision)', 'B' => '非弹性碰撞', 'C' => '熔合碰撞', 'D' => '核衰变']
        ],
        [
            'correct' => 'C',
            'q_th' => '4. เครื่องคัดแยกเซลล์ประสิทธิภาพสูง (FACS) ใช้กลไกใดในการเบี่ยงเบนทิศทางเคลื่อนที่ของหยดของไหลที่มีเซลล์เป้าหมายหลังจากตรวจวัดด้วยเลเซอร์?',
            'q_en' => '4. Fluorescence-Activated Cell Sorting (FACS) uses which physical mechanism to deflect drops containing target cells?',
            'q_zh' => '4. 荧光激活细胞分选仪（FACS）利用哪种物理机制来偏转含有目标细胞的液滴运动方向？',
            'opts_th' => ['A' => 'แรงตึงผิวสะสม', 'B' => 'แรงหมุนของใบพัดลม', 'C' => 'แรงไฟฟ้าสถิตจากสนามไฟฟ้า (Electrostatic Force)', 'D' => 'แรงกดอากาศแบบบีบ'],
            'opts_en' => ['A' => 'Surface tension buildup', 'B' => 'Fan blade rotation force', 'C' => 'Electrostatic Force from electric fields', 'D' => 'Pneumatic compression force'],
            'opts_zh' => ['A' => '累积表面张力', 'B' => '风扇叶片旋转力', 'C' => '电场产生的静电力 (Electrostatic Force)', 'D' => '气动压缩力']
        ],
        [
            'correct' => 'B',
            'q_th' => '5. การเปลี่ยนแปลงโมเมนตัมของเซลล์เมื่อชนสิ่งกีดขวางในช่วงเวลาสั้นๆ เรียกว่าอะไร?',
            'q_en' => '5. The change in a cell\'s momentum during a short-duration collision with a barrier is called:',
            'q_zh' => '5. 细胞在与屏障发生短时间碰撞过程中动量的变化量称为什么？',
            'opts_th' => ['A' => 'ความดันเฉื่อย', 'B' => 'การดล (Impulse)', 'C' => 'พลังงานจลน์คงค้าง', 'D' => 'สัมประสิทธิ์ความเสียดทาน'],
            'opts_en' => ['A' => 'Inertial pressure', 'B' => 'Impulse', 'C' => 'Residual kinetic energy', 'D' => 'Friction coefficient'],
            'opts_zh' => ['A' => '惯性压力', 'B' => '冲量 (Impulse)', 'C' => '剩余动能', 'D' => '摩擦系数']
        ],
        [
            'correct' => 'A',
            'q_th' => '6. ตามกฎการอนุรักษ์โมเมนตัมเชิงเส้น แรงลัพธ์ภายนอกที่กระทำต่อระบบที่ไม่มีการรบกวนต้องมีค่าเท่าใด โมเมนตัมรวมจึงจะคงตัว?',
            'q_en' => '6. Under the law of conservation of momentum, what must the net external force acting on the system be for total momentum to remain constant?',
            'q_zh' => '6. 根据动量守恒定律，系统所受的净外力必须是多少才能使总动量保持不变？',
            'opts_th' => ['A' => 'ศูนย์ (Zero)', 'B' => 'เท่ากับมวลรวม', 'C' => 'เท่ากับอัตราเร็วแสง', 'D' => 'เป็นบวกเสมอ'],
            'opts_en' => ['A' => 'Zero', 'B' => 'Equal to total mass', 'C' => 'Equal to speed of light', 'D' => 'Always positive'],
            'opts_zh' => ['A' => '零 (Zero)', 'B' => '等于总质量', 'C' => '等于光速', 'D' => '始终为正']
        ],
        [
            'correct' => 'D',
            'q_th' => '7. การจับยึดเซลล์ด้วยแสงเลเซอร์ (Optical Tweezers) อาศัยพฤติกรรมการถ่ายโอนสิ่งใดจากโฟตอนไปยังอนุภาคชีวภาพ?',
            'q_en' => '7. Optical tweezers trap biological cells by exploiting the transfer of which quantity from photons to the cell?',
            'q_zh' => '7. 光镊（Optical Tweezers）捕获生物细胞是利用了光子向细胞转移什么物理量？',
            'opts_th' => ['A' => 'ประจุไฟฟ้าบวก', 'B' => 'ความหนืดของแสง', 'C' => 'ความเร่งสเปกตรัม', 'D' => 'โมเมนตัมของโฟตอน (Photon Momentum)'],
            'opts_en' => ['A' => 'Positive electric charge', 'B' => 'Light viscosity', 'C' => 'Spectral acceleration', 'D' => 'Photon Momentum'],
            'opts_zh' => ['A' => '正电荷', 'B' => '光的粘滞度', 'C' => '光谱加速度', 'D' => '光子动量 (Photon Momentum)']
        ],
        [
            'correct' => 'B',
            'q_th' => '8. หากแบคทีเรียชนกับแบคทีเรียอีกตัวหนึ่งแล้วติดไปด้วยกันหลังการชน (ชนแบบไม่ยืดหยุ่นสมบูรณ์) พลังงานเชิงกลใดที่ลดลงอย่างเห็นได้ชัด?',
            'q_en' => '8. If two bacteria collide and stick together after collision (perfectly inelastic), which mechanical energy drops?',
            'q_zh' => '8. 如果两个细菌相撞并在碰撞后粘在一起（完全非弹性碰撞），哪种机械能会明显降低？',
            'opts_th' => ['A' => 'พลังงานเคมีสะสม', 'B' => 'พลังงานจลน์รวม (Kinetic Energy)', 'C' => 'พลังงานนิวเคลียร์แฝง', 'D' => 'ไม่มีพลังงานใดสูญเสีย'],
            'opts_en' => ['A' => 'Stored chemical energy', 'B' => 'Total Kinetic Energy', 'C' => 'Latent nuclear energy', 'D' => 'No energy loss'],
            'opts_zh' => ['A' => '储存的化学能', 'B' => '总动能 (Kinetic Energy)', 'C' => '潜伏核能', 'D' => '无能量损失']
        ],
        [
            'correct' => 'A',
            'q_th' => '9. การทำงานของเครื่องหมุนเหวี่ยงแยกตะกอนขนาดใหญ่และมวลต่างกัน อาศัยความแตกต่างของข้อใดในการแยกตัวเชิงพื้นที่?',
            'q_en' => '9. Sedimentation separation in a centrifuge based on mass size differences utilizes which physical difference?',
            'q_zh' => '9. 离心机利用什么物理差异，根据质量大小差异对悬浮细胞进行沉降分离？',
            'opts_th' => ['A' => 'โมเมนตัมเชิงมุมและความเฉื่อยมวล', 'B' => 'ความแรงของคลื่นเสียงแม่เหล็ก', 'C' => 'ความต้านทานไฟฟ้ากระแส', 'D' => 'ความหนาแน่นเชิงแสงเปล่า'],
            'opts_en' => ['A' => 'Angular momentum and mass inertia', 'B' => 'Electromagnetic sound wave strength', 'C' => 'AC electrical resistance', 'D' => 'Optical density only'],
            'opts_zh' => ['A' => '角动量与质量惯性', 'B' => '电磁声波强度', 'C' => '交流电电阻', 'D' => '仅光密度']
        ],
        [
            'correct' => 'C',
            'q_th' => '10. หากใช้แสงเลเซอร์คีบเซลล์ให้เคลื่อนที่ แรงผลักลัพธ์จากการสะท้อนและหักเหของแสงเกี่ยวข้องกับทิศทางโมเมนตัมโฟตอนตามกฎข้อใด?',
            'q_en' => '10. In laser-based cell trapping, the net force from light reflection and refraction follows which conservation law?',
            'q_zh' => '10. 在基于激光的细胞捕获中，光反射和折射产生的净力遵循什么守恒定律？',
            'opts_th' => ['A' => 'กฎการอนุรักษ์ประจุไฟฟ้า', 'B' => 'กฎการอนุรักษ์มลสาร', 'C' => 'กฎการอนุรักษ์โมเมนตัมรวม (Conservation of Momentum)', 'D' => 'กฎการขยายตัวความร้อน'],
            'opts_en' => ['A' => 'Law of conservation of charge', 'B' => 'Law of conservation of matter', 'C' => 'Law of conservation of total momentum', 'D' => 'Thermal expansion law'],
            'opts_zh' => ['A' => '电荷守恒定律', 'B' => '物质守恒定律', 'C' => '总动量守恒定律 (Conservation of Momentum)', 'D' => '热膨胀定律']
        ]
    ];

    $matching_terms = [
        ['correct' => 'A', 'th' => '1. Linear Momentum', 'en' => '1. Linear Momentum', 'zh' => '1. 线性动量'],
        ['correct' => 'B', 'th' => '2. Impulse', 'en' => '2. Impulse', 'zh' => '2. 冲量'],
        ['correct' => 'C', 'th' => '3. Hydrodynamic Focusing', 'en' => '3. Hydrodynamic Focusing', 'zh' => '3. 流体动力学聚焦'],
        ['correct' => 'D', 'th' => '4. FACS Sorting', 'en' => '4. FACS Sorting', 'zh' => '4. FACS 细胞分选'],
        ['correct' => 'E', 'th' => '5. Optical Tweezers', 'en' => '5. Optical Tweezers', 'zh' => '5. 光镊'],
        ['correct' => 'F', 'th' => '6. Photon Momentum', 'en' => '6. Photon Momentum', 'zh' => '6. 光子动量'],
        ['correct' => 'G', 'th' => '7. Elastic Collision', 'en' => '7. Elastic Collision', 'zh' => '7. 弹性碰撞'],
        ['correct' => 'H', 'th' => '8. Inelastic Collision', 'en' => '8. Inelastic Collision', 'zh' => '8. 非弹性碰撞'],
        ['correct' => 'I', 'th' => '9. Deflection Plate', 'en' => '9. Deflection Plate', 'zh' => '9. 偏转电极板'],
        ['correct' => 'J', 'th' => '10. Momentum Conservation', 'en' => '10. Momentum Conservation', 'zh' => '10. 动量守恒']
    ];

    $matching_defs = [
        'A' => ['th' => 'ผลคูณระหว่างมวลของเซลล์และเวกเตอร์ความเร็วเชิงเส้น ($p = mv$)', 'en' => 'Product of mass and linear velocity of an object ($p = mv$)', 'zh' => '物体的质量与线性速度向量的乘积（$p = mv$）'],
        'B' => ['th' => 'ผลคูณของแรงเฉลี่ยลัพธ์กับระยะเวลาของการสัมผัสชน ซึ่งเท่ากับโมเมนตัมที่เปลี่ยนไป', 'en' => 'Product of net force and collision time interval, equal to momentum change', 'zh' => '净作用力与碰撞时间间隔的乘积，等于动量变化量'],
        'C' => ['th' => 'การใช้โมเมนตัมของของไหลห่อหุ้มบีบตัวให้เซลล์เรียงแถวผ่านกล้องตรวจวัด', 'en' => 'Using fluid sheath momentum to compress cells into a single-file stream', 'zh' => '利用外鞘流的流体动量，将细胞样本流约束成单列流束的技术'],
        'D' => ['th' => 'การแยกประเภทชีวโมเลกุลในห้องแล็บผ่านปฏิสัมพันธ์ทางแรงไฟฟ้าสถิต', 'en' => 'Lab technique to sort biological cells using electrostatic deflection forces', 'zh' => '在实验室内利用静电偏转力对带电微滴中细胞进行快速分类分选的技术'],
        'E' => ['th' => 'เครื่องมือใช้แรงดันรังสีเลเซอร์ในการตรึงชีวโมเลกุลในสามมิติ', 'en' => 'Scientific apparatus using focused laser beam force to trap microparticles', 'zh' => '利用高聚焦激光束的光辐射压力在三维空间中无接触捕获微观颗粒的仪器'],
        'F' => ['th' => 'โมเมนตัมขนาดเล็กของแสงที่ถ่ายโอนสู่เซลล์เพื่อสร้างแรงคัดเลือกพิกัด', 'en' => 'Very small momentum carried by light particles, transferred to matter', 'zh' => '光子所携带的微弱动量，被物体吸收或反射时会产生光压'],
        'G' => ['th' => 'การชนที่พลังงานจลน์รวมลัพธ์ของระบบหลังการชนมีค่าคงตัวเท่าเดิม', 'en' => 'Collision where total kinetic energy remains constant after impact', 'zh' => '系统碰撞前后的总动能保持完全一致、无能量流失的碰撞'],
        'H' => ['th' => 'การชนที่สูญเสียพลังงานจลน์ลัพธ์บางส่วนเป็นพลังงานความร้อนหรือรูปอื่น', 'en' => 'Collision where some kinetic energy is converted into heat or other forms', 'zh' => '碰撞后部分动能转化为热能、声能或内能等其他形式的碰撞'],
        'I' => ['th' => 'แผ่นสนามไฟฟ้าความต่างศักย์สูงสำหรับเร่งเปลี่ยนทิศทางละอองใน FACS', 'en' => 'Electrostatic charging plates in FACS that guide droplet travel directions', 'zh' => '在FACS中利用高压静电场控制带电液滴落点方向的偏转金属板'],
        'J' => ['th' => 'กฎระบุว่าหากไม่มีแรงภายนอกกระทำ โมเมนตัมของระบบจุลภาคจะคงเดิม', 'en' => 'Physical law stating total momentum remains constant without net external forces', 'zh' => '表明在不受净外力作用下，封闭系统的总动量保持恒定不变的物理定律']
    ];

    seed_chapter_quiz($db, 5, $mcqs, $matching_terms, $matching_defs);
}

// ──────────────────────────────────────────────────────────────────
// CHAPTER 6: สมดุล ทอร์ก และสถาปัตยกรรมของสิ่งมีชีวิต (Static Equilibrium, Torque & Biological Architecture)
// ──────────────────────────────────────────────────────────────────
function seed_chapter_6_quiz($db) {
    $mcqs = [
        [
            'correct' => 'A',
            'q_th' => '1. ปริมาณทางฟิสิกส์ใดระบุแนวโน้มของแรงในการทำให้วัตถุหรือข้อต่อชีวภาพเกิดการหมุนรอบแกน?',
            'q_en' => '1. Which physical quantity represents the tendency of a force to cause rotation around a joint or axis?',
            'q_zh' => '1. 哪个物理量表示力使生物关节或物体绕特定轴线发生旋转的趋势？',
            'opts_th' => ['A' => 'ทอร์ก หรือ โมเมนต์ของแรง (Torque / Moment of Force)', 'B' => 'โมเมนตัมเชิงเส้น', 'C' => 'ความเค้นเฉือนเชิงปริมาตร', 'D' => 'พลังงานจลน์เชิงเส้น'],
            'opts_en' => ['A' => 'Torque / Moment of Force', 'B' => 'Linear momentum', 'C' => 'Volumetric shear stress', 'D' => 'Linear kinetic energy'],
            'opts_zh' => ['A' => '力矩 (Torque / Moment of Force)', 'B' => '线性动量', 'C' => '体积剪切应力', 'D' => '线性动能']
        ],
        [
            'correct' => 'C',
            'q_th' => '2. ข้อใดคือเงื่อนไขของสมดุลการหมุน (Rotational Equilibrium) สำหรับระบบคานหรือโครงสร้างกระดูก?',
            'q_en' => '2. What is the mathematical condition for rotational equilibrium in bone or lever structures?',
            'q_zh' => '2. 骨骼或杠杆系统达到旋转平衡（Rotational Equilibrium）的数学条件是什么？',
            'opts_th' => ['A' => 'ผลรวมของแรงภายนอกเป็นศูนย์', 'B' => 'ผลรวมของพลังงานเป็นศูนย์', 'C' => 'ผลรวมของทอร์กภายนอกรอบแกนใดๆ เป็นศูนย์ (Sum of Torques = 0)', 'D' => 'ความดันภายในกระดูกเป็นบวก'],
            'opts_en' => ['A' => 'Sum of external forces equals zero', 'B' => 'Sum of energy equals zero', 'C' => 'Sum of external torques around any axis equals zero (Sum of Torques = 0)', 'D' => 'Intra-bone pressure is positive'],
            'opts_zh' => ['A' => '外力之和为零', 'B' => '能量之和为零', 'C' => '绕任意轴的外力矩之和为零 (Sum of Torques = 0)', 'D' => '骨内压力为正']
        ],
        [
            'correct' => 'B',
            'q_th' => '3. โครงสร้างข้อต่อข้อศอกของมนุษย์ขณะถือดัมเบลล์ยกแขน จัดเป็นเครื่องกลคาน (Lever) อันดับประเภทใด?',
            'q_en' => '3. The human elbow joint mechanism while holding a weight acts as which class of lever?',
            'q_zh' => '3. 人类肘关节持重时的杠杆机械结构属于哪类杠杆（Lever）？',
            'opts_th' => ['A' => 'คานอันดับ 1 (First-class lever)', 'B' => 'คานอันดับ 3 (Third-class lever)', 'C' => 'คานอันดับ 2 (Second-class lever)', 'D' => 'คานประเภทอิสระซ้อนตัว'],
            'opts_en' => ['A' => 'First-class lever', 'B' => 'Third-class lever', 'C' => 'Second-class lever', 'D' => 'Stacked free-type lever'],
            'opts_zh' => ['A' => '第一类杠杆 (First-class lever)', 'B' => '第三类杠杆 (Third-class lever)', 'C' => '第二类杠杆 (Second-class lever)', 'D' => '多重自由叠加型杠杆']
        ],
        [
            'correct' => 'D',
            'q_th' => '4. ข้อใดอธิบายจุดศูนย์ถ่วง (Center of Gravity) ของร่างกายสิ่งมีชีวิตได้ถูกต้องที่สุด?',
            'q_en' => '4. Which definition of the Center of Gravity of a living body is most accurate?',
            'q_zh' => '4. 以下关于生命体“重心（Center of Gravity）”的定义哪项最准确？',
            'opts_th' => ['A' => 'จุดที่ไม่มีมวลกระดูกอยู่เลย', 'B' => 'จุดที่สะสมสนามแม่เหล็กมากที่สุด', 'C' => 'จุดที่อุณหภูมิร่างกายคงตัวสูงสุด', 'D' => 'จุดเสมือนที่เป็นที่รวมของน้ำหนักทั้งหมดของร่างกาย'],
            'opts_en' => ['A' => 'Point with zero bone mass', 'B' => 'Point of highest magnetic field accumulation', 'C' => 'Point of highest stable body temperature', 'D' => 'Virtual point where the body\'s total weight is concentrated'],
            'opts_zh' => ['A' => '骨质量为零的点', 'B' => '地磁场最高累积点', 'C' => '体温最高且最稳定的点', 'D' => '身体总重量等效集中的虚拟点']
        ],
        [
            'correct' => 'A',
            'q_th' => '5. แรงบิดหมุนเกลียวของมอเตอร์หมุนหางแบคทีเรีย (Flagellar Motor) เกิดจากการไหลย้อนผ่านเข้าของอนุภาคประจุใดผ่านเยื่อหุ้มเซลล์?',
            'q_en' => '5. The flagellar motor torque is driven by the transmembrane flow of which charged particles?',
            'q_zh' => '5. 驱动鞭毛马达旋转的力矩是由哪种带电粒子流跨膜流动驱动的？',
            'opts_th' => ['A' => 'โปรตอน ($H^+$) หรือ โซเดียมไอออน ($Na^+$)', 'B' => 'โมเลกุลคาร์บอนไดออกไซด์เปล่า', 'C' => 'โฟตอนแสงในเวลากลางวัน', 'D' => 'โปรตีนเอนไซม์ตัวนำไฟฟ้า'],
            'opts_en' => ['A' => 'Protons ($H^+$) or sodium ions ($Na^+$)', 'B' => 'Carbon dioxide molecules', 'C' => 'Daylight photons', 'D' => 'Electrical enzyme carrier proteins'],
            'opts_zh' => ['A' => '质子 ($H^+$) 或钠离子 ($Na^+$)', 'B' => '二氧化碳分子', 'C' => '日光光子', 'D' => '导电酶载体蛋白']
        ],
        [
            'correct' => 'B',
            'q_th' => '6. โครงสร้างเส้นใยพยุงรูปสามเหลี่ยมในเซลล์ที่ช่วยพยุงแรงอัดและแรงตึงร่วมกัน เรียกว่าแนวคิดสถาปัตยกรรมทางชีวภาพแบบใด?',
            'q_en' => '6. The biological architecture concept where cellular skeletal elements balance compression and tension forces is:',
            'q_zh' => '6. 细胞骨架元件在压力与张力间达到自平衡的生物力学结构学说称为什么？',
            'opts_th' => ['A' => 'ไฮโดรไดนามิกพาสซีฟ', 'B' => 'เทนเซกริตี (Tensegrity)', 'C' => 'พลาสติกดีฟอร์เมชัน', 'D' => 'ความแข็งเกร็งควอนตัม'],
            'opts_en' => ['A' => 'Hydrodynamic passive structuralism', 'B' => 'Tensegrity', 'C' => 'Plastic deformation matrix', 'D' => 'Quantum stiffness limit'],
            'opts_zh' => ['A' => '流体动力学被动结构', 'B' => '张拉整体结构 (Tensegrity)', 'C' => '塑性变形基质', 'D' => '量子刚度极限']
        ],
        [
            'correct' => 'C',
            'q_th' => '7. อัตราส่วนของแรงภายในโครงสร้างกระดูกต่อหน่วยพื้นที่หน้าตัดต้านทานแรง เรียกว่าปริมาณใด?',
            'q_en' => '7. The ratio of internal mechanical force in a bone to its cross-sectional area resisting load is:',
            'q_zh' => '7. 骨骼内部承受力与其抵抗载荷的横截面积的比值被定义为什么？',
            'opts_th' => ['A' => 'ความเครียด (Strain)', 'B' => 'โมดูลัสความเฉลี่ย', 'C' => 'ความเค้น (Stress)', 'D' => 'แรงตึงกระแสไฟฟ้า'],
            'opts_en' => ['A' => 'Strain', 'B' => 'Mean modulus', 'C' => 'Stress', 'D' => 'Electric current tension'],
            'opts_zh' => ['A' => '应变 (Strain)', 'B' => '平均模量', 'C' => '应力 (Stress)', 'D' => '电流张力']
        ],
        [
            'correct' => 'A',
            'q_th' => '8. เมื่อยืดโมเลกุล DNA ด้วยแรงดึงคู่ขนานจนเกิดแรงบิดภายใน อัตราส่วนความเครียดต่อหน่วยความยาวเชิงทอร์กคำนวณตามกฎใด?',
            'q_en' => '8. Stretching and twisting DNA molecules using tension involves which rotational elasticity law?',
            'q_zh' => '8. 拉伸和扭转DNA双螺旋结构导致内部扭角，这符合哪种旋转弹性定律？',
            'opts_th' => ['A' => 'กฎความเค้นทอร์กเชิงมุม', 'B' => 'กฎพาสคัลแรงดันเหลว', 'C' => 'กฎการอนุรักษ์ชาร์จสะสม', 'D' => 'กฎก๊าซในอุดมคติ'],
            'opts_en' => ['A' => 'Angular torque elasticity law', 'B' => 'Pascal\'s hydrostatic law', 'C' => 'Law of conservation of charge', 'D' => 'Ideal gas law'],
            'opts_zh' => ['A' => '角弹性力矩定律 (Angular torque elasticity law)', 'B' => '帕斯卡液体静压定律', 'C' => '电荷守恒定律', 'D' => '理想气体定律']
        ],
        [
            'correct' => 'B',
            'q_th' => '9. ความเครียด (Strain) ทางฟิสิกส์เชิงโครงสร้างระบุการเปลี่ยนแปลงทางเรขาคณิตอย่างไร?',
            'q_en' => '9. What geometrical change does structural "Strain" represent?',
            'q_zh' => '9. 结构物理学中的“应变（Strain）”表征了怎样的几何变化？',
            'opts_th' => ['A' => 'การเปลี่ยนอุณหภูมิผิวของกระดูก', 'B' => 'สัดส่วนความยาวที่เปลี่ยนไปต่อความยาวเริ่มต้น (Fractional deformation)', 'C' => 'มวลที่ยุบตัวเชิงปริมาตร', 'D' => 'ความเร็วสัมบูรณ์ของปลายคาน'],
            'opts_en' => ['A' => 'Temperature change in bone surface', 'B' => 'Ratio of change in length to original length (Fractional deformation)', 'C' => 'Volumetric collapse of mass', 'D' => 'Absolute velocity of beam tip'],
            'opts_zh' => ['A' => '骨表面的温度变化', 'B' => '形变量与原始长度之比 (Fractional deformation)', 'C' => '体积塌陷的质量', 'D' => '悬臂端部的绝对速度']
        ],
        [
            'correct' => 'C',
            'q_th' => '10. เพื่อรักษาเสถียรภาพความสมดุลกลของร่างกายมนุษย์ เส้นแนวดิ่งที่ลากผ่านจุดศูนย์ถ่วงของร่างกาย (Line of Gravity) จะต้องตกลงในบริเวณใด?',
            'q_en' => '10. To maintain mechanical stability in human standing posture, the line of gravity must fall within which region?',
            'q_zh' => '10. 为了维持人体站姿的力学稳定性，重心垂线（Line of Gravity）必须落入哪个区域？',
            'opts_th' => ['A' => 'นอกฐานสัมผัสพื้น', 'B' => 'ระดับเดียวกับหัวเข่าขวา', 'C' => 'ภายในฐานรองรับสัมผัสพื้น (Base of Support)', 'D' => 'จุดสัมผัสปลายนิ้วเท้าซ้าย'],
            'opts_en' => ['A' => 'Outside the boundary of foot contact', 'B' => 'In line with the right knee joint', 'C' => 'Inside the Base of Support', 'D' => 'Point of contact of left toe tip'],
            'opts_zh' => ['A' => '脚接触边界外', 'B' => '与右膝关节对齐处', 'C' => '支撑面基座内部 (Base of Support)', 'D' => '左脚趾尖接触点']
        ]
    ];

    $matching_terms = [
        ['correct' => 'A', 'th' => '1. Torque', 'en' => '1. Torque', 'zh' => '1. 力矩'],
        ['correct' => 'B', 'th' => '2. Rotational Equilibrium', 'en' => '2. Rotational Equilibrium', 'zh' => '2. 旋转平衡'],
        ['correct' => 'C', 'th' => '3. Center of Gravity', 'en' => '3. Center of Gravity', 'zh' => '3. 重心'],
        ['correct' => 'D', 'th' => '4. Third-class Lever', 'en' => '4. Third-class Lever', 'zh' => '4. 第三类杠杆'],
        ['correct' => 'E', 'th' => '5. Flagellar Motor Torque', 'en' => '5. Flagellar Motor Torque', 'zh' => '5. 鞭毛马达力矩'],
        ['correct' => 'F', 'th' => '6. Mechanical Stress', 'en' => '6. Mechanical Stress', 'zh' => '6. 力学应力'],
        ['correct' => 'G', 'th' => '7. Mechanical Strain', 'en' => '7. Mechanical Strain', 'zh' => '7. 力学应变'],
        ['correct' => 'H', 'th' => '8. Tensegrity', 'en' => '8. Tensegrity', 'zh' => '8. 张拉整体'],
        ['correct' => 'I', 'th' => '9. Base of Support', 'en' => '9. Base of Support', 'zh' => '9. 支撑基底'],
        ['correct' => 'J', 'th' => '10. DNA Torsion', 'en' => '10. DNA Torsion', 'zh' => '10. DNA 扭转']
    ];

    $matching_defs = [
        'A' => ['th' => 'ผลคูณเชิงเวกเตอร์ของแรงกับระยะทางตั้งฉากจากแกนหมุนไปยังแนวแรง ($T = r \\times F$)', 'en' => 'Vector product of force and perpendicular distance from pivot axis ($T = r \\times F$)', 'zh' => '力与旋转轴线垂直距离的矢量积（$T = r \\times F$）'],
        'B' => ['th' => 'สภาวะที่วัตถุไม่มีการเร่งความเร็วในการหมุน โดยผลรวมของทอร์กภายนอกเป็นศูนย์', 'en' => 'State where rotational acceleration is zero due to balanced net external torques', 'zh' => '因净外力矩平衡而使转动加速度为零的状态'],
        'C' => ['th' => 'จุดเสมือนที่เสมือนน้ำหนักลัพธ์ทั้งหมดต้านแรงโน้มถ่วงกระทำจุดเดียว', 'en' => 'Virtual point in an object where its total weight is assumed to act', 'zh' => '物体或生命体所受重力合力的集中等效作用点'],
        'D' => ['th' => 'คานประเภทที่มีจุดออกแรงพยายามอยู่ตรงกลางระหว่างจุดหมุนและแรงต้าน เช่น แขนท่อนปลาย', 'en' => 'Lever system where effort force is applied between fulcrum and load', 'zh' => '动力作用点位于支点与阻力作用点之间的杠杆类型，如前臂'],
        'E' => ['th' => 'แรงหมุนของหางแบคทีเรียที่เกิดจากแรงขับประจุไออนลอยผ่านรูโปรตีนข้ามขอบเซลล์', 'en' => 'Rotational drive of flagella powered by proton concentration flow channels', 'zh' => '由质子或钠离子流过通道蛋白产生的分子马达驱动旋转力矩'],
        'F' => ['th' => 'อัตราส่วนแรงภายในเนื้อวัสดุกระดูกต่อหน่วยพื้นที่ผิวต้านทานแรง ($F/A$)', 'en' => 'Internal mechanical force acting per unit cross-sectional area of bone ($F/A$)', 'zh' => '骨骼或生物材料内单位面积上分布的内力（$F/A$）'],
        'G' => ['th' => 'ความยาวการเสียรูปทรงทางเรขาคณิตที่เบี่ยงเบนไปเทียบกับมิติความยาวแรกเริ่ม', 'en' => 'Fractional deformation change in length relative to original length', 'zh' => '材料受拉压形变后的形变量与原始尺度之比，无量纲'],
        'H' => ['th' => 'สถาปัตยกรรมโครงสร้างพยุงตัวเองด้วยสายเคเบิลตึงและท่อรับแรงอัด เช่น โครงเซลล์', 'en' => 'Stable architecture balanced by continuous tension and discontinuous compression', 'zh' => '由连续拉应力构件与不连续压应力构件平衡支撑的稳定建筑结构系统'],
        'I' => ['th' => 'พื้นที่รอบนอกใต้จุดสัมผัสของเท้าทั้งสองกับพื้นซึ่งใช้จำกัดสมดุลลอยตัว', 'en' => 'Geometric area bounded by the outer perimeter of contact points on the ground', 'zh' => '由身体与地面接触点外围边界所包围的几何面积支撑范围'],
        'J' => ['th' => 'แรงต้านเชิงบิดเกลียวของเส้นคู่ดีเอ็นเอเมื่อถูกจัดโครงสร้างเชิงพื้นที่', 'en' => 'Elastic twisting resistance of the DNA double helix structure under torsion', 'zh' => 'DNA双螺旋超螺旋结构在空间形变中所表现的扭转弹性抗力']
    ];

    seed_chapter_quiz($db, 6, $mcqs, $matching_terms, $matching_defs);
}

// ──────────────────────────────────────────────────────────────────
// CHAPTER 7: งาน พลังงาน และเศรษฐศาสตร์ของเซลล์ (Work, Energy & Cellular Economics)
// ──────────────────────────────────────────────────────────────────
function seed_chapter_7_quiz($db) {
    $mcqs = [
        [
            'correct' => 'A',
            'q_th' => '1. งานเชิงกล (Mechanical Work) ในทางฟิสิกส์ถูกนิยามด้วยสมการความสัมพันธ์ใด?',
            'q_en' => '1. In physics, how is mechanical work mathematically defined?',
            'q_zh' => '1. 在物理学中，机械功（Mechanical Work）是如何数学定义的？',
            'opts_th' => ['A' => '$W = F \\cdot d \\cos \\theta$', 'B' => '$W = mgh$', 'C' => '$W = \\frac{1}{2}mv^2$', 'D' => '$W = P \\Delta V$'],
            'opts_en' => ['A' => '$W = F \\cdot d \\cos \\theta$', 'B' => '$W = mgh$', 'C' => '$W = \\frac{1}{2}mv^2$', 'D' => '$W = P \\Delta V$'],
            'opts_zh' => ['A' => '$W = F \\cdot d \\cos \\theta$', 'B' => '$W = mgh$', 'C' => '$W = \\frac{1}{2}mv^2$', 'D' => '$W = P \\Delta V$']
        ],
        [
            'correct' => 'B',
            'q_th' => '2. พลังงานรูปใดที่สะสมอยู่ในความต่างศักย์ความเข้มข้นของไฮโดรเจนไอออนข้ามเยื่อหุ้มเซลล์ (Proton Gradient)?',
            'q_en' => '2. Which form of energy is stored in the hydrogen ion concentration gradient across cell membranes?',
            'q_zh' => '2. 跨膜氢离子浓度梯度（Proton Gradient）中储存的是哪种能量形式？',
            'opts_th' => ['A' => 'พลังงานจลน์ลัพธ์เชิงเส้น', 'B' => 'พลังงานศักย์เคมีไฟฟ้า (Electrochemical Potential Energy)', 'C' => 'พลังงานนิวเคลียร์แฝง', 'D' => 'พลังงานความร้อนสัมพัทธ์'],
            'opts_en' => ['A' => 'Net linear kinetic energy', 'B' => 'Electrochemical Potential Energy', 'C' => 'Latent nuclear energy', 'D' => 'Relative thermal energy'],
            'opts_zh' => ['A' => '净线性动能', 'B' => '电化学势能 (Electrochemical Potential Energy)', 'C' => '潜伏核能', 'D' => '相对热能']
        ],
        [
            'correct' => 'C',
            'q_th' => '3. งานเชิงกลลัพธ์ที่เกิดขึ้นจากการสลายพันธะของสารพลังงานสูง ATP 1 โมเลกุล ถูกส่งไปขับเคลื่อนอะไร?',
            'q_en' => '3. The mechanical work generated from the hydrolysis of one ATP molecule is primary used to power:',
            'q_zh' => '3. 水解一个ATP高能分子产生的机械功主要用于驱动什么？',
            'opts_th' => ['A' => 'การขยายตัวของก๊าซในตู้บ่ม', 'B' => 'การละลายผลึกเกลือรอบเซลล์', 'C' => 'การก้าวเดินเชิงกลของโปรตีนขนส่ง (Molecular Motors)', 'D' => 'การหักเหแสงของกระจกตา'],
            'opts_en' => ['A' => 'Gas expansion in incubators', 'B' => 'Dissolution of external salt crystals', 'C' => 'The mechanical steps of motor proteins (Molecular Motors)', 'D' => 'Corneal light refraction'],
            'opts_zh' => ['A' => '培养箱内的气体膨胀', 'B' => '外部盐晶体的溶解', 'C' => '分子马达（Molecular Motors）的机械迈步', 'D' => '角膜折光']
        ],
        [
            'correct' => 'B',
            'q_th' => '4. พลังงานจลน์ (Kinetic Energy) ของอนุภาคชีวสารขนาดเล็ก แปรผันตรงกับตัวแปรทางจลนศาสตร์ข้อใด?',
            'q_en' => '4. The kinetic energy of a moving biological microparticle is directly proportional to:',
            'q_zh' => '4. 运动中生物微粒的动能直接与哪个运动学变量成正比？',
            'opts_th' => ['A' => 'กำลังหนึ่งของเวลาในการเคลื่อน', 'B' => 'กำลังสองของความเร็วเชิงเส้น ($v^2$)', 'C' => 'รากที่สองของความเร่ง', 'D' => 'ความดันออสโมติกเชิงพื้นที่'],
            'opts_en' => ['A' => 'First power of time elapsed', 'B' => 'The square of its velocity ($v^2$)', 'C' => 'Square root of acceleration', 'D' => 'Spatial osmotic pressure'],
            'opts_zh' => ['A' => '所用时间的一次方', 'B' => '速度的平方 ($v^2$)', 'C' => '加速度的平方根', 'D' => '空间渗透压']
        ],
        [
            'correct' => 'A',
            'q_th' => '5. การอนุรักษ์พลังงานในสิ่งมีชีวิต หมายความว่าพลังงานลัพธ์เชิงฟิสิกส์สามารถเปลี่ยนแปลงได้ในลักษณะใด?',
            'q_en' => '5. Energy conservation in living cells implies that physical energy can change in which way?',
            'q_zh' => '5. 活细胞中的能量守恒意味着物理能量可以以何种方式发生改变？',
            'opts_th' => ['A' => 'เปลี่ยนรูปพลังงานจากรูปหนึ่งไปอีกรูปหนึ่งได้ แต่สร้างใหม่หรือทำลายไม่ได้', 'B' => 'สลายหายตัวไปอย่างไร้ร่องรอย', 'C' => 'เพิ่มพูนมวลได้ด้วยการอยู่เฉยๆ', 'D' => 'แปรสภาพเป็นความชื้นได้โดยตรง'],
            'opts_en' => ['A' => 'Transformed from one form to another, but cannot be created or destroyed', 'B' => 'Disappear without trace', 'C' => 'Increase its total mass by remaining idle', 'D' => 'Directly convert into humidity'],
            'opts_zh' => ['A' => '从一种形式转化为另一种形式，但不能被创造或消灭', 'B' => '凭空消失', 'C' => '通过保持闲置来增加其总质量', 'D' => '直接转化为湿度']
        ],
        [
            'correct' => 'A',
            'q_th' => '6. การเคลื่อนย้ายไอออนจากบริเวณความเข้มข้นต่ำไปยังสูงผ่านโปรตีนขนส่งแบบ Active Transport ต้องอาศัยพลังงานขับเคลื่อนเพื่อทำงานต้านแรงข้อใด?',
            'q_en' => '6. Active transport pump proteins moving ions from low to high concentration do mechanical work against:',
            'q_zh' => '6. 主动运输泵蛋白将离子从低浓度转移到高浓度时，需克服什么进行机械做功？',
            'opts_th' => ['A' => 'แรงเกรเดียนต์เคมีไฟฟ้า (Electrochemical Gradient Force)', 'B' => 'แรงเสียดทานจลน์ของไขมัน', 'C' => 'แรงโน้มถ่วงลัพธ์ของโลก', 'D' => 'แรงขับออสโมติกเชิงขั้ว'],
            'opts_en' => ['A' => 'Electrochemical Gradient Force', 'B' => 'Kinetic lipid friction force', 'C' => 'Net gravitational force of Earth', 'D' => 'Polar osmotic drive force'],
            'opts_zh' => ['A' => '电化学梯度阻力 (Electrochemical Gradient Force)', 'B' => '脂质动摩擦力', 'C' => '净重力', 'D' => '极性渗透驱动力']
        ],
        [
            'correct' => 'C',
            'q_th' => '7. อุปกรณ์คีบด้วยแสง (Optical Tweezers) ใช้แสงทำความดีในการดักจับเซลล์ โดยสามารถสร้างบ่อพลังงานศักย์ชนิดใดต้านแรงกระเจิงแสง?',
            'q_en' => '7. In optical trapping, what kind of potential energy well is created by the light intensity gradient to trap cells?',
            'q_zh' => '7. 在光阱中，光强梯度会创造哪种势能阱来捕获细胞并对抗散射力？',
            'opts_th' => ['A' => 'บ่อศักย์นิวเคลียร์', 'B' => 'บ่อความร้อนสะสม', 'C' => 'บ่อศักย์ความชันของสนามแสง (Optical Potential Well)', 'D' => 'ช่องอุณหภูมิคงที่'],
            'opts_en' => ['A' => 'Nuclear potential well', 'B' => 'Cumulative thermal well', 'C' => 'Optical Potential Well created by intensity gradients', 'D' => 'Isothermal chamber'],
            'opts_zh' => ['A' => '核势阱', 'B' => '累积热阱', 'C' => '由光强梯度产生的光势阱 (Optical Potential Well)', 'D' => '等温室']
        ],
        [
            'correct' => 'D',
            'q_th' => '8. ประสิทธิภาพพลังงาน (Energy Efficiency) เชิงความร้อนของกระบวนการสลายสารอาหารในเซลล์ แสดงถึงอะไร?',
            'q_en' => '8. Thermal energy efficiency of cellular respiration represents:',
            'q_zh' => '8. 细胞呼吸的热能效率（Energy Efficiency）代表：',
            'opts_th' => ['A' => 'สัดส่วนพลังงานที่ปล่อยออกมาเฉยๆ', 'B' => 'ปริมาณมวลคาร์บอนที่สูญเสียไป', 'C' => 'สัดส่วนโปรตอนต่อความต่างศักย์', 'D' => 'สัดส่วนพลังงานที่เป็นประโยชน์ที่เก็บได้ในรูป ATP ต่อพลังงานสารอาหารตั้งต้นทั้งหมด'],
            'opts_en' => ['A' => 'Ratio of energy simply released', 'B' => 'Mass of carbon lost', 'C' => 'Proton ratio to membrane potential', 'D' => 'Ratio of useful energy stored in ATP relative to the total chemical energy in feedstock'],
            'opts_zh' => ['A' => '直接释放能量的比率', 'B' => '损失的碳质量', 'C' => '质子与膜电位的比率', 'D' => '储存在ATP中的有效能量占原料中总化学能的比率']
        ],
        [
            'correct' => 'B',
            'q_th' => '9. งานลัพธ์เชิงฟิสิกส์มีหน่วยวัดพื้นฐานในระบบ SI เป็นอย่างไร?',
            'q_en' => '9. What is the fundamental SI unit of physical work?',
            'q_zh' => '9. 物理学中功的基本国际单位（SI）是什么？',
            'opts_th' => ['A' => 'วัตต์ ($W$)', 'B' => 'จูล ($J$)', 'C' => 'นิวตัน ($N$)', 'D' => 'ปาสกาล ($Pa$)'],
            'opts_en' => ['A' => 'Watts ($W$)', 'B' => 'Joules ($J$)', 'C' => 'Newtons ($N$)', 'D' => 'Pascals ($Pa$)'],
            'opts_zh' => ['A' => '瓦特 ($W$)', 'B' => '焦耳 ($J$)', 'C' => '牛顿 ($N$)', 'D' => '帕斯卡 ($Pa$)']
        ],
        [
            'correct' => 'A',
            'q_th' => '10. งานเชิงกลลัพธ์ในการดันของเหลวผ่านผนังเยื่อกรองเซลล์ มีความสัมพันธ์โดยตรงกับปริมาณคู่ใด?',
            'q_en' => '10. The mechanical work involved in pushing fluid across cell membrane filtration barriers is determined by:',
            'q_zh' => '10. 推送液体跨越细胞膜过滤屏障所做的机械功由哪对物理量直接决定？',
            'opts_th' => ['A' => 'ความดันที่ต่างกันและปริมาตรของไหลที่ผ่าน', 'B' => 'มวลเซลล์และปริมาตรเมแทบอลิซึม', 'C' => 'ความต้านทานไฟฟ้ากระแสเฉลี่ย', 'D' => 'ความหนืดกับความเร็วคงตัว'],
            'opts_en' => ['A' => 'Pressure difference and volumetric fluid displaced', 'B' => 'Cell mass and metabolic volume', 'C' => 'Average electrical resistance', 'D' => 'Viscosity and terminal speed'],
            'opts_zh' => ['A' => '压力差和置换的液体体积 (Pressure difference and volume)', 'B' => '细胞质量和代谢体积', 'C' => '平均电阻', 'D' => '粘滞度和终端速度']
        ]
    ];

    $matching_terms = [
        ['correct' => 'A', 'th' => '1. Mechanical Work', 'en' => '1. Mechanical Work', 'zh' => '1. 机械功'],
        ['correct' => 'B', 'th' => '2. Kinetic Energy', 'en' => '2. Kinetic Energy', 'zh' => '2. 动能'],
        ['correct' => 'C', 'th' => '3. Potential Energy', 'en' => '3. Potential Energy', 'zh' => '3. 势能'],
        ['correct' => 'D', 'th' => '4. ATP Hydrolysis Work', 'en' => '4. ATP Hydrolysis Work', 'zh' => '4. ATP 水解做功'],
        ['correct' => 'E', 'th' => '5. Conservation of Energy', 'en' => '5. Conservation of Energy', 'zh' => '5. 能量守恒定律'],
        ['correct' => 'F', 'th' => '6. Optical Trap Depth', 'en' => '6. Optical Trap Depth', 'zh' => '6. 光阱深度'],
        ['correct' => 'G', 'th' => '7. Proton Motive Force', 'en' => '7. Proton Motive Force', 'zh' => '7. 质子动力势'],
        ['correct' => 'H', 'th' => '8. Metabolic Efficiency', 'en' => '8. Metabolic Efficiency', 'zh' => '8. 代谢能效'],
        ['correct' => 'I', 'th' => '9. Active Transport Work', 'en' => '9. Active Transport Work', 'zh' => '9. 主动运输做功'],
        ['correct' => 'J', 'th' => '10. Osmotic Work', 'en' => '10. Osmotic Work', 'zh' => '10. 渗透功']
    ];

    $matching_defs = [
        'A' => ['th' => 'แรงลัพธ์คูณกับการกระจัดในแนวทิศทางแรง ($W = F \\cdot s$)', 'en' => 'Force multiplied by displacement in the direction of the force ($W = F \\cdot s$)', 'zh' => '作用力与沿力方向位移的乘积（$W = F \\cdot s$）'],
        'B' => ['th' => 'พลังงานเคลื่อนที่ของเซลล์แปรผันตามมวลเซลล์และกำลังสองความเร็ว', 'en' => 'Energy associated with motion, proportional to mass and square of speed', 'zh' => '与运动相关的能量，比例于质量与速度平方'],
        'C' => ['th' => 'พลังงานสะสมในตัวระบบจากตำแหน่งหรือโครงสร้างเชิงเคมีฟิสิกส์', 'en' => 'Stored energy in a system due to spatial positioning or configuration', 'zh' => '系统中由于空间位置或构型而储存的能量'],
        'D' => ['th' => 'การปลดปล่อยงานเชิงฟิสิกส์จากพันธะฟอสเฟตในเซลล์เพื่อใช้ทำงานเชิงกล', 'en' => 'Release of physical work from cellular phosphate bonds to drive structures', 'zh' => '细胞磷酸键断裂释放功，用于驱动其他结构进行机械活动'],
        'E' => ['th' => 'กฎระบุว่าพลังงานสามารถเปลี่ยนแปลงรูปแบบได้แต่ค่ารวมทั้งหมดจะคงเดิม', 'en' => 'Principle that energy can transform states but total value is invariant', 'zh' => '能量可以转换状态但系统总值保持不变的物理原理'],
        'F' => ['th' => 'พลังงานขั้นต่ำที่ต้านแรงสะท้อนเลเซอร์เพื่อเก็บขังเซลล์ให้อยู่กับที่', 'en' => 'Minimum potential barrier keeping a cell stable against light scattering', 'zh' => '克服光散射力、维持细胞在阱中稳定所需的最小势垒深度'],
        'G' => ['th' => 'ศักย์ไฟฟ้าเคมีรวมของโปรตอนที่ขับเคลื่อนการสร้าง ATP ในเยื่อหุ้ม', 'en' => 'Combined electrochemical proton potential powering membrane ATP synthesis', 'zh' => '驱动跨膜ATP合成酶合成能量分子的跨膜质子电化学势能'],
        'H' => ['th' => 'อัตราส่วนพลังงานเชิงชีวเคมีที่เป็นประโยชน์ต่อพลังงานสลายสารเริ่มต้น', 'en' => 'Fraction of input biochemical energy captured in useful chemical bonds', 'zh' => '捕获为有用化学键能的输入生化能量所占的比例'],
        'I' => ['th' => 'งานเชิงกลที่จำเป็นในการดันไอออนต้านความลาดชันทางเคมีไฟฟ้า', 'en' => 'Mechanical work required to transport ions against electrochemical gradients', 'zh' => '将带电离子逆电化学梯度运送穿过细胞膜所做出的机械功'],
        'J' => ['th' => 'งานที่เกิดขึ้นจากการเคลื่อนย้ายตัวทำละลายผ่านแผ่นกรองกึ่งผ่าน', 'en' => 'Work performed in transport of solvent molecules across semi-permeable membranes', 'zh' => '溶剂分子逆浓度梯度跨越半透膜转移时所达到的机械能量转移']
    ];

    seed_chapter_quiz($db, 7, $mcqs, $matching_terms, $matching_defs);
}

// ──────────────────────────────────────────────────────────────────
// CHAPTER 8: กำลังและเครื่องกลอย่างง่ายในโลกจุลภาค (Power & Simple Machines in the Micro World)
// ──────────────────────────────────────────────────────────────────
function seed_chapter_8_quiz($db) {
    $mcqs = [
        [
            'correct' => 'A',
            'q_th' => '1. กำลังเชิงกล (Mechanical Power) ในทางฟิสิกส์ถูกนิยามด้วยปริมาณใด?',
            'q_en' => '1. In physics, how is mechanical power defined?',
            'q_zh' => '1. 在物理学中，机械功率（Mechanical Power）是如何定义的？',
            'opts_th' => ['A' => 'อัตราการทำงานเชิงกลต่อหน่วยเวลา (Work divided by time)', 'B' => 'ผลคูณของความเฉื่อยและความเร็ว', 'C' => 'ความดันต่อพื้นที่หน้าตัด', 'D' => 'มวลของตัววัตถุคูณกับคาบเวลา'],
            'opts_en' => ['A' => 'Rate of performing work over time', 'B' => 'Product of inertia and velocity', 'C' => 'Pressure per cross-sectional area', 'D' => 'Object mass multiplied by time period'],
            'opts_zh' => ['A' => '单位时间内做功的比率 (Work divided by time)', 'B' => '惯性与速度的乘积', 'C' => '单位横截面积上的压力', 'D' => '物体质量与时间的乘积']
        ],
        [
            'correct' => 'B',
            'q_th' => '2. โปรตีนขับเคลื่อน ไคนีซิน (Kinesin) ก้าวเดินบนเส้นใยไมโครทูบูลด้วยขนาดความยาวก้าวละกี่นาโนเมตร?',
            'q_en' => '2. The motor protein kinesin walks along microtubules in discrete steps of how many nanometers?',
            'q_zh' => '2. 驱动蛋白（Kinesin）沿微管单向迈步的步长是多少纳米？',
            'opts_th' => ['A' => '2 นาโนเมตร', 'B' => '8 นาโนเมตร', 'C' => '20 นาโนเมตร', 'D' => '100 นาโนเมตร'],
            'opts_en' => ['A' => '2 nanometers', 'B' => '8 nanometers', 'C' => '20 nanometers', 'D' => '100 nanometers'],
            'opts_zh' => ['A' => '2 纳米', 'B' => '8 纳米', 'C' => '20 纳米', 'D' => '100 纳米']
        ],
        [
            'correct' => 'C',
            'q_th' => '3. มอเตอร์โมเลกุลชนิดหมุนอย่างเอนไซม์ ATP Synthase อาศัยพลังงานขับเคลื่อนจากอะไรในการสร้าง ATP?',
            'q_en' => '3. The rotary molecular motor ATP synthase is powered by which gradient to synthesize ATP?',
            'q_zh' => '3. 旋转式分子马达ATP合成酶依靠什么梯度提供动力来合成ATP？',
            'opts_th' => ['A' => 'ความลาดชันความเข้มข้นของน้ำตาล', 'B' => 'ความดันออสโมติกเชิงพิกัด', 'C' => 'ความลาดชันเคมีไฟฟ้าของโปรตอน (Proton Gradient)', 'D' => 'สนามแม่เหล็กโลกภายนอก'],
            'opts_en' => ['A' => 'Glucose concentration gradient', 'B' => 'Coordinate osmotic pressure', 'C' => 'Electrochemical proton gradient (Proton Gradient)', 'D' => 'External Earth\'s magnetic field'],
            'opts_zh' => ['A' => '葡萄糖浓度梯度', 'B' => '坐标渗透压', 'C' => '跨膜质子电化学梯度 (Proton Gradient)', 'D' => '外地磁场']
        ],
        [
            'correct' => 'B',
            'q_th' => '4. การเปรียบเทียบแรงส่งออกต่อแรงใส่เข้าในระบบเครื่องกลอย่างง่าย เรียกว่าปริมาณใด?',
            'q_en' => '4. The ratio of output force to input force in simple machines is called:',
            'q_zh' => '4. 简单机械中输出力与输入力之比被称ความเจริญเชิงกล？',
            'opts_th' => ['A' => 'ทอร์กต้านทานลัพธ์', 'B' => 'การได้เปรียบเชิงกล (Mechanical Advantage - MA)', 'C' => 'ประสิทธิภาพความเสียดทาน', 'D' => 'สัมประสิทธิ์แรงหนืด'],
            'opts_en' => ['A' => 'Net resistance torque', 'B' => 'Mechanical Advantage (MA)', 'C' => 'Friction efficiency', 'D' => 'Viscous drag coefficient'],
            'opts_zh' => ['A' => '净阻力矩', 'B' => '机械利益 (Mechanical Advantage - MA)', 'C' => '摩擦效率', 'D' => '粘滞阻力系数']
        ],
        [
            'correct' => 'A',
            'q_th' => '5. ประสิทธิภาพเชิงพลังงานเชิงกลสูงสุดของโปรตีนไคนีซินในการก้าวเดินขนส่งสาร มีค่าประมาณร้อยละเท่าใด?',
            'q_en' => '5. The maximum mechanical energy efficiency of the motor protein kinesin during cargo transport is around:',
            'q_zh' => '5. 驱动蛋白（Kinesin）在运输货物时的最大机械能量效率约为百分之几？',
            'opts_th' => ['A' => 'ร้อยละ 50 - 60', 'B' => 'ร้อยละ 5 - 10', 'C' => 'ร้อยละ 99', 'D' => 'ร้อยละ 1.5'],
            'opts_en' => ['A' => '50 - 60 percent', 'B' => '5 - 10 percent', 'C' => '99 percent', 'D' => '1.5 percent'],
            'opts_zh' => ['A' => '50 - 60 %', 'B' => '5 - 10 %', 'C' => '99 %', 'D' => '1.5 %']
        ],
        [
            'correct' => 'C',
            'q_th' => '6. ความสัมพันธ์ของแรงและความเร็วการเคลื่อนไหวของมอเตอร์โมเลกุล (Force-Velocity Curve) ระบุพฤติกรรมอย่างไรเมื่อภาระแรงต้านสูงมาก?',
            'q_en' => '6. What behavior does the molecular motor Force-Velocity Curve show under heavy resistive loads?',
            'q_zh' => '6. 分子马达的力-速度曲线（Force-Velocity Curve）在重抗载荷下表现出什么行为？',
            'opts_th' => ['A' => 'ความเร็วจะเพิ่มขึ้นอย่างทวีคูณ', 'B' => 'ความเร็วไม่มีการเปลี่ยนแปลง', 'C' => 'ความเร็วของมอเตอร์จะลดลงจนหยุดนิ่ง (Stall force)', 'D' => 'แรงต้านมีค่าลดลงเป็นศูนย์'],
            'opts_en' => ['A' => 'Velocity increases exponentially', 'B' => 'Velocity remains constant', 'C' => 'Motor velocity decreases to zero (Stall force)', 'D' => 'Resistance force drops to zero'],
            'opts_zh' => ['A' => '速度呈指数级增加', 'B' => '速度保持不变', 'C' => '马达速度降至零 (Stall force)', 'D' => '阻力降至零']
        ],
        [
            'correct' => 'A',
            'q_th' => '7. โปรตีนมอเตอร์ชนิดใดที่ทำหน้าที่หลักในการเลื่อนสไลด์เพื่อขับเคลื่อนการโบกพัดของขนเซลล์ (Cilia) และซีเลีย?',
            'q_en' => '7. Which motor protein is primarily responsible for sliding microtubules to drive cilia and flagella bending?',
            'q_zh' => '7. 哪种马达蛋白主要负责滑动微管以驱动纤毛（Cilia）和鞭毛的弯曲运动？',
            'opts_th' => ['A' => 'ไดนีน (Dynein)', 'B' => 'ไคนีซิน', 'C' => 'ไมโอซิน', 'D' => 'ฮีลิเคส'],
            'opts_en' => ['A' => 'Dynein', 'B' => 'Kinesin', 'C' => 'Myosin', 'D' => 'Helicase'],
            'opts_zh' => ['A' => '动力蛋白 (Dynein)', 'B' => '驱动蛋白 (Kinesin)', 'C' => '肌球蛋白 (Myosin)', 'D' => '解旋酶']
        ],
        [
            'correct' => 'B',
            'q_th' => '8. ในระบบชีวกลศาสตร์ คลึงกล้ามเนื้อและกระดูกทำหน้าที่เหมือนเครื่องกลอย่างง่ายประเภทใดในการยกตัวพยุงกระดูก?',
            'q_en' => '8. In biomechanical joints, muscles and bones act as which simple machine to support skeletal load?',
            'q_zh' => '8. 在生物力学系统中，骨骼和肌肉充当哪种简单机械来支撑骨骼载荷？',
            'opts_th' => ['A' => 'ระนาบเอียง', 'B' => 'คาน (Levers)', 'C' => 'ลิ่มตอกต้านแรง', 'D' => 'สกรูหมุนตัว'],
            'opts_en' => ['A' => 'Inclined plane', 'B' => 'Levers', 'C' => 'Wedges', 'D' => 'Screws'],
            'opts_zh' => ['A' => '斜面', 'B' => '杠杆 (Levers)', 'C' => '楔子', 'D' => '螺旋']
        ],
        [
            'correct' => 'D',
            'q_th' => '9. โครงสร้างฟันเฟืองขนาดระดับนาโนที่วิวัฒนาการในแมลง Issus coleoptratus ทำหน้าที่ทางฟิสิกส์ข้อใด?',
            'q_en' => '9. What is the physical function of the evolved nano-gears in Issus coleoptratus nymphs?',
            'q_zh' => '9. 飞虱 Issus coleoptratus 幼虫进化出的纳米级齿轮结构起着什么物理作用？',
            'opts_th' => ['A' => 'การเปลี่ยนพลังงานความชื้นเป็นไฟ', 'B' => 'การแลกเปลี่ยนก๊าซในปอด', 'C' => 'การเบี่ยงศักย์ไฟฟ้าสะสม', 'D' => 'การควบคุมซิงโครไนซ์ความเร็วขากลอนสองข้างขณะกระโดด (Synchronized jumping)'],
            'opts_en' => ['A' => 'Converting moisture energy to fire', 'B' => 'Pulmonary gas exchange', 'C' => 'Deflecting electric potential', 'D' => 'Synchronizing the extension speed of hind legs during jumping'],
            'opts_zh' => ['A' => '将水分能量转化为火', 'B' => '肺部气体交换', 'C' => '偏转电势', 'D' => '在跳跃过程中同步双后腿的延伸速度 (Synchronized jumping)']
        ],
        [
            'correct' => 'B',
            'q_th' => '10. การทำงานของไมโอซิน (Myosin) ในระหว่างการหดตัวของกล้ามเนื้อ อาศัยกระบวนการใดเชิงกล?',
            'q_en' => '10. During muscle contraction, myosin acts as a molecular machine by which mechanism?',
            'q_zh' => '10. 在肌肉收缩过程中，肌球蛋白通过什么力学机制发挥分子机器作用？',
            'opts_th' => ['A' => 'การสั่นตัวความถี่คลื่นสั้น', 'B' => 'จังหวะการโก่งงอตัวออกแรง (Power stroke)', 'C' => 'การสกัดสปอร์แบบวิถีโค้ง', 'D' => 'การเพิ่มระดับความต่างศักย์เยื่อหุ้ม'],
            'opts_en' => ['A' => 'Shortwave frequency vibration', 'B' => 'Power stroke bending motion', 'C' => 'Spore projectile ejection', 'D' => 'Increasing membrane potential'],
            'opts_zh' => ['A' => '短波频率振动', 'B' => '工作冲程弯曲运动 (Power stroke)', 'C' => '孢子抛射喷射', 'D' => '增加膜电位']
        ]
    ];

    $matching_terms = [
        ['correct' => 'A', 'th' => '1. Power', 'en' => '1. Power', 'zh' => '1. 功率'],
        ['correct' => 'B', 'th' => '2. Kinesin', 'en' => '2. Kinesin', 'zh' => '2. 驱动蛋白'],
        ['correct' => 'C', 'th' => '3. ATP Synthase', 'en' => '3. ATP Synthase', 'zh' => '3. ATP合成酶'],
        ['correct' => 'D', 'th' => '4. Force-Velocity Curve', 'en' => '4. Force-Velocity Curve', 'zh' => '4. 力-速度曲线'],
        ['correct' => 'E', 'th' => '5. Dynein', 'en' => '5. Dynein', 'zh' => '5. 动力蛋白'],
        ['correct' => 'F', 'th' => '6. Myosin', 'en' => '6. Myosin', 'zh' => '6. 肌球蛋白'],
        ['correct' => 'G', 'th' => '7. Mechanical Advantage', 'en' => '7. Mechanical Advantage', 'zh' => '7. 机械利益'],
        ['correct' => 'H', 'th' => '8. Motor Efficiency', 'en' => '8. Motor Efficiency', 'zh' => '8. 马达效率'],
        ['correct' => 'I', 'th' => '9. Micro-Gear', 'en' => '9. Micro-Gear', 'zh' => '9. 微型齿轮'],
        ['correct' => 'J', 'th' => '10. Stall Force', 'en' => '10. Stall Force', 'zh' => '10. 失速力']
    ];

    $matching_defs = [
        'A' => ['th' => 'อัตราการทำงานเชิงกลต่อหน่วยเวลา วัดในหน่วยจูลต่อวินาทีหรือวัตต์ ($P = W/t$)', 'en' => 'Rate of doing mechanical work, measured in Joules/second or Watts', 'zh' => '单位时间内做机械功的比率，单位为焦耳/秒或瓦特'],
        'B' => ['th' => 'โปรตีนมอเตอร์ที่เดินเป็นเส้นตรงขนส่งถุงเก็บบนท่อไมโครทูบูล', 'en' => 'Linear motor protein transporting vesicles along microtubule tracks', 'zh' => '沿着微管轨道单向运送小泡的线性分子马达蛋白'],
        'C' => ['th' => 'เอนไซม์มอเตอร์โมเลกุลแบบหมุนทำหน้าที่สังเคราะห์สารให้พลังงานสูง', 'en' => 'Rotary molecular motor synthesizing ATP using transmembrane proton flow', 'zh' => '利用跨膜质子流驱动旋转来合成ATP的旋转式分子马达'],
        'D' => ['th' => 'ความสัมพันธ์เชิงลบระหว่างแรงต้านและอัตราเร็วหมุนหรือเคลื่อนที่ของมอเตอร์', 'en' => 'Negative relationship showing speed decreases as resistive load increases', 'zh' => '表征分子马达运动速度随着负载力增加而降低的负相关曲线'],
        'E' => ['th' => 'โปรตีนมอเตอร์ที่ขับเคลื่อนการเลื่อนสไลด์ในหางหรืองานเคลื่อนไหวขนเซลล์', 'en' => 'Motor protein driving microtubule sliding in cilia and flagella bending', 'zh' => '驱动纤毛和鞭毛内微管相互滑动产生弯曲的分子马达蛋白'],
        'F' => ['th' => 'โปรตีนขับเคลื่อนที่ทำงานร่วมกับแอคตินในการหดตัวของกล้ามเนื้อเชิงกล', 'en' => 'Motor protein interacting with actin filaments to generate muscle contraction', 'zh' => '与肌动蛋白纤维相互作用、产生滑步以引起肌肉收缩的马达蛋白'],
        'G' => ['th' => 'อัตราส่วนแรงส่งออกต่อแรงควบคุมป้อนพิกัดการได้เปรียบกำลัง', 'en' => 'Dimensionless ratio of output force produced to input force applied', 'zh' => '机械系统输出力与输入力之比，用以表征增力程度'],
        'H' => ['th' => 'อัตราส่วนพลังงานจลน์ก้าวเดินต่อพลังงานป้อนเข้าจากโมเลกุล ATP', 'en' => 'Ratio of output mechanical work to input chemical energy from ATP', 'zh' => '输出机械功与输入由ATP提供的化学能之比'],
        'I' => ['th' => 'โครงสร้างวิวัฒนาการสัญจรเชิงกลเพื่อส่งผ่านกำลังในแมลงกระโดด', 'en' => 'Mechanical gear structure synchronizing motion in jumping insect nymphs', 'zh' => '飞虱幼虫体内进化出的用于同步双腿跳跃动作的力学齿轮结构'],
        'J' => ['th' => 'แรงต้านขั้นต่ำที่สามารถฉุดดึงให้มอเตอร์โมเลกุลหยุดทำงานอย่างสมบูรณ์', 'en' => 'Maximum resistive load force at which a molecular motor stops moving', 'zh' => '分子马达运动速率被降至零、停止前进时所承受的最大抗载力']
    ];

    seed_chapter_quiz($db, 8, $mcqs, $matching_terms, $matching_defs);
}

// ──────────────────────────────────────────────────────────────────
// CHAPTER 9: อุณหพลศาสตร์และการควบคุมความร้อนอัจฉริยะ (Thermodynamics & Smart Thermal Control)
// ──────────────────────────────────────────────────────────────────
function seed_chapter_9_quiz($db) {
    $mcqs = [
        [
            'correct' => 'A',
            'q_th' => '1. กฎข้อแรกของอุณหพลศาสตร์ มีความสัมพันธ์โดยตรงกับกฎการอนุรักษ์ปริมาณทางฟิสิกส์ข้อใด?',
            'q_en' => '1. The First Law of Thermodynamics is equivalent to the conservation of which physical quantity?',
            'q_zh' => '1. 热力学第一定律直接等同于哪个物理量的守恒定律？',
            'opts_th' => ['A' => 'พลังงาน (Energy)', 'B' => 'โมเมนตัมเชิงมุม', 'C' => 'มวลสารสะสม', 'D' => 'เอนโทรปีเชิงขั้ว'],
            'opts_en' => ['A' => 'Energy', 'B' => 'Angular momentum', 'C' => 'Accumulated mass', 'D' => 'Polar entropy'],
            'opts_zh' => ['A' => '能量 (Energy)', 'B' => '角动量', 'C' => '累积质量', 'D' => '极性熵']
        ],
        [
            'correct' => 'B',
            'q_th' => '2. ในเครื่อง Thermocycler (เครื่อง PCR) ความเร็วในการเพิ่มและลดอุณหภูมิ อาศัยกลไกข้อใดในการควบควบคุมความร้อนเชิงฟิสิกส์?',
            'q_en' => '2. In a PCR thermocycler, the speed of rapid heating and cooling cycles primarily utilizes which physical effect?',
            'q_zh' => '2. 在PCR基因扩增仪（Thermocycler）中，快速升温和降温循环主要利用了哪种物理效应进行温控？',
            'opts_th' => ['A' => 'ผลทางรังสีความถี่คลื่นสั้น', 'B' => 'ผลผลิตไฟฟ้าความร้อนแบบเพลเทียร์ (Peltier Thermoelectric Effect)', 'C' => 'การหมุนควงความดันของเหลว', 'D' => 'การสลายตัวของนิวเคลียสอะตอม'],
            'opts_en' => ['A' => 'Shortwave radiation effect', 'B' => 'Peltier thermoelectric effect (Peltier Thermoelectric Effect)', 'C' => 'Fluid pressure precession', 'D' => 'Atomic nucleus decay'],
            'opts_zh' => ['A' => '短波辐射效应', 'B' => '珀尔帖热电效应 (Peltier Thermoelectric Effect)', 'C' => '流体压力进动', 'D' => '原子核衰变']
        ],
        [
            'correct' => 'C',
            'q_th' => '3. การนำความร้อน (Thermal Conduction) มีลักษณะการส่งผ่านพลังงานความร้อนในระดับโมเลกุลอย่างไร?',
            'q_en' => '3. How does thermal conduction transfer heat energy at the molecular level?',
            'q_zh' => '3. 在微观分子水平上，热传导（Thermal Conduction）是如何传递热能的？',
            'opts_th' => ['A' => 'การแผ่คลื่นแม่เหล็กไฟฟ้าในสุญญากาศ', 'B' => 'การไหลเวียนตามธรรมชาติของก๊าซร้อน', 'C' => 'การสั่นชนกันโดยตรงของโมเลกุลตัวกลาง (Direct molecular collision)', 'D' => 'การแปลงประจุไฟฟ้าข้ามเยื่อหุ้ม'],
            'opts_en' => ['A' => 'Electromagnetic wave radiation in vacuum', 'B' => 'Natural circulation of hot gas', 'C' => 'Direct molecular collisions within a medium', 'D' => 'Transmembrane electric charge conversion'],
            'opts_zh' => ['A' => '真空中电磁波辐射', 'B' => '热气流自然循环', 'C' => '介质分子内部直接碰撞传递 (Direct molecular collision)', 'D' => '跨膜电荷转换']
        ],
        [
            'correct' => 'B',
            'q_th' => '4. ปริมาณพลังงานความร้อนที่ต้องใช้ในการทำให้อุณหภูมิของสารมวล 1 กรัม ร้อนขึ้น 1 องศาเซลเซียส เรียกว่าอะไร?',
            'q_en' => '4. The heat energy required to raise the temperature of 1 gram of a substance by 1 degree Celsius is called:',
            'q_zh' => '4. 使 1 克物质的温度升高 1 摄支度所需的热能被称为什么？',
            'opts_th' => ['A' => 'ความร้อนแฝงจำเพาะ', 'B' => 'ความจุความร้อนจำเพาะ (Specific Heat Capacity)', 'C' => 'เอนโทรปีรวม', 'D' => 'ความหนืดความร้อน'],
            'opts_en' => ['A' => 'Specific latent heat', 'B' => 'Specific Heat Capacity', 'C' => 'Total entropy', 'D' => 'Thermal viscosity'],
            'opts_zh' => ['A' => '比汽化潜热', 'B' => '比热容 (Specific Heat Capacity)', 'C' => '总熵', 'D' => '热粘滞度']
        ],
        [
            'correct' => 'A',
            'q_th' => '5. น้ำมีความจุความร้อนจำเพาะสูงมาก มีบทบาทเชิงกายภาพต่อสิ่งมีชีวิตในข้อใด?',
            'q_en' => '5. Water has an exceptionally high specific heat capacity. What biological role does this serve?',
            'q_zh' => '5. 水具有极高的比热容，这在生物学上起到了什么重要作用？',
            'opts_th' => ['A' => 'การช่วยควบคุมอุณหภูมิร่างกายให้คงตัวได้ดี (Homeostatic thermal buffer)', 'B' => 'การเร่งปฏิกิริยาการสลายของเสีย', 'C' => 'การเหนี่ยวนำกระแสประสาทสะสม', 'D' => 'การกรองรังสียูวีทั้งหมด'],
            'opts_en' => ['A' => 'Regulating stable body temperature (Homeostatic thermal buffer)', 'B' => 'Accelerating waste degradation reactions', 'C' => 'Inducing nerve impulse accumulation', 'D' => 'Filtering all UV radiation'],
            'opts_zh' => ['A' => '帮助维持体温相对稳定 (Homeostatic thermal buffer)', 'B' => '加速废弃物降解反应', 'C' => '诱导神经冲动积累', 'D' => '过滤所有紫外线']
        ],
        [
            'correct' => 'B',
            'q_th' => '6. การทำงานของเครื่องตู้อบเพาะเชื้ออัจฉริยะ (Smart Incubator) ใช้เซ็นเซอร์และกลไกสะท้อนกลับ (Feedback Loop) เพื่อควบคุมอะไรให้คงตัว?',
            'q_en' => '6. Smart incubators use sensors and a feedback loop to stabilize which physical variable?',
            'q_zh' => '6. 智能恒温培养箱（Smart Incubator）使用传感器和反馈回路来稳定哪个物理变量？',
            'opts_th' => ['A' => 'ความเร็วแสงภายในตู้', 'B' => 'อุณหภูมิความร้อน (Incubation temperature)', 'C' => 'ค่าแรงเสียดทานจลน์', 'D' => 'โมเมนตัมของการไหลของเหลว'],
            'opts_en' => ['A' => 'Light speed inside the box', 'B' => 'Incubation temperature', 'C' => 'Kinetic friction coefficient', 'D' => 'Fluid flow momentum'],
            'opts_zh' => ['A' => '箱内光速', 'B' => '培养温度 (Incubation temperature)', 'C' => '动摩擦系数', 'D' => '流体流动动量']
        ],
        [
            'correct' => 'D',
            'q_th' => '7. เอนโทรปี (Entropy) ตามกฎข้อที่สองของอุณหพลศาสตร์ อธิบายทิศทางของพลังงานตามธรรมชาติอย่างไร?',
            'q_en' => '7. Entropy, under the Second Law of Thermodynamics, describes the natural direction of energy as:',
            'q_zh' => '7. 根据热力学第二定律，熵（Entropy）描述的自然界能量转移方向是：',
            'opts_th' => ['A' => 'การเปลี่ยนพลังงานจลน์เป็นไฟฟ้าทั้งหมด', 'B' => 'การรวมตัวชาร์จประจุเข้าหาจุดศูนย์กลาง', 'C' => 'การเหนี่ยวนำความดันให้ลดลงเป็นศูนย์', 'D' => 'แนวโน้มการเปลี่ยนแปลงไปสู่สภาพที่มีความระส่ำระสายเพิ่มขึ้น (Maximum disorder)'],
            'opts_en' => ['A' => 'Complete conversion of kinetic energy to electricity', 'B' => 'Charge concentration toward the center', 'C' => 'Inducing pressure drop to zero', 'D' => 'Tendency to change toward a state of higher randomness/disorder'],
            'opts_zh' => ['A' => '动能完全转化为电能', 'B' => '电荷向中心聚集', 'C' => '诱导压力降至零', 'D' => '系统自发向更加无序或混乱的状态转变的趋势 (Maximum disorder)']
        ],
        [
            'correct' => 'C',
            'q_th' => '8. สิ่งมีชีวิตเป็นระบบเปิด (Open System) ที่รักษาระดับระเบียบจัดสรรภายในสวนทางกับเอนโทรปีภายนอกได้โดยกระบวนการใด?',
            'q_en' => '8. Living organisms are open systems that maintain low internal entropy through:',
            'q_zh' => '8. 生物体是开放系统（Open System），它们通过什么过程能维持内部低熵有序状态？',
            'opts_th' => ['A' => 'การสลายแรงตึงผิวอย่างเดียว', 'B' => 'การหยุดนิ่งจลนศาสตร์ทั้งหมด', 'C' => 'การบริโภคพลังงานเคมีและการปลดปล่อยความร้อนออกนอกระบบ (Metabolic energy expenditure)', 'D' => 'การสลายตัวของนิวเคลียสไอโซโทป'],
            'opts_en' => ['A' => 'Surface tension reduction only', 'B' => 'Stopping all cellular kinetics', 'C' => 'Consuming chemical energy and dissipating heat to the surroundings', 'D' => 'Isotope radioactive decay'],
            'opts_zh' => ['A' => '仅降低表面张力', 'B' => '停止所有细胞动力学', 'C' => '消耗食物化学能并向外部环境排散热量 (Metabolic energy)', 'D' => '同位素放射性衰变']
        ],
        [
            'correct' => 'B',
            'q_th' => '9. การระเหยของเหงื่อช่วยระบายความร้อนออกจากร่างกายมนุษย์ อาศัยค่าความร้อนปริมาณใดทางฟิสิกส์?',
            'q_en' => '9. Perspiration cools the human body utilizing which physical heat constant?',
            'q_zh' => '9. 汗液蒸发排出体热、维持体温平衡利用了哪种物理热常数？',
            'opts_th' => ['A' => 'ความจุความร้อนเชิงแสง', 'B' => 'ความร้อนแฝงจำเพาะของการกลายเป็นไอ (Specific latent heat of vaporization)', 'C' => 'อุณหภูมิจุดเยือกแข็งสัมบูรณ์', 'D' => 'ค่าทอร์กของของไหล'],
            'opts_en' => ['A' => 'Optical specific heat capacity', 'B' => 'Specific latent heat of vaporization', 'C' => 'Absolute freezing point temperature', 'D' => 'Fluid torque constant'],
            'opts_zh' => ['A' => '光学比热容', 'B' => '汽化比热潜热 (Specific latent heat of vaporization)', 'C' => '绝对冰点温度', 'D' => '流体矩常数']
        ],
        [
            'correct' => 'A',
            'q_th' => '10. การเสียสภาพธรรมชาติของโปรตีน (Protein Denaturation) เมื่อได้รับความร้อนสูง เกิดจากการถูกทำลายของพันธะแรงยึดเหนี่ยวด้วยปัจจัยใด?',
            'q_en' => '10. Heat-induced protein denaturation occurs due to the thermal disruption of molecular bonds by:',
            'q_zh' => '10. 高温导致蛋白质变性（Protein Denaturation）是因为热能破坏了什么？',
            'opts_th' => ['A' => 'การสั่นทางความร้อนอย่างรุนแรง (Violent thermal vibration)', 'B' => 'การลดลงของระดับความต่างศักย์เหนี่ยวนำ', 'C' => 'การสะสมขั้วบวกของแรงไฟฟ้าสถิต', 'D' => 'การเปลี่ยนสถานะของน้ำเป็นก๊าซในถุงเซลล์'],
            'opts_en' => ['A' => 'Violent thermal molecular vibration', 'B' => 'Decrease in induced potential barrier', 'C' => 'Positive electrostatic polarization', 'D' => 'Phase change of water to gas inside cells'],
            'opts_zh' => ['A' => '分子剧烈的热振动 (Violent thermal vibration)', 'B' => '诱导势垒降低', 'C' => '正电荷静电极化', 'D' => '细胞内水发生气相转变']
        ]
    ];

    $matching_terms = [
        ['correct' => 'A', 'th' => '1. First Law', 'en' => '1. First Law', 'zh' => '1. 热力学第一定律'],
        ['correct' => 'B', 'th' => '2. Entropy', 'en' => '2. Entropy', 'zh' => '2. 熵 (Entropy)'],
        ['correct' => 'C', 'th' => '3. Specific Heat', 'en' => '3. Specific Heat', 'zh' => '3. 比热容'],
        ['correct' => 'D', 'th' => '4. Conduction', 'en' => '4. Conduction', 'zh' => '4. 热传导'],
        ['correct' => 'E', 'th' => '5. Convection', 'en' => '5. Convection', 'zh' => '5. 热对流'],
        ['correct' => 'F', 'th' => '6. Latent Heat', 'en' => '6. Latent Heat', 'zh' => '6. 潜热'],
        ['correct' => 'G', 'th' => '7. Peltier Effect', 'en' => '7. Peltier Effect', 'zh' => '7. 珀尔贴效应'],
        ['correct' => 'H', 'th' => '8. Thermal Cycler', 'en' => '8. Thermal Cycler', 'zh' => '8. 基因扩增仪 (PCR)'],
        ['correct' => 'I', 'th' => '9. Open System', 'en' => '9. Open System', 'zh' => '9. 开放系统'],
        ['correct' => 'J', 'th' => '10. Denaturation', 'en' => '10. Denaturation', 'zh' => '10. 变性']
    ];

    $matching_defs = [
        'A' => ['th' => 'กฎการอนุรักษ์พลังงานในระบบความร้อน พลังงานภายในแปรผันตามงานและความร้อน ($\Delta U = Q - W$)', 'en' => 'Statement of conservation of energy applied to thermodynamic systems ($\Delta U = Q - W$)', 'zh' => '热力学系统中的能量守恒陈述（$\Delta U = Q - W$）'],
        'B' => ['th' => 'ปริมาณทางฟิสิกส์ที่ใช้วัดระดับความไร้ระเบียบของระบบตามกฎอุณหพลศาสตร์ข้อที่สอง', 'en' => 'Thermodynamic property measuring disorder and unavailability of energy', 'zh' => '根据热力学第二定律用于表征系统微观无序度或混乱度的物理量'],
        'C' => ['th' => 'พลังงานความร้อนที่สารมวลหนึ่งหน่วยต้องดูดกลืนเพื่อให้อุณหภูมิสูงขึ้นหนึ่งเคลวิน', 'en' => 'Amount of heat needed to raise the temperature of 1g of a substance by 1°C', 'zh' => '使单位质量的物质温度升高1开尔文所需吸收的热量'],
        'D' => ['th' => 'การส่งผ่านพลังงานความร้อนระหว่างวัตถุสัมผัสโดยตรงโดยไม่เกิดการเคลื่อนไหวของมวลสาร', 'en' => 'Transfer of heat within a medium through direct atomic or molecular collision', 'zh' => '物体直接接触、通过微观分子或原子弹性碰撞传递热量而不发生宏观质量转移的过程'],
        'E' => ['th' => 'การถ่ายโอนความร้อนผ่านการเคลื่อนที่ไหลเวียนเชิงฟิสิกส์ของกลุ่มของไหล', 'en' => 'Heat transfer caused by the macroscopic fluid flow or circulation', 'zh' => '依靠液体或气体等流体的宏观流动循环实现的热量传递过程'],
        'F' => ['th' => 'ความร้อนที่ใช้ในการเปลี่ยนสถานะสารโดยไม่มีการเปลี่ยนระดับอุณหภูมิ', 'en' => 'Heat absorbed or released during a phase change without temperature change', 'zh' => '物质在不改变温度的情况下发生相变所吸收或释放的热量'],
        'G' => ['th' => 'การเกิดความต่างอุณหภูมิเมื่อป้อนกระแสไฟฟ้าผ่านรอยต่อโลหะต่างชนิด', 'en' => 'Creation of temperature gradient at junction of materials under current', 'zh' => '当电流流过不同导体的接点时，一端放热另一端吸热的热电效应'],
        'H' => ['th' => 'เครื่องมือเปลี่ยนอุณหภูมิความร้อนขึ้นลงอย่างรวดเร็วเพื่อเพิ่มจำนวนสายดีเอ็นเอ', 'en' => 'Apparatus capable of cycling test tube temperatures for PCR reactions', 'zh' => '在PCR技术中能精确快速切换几个温区以循环扩增DNA链的仪器'],
        'I' => ['th' => 'ระบบที่แลกเปลี่ยนทั้งสสารและพลังงานความร้อนกับสภาพแวดล้อมได้ เช่น เซลล์สิ่งมีชีวิต', 'en' => 'System exchanging both mass and energy with surroundings, e.g. living cells', 'zh' => '能与外界环境同时进行物质与能量交换的物理化学系统，如活细胞'],
        'J' => ['th' => 'การสลายโครงสร้างสามมิติของไบโอโมเลกุลด้วยความสั่นสะเทือนของความร้อน', 'en' => 'Thermal breakdown of the folded tertiary structure of proteins or DNA', 'zh' => '因分子热运动剧烈而导致蛋白质或DNA的高级三维折叠结构失稳解体的现象']
    ];

    seed_chapter_quiz($db, 9, $mcqs, $matching_terms, $matching_defs);
}

// ──────────────────────────────────────────────────────────────────
// CHAPTER 10: ไฟฟ้า ศักย์ไฟฟ้า และไบโอเซนเซอร์ (Electricity, Membrane Potential & Biosensors)
// ──────────────────────────────────────────────────────────────────
function seed_chapter_10_quiz($db) {
    $mcqs = [
        [
            'correct' => 'A',
            'q_th' => '1. ตามกฎของคูลอมบ์ (Coulomb\'s Law) แรงดึงดูดหรือผลักระหว่างสองไอออนจะแปรผกผันอย่างไรกับระยะห่างระหว่างประจุ?',
            'q_en' => '1. According to Coulomb\'s Law, the electrostatic force between two ions scales with distance ($r$) by:',
            'q_zh' => '1. 根据库仑定律（Coulomb\'s Law），两个离子之间的静电力随着距离（$r$）如何变化？',
            'opts_th' => ['A' => 'แปรผกผันกับกำลังสองของระยะห่าง ($1/r^2$)', 'B' => 'แปรผันตรงเชิงเส้นกับระยะห่าง', 'C' => 'คงที่ไม่ขึ้นกับระยะห่าง', 'D' => 'แปรผันตามรากที่สามของระยะ'],
            'opts_en' => ['A' => 'Inversely proportional to the square of distance ($1/r^2$)', 'B' => 'Directly proportional to distance', 'C' => 'Constant independent of distance', 'D' => 'Proportional to cube root of distance'],
            'opts_zh' => ['A' => '与距离平方成反比 ($1/r^2$)', 'B' => '与距离成正比', 'C' => '恒定不变，与距离无关', 'D' => '与距离的三次方根成正比']
        ],
        [
            'correct' => 'B',
            'q_th' => '2. ศักย์ไฟฟ้าเยื่อหุ้มเซลล์ระยะพัก (Resting Membrane Potential) ของเซลล์สัตว์ทั่วไปมีค่าประมาณเท่าใด?',
            'q_en' => '2. What is the typical resting membrane potential voltage of a normal animal cell?',
            'q_zh' => '2. 典型动物细胞在静息状态下的跨膜电位（Resting Membrane Potential）约为多少？',
            'opts_th' => ['A' => '+70 โวลต์', 'B' => '-70 มิลลิโวลต์ ($-70 \\text{ mV}$)', 'C' => '0 มิลลิโวลต์', 'D' => '-220 โวลต์'],
            'opts_en' => ['A' => '+70 Volts', 'B' => '-70 millivolts ($-70 \\text{ mV}$)', 'C' => '0 millivolts', 'D' => '-220 Volts'],
            'opts_zh' => ['A' => '+70 伏特', 'B' => '-70 毫伏 ($-70 \\text{ mV}$)', 'C' => '0 毫伏', 'D' => '-220 伏特']
        ],
        [
            'correct' => 'C',
            'q_th' => '3. เยื่อหุ้มเซลล์ที่มีชั้นไขมันสองชั้น (Lipid Bilayer) ทำหน้าที่ทางไฟฟ้าเปรียบเสมือนอุปกรณ์อิเล็กทรอนิกส์ข้อใด?',
            'q_en' => '3. In electrical circuits, the lipid bilayer of a cell membrane behaves like which electronic component?',
            'q_zh' => '3. 在电路物理分析中，细胞膜的双层脂质（Lipid Bilayer）的作用类似于哪种电子元件？',
            'opts_th' => ['A' => 'ตัวต้านทานคงที่ตัวเดียว', 'B' => 'ขดลวดเหนี่ยวนำขนาดยักษ์', 'C' => 'ตัวเก็บประจุไฟฟ้า (Capacitor)', 'D' => 'ทรานซิสเตอร์ชนิดแยกแกน'],
            'opts_en' => ['A' => 'Single fixed resistor', 'B' => 'Giant induction coil', 'C' => 'Capacitor', 'D' => 'Isolated transistor'],
            'opts_zh' => ['A' => '单个固定电阻器', 'B' => '巨型电感线圈', 'C' => '电容器 (Capacitor)', 'D' => '隔离三极管']
        ],
        [
            'correct' => 'B',
            'q_th' => '4. ปรากฏการณ์ใดที่การป้อนพัลส์ความต่างศักย์ไฟฟ้าแรงสูงส่งผลให้ผนังเซลล์เกิดช่องโหว่ชั่วคราวเพื่อนำส่งสายดีเอ็นเอ?',
            'q_en' => '4. Which phenomenon uses high-voltage electrical pulses to create temporary pores in cell membranes for gene delivery?',
            'q_zh' => '4. 利用高压电脉冲使细胞膜产生瞬时微孔以导入DNA基因链的物理现象称为什么？',
            'opts_th' => ['A' => 'กระบวนการทำอิเล็กโทรโฟรีซิส', 'B' => 'อิเล็กโทรโพเรชัน (Electroporation)', 'C' => 'การนำไฟฟ้าเหนี่ยวนำแม่เหล็ก', 'D' => 'การตกตะกอนด้วยไฟฟ้าแรงสูง'],
            'opts_en' => ['A' => 'Electrophoresis process', 'B' => 'Electroporation', 'C' => 'Magnetically induced conduction', 'D' => 'High-voltage electric precipitation'],
            'opts_zh' => ['A' => '电泳过程', 'B' => '电穿孔技术 (Electroporation)', 'C' => '磁感应导电', 'D' => '高压静电沉淀']
        ],
        [
            'correct' => 'A',
            'q_th' => '5. ตามกฎของโอห์ม ($V = IR$) กระแสไอออนลัพธ์ ($I$) ที่ไหลผ่านช่องทางโปรตีนแปรผันตามพารามิเตอร์ใด?',
            'q_en' => '5. According to Ohm\'s Law ($V = IR$), the ion current ($I$) flowing through protein channels is directly proportional to:',
            'q_zh' => '5. 根据欧姆定律（$V = IR$），流过通道蛋白的离子电流（$I$）直接正比于：',
            'opts_th' => ['A' => 'ความต่างศักย์ไฟฟ้าที่เยื่อหุ้ม (Membrane Voltage Difference)', 'B' => 'ความหนืดรวมของไขมันเยื่อ', 'C' => 'มลสารสะสมเชิงพื้นที่', 'D' => 'ความยาวสปอร์ของแบคทีเรีย'],
            'opts_en' => ['A' => 'Membrane Voltage Difference', 'B' => 'Total membrane lipid viscosity', 'C' => 'Spatial accumulated mass', 'D' => 'Spore length of bacteria'],
            'opts_zh' => ['A' => '膜两侧的电位差 (Membrane Voltage Difference)', 'B' => '膜脂质总粘度', 'C' => '空间累积质量', 'D' => '细菌孢子长度']
        ],
        [
            'correct' => 'C',
            'q_th' => '6. เทคนิคใดในห้องปฏิบัติการสรีรวิทยาที่ใช้เข็มแก้วจิ๋วแนบเยื่อเซลล์เพื่อตรวจวัดกระแสไฟฟ้าไหลผ่านช่องไอออนเดี่ยว?',
            'q_en' => '6. Which electrophysiology technique uses a glass micropipette to seal a membrane patch and record single ion channel currents?',
            'q_zh' => '6. 电生理学实验中，哪种技术利用微细玻璃电极贴紧细胞膜，以测量单通道离子电流？',
            'opts_th' => ['A' => 'อิเล็กโทรโฟเรซิสแบบแนวดิ่ง', 'B' => 'โครมาโทกราฟีประจุไออน', 'C' => 'แพตช์แคลมป์ (Patch Clamp Technique)', 'D' => 'สเปกโทรสโกปีสะท้อนแสง'],
            'opts_en' => ['A' => 'Vertical electrophoresis', 'B' => 'Ion exchange chromatography', 'C' => 'Patch Clamp Technique', 'D' => 'Reflectance spectroscopy'],
            'opts_zh' => ['A' => '垂直凝胶电泳', 'B' => '离子交换色谱', 'C' => '膜片钳技术 (Patch Clamp Technique)', 'D' => '反射光谱分析']
        ],
        [
            'correct' => 'B',
            'q_th' => '7. การแปลงสัญญาณชีวภาพเป็นไฟฟ้าในเซ็นเซอร์ตรวจวัดสารเคมี (Biosensor) อาศัยสิ่งใดในการขับกระแสขยายไฟฟ้าเพื่อระบุความเข้มข้นสารอาหาร?',
            'q_en' => '7. The signal transduction in biosensors (e.g. glucose sensor) relies on which reaction to generate measurable electric current?',
            'q_zh' => '7. 生物传感器（如葡萄糖传感器）中的信号转换主要依靠什么反应来产生可测量的电流以指示分析物浓度？',
            'opts_th' => ['A' => 'ปฏิกิริยาฟิชชันของนิวเคลียส', 'B' => 'ปฏิกิริยารีดอกซ์เคมีไฟฟ้าที่เกิดจากเอนไซม์ (Enzymatic electrochemical redox reaction)', 'C' => 'ปฏิกิริยาการสั่นสะเทือนทางแสง', 'D' => 'ความดันออสโมติกเชิงขยาย'],
            'opts_en' => ['A' => 'Nuclear fission reaction', 'B' => 'Enzymatic electrochemical redox reaction', 'C' => 'Optical vibrational reaction', 'D' => 'Expanded osmotic pressure'],
            'opts_zh' => ['A' => '核裂变反应', 'B' => '酶催化的电化学氧化还原反应 (Enzymatic electrochemical redox)', 'C' => '光振动反应', 'D' => '膨胀渗透压']
        ],
        [
            'correct' => 'D',
            'q_th' => '8. ในตู้ควบคุมด้วยไอที (IoT) การควบคุมกระแสไฟฟ้าผ่านเครื่องทำความร้อนป้อนกลับ ใช้คำสั่งชนิดใดในการกำหนดทิศทางวงจร?',
            'q_en' => '8. In IoT-controlled incubation, modulating electric current through a heater typically uses which electronic switching method?',
            'q_zh' => '8. 在物联网（IoT）控制的孵育中，调制通过加热器的电流通常采用哪种电子开关方法？',
            'opts_th' => ['A' => 'การหมุนเหนี่ยวนำขดลวด', 'B' => 'การแยกทิศประจุเชิงแสง', 'C' => 'การเปลี่ยนเฟสของของไหล', 'D' => 'การมอดูเลตความกว้างพัลส์ (Pulse Width Modulation - PWM)'],
            'opts_en' => ['A' => 'Coil induction rotation', 'B' => 'Optical charge separation', 'C' => 'Fluid phase change', 'D' => 'Pulse Width Modulation (PWM)'],
            'opts_zh' => ['A' => '线圈电感旋转', 'B' => '光电荷分离', 'C' => '流体相变', 'D' => '脉冲宽度调制 (Pulse Width Modulation - PWM)']
        ],
        [
            'correct' => 'A',
            'q_th' => '9. การส่งกระแสไฟฟ้ากระตุ้นการเคลื่อนที่ของข้อมูลกระแสประสาท (Action Potential) เกิดจากการสลับไหลของประจุข้ามช่องใด?',
            'q_en' => '9. The propagation of an action potential down a nerve fiber is driven by the sequential opening of:',
            'q_zh' => '9. 动作电位（Action Potential）在神经纤维中的传播是由什么通道的依次开放驱动的？',
            'opts_th' => ['A' => 'ช่องประตูไอออนที่ควบคุมด้วยแรงดันไฟฟ้า (Voltage-gated ion channels)', 'B' => 'ชั้นไขมันเปล่าแบบพาสซีฟ', 'C' => 'โปรตีนไกด์ไลต์เชิงขั้ว', 'D' => 'เอนไซม์สังเคราะห์คลอโรฟิลล์'],
            'opts_en' => ['A' => 'Voltage-gated ion channels', 'B' => 'Passive lipid bilayer channels', 'C' => 'Polar guide-light proteins', 'D' => 'Chlorophyll synthesizing enzymes'],
            'opts_zh' => ['A' => '电压门控通道 (Voltage-gated ion channels)', 'B' => '被动脂质双分子层通道', 'C' => '极性导光蛋白', 'D' => '叶绿素合成酶']
        ],
        [
            'correct' => 'B',
            'q_th' => '10. เครื่องมือใดประยุกต์ใช้ไฟฟ้ากระแสตรงในการเร่งความเร็วการเดินทางแยกสารชีวโมเลกุลขนาดสั้นยาวใต้แผ่นเจล?',
            'q_en' => '10. Which device utilizes a constant direct current (DC) electric field to separate biomolecules based on size through a gel matrix?',
            'q_zh' => '10. 哪种设备利用恒定直流（DC）电场根据生物分子大小在凝胶介质中进行分离？',
            'opts_th' => ['A' => 'ตู้บ่มควบคุมอัจฉริยะ', 'B' => 'เครื่องอิเล็กโทรโฟเรซิส (Electrophoresis Apparatus)', 'C' => 'เครื่องคัดแยกหยดเซลล์', 'D' => 'กล้องขยายแรงบิด'],
            'opts_en' => ['A' => 'Smart incubator box', 'B' => 'Electrophoresis Apparatus', 'C' => 'Droplet cell sorter', 'D' => 'Torque magnifying camera'],
            'opts_zh' => ['A' => '智能恒温培养箱', 'B' => '电泳仪 (Electrophoresis Apparatus)', 'C' => '微滴细胞分选仪', 'D' => '力矩放大相机']
        ]
    ];

    $matching_terms = [
        ['correct' => 'A', 'th' => '1. Coulomb\'s Law', 'en' => '1. Coulomb\'s Law', 'zh' => '1. 库仑定律'],
        ['correct' => 'B', 'th' => '2. Membrane Potential', 'en' => '2. Membrane Potential', 'zh' => '2. 膜电位'],
        ['correct' => 'C', 'th' => '3. Lipid Capacitance', 'en' => '3. Lipid Capacitance', 'zh' => '3. 脂质电容'],
        ['correct' => 'D', 'th' => '4. Electroporation', 'en' => '4. Electroporation', 'zh' => '4. 电穿孔'],
        ['correct' => 'E', 'th' => '5. Ohm\'s Law', 'en' => '5. Ohm\'s Law', 'zh' => '5. 欧姆定律'],
        ['correct' => 'F', 'th' => '6. Patch Clamp', 'en' => '6. Patch Clamp', 'zh' => '6. 膜片钳'],
        ['correct' => 'G', 'th' => '7. Biosensor Transduction', 'en' => '7. Biosensor Transduction', 'zh' => '7. 生物传感器信号转导'],
        ['correct' => 'H', 'th' => '8. Glucose Sensor', 'en' => '8. Glucose Sensor', 'zh' => '8. 葡萄糖传感器'],
        ['correct' => 'I', 'th' => '9. Action Potential', 'en' => '9. Action Potential', 'zh' => '9. 动作电位'],
        ['correct' => 'J', 'th' => '10. Ion Channel', 'en' => '10. Ion Channel', 'zh' => '10. 离子通道']
    ];

    $matching_defs = [
        'A' => ['th' => 'แรงดึงดูดหรือผลักระหว่างสองประจุแปรผกผันกับระยะทางกำลังสอง ($F = k q_1 q_2 / r^2$)', 'en' => 'Electrostatic force between charged particles scales inversely with distance squared ($F = k q_1 q_2 / r^2$)', 'zh' => '电荷粒子间静电力与距离平方成反比的物理定律（$F = k q_1 q_2 / r^2$）'],
        'B' => ['th' => 'ความต่างศักย์ไฟฟ้าระหว่างภายในและภายนอกเซลล์ตามแนวขอบเยื่อหุ้ม', 'en' => 'Voltage difference between intracellular and extracellular fluids across membrane', 'zh' => '跨细胞膜两侧细胞内外的静息电位差值'],
        'C' => ['th' => 'ความสามารถของขอบชั้นลิปิดคู่ในการกักเก็บและปลดปล่อยประจุไฟฟ้าต่อหน่วยพื้นที่', 'en' => 'Ability of the lipid bilayer structure to store opposite electric charges', 'zh' => '双层脂质阻水结构在膜两侧积聚和存储相反极性电荷的电磁容值'],
        'D' => ['th' => 'การเปิดช่องโหว่ชั่วคราวบนผิวเซลล์โดยใช้แรงกระตุ้นจากไฟฟ้าความแรงต่างศักย์สูง', 'en' => 'Creating transient membrane pores using short, high-voltage electrical pulses', 'zh' => '利用瞬间高电压脉冲激发，使细胞膜疏水双层产生临时亲水微孔的技术'],
        'E' => ['th' => 'ความสัมพันธ์กระแสแปรผันตรงศักย์และผกผันความต้านทานวงจร ($V = IR$)', 'en' => 'Basic relationship stating voltage equals current times resistance ($V = IR$)', 'zh' => '流过导体的电流与电压成正比、与电阻成反比的电路定律（$V = IR$）'],
        'F' => ['th' => 'การศึกษาช่องประจุเดี่ยวโดยใช้เข็มแก้วจับยึดพื้นที่ขอบเยื่อหุ้มอย่างแนบแน่น', 'en' => 'Electrophysiological setup to capture ion currents from a single channel', 'zh' => '利用微细玻璃毛细管吸附膜表面，记录单通道离子电流的微观电生理测量法'],
        'G' => ['th' => 'การเปลี่ยนแปลงปฏิสัมพันธ์ทางเคมีหรือสิ่งมีชีวิตเป็นกระแสไฟฟ้าที่วัดได้', 'en' => 'Conversion of biological recognition events into quantified electrical signals', 'zh' => '将特异性生物化学分子反应识别事件转化为可测量的物理电信号的过程'],
        'H' => ['th' => 'ไบโอเซนเซอร์ใช้เอนไซม์ออกซิเดสเพื่อวัดปริมาณน้ำตาลในกระแสเลือดผ่านกระแสไฟ', 'en' => 'Electrochemical device measuring blood sugar using enzyme-mediated currents', 'zh' => '利用酶促氧化还原反应产生的微电流测定血液中葡萄糖分子浓度的电化学传感器'],
        'I' => ['th' => 'ศักย์ประจุที่ไหลเหนี่ยวนำขยายตัวต่อเนื่องตามแนวเส้นประสาทเพื่อนำข้อมูล', 'en' => 'Rapid, self-propagating electrical impulse traveling along a cell membrane', 'zh' => '神经或肌肉细胞膜受刺激时产生的自传播、快速倒转的可激发电信号'],
        'J' => ['th' => 'ช่องทางโปรตีนที่เลือกให้เฉพาะประจุเดี่ยวไหลผ่านเยื่อหุ้มด้วยการเหนี่ยวนำแรงดัน', 'en' => 'Selective pore protein permitting specific ion transport across cell membranes', 'zh' => '贯穿双层脂质、允许特定带电无机离子顺浓度差跨膜通行的专一膜蛋白']
    ];

    seed_chapter_quiz($db, 10, $mcqs, $matching_terms, $matching_defs);
}

// ──────────────────────────────────────────────────────────────────
// CHAPTER 11: ทัศนศาสตร์ เลนส์ และการถ่ายภาพชีวภาพ (Optics, Lenses & Bioimaging)
// ──────────────────────────────────────────────────────────────────
function seed_chapter_11_quiz($db) {
    $mcqs = [
        [
            'correct' => 'A',
            'q_th' => '1. ตามกฎของสเนลล์ (Snell\'s Law) การหักเหของแสงที่รอยต่อระหว่างตัวกลางสองชนิดแปรผันตามปริมาณใด?',
            'q_en' => '1. According to Snell\'s Law, refraction of light at an interface depends on:',
            'q_zh' => '1. 根据折射定律（Snell\'s Law），光线在两种介质界面的折射取决于哪个量？',
            'opts_th' => ['A' => 'ดัชนีหักเหของตัวกลางและไซน์ของมุมตกกระทบ ($n_1 \\sin \\theta_1 = n_2 \\sin \\theta_2$)', 'B' => 'กำลังขยายของเลนส์สายตา', 'C' => 'ความดันออสโมติกเชิงพิกัด', 'D' => 'มวลของตัวกลางหารด้วยปริมาณไฟฟ้า'],
            'opts_en' => ['A' => 'Refractive indices and sines of incident/refractive angles ($n_1 \\sin \\theta_1 = n_2 \\sin \\theta_2$)', 'B' => 'Magnifying power of eyepieces', 'C' => 'Coordinate osmotic pressure', 'D' => 'Medium mass divided by electricity'],
            'opts_zh' => ['A' => '光学折射率与入射角/折射角的正弦值 ($n_1 \\sin \\theta_1 = n_2 \\sin \\theta_2$)', 'B' => '目镜放大倍数', 'C' => '坐标渗透压', 'D' => '介质质量除以电量']
        ],
        [
            'correct' => 'B',
            'q_th' => '2. เลนส์ใกล้วัตถุ (Objective Lens) ของกล้องจุลทรรศน์ทำหน้าที่ทางฟิสิกส์หลักข้อใด?',
            'q_en' => '2. What is the primary physical function of the objective lens in a compound microscope?',
            'q_zh' => '2. 复式显微镜中物镜（Objective Lens）的主要物理作用是什么？',
            'opts_th' => ['A' => 'การเปลี่ยนความกว้างช่วงคลื่นเลเซอร์', 'B' => 'การรวมแสงเพื่อสร้างภาพจริงขนาดขยายขั้นต้น (Primary real image)', 'C' => 'การกรองแสงยูวีไม่พึงประสงค์', 'D' => 'การหน่วงความเร็วการสแกนเชิงเส้น'],
            'opts_en' => ['A' => 'Altering laser wave width', 'B' => 'Gathering light to form a primary magnified real image', 'C' => 'Filtering unwanted UV rays', 'D' => 'Delaying linear scan rates'],
            'opts_zh' => ['A' => '改变激光波宽', 'B' => '收集并折射光线以形成放大的初级实像 (Primary real image)', 'C' => '过滤无用紫外线', 'D' => '延迟线性扫描速率']
        ],
        [
            'correct' => 'C',
            'q_th' => '3. ปริมาณใดเป็นตัวชี้วัดความสามารถของเลนส์ในการรวบรวมแสงและแยกแยะรายละเอียดโครงสร้างขนาดเล็ก?',
            'q_en' => '3. Which physical parameter measures a lens\'s capability to gather light and resolve fine structural details?',
            'q_zh' => '3. 哪个物理参数表征了透镜收集光线和分辨微小结构细节的能力？',
            'opts_th' => ['A' => 'ความหนาของแผ่นเลนส์', 'B' => 'สัมประสิทธิ์ความต้านทานเฉือน', 'C' => 'รูรับแสงเชิงตัวเลข (Numerical Aperture - NA)', 'D' => 'ความยาวโฟลเดอร์พิกัด'],
            'opts_en' => ['A' => 'Thickness of lens element', 'B' => 'Shear resistance coefficient', 'C' => 'Numerical Aperture (NA)', 'D' => 'Coordinate folder length'],
            'opts_zh' => ['A' => '透镜元件厚度', 'B' => '剪切阻力系数', 'C' => '数值孔径 (Numerical Aperture - NA)', 'D' => '坐标文件夹长度']
        ],
        [
            'correct' => 'B',
            'q_th' => '4. ขีดจำกัดการเลี้ยวเบนของแสง (Abbe Diffraction Limit) ที่อธิบายความละเอียดของกล้องจุลทรรศน์แบบใช้แสง สรุปความกว้างขั้นต่ำของจุดพิกัดในข้อใด?',
            'q_en' => '4. The Abbe diffraction limit states that the minimum resolvable distance ($d$) is approximately:',
            'q_zh' => '4. 阿贝衍射极限（Abbe Diffraction Limit）指出光学显微镜的最小分辨距离（$d$）约为：',
            'opts_th' => ['A' => 'หนึ่งในสามของความหนาเนื้อเยื่อ', 'B' => 'ครึ่งหนึ่งของความยาวคลื่นแสงหารด้วยรูรับแสงเชิงตัวเลข ($d \\approx \\lambda / (2\\text{NA})$)', 'C' => 'สิบเท่าของความยาวสแกนเลเซอร์', 'D' => 'เท่ากับระยะโฟกัสของเลนส์ตา'],
            'opts_en' => ['A' => 'One-third of tissue thickness', 'B' => 'Half the light wavelength divided by numerical aperture ($d \\approx \\lambda / (2\\text{NA})$)', 'C' => 'Ten times the laser scan length', 'D' => 'Equal to eyepiece focal length'],
            'opts_zh' => ['A' => '组织厚度的三分之一', 'B' => '光波长的一半除以数值孔径 ($d \\approx \\lambda / (2\\text{NA})$)', 'C' => '激光扫描长度的十倍', 'D' => '等于目镜焦距']
        ],
        [
            'correct' => 'A',
            'q_th' => '5. กล้องจุลทรรศน์ฟลูออเรสเซนต์ (Fluorescence Microscope) ตรวจวัดเซลล์เป้าหมายโดยการดักวัดแสงชนิดใดที่เปล่งออกหลังจากดูดกลืนแสงกระตุ้น?',
            'q_en' => '5. Fluorescence microscopy detects targeted cells by capturing which light emitted after absorbing excitation light?',
            'q_zh' => '5. 荧光显微镜（Fluorescence Microscope）通过捕获吸收激发光后发射的什么光来检测目标细胞？',
            'opts_th' => ['A' => 'แสงเรืองคายพลังงานความยาวคลื่นที่ยาวขึ้น (Fluorescent emission at longer wavelength)', 'B' => 'รังสีเอ็กซ์ความหนาแน่นสูง', 'C' => 'แสงสะท้อนเปล่าทิศตรงข้าม', 'D' => 'รังสีอินฟราเรดความร้อนแฝง'],
            'opts_en' => ['A' => 'Fluorescent emission at a longer wavelength', 'B' => 'High-density X-rays', 'C' => 'Specular reflection only', 'D' => 'Latent infrared thermal rays'],
            'opts_zh' => ['A' => '波长较长的发射荧光 (Fluorescent emission at longer wavelength)', 'B' => '高能X射线', 'C' => '仅镜面反射光', 'D' => '红外热潜热辐射']
        ],
        [
            'correct' => 'B',
            'q_th' => '6. การใช้น้ำมันหยดเลนส์ (Immersion Oil) ช่วยเพิ่มความสามารถในการแยกรายละเอียดภาพของเลนส์ใกล้วัตถุกำลังขยายสูงอย่างไร?',
            'q_en' => '6. How does using immersion oil improve the resolution of high-magnification objective lenses?',
            'q_zh' => '6. 使用香柏油/镜油（Immersion Oil）如何提高高倍物镜的分辨率？',
            'opts_th' => ['A' => 'การทำให้สเปกตรัมแสงหดสั้น', 'B' => 'การจับคูค่าดัชนีหักเหให้ใกล้เคียงกับกระจกสไลด์เพื่อลดการสูญเสียแสงจากการหักเหหลุดนอกเลนส์ (Refractive index matching)', 'C' => 'การเพิ่มอุณหภูมิของสไลด์ตรวจ', 'D' => 'การขจัดฝุ่นละอองลอยบนผิว'],
            'opts_en' => ['A' => 'Shortening the light spectrum', 'B' => 'Matching refractive index of glass slide to minimize light refraction loss', 'C' => 'Increasing slide temperature', 'D' => 'Eliminating surface dust'],
            'opts_zh' => ['A' => '缩短光谱波长', 'B' => '匹配载玻片与透镜折射率以减少折射光流失 (Refractive index matching)', 'C' => '提高载玻片温度', 'D' => '消除表面灰尘']
        ],
        [
            'correct' => 'D',
            'q_th' => '7. การหาอัตราส่วนขนาดภาพบนตัวรับสัญญาณต่อขนาดวัตถุจริง เรียกว่าปริมาณใด?',
            'q_en' => '7. The ratio of image size on the sensor to the actual size of the object is:',
            'q_zh' => '7. 图像在传感器上的尺寸与物体实际尺寸之比被定义为什么？',
            'opts_th' => ['A' => 'ขีดจำกัดเบอร์นูลลี', 'B' => 'สัมประสิทธิ์ความต้านทานแรงดัน', 'C' => 'อัตราส่วนดัชนีสะท้อนแสง', 'D' => 'กำลังขยายของเลนส์ (Magnification)'],
            'opts_en' => ['A' => 'Bernoulli limit', 'B' => 'Pressure resistance coefficient', 'C' => 'Reflection index ratio', 'D' => 'Lens magnification (Magnification)'],
            'opts_zh' => ['A' => '伯努利极限', 'B' => '承压力系数', 'C' => '反射率比', 'D' => '透镜放大倍数 (Magnification)']
        ],
        [
            'correct' => 'C',
            'q_th' => '8. การประยุกต์ใช้เทคโนโลยีปัญญาประดิษฐ์ (AI) ในการวิเคราะห์ภาพถ่ายชีวภาพ (Bioimage Analysis) ช่วยทำงานใดทดแทนตาคน?',
            'q_en' => '8. In digital bioimage analysis, what task is commonly performed automatically using AI algorithms?',
            'q_zh' => '8. 在数字化生物图像分析中，通常利用AI算法自动执行哪项任务？',
            'opts_th' => ['A' => 'การบิดก๊าซในตู้เพาะเลี้ยง', 'B' => 'การกรองชาร์จไอออนไฟฟ้า', 'C' => 'การแบ่งส่วนแยกขอบเขตโครงสร้างเซลล์ (Image Segmentation)', 'D' => 'การเร่งตะกอนมวลสารในเครื่องเหวี่ยง'],
            'opts_en' => ['A' => 'Compressing gas in incubators', 'B' => 'Filtering electric charge ions', 'C' => 'Image Segmentation of cell boundaries', 'D' => 'Accelerating particle sedimentation'],
            'opts_zh' => ['A' => '压缩培养箱内的气体', 'B' => '过滤电荷离子', 'C' => '细胞边界的图像分割 (Image Segmentation)', 'D' => '加速粒子沉降']
        ],
        [
            'correct' => 'A',
            'q_th' => '9. อุปกรณ์ทางแสงชนิดใดที่ยอมให้เฉพาะความยาวคลื่นแสงที่เฉพาะเจาะจงผ่าน และต้านทานคลื่นความถี่อื่นในกล้องฟลูออเรสเซนต์?',
            'q_en' => '9. Which optical component allows specific wavelengths to pass while blocking others in a fluorescence microscope?',
            'q_zh' => '9. 在荧光显微镜中，哪种光学元件只允许特定波长通过而阻挡其他波长？',
            'opts_th' => ['A' => 'ตัวกรองแสงทางทัศนศาสตร์ (Optical Filter)', 'B' => 'ปรีซึมหักเหกลับขั้ว', 'C' => 'แผ่นสนามไฟฟ้าความเร็วสลับ', 'D' => 'แผ่นกระจกสะท้อนจลน์'],
            'opts_en' => ['A' => 'Optical Filter', 'B' => 'Polarization inversion prism', 'C' => 'Variable electric field plate', 'D' => 'Kinetic mirror plate'],
            'opts_zh' => ['A' => '光学滤光片 (Optical Filter)', 'B' => '偏振反转棱镜', 'C' => '可变电场板', 'D' => '动能反射镜板']
        ],
        [
            'correct' => 'B',
            'q_th' => '10. ความคลาดทางทัศนศาสตร์ (Optical Aberration) เช่น ความคลาดทรงกลมและคลาดสี ส่งผลต่อความคมชัดภาพอย่างไร?',
            'q_en' => '10. How do optical aberrations, such as spherical and chromatic aberrations, affect image quality?',
            'q_zh' => '10. 球面像差和色像差等光学像差（Optical Aberration）对成像质量有什么影响？',
            'opts_th' => ['A' => 'ทำให้ภาพสว่างขึ้นอย่างไร้เหตุผล', 'B' => 'ทำให้ภาพมัว เบลอ บิดเบือน หรือเกิดรุ้งที่ขอบวัตถุ (Image blur and color fringing)', 'C' => 'ทำให้ขนาดกำลังขยายคงตัวสูงขึ้น', 'D' => 'ทำให้สปอร์เร่งการหมุนควง'],
            'opts_en' => ['A' => 'Brightening images without physical cause', 'B' => 'Causing image blur, distortion, or color fringing', 'C' => 'Stabilizing higher magnification limits', 'D' => 'Accelerating spore rotational precession'],
            'opts_zh' => ['A' => '无物理原因地使图像变亮', 'B' => '导致图像模糊、畸变或边缘色散 (Image blur and color fringing)', 'C' => '稳定更高的放大倍数极限', 'D' => '加速孢子旋转进动']
        ]
    ];

    $matching_terms = [
        ['correct' => 'A', 'th' => '1. Snell\'s Law', 'en' => '1. Snell\'s Law', 'zh' => '1. 折射定律 (Snell\'s Law)'],
        ['correct' => 'B', 'th' => '2. Refractive Index', 'en' => '2. Refractive Index', 'zh' => '2. 折射率'],
        ['correct' => 'C', 'th' => '3. Numerical Aperture', 'en' => '3. Numerical Aperture', 'zh' => '3. 数值孔径'],
        ['correct' => 'D', 'th' => '4. Diffraction Limit', 'en' => '4. Diffraction Limit', 'zh' => '4. 衍射极限'],
        ['correct' => 'E', 'th' => '5. Fluorescence', 'en' => '5. Fluorescence', 'zh' => '5. 荧光'],
        ['correct' => 'F', 'th' => '6. Objective Lens', 'en' => '6. Objective Lens', 'zh' => '6. 物镜'],
        ['correct' => 'G', 'th' => '7. Optical Filter', 'en' => '7. Optical Filter', 'zh' => '7. 滤光片'],
        ['correct' => 'H', 'th' => '8. Immersion Oil', 'en' => '8. Immersion Oil', 'zh' => '8. 镜油'],
        ['correct' => 'I', 'th' => '9. Lens Aberration', 'en' => '9. Lens Aberration', 'zh' => '9. 像差'],
        ['correct' => 'J', 'th' => '10. Image Segmentation', 'en' => '10. Image Segmentation', 'zh' => '10. 图像分割']
    ];

    $matching_defs = [
        'A' => ['th' => 'สมการระบุความสัมพันธ์ของมุมแสงเดินทางหักเหข้ามรอยต่อตัวกลาง ($n_1 \\sin \\theta_1 = n_2 \\sin \\theta_2$)', 'en' => 'Formula relating angles of incidence and refraction for light crossing media ($n_1 \\sin \\theta_1 = n_2 \\sin \\theta_2$)', 'zh' => '表明光跨越不同介质表面入射与折射角正弦比值的物理定律（$n_1 \\sin \\theta_1 = n_2 \\sin \\theta_2$）'],
        'B' => ['th' => 'อัตราส่วนความเร็วของแสงในสุญญากาศเปรียบเทียบกับความเร็วในตัวกลางนั้น ๆ', 'en' => 'Ratio of speed of light in vacuum to speed in the respective medium', 'zh' => '光在真空中的速度与在该特定介质中速度的比值'],
        'C' => ['th' => 'ปริมาณไร้มิติระบุความสามารถเลนส์ในการรวบรวมมุมแสงตื้นลึกพิกัด ($n \\sin \\alpha$)', 'en' => 'Dimensionless rating indicating the light-gathering capability of an objective lens ($n \\sin \\alpha$)', 'zh' => '表征物镜汇聚光线、决定镜下成像采光本领的无量纲物理量（$n \\sin \\alpha$）'],
        'D' => ['th' => 'ขีดจำกัดความละเอียดเชิงพื้นที่ต่ำสุดที่ห้ามกล้องแยกวัตถุชิดกัน ($d = \\lambda / (2\\text{NA})$)', 'en' => 'Theoretical limit of optical resolution set by light wave diffraction properties ($d = \\lambda / (2\\text{NA})$)', 'zh' => '由光波波动衍射本能所限定的物理显微镜光学极限最小分辨限距（$d = \\lambda / (2\\text{NA})$）'],
        'E' => ['th' => 'การปลดปล่อยพลังงานแสงความยาวคลื่นยาวออกมาหลังได้รับแสงความยาวคลื่นสั้นกระตุ้น', 'en' => 'Absorption of short-wavelength photons followed by emission of longer-wavelength photons', 'zh' => '激发态物质在吸收短波光波后自发辐射出波长较长光波的冷发光物理现象'],
        'F' => ['th' => 'ชุดเลนส์รวมแสงชุดแรกสุดของกล้องจุลทรรศน์ที่อยู่ติดใกล้กับวัตถุตรวจ', 'en' => 'Optical lens assembly closest to specimen, generating primary magnified real image', 'zh' => '显微光学系统中最接近被检样品的首级放大透镜镜组'],
        'G' => ['th' => 'แผ่นทัศนศาสตร์สำหรับสกัดกรองให้คลื่นแสงเฉพาะช่วงสีผ่านฉลุย', 'en' => 'Thin plate transmitting specific wavelengths of light while reflecting/blocking others', 'zh' => '允许特定光谱段单色光通过，反射或过滤其他光谱色光的精密薄片'],
        'H' => ['th' => 'ของเหลวที่มีค่าดัชนีหักเหสูงหยดบนสไลด์แก้วต้านแสงสะท้อนรอยต่อ', 'en' => 'Liquid with refractive index matching glass, used to fill airspace under lens', 'zh' => '折射率与盖玻片一致，滴在标本上以驱除空气以增大透镜数值孔径的专用液体'],
        'I' => ['th' => 'ความบกพร่องของระบบเลนส์ที่ทำให้ภาพไม่คมชัดหรือเกิดความพร่าเลือนบิดเบี้ยว', 'en' => 'Physical imperfections in lens systems leading to image distortion or color dispersion', 'zh' => '由于透镜设计或材料折射本领本身不均匀导致的成像模糊、几何畸变物理缺陷'],
        'J' => ['th' => 'การประยุกต์ใช้โปรแกรมดิจิทัลในการวาดสกัดแยกขอบเขตและโครงสร้างของเซลล์', 'en' => 'Digital computation step dividing an image into constituent objects or cell regions', 'zh' => '利用数字图像处理或机器学习，自动识图勾勒分离出画面中细胞区域轮廓的技术']
    ];

    seed_chapter_quiz($db, 11, $mcqs, $matching_terms, $matching_defs);
}

// ──────────────────────────────────────────────────────────────────
// CHAPTER 12: ฟิสิกส์นิวเคลียร์และกัมมันตภาพรังสี (Nuclear Physics & Radioactivity)
// ──────────────────────────────────────────────────────────────────
function seed_chapter_12_quiz($db) {
    $mcqs = [
        [
            'correct' => 'A',
            'q_th' => '1. รังสีชนิดใดที่มีประจุบวกขนาด 2 หน่วยและมีมวลเท่ากับนิวเคลียสของธาตุฮีเลียม?',
            'q_en' => '1. Which radiation has a $+2$ electric charge and a mass equivalent to a helium nucleus?',
            'q_zh' => '1. 哪种辐射带有 $+2$ 个单位的电荷，并且质量等于氦核？',
            'opts_th' => ['A' => 'รังสีแอลฟา (Alpha particles)', 'B' => 'รังสีบีตาบวก', 'C' => 'รังสีแกมมาสะสม', 'D' => 'รังสีเอ็กซ์ความหนาแน่น'],
            'opts_en' => ['A' => 'Alpha particles', 'B' => 'Beta-plus particles', 'C' => 'Gamma rays', 'D' => 'X-rays'],
            'opts_zh' => ['A' => '阿尔法粒子 (Alpha particles)', 'B' => '正贝塔粒子', 'C' => '伽马射线', 'D' => 'X射线']
        ],
        [
            'correct' => 'B',
            'q_th' => '2. ค่าครึ่งชีวิต (Half-life) ของธาตุกัมมันตรังสี หมายถึงช่วงเวลาที่ส่งผลอย่างไรต่อปริมาณนิวเคลียสเริ่มต้น?',
            'q_en' => '2. What does the radioactive half-life represent regarding the initial active nuclei?',
            'q_zh' => '2. 放射性半衰期（Half-life）是指使得初始活性核数量发生什么变化的所需时间？',
            'opts_th' => ['A' => 'เวลาที่มวลของระบบขยายเป็น 2 เท่า', 'B' => 'เวลาที่จำนวนนิวเคลียสกัมมันตรังสีสลายตัวเหลือครึ่งหนึ่งของปริมาณเริ่มต้น', 'C' => 'เวลาที่อุณหภูมิสลายลดลงเหลือศูนย์สัมบูรณ์', 'D' => 'เวลาที่ประจุไฟฟ้าขยายขั้วลบ'],
            'opts_en' => ['A' => 'Time required for mass to double', 'B' => 'Time required for half of the radioactive nuclei to decay', 'C' => 'Time for temperature to reach absolute zero', 'D' => 'Time for charge to polarize negatively'],
            'opts_zh' => ['A' => '质量翻倍所需时间', 'B' => '一半的放射性活性核发生衰变、数量仅剩下一半的所需时间', 'C' => '温度达到绝对零度所需时间', 'D' => '电荷产生负极化所需时间']
        ],
        [
            'correct' => 'C',
            'q_th' => '3. ไอโซโทปกัมมันตรังสีฟอสฟอรัส-32 ($^{32}P$) นิยมนำมาใช้เป็นฉลากสารกัมมันตรังสี (Radioactive label) เพื่อติดตามสารชีวโมเลกุลข้อใด?',
            'q_en' => '3. The radioisotope Phosphorus-32 ($^{32}P$) is commonly used as a radioactive label to track which biomolecule?',
            'q_zh' => '3. 放射性同位素磷-32（$^{32}P$）常作为放射性标记物（Radioactive label）来追踪哪种生物分子？',
            'opts_th' => ['A' => 'โครงสร้างผนังเซลล์คอเลสเตอรอล', 'B' => 'แก๊สออกซิเจนในทางเดินหายใจ', 'C' => 'กรดนิวคลีอิกสายดีเอ็นเอ (DNA/RNA)', 'D' => 'โปรตีนเยื่อกรองชั้นนอก'],
            'opts_en' => ['A' => 'Cell wall cholesterol structure', 'B' => 'Oxygen gas in respiration', 'C' => 'DNA/RNA nucleic acids', 'D' => 'Outer filtration membrane proteins'],
            'opts_zh' => ['A' => '细胞壁胆固醇结构', 'B' => '呼吸作用中的氧气', 'C' => '核酸分子链 (DNA/RNA)', 'D' => '外过滤膜蛋白']
        ],
        [
            'correct' => 'B',
            'q_th' => '4. เครื่องสแกนแบบ PET (Positron Emission Tomography) อาศัยการตรวจวัดรังสีแกมมาสะท้อนกลับคู่ ที่เกิดจากกระบวนการทางฟิสิกส์ข้อใดในร่างกาย?',
            'q_en' => '4. Positron Emission Tomography (PET scan) detects twin gamma rays produced by which physics event in the body?',
            'q_zh' => '4. PET扫描仪（Positron Emission Tomography）通过检测由人体内哪个物理事件产生的双向共轭伽马射线？',
            'opts_th' => ['A' => 'การรวมตัวของประตูนิวเคลียร์ฟิชชัน', 'B' => 'การสลายทลายล้างอนุภาคคู่ระหว่างโพซิตรอนและอิเล็กตรอน (Electron-Positron Annihilation)', 'C' => 'การหักเหหักเหแสงสะท้อนเลนส์', 'D' => 'การหดตัวกล้ามเนื้อเชิงดล'],
            'opts_en' => ['A' => 'Nuclear fission gates aggregation', 'B' => 'Electron-Positron Annihilation event', 'C' => 'Refractive reflection from lenses', 'D' => 'Impulsive muscle contraction'],
            'opts_zh' => ['A' => '核裂变门聚集', 'B' => '正负电子湮灭事件 (Electron-Positron Annihilation)', 'C' => '透镜的折射反射', 'D' => '脉冲式肌肉收缩']
        ],
        [
            'correct' => 'A',
            'q_th' => '5. อุปกรณ์ใดทำหน้าที่ตรวจประจุและวัดจำนวนอนุภาครังสีเร่งผ่านความต่างศักย์เหนี่ยวนำขั้วก๊าซในกระบอกวัด?',
            'q_en' => '5. Which instrument detects and measures ionizing radiation particles using gas ionization inside a tube?',
            'q_zh' => '5. 哪种仪器利用管内气体电离产生的电子流来检测和计数电离辐射粒子？',
            'opts_th' => ['A' => 'หัววัดไกเกอร์-มุลเลอร์ (Geiger-Muller Counter)', 'B' => 'เซ็นเซอร์วัดการนำไฟฟ้าระนาบร่วม', 'C' => 'คานรับแรงความชันแสง', 'D' => 'เครื่องแบ่งส่วนวิดีโอดิจิทัล'],
            'opts_en' => ['A' => 'Geiger-Muller Counter', 'B' => 'Coplanar electrical conductivity sensor', 'C' => 'Optical gradient force cantilever', 'D' => 'Digital video segmenter'],
            'opts_zh' => ['A' => '盖革-米勒计数器 (Geiger-Muller Counter)', 'B' => '共面电导率传感器', 'C' => '光梯度力悬臂梁', 'D' => '数字视频分割器']
        ],
        [
            'correct' => 'D',
            'q_th' => '6. การฉายรังสีแกมมา (Gamma Irradiation) เพื่อฆ่าเชื้ออุปกรณ์ห้องปฏิบัติการ อาศัยกลไกฟิสิกส์เคมีหลักใดในสลายสารจุลชีพ?',
            'q_en' => '6. Gamma irradiation sterilizes lab tools by utilizing which physicochemical mechanism to destroy microbes?',
            'q_zh' => '6. 伽马射线辐照（Gamma Irradiation）杀菌消毒实验室仪器，是利用什么物理化学机制来消灭微生物的？',
            'opts_th' => ['A' => 'การเพิ่มสัมประสิทธิ์เสียดทานจนเกิดความร้อนแห้ง', 'B' => 'การบีบอัดความดันออสโมติกเชิงขั้ว', 'C' => 'การหยุดนิ่งเคลื่อนไหวของประจุไฟฟ้าเยื่อ', 'D' => 'การแตกตัวเป็นไอออนของโมเลกุลน้ำเพื่อสร้างอนุมูลอิสระทำลายสายดีเอ็นเอ (Radiolysis of water producing free radicals to damage DNA)'],
            'opts_en' => ['A' => 'Increasing friction to generate dry heat', 'B' => 'Polar osmotic pressure compression', 'C' => 'Freezing membrane potential charge migration', 'D' => 'Radiolysis of water to produce free radicals that break DNA strands'],
            'opts_zh' => ['A' => '增加摩擦产生干热', 'B' => '极性渗透压压缩', 'C' => '冻结膜电位电荷迁移', 'D' => '辐照促使水分电离产生自由基，攻击并斩断微生物DNA链 (Radiolysis of water)']
        ],
        [
            'correct' => 'B',
            'q_th' => '7. ฐานของรังสีสมมูลที่ประเมินผลกระทบทางชีววิทยาต่อร่างกายมนุษย์ในทางความปลอดภัยทางรังสี คือหน่วยใด?',
            'q_en' => '7. The SI unit of equivalent radiation dose, evaluating biological impact on human tissue, is:',
            'q_zh' => '7. 在辐射安全防护中，评估电离辐射对人体造成的生物效应的等效剂量国际单位是什么？',
            'opts_th' => ['A' => 'เกรย์ ($Gy$)', 'B' => 'ซีเวิร์ต (Sievert - Sv)', 'C' => 'เบ็กเคอเรล ($Bq$)', 'D' => 'คูลอมบ์ต่อกิโลกรัม'],
            'opts_en' => ['A' => 'Gray ($Gy$)', 'B' => 'Sievert (Sv)', 'C' => 'Becquerel ($Bq$)', 'D' => 'Coulombs per kilogram'],
            'opts_zh' => ['A' => '戈瑞 ($Gy$)', 'B' => '希沃特 (Sievert - Sv)', 'C' => '贝克勒尔 ($Bq$)', 'D' => '库仑/千克']
        ],
        [
            'correct' => 'C',
            'q_th' => '8. หากตัวอย่างไอโซโทปกัมมันตรังสีชนิดหนึ่งมีปริมาณเริ่มต้น 100% สลายตัวผ่านไปเป็นเวลาเท่ากับสองเท่าของครึ่งชีวิต จะคงเหลือปริมาณอยู่กี่เปอร์เซ็นต์?',
            'q_en' => '8. If a radioactive isotope sample starts at 100%, how much remains after a duration equal to twice its half-life?',
            'q_zh' => '8. 如果一种放射性同位素样品的初始活性为 100%，在经历等于其半衰期两倍的时间后，还剩下多少百分比？',
            'opts_th' => ['A' => '50%', 'B' => '0%', 'C' => '25%', 'D' => '12.5%'],
            'opts_en' => ['A' => '50%', 'B' => '0%', 'C' => '25%', 'D' => '12.5%'],
            'opts_zh' => ['A' => '50%', 'B' => '0%', 'C' => '25%', 'D' => '12.5%']
        ],
        [
            'correct' => 'A',
            'q_th' => '9. รังสีที่มีอำนาจทะลuทะลวงผ่านสิ่งกีดขวางได้สูงที่สุดเมื่อเทียบกับอนุภาคชนิดอื่นคือข้อใด?',
            'q_en' => '9. Which radiation has the highest penetrating power compared to other nuclear emissions?',
            'q_zh' => '9. 与其他核发散粒子相比，哪种辐射的穿透力最强？',
            'opts_th' => ['A' => 'รังสีแกมมา (Gamma rays)', 'B' => 'อนุภาคแอลฟา', 'C' => 'อนุภาคบีตาตรง', 'D' => 'แสงเรืองคายทัศนศาสตร์'],
            'opts_en' => ['A' => 'Gamma rays', 'B' => 'Alpha particles', 'C' => 'Beta particles', 'D' => 'Optical fluorescence light'],
            'opts_zh' => ['A' => '伽马射线 (Gamma rays)', 'B' => '阿尔法粒子', 'C' => '贝塔粒子', 'D' => '光电发光荧光']
        ],
        [
            'correct' => 'B',
            'q_th' => '10. การเหนี่ยวนำขั้วประจุและเร่งการทำลายสารพันธุกรรมด้วยรังสีที่แตกตัวเป็นไอออน (Ionizing Radiation) แตกต่างจากรังสีที่ไม่แตกตัวเป็นไอออนอย่างไร?',
            'q_en' => '10. What makes ionizing radiation physically different from non-ionizing radiation regarding molecular impacts?',
            'q_zh' => '10. 就分子影响而言，电离辐射与非电离辐射在物理上有何不同？',
            'opts_th' => ['A' => 'มีกำลังขยายพัลส์แม่เหล็กมากกว่า', 'B' => 'มีพลังงานโฟตอนสูงพอที่จะดึงอิเล็กตรอนออกจากวงโคจรของอะตอมเพื่อสร้างไอออน (Energy high enough to remove bound electrons from atoms)', 'C' => 'มีความชื้นแฝงสะสมมากกว่าสี่เท่า', 'D' => 'ไม่มีอำนาจเบี่ยงศักย์ทอร์ก'],
            'opts_en' => ['A' => 'Has higher magnetic pulse magnification', 'B' => 'Has photon energy high enough to remove bound electrons from atoms', 'C' => 'Carries four times higher latent moisture', 'D' => 'Lacks angular torque deflecting ability'],
            'opts_zh' => ['A' => '具有更高的磁脉冲放大率', 'B' => '光子能量足够高，可以将束缚电子从原子中剥离以形成电离离子 (Ionizing)', 'C' => '携带高出四倍的潜在水分', 'D' => '缺乏偏转角力矩的能力']
        ]
    ];

    $matching_terms = [
        ['correct' => 'A', 'th' => '1. Radioactive Decay', 'en' => '1. Radioactive Decay', 'zh' => '1. 放射性衰变'],
        ['correct' => 'B', 'th' => '2. Half-Life', 'en' => '2. Half-Life', 'zh' => '2. 半衰期'],
        ['correct' => 'C', 'th' => '3. Phosphorus-32', 'en' => '3. Phosphorus-32', 'zh' => '3. 磷-32'],
        ['correct' => 'D', 'th' => '4. PET Scan', 'en' => '4. PET Scan', 'zh' => '4. PET 正电子扫描'],
        ['correct' => 'E', 'th' => '5. Geiger Counter', 'en' => '5. Geiger Counter', 'zh' => '5. 盖革计数器'],
        ['correct' => 'F', 'th' => '6. Gamma Sterilization', 'en' => '6. Gamma Sterilization', 'zh' => '6. 伽马射线灭菌'],
        ['correct' => 'G', 'th' => '7. Ionizing Radiation', 'en' => '7. Ionizing Radiation', 'zh' => '7. 电离辐射'],
        ['correct' => 'H', 'th' => '8. Equivalent Dose (Sv)', 'en' => '8. Equivalent Dose (Sv)', 'zh' => '8. 等效剂量 (Sv)'],
        ['correct' => 'I', 'th' => '9. Positron', 'en' => '9. Positron', 'zh' => '9. 正电子'],
        ['correct' => 'J', 'th' => '10. Water Radiolysis', 'en' => '10. Water Radiolysis', 'zh' => '10. 水的辐射电离']
    ];

    $matching_defs = [
        'A' => ['th' => 'การคายรังสีจากนิวเคลียสที่ไม่เสถียรเพื่อพยายามปรับสภาพเข้าสู่จุดเสถียร', 'en' => 'Spontaneous emission of radiation by unstable atomic nuclei to reach stability', 'zh' => '不稳定原子核自发放射出辐射能量以达到较稳定能态的衰变过程'],
        'B' => ['th' => 'เวลาที่จำนวนนิวเคลียสสารสลายตัวลดลงเหลือครึ่งหนึ่งของปริมาณก่อนหน้า', 'en' => 'Time required for half of a sample of radioactive nuclei to decay', 'zh' => '放射性核素活性粒子数量自发衰减至其初始值一半所需的特定时间'],
        'C' => ['th' => 'ไอโซโทปบีตาลบที่นิยมใช้ติดตามห่วงสายฟอสเฟตในงานวิเคราะห์ DNA', 'en' => 'Beta-emitting radioisotope commonly used to label phosphate backbones in DNA', 'zh' => '在分子生物学中广泛用于标记和示踪核酸（DNA/RNA）磷酸骨架的贝塔发射同位素'],
        'D' => ['th' => 'การจำลองภาพตัดขวางในร่างกายผ่านเครื่องจับแสงความหนาแน่นจากการชนสลายประจุโพซิตรอน', 'en' => 'Tomographic medical imaging using positron-emitting radiotracers', 'zh' => '利用放射性核素释放的正电子与电子发生湮灭，重建体内生理代谢图像的医学成像术'],
        'E' => ['th' => 'กระบอกดักวัดไอออนที่ตรวจนับความดันพัลส์ประจุไฟกระแสของอนุภาครังสี', 'en' => 'Gas-filled tube transducer that counts ionizing radiation events', 'zh' => '利用充气金属管发生雪崩式电离来计数单个电离辐射粒子事件的仪器'],
        'F' => ['th' => 'การเหนี่ยวนำขจัดเชื้อโรคบนอุปกรณ์ด้วยรังสีคลื่นแม่เหล็กไฟฟ้าแกมมาพลังงานสูง', 'en' => 'Using high-energy gamma rays to kill bacteria and virus on laboratory tools', 'zh' => '在常温下利用高能伽马射线击碎微生物DNA链，以彻底灭菌消毒的技术'],
        'G' => ['th' => 'รังสีที่มีพลังงานโฟตอนสูงพอที่จะแยกอิเล็กตรอนออกจากวงโคจรอะตอมได้', 'en' => 'Radiation carrying enough energy per quantum to liberate bound electrons', 'zh' => '每个量子携带足够高能量，能使物质原子发生电离（剥离电子）的辐射'],
        'H' => ['th' => 'หน่วยซีเวิร์ตสำหรับวัดระดับอันตรายหรือผลกระทบทางชีวภาพของรังสีต่อเนื้อเยื่อร่างกาย', 'en' => 'SI unit measuring equivalent radiation dose based on biological harm', 'zh' => '以希沃特（Sv）为单位，表征电离辐射在生物体组织中产生生物学危害程度的剂量值'],
        'I' => ['th' => 'ปฏิอนุภาคของอิเล็กตรอนที่มีประจุบวกและมวลเท่ากัน เกิดจากการสลายตัวบีตาบวก', 'en' => 'Antiparticle of the electron, carrying a $+1$ charge and emitted in beta-plus decay', 'zh' => '电子的反粒子，带有 $+1$ 个单位电荷，在正贝塔衰变中自核内喷射而出'],
        'J' => ['th' => 'การสลายตัวของโมเลกุลน้ำภายใต้รังสีพลังงานสูง ก่อเกิดอนุมูลอิสระเข้าทลายเซลล์', 'en' => 'Chemical decomposition of water molecules induced by ionizing radiation', 'zh' => '水分子在电离辐射轰击下发生分解化学键，产生高度活性自由基的过程']
    ];

    seed_chapter_quiz($db, 12, $mcqs, $matching_terms, $matching_defs);
}
