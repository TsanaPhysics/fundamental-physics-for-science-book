<?php
/**
 * View Partial: admin/manage_quizzes
 * Admin interface to manage quiz questions dynamically.
 */
?>
<div class="header-bar">
    <h1>จัดการเนื้อหาแบบทดสอบ</h1>
    <p style="color: var(--text-muted); margin-top: 5px;">เพิ่ม ลบ หรือแก้ไขข้อสอบรายบท (MCQ และ Matching)</p>
</div>

<div style="background: var(--card-bg, #111827); border:1px solid rgba(255,255,255,0.05); padding: 25px; border-radius: 12px; margin-bottom: 20px;">
    <div style="display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap;">
        <div style="flex: 1; min-width: 200px;">
            <label style="display:block; margin-bottom:8px; font-weight:bold; color:white;">เลือกบทเรียน</label>
            <select id="select-chapter" class="form-control" style="background:#1f2937; color:white; border:1px solid rgba(255,255,255,0.1); width:100%;">
                <?php for($i=1; $i<=12; $i++): ?>
                    <option value="<?php echo $i; ?>">บทที่ <?php echo $i; ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <div style="flex: 1; min-width: 200px;">
            <label style="display:block; margin-bottom:8px; font-weight:bold; color:white;">ประเภทข้อสอบ</label>
            <select id="select-type" class="form-control" style="background:#1f2937; color:white; border:1px solid rgba(255,255,255,0.1); width:100%;">
                <option value="mcq">แบบเลือกตอบ (MCQ)</option>
                <option value="matching">แบบจับคู่ (Matching)</option>
            </select>
        </div>
        <div>
            <button type="button" class="btn-primary" onclick="loadQuestions()" style="padding: 10px 20px;"><i class="fas fa-search"></i> โหลดข้อมูล</button>
        </div>
    </div>
</div>

<!-- Questions List -->
<div id="questions-container" style="display: none;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
        <h2 style="color: white; margin: 0;">รายการข้อสอบ</h2>
        <div style="display: flex; gap: 10px;">
            <button class="btn-primary" onclick="openImportModal()" style="background: #3b82f6; border-color: #3b82f6;">
                <i class="fas fa-file-import"></i> นำเข้าข้อสอบ (JSON)
            </button>
            <button class="btn-primary" onclick="openAddModal()" style="background: #10b981; border-color: #10b981;">
                <i class="fas fa-plus"></i> เพิ่มข้อสอบใหม่
            </button>
        </div>
    </div>
    
    <div id="questions-list" style="display: flex; flex-direction: column; gap: 15px;">
        <!-- Questions will be loaded here -->
    </div>
</div>

