import requests
import json
import re
import os

# Configuration
OLLAMA_URL = "http://localhost:11434/api/generate"
MODEL_NAME = "gemma4:e2b" 
INPUT_FILE = "fphymicro/full_book_complete.md"
OUTPUT_DIR = "fphymicro/"

SYSTEM_PROMPT = """
You are an expert educational content formatter for an "Academy Ebook".
Your goal is to take a section of a physics textbook (specifically for microbiologists) and format it into a structured object for an interactive web platform.

For the input text, you MUST extract or generate the following fields:
1. Topic Title: A concise, catchy title.
2. Image Prompt: A detailed English prompt (100-200 words) for a professional scientific illustration.
3. Description: A clear, engaging explanation of the concept (approx. 200-300 words).
4. Summary Table: An HTML table summarizing the key points or technical data.
5. Examples: 2-3 real-world or laboratory examples connecting physics to microbiology.
6. Summary Diagram Description: A text-based description of what a summary diagram for this topic should look like.
7. Exercises: 3-5 high-quality exercises (OBE/PBL style).

OUTPUT FORMAT:
You MUST respond ONLY with a valid JSON object.
{
  "title": "...",
  "image_prompt": "...",
  "description": "...",
  "summary_table": "...",
  "examples": ["...", "..."],
  "summary_diagram": "...",
  "exercises": ["...", "..."]
}

Language: Use THAI for all content except the 'image_prompt' which should be in ENGLISH.
"""

def call_ollama(prompt):
    payload = {
        "model": MODEL_NAME,
        "prompt": f"{SYSTEM_PROMPT}\n\nINPUT TEXT:\n{prompt}",
        "stream": False,
        "format": "json"
    }
    try:
        response = requests.post(OLLAMA_URL, json=payload, timeout=300)
        response.raise_for_status()
        resp_json = response.json()
        return json.loads(resp_json["response"])
    except Exception as e:
        print(f"Error calling Ollama: {e}")
        return None

def split_into_chapters_and_topics(content):
    # Split by Chapter (#)
    chapters_raw = re.split(r'\n# ', content)
    chapter_data = []
    
    for i, chapter_raw in enumerate(chapters_raw):
        if not chapter_raw.strip(): continue
        
        lines = chapter_raw.strip().split('\n')
        chapter_title = lines[0].strip()
        
        # Split chapter into topics by ##
        sections = re.split(r'\n## ', chapter_raw)
        topics = []
        for j, section in enumerate(sections):
            if j == 0: continue # Skip text before first ##
            topic_text = f"Chapter: {chapter_title}\n\nSection: {section}"
            topics.append(topic_text)
        
        if topics:
            chapter_data.append({
                "chapter_num": i,
                "title": chapter_title,
                "topics": topics
            })
            
    return chapter_data

def save_chapter_to_php(chapter_num, chapter_title, topic_data):
    filename = os.path.join(OUTPUT_DIR, f"chapter_{chapter_num:02d}_topics.php")
    
    php_header = f"<?php\n\n// Chapter {chapter_num}: {chapter_title}\n\n$chapter_{chapter_num:02d}_topics = [\n"
    php_footer = "];\n"
    
    items = []
    for entry in topic_data:
        def esc(text):
            if isinstance(text, list):
                escaped_items = []
                for t in text:
                    s = str(t).replace("\\", "\\\\").replace("'", "\\'")
                    escaped_items.append(f"'{s}'")
                return "[" + ", ".join(escaped_items) + "]"
            s = str(text).replace("\\", "\\\\").replace("'", "\\'")
            return f"'{s}'"

        item_str = f"    [\n"
        item_str += f"        'title' => {esc(entry.get('title', ''))},\n"
        item_str += f"        'image_prompt' => {esc(entry.get('image_prompt', ''))},\n"
        item_str += f"        'description' => {esc(entry.get('description', ''))},\n"
        item_str += f"        'summary_table' => {esc(entry.get('summary_table', ''))},\n"
        item_str += f"        'examples' => {esc(entry.get('examples', []))},\n"
        item_str += f"        'summary_diagram' => {esc(entry.get('summary_diagram', ''))},\n"
        item_str += f"        'exercises' => {esc(entry.get('exercises', []))}\n"
        item_str += f"    ]"
        items.append(item_str)
    
    with open(filename, "w", encoding="utf-8") as f:
        f.write(php_header + ",\n".join(items) + "\n" + php_footer)
    print(f"Saved {len(items)} topics to {filename}")

def main():
    if not os.path.exists(INPUT_FILE):
        print(f"File {INPUT_FILE} not found.")
        return

    with open(INPUT_FILE, "r", encoding="utf-8") as f:
        content = f.read()

    print("Splitting content into chapters and topics...")
    chapters = split_into_chapters_and_topics(content)
    print(f"Found {len(chapters)} chapters with topics.")

    for chapter in chapters:
        chapter_num = chapter["chapter_num"]
        chapter_title = chapter["title"]
        topics = chapter["topics"]
        
        print(f"\nProcessing Chapter {chapter_num}: {chapter_title} ({len(topics)} topics)")
        
        chapter_topics_processed = []
        for i, topic_text in enumerate(topics):
            print(f"  -> Topic {i+1}/{len(topics)}...")
            result = call_ollama(topic_text)
            if result:
                chapter_topics_processed.append(result)
            else:
                print(f"     [!] Failed to process Topic {i+1}")
        
        if chapter_topics_processed:
            save_chapter_to_php(chapter_num, chapter_title, chapter_topics_processed)

if __name__ == "__main__":
    main()
