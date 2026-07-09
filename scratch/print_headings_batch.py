import os
import re

output_lines = []

for i in range(1, 13):
    filename = f"chapter_{i:02d}.md"
    filepath = f"/Applications/XAMPP/xamppfiles/htdocs/new_book2026/fundamental_physics_handout/src/md/{filename}"
    if not os.path.exists(filepath):
        continue
    
    output_lines.append(f"\n=== {filename} ===")
    with open(filepath, 'r', encoding='utf-8') as f:
        for idx, line in enumerate(f):
            line = line.strip()
            if line.startswith("# "):
                output_lines.append(f"  {line}")
            elif line.startswith("## "):
                if re.search(r'^## \d+\.', line) or "แบบฝึกหัด" in line or "สอนประจำบท" in line or "สรุป" in line or "ภาคผนวก" in line:
                    output_lines.append(f"  L{idx+1}: {line}")

with open("/Applications/XAMPP/xamppfiles/htdocs/new_book2026/fundamental_physics_handout/scratch/headings_list.txt", "w", encoding="utf-8") as out_f:
    out_f.write("\n".join(output_lines))

print("Headings list written to scratch/headings_list.txt")
