#!/usr/bin/env python3
"""
Internal Markdown Translator for FPHY 2569
==========================================
Translates Thai Markdown physics textbook files into English or Chinese
using the Google Translate free API, preserving LaTeX formulas and HTML tags.

Usage:
  python3 scripts/translate_markdown_internal.py --file src/md/chapter_02.md --lang en
  python3 scripts/translate_markdown_internal.py --file src/md/chapter_02.md --lang zh
"""

import os
import sys
import argparse
import re
import requests
import html
import time

def translate_chunk(text, target_lang="en"):
    if not text.strip():
        return text
    
    url = "https://translate.googleapis.com/translate_a/single"
    # Mapping lang codes
    tl = "en" if target_lang == "en" else "zh-CN"
    
    params = {
        "client": "gtx",
        "sl": "th",
        "tl": tl,
        "dt": "t",
        "q": text
    }
    
    # Retry logic
    for attempt in range(5):
        try:
            r = requests.get(url, params=params, timeout=15)
            r.raise_for_status()
            res = r.json()
            translated_chunks = []
            for chunk in res[0]:
                if chunk[0]:
                    translated_chunks.append(chunk[0])
            translated = "".join(translated_chunks)
            return html.unescape(translated)
        except Exception as e:
            print(f"  [Attempt {attempt+1}] Error translating chunk: {e}")
            if attempt < 4:
                time.sleep(2 * (attempt + 1))
            else:
                print("  Failed to translate chunk after 5 attempts.")
                raise e
    return text

def main():
    parser = argparse.ArgumentParser(description="Internal Markdown Translator")
    parser.add_argument("--file", required=True, help="Path to the source Thai markdown file")
    parser.add_argument("--lang", required=True, choices=["en", "zh"], help="Target language: 'en' for English, 'zh' for Chinese")
    args = parser.parse_args()
    
    if not os.path.exists(args.file):
        print(f"Error: Source file '{args.file}' not found.")
        sys.exit(1)
        
    # Read source content
    with open(args.file, "r", encoding="utf-8") as f:
        content = f.read()
        
    print(f"Processing '{args.file}' to '{args.lang}'...")
    
    # Placeholders extraction
    code_blocks = []
    def replace_code_block(m):
        placeholder = f" __CODE_BLOCK_{len(code_blocks)}__ "
        code_blocks.append(m.group(0))
        return placeholder

    math_blocks = []
    def replace_math_block(m):
        placeholder = f" __MATH_BLOCK_{len(math_blocks)}__ "
        math_blocks.append(m.group(0))
        return placeholder

    inline_codes = []
    def replace_inline_code(m):
        placeholder = f" __INLINE_CODE_{len(inline_codes)}__ "
        inline_codes.append(m.group(0))
        return placeholder

    links = []
    def replace_link(m):
        placeholder = f" __LINK_{len(links)}__ "
        links.append(m.group(0))
        return placeholder
        
    html_tags = []
    def replace_html_tag(m):
        placeholder = f" __HTML_TAG_{len(html_tags)}__ "
        html_tags.append(m.group(0))
        return placeholder

    # Replace to protect formatting
    processed = content
    processed = re.sub(r'```[\s\S]*?```', replace_code_block, processed)
    processed = re.sub(r'\$\$.*?\$\$', replace_math_block, processed, flags=re.DOTALL)
    processed = re.sub(r'\$.*?\$', replace_math_block, processed)
    processed = re.sub(r'`[^`\n]+`', replace_inline_code, processed)
    processed = re.sub(r'!\[.*?\]\(.*?\)', replace_link, processed) # images first
    processed = re.sub(r'\[.*?\]\(.*?\)', replace_link, processed)   # then standard links
    
    # Specific HTML tags like <b>, <i>, <code>, <sup>, <sub>, <br>
    processed = re.sub(r'</?(?:b|i|code|sup|sub|br)[^>]*>', replace_html_tag, processed, flags=re.IGNORECASE)

    # Split processed text into paragraphs
    paragraphs = processed.split("\n\n")
    
    # Group paragraphs into chunks of ~2000 characters
    chunks = []
    current_chunk = []
    current_len = 0
    
    for p in paragraphs:
        if current_len + len(p) + 2 > 2000:
            chunks.append("\n\n".join(current_chunk))
            current_chunk = [p]
            current_len = len(p)
        else:
            current_chunk.append(p)
            current_len += len(p) + 2
            
    if current_chunk:
        chunks.append("\n\n".join(current_chunk))
        
    print(f"Split file into {len(chunks)} chunks for translation.")
    
    translated_chunks = []
    for idx, chunk in enumerate(chunks):
        print(f"  Translating chunk {idx+1}/{len(chunks)} ({len(chunk)} chars)...")
        translated_chunk = translate_chunk(chunk, args.lang)
        translated_chunks.append(translated_chunk)
        # Avoid rapid hits
        time.sleep(1.0)
        
    translated_text = "\n\n".join(translated_chunks)
    
    # Restore placeholders
    # 1. Normalize spacing around placeholders Google might have altered
    def normalize_placeholders(text):
        text = re.sub(r'__\s*(MATH_BLOCK|CODE_BLOCK|INLINE_CODE|LINK|HTML_TAG)_(\d+)\s*__', r'__\1_\2__', text, flags=re.IGNORECASE)
        return text
        
    restored = normalize_placeholders(translated_text)
    
    # Restore links
    for i, l in enumerate(links):
        restored = restored.replace(f"__LINK_{i}__", l)
        restored = restored.replace(f"__link_{i}__", l)
        
    # Restore html tags
    for i, ht in enumerate(html_tags):
        restored = restored.replace(f"__HTML_TAG_{i}__", ht)
        restored = restored.replace(f"__html_tag_{i}__", ht)
        
    # Restore inline codes
    for i, ic in enumerate(inline_codes):
        restored = restored.replace(f"__INLINE_CODE_{i}__", ic)
        restored = restored.replace(f"__inline_code_{i}__", ic)
        
    # Restore math blocks
    for i, m in enumerate(math_blocks):
        pattern = re.compile(rf'__MATH_BLOCK_{i}__', re.IGNORECASE)
        restored = pattern.sub(lambda x: m, restored)
        
    # Restore code blocks
    for i, cb in enumerate(code_blocks):
        pattern = re.compile(rf'__CODE_BLOCK_{i}__', re.IGNORECASE)
        restored = pattern.sub(lambda x: cb, restored)

    # Basic cleanup
    # e.g., duplicate spaces
    restored = re.sub(r' {2,}', ' ', restored)
    
    # Prepare output path
    file_dir, file_name = os.path.split(args.file)
    target_dir = os.path.join(file_dir, args.lang)
    if not os.path.exists(target_dir):
        os.makedirs(target_dir)
        
    target_path = os.path.join(target_dir, file_name)
    
    with open(target_path, "w", encoding="utf-8") as f:
        f.write(restored)
        
    print(f"Successfully saved to: {target_path}")

if __name__ == "__main__":
    main()
