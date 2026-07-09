/* =========================================================================
   ผู้ช่วยปัญญาประดิษฐ์ (AI Agent Bot) — แชทบอทตอบคำถามเกี่ยวกับหนังสือ
   -------------------------------------------------------------------------
   ทำงานฝั่ง client ล้วน (rule-based / keyword matching) ไม่พึ่ง API ภายนอก
   ดึงข้อมูลหนังสือจาก window.BOOKS_DATA (โหลดจาก shared/books-data.js)
   ใช้ฟังก์ชัน esc()/openDetail() ที่ประกาศไว้ใน promo/app.js ร่วมกัน
   (สคริปต์แบบ classic <script> ทุกไฟล์ในหน้าเดียวกันแชร์ scope ระดับบนร่วมกัน)

   เพิ่มคำตอบ/คำสำคัญใหม่: แก้ไขที่ INTENTS ด้านล่าง แต่ละ intent มี
   test(text) สำหรับตรวจจับคำถาม และ reply(text) สำหรับสร้างคำตอบ
   ========================================================================= */

(function(){

  const CATEGORY_KEYWORDS = {
    'microbiology':    ['จุลชีว', 'microbio', 'ห้องปฏิบัติการ', 'เชื้อ', 'แล็บ'],
    'microbiology-en':  ['english', 'อังกฤษ', 'ภาษาอังกฤษ', 'ฉบับแปล'],
    'microbiology-zh':  ['จีน', 'chinese', '中文', 'ภาษาจีน'],
    'environmental':   ['สิ่งแวดล้อม', 'environ', 'น้ำ', 'อากาศ', 'พลังงานหมุนเวียน', 'ภาคสนาม'],
    'homeecon':        ['คหกรรม', 'ครัว', 'บ้าน', 'home', 'อาหาร', 'ซักผ้า', 'ครัวเรือน'],
    'ai-python':       ['ปัญญาประดิษฐ์', 'ai', 'ไพทอน', 'python', 'โค้ด', 'coding', 'programming', 'โครงข่ายประสาท']
  };

  const QUICK_CHIPS = [
    { label: '📚 แนะนำหนังสือ', text: 'ช่วยแนะนำหนังสือให้หน่อย' },
    { label: '🔢 มีกี่เล่ม', text: 'มีหนังสือกี่เล่ม' },
    { label: '⬇️ ดาวน์โหลดยังไง', text: 'ดาวน์โหลดยังไง' },
    { label: '☕ สนับสนุนผู้เขียน', text: 'อยากสนับสนุนผู้เขียน' }
  ];

  function books(){ return (window.BOOKS_DATA && window.BOOKS_DATA.books) || []; }
  function safe(s){ return (window.esc ? window.esc(s) : String(s)); }

  function bookLink(b){
    return `<a href="#" data-bot-open="${safe(b.id)}">${safe(b.title)}</a>`;
  }

  function findBooksByText(text){
    const t = text.toLowerCase();
    const set = new Set();
    Object.entries(CATEGORY_KEYWORDS).forEach(([cat, kws])=>{
      if(kws.some(k=>t.includes(k))){
        books().filter(b=>b.category===cat).forEach(b=>set.add(b));
      }
    });
    books().forEach(b=>{
      if(t.includes(b.title.toLowerCase()) || t.includes(b.categoryLabel.toLowerCase())) set.add(b);
    });
    return [...set];
  }

  function summarizeBook(b){
    return `${bookLink(b)} — ${safe(b.subtitle)}\n📖 ${b.chapterCount} บท · 📄 ${b.pages} หน้า · หมวด ${safe(b.categoryLabel)}`;
  }

  /* ---------------- ชุด Intent เรียงตามลำดับความสำคัญ ---------------- */
  const INTENTS = [
    {
      name: 'greeting',
      test: t => /สวัสดี|หวัดดี|หว่าดี|^hi\b|hello/i.test(t),
      reply: () => 'สวัสดีครับ 👋 ผมคือผู้ช่วยปัญญาประดิษฐ์ประจำเว็บหนังสือชุดฟิสิกส์พื้นฐาน ถามผมได้เลยว่าอยากรู้อะไรเกี่ยวกับหนังสือ เช่น แนะนำเล่มที่เหมาะกับสาขาวิชา วิธีดาวน์โหลด หรือวิธีอ่านออนไลน์ครับ'
    },
    {
      name: 'thanks',
      test: t => /ขอบคุณ|thank/i.test(t),
      reply: () => 'ยินดีครับ 😊 มีคำถามอื่นอีกไหมครับ'
    },
    {
      name: 'howmany',
      test: t => /กี่เล่ม|มีหนังสืออะไรบ้าง|รายชื่อหนังสือ|หนังสือทั้งหมด/.test(t),
      reply: () => {
        const list = books();
        const lines = list.map(b => `• ${bookLink(b)} (${safe(b.categoryLabel)})`).join('\n');
        return `ตอนนี้มีหนังสือทั้งหมด ${list.length} เล่ม ครอบคลุม ${new Set(list.map(b=>b.categoryLabel)).size} สาขาวิชาครับ\n\n${lines}`;
      }
    },
    {
      name: 'download',
      test: t => /ดาวน์โหลด|โหลดยังไง|โหลดที่ไหน|\bpdf\b|\bepub\b|ไฟล์หนังสือ/i.test(t),
      reply: (t) => {
        const hits = findBooksByText(t);
        const base = 'ดาวน์โหลดได้ฟรีทุกเล่มครับ กดปุ่ม "⬇ PDF" หรือ "⬇ EPUB" ใต้การ์ดหนังสือแต่ละเล่มในหน้านี้ได้เลย ไม่ต้องสมัครสมาชิก';
        if(hits.length){
          return `${base}\n\nเล่มที่คุณถามถึง:\n${hits.map(summarizeBook).join('\n\n')}`;
        }
        return base + '\n\nอยากให้แนะนำเล่มไหนเป็นพิเศษไหมครับ ลองบอกสาขาวิชาที่สนใจได้เลย';
      }
    },
    {
      name: 'read-online',
      test: t => /อ่านออนไลน์|พลิกหน้า|flipbook|อ่านในเว็บ|อ่านในเบราว์เซอร์/i.test(t),
      reply: () => 'อ่านออนไลน์แบบพลิกหน้าหนังสือจริงได้ที่หน้า <a href="bookstore.html">ร้านหนังสือออนไลน์</a> ครับ ไม่ต้องดาวน์โหลดไฟล์ก่อนก็อ่านได้ทันที และระบบจะจำหน้าที่อ่านค้างไว้ให้ด้วย'
    },
    {
      name: 'price',
      test: t => /ราคา|เสียเงิน|กี่บาท|ฟรีไหม|ฟรีหรือเปล่า/i.test(t),
      reply: () => 'หนังสือทุกเล่มเปิดให้ดาวน์โหลดและอ่านออนไลน์ฟรี 100% ครับ ถ้ารู้สึกว่าหนังสือมีประโยชน์ สามารถสนับสนุนค่ากาแฟให้ผู้เขียนได้ตามกำลัง (ไม่บังคับ)'
    },
    {
      name: 'donate',
      test: t => /บริจาค|สนับสนุน|กาแฟ|โดเนท|donate|พร้อมเพย์|promptpay/i.test(t),
      reply: () => 'ขอบคุณที่อยากสนับสนุนครับ ☕ กดปุ่ม <a href="#" data-bot-donate="1">"สนับสนุน"</a> มุมขวาบน หรือเลื่อนไปที่ส่วน <a href="#support">สนับสนุนผู้เขียน</a> ด้านล่างของหน้านี้ได้เลย มีทั้งคิวอาร์พร้อมเพย์และเลขบัญชีครับ'
    },
    {
      name: 'contact',
      test: t => /ติดต่อ|ผู้เขียน|อีเมล|email|ชีวะ|ทัศนา|สอบถาม/i.test(t),
      reply: () => 'ผู้เขียนคือ อาจารย์ชีวะ ทัศนา สาขาวิชาดิจิทัลการเกษตรและสิ่งแวดล้อม คณะวิทยาศาสตร์และเทคโนโลยี มหาวิทยาลัยราชภัฏรำไพพรรณี ติดต่อได้ที่อีเมล ct2709@gmail.com หรือกรอกแบบฟอร์มในส่วน <a href="#contact">ติดต่อสอบถาม</a> ของหน้านี้ครับ'
    },
    {
      name: 'chapters',
      test: t => /กี่บท|เนื้อหาในเล่ม|มีบทอะไรบ้าง|สารบัญ/.test(t),
      reply: (t) => {
        const hits = findBooksByText(t);
        if(!hits.length) return 'อยากรู้เนื้อหาของเล่มไหนเป็นพิเศษครับ ลองพิมพ์ชื่อสาขาวิชา เช่น "จุลชีววิทยา" หรือ "สิ่งแวดล้อม" ดูได้ครับ';
        return hits.map(b=>{
          const first3 = (b.chapters||[]).slice(0,3).map((c,i)=>`  ${i+1}. ${safe(c.title)}`).join('\n');
          return `${bookLink(b)} มีทั้งหมด ${b.chapterCount} บท ตัวอย่างบทแรก ๆ:\n${first3}\n(ดูสารบัญเต็มได้ที่ปุ่ม "เนื้อหาในเล่ม" ใต้การ์ดหนังสือ)`;
        }).join('\n\n');
      }
    },
    {
      name: 'recommend',
      test: t => /แนะนำ|เหมาะกับ|ควรอ่านเล่มไหน|เล่มไหนดี/.test(t),
      reply: (t) => {
        const hits = findBooksByText(t);
        if(hits.length){
          return `แนะนำเล่มนี้ครับ:\n\n${hits.map(summarizeBook).join('\n\n')}`;
        }
        return 'ตอนนี้มีหนังสือ 4 สาขาวิชาให้เลือกครับ: จุลชีววิทยา (ไทย/อังกฤษ), สิ่งแวดล้อม และคหกรรมศาสตร์ — บอกสาขาวิชาที่คุณเรียนหรือสนใจมาได้เลย เดี๋ยวผมแนะนำเล่มที่เหมาะให้ครับ';
      }
    }
  ];

  const FALLBACK = 'ขอโทษครับ ผมยังไม่แน่ใจคำถามนี้ ลองถามใหม่ เช่น "แนะนำหนังสือสิ่งแวดล้อม", "ดาวน์โหลดยังไง", หรือ "อ่านออนไลน์ที่ไหน" ได้ครับ หรือเลือกจากปุ่มด้านล่างก็ได้ครับ';

  function getReply(text){
    for(const intent of INTENTS){
      if(intent.test(text)) return intent.reply(text);
    }
    return FALLBACK;
  }

  /* ---------------- เสียงโต็ตอบ & TTS ---------------- */
  let ttsEnabled = true;
  let cloneEnabled = false;
  let hasGreetedSpoken = false;
  let currentAudio = null;
  let activeDialect = 'central';
  
  // Pre-load and cache the presenter's voice recordings
  const audioCache = {
    'assets/audio/landing_voice_guide.wav': new Audio('assets/audio/landing_voice_guide.wav'),
    'assets/audio/landing_voice_guide_isan.wav': new Audio('assets/audio/landing_voice_guide_isan.wav'),
    'assets/audio/landing_voice_guide_sukhothai.wav': new Audio('assets/audio/landing_voice_guide_sukhothai.wav')
  };

  // Maps chatbot intents to the corresponding presenter audio files
  const AUDIO_MAPPING = {
    'greeting': {
      central: 'assets/audio/landing_voice_guide.wav',
      isan: 'assets/audio/landing_voice_guide_isan.wav',
      sukhothai: 'assets/audio/landing_voice_guide_sukhothai.wav'
    },
    'recommend': {
      central: 'assets/audio/landing_voice_guide.wav',
      isan: 'assets/audio/landing_voice_guide_isan.wav',
      sukhothai: 'assets/audio/landing_voice_guide_sukhothai.wav'
    },
    'howmany': {
      central: 'assets/audio/landing_voice_guide.wav',
      isan: 'assets/audio/landing_voice_guide_isan.wav',
      sukhothai: 'assets/audio/landing_voice_guide_sukhothai.wav'
    }
  };

  function translateToDialect(text, dialect) {
    if (dialect === 'central') return text;
    let result = text;
    if (dialect === 'isan') {
      const isanMap = [
        [/สวัสดีครับ/g, 'สวัสดีครับผม'],
        [/สวัสดีค่ะ/g, 'สวัสดีครับผม'],
        [/ครับ/g, 'เด้อครับ'],
        [/ค่ะ/g, 'เด้อครับ'],
        [/นะคะ/g, 'เด้อครับ'],
        [/นะจ๊ะ/g, 'เด้อครับ'],
        [/ยินดีครับ/g, 'ยินดีหลายๆ เด้อครับ'],
        [/ยินดีค่ะ/g, 'ยินดีหลายๆ เด้อครับ'],
        [/ขอบคุณครับ/g, 'ขอบใจหลายๆ เด้อครับ'],
        [/ขอบคุณค่ะ/g, 'ขอบใจหลายๆ เด้อครับ'],
        [/ผู้เขียนคือ/g, 'ผู้เขียนแม่น'],
        [/ลองดู/g, 'ลองเบิ่ง'],
        [/ที่ไหน/g, 'หม่องใด๋'],
        [/อย่างไร/g, 'จั่งใด๋'],
        [/อะไร/g, 'อีหยัง'],
        [/ใช่ไหม/g, 'แม่นบ่'],
        [/ใช่ครับ/g, 'แม่นแล้วครับ'],
        [/ไม่/g, 'บ่'],
        [/มีกี่เล่ม/g, 'มีจักเล่มน้อ'],
        [/กี่เล่ม/g, 'จักเล่ม'],
        [/มาก/g, 'หลาย'],
        [/ถามผมได้เลย/g, 'ถามข่อยได้เลยเด้อครับ'],
        [/ดูรายละเอียด/g, 'เบิ่งรายละเอียด'],
        [/ดู/g, 'เบิ่ง'],
        [/ครับผม/g, 'เด้อครับผม']
      ];
      isanMap.forEach(([from, to]) => {
        result = result.replace(from, to);
      });
    } else if (dialect === 'sukhothai') {
      const sktMap = [
        [/สวัสดีครับ/g, 'สวัสดีเน้อ'],
        [/สวัสดีค่ะ/g, 'สวัสดีเน้อ'],
        [/ครับ/g, 'เน้อ'],
        [/ค่ะ/g, 'เน้อ'],
        [/นะคะ/g, 'เน้อ'],
        [/ยินดีครับ/g, 'ยินดีเน้อ'],
        [/ยินดีค่ะ/g, 'ยินดีเน้อ'],
        [/ขอบคุณครับ/g, 'ขอบใจเน้อ'],
        [/ขอบคุณค่ะ/g, 'ขอบใจเน้อ'],
        [/ที่นี่/g, 'ตี่นี่'],
        [/ที่ไหน/g, 'ตี่ไหน'],
        [/อย่างไร/g, 'ยังไงเนอ'],
        [/อะไร/g, 'อะหยังเนอ'],
        [/ถามผมได้เลย/g, 'ถามจิ่มได้เลยเนอ'],
        [/พูด/g, 'อู้'],
        [/ดู/g, 'ผ่อ'],
        [/นะ/g, 'เนอ']
      ];
      sktMap.forEach(([from, to]) => {
        result = result.replace(from, to);
      });
    }
    return result;
  }

  function speakText(text) {
    if (!ttsEnabled) return;
    try {
      window.speechSynthesis.cancel();
      // Clean HTML tags and entities
      let cleanText = text.replace(/<[^>]*>/g, '');
      cleanText = cleanText.replace(/&nbsp;/g, ' ').replace(/&amp;/g, '&').replace(/&lt;/g, '<').replace(/&gt;/g, '>');
      cleanText = cleanText.trim();
      if (!cleanText) return;

      const spokenText = translateToDialect(cleanText, activeDialect);
      const utterance = new SpeechSynthesisUtterance(spokenText);
      utterance.lang = 'th-TH';
      
      if (activeDialect === 'central') {
        utterance.pitch = 0.72; // Deep, clear male voice
        utterance.rate = 0.96;  // Natural narration speed
      } else if (activeDialect === 'isan') {
        utterance.pitch = 0.82; // Slightly higher pitch for Isan dialect tones
        utterance.rate = 1.02;  // Slightly faster, energetic
      } else if (activeDialect === 'sukhothai') {
        utterance.pitch = 0.68; // Melodic and softer lower pitch
        utterance.rate = 0.88;  // Calm and relaxed pace
      }
      
      const voices = window.speechSynthesis.getVoices();
      const thaiVoice = voices.find(v => v.lang.includes('th') || v.lang.includes('TH'));
      if (thaiVoice) utterance.voice = thaiVoice;
      
      window.speechSynthesis.speak(utterance);
    } catch (e) {
      console.error('SpeechSynthesis error:', e);
    }
  }

  function stopAllSpeechAndAudio() {
    window.speechSynthesis.cancel();
    Object.values(audioCache).forEach(audio => {
      audio.pause();
      audio.currentTime = 0;
    });
    document.querySelectorAll('.voice-btn').forEach(btn => btn.classList.remove('playing'));
  }

  function playMascotAudioFile(path, key) {
    stopAllSpeechAndAudio();
    const audio = audioCache[path];
    if (!audio) return;
    const btn = document.querySelector(`.voice-btn[data-audio="${activeDialect}"]`);

    audio.play()
      .then(() => {
        currentAudio = audio;
        if (btn && (key === 'central' || key === 'isan' || key === 'sukhothai' || key === 'greeting' || key === 'recommend')) {
          btn.classList.add('playing');
        }
      })
      .catch(err => {
        console.error('Audio play failed:', err);
      });

    audio.onended = () => {
      if (btn) btn.classList.remove('playing');
      if (currentAudio === audio) currentAudio = null;
    };
  }

  function playMascotAudio(key) {
    const paths = {
      central: 'assets/audio/landing_voice_guide.wav',
      isan: 'assets/audio/landing_voice_guide_isan.wav',
      sukhothai: 'assets/audio/landing_voice_guide_sukhothai.wav'
    };
    const path = paths[key];
    if (!path) return;

    const audio = audioCache[path];
    if (currentAudio === audio && !audio.paused) {
      audio.pause();
      const btn = document.querySelector(`.voice-btn[data-audio="${key}"]`);
      if (btn) btn.classList.remove('playing');
      currentAudio = null;
      return;
    }

    playMascotAudioFile(path, key);
  }
  async function speakResponseCloned(text) {
    stopAllSpeechAndAudio();
    try {
      let sampleIndex = 2;
      if (activeDialect === 'isan') sampleIndex = 1;
      else if (activeDialect === 'sukhothai') sampleIndex = 3;

      // Clean HTML tags and entities before sending to TTS
      let cleanText = text.replace(/<[^>]*>/g, '');
      cleanText = cleanText.replace(/&nbsp;/g, ' ').replace(/&amp;/g, '&').replace(/&lt;/g, '<').replace(/&gt;/g, '>');
      cleanText = cleanText.trim();
      if (!cleanText) return;

      const spokenText = translateToDialect(cleanText, activeDialect);

      const response = await fetch("http://127.0.0.1:8000/api/tts", {
        method: "POST",
        headers: {
          "Content-Type": "application/json"
        },
        body: JSON.stringify({
          text: spokenText,
          sample_index: sampleIndex
        })
      });

      if (!response.ok) {
        throw new Error("Local AI Voice Cloning Server error");
      }

      const audioBlob = await response.blob();
      const audioUrl = URL.createObjectURL(audioBlob);
      const audio = new Audio(audioUrl);
      currentAudio = audio;
      audio.play().catch(err => console.error("Audio play failed:", err));
    } catch (error) {
      console.warn("Local F5-TTS API Server is offline or error occurred. Falling back to default TTS voice.", error);
      speakText(text);
    }
  }

  function playResponseAudio(intentName, replyText) {
    if (cloneEnabled) {
      speakResponseCloned(replyText);
      return;
    }
    const mapping = AUDIO_MAPPING[intentName];
    if (mapping && mapping[activeDialect]) {
      const audioFile = mapping[activeDialect];
      playMascotAudioFile(audioFile, intentName);
    } else {
      speakText(replyText);
    }
  }

  /* ---------------- UI ---------------- */
  let opened = false;
  const $panel = document.getElementById('bot-panel');
  const $body = document.getElementById('bot-body');
  const $quick = document.getElementById('bot-quick');
  const $form = document.getElementById('bot-form');
  const $input = document.getElementById('bot-input');

  function addMsg(role, html){
    const div = document.createElement('div');
    div.className = 'bot-msg-wrapper ' + role;
    if(role === 'bot'){
      div.innerHTML = `
        <div class="bot-msg-avatar">
          <img src="assets/images/ar-chewa1.png" alt="ผู้ช่วยปัญญาประดิษฐ์">
        </div>
        <div class="bot-msg-bubble-container">
          <div class="bot-msg bot">${html}</div>
          <button type="button" class="msg-speak-btn" title="ฟังเสียงอ่าน">🔊</button>
        </div>
      `;
    } else {
      div.innerHTML = `
        <div class="bot-msg user">${html}</div>
      `;
    }
    $body.appendChild(div);
    $body.scrollTop = $body.scrollHeight;
  }

  function showTyping(){
    const wrapper = document.createElement('div');
    wrapper.className = 'bot-msg-wrapper bot';
    wrapper.id = 'bot-typing-wrapper';
    wrapper.innerHTML = `
      <div class="bot-msg-avatar">
        <img src="assets/images/ar-chewa1.png" alt="ผู้ช่วยปัญญาประดิษฐ์">
      </div>
      <div class="bot-typing" id="bot-typing-indicator">
        <span></span><span></span><span></span>
      </div>
    `;
    $body.appendChild(wrapper);
    $body.scrollTop = $body.scrollHeight;
    return wrapper;
  }

  function renderQuickChips(){
    $quick.innerHTML = QUICK_CHIPS.map(c=>`<button type="button" class="bot-chip" data-chip="${safe(c.text)}">${safe(c.label)}</button>`).join('');
  }

  function getMatchedIntent(text){
    const t = text.toLowerCase();
    for(const intent of INTENTS){
      if(intent.test(t)) return intent;
    }
    return null;
  }

  function handleUserText(text){
    if(!text || !text.trim()) return;
    addMsg('user', safe(text));
    $input.value = '';
    stopAllSpeechAndAudio();
    const typingEl = showTyping();
    setTimeout(()=>{
      typingEl.remove();
      const matched = getMatchedIntent(text.trim());
      const reply = matched ? matched.reply(text.trim()) : FALLBACK;
      const intentName = matched ? matched.name : 'fallback';
      
      addMsg('bot', reply);
      playResponseAudio(intentName, reply);
    }, 450 + Math.random()*350);
  }

  function openBot(){
    opened = true;
    $panel.hidden = false;
    $input.focus();
    if (!hasGreetedSpoken) {
      setTimeout(() => {
        const greetingText = 'สวัสดีครับผมคือผู้ช่วยปัญญาประดิษฐ์ประจำเว็บหนังสือฟิสิกส์พื้นฐาน ถามผมได้เลยว่าอยากรู้อะไร หรือกดปุ่มลัดด้านล่างก็ได้ครับ';
        playResponseAudio('greeting', greetingText);
        hasGreetedSpoken = true;
      }, 300);
    }
  }
  function closeBot(){
    opened = false;
    $panel.hidden = true;
    stopAllSpeechAndAudio();
  }

  document.getElementById('bot-toggle').addEventListener('click', ()=> opened ? closeBot() : openBot());
  document.getElementById('bot-close').addEventListener('click', closeBot);
  const heroBotBtn = document.getElementById('ai-hero-bot-btn');
  if(heroBotBtn) heroBotBtn.addEventListener('click', openBot);

  $form.addEventListener('submit', (e)=>{
    e.preventDefault();
    handleUserText($input.value);
  });

  $quick.addEventListener('click', (e)=>{
    const btn = e.target.closest('[data-chip]');
    if(btn) handleUserText(btn.dataset.chip);
  });

  $body.addEventListener('click', (e)=>{
    const openBtn = e.target.closest('[data-bot-open]');
    if(openBtn){
      e.preventDefault();
      if(window.openDetail) window.openDetail(openBtn.dataset.botOpen);
      return;
    }
    const donateBtn = e.target.closest('[data-bot-donate]');
    if(donateBtn){
      e.preventDefault();
      const modal = document.getElementById('donate-modal');
      if(modal){ modal.hidden = false; document.body.style.overflow = 'hidden'; }
      return;
    }
    const speakBtn = e.target.closest('.msg-speak-btn');
    if(speakBtn){
      const bubble = speakBtn.closest('.bot-msg-bubble-container').querySelector('.bot-msg');
      if(bubble) {
        const text = bubble.innerText || bubble.textContent;
        const matched = getMatchedIntent(text.trim());
        const intentName = matched ? matched.name : 'fallback';
        playResponseAudio(intentName, text);
      }
    }
  });

  // Voice bar events
  const voiceBar = document.querySelector('.bot-voice-bar');
  if (voiceBar) {
    voiceBar.addEventListener('click', (e) => {
      const vBtn = e.target.closest('.voice-btn');
      if (vBtn) {
        const selectedDialect = vBtn.dataset.audio;
        activeDialect = selectedDialect;
        
        // Highlight active dialect button
        document.querySelectorAll('.voice-btn').forEach(btn => {
          if (btn === vBtn) {
            btn.classList.add('active');
          } else {
            btn.classList.remove('active');
          }
        });
        
        playMascotAudio(selectedDialect);
        return;
      }
      const cloneBtn = e.target.closest('#clone-toggle');
      if (cloneBtn) {
        cloneEnabled = !cloneEnabled;
        if (cloneEnabled) {
          cloneBtn.classList.add('active');
          if (!ttsEnabled) {
            ttsEnabled = true;
            const ttsBtn = document.getElementById('tts-toggle');
            if (ttsBtn) {
              ttsBtn.classList.add('active');
              ttsBtn.textContent = '🔊 อ่านออกเสียง';
            }
          }
        } else {
          cloneBtn.classList.remove('active');
          stopAllSpeechAndAudio();
        }
        return;
      }
      const ttsBtn = e.target.closest('#tts-toggle');
      if (ttsBtn) {
        ttsEnabled = !ttsEnabled;
        if (ttsEnabled) {
          ttsBtn.classList.add('active');
          ttsBtn.textContent = '🔊 อ่านออกเสียง';
        } else {
          ttsBtn.classList.remove('active');
          ttsBtn.textContent = '🔇 ปิดเสียงอ่าน';
          if (cloneEnabled) {
            cloneEnabled = false;
            const cBtn = document.getElementById('clone-toggle');
            if (cBtn) cBtn.classList.remove('active');
          }
          stopAllSpeechAndAudio();
        }
      }
    });
  }

  document.addEventListener('keydown', (e)=>{
    if(e.key === 'Escape' && opened) closeBot();
  });

  if (window.speechSynthesis) {
    window.speechSynthesis.getVoices();
    if (window.speechSynthesis.onvoiceschanged !== undefined) {
      window.speechSynthesis.onvoiceschanged = () => window.speechSynthesis.getVoices();
    }
  }

  /* ---------------- ข้อความต้อนรับเริ่มต้น ---------------- */
  renderQuickChips();
  addMsg('bot', 'สวัสดีครับ 👋 ผมคือผู้ช่วยปัญญาประดิษฐ์ประจำเว็บหนังสือฟิสิกส์พื้นฐาน ถามผมได้เลยว่าอยากรู้อะไร หรือกดปุ่มลัดด้านล่างก็ได้ครับ');

})();