<!-- Add/Edit Modal -->
<div id="quizModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: #1f2937; padding: 30px; border-radius: 12px; width: 90%; max-width: 800px; max-height: 90vh; overflow-y: auto; border: 1px solid rgba(255,255,255,0.1);">
        <h3 id="modalTitle" style="color: white; margin-top: 0; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 15px;">เพิ่มข้อสอบใหม่</h3>
        
        <form id="quizForm" onsubmit="saveQuestion(event)">
            <input type="hidden" id="q_id" value="0">
            
            <div style="margin-bottom: 15px;">
                <label style="color: white; font-weight: bold; display: block; margin-bottom: 5px;">คำถาม (ภาษาไทย)</label>
                <textarea id="q_th" class="form-control" rows="3" required style="width: 100%; background: #111827; color: white; border: 1px solid rgba(255,255,255,0.2);"></textarea>
            </div>
            
            <div style="margin-bottom: 15px;">
                <label style="color: white; font-weight: bold; display: block; margin-bottom: 5px;">เฉลยคำตอบ (เช่น A, B, C, D)</label>
                <input type="text" id="q_correct" class="form-control" required style="width: 100%; background: #111827; color: white; border: 1px solid rgba(255,255,255,0.2);">
            </div>
            
            <div id="options-container" style="background: rgba(0,0,0,0.2); padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <h4 style="color: var(--primary); margin-top: 0;">ตัวเลือก (สำหรับ MCQ)</h4>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div><label style="color:white;">Option A</label><input type="text" id="opt_A" class="form-control" style="width: 100%; background: #111827; color: white; border: 1px solid rgba(255,255,255,0.2);"></div>
                    <div><label style="color:white;">Option B</label><input type="text" id="opt_B" class="form-control" style="width: 100%; background: #111827; color: white; border: 1px solid rgba(255,255,255,0.2);"></div>
                    <div><label style="color:white;">Option C</label><input type="text" id="opt_C" class="form-control" style="width: 100%; background: #111827; color: white; border: 1px solid rgba(255,255,255,0.2);"></div>
                    <div><label style="color:white;">Option D</label><input type="text" id="opt_D" class="form-control" style="width: 100%; background: #111827; color: white; border: 1px solid rgba(255,255,255,0.2);"></div>
                </div>
            </div>
            
            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" class="btn-secondary" onclick="closeModal()" style="padding: 10px 20px; background: #4b5563; border: none; color: white; border-radius: 6px; cursor: pointer;">ยกเลิก</button>
                <button type="submit" class="btn-primary" style="padding: 10px 20px;"><i class="fas fa-save"></i> บันทึกข้อมูล</button>
            </div>
        </form>
    </div>
</div>

<!-- Import Modal -->
<div id="importModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: #1f2937; padding: 30px; border-radius: 12px; width: 90%; max-width: 600px; max-height: 90vh; overflow-y: auto; border: 1px solid rgba(255,255,255,0.1);">
        <h3 style="color: white; margin-top: 0; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 15px;">
            <i class="fas fa-file-import"></i> นำเข้าข้อสอบหลายข้อ (JSON)
        </h3>
        <p style="color: var(--text-muted); font-size: 0.9rem;">
            โปรดวางข้อความในรูปแบบ JSON Array หรือเลือกไฟล์ .txt / .json<br>
            ตัวอย่าง: <code style="background: #111827; padding: 2px 4px; border-radius: 4px;">[{"question_text_th": "คำถาม?", "correct_answer": "A", "options_th": {"A": "1", "B": "2"}}]</code>
        </p>
        
        <form id="importForm" onsubmit="submitImport(event)">
            <div style="margin-bottom: 15px;">
                <input type="file" id="importFile" accept=".txt,.json" class="form-control" style="background: #111827; color: white; border: 1px solid rgba(255,255,255,0.2); padding: 5px;" onchange="handleFileUpload(event)">
            </div>
            
            <div style="margin-bottom: 15px;">
                <label style="color: white; font-weight: bold; display: block; margin-bottom: 5px;">วางข้อความ JSON ที่นี่</label>
                <textarea id="importText" class="form-control" rows="8" required style="width: 100%; background: #111827; color: white; border: 1px solid rgba(255,255,255,0.2); font-family: monospace; font-size: 0.85rem;"></textarea>
            </div>
            
            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" class="btn-secondary" onclick="closeImportModal()" style="padding: 10px 20px; background: #4b5563; border: none; color: white; border-radius: 6px; cursor: pointer;">ยกเลิก</button>
                <button type="submit" class="btn-primary" style="padding: 10px 20px; background: #3b82f6;"><i class="fas fa-upload"></i> นำเข้าข้อสอบ</button>
            </div>
        </form>
    </div>
</div>

<script>
let currentQuestions = [];

