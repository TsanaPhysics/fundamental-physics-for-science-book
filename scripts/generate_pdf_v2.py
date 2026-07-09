#!/usr/bin/env python3
"""
Generate a textbook-style PDF from Markdown chapter files.
Version 2: Updated with new technology images and improved layout.
Uses WeasyPrint for high-quality PDF generation.
"""

# Monkeypatch ctypes.util.find_library for Apple Silicon Mac Homebrew support
import ctypes.util
import os

_orig_find_library = ctypes.util.find_library

def _new_find_library(name):
    mapping = {
        'gobject-2.0': '/opt/homebrew/lib/libgobject-2.0.dylib',
        'glib-2.0': '/opt/homebrew/lib/libglib-2.0.dylib',
        'harfbuzz': '/opt/homebrew/lib/libharfbuzz.0.dylib',
        'fontconfig': '/opt/homebrew/lib/libfontconfig.1.dylib',
        'pango-1.0': '/opt/homebrew/lib/libpango-1.0.dylib',
        'pangoft2-1.0': '/opt/homebrew/lib/libpangoft2-1.0.dylib',
        'pangocairo-1.0': '/opt/homebrew/lib/libpangocairo-1.0.dylib',
        'cairo': '/opt/homebrew/lib/libcairo.dylib',
        'cairo-gobject': '/opt/homebrew/lib/libcairo-gobject.dylib',
        'gdk_pixbuf-2.0': '/opt/homebrew/lib/libgdk_pixbuf-2.0.dylib',
        'ffi': '/opt/homebrew/lib/libffi.dylib',
    }
    if name in mapping:
        path = mapping[name]
        if os.path.exists(path):
            return path
    for libname in [name, name.replace('_', '-'), name.replace('-', '_')]:
        path = f"/opt/homebrew/lib/lib{libname}.dylib"
        if os.path.exists(path):
            return path
    return _orig_find_library(name)

ctypes.util.find_library = _new_find_library

import markdown
import re

SCRIPT_DIR = os.path.dirname(os.path.abspath(__file__))
book_dir = os.path.join(SCRIPT_DIR, '..')
md_dir = os.path.join(book_dir, 'src', 'md')
img_dir = os.path.join(book_dir, 'assets', 'images')

# Map chapters to their tech images
chapter_tech_images = {
    "chapter_01.md": ["tech_iot_lab.png"],
    "chapter_02.md": ["tech_ai_microscopy.png"],
    "chapter_03.md": ["tech_biosensor.png"],
    "chapter_04.md": ["tech_lab_robot.png"],
    "chapter_05.md": ["tech_flow_cytometry.png"],
    "chapter_06.md": ["tech_microfluidics.png"],
    "chapter_07.md": ["tech_cryo_em.png", "tech_induction_cooktop.png"],
    "chapter_08.md": ["tech_smart_incubator.png"],
    "chapter_09.md": ["tech_digital_twin.png"],
    "chapter_10.md": ["tech_biosensor.png", "tech_electrostatic_precipitator.png"],
    "chapter_11.md": ["tech_optical_tweezers.png"],
    "chapter_12.md": ["tech_radiation_ai.png", "tech_food_safety_iot.png"],
}

