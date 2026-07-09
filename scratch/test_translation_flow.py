import re
import requests
import html

def translate_text(text, target_lang="en"):
    if not text.strip():
        return text
    url = "https://translate.googleapis.com/translate_a/single"
    params = {
        "client": "gtx",
        "sl": "th",
        "tl": target_lang,
        "dt": "t",
        "q": text
    }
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
        print(f"Error during translation: {e}")
        return text

sample_text = """
# บทที่ 2: เวกเตอร์ (Vectors)
ในสภาวะที่ $Re \\ll 1$ หรือเลขเรย์โนลด์ต่ำมาก (Low Reynolds Number)
สมการแรงหนืดคือ:
$$F_d = 6 \\pi \\mu r v$$
เมื่อ:
- $F_d$ คือแรงต้านทาน (Drag Force) มีหน่วยเป็นนิวตัน (N)
- $\\mu$ คือความหนืดสัมบูรณ์ (Viscosity) มีหน่วยเป็น $\\text{Pa}\\cdot\\text{s}$

เราสามารถใช้โค้ด Python นี้ได้:
```python
v_net = v_fluid + v_swim
print(f"Net Velocity: {v_net}")
```
และลิงก์ [บทเรียน](read.php?ch=2)
"""

print("=== ORIGINAL ===")
print(sample_text)

# Protection patterns
code_blocks = []
def replace_code_block(m):
    placeholder = f"__CODE_BLOCK_{len(code_blocks)}__"
    code_blocks.append(m.group(0))
    return placeholder

math_blocks = []
def replace_math_block(m):
    placeholder = f"__MATH_BLOCK_{len(math_blocks)}__"
    math_blocks.append(m.group(0))
    return placeholder

inline_codes = []
def replace_inline_code(m):
    placeholder = f"__INLINE_CODE_{len(inline_codes)}__"
    inline_codes.append(m.group(0))
    return placeholder

links = []
def replace_link(m):
    placeholder = f"__LINK_{len(links)}__"
    links.append(m.group(0))
    return placeholder

processed = sample_text
# Apply replacements
# Note: replace display math ($$$$) before inline math ($$)
processed = re.sub(r'```[\s\S]*?```', replace_code_block, processed)
processed = re.sub(r'\$\$.*?\$\$', replace_math_block, processed, flags=re.DOTALL)
processed = re.sub(r'\$.*?\$', replace_math_block, processed)
processed = re.sub(r'`[^`\n]+`', replace_inline_code, processed)
processed = re.sub(r'\[.*?\]\(.*?\)', replace_link, processed)

print("=== PROCESSED ===")
print(processed)

translated = translate_text(processed, "en")
print("=== TRANSLATED ===")
print(translated)

# Normalize any spaces Google Translate might have introduced around placeholders
def normalize_placeholders(text):
    # e.g., __ MATH_BLOCK_0 __ -> __MATH_BLOCK_0__
    text = re.sub(r'__\s*(MATH_BLOCK|CODE_BLOCK|INLINE_CODE|LINK)_(\d+)\s*__', r'__\1_\2__', text, flags=re.IGNORECASE)
    return text

restored = normalize_placeholders(translated)

# Restore using standard string replace to avoid backslash issues in re.sub
for i, l in enumerate(links):
    restored = restored.replace(f"__LINK_{i}__", l)
for i, ic in enumerate(inline_codes):
    restored = restored.replace(f"__INLINE_CODE_{i}__", ic)
for i, m in enumerate(math_blocks):
    # Case insensitive replacement
    # We can do this by using regex sub but escaping the replacement, or simple case-insensitive replacement.
    # Since we normalized it to uppercase/lowercase, let's just do a direct case-insensitive string replace
    pattern = re.compile(rf'__MATH_BLOCK_{i}__', re.IGNORECASE)
    # We can escape backslashes in replacement string for re.sub by using lambda or re.escape/escaping
    restored = pattern.sub(lambda x: m, restored)
for i, cb in enumerate(code_blocks):
    pattern = re.compile(rf'__CODE_BLOCK_{i}__', re.IGNORECASE)
    restored = pattern.sub(lambda x: cb, restored)

print("=== RESTORED ===")
print(restored)
