document.addEventListener('DOMContentLoaded', () => {
    const quizApp = document.querySelector('.quiz-app-container');
    if (!quizApp) return;

    const chapterNum = quizApp.dataset.ch;
    const studentId = quizApp.dataset.studentid;
    const lang = quizApp.dataset.lang || 'th'; // Support Trilingual

    let currentQuestions = [];
    let matchingDefs = [];
    let currentQuestionIndex = 0;
    
    // answers format: { mcq: { q_id: "A" }, matching: { q_id: "A" } }
    let userAnswers = { mcq: {}, matching: {} };

    // Elements
    const loadingOverlay = document.getElementById('quiz-loading-overlay');
    const quizView = document.getElementById('quiz-view');
    const resultView = document.getElementById('quiz-result-view');
    const questionText = document.getElementById('question-text-display');
    const optionsContainer = document.getElementById('options-container');
    const prevBtn = document.getElementById('quiz-prev-btn');
    const nextBtn = document.getElementById('quiz-next-btn');
    const submitBtn = document.getElementById('quiz-submit-btn');
    const shortcutsContainer = document.getElementById('question-shortcuts-container');
    const currentNumDisplay = document.getElementById('quiz-current-num');
    const totalNumDisplay = document.getElementById('quiz-total-num');
    const progressFill = document.getElementById('quiz-progress-fill');
    const progressPercent = document.getElementById('quiz-percent');

    // Initialize Quiz
    async function initQuiz() {
        loadingOverlay.classList.add('active');
        quizView.style.display = 'none';
        resultView.style.display = 'none';

        try {
            // Fetch Questions (no more get_quizzes step)
            const resQuestions = await fetch(`api_quiz.php?action=get_questions&chapter_num=${chapterNum}`);
            const dataQuestions = await resQuestions.json();

            if (!dataQuestions.success || !dataQuestions.data.questions || dataQuestions.data.questions.length === 0) {
                alert('ไม่พบข้อสอบสำหรับบทเรียนนี้ / No questions found for this chapter.');
                window.location.href = '?page=dashboard';
                return;
            }

            currentQuestions = dataQuestions.data.questions;
            matchingDefs = dataQuestions.data.matching_defs || [];
            
            totalNumDisplay.textContent = currentQuestions.length;
            
            buildShortcuts();
            renderQuestion(0);
            
            loadingOverlay.classList.remove('active');
            quizView.style.display = 'block';

        } catch (error) {
            console.error('Error loading quiz:', error);
            alert('Failed to load quiz data.');
            window.location.href = '?page=dashboard';
        }
    }

    function buildShortcuts() {
        shortcutsContainer.innerHTML = '';
        currentQuestions.forEach((_, index) => {
            const btn = document.createElement('button');
            btn.className = 'shortcut-btn';
            btn.textContent = index + 1;
            btn.type = 'button';
            btn.onclick = () => renderQuestion(index);
            shortcutsContainer.appendChild(btn);
        });
    }

    function updateShortcuts() {
        const btns = shortcutsContainer.querySelectorAll('.shortcut-btn');
        btns.forEach((btn, index) => {
            btn.classList.remove('active', 'answered');
            if (index === currentQuestionIndex) {
                btn.classList.add('active');
            } else {
                const q = currentQuestions[index];
                const type = q.question_type;
                if (userAnswers[type] && userAnswers[type][q.id]) {
                    btn.classList.add('answered');
                }
            }
        });
    }

    function renderQuestion(index) {
        currentQuestionIndex = index;
        const q = currentQuestions[index];
        const type = q.question_type; // 'mcq' or 'matching'

        currentNumDisplay.textContent = index + 1;
        const percent = Math.round(((index + 1) / currentQuestions.length) * 100);
        progressFill.style.width = percent + '%';
        progressPercent.textContent = percent + '%';

        // Load multilingual text
        const qText = q[`question_text_${lang}`] || q.question_text_th;
        
        if (type === 'mcq') {
            questionText.innerHTML = qText;
            optionsContainer.innerHTML = '';
            
            let opts = {};
            try {
                const optStr = q[`options_${lang}`] || q.options_th;
                opts = JSON.parse(optStr);
            } catch (e) { console.error('Error parsing options JSON'); }

            for (const [key, val] of Object.entries(opts)) {
                const div = document.createElement('div');
                div.className = 'option-card';
                if (userAnswers.mcq[q.id] === key) {
                    div.classList.add('selected');
                }

                div.innerHTML = `
                    <div class="option-marker">${key}</div>
                    <div class="option-text">${val}</div>
                `;
                div.onclick = () => selectOption(q.id, key, type);
                optionsContainer.appendChild(div);
            }
        } 
        else if (type === 'matching') {
            // Render Matching UI
            let html = `<h4>${qText}</h4>`;
            html += `<div style="margin-bottom: 20px; padding: 15px; background: rgba(0,0,0,0.2); border-radius: 8px;">
                <p style="margin-bottom:10px; font-weight:bold; color:var(--accent);">ตัวเลือกคำตอบ (Definitions):</p>
                <ul style="list-style:none; padding:0; margin:0; display:flex; flex-direction:column; gap:8px;">`;
            
            matchingDefs.forEach(def => {
                const dText = def[`def_text_${lang}`] || def.def_text_th;
                html += `<li style="font-size:0.9em;"><strong>${def.letter_key}.</strong> ${dText}</li>`;
            });
            html += `</ul></div>`;
            
            questionText.innerHTML = html;
            optionsContainer.innerHTML = '';
            
            // Render letters to select
            const defKeys = matchingDefs.map(d => d.letter_key);
            defKeys.forEach(key => {
                const div = document.createElement('div');
                div.className = 'option-card';
                div.style.padding = '10px 20px';
                div.style.display = 'inline-flex';
                div.style.width = 'auto';
                div.style.margin = '5px';
                
                if (userAnswers.matching[q.id] === key) {
                    div.classList.add('selected');
                }

                div.innerHTML = `<div class="option-marker" style="margin:0;">${key}</div>`;
                div.onclick = () => selectOption(q.id, key, type);
                optionsContainer.appendChild(div);
            });
        }

        // Navigation state
        prevBtn.disabled = index === 0;
        
        if (index === currentQuestions.length - 1) {
            nextBtn.style.display = 'none';
            submitBtn.style.display = 'inline-block';
        } else {
            nextBtn.style.display = 'inline-block';
            submitBtn.style.display = 'none';
        }

        updateShortcuts();
    }

    function selectOption(qId, val, type) {
        userAnswers[type][qId] = val;
        renderQuestion(currentQuestionIndex); // re-render to show selected
    }

    prevBtn.addEventListener('click', (e) => {
        e.preventDefault();
        if (currentQuestionIndex > 0) renderQuestion(currentQuestionIndex - 1);
    });

    nextBtn.addEventListener('click', (e) => {
        e.preventDefault();
        if (currentQuestionIndex < currentQuestions.length - 1) renderQuestion(currentQuestionIndex + 1);
    });

    submitBtn.addEventListener('click', async (e) => {
        e.preventDefault();
        const answeredCount = Object.keys(userAnswers.mcq).length + Object.keys(userAnswers.matching).length;
        if (answeredCount < currentQuestions.length) {
            const confirmSubmit = confirm(`คุณตอบคำถามไปเพียง ${answeredCount} จาก ${currentQuestions.length} ข้อ ยืนยันที่จะส่งคำตอบหรือไม่?`);
            if (!confirmSubmit) return;
        }

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Submitting...';

        try {
            const res = await fetch('api_quiz.php?action=submit_attempt', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    student_id: studentId,
                    chapter_num: chapterNum,
                    answers: userAnswers
                })
            });
            const data = await res.json();

            if (data.success) {
                showResults(data.data);
            } else {
                alert(data.message || 'Error submitting quiz.');
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'ส่งคำตอบ / Submit <i class="fa-solid fa-paper-plane"></i>';
            }
        } catch (error) {
            console.error(error);
            alert('Failed to submit quiz.');
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'ส่งคำตอบ / Submit <i class="fa-solid fa-paper-plane"></i>';
        }
    });

    function showResults(resultData) {
        quizView.style.display = 'none';
        resultView.style.display = 'block';
        window.scrollTo(0, 0);

        document.getElementById('result-score-num').textContent = resultData.score;
        document.getElementById('result-score-total').textContent = resultData.total_questions;
        document.getElementById('result-review-list').innerHTML = '<h3 style="color:#10b981;">ส่งคำตอบสำเร็จ! <br>กรุณารออาจารย์ตรวจ (สำหรับบางบท) หรือดูคะแนนที่หน้าแดชบอร์ด</h3>';
    }

    // Start
    initQuiz();
});
