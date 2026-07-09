/* =========================================================================
   ร้านหนังสือออนไลน์ — ระบบข้อมูลหนังสือ (เพิ่มเล่มใหม่ได้ที่นี่)
   -------------------------------------------------------------------------
   วิธีเพิ่มเล่มใหม่ (ไฟล์นี้ไม่ต้องแก้เลย):
   1. สร้างโฟลเดอร์ books/<รหัสเล่ม>/ แล้ววาง cover.jpg, book.pdf, book.epub
   2. เพิ่ม object ใหม่ 1 ก้อนในอาร์เรย์ books ใน shared/books-data.js (ฐานข้อมูลกลาง
      ใช้ร่วมกับหน้าโปรโมทหนังสือด้วย) — เพิ่ม id เดียวกันใน promo-tracker.php
      ถ้าต้องการนับยอดดาวน์โหลดจริง
   หมายเหตุ: ข้อมูลหนังสือโหลดผ่าน <script src="shared/books-data.js"> (ตั้งค่า
   window.BOOKS_DATA) แทนการ fetch() ไฟล์ JSON เพื่อให้เปิดได้แม้เป็นไฟล์ตรง
   (file://) โดยไม่ต้องพึ่งเซิร์ฟเวอร์
   ========================================================================= */

let storeBooksData = [];

function esc(s){
  return String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
}

let currentSort = 'newest';
let currentQuery = '';
let downloadCounts = null; // เติมจาก shared/tracker.php (ใช้ตัวนับร่วมกับหน้าโปรโมทหนังสือ)

/* ---------------- โหลดข้อมูลหนังสือจาก window.BOOKS_DATA (shared/books-data.js) ---------------- */
function loadStoreBooksData(){
  storeBooksData = (window.BOOKS_DATA && window.BOOKS_DATA.books) || [];
  if(!storeBooksData.length){
    console.error('ไม่พบ window.BOOKS_DATA — ตรวจสอบว่าโหลด shared/books-data.js ก่อน bookstore/app.js');
  }
}

/* ---------------- ความคืบหน้าการอ่าน (localStorage ใช้ร่วมกับหน้าโปรโมทหนังสือ) ---------------- */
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

/* ---------------- ค้นหา + จัดเรียง ---------------- */
function getFilteredBooks(){
  let list = storeBooksData.slice();
  if(currentQuery.trim()){
    const q = currentQuery.trim().toLowerCase();
    list = list.filter(b =>
      b.title.toLowerCase().includes(q) ||
      b.subtitle.toLowerCase().includes(q) ||
      b.categoryLabel.toLowerCase().includes(q) ||
      b.description.toLowerCase().includes(q)
    );
  }
  switch(currentSort){
    case 'title':
      list.sort((a,b)=> a.title.localeCompare(b.title, 'th'));
      break;
    case 'category':
      list.sort((a,b)=> a.categoryLabel.localeCompare(b.categoryLabel, 'th'));
      break;
    case 'newest':
    default:
      list.sort((a,b)=> new Date(b.dateAdded) - new Date(a.dateAdded));
      break;
  }
  return list;
}

/* ---------------- แถบหนังสือแนะนำ/มาใหม่ ---------------- */
function renderFeatured(){
  const strip = document.getElementById('featured-strip');
  const featured = storeBooksData.filter(b=>b.featured);
  const list = featured.length ? featured : storeBooksData.slice(0,3);
  strip.innerHTML = list.map(b => `
    <div class="featured-card" data-open="${esc(b.id)}">
      <img src="${esc(b.cover)}" alt="ปกหนังสือ ${esc(b.title)}" loading="lazy">
      <div class="fc-body">
        <p class="fc-title">${esc(b.title)}</p>
        <p class="fc-sub">${esc(b.categoryLabel)}</p>
      </div>
    </div>`).join('');
  strip.querySelectorAll('[data-open]').forEach(el=>{
    el.addEventListener('click', ()=> openReader(el.dataset.open));
  });
}

