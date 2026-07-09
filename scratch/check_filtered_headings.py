import os
import re

for i in range(1, 13):
    filename = f"chapter_{i:02d}.md"
    filepath = f"/Applications/XAMPP/xamppfiles/htdocs/new_book2026/fundamental_physics_handout/src/md/{filename}"
    if not os.path.exists(filepath):
        continue
    
    print(f"\n=== {filename} ===")
    with open(filepath, 'r', encoding='utf-8') as f:
        for idx, line in enumerate(f):
            line = line.strip()
            if line.startswith("# "):
                print(f"  {line}")
            elif line.startswith("## "):
                # Show only chapter-numbered headings, tri-integration, exercises, etc.
                if re.search(r'^## \d+\.', line) or "แบบฝึกหัด" in line or "สอนประจำบท" in line or "สรุป" in line or "ภาคผนวก" in line:
                    print(f"  L{idx+1}: {line}")
