#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
Sync web database (PHP arrays in src/data/) directly from the combined full_book_v2.md file.
"""
import os
import re

BASE_DIR = "/Applications/XAMPP/xamppfiles/htdocs/new_book2026/fundamental_physics_handout"
MD_FILE = os.path.join(BASE_DIR, "src", "md", "full_book_v2.md")
DATA_DIR = os.path.join(BASE_DIR, "src", "data")

def escape_php_string(s):
    # Escape single quotes and backslashes
    s = s.replace('\\', '\\\\')
    s = s.replace("'", "\\'")
    # Remove excessive newlines
    s = re.sub(r'\n{3,}', '\n\n', s)
    return s

def process_chapter_content(chapter_num, raw_content):
    lines = raw_content.strip().split('\n')
    if not lines:
        return []
    
    chapter_title = lines[0].strip()
    chapter_body = '\n'.join(lines[1:])
    
    topics = []
    
    # Split content by ## Sections (e.g. ## 1.1, ## 1.2)
    # Using lookahead to split only at section numbers like 1.1, 1.2, 10.1, etc.
    sections = re.split(r'\n##\s+(?=[0-9]+\.[0-9]+)', chapter_body)
    
    for i, section in enumerate(sections):
        if not section.strip():
            continue
            
        # First section is before "## 1.1" (e.g. introduction text and image)
        if i == 0:
            continue
            
        sec_lines = section.strip().split('\n')
        header_line = sec_lines[0].strip()
        
        # Check if it's a numbered topic
        if re.match(r'^[0-9]+\.[0-9]+', header_line):
            title_match = re.match(r'^[0-9]+\.[0-9]+\s+(.+)$', header_line)
            topic_title = title_match.group(1).strip() if title_match else header_line
            
            body = '\n'.join(sec_lines[1:])
            
            # Extract Advanced Examples
            examples = []
            example_blocks = re.findall(r'###?\s*\d*\.?\s*ตัวอย่างการคำนวณแบบละเอียด.*?\n(.*?)(?=\n###|\n##|\Z)', body, re.DOTALL | re.IGNORECASE)
            for ex in example_blocks:
                examples.append(ex.strip())
            
            # Extract PBL / Exercises
            exercises = []
            exercise_blocks = re.findall(r'###?\s*\d*\.?\s*โจทย์ท้าทายแบบ PBL.*?\n(.*?)(?=\n###|\n##|\Z)', body, re.DOTALL | re.IGNORECASE)
            if not exercise_blocks:
                exercise_blocks = re.findall(r'###\s*โจทย์ท้าทายที่.*?\n(.*?)(?=\n###|\n##|\Z)', body, re.DOTALL | re.IGNORECASE)
            for ex in exercise_blocks:
                exercises.append(ex.strip())
            
            # Clean description body
            desc_body = re.sub(r'###?\s*\d*\.?\s*ตัวอย่างการคำนวณแบบละเอียด.*?(?=\n###|\n##|\Z)', '', body, flags=re.DOTALL | re.IGNORECASE)
            desc_body = re.sub(r'###?\s*\d*\.?\s*โจทย์ท้าทาย.*?(?=\n###|\n##|\Z)', '', desc_body, flags=re.DOTALL | re.IGNORECASE)
            desc_body = re.sub(r'###?\s*ส่วนเสริมจากการวิเคราะห์ของ AI.*?(?=\n###|\n##|\Z)', '', desc_body, flags=re.DOTALL | re.IGNORECASE)
            
            # Convert markdown to simple HTML tags
            desc_body = re.sub(r'\*\*(.*?)\*\*', r'<b>\1</b>', desc_body)
            desc_body = re.sub(r'`(.*?)`', r'<code>\1</code>', desc_body)
            desc_body = desc_body.strip()
            
            topic = {
                'title': topic_title,
                'description': desc_body,
                'examples': examples,
                'exercises': exercises
            }
            if len(topics) == 0:
                topic['chapter_title'] = chapter_title
                
            topics.append(topic)
            
    return topics

def main():
    if not os.path.exists(MD_FILE):
        print(f"Error: {MD_FILE} not found.")
        return
        
    with open(MD_FILE, 'r', encoding='utf-8') as f:
        content = f.read()
        
    # Split by Chapter headings: "# บทที่ 1: ..."
    parts = re.split(r'\n#\s+บทที่\s+(\d+):\s*', content)
    
    if len(parts) == 1:
        # Fallback if first chapter doesn't have a preceding newline
        parts = re.split(r'^#\s+บทที่\s+(\d+):\s*', content, flags=re.MULTILINE)
        
    num_chapters = len(parts) // 2
    print(f"Found {num_chapters} chapters to sync in full_book_v2.md")
    
    if not os.path.exists(DATA_DIR):
        os.makedirs(DATA_DIR)
        
    for i in range(1, len(parts), 2):
        chap_num = int(parts[i])
        chap_body = parts[i+1]
        
        topics = process_chapter_content(chap_num, chap_body)
        print(f"Chapter {chap_num:02d}: Extracted {len(topics)} topics")
        
        php_path = os.path.join(DATA_DIR, f"chapter_{chap_num:02d}_topics.php")
        with open(php_path, 'w', encoding='utf-8') as f_out:
            f_out.write("<?php\n\n")
            f_out.write(f"// Auto-generated from full_book_v2.md\n")
            f_out.write(f"$chapter_{chap_num:02d}_topics = [\n")
            
            for topic in topics:
                f_out.write("    [\n")
                if 'chapter_title' in topic:
                    f_out.write(f"        'chapter_title' => '{escape_php_string(topic['chapter_title'])}',\n")
                f_out.write(f"        'title' => '{escape_php_string(topic['title'])}',\n")
                f_out.write(f"        'description' => '{escape_php_string(topic['description'])}',\n")
                f_out.write(f"        'summary_table' => '',\n")
                
                f_out.write(f"        'examples' => [\n")
                for ex in topic['examples']:
                    f_out.write(f"            '{escape_php_string(ex)}',\n")
                if not topic['examples']:
                    f_out.write("            'เนื้อหาเชิงคำนวณขั้นสูงจะนำเสนอในชั้นเรียน'\n")
                f_out.write(f"        ],\n")
                
                f_out.write(f"        'exercises' => [\n")
                for ex in topic['exercises']:
                    f_out.write(f"            '{escape_php_string(ex)}',\n")
                if not topic['exercises']:
                    f_out.write("            'โจทย์ปัญหาท้าทาย PBL เพิ่มเติมมีอยู่ในระบบ E-learning'\n")
                f_out.write(f"        ]\n")
                
                f_out.write("    ],\n")
                
            f_out.write("];\n")
        print(f"Successfully generated: {php_path}")
    print("Database sync from full_book_v2.md completed!")

if __name__ == "__main__":
    main()
