<?php
/**
 * Partial: home_scripts
 */
?>
<script>
    // ════════════════════════════════════════════
    //  Trilingual i18n System (TH | EN | ZH)
    // ════════════════════════════════════════════
    const i18n = {
        th: {
            hero_title: 'ฟิสิกส์พื้นฐาน<br>และปัญญาประดิษฐ์',
            hero_desc: 'เอกสารคำสอนอิเล็กทรอนิกส์รูปแบบอัจฉริยะ (Smart Academic Document) ผสานรวมนวัตกรรมสื่อสามมิติเสมือนจริง WebXR และระบบ AI เพื่อความเข้าใจชีวฟิสิกส์ จุลชีววิทยา สิ่งแวดล้อม และคหกรรมศาสตร์',
            search_placeholder: 'ค้นหาบทเรียนหรือหัวข้อ...',
            filter_all:   'ทั้งหมด',
            filter_micro: 'จุลชีววิทยา',
            filter_env:   'วิทยาศาสตร์สิ่งแวดล้อม',
            filter_home:  'คหกรรมศาสตร์',
            desk_title:    '🔬 โต๊ะบูรณาการข้ามสาขาวิชา',
            desk_subtitle: 'ค้นพบว่าฟิสิกส์พื้นฐานเชื่อมโยงกับสาขาวิชาของคุณอย่างไร',
            card_micro_title: 'จุลชีววิทยา (Microbiology)',
            card_micro_desc:  'ฟิสิกส์ขับเคลื่อนเทคนิคห้องปฏิบัติการจุลชีววิทยาทั้งหมด — ตั้งแต่กฎของสโตกส์ในการปั่นเหวี่ยงเซลล์ ไปจนถึงสนามไฟฟ้าในอิเล็กโตรโฟเรซิส',
            card_env_title:   'วิทยาศาสตร์สิ่งแวดล้อม (Env. Science)',
            card_env_desc:    'ฟิสิกส์ช่วยอธิบายและแก้ปัญหาสิ่งแวดล้อม ตั้งแต่การดักจับฝุ่น PM2.5 ด้วยไฟฟ้าสถิต ไปจนถึงการสลายตัวของสารกัมมันตรังสีในสิ่งแวดล้อม',
            card_home_title:  'คหกรรมศาสตร์ (Home Economics)',
            card_home_desc:   'ฟิสิกส์อยู่ในทุกขั้นตอนของการประกอบอาหารและการดูแลบ้าน ตั้งแต่กฎการเย็นตัวของนิวตัน ไปจนถึงการหุงต้มด้วยเหนี่ยวนำแม่เหล็กไฟฟ้า',
            btn_download: 'ดาวน์โหลด PDF',
            btn_portal_nav: 'ระบบนักศึกษา',
            btn_portal_hero: 'เข้าสู่ระบบ / ลงทะเบียนเรียน',
            btn_notebooklm: 'NotebookLM เพื่อนคู่คิด AI',
            metric_ch_lbl: 'บทเรียนทั้งหมด',
            metric_topic_lbl: 'หัวข้อการบรรยาย',
            metric_lab_lbl: 'ห้องแล็บ WebXR',
            btn_start_lesson: 'เริ่มต้นเข้าสู่บทเรียน',
            btn_ar_virtual: 'เข้าสู่ห้องแล็บเสมือนจริง (AR Lab)',
            lbl_registered: 'นักศึกษาที่ลงทะเบียน',
            nav_ar_lab: 'ห้องแล็บเสมือนจริง',
            nav_student_manual: 'คู่มือนักศึกษา',
            tag_centrif: 'ปั่นเหวี่ยง (Centrifugation)',
            tag_rad: 'การฆ่าเชื้อด้วยรังสี',
            tag_electro: 'อิเล็กโตรโฟเรซิส',
            tag_auto: 'ออโตเคลฟ (Autoclave)',
            tag_esp: 'ESP ดักฝุ่น PM2.5',
            tag_half: 'ครึ่งชีวิตกัมมันตรังสี',
            tag_noise: 'มลพิษทางเสียง',
            tag_warming: 'ภาวะโลกร้อน',
            tag_heat: 'การถ่ายเทความร้อน',
            tag_induction: 'เตาแม่เหล็กไฟฟ้า',
            tag_pressure: 'หม้อความดัน',
            tag_rheology: 'วิทยากระแสอาหาร',
            notebooklm_title: 'Google NotebookLM AI Companion',
            notebooklm_desc: 'ระบบผู้ช่วยส่วนตัวอัจฉริยะประมวลผลข้อมูลเอกสารคำสอนฟิสิกส์พื้นฐานและปัญญาประดิษฐ์ทั้งหมดของรายวิชานี้ นักศึกษาสามารถเข้าใช้งานเพื่อสอบถามข้อมูลสร้างความเข้าใจ ค้นหาหัวข้อเรียนรู้เฉพาะทาง หรือฟัง AI Audio Deep Dive บรรยายสรุปเนื้อหาบทเรียนเป็นภาษาอังกฤษแบบพอดแคสต์ได้ทันที',
            notebooklm_feat1_title: '💬 ถาม-ตอบอัจฉริยะ',
            notebooklm_feat1_desc: 'ถามตอบสูตรฟิสิกส์ ฟิสิกส์ประยุกต์ด้านจุลชีววิทยา สิ่งแวดล้อม และคหกรรมศาสตร์ แบบเรียลไทม์',
            notebooklm_feat2_title: '📝 สรุปและแบบฝึกหัด',
            notebooklm_feat2_desc: 'สั่งให้ AI สรุปหัวข้อสำคัญ สร้างควิซ หรือสร้างตัวอย่างโจทย์ปัญหารวมถึงอธิบายคำตอบแบบละเอียด',
            notebooklm_feat3_title: '🎧 Audio Deep Dive',
            notebooklm_feat3_desc: 'ฟังพอดแคสต์สรุปการอภิปรายเนื้อหาแบบโต้ตอบเชิงลึกวิชาฟิสิกส์ประยุกต์ด้วยเสียงพากย์เสมือนจริง',
            btn_notebooklm_open: 'เปิด NotebookLM AI',
            notebooklm_hint: '* เปิดใช้งานด้วยบัญชี Google ของท่านเพื่อเข้าถึงข้อมูลรายวิชา',
            btn_read_chap: 'อ่านบทเรียน',
            btn_lab_simulate: 'แล็บจำลอง',
            btn_subtopics: 'หัวข้อย่อย',
        },
        en: {
            hero_title: 'Fundamental Physics<br>& Artificial Intelligence',
            hero_desc: 'A Smart Academic Document (e-textbook) integrating WebXR 3D simulations and AI to foster understanding of biophysics, microbiology, environmental science, and home economics.',
            search_placeholder: 'Search chapters or topics...',
            filter_all:   'All',
            filter_micro: 'Microbiology',
            filter_env:   'Environmental Science',
            filter_home:  'Home Economics',
            desk_title:    '🔬 Cross-Disciplinary Integration Desk',
            desk_subtitle: 'Discover how fundamental physics connects to your field of study',
            card_micro_title: 'Microbiology',
            card_micro_desc:  'Physics drives all microbiology lab techniques — from Stokes\' Law in cell centrifugation to electric fields in gel electrophoresis and radiation sterilisation.',
            card_env_title:   'Environmental Science',
            card_env_desc:    'Physics explains and solves environmental problems — from electrostatic precipitators for PM2.5 capture to radioactive half-life for tracing environmental contaminants.',
            card_home_title:  'Home Economics',
            card_home_desc:   'Physics is embedded in every step of cooking and home management — from Newton\'s Law of Cooling to electromagnetic induction in induction cooktops.',
            btn_download: 'Download PDF',
            btn_portal_nav: 'Student Portal',
            btn_portal_hero: 'Login / Register for Class',
            btn_notebooklm: 'NotebookLM AI Companion',
            metric_ch_lbl: 'Total Chapters',
            metric_topic_lbl: 'Lecture Topics',
            metric_lab_lbl: 'WebXR Labs',
            btn_start_lesson: 'Start Lessons',
            btn_ar_virtual: 'Virtual AR Lab',
            lbl_registered: 'Registered Students',
            nav_ar_lab: 'Virtual AR Lab',
            nav_student_manual: 'Student Manual',
            tag_centrif: 'Centrifugation',
            tag_rad: 'Radiation Sterilization',
            tag_electro: 'Gel Electrophoresis',
            tag_auto: 'Autoclave',
            tag_esp: 'PM2.5 ESP Capture',
            tag_half: 'Radioactive Half-life',
            tag_noise: 'Noise Pollution',
            tag_warming: 'Global Warming',
            tag_heat: 'Heat Transfer',
            tag_induction: 'Induction Cooktop',
            tag_pressure: 'Pressure Cooker',
            tag_rheology: 'Food Rheology',
            notebooklm_title: 'Google NotebookLM AI Companion',
            notebooklm_desc: 'An intelligent AI personal assistant processing all fundamental physics and AI lecture handouts. Students can query to build understanding, search specific topics, or listen to English AI Audio Deep Dives instantly.',
            notebooklm_feat1_title: '💬 Intelligent Q&A',
            notebooklm_feat1_desc: 'Real-time Q&A on physics formulas applied to microbiology, environment, and home economics.',
            notebooklm_feat2_title: '📝 Summaries & Exercises',
            notebooklm_feat2_desc: 'Prompt AI to summarize key concepts, generate quizzes, or build example problems with detailed answers.',
            notebooklm_feat3_title: '🎧 Audio Deep Dive',
            notebooklm_feat3_desc: 'Listen to dynamic podcast discussions on applied physics concepts with realistic voices.',
            btn_notebooklm_open: 'Open NotebookLM AI',
            notebooklm_hint: '* Access with your Google account to access class materials',
            btn_read_chap: 'Read Lesson',
            btn_lab_simulate: 'AR Lab',
            btn_subtopics: 'Subtopics',
        },
        zh: {
            hero_title: '基础物理学<br>与人工智能',
            hero_desc: '智慧型电子教材 (Smart Academic Document)，融合WebXR三维仿真与AI技术，促进对生物物理学、微生物学、环境科学及家政学的深入理解。',
            search_placeholder: '搜索章节或主题...',
            filter_all:   '全部',
            filter_micro: '微生物学',
            filter_env:   '环境科学',
            filter_home:  '家政学',
            desk_title:    '🔬 跨学科综合学习台',
            desk_subtitle: '探索基础物理学如何与您的专业领域相连接',
            card_micro_title: '微生物学 (Microbiology)',
            card_micro_desc:  '物理学驱动所有微生物学实验室技术——从离心分离中的斯托克斯定律，到凝胶电泳中的电场应用，再到辐射灭菌技术。',
            card_env_title:   '环境科学 (Environmental Science)',
            card_env_desc:    '物理学解释并解决环境问题——从用静电除尘器捕集PM2.5颗粒，到利用放射性半衰期追踪环境污染物。',
            card_home_title:  '家政学 (Home Economics)',
            card_home_desc:   '物理学贯穿烹饪与家居管理的每个环节——从牛顿冷却定律到电磁感应炉的工作原理。',
            btn_download: '下载PDF文件',
            btn_portal_nav: '学生门户网站',
            btn_portal_hero: '登录 / 注册课程',
            btn_notebooklm: 'NotebookLM AI 伴侣',
            metric_ch_lbl: '全部章节',
            metric_topic_lbl: '讲座主题',
            metric_lab_lbl: 'WebXR 实验室',
            btn_start_lesson: '开始学习课程',
            btn_ar_virtual: '进入虚拟实验室 (AR Lab)',
            lbl_registered: '已注册学生',
            nav_ar_lab: '虚拟实验室',
            nav_student_manual: '学生手册',
            tag_centrif: '离心分离 (Centrifugation)',
            tag_rad: '辐射灭菌',
            tag_electro: '凝胶电泳',
            tag_auto: '高压灭菌 (Autoclave)',
            tag_esp: 'ESP 捕集 PM2.5',
            tag_half: '放射性半衰期',
            tag_noise: '噪声污染',
            tag_warming: '全球变暖',
            tag_heat: '热量传递',
            tag_induction: '电磁感应炉',
            tag_pressure: '压力锅',
            tag_rheology: '食品流变学',
            notebooklm_title: 'Google NotebookLM AI 伴侣',
            notebooklm_desc: '一个处理所有基础物理学和人工智能教学大纲的智能 AI 伴侣。学生可以随时提问以建立理解、搜索特定主题或立即收听英文 AI 语音播客。',
            notebooklm_feat1_title: '💬 智能问答',
            notebooklm_feat1_desc: '实时解答关于微生物学、环境和家政学的物理公式。',
            notebooklm_feat2_title: '📝 总结与练习',
            notebooklm_feat2_desc: '让 AI 总结关键概念、生成测验或创建包含详细解答的示例问题。',
            notebooklm_feat3_title: '🎧 语音深度剖析',
            notebooklm_feat3_desc: '用逼真的 AI 配音收听应用物理学概念的动态互动讨论。',
            btn_notebooklm_open: '打开 NotebookLM AI',
            notebooklm_hint: '* 请使用您的 Google 账号登录以访问课程材料',
            btn_read_chap: '阅读章节',
            btn_lab_simulate: '虚拟实验',
            btn_subtopics: '子主题',
        }
    };

    let currentLang = '<?php echo get_current_lang(); ?>';

    function setLang(lang) {
        document.cookie = "physicai_lang=" + lang + ";path=/;max-age=31536000";
        localStorage.setItem('physicai_lang', lang);

        if (lang !== currentLang) {
            window.location.reload();
            return;
        }

        ['th','en','zh'].forEach(l => {
            const btn = document.getElementById('btn-' + l);
            if (btn) btn.classList.toggle('active', l === lang);
        });
        
        document.documentElement.lang = lang === 'zh' ? 'zh-Hans' : lang;
        
        document.querySelectorAll('[data-i18n]').forEach(el => {
            const key = el.dataset.i18n;
            if (i18n[lang] && i18n[lang][key]) {
                el.innerHTML = i18n[lang][key];
            }
        });
        
        document.querySelectorAll('[data-i18n-placeholder]').forEach(el => {
            const key = el.dataset.i18nPlaceholder;
            if (i18n[lang] && i18n[lang][key]) {
                el.placeholder = i18n[lang][key];
            }
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        const saved = localStorage.getItem('physicai_lang') || 'th';
        if (saved !== currentLang) {
            setLang(saved);
        } else {
            setLang(currentLang);
        }
    });

    function toggleAccordion(chapNum, btn) {
        const container = document.getElementById('accordion-' + chapNum);
        const icon = btn.querySelector('i');
        
        if (container.style.display === 'block') {
            container.style.display = 'none';
            icon.className = 'fas fa-list';
        } else {
            container.style.display = 'block';
            icon.className = 'fas fa-chevron-up';
        }
    }

    function filterChapters() {
        const query = document.getElementById('search-box').value.toLowerCase().trim();
        const cards = document.querySelectorAll('.chapter-card');
        
        cards.forEach(card => {
            const title = card.querySelector('.card-info h2').textContent.toLowerCase();
            const desc = card.querySelector('.desc-preview').textContent.toLowerCase();
            let topicMatch = false;
            
            const topics = card.querySelectorAll('.accordion-topic-row');
            topics.forEach(topic => {
                const topicTitle = topic.dataset.title.toLowerCase();
                if (topicTitle.includes(query)) {
                    topicMatch = true;
                    topic.style.background = 'rgba(255, 107, 0, 0.05)';
                } else {
                    topic.style.background = 'none';
                }
            });

            if (title.includes(query) || desc.includes(query) || topicMatch || query === "") {
                card.style.display = 'flex';
                if (topicMatch && query !== "") {
                    card.querySelector('.topics-accordion').style.display = 'block';
                    const accordionBtn = card.querySelector('.btn-card-secondary[title="ดูหัวข้อเรียนย่อย"] i');
                    if (accordionBtn) accordionBtn.className = 'fas fa-chevron-up';
                }
            } else {
                card.style.display = 'none';
            }
        });
    }

    let activeCategory = 'all';

    function setCategoryFilter(category, btn) {
        activeCategory = category;
        
        document.querySelectorAll('.filter-pill').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const cards = document.querySelectorAll('.chapter-card');
        
        cards.forEach(card => {
            let cardHasTopic = false;
            const topics = card.querySelectorAll('.accordion-topic-row');
            
            topics.forEach(topic => {
                const isMicro = topic.dataset.micro === 'true';
                const isEnv = topic.dataset.env === 'true';
                const isHome = topic.dataset.home === 'true';
                
                let showTopic = false;
                if (category === 'all') {
                    showTopic = true;
                } else if (category === 'microbio' && isMicro) {
                    showTopic = true;
                } else if (category === 'env' && isEnv) {
                    showTopic = true;
                } else if (category === 'homeeco' && isHome) {
                    showTopic = true;
                }
 
                if (showTopic) {
                    topic.style.display = 'flex';
                    cardHasTopic = true;
                } else {
                    topic.style.display = 'none';
                }
            });

            if (cardHasTopic) {
                card.style.display = 'flex';
                if (category !== 'all') {
                    card.querySelector('.topics-accordion').style.display = 'block';
                    const accordionBtn = card.querySelector('.btn-card-secondary[title="ดูหัวข้อเรียนย่อย"] i');
                    if (accordionBtn) accordionBtn.className = 'fas fa-chevron-up';
                }
            } else {
                card.style.display = 'none';
            }
        });
    }
</script>
