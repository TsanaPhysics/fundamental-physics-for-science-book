#!/usr/bin/env python3
# -*- coding: utf-8 -*-
import os
import glob
import re

def fix_split_lines(filepath):
    print(f"Checking splits in: {filepath}")
    with open(filepath, "r", encoding="utf-8", errors="ignore") as f:
        content = f.read()
        
    original = content
    
    # Replace newline + optional whitespace + ight with \right
    # Using re.sub with a regex pattern
    content = re.sub(r"\n\s*ight", "\\\\right", content)
    
    if content != original:
        with open(filepath, "w", encoding="utf-8") as f:
            f.write(content)
        print(f"  Fixed split line in {filepath}!")
    else:
        print(f"  No split lines found in {filepath}.")

def main():
    workspace_dir = "/Applications/XAMPP/xamppfiles/htdocs/new_book2026/fundamental_physics_handout"
    md_files = glob.glob(os.path.join(workspace_dir, "src/md/*.md"))
    tex_files = glob.glob(os.path.join(workspace_dir, "latex/**/*.tex"), recursive=True)
    
    all_files = md_files + tex_files
    for fpath in all_files:
        if os.path.isfile(fpath):
            fix_split_lines(fpath)

if __name__ == "__main__":
    main()
