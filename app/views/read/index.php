<?php
// Main Layout for Reader page
$ch = $controller->ch;
$active_topic_idx = $controller->active_topic_idx;
$chapters = $controller->chapters;
$active_chapter = $controller->active_chapter;
$topics = $controller->topics;
$active_topic = $controller->active_topic;
$ar_category = $controller->ar_category;
$prev_link = $controller->prev_link;
$next_link = $controller->next_link;
?>
<!DOCTYPE html>
<html lang="<?php echo get_current_lang() === 'zh' ? 'zh-Hans' : get_current_lang(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php 
        if ($active_topic) {
            echo h($active_topic['title']) . " - " . h($active_chapter['title']);
        } else {
            echo h($active_chapter['title']);
        }
    ?> | ฟิสิกส์พื้นฐานและปัญญาประดิษฐ์</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&family=Prompt:wght@300;400;600;700&family=Sarabun:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="public/css/read.css?v=1.0.2">
    
    <!-- MathJax for rendering LaTeX equations -->
    <script>
      MathJax = {
        tex: {
          inlineMath: [['$', '$'], ['\\(', '\\)']],
          displayMath: [['$$', '$$'], ['\\[', '\\]']],
          processEscapes: true
        },
        svg: {
          fontCache: 'global'
        }
      };
    </script>
    <script type="text/javascript" id="MathJax-script" async
      src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-svg.js">
    </script>
</head>
<body class="theme-dark">

    <?php render_view('read/sidebar', ['controller' => $controller]); ?>

    <div class="content-panel">
        <?php render_view('read/toolbar', ['controller' => $controller]); ?>
        
        <?php render_view('read/content', ['controller' => $controller]); ?>
    </div>

    <!-- Dynamic Floating AR Button -->
    <a href="../AR_Physics/index.php?filter=<?php echo $ar_category; ?>" class="ar-float-btn" target="_blank">
        <i class="fas fa-vr-cardboard"></i>
        <span>ห้องแล็บเสมือนจริง บทที่ <?php echo $ch; ?></span>
    </a>

    <?php render_view('read/scripts', ['controller' => $controller]); ?>

    <?php include_once BASE_PATH . "includes/mobile_nav.php"; ?>

</body>
</html>
