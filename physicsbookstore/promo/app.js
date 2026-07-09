/* =========================================================================
   ระบบข้อมูลหนังสือ — เพิ่มหนังสือเล่มใหม่ในอนาคตได้ที่นี่
   -------------------------------------------------------------------------
   วิธีเพิ่มเล่มใหม่ (ไม่ต้องแก้ HTML/CSS/JS ไฟล์นี้เลย):
   1. สร้างโฟลเดอร์ใหม่ books/<รหัสเล่ม>/ แล้ววางไฟล์ 3 อย่าง:
      cover.jpg (ปกจากหน้าปกจริงของ PDF), book.pdf, book.epub (ถ้ามี)
   2. เพิ่ม object ใหม่ 1 ก้อนในอาร์เรย์ books ใน shared/books-data.js ตามรูปแบบเดิม
      - category/categoryLabel ใหม่จะถูกสร้างเป็นปุ่มตัวกรองให้อัตโนมัติ
      - ใส่ chapters: [{title, desc}, ...] ถ้าต้องการให้มีส่วน "เนื้อหาในเล่ม"
   3. ถ้าต้องการนับยอดดาวน์โหลดจริง ให้เพิ่ม id เดียวกันใน bookNames ของ
      shared/tracker.php และใน shared/downloads.json ด้วย
   หมายเหตุ: ข้อมูลหนังสือโหลดผ่าน <script src="shared/books-data.js"> (ตั้งค่า
   window.BOOKS_DATA) แทนการ fetch() ไฟล์ JSON เพื่อให้เปิดได้แม้เป็นไฟล์ตรง
   (file://) โดยไม่ต้องพึ่งเซิร์ฟเวอร์
   ========================================================================= */

let booksData = [];
const defaultDownloadCounts = { total_downloads: 0 };
let downloadCounts = null; // จะถูกเติมจาก promo-tracker.php ถ้าเรียกได้

function esc(s){
  return String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
}
function fmtNum(n){ return Number(n||0).toLocaleString('th-TH'); }

/* ---------------- โหลดข้อมูลหนังสือจาก window.BOOKS_DATA (shared/books-data.js) ---------------- */
function loadBooksData(){
  booksData = (window.BOOKS_DATA && window.BOOKS_DATA.books) || [];
  if(!booksData.length){
    console.error('ไม่พบ window.BOOKS_DATA — ตรวจสอบว่าโหลด shared/books-data.js ก่อน promo/app.js');
  }
}

/* ---------------- ความคืบหน้าการอ่าน (ใช้ร่วมกับหน้าร้านหนังสือออนไลน์ผ่าน localStorage) ---------------- */
function getReadingProgress(id){
  try{
    const all = JSON.parse(localStorage.getItem('physicsReadingProgress') || '{}');
    return all[id] || null;
  }catch(e){ return null; }
}
function progressBadgeHtml(id){
  const p = getReadingProgress(id);
  if(!p) return '';
  if(p.completed) return '<span class="progress-badge progress-done">✓ อ่านจบแล้ว</span>';
  if(p.lastPage) return `<span class="progress-badge">📖 อ่านถึงหน้า ${p.lastPage}/${p.totalPages}</span>`;
  return '';
}

/* ---------------- สถิติรวมหน้าแรก ---------------- */
function renderStats(){
  document.getElementById('stat-books').textContent = booksData.length;
  document.getElementById('stat-chapters').textContent = booksData.reduce((s,b)=>s+(b.chapterCount||0),0);
  document.getElementById('stat-pages').textContent = booksData.reduce((s,b)=>s+(b.pages||0),0)+'+';
  const aiBooks = document.getElementById('ai-stat-books');
  const aiChapters = document.getElementById('ai-stat-chapters');
  if(aiBooks) aiBooks.textContent = booksData.length;
  if(aiChapters) aiChapters.textContent = booksData.reduce((s,b)=>s+(b.chapterCount||0),0);
}

