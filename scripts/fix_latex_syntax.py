#!/usr/bin/env python3
import os
import re
import glob

# Unicode subscript and superscript mappings
sub_map = {
    '₀': '0', '₁': '1', '₂': '2', '₃': '3', '₄': '4',
    '₅': '5', '₆': '6', '₇': '7', '₈': '8', '₉': '9',
    'ₑ': 'e', 'ₓ': 'x', 'ᵧ': 'y'
}

sup_map = {
    '⁰': '0', '¹': '1', '²': '2', '³': '3', '⁴': '4',
    '⁵': '5', '⁶': '6', '⁷': '7', '⁸': '8', '⁹': '9',
    '⁺': '+', '⁻': '-', 'ᴬ': 'A'
}

greek_map = {
    'α': 'alpha', 'β': 'beta', 'γ': 'gamma', 'λ': 'lambda',
    'μ': 'mu', 'Ω': 'Omega', 'ε': 'epsilon', 'ν': 'nu',
    'θ': 'theta', 'π': 'pi', 'σ': 'sigma', 'Δ': 'Delta',
    'Φ': 'Phi', 'ϕ': 'phi', 'τ': 'tau', 'ω': 'omega',
    'Σ': 'Sigma', 'χ': 'chi', 'ψ': 'psi', 'ρ': 'rho',
    'η': 'eta', 'ξ': 'xi', 'ζ': 'zeta', 'κ': 'kappa'
}

def replace_inside_math(text):
    # 1. Scientific Notation (e.g. 1.602 × 10⁻¹⁹)
    def repl_sci(match):
        num = match.group(1)
        power = match.group(2)
        power_str = "".join(sup_map.get(c, c) for c in power)
        return f"{num} \\times 10^{{{power_str}}}"
    text = re.sub(r'(\d+(?:\.\d+)?)\s*×\s*10\s*([⁻⁰¹²³⁴⁵⁶⁷⁸⁹⁺]+)', repl_sci, text)

    # 2. General base-10 powers (e.g. 10⁻¹⁹)
    def repl_pow(match):
        power = match.group(1)
        power_str = "".join(sup_map.get(c, c) for c in power)
        return f"10^{{{power_str}}}"
    text = re.sub(r'10([⁻⁰¹²³⁴⁵⁶⁷⁸⁹⁺]+)', repl_pow, text)

    # 3. Isotopes (e.g. ²³⁸₉₂U or ¹⁴C)
    def repl_iso(match):
        sup = match.group(1)
        sub = match.group(2)
        elem = match.group(3)
        sup_str = "".join(sup_map.get(c, c) for c in sup)
        sub_str = "".join(sub_map.get(c, c) for c in sub) if sub else ""
        if sub_str:
            return f"^{{{sup_str}}}_{{{sub_str}}}\\text{{{elem}}}"
        else:
            return f"^{{{sup_str}}}\\text{{{elem}}}"
    text = re.sub(r'([⁰¹²³⁴⁵⁶⁷⁸⁹]+)([₀₁₂₃₄₅₆₇₈₉]*)([A-Za-z]+)', repl_iso, text)

    # 4. Specific variable replacements
    specific_vars = {
        't₁/₂': 't_{1/2}',
        'N₀': 'N_0',
        'A₀': 'A_0',
        'mₑ': 'm_e',
        '2β⁺': '2\\beta^+',
        '2νₑ': '2\\nu_e',
        'ν̄ₑ': '\\bar{\\nu}_e',
        'β⁻': '\\beta^-',
        'β⁺': '\\beta^+',
    }
    for k, v in specific_vars.items():
        text = text.replace(k, v)

    # 5. Greek letters
    for k, v in greek_map.items():
        text = text.replace(k, f"\\{v}")

    # 6. General unicode subscripts/superscripts mapping
    # Subscripts
    def repl_sub_gen(match):
        chars = match.group(1)
        conv = "".join(sub_map.get(c, c) for c in chars)
        return f"_{{{conv}}}"
    text = re.sub(r'([₀₁₂₃₄₅₆₇₈₉ₑₓᵧ]+)', repl_sub_gen, text)

    # Superscripts
    def repl_sup_gen(match):
        chars = match.group(1)
        conv = "".join(sup_map.get(c, c) for c in chars)
        return f"^{{{conv}}}"
    text = re.sub(r'([⁰¹²³⁴⁵⁶⁷⁸⁹⁺⁻]+)', repl_sup_gen, text)

    return text