# Captions for tech images
tech_image_captions = {
    "tech_iot_lab.png": "ภาพประกอบ: ระบบเซ็นเซอร์ IoT ในห้องปฏิบัติการจุลชีววิทยาและสิ่งแวดล้อม",
    "tech_ai_microscopy.png": "ภาพประกอบ: ระบบกล้องจุลทรรศน์อัจฉริยะที่ใช้ AI ในการจำแนกประเภทจุลินทรีย์",
    "tech_biosensor.png": "ภาพประกอบ: เทคโนโลยีไบโอเซนเซอร์สำหรับการตรวจวัดมลพิษทางชีวภาพและสารปนเปื้อนในอาหาร",
    "tech_lab_robot.png": "ภาพประกอบ: หุ่นยนต์อัตโนมัติในห้องปฏิบัติการเพื่อการควบคุมคุณภาพอาหารและสิ่งแวดล้อม",
    "tech_flow_cytometry.png": "ภาพประกอบ: เทคโนโลยีโฟลว์ไซโตเมทรีเพื่อการวิเคราะห์และนับจำนวนเซลล์จุลินทรีย์",
    "tech_microfluidics.png": "ภาพประกอบ: อุปกรณ์ไมโครฟลูอิดิกส์ในการจำลองพฤติกรรมการเคลื่อนที่ของจุลินทรีย์ระดับชิป",
    "tech_cryo_em.png": "ภาพประกอบ: กล้องจุลทรรศน์อิเล็กตรอนแบบแช่แข็งเพื่อศึกษาโครงสร้างระดับอะตอมของโปรตีนและอาหาร",
    "tech_smart_incubator.png": "ภาพประกอบ: ตู้อบจุลินทรีย์อัจฉริยะระบบควบคุมอุณหภูมิและความชื้นแม่นยำสูง",
    "tech_digital_twin.png": "ภาพประกอบ: การจำลองฝาแฝดดิจิทัลสำหรับการประเมินสภาพแวดล้อมทางกายภาพและพลังงานความร้อน",
    "tech_optical_tweezers.png": "ภาพประกอบ: คีมคีบเชิงแสงเทคโนโลยีการเคลื่อนย้ายเซลล์เดี่ยวด้วยลำแสงเลเซอร์กำลังสูง",
    "tech_radiation_ai.png": "ภาพประกอบ: ระบบปัญญาประดิษฐ์วิเคราะห์ปริมาณรังสีความปลอดภัยในการประมวลผลสิ่งแวดล้อมและอาหาร",
    "tech_food_safety_iot.png": "ภาพประกอบ: เทคโนโลยี IoT และเซ็นเซอร์ในการตรวจติดตามความปลอดภัยของอาหารเชิงห่วงโซ่อุปทาน",
    "tech_electrostatic_precipitator.png": "ภาพประกอบ: เครื่องแยกฝุ่นไอเสียด้วยไฟฟ้าสถิต (ESP) ในงานวิศวกรรมสิ่งแวดล้อมเพื่อควบคุมคุณภาพอากาศ",
    "tech_induction_cooktop.png": "ภาพประกอบ: กลไกการถ่ายโอนความร้อนผ่านการเหนี่ยวนำแม่เหล็กไฟฟ้าของเตาเหนี่ยวนำอัจฉริยะ (Induction Cooktop)"
}

