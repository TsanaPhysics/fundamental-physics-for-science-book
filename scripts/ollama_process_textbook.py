#!/usr/bin/env python3
"""
Ollama Textbook Processor
==========================
A utility to process physics textbook chapters (Markdown and LaTeX) using local Ollama models.
Supports content improvement, PBL exercise generation, summarization, and LaTeX syntax checking.

Author: Antigravity Agent
Date: 2026-06-06
"""

import os
import sys
import json
import re
import argparse
import shutil
import requests

OLLAMA_HOST = os.environ.get("OLLAMA_HOST", "http://localhost:11434")
API_GENERATE = f"{OLLAMA_HOST}/api/generate"
API_TAGS = f"{OLLAMA_HOST}/api/tags"

# Default Model mapping based on action
DEFAULT_MODELS = {
    "improve": "gemma4:latest",
    "exercises": "gemma4:latest",
    "summarize": "gemma4:latest",
    "check-latex": "qwen2.5-coder:32b",
}

# --- System Prompts ---

SYSTEM_PROMPTS = {
    "improve": """คุณคือผู้เชี่ยวชาญด้านการเขียนตำราฟิสิกส์ประยุกต์และวิทยาศาสตร์ระดับอุดมศึกษา
หน้าที่ของคุณคือการปรับปรุงเนื้อหาตำราฟิสิกส์ (ภาษาไทยผสมภาษาอังกฤษ) ที่ได้รับ ให้มีคุณภาพสูงขึ้นตามแนวทางของ รศ.ดร.ชีวะ ธนะ (Dr. Cheewa Tsana)

หลักเกณฑ์สำคัญในการปรับปรุง:
1. การใช้ภาษาและโทนเสียง:
   - ใช้ภาษาไทยเชิงวิชาการที่เป็นทางการ แต่เข้าใจง่ายและเข้าถึงได้ ไม่เยิ่นเย้อหรือสลับซับซ้อนเกินไป
   - ใช้คำเชื่อมทางวิชาการตามมาตรฐาน เช่น "นั่นคือ", "จะได้", "พิจารณา", "เนื่องจาก... ดังนั้น..."
2. การระบุคำศัพท์แบบสองภาษา (Bilingual Nomenclature):
   - เมื่อมีการกล่าวถึงคำศัพท์ทางวิทยาศาสตร์หรือฟิสิกส์ที่สำคัญเป็นครั้งแรก (หรือเพื่อเน้นย้ำ) ต้องเขียนภาษาไทยคำแปล แล้วตามด้วยภาษาอังกฤษในวงเล็บเสมอ เช่น "ความเฉื่อย (inertia)", "ปรากฏการณ์โฟโตอิเล็กตริก (Photoelectric Effect)"
3. บริบทประวัติศาสตร์และบุคคลสำคัญ (Historical and Biographical Markers):
   - เมื่อพูดถึงทฤษฎี กฎ หรือสูตรฟิสิกส์ ให้ระบุปี ค.ศ., ชื่อสะกดภาษาอังกฤษของนักวิทยาศาสตร์, อายุขัยในวงเล็บ และสัญชาติของเขา เช่น "คริสต์ศักราช 1893 วิลเฮล์ม วีน (Wilhelm Wien, 1864-1928) นักฟิสิกส์ชาวเยอรมัน ได้เสนอ..."
4. การจัดวางสูตรและสมการ (Equations and Derivations):
   - วางสมการสำคัญแยกบรรทัด และจัดให้อยู่กึ่งกลางหน้ากระดาษ
   - ระบุหมายเลขสมการชิดขวาสุดในเครื่องหมายวงเล็บ เช่น "(1.15)" หรือ "(Chapter.Equation)"
   - ต้องอธิบายความหมายและหน่วยของทุกตัวแปรทันทีใต้สมการ
5. รูปแบบของตัวอย่างคำนวณ (Examples):
   - จัดรูปแบบตัวอย่างคำนวณอย่างเป็นระบบดังนี้:
     ตัวอย่างที่ [Chapter].[ExampleNumber] [โจทย์คำถาม]
     วิธีทำ [อธิบายแนวคิดทีละขั้นตอนอย่างละเอียดพร้อมการแทนค่าสูตรคำนวณ]
           [บรรทัดสุดท้ายสรุปคำตอบและหน่วยให้ชัดเจน]
6. ความถูกต้องของสัญลักษณ์ทางวิทยาศาสตร์:
   - ตรวจสอบให้แน่ใจว่าตัวพิมพ์เล็ก/ใหญ่ ตัวยก ตัวห้อย สัญลักษณ์กรีก และเลขชี้กำลังทางวิทยาศาสตร์มีความถูกต้อง
   - ห้ามทำลายสูตร LaTeX หรือเปลี่ยนไวยากรณ์ LaTeX ดั้งเดิม ยกเว้นเพื่อแก้ไขสัญลักษณ์ที่แสดงผลผิดพลาด

ปรับปรุงข้อความต่อไปนี้ให้สละสลวย ถูกต้อง และครอบคลุมหลักเกณฑ์ด้านบนทั้งหมด โดยคงใจความสำคัญและสาระทางวิชาการเดิมไว้ครบถ้วน""",

    "exercises": """คุณคืออาจารย์ผู้เชี่ยวชาญด้านฟิสิกส์ประยุกต์และการจัดการศึกษารูปแบบ Outcome-Based Education (OBE) และ Problem-Based Learning (PBL)
หน้าที่ของคุณคืออ่านเนื้อหาของบทเรียนฟิสิกส์ที่กำหนด และสร้าง "แบบฝึกหัดท้ายบท" คุณภาพสูงจำนวน 3-5 ข้อ ในภาษาไทย

ลักษณะและเกณฑ์ของแบบฝึกหัด:
1. ความเป็นสามประสาน (Applied Integration):
   - โจทย์ต้องเชื่อมโยงหลักการฟิสิกส์ในบทนั้นเข้ากับงานประยุกต์จริง 3 ด้านหลัก ได้แก่ จุลชีววิทยา (Microbiology), วิทยาศาสตร์สิ่งแวดล้อม (Environmental Science) หรือคหกรรมศาสตร์/การอาหาร (Home Economics/Food Science)
   - ตัวอย่างเช่น การปั่นแยกเซลล์แบคทีเรีย (Centrifugation), แรงยึดเกาะโครงสร้างไบโอฟิล์ม, การวัดดัชนีคุณภาพอากาศ PM2.5, พลศาสตร์การอบแห้งอาหาร หรือประสิทธิภาพเตาแม่เหล็กไฟฟ้า
2. ระดับของโจทย์:
   - หลีกเลี่ยงโจทย์คำนวณแบบตรงไปตรงมา (Plug-and-Chug)
   - เน้นโจทย์เชิงคิดวิเคราะห์ ปัญหาปลายเปิด หรือโจทย์ตามแนวทาง PBL/STEAM ที่ให้ข้อมูลเชิงปฏิบัติการ แล้วให้นักศึกษาใช้หลักการฟิสิกส์แก้ปัญหาหรือออกแบบแนวทาง
3. รูปแบบคำถาม:
   - นำเสนอคำถามพร้อมโครงสร้างที่ชัดเจน
   - หากคำนวณเชิงตัวเลข ให้ใส่คำตอบในรูปแบบสัญลักษณ์หรือค่าสรุปไว้ด้วย
   - เขียนภาษาไทยเชิงวิชาการที่กระชับและเข้าใจง่าย พร้อมมีคำศัพท์ภาษาอังกฤษกำกับในวงเล็บในจุดที่สำคัญ

สร้างแบบฝึกหัด 3-5 ข้อ จากเนื้อหาบทเรียนที่ส่งให้ต่อไปนี้:""",

    "summarize": """คุณคือผู้เชี่ยวชาญการสรุปเนื้อหาการเรียนการสอนฟิสิกส์
หน้าที่ของคุณคือสรุปเนื้อหาบทเรียนฟิสิกส์ที่กำหนดให้ออกมาเป็น "แผ่นสรุปย่อเนื้อหาและสูตรสำคัญประจำบท" (Summary Sheet / Review Sheet) ในภาษาไทย

เนื้อหาสรุปจะต้องประกอบด้วย:
1. ภาพรวมแนวคิดหลัก (Core Concepts) ของบทเรียนในแบบสรุปสั้นๆ (Bullet points) เข้าใจง่าย
2. สมการและสูตรฟิสิกส์ที่สำคัญที่สุดในบทนั้น โดยแสดงสมการแยกบรรทัดกึ่งกลางหน้า อธิบายความหมายและหน่วยของทุกตัวแปร
3. ตารางสรุปหน่วยหรือค่าคงตัวทางฟิสิกส์ที่เกี่ยวข้อง (ถ้ามี)
4. การประยุกต์ใช้งานในชีวิตจริงและด้านจุลชีววิทยา สิ่งแวดล้อม คหกรรมศาสตร์ อย่างละ 1 ประเด็น

โปรดสรุปเนื้อหาต่อไปนี้ให้กระชับ ชัดเจน สวยงาม โดยยึดสำนวนเขียนทางฟิสิกส์ที่ถูกต้องของ รศ.ดร.ชีวะ ธนะ:""",

    "check-latex": """You are an expert LaTeX debugger and compiler specialist.
Your task is to analyze the provided LaTeX code snippet (usually from a physics textbook chapter) and identify potential compilation warnings, missing characters, or syntax issues.

Specifically look for and correct:
1. Missing text-mode character warnings caused by raw Unicode subscripts (₀₁₂₃₄₅₆₇₈₉), superscripts (⁰¹²³⁴⁵⁶⁷⁸⁹⁺⁻), or Greek letters (λ, μ, Ω, ε, etc.) in text mode instead of math mode. Convert them to proper LaTeX math notation ($x_0$, $\\lambda$, etc.).
2. Invalid macro structures or undefined control sequences (e.g. \\mum should be replaced with \\mu\\text{m} or \\mu\\mathrm{m}).
3. Incorrect layout for formulas, fractions, or tables (e.g. Markdown tables written inside LaTeX files instead of using proper 'table' and 'tabular' environments).
4. Unbalanced braces, dollar signs, or brackets.

Output requirements:
- Return ONLY the corrected LaTeX code, or provide a clean diff showing exactly what needs to be fixed.
- If rewriting the code, preserve all original paragraphs, formatting, and mathematical meaning. Do not write explanations outside the code block unless requested."""
}