/* ---------------- แถบปกหนังสือลอยใน AI Hero ---------------- */
function renderHeroCovers(){
  const stage = document.getElementById('ai-cover-stage');
  if(!stage) return;
  // สับเปลี่ยนลำดับ (Shuffle) และเลือกสูงสุด 6 เล่ม
  const shuffled = [...booksData].sort(() => 0.5 - Math.random());
  const picks = shuffled.slice(0, 6);
  
  stage.innerHTML = picks.map((b, i)=>`
    <div class="ai-cover c${i+1}" style="--cover-glow:${esc(b.color)}66;">
      <img src="${esc(b.cover)}" alt="ปกหนังสือ ${esc(b.title)}" loading="lazy">
    </div>`).join('');
}

/* ---------------- ตัวกรองหมวดหมู่ ---------------- */
function renderFilters(){
  const seen = new Map();
  booksData.forEach(b=>{ if(!seen.has(b.category)) seen.set(b.category, b.categoryLabel); });
  const wrap = document.getElementById('filters');
  wrap.innerHTML = '';
  const allChip = document.createElement('button');
  allChip.className = 'chip active';
  allChip.textContent = 'ทั้งหมด';
  allChip.dataset.filter = 'all';
  wrap.appendChild(allChip);
  seen.forEach((label, key)=>{
    const chip = document.createElement('button');
    chip.className = 'chip';
    chip.textContent = label;
    chip.dataset.filter = key;
    wrap.appendChild(chip);
  });
  wrap.addEventListener('click', (e)=>{
    if(e.target.tagName !== 'BUTTON') return;
    [...wrap.children].forEach(c=>c.classList.remove('active'));
    e.target.classList.add('active');
    renderBooks(e.target.dataset.filter);
  });
}

/* ---------------- การ์ดหนังสือ ---------------- */
function renderBooks(filter='all'){
  const grid = document.getElementById('book-grid');
  grid.innerHTML = '';
  const list = booksData.filter(b => filter==='all' || b.category===filter);
  list.forEach(b=>{
      const card = document.createElement('div');
      card.className = 'book-card';
      card.style.setProperty('--card-color', b.color);
      card.innerHTML = `
        <img class="book-cover" src="${esc(b.cover)}" alt="ปกหนังสือ ${esc(b.title)}" loading="lazy">
        <div class="book-body">
          <span class="book-badge">${esc(b.categoryLabel)}</span>
          ${progressBadgeHtml(b.id)}
          <h3 class="book-title">${esc(b.title)}</h3>
          <div class="book-subtitle">${esc(b.subtitle)}</div>
          <p class="book-desc">${esc(b.description)}</p>
          <div class="book-meta"><span>📖 ${b.chapterCount} บท</span><span>📄 ${b.pages} หน้า</span><span>🌐 ${esc(b.language)}</span></div>
          <div class="book-actions">
            <button class="btn btn-download" data-dl="${esc(b.id)}" data-fmt="pdf">⬇ PDF</button>
            ${b.epub ? `<button class="btn btn-download" data-dl="${esc(b.id)}" data-fmt="epub">⬇ EPUB</button>` : ''}
            <button class="btn btn-detail" data-detail="${esc(b.id)}">เนื้อหาในเล่ม</button>
          </div>
        </div>`;
      grid.appendChild(card);
  });

  grid.querySelectorAll('[data-detail]').forEach(btn=>{
    btn.addEventListener('click', (e)=>{ e.stopPropagation(); openDetail(btn.dataset.detail); });
  });
  grid.querySelectorAll('[data-dl]').forEach(btn=>{
    btn.addEventListener('click', (e)=>{ e.stopPropagation(); startDownload(btn.dataset.dl, btn, false, btn.dataset.fmt); });
  });
  grid.querySelectorAll('.book-card').forEach((card, i)=>{
    card.addEventListener('click', ()=> openDetail(list[i].id));
  });
}

