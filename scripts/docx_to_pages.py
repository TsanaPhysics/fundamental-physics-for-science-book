#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
Convert regenerated DOCX files to Pages files using Pages.app via AppleScript.
"""
import os
import subprocess

BASE_DIR = "/Applications/XAMPP/xamppfiles/htdocs/new_book2026/fundamental_physics_handout"
exports_dir = os.path.join(BASE_DIR, "exports", "docx")

files_to_convert = [
    ("chapter_01.docx", "chapter_01.pages"),
    ("introduction.docx", "introduction.pages"),
    ("full_book_final_2569.docx", "full_book_final_2569.pages"),
    ("full_book_complete.docx", "full_book_complete.pages"),
    ("full_book_v2.docx", "full_book_v2.pages"),
]

def convert_to_pages(docx_name, pages_name):
    docx_path = os.path.join(exports_dir, docx_name)
    pages_path = os.path.join(exports_dir, pages_name)
    
    if not os.path.exists(docx_path):
        print(f"Warning: {docx_name} not found.")
        return
        
    print(f"Converting {docx_name} to {pages_name}...")
    
    # AppleScript to open in Pages and save as .pages
    applescript = f'''
    tell application "Pages"
        try
            set doc to open POSIX file "{docx_path}"
            save doc in POSIX file "{pages_path}"
            close doc saving no
        on error errMsg
            log errMsg
        end try
    end tell
    '''
    
    process = subprocess.run(["osascript", "-e", applescript], capture_output=True, text=True)
    if process.returncode == 0:
        print(f"Successfully converted: {docx_name} -> {pages_name}")
    else:
        print(f"Error converting {docx_name}: {process.stderr}")

def main():
    for docx, pages in files_to_convert:
        convert_to_pages(docx, pages)
    print("Conversion completed!")

if __name__ == "__main__":
    main()
