<?php
/**
 * Partial: <head> section
 * Usage: include_partial('head', ['title' => '...', 'extra_css' => 'home.css'])
 * Variables: $title, $extra_css (optional), $description (optional)
 */
$title       = isset($title)       ? $title       : 'เอกสารคำสอนฟิสิกส์พื้นฐาน | FPHY 2569';
$description = isset($description) ? $description : 'เอกสารคำสอนรายวิชาฟิสิกส์พื้นฐานและปัญญาประดิษฐ์ คณะวิทยาศาสตร์และเทคโนโลยี';
$extra_css   = isset($extra_css)   ? $extra_css   : null;
?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="<?php echo h($description); ?>">
<meta name="author" content="<?php echo SITE_AUTHOR; ?>">
<title><?php echo h($title); ?></title>

<!-- Canonical Fonts (Thai + Latin + Chinese) -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+SC:wght@300;400;500;700&family=Outfit:wght@300;400;600;800&family=Prompt:wght@300;400;600;700&family=Sarabun:wght@300;400;500;600&display=swap" rel="stylesheet">

<!-- Font Awesome Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Shared CSS -->
<link rel="stylesheet" href="public/css/main.css?v=1.0.2">

<?php if ($extra_css): ?>
<!-- Page-specific CSS -->
<link rel="stylesheet" href="public/css/<?php echo h($extra_css); ?>?v=1.0.2">
<?php endif; ?>

<!-- MathJax for LaTeX rendering -->
<script>
MathJax = {
    tex: {
        inlineMath: [['$', '$'], ['\\(', '\\)']],
        displayMath: [['$$', '$$'], ['\\[', '\\]']],
        processEscapes: true
    },
    svg: { fontCache: 'global' }
};
</script>
<script type="text/javascript" id="MathJax-script" async
    src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-svg.js"></script>