# Chapter main images
chapter_main_images = {
    f"chapter_{i:02d}.md": f"ch{i:02d}.png" for i in range(1, 13)
}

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
        <div class="cover-subtitle">เอกสารคำสอน (Teaching Document)</div>
        <div class="cover-title">ฟิสิกส์พื้นฐานและปัญญาประดิษฐ์</div>
        <div class="cover-english">Fundamental Physics and Artificial Intelligence</div>
        <div class="cover-line"></div>
        <div class="cover-tagline">สำหรับนักศึกษาสาขาวิชาจุลชีววิทยา สาขาวิชาวิทยาศาสตร์สิ่งแวดล้อม และสาขาวิชาคหกรรมศาสตร์</div>
        <div class="cover-desc">
            คณะวิทยาศาสตร์และเทคโนโลยี มหาวิทยาลัยราชภัฏรำไพพรรณี
        </div>
        <div class="cover-edition">ชีวะ ทัศนา</div>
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
            <div class="toc-item"><span class="toc-label">บทนำ: ฟิสิกส์กับจุลชีววิทยาในยุคดิจิทัล</span></div>
        </div>
        <div class="toc-section">
            <div class="toc-chapter">บทที่ 1</div>
            <div class="toc-item"><span class="toc-label">การวัดและระบบหน่วย: จากห้องปฏิบัติการสู่ IoT</span></div>
        </div>
        <div class="toc-section">
            <div class="toc-chapter">บทที่ 2</div>
            <div class="toc-item"><span class="toc-label">เวกเตอร์: คณิตศาสตร์สำหรับการวิเคราะห์ทางชีวภาพ</span></div>
        </div>
        <div class="toc-section">
            <div class="toc-chapter">บทที่ 3</div>
            <div class="toc-item"><span class="toc-label">การเคลื่อนที่ของวัตถุ: จากอนุภาคสู่จุลินทรีย์</span></div>
        </div>
        <div class="toc-section">
            <div class="toc-chapter">บทที่ 4</div>
            <div class="toc-item"><span class="toc-label">กฎการเคลื่อนที่ของนิวตัน: แรงในระดับจุลภาค</span></div>
        </div>
        <div class="toc-section">
            <div class="toc-chapter">บทที่ 5</div>
            <div class="toc-item"><span class="toc-label">โมเมนตัมและการดล: การชนในระดับเซลล์</span></div>
        </div>
        <div class="toc-section">
            <div class="toc-chapter">บทที่ 6</div>
            <div class="toc-item"><span class="toc-label">สมดุลกล: สมดุลในระบบชีวภาพ</span></div>
        </div>
        <div class="toc-section">
            <div class="toc-chapter">บทที่ 7</div>
            <div class="toc-item"><span class="toc-label">งานและพลังงาน: พลังงานในระบบจุลินทรีย์</span></div>
        </div>
        <div class="toc-section">
            <div class="toc-chapter">บทที่ 8</div>
            <div class="toc-item"><span class="toc-label">กำลังและเครื่องกลอย่างง่าย: เครื่องมือในห้องปฏิบัติการ</span></div>
        </div>
        <div class="toc-section">
            <div class="toc-chapter">บทที่ 9</div>
            <div class="toc-item"><span class="toc-label">ความร้อนและอุณหพลศาสตร์: การควบคุมอุณหภูมิในจุลชีววิทยา</span></div>
        </div>
        <div class="toc-section">
            <div class="toc-chapter">บทที่ 10</div>
            <div class="toc-item"><span class="toc-label">ไฟฟ้าสถิตและไฟฟ้ากระแส: ไบโอเซนเซอร์และ IoT</span></div>
        </div>
        <div class="toc-section">
            <div class="toc-chapter">บทที่ 11</div>
            <div class="toc-item"><span class="toc-label">ทัศนศาสตร์: จากกล้องจุลทรรศน์สู่ AI Vision</span></div>
        </div>
        <div class="toc-section">
            <div class="toc-chapter">บทที่ 12</div>
            <div class="toc-item"><span class="toc-label">ฟิสิกส์นิวเคลียร์และกัมมันตภาพรังสี: การฆ่าเชื้อและการวินิจฉัย</span></div>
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
    filepath = os.path.join(md_dir, ch_file)
    if os.path.exists(filepath):
        with open(filepath, 'r', encoding='utf-8') as f:
            md_text = f.read()
        
        # Fix image paths to absolute
        md_text = md_text.replace("./images/", img_dir + "/")
        md_text = md_text.replace("](images/", "](" + img_dir + "/")
        
        # Custom H1 Chapter Header Replacer
        def header_repl(m):
            ch_num = m.group(1)
            rest = m.group(2)
            eng_match = re.search(r'\((.*?)\)', rest)
            thai_title = rest
            eng_title = ""
            if eng_match:
                eng_title = eng_match.group(1)
                thai_title = rest.replace(f"({eng_title})", "").strip()
            
            return f'''<div class="chapter-header-container">
                <div class="chapter-bg"></div>
                <div class="chapter-num">{ch_num}</div>
                <div class="chapter-text">
                    <div class="chapter-thai">{thai_title}</div>
                    <div class="chapter-eng">{eng_title}</div>
                </div>
            </div>'''
            
        md_text = re.sub(r'^# บทที่ (\d+):\s*(.*)', header_repl, md_text, flags=re.MULTILINE)
        
        # Parse and wrap ExampleBox and NoteBox
        parts = re.split(r'^(##\s+.*)', md_text, flags=re.MULTILINE)
        new_md = parts[0] if parts else ""
        for i in range(1, len(parts), 2):
            header = parts[i]
            body = parts[i+1] if i+1 < len(parts) else ""
            if "ตัวอย่าง" in header:
                new_md += f'\n<div class="example-box" markdown="1">\n\n{header}\n{body}\n</div>\n\n'
            elif "โจทย์ท้าทาย" in header:
                sub_parts = re.split(r'^(###\s+.*โจทย์ท้าทาย.*)', body, flags=re.MULTILINE)
                new_md += f'\n{header}\n{sub_parts[0]}\n'
                for j in range(1, len(sub_parts), 2):
                    sub_header = sub_parts[j]
                    sub_body = sub_parts[j+1] if j+1 < len(sub_parts) else ""
                    new_md += f'\n<div class="note-box" markdown="1">\n\n{sub_header}\n{sub_body}\n</div>\n\n'
            else:
                new_md += header + body
        md_text = new_md

        
        # Wrap inline math
        md_text = re.sub(r'(?<!\$)\$([^$]+)\$(?!\$)', r'<span class="math">$\1$</span>', md_text)
        # Wrap display math
        md_text = re.sub(r'\$\$([^$]+)\$\$', r'<div class="math-display">$$\1$$</div>', md_text)
        
        # Convert to HTML

        # Ensure we use markdown="1" so elements inside divs are parsed
        html_content = markdown.markdown(md_text, extensions=md_extensions + ['md_in_html'])
        
        # Add page break before each section
        full_html_body += '<div class="page-break"></div>\n'
        
        # For chapter files, add the main chapter image at the top
        if ch_file in chapter_main_images:
            img_name = chapter_main_images[ch_file]
            img_path = os.path.join(img_dir, img_name)
            if os.path.exists(img_path):
                full_html_body += f'<div class="chapter-image-container"><img src="{img_path}" class="chapter-image" alt="ภาพประกอบบท"></div>\n'
        
        full_html_body += f'<div class="chapter">\n{html_content}\n</div>\n'
        
        # Add tech images at the end of each chapter
        if ch_file in chapter_tech_images:
            for tech_img in chapter_tech_images[ch_file]:
                tech_img_path = os.path.join(img_dir, tech_img)
                if os.path.exists(tech_img_path):
                    caption = tech_image_captions.get(tech_img, "ภาพประกอบ: เทคโนโลยีสมัยใหม่")
                    full_html_body += f'<div class="tech-image-container"><img src="{tech_img_path}" class="tech-image" alt="เทคโนโลยีสมัยใหม่"><p class="tech-caption">{caption}</p></div>\n'