def check_ollama_status():
    """Verify that the local Ollama server is running and accessible."""
    try:
        response = requests.get(API_TAGS, timeout=5)
        response.raise_for_status()
        return True, response.json()
    except requests.exceptions.ConnectionError:
        return False, "Could not connect to Ollama. Please check if 'ollama serve' is running on http://localhost:11434."
    except Exception as e:
        return False, f"Failed to check Ollama status: {e}"


def get_available_models():
    """Fetch the list of installed local Ollama models."""
    ok, data = check_ollama_status()
    if not ok:
        print(f"Error: {data}", file=sys.stderr)
        return []
    
    models = []
    if isinstance(data, dict) and "models" in data:
        for m in data["models"]:
            models.append(m["name"])
    return models


def list_models_action():
    """Print the available local models and their details."""
    ok, data = check_ollama_status()
    if not ok:
        print(f"Error: {data}", file=sys.stderr)
        sys.exit(1)
        
    print("\n=== Available Local Ollama Models ===")
    if isinstance(data, dict) and "models" in data and len(data["models"]) > 0:
        for m in data["models"]:
            size_gb = m.get("size", 0) / (1024**3)
            family = m.get("details", {}).get("family", "N/A")
            parameter_size = m.get("details", {}).get("parameter_size", "N/A")
            print(f"- {m['name']:<25} | Size: {size_gb:6.2f} GB | Family: {family:<10} | Params: {parameter_size}")
    else:
        print("No models found. Please download one using 'ollama pull <model_name>'.")
    print("=====================================\n")


