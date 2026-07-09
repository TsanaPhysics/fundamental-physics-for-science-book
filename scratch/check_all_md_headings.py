import os
import re

for i in range(1, 13):
    filename = f"chapter_{i:02d}.md"
    filepath = f"/Applications/XAMPP/xamppfiles/htdocs/new_book2026/fundamental_physics_handout/src/md/{filename}"
    if not os.path.exists(filepath):
        print(f"{filename} does not exist!")
        continue
    
    print(f"\n=== Headings in {filename} ===")
    with open(filepath, 'r', encoding='utf-8') as f:
        lines = f.readlines()
    
    for idx, line in enumerate(lines):
        if line.startswith("## "):
            print(f"L{idx+1}: {line.strip()}")
