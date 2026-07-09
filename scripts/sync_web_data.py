import os
import re
import glob

# Paths
MD_DIR = "../src/md"
DATA_DIR = "../src/data"

def process_markdown(file_path, chapter_num):
    with open(file_path, 'r', encoding='utf-8') as f:
        content = f.read()

    # Extract Chapter Title
    chapter_title_match = re.search(r'^#\s+บทที่\s+\d+:\s*(.+)$', content, re.MULTILINE)
    chapter_title = chapter_title_match.group(1).strip() if chapter_title_match else f"บทที่ {chapter_num}"

    topics = []
    
    # Split content by ## Sections (e.g. ## 1.1, ## แผนบริหารการสอน)
    # We will ignore แผนบริหารการสอน and only extract numbered sections like ## 1.1, ## 1.2
    
    # Pattern to match sections starting with ## (not ###)
    sections = re.split(r'\n##\s+(?=[0-9]+\.[0-9]+|แผนบริหารการสอน)', content)
    
    for i, section in enumerate(sections):
        if not section.strip():
            continue
            
        # First section is usually before "## 1.1" (e.g. the chapter title and image)
        if i == 0:
            continue
            
        # Parse the section title
        lines = section.strip().split('\n')
        header_line = lines[0].strip()
        
        # Check if it's a numbered topic like "1.1 ชีวฟิสิกส์:..."
        if re.match(r'^[0-9]+\.[0-9]+', header_line):
            title_match = re.match(r'^[0-9]+\.[0-9]+\s+(.+)$', header_line)
            topic_title = title_match.group(1).strip() if title_match else header_line
            
            # The rest of the section
            body = '\n'.join(lines[1:])
            
            # Extract Advanced Examples (ตัวอย่างการคำนวณ)
            examples = []
            example_blocks = re.findall(r'###?\s*\d*\.?\s*ตัวอย่างการคำนวณแบบละเอียด.*?\n(.*?)(?=\n###|\n##|\Z)', body, re.DOTALL | re.IGNORECASE)
            for ex in example_blocks:
                examples.append(ex.strip())
            
            # Extract PBL / Exercises (โจทย์ท้าทายแบบ PBL)
            exercises = []
            exercise_blocks = re.findall(r'###?\s*\d*\.?\s*โจทย์ท้าทายแบบ PBL.*?\n(.*?)(?=\n###|\n##|\Z)', body, re.DOTALL | re.IGNORECASE)
            # If no blocks found, try finding sub-challenges
            if not exercise_blocks:
                exercise_blocks = re.findall(r'###\s*โจทย์ท้าทายที่.*?\n(.*?)(?=\n###|\n##|\Z)', body, re.DOTALL | re.IGNORECASE)
            
            for ex in exercise_blocks:
                exercises.append(ex.strip())
            
            # Remove the examples and exercises from the main description body to avoid duplication
            desc_body = re.sub(r'###?\s*\d*\.?\s*ตัวอย่างการคำนวณแบบละเอียด.*?(?=\n###|\n##|\Z)', '', body, flags=re.DOTALL | re.IGNORECASE)
            desc_body = re.sub(r'###?\s*\d*\.?\s*โจทย์ท้าทาย.*?(?=\n###|\n##|\Z)', '', desc_body, flags=re.DOTALL | re.IGNORECASE)
            desc_body = re.sub(r'###?\s*ส่วนเสริมจากการวิเคราะห์ของ AI.*?(?=\n###|\n##|\Z)', '', desc_body, flags=re.DOTALL | re.IGNORECASE)
            
            # Convert math to HTML format or keep as is (since MathJax will render it)
            # MathJax is now active, so keep latex formulas.
            
            # Format description (simple markdown to HTML for bold and code)
            desc_body = re.sub(r'\*\*(.*?)\*\*', r'<b>\1</b>', desc_body)
            desc_body = re.sub(r'`(.*?)`', r'<code>\1</code>', desc_body)
            desc_body = desc_body.strip()
            
            # Prepare PHP array item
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
    # Escape single quotes and backslashes
    s = s.replace('\\', '\\\\')
    s = s.replace("'", "\\'")
    # Remove excessive newlines
    s = re.sub(r'\n{3,}', '\n\n', s)
    return s

def generate_php_file(chapter_num, topics):
    php_path = os.path.join(DATA_DIR, f"chapter_{chapter_num:02d}_topics.php")
    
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
                # Limit length of examples for the web layout so it doesn't break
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
    if not os.path.exists(DATA_DIR):
        os.makedirs(DATA_DIR)
        
    for i in range(1, 13):
        md_file = os.path.join(MD_DIR, f"chapter_{i:02d}.md")
        if os.path.exists(md_file):
            chap_title, topics = process_markdown(md_file, i)
            generate_php_file(i, topics)
        else:
            print(f"Warning: {md_file} not found.")

if __name__ == "__main__":
    main()