function loadQuestions() {
    const chapter = document.getElementById('select-chapter').value;
    const type = document.getElementById('select-type').value;
    
    document.getElementById('questions-container').style.display = 'block';
    const list = document.getElementById('questions-list');
    list.innerHTML = '<div style="color: white; text-align: center; padding: 20px;">กำลังโหลด... <i class="fas fa-spinner fa-spin"></i></div>';
    
    fetch(`admin_api_quiz.php?action=get_questions&chapter_num=${chapter}&question_type=${type}`)
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok (' + response.status + ')');
            return response.text();
        })
        .then(text => {
            try {
                const data = JSON.parse(text);
                if (data.success) {
                    currentQuestions = data.data;
                    renderQuestions(currentQuestions);
                } else {
                    list.innerHTML = `<div style="color: #ef4444; text-align: center; padding: 20px;">Error: ${data.message}</div>`;
                }
            } catch (e) {
                console.error("JSON Parse Error. Server returned:", text);
                list.innerHTML = `<div style="color: #ef4444; text-align: center; padding: 20px;">เซิร์ฟเวอร์ตอบกลับผิดพลาด ไม่ใช่ JSON (กด F12 ดู Console)<br><textarea style="width:100%; height:80px; margin-top:10px; color:white; background:black; font-size:12px;">${text.substring(0, 300)}</textarea></div>`;
            }
        })
        .catch(err => {
            console.error(err);
            list.innerHTML = `<div style="color: #ef4444; text-align: center; padding: 20px;">เกิดข้อผิดพลาดในการเชื่อมต่อ: ${err.message}</div>`;
        });
}

function renderQuestions(questions) {
    const list = document.getElementById('questions-list');
    if (questions.length === 0) {
        list.innerHTML = '<div style="color: rgba(255,255,255,0.5); text-align: center; padding: 30px; background: rgba(0,0,0,0.2); border-radius: 8px;">ยังไม่มีข้อสอบในบทนี้</div>';
        return;
    }
    
    list.innerHTML = '';
    questions.forEach((q, index) => {
        let optsHtml = '';
        if (q.question_type === 'mcq') {
            try {
                let opts = JSON.parse(q.options_th || '{}');
                optsHtml = `<div style="font-size: 0.85rem; color: rgba(255,255,255,0.7); margin-top: 10px;">
                    A: ${opts.A || '-'} | B: ${opts.B || '-'} | C: ${opts.C || '-'} | D: ${opts.D || '-'}
                </div>`;
            } catch(e) {}
        }
        
        list.innerHTML += `
            <div style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08); padding: 20px; border-radius: 8px;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div style="flex: 1;">
                        <span style="background: rgba(99, 102, 241, 0.2); color: #818cf8; padding: 3px 8px; border-radius: 4px; font-size: 0.75rem; font-weight: bold; margin-right: 10px;">
                            ข้อ ${index + 1}
                        </span>
                        <span style="color: white; font-weight: 600;">${q.question_text_th}</span>
                        <div style="margin-top: 8px; color: #10b981; font-size: 0.85rem; font-weight: bold;">
                            เฉลย: ${q.correct_answer}
                        </div>
                        ${optsHtml}
                    </div>
                    <div style="display: flex; gap: 8px; margin-left: 15px;">
                        <button onclick="editQuestion(${q.id})" class="btn-primary" style="padding: 6px 12px; font-size: 0.8rem; background: #3b82f6; border: none;"><i class="fas fa-edit"></i></button>
                        <button onclick="deleteQuestion(${q.id})" class="btn-primary" style="padding: 6px 12px; font-size: 0.8rem; background: #ef4444; border: none;"><i class="fas fa-trash"></i></button>
                    </div>
                </div>
            </div>
        `;
    });
}

function openAddModal() {
    document.getElementById('q_id').value = '0';
    document.getElementById('q_th').value = '';
    document.getElementById('q_correct').value = '';
    document.getElementById('opt_A').value = '';
    document.getElementById('opt_B').value = '';
    document.getElementById('opt_C').value = '';
    document.getElementById('opt_D').value = '';
    
    const type = document.getElementById('select-type').value;
    document.getElementById('options-container').style.display = (type === 'mcq') ? 'block' : 'none';
    document.getElementById('modalTitle').innerText = 'เพิ่มข้อสอบใหม่';
    document.getElementById('quizModal').style.display = 'flex';
}