/* ---------------- โมดัลรายละเอียด / เนื้อหาในเล่ม ---------------- */
function openDetail(id){
  const b = booksData.find(x=>x.id===id);
  if(!b) return;
  const modal = document.getElementById('detail-modal');
  const total = (downloadCounts && downloadCounts[id]!=null) ? downloadCounts[id] : (defaultDownloadCounts[id]||0);

  const chaptersHtml = (b.chapters||[]).map((c,i)=>`
    <div class="wi-item">
      <div class="wi-num">${i+1}</div>
      <div>
        <p class="wi-item-title">${esc(c.title)}</p>
        <p class="wi-item-desc">${esc(c.desc)}</p>
      </div>
    </div>`).join('');

  document.getElementById('detail-content').innerHTML = `
    <div class="detail-hero" style="--detail-color:${b.color}">
      <span class="badge">${esc(b.categoryLabel)}</span>
      ${progressBadgeHtml(b.id)}
      <h3>${esc(b.title)}</h3>
      <p>${esc(b.subtitle)}</p>
      <div class="detail-stats-row">
        <div><div class="detail-stat-num">${b.chapterCount}</div><div class="detail-stat-label">บททั้งหมด</div></div>
        <div><div class="detail-stat-num">${b.pages}</div><div class="detail-stat-label">หน้า</div></div>
        <div><div class="detail-stat-num">${fmtNum(total)}</div><div class="detail-stat-label">ดาวน์โหลดแล้ว</div></div>
      </div>
    </div>
    <div class="detail-body" style="--detail-color:${b.color}">
      <div class="dl-wrap">
        <button class="btn btn-primary" id="detail-dl-btn" data-dl="${esc(b.id)}" data-fmt="pdf">⬇ ดาวน์โหลด PDF ฟรี</button>
        ${b.epub ? `<button class="btn btn-ghost" id="detail-dl-epub-btn" data-dl="${esc(b.id)}" data-fmt="epub">⬇ EPUB</button>` : ''}
        <a class="btn btn-ghost" href="bookstore.html">📖 เปิดอ่านแบบพลิกหน้า</a>
        <a class="btn btn-ghost" href="#support">☕ สนับสนุนผู้เขียน</a>
      </div>
      <div class="dl-bar" id="detail-dl-bar"><div class="dl-bar-fill" id="detail-dl-fill"></div></div>
      <div class="dl-status" id="detail-dl-status"></div>
      <p class="wi-title" style="margin-top:26px;">เนื้อหาในเล่ม</p>
      <p class="wi-sub">${b.chapterCount} บท ครอบคลุมตั้งแต่การวัดพื้นฐานไปจนถึงรังสี ปรับตัวอย่างให้ตรงกับสาขาวิชา</p>
      <div class="wi-chapters">${chaptersHtml || '<p class="wi-item-desc">ยังไม่มีข้อมูลรายบทของเล่มนี้</p>'}</div>
    </div>`;

  document.getElementById('detail-dl-btn').addEventListener('click', ()=> startDownload(b.id, document.getElementById('detail-dl-btn'), true, 'pdf'));
  const epubBtn = document.getElementById('detail-dl-epub-btn');
  if(epubBtn) epubBtn.addEventListener('click', ()=> startDownload(b.id, epubBtn, true, 'epub'));

  modal.hidden = false;
  document.body.style.overflow = 'hidden';
}
function closeDetail(){
  document.getElementById('detail-modal').hidden = true;
  document.body.style.overflow = '';
}

/* ---------------- ดาวน์โหลดจริงพร้อม progress bar (มี fallback สำหรับ file://) ---------------- */
function filenameFromDisposition(cd){
  if(!cd) return null;
  let m = /filename\*=UTF-8''([^;]+)/i.exec(cd);
  if(m) return decodeURIComponent(m[1]);
  m = /filename="?([^"; ]+)"?/i.exec(cd);
  return m ? m[1] : null;
}

