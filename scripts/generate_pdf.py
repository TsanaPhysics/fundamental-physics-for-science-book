#!/usr/bin/env python3
"""
Generate a textbook-style PDF from Markdown chapter files.
Uses WeasyPrint for high-quality PDF generation with proper page layout.
"""

import markdown
import os
import re

# Build the HTML content from markdown files
SCRIPT_DIR = os.path.dirname(os.path.abspath(__file__))
book_dir = os.path.normpath(os.path.join(SCRIPT_DIR, '..'))

# All files in order
all_files = [
    "preface.md",
    "introduction.md",
] + [f"chapter_{i:02d}.md" for i in range(1, 13)] + [
    "appendix.md",
    "glossary.md",
    "references.md",
    "index.md",
]

md_extensions = ['tables', 'fenced_code', 'nl2br', 'sane_lists', 'smarty']

# Create cover page
cover_html = """
<div class="cover-page">
    <div class="cover-decoration-top"></div>
    <div class="cover-content">
        <div class="cover-subtitle">เอกสารคำสอน</div>
        <div class="cover-title">รายวิชาฟิสิกส์พื้นฐาน</div>
        <div class="cover-english">Fundamental Physics</div>
        <div class="cover-line"></div>
        <div class="cover-desc">
            หลักสูตรวิทยาศาสตรบัณฑิต<br>
            สำหรับนักศึกษาสาขาจุลชีววิทยา และวิทยาศาสตร์สิ่งแวดล้อม
        </div>
        <div class="cover-year">พ.ศ. 2569</div>
    </div>
    <div class="cover-decoration-bottom"></div>
</div>
"""

# Create table of contents
toc_html = """
<div class="toc-page">
    <h1 class="toc-title">สารบัญ</h1>
    <div class="toc-content">
        <div class="toc-section">
            <div class="toc-item"><span class="toc-label">คำนำ</span></div>
        </div>
        <div class="toc-section">
            <div class="toc-item"><span class="toc-label">บทนำ: ฟิสิกส์กับจุลชีววิทยา</span></div>
        </div>
        <div class="toc-section">
            <div class="toc-chapter">บทที่ 1</div>
            <div class="toc-item"><span class="toc-label">การวัดและระบบหน่วย</span></div>
        </div>
        <div class="toc-section">
            <div class="toc-chapter">บทที่ 2</div>
            <div class="toc-item"><span class="toc-label">เวกเตอร์</span></div>
        </div>
        <div class="toc-section">
            <div class="toc-chapter">บทที่ 3</div>
            <div class="toc-item"><span class="toc-label">การเคลื่อนที่ของวัตถุ</span></div>
        </div>
        <div class="toc-section">
            <div class="toc-chapter">บทที่ 4</div>
            <div class="toc-item"><span class="toc-label">กฎการเคลื่อนที่ของนิวตัน</span></div>
        </div>
        <div class="toc-section">
            <div class="toc-chapter">บทที่ 5</div>
            <div class="toc-item"><span class="toc-label">โมเมนตัมและการดล</span></div>
        </div>
        <div class="toc-section">
            <div class="toc-chapter">บทที่ 6</div>
            <div class="toc-item"><span class="toc-label">สมดุลกล</span></div>
        </div>
        <div class="toc-section">
            <div class="toc-chapter">บทที่ 7</div>
            <div class="toc-item"><span class="toc-label">งานและพลังงาน</span></div>
        </div>
        <div class="toc-section">
            <div class="toc-chapter">บทที่ 8</div>
            <div class="toc-item"><span class="toc-label">กำลังและเครื่องกลอย่างง่าย</span></div>
        </div>
        <div class="toc-section">
            <div class="toc-chapter">บทที่ 9</div>
            <div class="toc-item"><span class="toc-label">ความร้อนและอุณหพลศาสตร์</span></div>
        </div>
        <div class="toc-section">
            <div class="toc-chapter">บทที่ 10</div>
            <div class="toc-item"><span class="toc-label">ไฟฟ้าสถิตและไฟฟ้ากระแส</span></div>
        </div>
        <div class="toc-section">
            <div class="toc-chapter">บทที่ 11</div>
            <div class="toc-item"><span class="toc-label">ทัศนศาสตร์</span></div>
        </div>
        <div class="toc-section">
            <div class="toc-chapter">บทที่ 12</div>
            <div class="toc-item"><span class="toc-label">ฟิสิกส์นิวเคลียร์และกัมมันตภาพรังสี</span></div>
        </div>
        <div class="toc-section">
            <div class="toc-item"><span class="toc-label">ภาคผนวก</span></div>
        </div>
        <div class="toc-section">
            <div class="toc-item"><span class="toc-label">อภิธานศัพท์</span></div>
        </div>
        <div class="toc-section">
            <div class="toc-item"><span class="toc-label">บรรณานุกรม</span></div>
        </div>
        <div class="toc-section">
            <div class="toc-item"><span class="toc-label">ดัชนี</span></div>
        </div>
    </div>
</div>
"""

