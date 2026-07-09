<?php
$source1 = '/Users/chewathassana/.gemini/antigravity-ide/brain/5480aebc-33f2-4552-9440-37bf108a060e/ai_python_cover_1783440715077.png';
$dest1 = '/Applications/XAMPP/xamppfiles/htdocs/04_Education_Exam/new_book2026/fundamental_physics_handout/physicsbookstore/books/ai-python/cover.jpg';

$source2 = '/Users/chewathassana/.gemini/antigravity-ide/brain/5480aebc-33f2-4552-9440-37bf108a060e/micro_zh_cover_1783440760894.png';
$dest2 = '/Applications/XAMPP/xamppfiles/htdocs/04_Education_Exam/new_book2026/fundamental_physics_handout/physicsbookstore/books/micro-zh/cover.jpg';

if (copy($source1, $dest1)) {
    echo "Copied ai-python cover.\n";
} else {
    echo "Failed to copy ai-python cover.\n";
}

if (copy($source2, $dest2)) {
    echo "Copied micro-zh cover.\n";
} else {
    echo "Failed to copy micro-zh cover.\n";
}
?>
