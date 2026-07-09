import shutil
import os

source1 = '/Users/chewathassana/.gemini/antigravity-ide/brain/5480aebc-33f2-4552-9440-37bf108a060e/ai_python_cover_1783440715077.png'
dest1 = '/Applications/XAMPP/xamppfiles/htdocs/04_Education_Exam/new_book2026/fundamental_physics_handout/physicsbookstore/books/ai-python/cover.jpg'

source2 = '/Users/chewathassana/.gemini/antigravity-ide/brain/5480aebc-33f2-4552-9440-37bf108a060e/micro_zh_cover_1783440760894.png'
dest2 = '/Applications/XAMPP/xamppfiles/htdocs/04_Education_Exam/new_book2026/fundamental_physics_handout/physicsbookstore/books/micro-zh/cover.jpg'

try:
    shutil.copyfile(source1, dest1)
    print("Copied ai-python cover.")
except Exception as e:
    print(f"Failed to copy ai-python cover: {e}")

try:
    shutil.copyfile(source2, dest2)
    print("Copied micro-zh cover.")
except Exception as e:
    print(f"Failed to copy micro-zh cover: {e}")