/* ---------------- แคตตาล็อกหลัก + 3D tilt ---------------- */
function renderCatalog(){
  const grid = document.getElementById('book-grid');
  const list = getFilteredBooks();
  document.getElementById('result-count').textContent = `${list.length} เล่ม`;

  if(!list.length){
    grid.innerHTML = '';
    document.getElementById('empty-state').hidden = false;
    return;
  }
  document.getElementById('empty-state').hidden = true;

  grid.innerHTML = list.map(b => `
    <div class="book-card" style="--card-color:${b.color}" data-id="${esc(b.id)}">
      <div class="book-cover-wrap">
        <img class="book-cover" src="${esc(b.cover)}" alt="ปกหนังสือ ${esc(b.title)}" loading="lazy">
        <div class="book-cover-shine"></div>
      </div>
      <div class="book-body">
        <span class="book-badge">${esc(b.categoryLabel)}</span>
        ${progressBadgeHtml(b.id)}
        <h3 class="book-title">${esc(b.title)}</h3>
        <div class="book-subtitle">${esc(b.subtitle)}</div>
        <p class="book-desc">${esc(b.description)}</p>
        <div class="book-meta"><span>📖 ${b.chapterCount} บท</span><span>📄 ${b.pages} หน้า</span><span>🌐 ${esc(b.language)}</span></div>
        <div class="book-dl-count" id="dl-count-${esc(b.id)}"></div>
        <div class="book-actions">
          <button class="btn btn-read" data-open="${esc(b.id)}">📖 เปิดอ่าน</button>
          <button class="btn btn-dl" data-dl="${esc(b.id)}" data-fmt="pdf" title="ดาวน์โหลด PDF">⬇ PDF</button>
          ${b.epub ? `<button class="btn btn-dl" data-dl="${esc(b.id)}" data-fmt="epub" title="ดาวน์โหลด EPUB">⬇ EPUB</button>` : ''}
        </div>
      </div>
    </div>`).join('');

  grid.querySelectorAll('[data-open]').forEach(el=>{
    el.addEventListener('click', (e)=>{ e.stopPropagation(); openReader(el.dataset.open); });
  });
  grid.querySelectorAll('[data-dl]').forEach(el=>{
    el.addEventListener('click', (e)=>{ e.stopPropagation(); downloadBook(el.dataset.dl, el.dataset.fmt); });
  });
  grid.querySelectorAll('.book-card').forEach(card=>{
    card.addEventListener('click', ()=> openReader(card.dataset.id));
    attachTilt(card);
  });
  updateDlCountsUI();
}

/* ---------------- สถิติยอดดาวน์โหลด (ใช้ shared/tracker.php ร่วมกับหน้าโปรโมทหนังสือ) ---------------- */
async function fetchStats(){
  if(window.location.protocol === 'file:') return;
  try{
    const resp = await fetch('shared/tracker.php?action=stats');
    if(resp.ok){
      downloadCounts = await resp.json();
      updateDlCountsUI();
    }
  }catch(e){ /* เงียบไว้ ใช้ค่าตั้งต้นแทน */ }
}
function updateDlCountsUI(){
  if(!downloadCounts) return;
  storeBooksData.forEach(b=>{
    const el = document.getElementById(`dl-count-${b.id}`);
    if(el && downloadCounts[b.id] != null){
      el.textContent = `⬇ ดาวน์โหลดแล้ว ${Number(downloadCounts[b.id]).toLocaleString('th-TH')} ครั้ง`;
    }
  });
}