full_html_body = cover_html + toc_html

for ch_file in all_files:
    filepath = os.path.join(book_dir, ch_file)
    if os.path.exists(filepath):
        with open(filepath, 'r', encoding='utf-8') as f:
            md_text = f.read()
        
        # Fix image paths to absolute
        md_text = md_text.replace("./images/", os.path.join(book_dir, "images") + "/")
        md_text = md_text.replace("](images/", "](" + os.path.join(book_dir, "images") + "/")
        
        html_content = markdown.markdown(md_text, extensions=md_extensions)
        
        # Add page break before each chapter
        full_html_body += '<div class="page-break"></div>\n'
        full_html_body += f'<div class="chapter">\n{html_content}\n</div>\n'

# Create the full HTML document with CSS styling
html_doc = f"""<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<style>
@page {{
    size: B5;
    margin: 2.5cm 2cm 2.5cm 2.5cm;
    @top-center {{
        content: "เอกสารคำสอน รายวิชาฟิสิกส์พื้นฐาน";
        font-size: 8pt;
        color: #888;
        font-family: 'Sarabun', 'Noto Sans Thai', sans-serif;
    }}
    @bottom-center {{
        content: counter(page);
        font-size: 9pt;
        color: #555;
    }}
}}

@page :first {{
    margin: 0;
    @top-center {{ content: none; }}
    @bottom-center {{ content: none; }}
}}

body {{
    font-family: 'Sarabun', 'Noto Sans Thai', 'TH Sarabun New', sans-serif;
    font-size: 14pt;
    line-height: 2.1;
    color: #1a1a1a;
    text-align: justify;
}}

.page-break {{
    page-break-before: always;
}}

/* ===== COVER PAGE ===== */
.cover-page {{
    page-break-after: always;
    width: 100%;
    height: 100%;
    position: relative;
    background: linear-gradient(135deg, #1a237e 0%, #283593 50%, #3949ab 100%);
    color: white;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    padding: 2cm;
}}

.cover-decoration-top {{
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 1.5cm;
    background: linear-gradient(90deg, #ff9800, #ffc107, #ff9800);
}}

.cover-decoration-bottom {{
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 1.5cm;
    background: linear-gradient(90deg, #ff9800, #ffc107, #ff9800);
}}

.cover-content {{
    margin-top: 4cm;
}}

.cover-subtitle {{
    font-size: 14pt;
    letter-spacing: 3px;
    margin-bottom: 1.5cm;
    opacity: 0.9;
}}

.cover-title {{
    font-size: 34pt;
    font-weight: bold;
    line-height: 1.3;
    margin-bottom: 1cm;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
}}

.cover-english {{
    font-size: 16pt;
    font-style: italic;
    opacity: 0.85;
    margin-bottom: 2cm;
}}

.cover-line {{
    width: 60%;
    height: 3px;
    background: #ffc107;
    margin: 0 auto 2cm auto;
}}

.cover-desc {{
    font-size: 12pt;
    line-height: 1.8;
    opacity: 0.9;
}}

.cover-year {{
    font-size: 14pt;
    margin-top: 2cm;
    opacity: 0.8;
}}

/* ===== TABLE OF CONTENTS ===== */
.toc-page {{
    page-break-after: always;
    padding-top: 1cm;
}}

.toc-title {{
    font-size: 24pt;
    color: #1a237e;
    text-align: center;
    margin-bottom: 1.5cm;
    border-bottom: 3px solid #1a237e;
    padding-bottom: 0.5cm;
}}

.toc-section {{
    margin-bottom: 0.7cm;
    padding-bottom: 0.4cm;
    border-bottom: 1px dotted #ccc;
}}

.toc-chapter {{
    font-size: 10pt;
    color: #666;
    margin-bottom: 0.1cm;
}}

.toc-item {{
    font-size: 13pt;
    color: #1a237e;
    font-weight: bold;
}}

/* ===== CHAPTER CONTENT ===== */
.chapter {{
    page-break-after: always;
}}

h1 {{
    font-size: 28pt;
    color: #1a237e;
    text-align: center;
    margin-top: 3cm;
    margin-bottom: 1.5cm;
    padding-bottom: 0.5cm;
    border-bottom: 3px solid #1a237e;
    page-break-after: avoid;
    line-height: 1.5;
}}

h2 {{
    font-size: 20pt;
    color: #283593;
    margin-top: 2cm;
    margin-bottom: 1cm;
    padding-left: 0.4cm;
    border-left: 5px solid #283593;
    page-break-after: avoid;
    line-height: 1.5;
}}

h3 {{
    font-size: 16pt;
    color: #3949ab;
    margin-top: 1.5cm;
    margin-bottom: 0.8cm;
    page-break-after: avoid;
    line-height: 1.5;
}}

h4 {{
    font-size: 14pt;
    color: #5c6bc0;
    margin-top: 1cm;
    margin-bottom: 0.5cm;
    page-break-after: avoid;
}}

p {{
    margin-bottom: 0.7cm;
    text-indent: 1.2cm;
    orphans: 3;
    widows: 3;
}}

li > p {{
    text-indent: 0;
}}

ul, ol {{
    margin-bottom: 0.6cm;
    padding-left: 1.5cm;
}}

li {{
    margin-bottom: 0.5cm;
    line-height: 2.0;
}}

strong {{
    color: #1a237e;
}}

em {{
    font-style: italic;
}}

blockquote {{
    background-color: #e8eaf6;
    border-left: 5px solid #3f51b5;
    padding: 0.8cm 1cm;
    margin: 1cm 0;
    font-style: italic;
    color: #333;
    page-break-inside: avoid;
}}

blockquote p {{
    text-indent: 0;
    margin-bottom: 0.3cm;
}}

table {{
    width: 100%;
    border-collapse: collapse;
    margin: 1cm 0;
    font-size: 11pt;
    page-break-inside: avoid;
}}

th {{
    background-color: #1a237e;
    color: white;
    padding: 0.35cm 0.5cm;
    text-align: center;
    font-weight: bold;
    border: 1px solid #1a237e;
}}

td {{
    padding: 0.3cm 0.5cm;
    border: 1px solid #ccc;
    vertical-align: top;
    line-height: 1.8;
}}

tr:nth-child(even) {{
    background-color: #f5f5f5;
}}

img {{
    max-width: 75%;
    height: auto;
    display: block;
    margin: 1.2cm auto;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
}}

code {{
    background-color: #f5f5f5;
    padding: 2px 6px;
    border-radius: 3px;
    font-family: 'Courier New', monospace;
    font-size: 10pt;
    color: #c62828;
}}

pre {{
    background-color: #263238;
    color: #eeffff;
    padding: 0.8cm;
    border-radius: 6px;
    overflow-x: auto;
    font-size: 9pt;
    line-height: 1.6;
    page-break-inside: avoid;
}}

pre code {{
    background-color: transparent;
    color: inherit;
    padding: 0;
}}

hr {{
    border: none;
    border-top: 2px solid #e0e0e0;
    margin: 1.5cm 0;
}}

/* Ensure images with captions look good */
img + em, img + br + em {{
    display: block;
    text-align: center;
    font-size: 9pt;
    color: #666;
    margin-top: -0.5cm;
    margin-bottom: 0.8cm;
}}
</style>
</head>
<body>
{full_html_body}
</body>
</html>
"""

# Save the HTML file
html_path = os.path.join(book_dir, "full_book.html")
with open(html_path, 'w', encoding='utf-8') as f:
    f.write(html_doc)

print(f"HTML file saved: {html_path}")
print(f"HTML size: {len(html_doc)} chars")

# Generate PDF using WeasyPrint
from weasyprint import HTML

print("Generating PDF with WeasyPrint...")
pdf_path = os.path.join(book_dir, "physics_textbook_final.pdf")
HTML(filename=html_path).write_pdf(pdf_path)
print(f"PDF generated: {pdf_path}")

# Check page count
import subprocess
result = subprocess.run(['pdfinfo', pdf_path], capture_output=True, text=True)
for line in result.stdout.split('\n'):
    if 'Pages' in line or 'File size' in line:
        print(line.strip())
