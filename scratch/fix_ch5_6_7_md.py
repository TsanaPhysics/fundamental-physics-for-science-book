import os

files_to_fix = [
    ("chapter_05.md", [
        ("## 5.5 การประยุกต์ใช้สามประสาน", "## 5.6 การประยุกต์ใช้สามประสาน"),
        ("## 5.6 แบบฝึกหัดท้ายบท", "## 5.7 แบบฝึกหัดท้ายบท")
    ]),
    ("chapter_06.md", [
        ("## 6.5 การประยุกต์ใช้สามประสาน", "## 6.6 การประยุกต์ใช้สามประสาน"),
        ("## 6.6 แบบฝึกหัดท้ายบท", "## 6.7 แบบฝึกหัดท้ายบท")
    ]),
    ("chapter_07.md", [
        ("## 7.5 การประยุกต์ใช้สามประสาน", "## 7.6 การประยุกต์ใช้สามประสาน"),
        ("## 7.6 แบบฝึกหัดท้ายบท", "## 7.7 แบบฝึกหัดท้ายบท")
    ])
]

for filename, replacements in files_to_fix:
    filepath = f"/Applications/XAMPP/xamppfiles/htdocs/new_book2026/fundamental_physics_handout/src/md/{filename}"
    if not os.path.exists(filepath):
        print(f"File {filename} does not exist!")
        continue
    
    with open(filepath, 'r', encoding='utf-8') as f:
        content = f.read()
    
    modified = content
    for target, repl in replacements:
        if target in modified:
            modified = modified.replace(target, repl)
            print(f"In {filename}: Replaced '{target}' -> '{repl}'")
        else:
            print(f"In {filename}: Target '{target}' NOT found!")
            
    if modified != content:
        with open(filepath, 'w', encoding='utf-8') as f:
            f.write(modified)
        print(f"Saved {filename}")
    else:
        print(f"No changes made to {filename}")
