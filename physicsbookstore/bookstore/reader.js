/* =========================================================================
   ตัวอ่านหนังสือแบบพลิกหน้า (Flipbook)
   -------------------------------------------------------------------------
   ใช้ PDF.js แปลงแต่ละหน้าของ PDF เป็นภาพ แล้วส่งให้ StPageFlip (page-flip)
   สร้างเอฟเฟกต์พลิกหน้าหนังสือจริง หากไลบรารีโหลดไม่สำเร็จ (เช่น เปิดแบบ
   file:// หรือเน็ตหลุดตอนโหลด CDN) จะสลับไปใช้ตัวเปิดอ่านสำรองแบบง่าย
   (แสดงทีละหน้า + ปุ่มเลื่อนหน้า) เพื่อให้ยังอ่านได้เสมอ
   ========================================================================= */

if (window.pdfjsLib) {
  pdfjsLib.GlobalWorkerOptions.workerSrc =
    "https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js";
}

const readerState = {
  pageFlip: null,
  images: [],
  mode: null,       // 'flip' | 'simple'
  simpleIndex: 0,
  book: null,
};

function findBook(id){
  return (typeof storeBooksData !== 'undefined') ? storeBooksData.find(b => b.id === id) : null;
}

/* ---------------- ความคืบหน้าการอ่าน (บันทึกลง localStorage ใช้ร่วมกับหน้าโปรโมทหนังสือ) ---------------- */
function saveReadingProgress(bookId, currentPage, totalPages){
  try{
    const all = JSON.parse(localStorage.getItem('physicsReadingProgress') || '{}');
    const completed = currentPage >= totalPages;
    all[bookId] = {
      lastPage: currentPage,
      totalPages: totalPages,
      completed: completed || (all[bookId] && all[bookId].completed) || false,
      updatedAt: new Date().toISOString(),
    };
    localStorage.setItem('physicsReadingProgress', JSON.stringify(all));
    if(completed) pingReadEvent(bookId, 'complete');
  }catch(e){ /* localStorage อาจถูกปิดใช้งาน — เงียบไว้ */ }
}

/* ---------------- ส่งสถิติระดับการอ่าน (เปิดอ่าน/อ่านจบ) ไปเก็บที่ shared/tracker.php ---------------- */
function pingReadEvent(bookId, event){
  if(window.location.protocol === 'file:') return;
  fetch(`shared/tracker.php?action=read_event&id=${encodeURIComponent(bookId)}&event=${encodeURIComponent(event)}`)
    .catch(()=>{ /* เงียบไว้ ไม่กระทบการอ่าน */ });
}

async function openReader(id){
  const book = findBook(id);
  if(!book) return;
  readerState.book = book;

  const modal = document.getElementById('reader-modal');
  const stage = document.getElementById('reader-stage');
  const loading = document.getElementById('reader-loading');
  const progressFill = document.getElementById('reader-progress-fill');
  const titleEl = document.getElementById('reader-title');
  const flipBookEl = document.getElementById('flip-book');
  const simpleViewEl = document.getElementById('simple-view');

  titleEl.textContent = book.title;
  modal.hidden = false;
  document.body.style.overflow = 'hidden';
  pingReadEvent(id, 'open');
  loading.hidden = false;
  flipBookEl.hidden = true;
  flipBookEl.innerHTML = '';
  simpleViewEl.hidden = true;
  simpleViewEl.innerHTML = '';
  progressFill.style.width = '0%';
  setNavEnabled(false);

  const isFile = window.location.protocol === 'file:';
  if(isFile || !window.pdfjsLib){
    // เปิดแบบ file:// หรือไม่มี pdf.js ให้เปิด PDF ตรงในแท็บใหม่แทน
    loading.hidden = true;
    window.open(encodeURI(book.pdf), '_blank');
    closeReader();
    return;
  }

  try{
    const images = await renderPdfToImages(book.pdf, (done, total)=>{
      const pct = Math.round(done/total*100);
      progressFill.style.width = pct + '%';
    });
    readerState.images = images;
    loading.hidden = true;

    if(window.St && window.St.PageFlip){
      initFlipbook(images, flipBookEl);
    } else {
      initSimpleReader(images, simpleViewEl);
    }
  }catch(err){
    loading.hidden = true;
    // ล้มเหลวทั้งหมด — เปิด PDF ตรงในแท็บใหม่แทน
    window.open(encodeURI(book.pdf), '_blank');
    closeReader();
  }
}

