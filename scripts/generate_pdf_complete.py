#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
Generate a textbook-style PDF from full_book_complete.md for students.
Uses WeasyPrint for professional PDF generation with Apple Silicon Mac compatibility.
"""

# Monkeypatch ctypes.util.find_library for Apple Silicon Mac Homebrew support
import ctypes.util
import os
import re
import markdown
import subprocess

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

# Paths
BASE_DIR = "/Applications/XAMPP/xamppfiles/htdocs/new_book2026/fundamental_physics_handout"
MD_FILE = os.path.join(BASE_DIR, "src", "md", "full_book_complete.md")
img_dir = os.path.join(BASE_DIR, "assets", "images")
exports_dir = os.path.join(BASE_DIR, "exports", "pdf")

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
    "tech_induction_cooktop.png": "ภาพประกอบ: เทคโนโลยีเตาแม่เหล็กไฟฟ้าและการเหนี่ยวนำพลังงานความร้อนในคหกรรมศาสตร์",
    "tech_smart_incubator.png": "ภาพประกอบ: ตู้อบจุลินทรีย์อัจฉริยะระบบควบคุมอุณหภูมิและความชื้นแม่นยำสูง",
    "tech_digital_twin.png": "ภาพประกอบ: การจำลองฝาแฝดดิจิทัลสำหรับการประเมินสภาพแวดล้อมทางกายภาพและพลังงานความร้อน",
    "tech_electrostatic_precipitator.png": "ภาพประกอบ: เครื่องตกตะกอนไฟฟ้าสถิตเพื่อดักจับฝุ่นละอองและบำบัดมลพิษทางอากาศ",
    "tech_optical_tweezers.png": "ภาพประกอบ: คีมคีบเชิงแสงเทคโนโลยีการเคลื่อนย้ายเซลล์เดี่ยวด้วยลำแสงเลเซอร์กำลังสูง",
    "tech_radiation_ai.png": "ภาพประกอบ: การควบคุมปริมาณรังสีและการรักษาโดยระบบปัญญาประดิษฐ์",
    "tech_food_safety_iot.png": "ภาพประกอบ: ระบบติดตามอุณหภูมิและความปลอดภัยของอาหารแบบ IoT ตลอดห่วงโซ่อุปทาน"
}

# Chapter main images mapping
chapter_main_images = {
    f"chapter_{i:02d}.md": f"ch{i:02d}.png" for i in range(1, 13)
}

md_extensions = ['tables', 'fenced_code', 'nl2br', 'sane_lists', 'smarty']

def get_chapter_key(heading):
    heading_clean = heading.strip()
    if "คำนำ" in heading_clean:
        return "preface.md"
    elif "บทนำ" in heading_clean:
        return "introduction.md"
    elif "ภาคผนวก" in heading_clean:
        return "appendix.md"
    elif "อภิธานศัพท์" in heading_clean:
        return "glossary.md"
    elif "บรรณานุกรม" in heading_clean:
        return "references.md"
    elif "ดัชนี" in heading_clean:
        return "index.md"
    
    match = re.search(r'บทที่\s+(\d+)', heading_clean)
    if match:
        ch_num = int(match.group(1))
        return f"chapter_{ch_num:02d}.md"
    return None

def main():
    if not os.path.exists(MD_FILE):
        print(f"Error: {MD_FILE} not found.")
        return
        
    print(f"Reading {MD_FILE}...")
    with open(MD_FILE, 'r', encoding='utf-8') as f:
        content = f.read()
        
    # Split content by H1 headings
    parts = re.split(r'\n#\s+(.+)', content)
    if len(parts) == 1:
        parts = re.split(r'^#\s+(.+)', content, flags=re.MULTILINE)
        
    # First part is usually empty metadata, then it alternates (heading, body)
    sections = []
    i = 1 if parts[0].strip() == "" else 0
    
    if i == 0 and len(parts) == 1:
        print("Warning: Could not parse sections using H1. Processing entire document as single body.")
        sections = [("ตำราฟิสิกส์พื้นฐาน", content)]
    else:
        # Parse into (heading, body) pairs
        curr_idx = i
        while curr_idx < len(parts):
            heading = parts[curr_idx]
            body = parts[curr_idx+1] if curr_idx+1 < len(parts) else ""
            sections.append((heading, body))
            curr_idx += 2
            
    print(f"Parsed {len(sections)} sections from complete book markdown.")
    
    # 1. Create cover page HTML
    cover_html = f"""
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
    
    # 2. Generate Table of Contents HTML
    toc_html = """
    <div class="toc-page">
        <h1 class="toc-title">สารบัญ</h1>
        <div class="toc-content">
    """
    for heading, _ in sections:
        key = get_chapter_key(heading)
        if not key:
            continue
            
        clean_heading = heading.strip()
        if "บทที่ " in clean_heading:
            match = re.match(r'บทที่\s+(\d+):\s*(.+)', clean_heading)
            if match:
                ch_num = match.group(1)
                ch_name = match.group(2).strip()
                toc_html += f"""
                <div class="toc-section">
                    <div class="toc-chapter">บทที่ {ch_num}</div>
                    <div class="toc-item"><span class="toc-label">{ch_name}</span></div>
                </div>
                """
        else:
            # Preamble/front/back matter
            name = clean_heading
            if "บทนำ:" in name:
                name = "บทนำ: ฟิสิกส์กับจุลชีววิทยา"
            elif "อภิธานศัพท์" in name:
                name = "อภิธานศัพท์"
            elif "บรรณานุกรม" in name:
                name = "บรรณานุกรม"
            elif "ดัชนี" in name:
                name = "ดัชนี"
            toc_html += f"""
            <div class="toc-section">
                <div class="toc-item"><span class="toc-label">{name}</span></div>
            </div>
            """
            
    toc_html += """
        </div>
    </div>
    """
    
    full_html_body = cover_html + toc_html
    
    # 3. Process each section and convert to HTML
    for heading, body in sections:
        key = get_chapter_key(heading)
        if not key:
            # If it's a sub-section or not recognized, just render with H1
            html_content = markdown.markdown(f"# {heading}\n\n{body}", extensions=md_extensions)
            full_html_body += f'<div class="page-break"></div>\n<div class="chapter">\n{html_content}\n</div>\n'
            continue
            
        # Fix image paths to absolute
        body = body.replace("./images/", img_dir + "/")
        body = body.replace("](images/", "](" + img_dir + "/")
        body = body.replace("./assets/images/", img_dir + "/")
        body = body.replace("](assets/images/", "](" + img_dir + "/")
        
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
            
        # Reconstruct heading with markdown syntax for search
        section_md = f"# {heading}\n\n{body}"
        section_md = re.sub(r'^# บทที่ (\d+):\s*(.*)', header_repl, section_md, flags=re.MULTILINE)
        
        # Parse and wrap ExampleBox and NoteBox
        parts_sub = re.split(r'^(##\s+.*)', section_md, flags=re.MULTILINE)
        new_md = parts_sub[0] if parts_sub else ""
        for k in range(1, len(parts_sub), 2):
            header = parts_sub[k]
            body_sub = parts_sub[k+1] if k+1 < len(parts_sub) else ""
            if "ตัวอย่าง" in header:
                new_md += f'\n<div class="example-box" markdown="1">\n\n{header}\n{body_sub}\n</div>\n\n'
            elif "โจทย์ท้าทาย" in header:
                sub_parts = re.split(r'^(###\s+.*โจทย์ท้าทาย.*)', body_sub, flags=re.MULTILINE)
                new_md += f'\n{header}\n{sub_parts[0]}\n'
                for j in range(1, len(sub_parts), 2):
                    sub_header = sub_parts[j]
                    sub_body = sub_parts[j+1] if j+1 < len(sub_parts) else ""
                    new_md += f'\n<div class="note-box" markdown="1">\n\n{sub_header}\n{sub_body}\n</div>\n\n'
            else:
                new_md += header + body_sub
        section_md = new_md
        
        # Wrap inline math
        section_md = re.sub(r'(?<!\$)\$([^$]+)\$(?!\$)', r'<span class="math">$\1$</span>', section_md)
        # Wrap display math
        section_md = re.sub(r'\$\$([^$]+)\$\$', r'<div class="math-display">$$\1$$</div>', section_md)
        
        # Convert to HTML
        html_content = markdown.markdown(section_md, extensions=md_extensions + ['md_in_html'])
        
        # Add page break before section
        full_html_body += '<div class="page-break"></div>\n'
        
        # Add chapter main image if applicable
        if key in chapter_main_images:
            img_name = chapter_main_images[key]
            img_path = os.path.join(img_dir, img_name)
            if os.path.exists(img_path):
                full_html_body += f'<div class="chapter-image-container"><img src="{img_path}" class="chapter-image" alt="ภาพประกอบบท"></div>\n'
                
        full_html_body += f'<div class="chapter">\n{html_content}\n</div>\n'
        
        # Add tech images at the end of each chapter
        if key in chapter_tech_images:
            for tech_img in chapter_tech_images[key]:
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

    # 4. Create the final HTML document with Stylesheet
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
        content: "เอกสารคำสอน ฟิสิกส์พื้นฐานและปัญญาประดิษฐ์";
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

    if not os.path.exists(exports_dir):
        os.makedirs(exports_dir)
        
    html_path = os.path.join(exports_dir, "physics_textbook_complete.html")
    with open(html_path, 'w', encoding='utf-8') as f:
        f.write(html_doc)
    print(f"HTML generated: {html_path}")
    
    # Generate PDF using WeasyPrint
    print("Generating PDF with WeasyPrint...")
    pdf_path = os.path.join(exports_dir, "physics_textbook_complete.pdf")
    
    from weasyprint import HTML
    HTML(filename=html_path).write_pdf(pdf_path)
    print(f"Successfully generated PDF: {pdf_path}")
    
    # Check page count
    try:
        result = subprocess.run(['pdfinfo', pdf_path], capture_output=True, text=True)
        for line in result.stdout.split('\n'):
            if 'Pages' in line or 'File size' in line or 'Page size' in line:
                print(line.strip())
    except Exception as e:
        print(f"Could not print pdf info: {e}")

if __name__ == "__main__":
    main()