/* ---------------- เอฟเฟกต์ 3D tilt เมื่อเลื่อนเมาส์บนการ์ด ---------------- */
function attachTilt(card){
  const maxTilt = 8;
  card.addEventListener('mousemove', (e)=>{
    const rect = card.getBoundingClientRect();
    const x = (e.clientX - rect.left) / rect.width;
    const y = (e.clientY - rect.top) / rect.height;
    const rotateY = (x - 0.5) * maxTilt * 2;
    const rotateX = (0.5 - y) * maxTilt * 2;
    card.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-4px)`;
  });
  card.addEventListener('mouseleave', ()=>{
    card.style.transform = '';
  });
}

/* ---------------- ดาวน์โหลด PDF/EPUB จริงพร้อม progress (แสดงเป็น toast มุมขวาล่าง) ---------------- */
function filenameFromDisposition(cd){
  if(!cd) return null;
  let m = /filename\*=UTF-8''([^;]+)/i.exec(cd);
  if(m) return decodeURIComponent(m[1]);
  m = /filename="?([^"; ]+)"?/i.exec(cd);
  return m ? m[1] : null;
}

function createDlToast(title){
  const wrap = document.getElementById('dl-toast-wrap');
  const toast = document.createElement('div');
  toast.className = 'dl-toast';
  toast.innerHTML = `
    <p class="dl-toast-title"><span>${esc(title)}</span><button class="dl-toast-close">✕</button></p>
    <p class="dl-toast-status">กำลังเตรียมไฟล์…</p>
    <div class="dl-toast-bar"><div class="dl-toast-fill"></div></div>`;
  wrap.appendChild(toast);
  toast.querySelector('.dl-toast-close').addEventListener('click', ()=> toast.remove());
  return {
    setStatus:(t)=>{ toast.querySelector('.dl-toast-status').textContent = t; },
    setProgress:(p)=>{ toast.querySelector('.dl-toast-fill').style.width = p + '%'; },
    remove:()=> setTimeout(()=> toast.remove(), 3500),
  };
}

async function downloadBook(id, fmt){
  fmt = fmt || 'pdf';
  const b = storeBooksData.find(x=>x.id===id);
  if(!b) return;
  const localFile = fmt === 'epub' ? b.epub : b.pdf;
  if(!localFile) return;
  const isFile = window.location.protocol === 'file:';
  const toast = createDlToast(b.title);

  if(isFile){
    toast.setStatus('เริ่มดาวน์โหลดโดยตรง…');
    toast.setProgress(100);
    const a = document.createElement('a');
    a.href = encodeURI(localFile); a.download = localFile.split('/').pop();
    document.body.appendChild(a); a.click(); a.remove();
    toast.setStatus('ดาวน์โหลดเรียบร้อย!');
    toast.remove();
    return;
  }

  const url = `shared/tracker.php?action=download&id=${encodeURIComponent(id)}&fmt=${encodeURIComponent(fmt)}`;
  try{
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
        toast.setProgress(pct);
        toast.setStatus(`กำลังดาวน์โหลด… ${pct}% (${(received/1e6).toFixed(1)} / ${(total/1e6).toFixed(1)} MB)`);
      } else {
        toast.setStatus(`กำลังดาวน์โหลด… ${(received/1e6).toFixed(1)} MB`);
      }
    }
    const mime = fmt === 'epub' ? 'application/epub+zip' : 'application/pdf';
    const blob = new Blob(chunks, {type:mime});
    const objUrl = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = objUrl; a.download = fname;
    document.body.appendChild(a); a.click(); a.remove();
    setTimeout(()=> URL.revokeObjectURL(objUrl), 10000);
    toast.setStatus('ดาวน์โหลดเรียบร้อย!');
    toast.remove();
    fetchStats();
  }catch(err){
    toast.setStatus('ดาวน์โหลดผ่านเซิร์ฟเวอร์ไม่สำเร็จ กำลังลองดาวน์โหลดตรงแทน…');
    const a = document.createElement('a');
    a.href = encodeURI(localFile); a.download = localFile.split('/').pop();
    document.body.appendChild(a); a.click(); a.remove();
    toast.remove();
  }
}

/* ---------------- โมดัลสนับสนุนผู้เขียน (Donate) ---------------- */
function setupDonate(){
  document.querySelectorAll('.donate-btn').forEach(btn=>{
    btn.addEventListener('click', ()=>{
      document.getElementById('donate-modal').hidden = false;
      document.body.style.overflow = 'hidden';
    });
  });
  const closeBtn = document.getElementById('donate-close');
  if(closeBtn) closeBtn.addEventListener('click', closeDonate);
  const modal = document.getElementById('donate-modal');
  if(modal){
    modal.addEventListener('click', (e)=>{ if(e.target.id === 'donate-modal') closeDonate(); });
  }
  document.addEventListener('keydown', (e)=>{ if(e.key === 'Escape') closeDonate(); });
}
function closeDonate(){
  const modal = document.getElementById('donate-modal');
  if(!modal) return;
  modal.hidden = true;
  document.body.style.overflow = '';
}

/* ---------------- ผูกช่องค้นหา + ตัวจัดเรียง ---------------- */
function setupControls(){
  const searchInput = document.getElementById('search-input');
  searchInput.addEventListener('input', ()=>{
    currentQuery = searchInput.value;
    renderCatalog();
  });
  const sortSelect = document.getElementById('sort-select');
  sortSelect.addEventListener('change', ()=>{
    currentSort = sortSelect.value;
    renderCatalog();
  });
}

/* ---------------- ค่าสถิติใน hero (ถ้ามี) ---------------- */
function renderHeroStats(){
  const totalEl = document.getElementById('hero-book-count');
  if(totalEl) totalEl.textContent = storeBooksData.length;
}

function initStore(){
  loadStoreBooksData();
  renderHeroStats();
  renderFeatured();
  setupControls();
  renderCatalog();
  setupDonate();
  fetchStats();
}
initStore();
