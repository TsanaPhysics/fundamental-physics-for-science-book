<?php
/**
 * View Partial: home/integration
 */
?>
<section class="integration-desk" id="integration-desk">
    <div class="integration-desk-header">
        <h2 data-i18n="desk_title">🔬 โต๊ะบูรณาการข้ามสาขาวิชา</h2>
        <p data-i18n="desk_subtitle">ค้นพบว่าฟิสิกส์พื้นฐานเชื่อมโยงกับสาขาวิชาของคุณอย่างไร</p>
    </div>
    <div class="integration-cards">
        <!-- Card 1: Microbiology -->
        <div class="int-card microbio">
            <div class="int-card-icon">🦠</div>
            <h3 data-i18n="card_micro_title">จุลชีววิทยา (Microbiology)</h3>
            <p data-i18n="card_micro_desc">ฟิสิกส์ขับเคลื่อนเทคนิคห้องปฏิบัติการจุลชีววิทยาทั้งหมด — ตั้งแต่กฎของสโตกส์ในการปั่นเหวี่ยงเซลล์ ไปจนถึงสนามไฟฟ้าในอิเล็กโตรโฟเรซิส</p>
            <div class="int-topics">
                <span class="int-tag" data-i18n="tag_centrif" onclick="document.getElementById('search-box').value='Centrifugation'; filterChapters();">ปั่นเหวี่ยง (Centrifugation)</span>
                <span class="int-tag" data-i18n="tag_rad" onclick="document.getElementById('search-box').value='Radiation'; filterChapters();">การฆ่าเชื้อด้วยรังสี</span>
                <span class="int-tag" data-i18n="tag_electro" onclick="document.getElementById('search-box').value='Electrophoresis'; filterChapters();">อิเล็กโตรโฟเรซิส</span>
                <span class="int-tag" data-i18n="tag_auto" onclick="document.getElementById('search-box').value='Autoclave'; filterChapters();">ออโตเคลฟ (Autoclave)</span>
            </div>
        </div>

        <!-- Card 2: Environmental Science -->
        <div class="int-card enviro">
            <div class="int-card-icon">🌿</div>
            <h3 data-i18n="card_env_title">วิทยาศาสตร์สิ่งแวดล้อม (Env. Science)</h3>
            <p data-i18n="card_env_desc">ฟิสิกส์ช่วยอธิบายและแก้ปัญหาสิ่งแวดล้อม ตั้งแต่การดักจับฝุ่น PM2.5 ด้วยไฟฟ้าสถิต ไปจนถึงการสลายตัวของสารกัมมันตรังสีในสิ่งแวดล้อม</p>
            <div class="int-topics">
                <span class="int-tag" data-i18n="tag_esp" onclick="document.getElementById('search-box').value='ESP'; filterChapters();">ESP ดักฝุ่น PM2.5</span>
                <span class="int-tag" data-i18n="tag_half" onclick="document.getElementById('search-box').value='Half-life'; filterChapters();">ครึ่งชีวิตกัมมันตรังสี</span>
                <span class="int-tag" data-i18n="tag_noise" onclick="document.getElementById('search-box').value='Noise'; filterChapters();">มลพิษทางเสียง</span>
                <span class="int-tag" data-i18n="tag_warming" onclick="document.getElementById('search-box').value='Warming'; filterChapters();">ภาวะโลกร้อน</span>
            </div>
        </div>

        <!-- Card 3: Home Economics -->
        <div class="int-card homeeco">
            <div class="int-card-icon">🍳</div>
            <h3 data-i18n="card_home_title">คหกรรมศาสตร์ (Home Economics)</h3>
            <p data-i18n="card_home_desc">ฟิสิกส์อยู่ในทุกขั้นตอนของการประกอบอาหารและการดูแลบ้าน ตั้งแต่กฎการเย็นตัวของนิวตัน ไปจนถึงการหุงต้มด้วยเหนี่ยวนำแม่เหล็กไฟฟ้า</p>
            <div class="int-topics">
                <span class="int-tag" data-i18n="tag_heat" onclick="document.getElementById('search-box').value='Heat'; filterChapters();">การถ่ายเทความร้อน</span>
                <span class="int-tag" data-i18n="tag_induction" onclick="document.getElementById('search-box').value='Induction'; filterChapters();">เตาแม่เหล็กไฟฟ้า</span>
                <span class="int-tag" data-i18n="tag_pressure" onclick="document.getElementById('search-box').value='Pressure'; filterChapters();">หม้อความดัน</span>
                <span class="int-tag" data-i18n="tag_rheology" onclick="document.getElementById('search-box').value='Rheology'; filterChapters();">วิทยากระแสอาหาร</span>
            </div>
        </div>
    </div>
</section>
