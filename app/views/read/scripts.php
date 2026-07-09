<!-- Client-side script controls -->
<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        if (sidebar) {
            sidebar.classList.toggle('open');
        }
    }

    function setTheme(theme, btn) {
        document.body.className = '';
        document.body.classList.add('theme-' + theme);
        
        // Update active state in theme buttons
        document.querySelectorAll('.theme-btn').forEach(b => b.classList.remove('active'));
        if (btn) btn.classList.add('active');
        
        localStorage.setItem('reader-theme', theme);
    }

    function changeFontSize(size) {
        let sizeVal = '1rem';
        if (size === 'small') sizeVal = '0.9rem';
        if (size === 'large') sizeVal = '1.2rem';
        
        document.documentElement.style.setProperty('--font-size-base', sizeVal);
        localStorage.setItem('reader-font-size', size);
    }

    let currentLang = '<?php echo get_current_lang(); ?>';

    // Language Switcher for Reader
    function setLang(lang) {
        // Save language preference in cookie for PHP server
        document.cookie = "physicai_lang=" + lang + ";path=/;max-age=31536000";
        localStorage.setItem('physicai_lang', lang);

        if (lang !== currentLang) {
            // Reload page to let server load correct language data
            window.location.reload();
            return;
        }

        ['th','en','zh'].forEach(l => {
            const btn = document.getElementById('rbtn-' + l);
            if (btn) btn.classList.toggle('active', l === lang);
        });
        document.documentElement.lang = lang === 'zh' ? 'zh-Hans' : lang;
        
        // Update back-home link label
        const backBtn = document.querySelector('.btn-back-home');
        if (backBtn) {
            const labels = {
                th: '\u2190 กลับหน้าหลักสารบัญ',
                en: '\u2190 Back to Contents',
                zh: '\u2190 返回目录'
            };
            backBtn.innerHTML = `<i class="fas fa-arrow-left"></i> ${labels[lang]}`;
        }

        // Update NotebookLM link label
        const aiBtn = document.getElementById('notebooklm-trigger');
        if (aiBtn) {
            const labels = {
                th: '<i class="fas fa-brain"></i> <span>ปรึกษา AI NotebookLM</span>',
                en: '<i class="fas fa-brain"></i> <span>Consult AI NotebookLM</span>',
                zh: '<i class="fas fa-brain"></i> <span>咨询 AI NotebookLM</span>'
            };
            aiBtn.innerHTML = labels[lang];
        }
    }

    // Apply saved user settings on load
    window.addEventListener('DOMContentLoaded', () => {
        const savedTheme = localStorage.getItem('reader-theme') || 'dark';
        const themeBtn = document.querySelector(`.theme-btn[onclick*="${savedTheme}"]`);
        setTheme(savedTheme, themeBtn);

        const savedFontSize = localStorage.getItem('reader-font-size') || 'medium';
        changeFontSize(savedFontSize);

        // Restore language
        const savedLang = localStorage.getItem('physicai_lang') || 'th';
        if (savedLang !== currentLang) {
            setLang(savedLang);
        } else {
            setLang(currentLang);
        }
    });

    // Speech Synthesis (TTS) Control
    let ttsSynth = window.speechSynthesis;
    let ttsUtterance = null;
    let isSpeaking = false;

    function toggleTTS() {
        const btn = document.getElementById('tts-trigger');
        if (!btn) return;
        const btnText = btn.querySelector('span');

        if (isSpeaking) {
            ttsSynth.cancel();
            isSpeaking = false;
            btn.classList.remove('speaking');
            if (btnText) btnText.textContent = 'ฟังเสียงอ่าน';
        } else {
            // Gather reader readable text
            const container = document.getElementById('reader-content');
            if (!container) return;
            
            // Get all paragraphs, titles, lists
            let textToRead = "";
            const headings = container.querySelectorAll('h1, h2, h3');
            headings.forEach(h => { textToRead += h.textContent + ". "; });
            
            const paras = container.querySelectorAll('.para-text, .list-item-custom span');
            paras.forEach(p => { textToRead += p.textContent + " "; });

            if (textToRead.trim() === "") return;

            // Stop any current speaking
            ttsSynth.cancel();

            ttsUtterance = new SpeechSynthesisUtterance(textToRead);
            
            // Select correct voice language
            if (currentLang === 'zh') {
                ttsUtterance.lang = 'zh-CN';
            } else if (currentLang === 'en') {
                ttsUtterance.lang = 'en-US';
            } else {
                ttsUtterance.lang = 'th-TH';
            }
            
            ttsUtterance.rate = 1.0;

            ttsUtterance.onend = () => {
                isSpeaking = false;
                btn.classList.remove('speaking');
                if (btnText) btnText.textContent = 'ฟังเสียงอ่าน';
            };

            ttsUtterance.onerror = () => {
                isSpeaking = false;
                btn.classList.remove('speaking');
                if (btnText) btnText.textContent = 'ฟังเสียงอ่าน';
            };

            ttsSynth.speak(ttsUtterance);
            isSpeaking = true;
            btn.classList.add('speaking');
            if (btnText) btnText.textContent = 'หยุดฟัง';
        }
    }
</script>
