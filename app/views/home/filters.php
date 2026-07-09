<?php
/**
 * View Partial: home/filters
 */
?>
<section class="filter-controls-bar">
    <div class="search-wrapper">
        <i class="fas fa-search"></i>
        <input type="text" id="search-box" class="search-input" data-i18n-placeholder="search_placeholder" placeholder="ค้นหาบทเรียนหรือหัวข้อ..." onkeyup="filterChapters()">
    </div>
    
    <div class="category-filter-pills">
        <button class="filter-pill active" onclick="setCategoryFilter('all', this)" data-i18n="filter_all">ทั้งหมด</button>
        <button class="filter-pill" onclick="setCategoryFilter('microbio', this)" data-i18n="filter_micro">จุลชีววิทยา</button>
        <button class="filter-pill" onclick="setCategoryFilter('env', this)" data-i18n="filter_env">วิทยาศาสตร์สิ่งแวดล้อม</button>
        <button class="filter-pill" onclick="setCategoryFilter('homeeco', this)" data-i18n="filter_home">คหกรรมศาสตร์</button>
    </div>
</section>
