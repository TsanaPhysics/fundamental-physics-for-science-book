#!/usr/bin/env python3
"""
Orchestrates translating chapters 2 to 12 to English and Chinese.
Uses scripts/translate_markdown_internal.py under the hood.
"""

import os
import sys
import subprocess
import time

def translate_file(filepath, lang):
    cmd = [
        sys.executable,
        "scripts/translate_markdown_internal.py",
        "--file", filepath,
        "--lang", lang
    ]
    print(f"\n==================================================")
    print(f"Translating {filepath} to {lang}...")
    print(f"Command: {' '.join(cmd)}")
    print(f"==================================================")
    
    # We run the process and pipe stdout to see progress live in unbuffered mode
    process = subprocess.Popen(
        cmd,
        stdout=subprocess.PIPE,
        stderr=subprocess.STDOUT,
        text=True,
        bufsize=1
    )
    
    for line in process.stdout:
        print(line, end="", flush=True)
        
    process.wait()
    
    if process.returncode != 0:
        print(f"Error: Translation failed for {filepath} to {lang} with exit code {process.returncode}")
        return False
    return True

def main():
    start_time = time.time()
    
    # We will translate chapters 2 to 12
    chapters = list(range(2, 13))
    languages = ["en", "zh"]
    
    # Check if target directories exist
    os.makedirs("src/md/en", exist_ok=True)
    os.makedirs("src/md/zh", exist_ok=True)
    
    success_count = 0
    fail_count = 0
    
    for ch in chapters:
        filename = f"chapter_{ch:02d}.md"
        filepath = os.path.join("src/md", filename)
        
        if not os.path.exists(filepath):
            print(f"Source file {filepath} not found, skipping.")
            continue
            
        for lang in languages:
            # Skip chapter 2 English since it is already translated
            if ch == 2 and lang == "en":
                print("Skipping chapter 02 en (already translated).")
                success_count += 1
                continue
                
            target_path = os.path.join("src/md", lang, filename)
            # If the target file already exists and is non-empty, we can optionally skip it,
            # but to be sure we do a clean run, we translate it.
            
            success = translate_file(filepath, lang)
            if success:
                success_count += 1
            else:
                fail_count += 1
                
            # Rest between translations to avoid API limits
            time.sleep(3.0)
            
    end_time = time.time()
    duration = end_time - start_time
    print(f"\n==================================================")
    print(f"Batch translation completed in {duration/60:.2f} minutes.")
    print(f"Success: {success_count}, Failed: {fail_count}")
    print(f"==================================================")

if __name__ == "__main__":
    main()
