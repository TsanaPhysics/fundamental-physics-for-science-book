#!/usr/bin/env python3
import os
import re

# Paths
MD_DIR = "src/md"
DATA_DIR = "src/data"

def process_markdown(file_path, chapter_num):
    with open(file_path, 'r', encoding='utf-8') as f:
        content = f.read()

    chapter_title_match = re.search(r'^#\s+บทที่\s+\d+\s*[:：]\s*(.+)$', content, re.MULTILINE)
    if not chapter_title_match:
        # English or Chinese format: e.g. # Chapter 1: Biophysics... or # 第 1 章: ...
        chapter_title_match = re.search(r'^#\s+(?:Chapter|第\s*\d+\s*章)\s*\d*\s*[:：]\s*(.+)$', content, re.MULTILINE | re.IGNORECASE)
    
    chapter_title = chapter_title_match.group(1).strip() if chapter_title_match else f"Chapter {chapter_num}"

    topics = []
    
    # Split content by ## Sections
    sections = re.split(r'\n##\s+(?=[0-9]+\.[0-9]+|แผนบริหารการสอน|Lecture Outline|Teaching Plan|教学大纲)', content)
    
    for i, section in enumerate(sections):
        if not section.strip():
            continue
            
        if i == 0:
            continue
            
        lines = section.strip().split('\n')
        header_line = lines[0].strip()
        
        # Check if it's a numbered topic
        if re.match(r'^[0-9]+\.[0-9]+', header_line):
            title_match = re.match(r'^[0-9]+\.[0-9]+\s+(.+)$', header_line)
            topic_title = title_match.group(1).strip() if title_match else header_line
            
            body = '\n'.join(lines[1:])
            
            # Extract Advanced Examples
            examples = []
            example_blocks = re.findall(r'###?\s*\d*\.?\s*(?:ตัวอย่างการคำนวณแบบละเอียด|Detailed Calculation Example|详细计算示例).*?\n(.*?)(?=\n###|\n##|\Z)', body, re.DOTALL | re.IGNORECASE)
            for ex in example_blocks:
                examples.append(ex.strip())
            
            # Extract PBL / Exercises
            exercises = []
            exercise_blocks = re.findall(r'###?\s*\d*\.?\s*(?:โจทย์ท้าทายแบบ PBL|โจทย์ท้าทายที่|PBL Challenge Exercises|PBL挑战题).*?\n(.*?)(?=\n###|\n##|\Z)', body, re.DOTALL | re.IGNORECASE)
            for ex in exercise_blocks:
                exercises.append(ex.strip())
            
            # Remove from body
            desc_body = re.sub(r'###?\s*\d*\.?\s*(?:ตัวอย่างการคำนวณแบบละเอียด|Detailed Calculation Example|详细计算示例).*?(?=\n###|\n##|\Z)', '', body, flags=re.DOTALL | re.IGNORECASE)
            desc_body = re.sub(r'###?\s*\d*\.?\s*(?:โจทย์ท้าทาย|PBL Challenge|PBL挑战).*?(?=\n###|\n##|\Z)', '', desc_body, flags=re.DOTALL | re.IGNORECASE)
            desc_body = re.sub(r'###?\s*(?:ส่วนเสริมจากการวิเคราะห์ของ AI|AI Analysis|AI分析).*?(?=\n###|\n##|\Z)', '', desc_body, flags=re.DOTALL | re.IGNORECASE)
            
            # Formats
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
            
    return chapter_title, topics

def escape_php_string(s):
    s = s.replace('\\', '\\\\')
    s = s.replace("'", "\\'")
    s = re.sub(r'\n{3,}', '\n\n', s)
    return s

def generate_php_file(chapter_num, topics, lang_dir):
    target_dir = os.path.join(DATA_DIR, lang_dir) if lang_dir else DATA_DIR
    if not os.path.exists(target_dir):
        os.makedirs(target_dir)
        
    php_path = os.path.join(target_dir, f"chapter_{chapter_num:02d}_topics.php")
    
    with open(php_path, 'w', encoding='utf-8') as f:
        f.write("<?php\n\n")
        f.write(f"// Auto-generated from Markdown\n")
        f.write(f"$chapter_{chapter_num:02d}_topics = [\n")
        
        for topic in topics:
            f.write("    [\n")
            if 'chapter_title' in topic:
                f.write(f"        'chapter_title' => '{escape_php_string(topic['chapter_title'])}',\n")
            f.write(f"        'title' => '{escape_php_string(topic['title'])}',\n")
            f.write(f"        'description' => '{escape_php_string(topic['description'])}',\n")
            f.write(f"        'summary_table' => '',\n")
            
            f.write(f"        'examples' => [\n")
            for ex in topic['examples']:
                f.write(f"            '{escape_php_string(ex)}',\n")
            if not topic['examples']:
                f.write("            'เนื้อหาเชิงคำนวณขั้นสูงจะนำเสนอในชั้นเรียน'\n")
            f.write(f"        ],\n")
            
            f.write(f"        'exercises' => [\n")
            for ex in topic['exercises']:
                f.write(f"            '{escape_php_string(ex)}',\n")
            if not topic['exercises']:
                f.write("            'โจทย์ปัญหาท้าทาย PBL เพิ่มเติมมีอยู่ในระบบ E-learning'\n")
            f.write(f"        ]\n")
            
            f.write("    ],\n")
            
        f.write("];\n")
        
    print(f"Generated {php_path}")

def main():
    languages = [
        {"dir": "", "code": "th"},      # Default (Thai) in src/md/
        {"dir": "en", "code": "en"},    # English in src/md/en/
        {"dir": "zh", "code": "zh"}     # Chinese in src/md/zh/
    ]
    
    for lang in languages:
        lang_md_dir = os.path.join(MD_DIR, lang["dir"]) if lang["dir"] else MD_DIR
        lang_data_dir = lang["dir"] if lang["dir"] else "th"
        
        print(f"\n--- Processing Language: {lang['code'].upper()} ---")
        
        for i in range(1, 13):
            md_file = os.path.join(lang_md_dir, f"chapter_{i:02d}.md")
            if os.path.exists(md_file):
                chap_title, topics = process_markdown(md_file, i)
                generate_php_file(i, topics, lang_data_dir)
                
                # Also for default th, duplicate to root src/data/ for compatibility
                if lang["code"] == "th":
                    generate_php_file(i, topics, "")
            else:
                if lang["code"] == "th":
                    print(f"Warning: Default Thai file '{md_file}' not found.")

if __name__ == "__main__":
    main()