/* ---------------- แปลงแต่ละหน้าของ PDF เป็นภาพ ---------------- */
async function renderPdfToImages(pdfUrl, onProgress){
  const loadingTask = pdfjsLib.getDocument(encodeURI(pdfUrl));
  const pdf = await loadingTask.promise;
  const total = pdf.numPages;
  const images = [];
  const targetWidth = 900; // ความละเอียดที่เหมาะกับการอ่านบนจอ ไม่หนักเกินไป

  for(let i = 1; i <= total; i++){
    const page = await pdf.getPage(i);
    const baseViewport = page.getViewport({ scale: 1 });
    const scale = targetWidth / baseViewport.width;
    const viewport = page.getViewport({ scale });

    const canvas = document.createElement('canvas');
    canvas.width = viewport.width;
    canvas.height = viewport.height;
    const ctx = canvas.getContext('2d');
    await page.render({ canvasContext: ctx, viewport }).promise;
    images.push(canvas.toDataURL('image/jpeg', 0.85));
    onProgress(i, total);
  }
  return images;
}

/* ---------------- โหมดพลิกหน้าจริง (StPageFlip) ---------------- */
function initFlipbook(images, container){
  container.hidden = false;
  readerState.mode = 'flip';

  const img0 = new Image();
  img0.onload = () => {
    const w = img0.width, h = img0.height;
    try{
      const pageFlip = new St.PageFlip(container, {
        width: w,
        height: h,
        size: 'stretch',
        minWidth: 260,
        maxWidth: 1400,
        minHeight: 360,
        maxHeight: 2000,
        showCover: true,
        usePortrait: true,
        mobileScrollSupport: true,
        maxShadowOpacity: 0.5,
        drawShadow: true,
      });
      pageFlip.loadFromImages(images);
      pageFlip.on('flip', () => updatePageIndicator());
      readerState.pageFlip = pageFlip;
      setNavEnabled(true);
      updatePageIndicator();
    }catch(e){
      container.hidden = true;
      initSimpleReader(images, document.getElementById('simple-view'));
    }
  };
  img0.onerror = () => {
    container.hidden = true;
    initSimpleReader(images, document.getElementById('simple-view'));
  };
  img0.src = images[0];
}

/* ---------------- โหมดสำรอง: เลื่อนหน้าแบบง่าย ---------------- */
function initSimpleReader(images, container){
  readerState.mode = 'simple';
  readerState.simpleIndex = 0;
  container.hidden = false;
  container.innerHTML = `<img id="simple-page-img" src="${images[0]}" alt="หน้าหนังสือ">`;
  setNavEnabled(true);
  updatePageIndicator();
}

function simpleGoTo(index){
  const images = readerState.images;
  if(index < 0 || index >= images.length) return;
  readerState.simpleIndex = index;
  const imgEl = document.getElementById('simple-page-img');
  if(imgEl) imgEl.src = images[index];
  updatePageIndicator();
}

/* ---------------- ควบคุมการเลื่อนหน้า ---------------- */
function readerNext(){
  if(readerState.mode === 'flip' && readerState.pageFlip){
    readerState.pageFlip.flipNext();
  } else if(readerState.mode === 'simple'){
    simpleGoTo(readerState.simpleIndex + 1);
  }
}
function readerPrev(){
  if(readerState.mode === 'flip' && readerState.pageFlip){
    readerState.pageFlip.flipPrev();
  } else if(readerState.mode === 'simple'){
    simpleGoTo(readerState.simpleIndex - 1);
  }
}
function updatePageIndicator(){
  const el = document.getElementById('reader-page-indicator');
  const total = readerState.images.length;
  let current = 1;
  if(readerState.mode === 'flip' && readerState.pageFlip){
    current = readerState.pageFlip.getCurrentPageIndex() + 1;
  } else {
    current = readerState.simpleIndex + 1;
  }
  el.textContent = `หน้า ${current} / ${total}`;
  if(readerState.book) saveReadingProgress(readerState.book.id, current, total);
}
function setNavEnabled(enabled){
  document.getElementById('reader-prev').disabled = !enabled;
  document.getElementById('reader-next').disabled = !enabled;
}

/* ---------------- ปิดตัวอ่าน ---------------- */
function closeReader(){
  const modal = document.getElementById('reader-modal');
  if(readerState.pageFlip){
    try{ readerState.pageFlip.destroy(); }catch(e){}
    readerState.pageFlip = null;
  }
  readerState.images = [];
  readerState.mode = null;
  modal.hidden = true;
  document.body.style.overflow = '';
}

function toggleReaderFullscreen(){
  const stage = document.getElementById('reader-modal');
  if(!document.fullscreenElement){
    stage.requestFullscreen?.();
  } else {
    document.exitFullscreen?.();
  }
}

document.addEventListener('DOMContentLoaded', ()=>{
  document.getElementById('reader-close').addEventListener('click', closeReader);
  document.getElementById('reader-next').addEventListener('click', readerNext);
  document.getElementById('reader-prev').addEventListener('click', readerPrev);
  document.getElementById('reader-fullscreen').addEventListener('click', toggleReaderFullscreen);
  document.addEventListener('keydown', (e)=>{
    const modal = document.getElementById('reader-modal');
    if(modal.hidden) return;
    if(e.key === 'Escape') closeReader();
    if(e.key === 'ArrowRight') readerNext();
    if(e.key === 'ArrowLeft') readerPrev();
  });
});
