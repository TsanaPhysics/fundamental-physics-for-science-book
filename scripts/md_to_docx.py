import markdown
from htmldocx import HtmlToDocx
from docx import Document
import sys
import os

def convert_md_to_docx(md_path):
    if not os.path.exists(md_path):
        print(f"Error: File {md_path} not found.")
        return

    docx_path = os.path.splitext(md_path)[0] + ".docx"
    
    with open(md_path, 'r', encoding='utf-8') as f:
        md_content = f.read()

    # Convert MD to HTML
    # Use 'extra' for tables, 'fenced_code' for code blocks
    html_content = markdown.markdown(md_content, extensions=['extra', 'fenced_code', 'codehilite'])

    # Convert HTML to DOCX
    new_parser = HtmlToDocx()
    doc = Document()
    new_parser.add_html_to_document(html_content, doc)
    
    doc.save(docx_path)
    print(f"Successfully converted {md_path} to {docx_path}")

if __name__ == "__main__":
    if len(sys.argv) < 2:
        print("Usage: python3 md_to_docx.py <file1.md> <file2.md> ...")
    else:
        for arg in sys.argv[1:]:
            convert_md_to_docx(arg)