function editQuestion(id) {
    const q = currentQuestions.find(item => item.id == id);
    if (!q) return;
    
    document.getElementById('q_id').value = q.id;
    document.getElementById('q_th').value = q.question_text_th;
    document.getElementById('q_correct').value = q.correct_answer;
    
    if (q.question_type === 'mcq') {
        document.getElementById('options-container').style.display = 'block';
        try {
            let opts = JSON.parse(q.options_th || '{}');
            document.getElementById('opt_A').value = opts.A || '';
            document.getElementById('opt_B').value = opts.B || '';
            document.getElementById('opt_C').value = opts.C || '';
            document.getElementById('opt_D').value = opts.D || '';
        } catch(e) {}
    } else {
        document.getElementById('options-container').style.display = 'none';
    }
    
    document.getElementById('modalTitle').innerText = 'แก้ไขข้อสอบ';
    document.getElementById('quizModal').style.display = 'flex';
}

function closeModal() {
    document.getElementById('quizModal').style.display = 'none';
}

function saveQuestion(e) {
    e.preventDefault();
    const id = document.getElementById('q_id').value;
    const chapter = document.getElementById('select-chapter').value;
    const type = document.getElementById('select-type').value;
    const btn = e.target.querySelector('button[type="submit"]');
    
    const options = {
        A: document.getElementById('opt_A').value,
        B: document.getElementById('opt_B').value,
        C: document.getElementById('opt_C').value,
        D: document.getElementById('opt_D').value
    };
    
    const payload = {
        id: id,
        chapter_num: chapter,
        question_type: type,
        correct_answer: document.getElementById('q_correct').value.trim().toUpperCase(),
        question_text_th: document.getElementById('q_th').value,
        options_th: JSON.stringify(options)
    };
    
    btn.disabled = true;
    btn.innerHTML = 'กำลังบันทึก...';
    
    fetch('admin_api_quiz.php?action=save_question', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            closeModal();
            loadQuestions();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(err => alert('เกิดข้อผิดพลาดในการเชื่อมต่อ'))
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-save"></i> บันทึกข้อมูล';
    });
}

function deleteQuestion(id) {
    if (!confirm('ยืนยันการลบข้อสอบนี้?')) return;
    
    fetch('admin_api_quiz.php?action=delete_question', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id: id })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) loadQuestions();
        else alert('Error: ' + data.message);
    });
}

function openImportModal() {
    document.getElementById('importText').value = '';
    document.getElementById('importFile').value = '';
    document.getElementById('importModal').style.display = 'flex';
}

function closeImportModal() {
    document.getElementById('importModal').style.display = 'none';
}

function handleFileUpload(event) {
    const file = event.target.files[0];
    if (!file) return;
    
    const reader = new FileReader();
    reader.onload = function(e) {
        document.getElementById('importText').value = e.target.result;
    };
    reader.readAsText(file);
}

function submitImport(e) {
    e.preventDefault();
    const chapter = document.getElementById('select-chapter').value;
    const type = document.getElementById('select-type').value;
    const jsonText = document.getElementById('importText').value.trim();
    const btn = e.target.querySelector('button[type="submit"]');
    
    let parsedData = [];
    try {
        parsedData = JSON.parse(jsonText);
        if (!Array.isArray(parsedData)) {
            throw new Error("JSON must be an array of objects.");
        }
    } catch (err) {
        alert("รูปแบบ JSON ไม่ถูกต้อง: " + err.message);
        return;
    }
    
    btn.disabled = true;
    btn.innerHTML = 'กำลังนำเข้า...';
    
    fetch('admin_api_quiz.php?action=import_questions', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            chapter_num: chapter,
            question_type: type,
            questions: parsedData
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert('นำเข้าข้อสอบสำเร็จ ' + data.imported_count + ' ข้อ');
            closeImportModal();
            loadQuestions();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(err => alert('เกิดข้อผิดพลาดในการเชื่อมต่อ'))
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-upload"></i> นำเข้าข้อสอบ';
    });
}
</script>
