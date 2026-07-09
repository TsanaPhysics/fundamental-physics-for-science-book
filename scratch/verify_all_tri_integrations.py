import os
import re

md_dir = "/Applications/XAMPP/xamppfiles/htdocs/04_Education_Exam/new_book2026/fundamental_physics_handout/src/md"
latex_dir = "/Applications/XAMPP/xamppfiles/htdocs/04_Education_Exam/new_book2026/fundamental_physics_handout/latex/chapters"

print("Checking Tri-Integration presence in Markdown and LaTeX:")
for i in range(1, 13):
    md_file = os.path.join(md_dir, f"chapter_{i:02d}.md")
    latex_file = os.path.join(latex_dir, f"chapter{i:02d}.tex")
    
    # Check Markdown
    md_present = False
    md_count = 0
    if os.path.exists(md_file):
        with open(md_file, 'r', encoding='utf-8') as f:
            content = f.read()
        matches = re.findall(r'การประยุกต์ใช้สามประสาน', content)
        md_count = len(matches)
        md_present = md_count > 0
        
    # Check LaTeX
    latex_present = False
    latex_count = 0
    if os.path.exists(latex_file):
        with open(latex_file, 'r', encoding='utf-8') as f:
            content = f.read()
        matches = re.findall(r'การประยุกต์ใช้สามประสาน', content)
        latex_count = len(matches)
        latex_present = latex_count > 0
        
    print(f"Chapter {i:02d}:")
    print(f"  Markdown: {'YES' if md_present else 'NO'} (count: {md_count})")
    print(f"  LaTeX:    {'YES' if latex_present else 'NO'} (count: {latex_count})")