# Create back cover page
back_cover_html = """
<div class="page-break"></div>
<div class="back-cover-page">
</div>
"""
full_html_body += back_cover_html

# Create the full HTML document with CSS styling
html_doc = f"""<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<style>
:root {{
    --navy-blue: #1A237E;
    --crimson-red: #D32F2F;
    --gold-box: #FFD700;
    --sky-blue: #81D4FA;
    --deep-orange: #FF8C00;
}}

@page {{
    size: A4;
    margin: 25mm 20mm 25mm 25mm;
    @top-center {{
        content: "เอกสารคำสอน รายวิชาฟิสิกส์พื้นฐาน";
        font-size: 9pt;
        color: #888;
        font-family: 'Sarabun', 'Noto Sans Thai', sans-serif;
    }}
    @bottom-center {{
        content: counter(page);
        font-size: 10pt;
        color: #1A237E;
    }}
}}

@page :first {{
    margin: 0;
    @top-center {{ content: none; }}
    @bottom-center {{ content: none; }}
}}

@page back_cover_page {{
    margin: 0;
    @top-center {{ content: none; }}
    @bottom-center {{ content: none; }}
}}

body {{
    font-family: 'Sarabun', 'Noto Sans Thai', 'TH Sarabun New', sans-serif;
    font-size: 13pt;
    line-height: 1.7;
    color: #2C3E50;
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
    background-image: url('file://{os.path.join(img_dir, "cover.png")}');
    background-size: cover;
    background-position: center;
    color: white;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    padding: 2cm;
}}

/* ===== BACK COVER PAGE ===== */
.back-cover-page {{
    page: back_cover_page;
    page-break-before: always;
    width: 100%;
    height: 100%;
    position: relative;
    background-image: url('file://{os.path.join(img_dir, "cover_back.png")}');
    background-size: cover;
    background-position: center;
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
    height: 1.2cm;
    background: linear-gradient(90deg, #00e676, #69f0ae, #00e676);
}}

.cover-decoration-bottom {{
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 1.2cm;
    background: linear-gradient(90deg, #00e676, #69f0ae, #00e676);
}}

.cover-content {{
    margin-top: 3cm;
}}

.cover-subtitle {{
    font-size: 13pt;
    letter-spacing: 4px;
    margin-bottom: 1.5cm;
    opacity: 0.9;
    text-transform: uppercase;
}}

.cover-title {{
    font-size: 36pt;
    font-weight: bold;
    line-height: 1.3;
    margin-bottom: 0.8cm;
    text-shadow: 2px 2px 6px rgba(0,0,0,0.4);
}}

.cover-english {{
    font-size: 16pt;
    font-style: italic;
    opacity: 0.85;
    margin-bottom: 1.5cm;
}}

.cover-line {{
    width: 50%;
    height: 3px;
    background: linear-gradient(90deg, transparent, #69f0ae, transparent);
    margin: 0 auto 1.5cm auto;
}}

.cover-tagline {{
    font-size: 15pt;
    font-weight: bold;
    color: #69f0ae;
    margin-bottom: 1cm;
    letter-spacing: 2px;
}}

.cover-desc {{
    font-size: 12pt;
    line-height: 1.8;
    opacity: 0.9;
}}

.cover-edition {{
    font-size: 13pt;
    margin-top: 2cm;
    opacity: 0.8;
    border: 1px solid rgba(255,255,255,0.3);
    display: inline-block;
    padding: 0.3cm 1cm;
    border-radius: 5px;
}}

/* ===== TABLE OF CONTENTS ===== */
.toc-page {{
    page-break-after: always;
    padding-top: 1cm;
}}

.toc-title {{
    font-size: 24pt;
    color: #0d47a1;
    text-align: center;
    margin-bottom: 1.5cm;
    border-bottom: 3px solid #0d47a1;
    padding-bottom: 0.5cm;
}}

.toc-section {{
    margin-bottom: 0.6cm;
    padding-bottom: 0.3cm;
    border-bottom: 1px dotted #ccc;
}}

.toc-chapter {{
    font-size: 10pt;
    color: #666;
    margin-bottom: 0.1cm;
}}

.toc-item {{
    font-size: 12pt;
    color: #0d47a1;
    font-weight: bold;
}}

/* ===== CHAPTER IMAGE ===== */
.chapter-image-container {{
    text-align: center;
    margin: 1cm 0;
}}

.chapter-image {{
    max-width: 70%;
    height: auto;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}}

.tech-image-container {{
    text-align: center;
    margin: 1.5cm 0;
    page-break-inside: avoid;
}}

.tech-image {{
    max-width: 65%;
    height: auto;
    border-radius: 10px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.15);
    border: 2px solid #e3f2fd;
}}

.tech-caption {{
    font-size: 10pt;
    color: #666;
    font-style: italic;
    margin-top: 0.3cm;
    text-indent: 0;
}}

/* ===== CHAPTER CONTENT ===== */
.chapter {{
    page-break-after: always;
}}

.chapter-header-container {{
    position: relative;
    height: 6cm;
    margin-bottom: 2.5cm;
    margin-top: -2.5cm;
    page-break-after: avoid;
}}

.chapter-bg {{
    position: absolute;
    top: 0; left: -25mm; right: -45mm;
    height: 5cm;
    background-color: var(--navy-blue);
    z-index: -1;
}}

.chapter-num {{
    position: absolute;
    top: 1.5cm;
    left: 1cm;
    background-color: white;
    color: var(--navy-blue);
    font-size: 70pt;
    font-weight: bold;
    padding: 0.2cm 0.5cm;
    border-radius: 15px;
    line-height: 1;
    box-shadow: 2px 4px 10px rgba(0,0,0,0.3);
}}

.chapter-text {{
    position: absolute;
    top: 2cm;
    left: 5.5cm;
    right: 0;
    color: white;
}}

.chapter-thai {{
    font-size: 24pt;
    font-weight: bold;
    margin-bottom: 0.2cm;
    line-height: 1.2;
}}

.chapter-eng {{
    font-size: 16pt;
    font-style: italic;
    color: var(--sky-blue);
}}

h1 {{
    font-size: 26pt;
    color: var(--navy-blue);
    text-align: center;
    margin-top: 2cm;
    margin-bottom: 1.5cm;
    padding-bottom: 0.5cm;
    border-bottom: 3px solid var(--navy-blue);
    page-break-after: avoid;
    line-height: 1.5;
}}

h2 {{
    font-size: 19pt;
    color: var(--navy-blue);
    margin-top: 1.8cm;
    margin-bottom: 0.8cm;
    padding-left: 0.4cm;
    border-left: 5px solid var(--navy-blue);
    page-break-after: avoid;
    line-height: 1.5;
}}

h3 {{
    font-size: 16pt;
    color: #1976d2;
    margin-top: 1.3cm;
    margin-bottom: 0.6cm;
    page-break-after: avoid;
    line-height: 1.5;
}}

h4 {{
    font-size: 14pt;
    color: var(--navy-blue);
    margin-top: 1cm;
    margin-bottom: 0.5cm;
    page-break-after: avoid;
}}

/* Custom Boxes */
.example-box {{
    background-color: #F8F9FA;
    border-left: 6px solid var(--navy-blue);
    padding: 15px 25px;
    margin: 1.2cm 0;
    border-radius: 6px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    page-break-inside: avoid;
}}

.example-box h2 {{
    color: var(--navy-blue);
    background-color: transparent;
    margin: 0 0 10px 0;
    padding: 0;
    font-size: 15pt;
    border-left: none;
    border-bottom: 2px solid rgba(26,35,126,0.15);
    padding-bottom: 8px;
    line-height: 1.3;
}}

.note-box {{
    background-color: #F1F8FF;
    border-left: 6px solid #0288D1;
    padding: 15px 25px;
    margin: 1cm 0;
    border-radius: 6px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    page-break-inside: avoid;
}}

.note-box h3 {{
    color: #0288D1;
    font-size: 15pt;
    margin-top: 0;
    margin-bottom: 0.4cm;
    border-bottom: 2px solid rgba(2,136,209,0.15);
    padding-bottom: 0.2cm;
}}

p {{
    margin-bottom: 0.6cm;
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
    margin-bottom: 0.4cm;
    line-height: 2.0;
}}

strong {{
    color: #0d47a1;
}}

em {{
    font-style: italic;
}}

blockquote {{
    background-color: #e3f2fd;
    border-left: 5px solid #1976d2;
    padding: 0.7cm 1cm;
    margin: 0.8cm 0;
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
    margin: 0.8cm 0;
    font-size: 11pt;
    page-break-inside: avoid;
}}

th {{
    background-color: #0d47a1;
    color: white;
    padding: 0.3cm 0.4cm;
    text-align: center;
    font-weight: bold;
    border: 1px solid #0d47a1;
}}

td {{
    padding: 0.25cm 0.4cm;
    border: 1px solid #ccc;
    vertical-align: top;
    line-height: 1.7;
}}

tr:nth-child(even) {{
    background-color: #f5f5f5;
}}

img {{
    max-width: 70%;
    height: auto;
    display: block;
    margin: 1cm auto;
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
    padding: 0.7cm;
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
    margin: 1.2cm 0;
}}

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
html_path = os.path.join(book_dir, "full_book_v2.html")
with open(html_path, 'w', encoding='utf-8') as f:
    f.write(html_doc)

print(f"HTML file saved: {html_path}")
print(f"HTML size: {len(html_doc):,} chars")

# Generate PDF using WeasyPrint
from weasyprint import HTML

print("Generating PDF with WeasyPrint (this may take a few minutes)...")
pdf_path = os.path.join(book_dir, "physics_textbook_v2.pdf")
HTML(filename=html_path).write_pdf(pdf_path)
print(f"PDF generated: {pdf_path}")

# Check page count
try:
    import subprocess
    result = subprocess.run(['pdfinfo', pdf_path], capture_output=True, text=True)
    for line in result.stdout.split('\n'):
        if 'Pages' in line or 'File size' in line or 'Page size' in line:
            print(line.strip())
except Exception as e:
    print(f"Warning: Could not check PDF page count using pdfinfo: {e}")

# Also check file size
file_size = os.path.getsize(pdf_path)
print(f"File size: {file_size / (1024*1024):.1f} MB")
