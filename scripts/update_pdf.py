import re

with open('generate_pdf_v2.py', 'r') as f:
    content = f.read()

# 1. Add Math Regex wrappers before markdown conversion
math_regex = r'''
        # Wrap inline math
        md_text = re.sub(r'(?<!\$)\$([^$]+)\$(?!\$)', r'<span class="math">$\1$</span>', md_text)
        # Wrap display math
        md_text = re.sub(r'\$\$([^$]+)\$\$', r'<div class="math-display">$$\1$$</div>', md_text)
        
        # Convert to HTML
'''

content = content.replace('# Convert to HTML', math_regex)

# 2. Update CSS in HTML template
old_css = '''body {
    font-family: 'Sarabun', 'Noto Sans Thai', 'TH Sarabun New', sans-serif;
    font-size: 13pt;
    line-height: 1.7;
    color: #2C3E50;
    text-align: justify;
}'''

new_css = '''/* Import standard web fonts */
@import url('https://fonts.googleapis.com/css2?family=Sarabun:wght@400;700&family=Lora:ital,wght@0,400;0,700;1,400&display=swap');

body {
    /* Use Lora/Times for English and Numbers, Fallback to Sarabun for Thai */
    font-family: 'Lora', 'Times New Roman', 'Sarabun', 'TH Sarabun New', serif;
    font-size: 13pt;
    line-height: 1.7;
    color: #2C3E50;
    text-align: justify;
}

/* Math Equation Styling */
.math {
    font-family: 'Cambria Math', 'Times New Roman', serif;
    font-size: 115%;
    color: #1A237E;
    font-style: italic;
    background-color: #F8F9FA;
    padding: 0 4px;
    border-radius: 3px;
}

.math-display {
    font-family: 'Cambria Math', 'Times New Roman', serif;
    font-size: 130%;
    color: #1A237E;
    font-style: italic;
    text-align: center;
    margin: 20px 0;
    padding: 15px;
    background-color: #F8F9FA;
    border: 1px solid #E0E0E0;
    border-radius: 8px;
    display: block;
    box-shadow: inset 0 0 10px rgba(0,0,0,0.02);
}
'''

content = content.replace(old_css, new_css)

with open('generate_pdf_v2.py', 'w') as f:
    f.write(content)
print("Updated generate_pdf_v2.py")