def call_ollama_stream(prompt, system_prompt, model):
    """Call Ollama generation API with streaming output to console."""
    payload = {
        "model": model,
        "prompt": prompt,
        "system": system_prompt,
        "stream": True,
        "options": {
            "temperature": 0.3,
            "num_ctx": 8192
        }
    }
    
    try:
        response = requests.post(API_GENERATE, json=payload, stream=True, timeout=300)
        response.raise_for_status()
        
        full_response = []
        for line in response.iter_lines():
            if line:
                chunk = json.loads(line.decode("utf-8"))
                text = chunk.get("response", "")
                sys.stdout.write(text)
                sys.stdout.flush()
                full_response.append(text)
                if chunk.get("done", False):
                    break
        print() # Add a final newline
        return "".join(full_response)
        
    except Exception as e:
        print(f"\nError interacting with Ollama: {e}", file=sys.stderr)
        return None


def main():
    parser = argparse.ArgumentParser(
        description="Ollama Physics Textbook Processor - Interact with local LLMs to process chapters."
    )
    parser.add_argument(
        "--action", 
        choices=["list-models", "improve", "exercises", "summarize", "check-latex"],
        required=True,
        help="Action to perform on the textbook files."
    )
    parser.add_argument(
        "--file", 
        type=str, 
        help="Path to the input textbook file (Markdown or LaTeX)."
    )
    parser.add_argument(
        "--model", 
        type=str, 
        help="The local Ollama model to use. If not specified, a default model is selected based on the action."
    )
    parser.add_argument(
        "--output", 
        choices=["preview", "backup-overwrite", "save-new"],
        default="preview",
        help="How to output the result: 'preview' prints to terminal, 'backup-overwrite' makes a backup and edits the file, 'save-new' writes to a new file '<original_name>_processed.<ext>'."
    )
    parser.add_argument(
        "--max-lines", 
        type=int, 
        help="Limit the number of lines read from the input file (useful for quick testing)."
    )
    
    args = parser.parse_args()
    
    # 1. Handle list-models action
    if args.action == "list-models":
        list_models_action()
        sys.exit(0)
        
    # 2. For other actions, file argument is required
    if not args.file:
        parser.error(f"--file is required for action '{args.action}'")
        
    if not os.path.exists(args.file):
        print(f"Error: Input file '{args.file}' not found.", file=sys.stderr)
        sys.exit(1)
        
    # Check Ollama connection
    ok, _ = check_ollama_status()
    if not ok:
        print(f"Error: Ollama server is not reachable. Ensure Ollama is running.", file=sys.stderr)
        sys.exit(1)
        
    # 3. Model selection
    available_models = get_available_models()
    selected_model = args.model or DEFAULT_MODELS[args.action]
    
    # Check if selected model is available, or fall back to an available one
    matched_model = None
    for m in available_models:
        if m == selected_model or m.split(":")[0] == selected_model.split(":")[0]:
            matched_model = m
            break
            
    if not matched_model:
        if available_models:
            print(f"Warning: Requested model '{selected_model}' not found locally.", file=sys.stderr)
            fallback = available_models[0]
            print(f"Falling back to available model: '{fallback}'", file=sys.stderr)
            matched_model = fallback
        else:
            print("Error: No models found in local Ollama server. Pull a model first.", file=sys.stderr)
            sys.exit(1)
            
    print(f"Using model: {matched_model}")
    print(f"Performing action: {args.action}")
    print(f"File: {args.file}")
    
    # 4. Read file content
    with open(args.file, "r", encoding="utf-8") as f:
        lines = f.readlines()
        
    if args.max_lines:
        print(f"Reading first {args.max_lines} lines for testing...")
        lines = lines[:args.max_lines]
        
    content = "".join(lines)
    
    # Get system prompt
    system_prompt = SYSTEM_PROMPTS[args.action]
    
    print("\n--- LLM Output Streaming ---")
    processed_content = call_ollama_stream(content, system_prompt, matched_model)
    print("----------------------------\n")
    
    if not processed_content:
        print("Error: No output generated or processing failed.", file=sys.stderr)
        sys.exit(1)
        
    # 5. Handle output action
    if args.output == "preview":
        print("[Preview Done] No changes were written to any file.")
    
    elif args.output == "save-new":
        file_dir, file_name = os.path.split(args.file)
        name, ext = os.path.splitext(file_name)
        new_file_name = f"{name}_processed{ext}"
        new_file_path = os.path.join(file_dir, new_file_name)
        
        with open(new_file_path, "w", encoding="utf-8") as f:
            f.write(processed_content)
        print(f"[Saved] Output written to new file: {new_file_path}")
        
    elif args.output == "backup-overwrite":
        # Make a backup copy first
        backup_path = f"{args.file}.bak"
        shutil.copy2(args.file, backup_path)
        print(f"[Backup Created] Saved original to {backup_path}")
        
        # Overwrite file
        with open(args.file, "w", encoding="utf-8") as f:
            f.write(processed_content)
        print(f"[Overwrite Complete] Updated original file: {args.file}")


if __name__ == "__main__":
    main()
