#!/usr/bin/env python3
"""
AI Markdown Translator for FPHY 2569
=====================================
Translates Thai Markdown physics textbook files into English or Chinese
using the Gemini API, preserving LaTeX formulas ($...$, $$...$$) and HTML tags.

Usage:
  python3 scripts/translate_markdown.py --file src/md/chapter_01.md --lang en
"""

import os
import sys
import argparse
import re

try:
    import google.generativeai as genai
except ImportError:
    print("Error: 'google-generativeai' package is required. Install it using 'pip install google-generativeai'")
    sys.exit(1)

# Prompt definition
TRANSLATION_PROMPT = """You are an expert scientific translator specialized in applied physics and microbiology textbooks.
Your task is to translate the provided Thai Markdown document into {language_full}.

CRITICAL RULES:
1. Maintain LaTeX syntax: Do NOT translate, modify, or corrupt any mathematical formulas inside single dollar signs ($...$) or double dollar signs ($$...$$). Keep them exactly as they are.
2. Keep formatting: Preserve all Markdown headers (#, ##, ###), bold text (**...**), italics, list bullets, code blocks, and HTML tags (e.g. <b>, <i>, <code>).
3. Technical terms: Translate Thai technical terms to standard professional {language_full} physics and biology terminology.
4. Output: Return ONLY the translated document. Do not include any explanations or intro/outro text outside of the document.

Translate the following Thai document into {language_full}:
"""

def main():
    parser = argparse.ArgumentParser(description="AI Markdown Translator using Gemini API")
    parser.add_argument("--file", required=True, help="Path to the source Thai markdown file")
    parser.add_argument("--lang", required=True, choices=["en", "zh"], help="Target language: 'en' for English, 'zh' for Chinese")
    parser.add_argument("--api-key", help="Gemini API Key. Can also be set via GEMINI_API_KEY env variable.")
    
    args = parser.parse_args()
    
    # Check API key
    api_key = args.api_key or os.environ.get("GEMINI_API_KEY")
    if not api_key:
        print("Error: Gemini API Key is required. Set it using --api-key or the GEMINI_API_KEY environment variable.")
        sys.exit(1)
        
    if not os.path.exists(args.file):
        print(f"Error: Source file '{args.file}' not found.")
        sys.exit(1)
        
    # Read source content
    with open(args.file, "r", encoding="utf-8") as f:
        content = f.read()
        
    # Configure Gemini
    genai.configure(api_key=api_key)
    
    language_full = "English" if args.lang == "en" else "Simplified Chinese"
    system_instruction = TRANSLATION_PROMPT.format(language_full=language_full)
    
    print(f"Translating '{args.file}' to {language_full} using Gemini API...")
    
    try:
        model = genai.GenerativeModel('gemini-1.5-flash')
        response = model.generate_content(
            contents=[system_instruction, content],
            generation_config={"temperature": 0.2}
        )
        
        translated_text = response.text
        
        # Prepare output path
        file_dir, file_name = os.path.split(args.file)
        target_dir = os.path.join(file_dir, args.lang)
        if not os.path.exists(target_dir):
            os.makedirs(target_dir)
            
        target_path = os.path.join(target_dir, file_name)
        
        with open(target_path, "w", encoding="utf-8") as f:
            f.write(translated_text)
            
        print(f"Translation successful! File saved to: {target_path}")
        print("Run 'python3 scripts/sync_web_data_trilingual.py' to compile it to PHP arrays.")
        
    except Exception as e:
        print(f"Error calling Gemini API: {e}")
        sys.exit(1)

if __name__ == "__main__":
    main()
