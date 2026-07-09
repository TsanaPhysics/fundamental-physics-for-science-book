#!/usr/bin/env python3
# -*- coding: utf-8 -*-
import os
import glob

def fix_file(filepath):
    print(f"Processing: {filepath}")
    with open(filepath, "r", encoding="utf-8", errors="ignore") as f:
        content = f.read()
    
    original = content
    
    # Replace form feed (\x0c) with \f
    content = content.replace("\x0c", "\\f")
    
    # Replace bell (\x07) with \a
    content = content.replace("\x07", "\\a")
    
    # Replace tab (\x09) followed by LaTeX command prefixes
    content = content.replace("\x09ext", "\\text")
    content = content.replace("\x09imes", "\\times")
    content = content.replace("\x09heta", "\\theta")
    content = content.replace("\x09an", "\\tan")
    content = content.replace("\x09au", "\\tau")
    
    if content != original:
        with open(filepath, "w", encoding="utf-8") as f:
            f.write(content)
        print(f"  Fixed corruptions in {filepath}!")
    else:
        print(f"  No changes needed for {filepath}.")

def main():
    workspace_dir = "/Applications/XAMPP/xamppfiles/htdocs/new_book2026/fundamental_physics_handout"
    md_files = glob.glob(os.path.join(workspace_dir, "src/md/*.md"))
    tex_files = glob.glob(os.path.join(workspace_dir, "latex/**/*.tex"), recursive=True)
    
    all_files = md_files + tex_files
    for fpath in all_files:
        if os.path.isfile(fpath):
            fix_file(fpath)

if __name__ == "__main__":
    main()