def replace_outside_math(text):
    # 1. Scientific Notation (e.g. 1.602 × 10⁻¹⁹)
    def repl_sci(match):
        num = match.group(1)
        power = match.group(2)
        power_str = "".join(sup_map.get(c, c) for c in power)
        return f"${num} \\times 10^{{{power_str}}}$"
    text = re.sub(r'(\d+(?:\.\d+)?)\s*×\s*10\s*([⁻⁰¹²³⁴⁵⁶⁷⁸⁹⁺]+)', repl_sci, text)

    # 2. General base-10 powers (e.g. 10⁻¹⁹)
    def repl_pow(match):
        power = match.group(1)
        power_str = "".join(sup_map.get(c, c) for c in power)
        return f"$10^{{{power_str}}}$"
    text = re.sub(r'10([⁻⁰¹²³⁴⁵⁶⁷⁸⁹⁺]+)', repl_pow, text)

    # 3. Isotopes (e.g. ²³⁸₉₂U or ¹⁴C)
    def repl_iso(match):
        sup = match.group(1)
        sub = match.group(2)
        elem = match.group(3)
        sup_str = "".join(sup_map.get(c, c) for c in sup)
        sub_str = "".join(sub_map.get(c, c) for c in sub) if sub else ""
        if sub_str:
            return f"$^{{{sup_str}}}_{{{sub_str}}}\\text{{{elem}}}$"
        else:
            return f"$^{{{sup_str}}}\\text{{{elem}}}$"
    text = re.sub(r'([⁰¹²³⁴⁵⁶⁷⁸⁹]+)([₀₁₂₃₄₅₆₇₈₉]*)([A-Za-z]+)', repl_iso, text)

    # 4. Specific variable replacements
    specific_vars = {
        't₁/₂': '$t_{1/2}$',
        'N₀': '$N_0$',
        'A₀': '$A_0$',
        'mₑ': '$m_e$',
        '2β⁺': '$2\\beta^+$',
        '2νₑ': '$2\\nu_e$',
        'ν̄ₑ': '$\\bar{\\nu}_e$',
        'β⁻': '$\\beta^-$',
        'β⁺': '$\\beta^+$',
    }
    for k, v in specific_vars.items():
        text = text.replace(k, v)

    # 5. Greek letters
    for k, v in greek_map.items():
        text = text.replace(k, f"$\\{v}$")

    # 6. Word suffix subscripts/superscripts (e.g. PM₂.₅ or H⁺)
    def repl_suffix(match):
        base = match.group(1)
        suffix = match.group(2)
        # Check if contains unicode
        has_sub = any(c in sub_map for c in suffix)
        has_sup = any(c in sup_map for c in suffix)
        if not (has_sub or has_sup):
            return match.group(0)
        
        if has_sub and not has_sup:
            sub_str = "".join(sub_map.get(c, c) for c in suffix)
            return f"{base}$_{{{sub_str}}}$"
        elif has_sup and not has_sub:
            sup_str = "".join(sup_map.get(c, c) for c in suffix)
            return f"{base}$^{{{sup_str}}}$"
        else:
            # Mixed suffix (unlikely but handle)
            converted = ""
            for c in suffix:
                if c in sub_map:
                    converted += f"_{{{sub_map[c]}}}"
                elif c in sup_map:
                    converted += f"^{{{sup_map[c]}}}"
                else:
                    converted += c
            return f"{base}${converted}$"

    text = re.sub(r'([A-Za-z]+)([₀₁₂₃₄₅₆₇₈₉ₑₓᵧ⁰¹²³⁴⁵⁶⁷⁸⁹⁺⁻\.]+)', repl_suffix, text)

    # Clean up double math markers if any were created adjacent to each other
    # e.g. $t_{1/2}$ และ $N_0$ -> no problem.
    # but $a$$b$ -> $ab$.
    text = re.sub(r'\$\$\$', r'$', text) # Triple dollars
    text = re.sub(r'\$\$(?!\$)', r'$$', text) # Double dollars outside display math is fine or keep
    
    return text

def process_math_blocks(text):
    # Split by $$ (display math)
    parts_display = text.split('$$')
    new_parts_display = []
    for idx_display, part_display in enumerate(parts_display):
        if idx_display % 2 == 1:
            # Inside display math block
            new_parts_display.append(replace_inside_math(part_display))
        else:
            # Outside display math, split by $ (inline math)
            parts_inline = part_display.split('$')
            new_parts_inline = []
            for idx_inline, part_inline in enumerate(parts_inline):
                if idx_inline % 2 == 1:
                    # Inside inline math block
                    new_parts_inline.append(replace_inside_math(part_inline))
                else:
                    # Outside math block (plain text)
                    new_parts_inline.append(replace_outside_math(part_inline))
            new_parts_display.append('$'.join(new_parts_inline))
    return '$$'.join(new_parts_display)