async function startDownload(id, btn, isDetailView, fmt){
  fmt = fmt || 'pdf';
  const b = booksData.find(x=>x.id===id);
  if(!b) return;
  const localFile = fmt === 'epub' ? b.epub : b.pdf;
  if(!localFile) return;
  const isFile = window.location.protocol === 'file:';
  const bar = document.getElementById('detail-dl-bar');
  const fill = document.getElementById('detail-dl-fill');
  const status = document.getElementById('detail-dl-status');

  const setStatus = (t)=>{ if(isDetailView && status) status.textContent = t; };
  const setProgress = (p)=>{
    if(isDetailView && bar && fill){
      bar.classList.add('active');
      fill.style.width = p + '%';
    }
  };

  if(isFile){
    setStatus('เริ่มดาวน์โหลดโดยตรง…');
    const a = document.createElement('a');
    a.href = encodeURI(localFile);
    a.download = localFile.split('/').pop();
    document.body.appendChild(a);
    a.click();
    a.remove();
    setTimeout(()=> setStatus('ดาวน์โหลดเรียบร้อย!'), 800);
    bumpLocalCount(id);
    return;
  }

  const url = `shared/tracker.php?action=download&id=${encodeURIComponent(id)}&fmt=${encodeURIComponent(fmt)}`;
  try{
    setStatus('กำลังเตรียมไฟล์…');
    const resp = await fetch(url);
    if(!resp.ok) throw new Error('download failed');
    const total = Number(resp.headers.get('Content-Length')) || 0;
    const cd = resp.headers.get('Content-Disposition');
    const fname = filenameFromDisposition(cd) || localFile.split('/').pop();
    const reader = resp.body.getReader();
    let received = 0;
    const chunks = [];
    while(true){
      const {done, value} = await reader.read();
      if(done) break;
      chunks.push(value);
      received += value.length;
      if(total){
        const pct = Math.min(100, Math.round(received/total*100));
        setProgress(pct);
        setStatus(`กำลังดาวน์โหลด… ${pct}% (${(received/1e6).toFixed(1)} / ${(total/1e6).toFixed(1)} MB)`);
      } else {
        setStatus(`กำลังดาวน์โหลด… ${(received/1e6).toFixed(1)} MB`);
      }
    }
    const mime = fmt === 'epub' ? 'application/epub+zip' : 'application/pdf';
    const blob = new Blob(chunks, {type:mime});
    const objUrl = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = objUrl; a.download = fname;
    document.body.appendChild(a); a.click(); a.remove();
    setTimeout(()=> URL.revokeObjectURL(objUrl), 10000);
    setStatus('ดาวน์โหลดเรียบร้อย!');
    refreshStats();
  }catch(err){
    setStatus('เกิดปัญหาในการดาวน์โหลด กำลังลองดาวน์โหลดตรงแทน…');
    const a = document.createElement('a');
    a.href = encodeURI(localFile); a.download = localFile.split('/').pop();
    document.body.appendChild(a); a.click(); a.remove();
    bumpLocalCount(id);
  }
}

function bumpLocalCount(id){
  if(!downloadCounts) downloadCounts = {...defaultDownloadCounts};
  downloadCounts[id] = (downloadCounts[id]||0) + 1;
}

async function refreshStats(){
  if(window.location.protocol === 'file:') return;
  try{
    const resp = await fetch('shared/tracker.php?action=stats');
    if(resp.ok) downloadCounts = await resp.json();
  }catch(e){ /* เงียบไว้ ใช้ค่าตั้งต้นแทน */ }
}

/* ---------------- โมดัลสนับสนุน (Donate) ---------------- */
function setupDonate(){
  document.querySelectorAll('.donate-btn').forEach(btn=>{
    btn.addEventListener('click', ()=>{
      document.getElementById('donate-modal').hidden = false;
      document.body.style.overflow = 'hidden';
    });
  });
  document.getElementById('donate-close').addEventListener('click', closeDonate);
  document.getElementById('donate-modal').addEventListener('click', (e)=>{
    if(e.target.id === 'donate-modal') closeDonate();
  });
}
function closeDonate(){
  document.getElementById('donate-modal').hidden = true;
  document.body.style.overflow = '';
}

document.getElementById('detail-close').addEventListener('click', closeDetail);
document.getElementById('detail-modal').addEventListener('click', (e)=>{
  if(e.target.id === 'detail-modal') closeDetail();
});
document.addEventListener('keydown', (e)=>{
  if(e.key === 'Escape'){ closeDetail(); closeDonate(); }
});

function init(){
  loadBooksData();
  renderStats();
  renderHeroCovers();
  renderFilters();
  renderBooks('all');
  setupDonate();
  refreshStats();
}
init();
