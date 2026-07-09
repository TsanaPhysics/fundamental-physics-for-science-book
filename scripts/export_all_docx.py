#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
Regenerate all DOCX files in exports/docx/ from Markdown files.
"""
import os
import glob
import markdown
from htmldocx import HtmlToDocx
from docx import Document

# Define file mapping (src_md_path -> dest_docx_path)
BASE_DIR = "/Applications/XAMPP/xamppfiles/htdocs/new_book2026/fundamental_physics_handout"
exports_dir = os.path.join(BASE_DIR, "exports", "docx")

mappings = {
    # Chapters
    "src/md/chapter_01.md": "chapter_01.docx",
    "src/md/chapter_02.md": "chapter_02.docx",
    "src/md/chapter_03.md": "chapter_03.docx",
    "src/md/chapter_04.md": "chapter_04.docx",
    "src/md/chapter_05.md": "chapter_05.docx",
    "src/md/chapter_06.md": "chapter_06.docx",
    "src/md/chapter_07.md": "chapter_07.docx",
    "src/md/chapter_08.md": "chapter_08.docx",
    "src/md/chapter_09.md": "chapter_09.docx",
    "src/md/chapter_10.md": "chapter_10.docx",
    "src/md/chapter_11.md": "chapter_11.docx",
    "src/md/chapter_12.md": "chapter_12.docx",
    
    # Front / Back Matter & Structure
    "src/md/preface.md": "preface.docx",
    "src/md/introduction.md": "introduction.docx",
    "src/md/table_of_contents.md": "table_of_contents.docx",
    "src/md/cover_page.md": "cover_page.docx",
    "src/md/appendix.md": "appendix.docx",
    "glossary.md": "glossary.docx",
    "references.md": "references.docx", # or src/md/references.md
    "src/md/index.md": "index.docx",
    "src/md/physics_for_microbiology.md": "physics_for_microbiology.docx",
    
    # Full Book MDs
    "src/md/full_book_v2.md": "full_book_v2.docx",
    "src/md/full_book_complete.md": "full_book_complete.docx",
    "src/md/full_book_final_2569.md": "full_book_final_2569.docx",
    
    # Docs
    "docs/author_profile.md": "author_profile.docx",
    "docs/course_management_plan.md": "course_management_plan.docx",
}

def convert_md_to_docx(md_rel_path, docx_filename):
    md_path = os.path.join(BASE_DIR, md_rel_path)
    if not os.path.exists(md_path):
        # Fallback if file is in src/md/ but key was references.md
        if md_rel_path == "references.md":
            md_path = os.path.join(BASE_DIR, "src", "md", "references.md")
        else:
            print(f"Warning: Source file {md_path} not found.")
            return

    docx_path = os.path.join(exports_dir, docx_filename)
    
    with open(md_path, 'r', encoding='utf-8') as f:
        md_content = f.read()

    # Convert MD to HTML
    html_content = markdown.markdown(md_content, extensions=['extra', 'fenced_code', 'codehilite'])

    # Convert HTML to DOCX
    new_parser = HtmlToDocx()
    doc = Document()
    new_parser.add_html_to_document(html_content, doc)
    
    doc.save(docx_path)
    print(f"Exported: {md_rel_path} -> {docx_path}")

def main():
    if not os.path.exists(exports_dir):
        os.makedirs(exports_dir)
        
    print("Starting DOCX regeneration...")
    for md_rel, docx_file in mappings.items():
        convert_md_to_docx(md_rel, docx_file)
    print("All DOCX files regenerated successfully!")

if __name__ == "__main__":
    main()