def process_markdown_table_block(table_rows):
    if len(table_rows) < 2:
        return "\n".join(table_rows)
        
    # Parse rows
    parsed_rows = []
    for row in table_rows:
        cells = [c.strip() for c in row.split('|')[1:-1]]
        parsed_rows.append(cells)
        
    header_row = parsed_rows[0]
    separator_row = parsed_rows[1]
    body_rows = parsed_rows[2:]
    
    # Check if separator row is valid
    def is_sep_cell(c):
        c = c.strip()
        if not c:
            return True
        return re.match(r'^[\s\-:\\\w]+$', c) is not None and ('-' in c or 'hrulefill' in c)
        
    is_separator = all(is_sep_cell(c) for c in separator_row)
    if not is_separator:
        return "\n".join(table_rows)
        
    # Determine column alignments
    col_aligns = []
    for c in separator_row:
        if c.startswith(':') and c.endswith(':'):
            col_aligns.append('c')
        elif c.endswith(':'):
            col_aligns.append('r')
        elif c.startswith(':'):
            col_aligns.append('l')
        else:
            col_aligns.append('l') # Default to left alignment
            
    col_spec = "|" + "|".join(col_aligns) + "|"
    
    # Format header row
    header_cells = [f"\\textbf{{{c}}}" for c in header_row]
    header_line = " & ".join(header_cells) + " \\\\ \\hline"
    
    # Format body rows
    body_lines = []
    for row in body_rows:
        # Match column count of header
        if len(row) < len(header_row):
            row = row + [""] * (len(header_row) - len(row))
        elif len(row) > len(header_row):
            row = row[:len(header_row)]
        body_lines.append(" & ".join(row) + " \\\\ \\hline")
        
    latex_table = []
    latex_table.append("\\begin{table}[h!]")
    latex_table.append("\\centering")
    latex_table.append(f"\\resizebox{{\\textwidth}}{{!}}{{")
    latex_table.append(f"\\begin{{tabular}}{{{col_spec}}}")
    latex_table.append("\\hline")
    latex_table.append("\\grayrow")
    latex_table.append(header_line)
    for line in body_lines:
        latex_table.append(line)
    latex_table.append("\\end{tabular}")
    latex_table.append("}")
    latex_table.append("\\end{table}")
    
    return "\n".join(latex_table)

def convert_markdown_tables(content):
    lines = content.split('\n')
    new_lines = []
    in_table = False
    table_rows = []
    
    for line in lines:
        stripped = line.strip()
        is_table_row = stripped.startswith('|') and stripped.endswith('|') and len(stripped) > 1
        
        if is_table_row:
            in_table = True
            table_rows.append(line) # keep original indentation/spacing
        else:
            if in_table:
                # Table ended, process table rows
                latex_table = process_markdown_table_block(table_rows)
                new_lines.extend(latex_table.split('\n'))
                table_rows = []
                in_table = False
            new_lines.append(line)
            
    if in_table:
        latex_table = process_markdown_table_block(table_rows)
        new_lines.extend(latex_table.split('\n'))
        
    return '\n'.join(new_lines)

def fix_file(file_path, convert_tables=False):
    print(f"Processing: {file_path}")
    with open(file_path, 'r', encoding='utf-8') as f:
        content = f.read()
        
    # 1. Process math conversions
    fixed_content = process_math_blocks(content)
    
    # 2. Fix \mum (undefined) -> \mu\text{m} in math mode
    fixed_content = re.sub(r'\\mum\b', r'\\mu\\text{m}', fixed_content)
    
    # 3. Replace unrenderable ᴬ character (U+1D2C) with ^A in math context or plain text
    fixed_content = fixed_content.replace('ᴬ', '$^{A}$')
    
    # 4. Convert markdown tables if requested (only for .tex files)
    if convert_tables:
        fixed_content = convert_markdown_tables(fixed_content)
        
    # Write back if changed
    if content != fixed_content:
        with open(file_path, 'w', encoding='utf-8') as f:
            f.write(fixed_content)
        print(f"  Fixed and saved.")
    else:
        print(f"  No changes needed.")

def main():
    script_dir = os.path.dirname(os.path.abspath(__file__))
    project_root = os.path.join(script_dir, '..')
    
    latex_dir = os.path.join(project_root, 'latex', 'chapters')
    md_dir = os.path.join(project_root, 'src', 'md')
    
    # 1. Process LaTeX chapters
    print("=== Fixing LaTeX Chapter Files ===")
    tex_files = glob.glob(os.path.join(latex_dir, "chapter*.tex"))
    for file_path in sorted(tex_files):
        # Skip _original.tex and backup files
        if "_original" in file_path or ".bak" in file_path:
            continue
        fix_file(file_path, convert_tables=True)
        
    # 2. Process Markdown files
    print("\n=== Fixing Markdown Source Files ===")
    md_files = glob.glob(os.path.join(md_dir, "chapter_*.md"))
    for file_path in sorted(md_files):
        fix_file(file_path, convert_tables=False)

if __name__ == "__main__":
    main()
