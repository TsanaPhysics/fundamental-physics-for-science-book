import re, sys, glob

def fix(text):
    def repl(m):
        colspec = m.group(1)
        # colspec like @{}lll@{}  or @{}lccr@{}
        letters = re.findall(r'[lcr]', colspec)
        n = len(letters)
        if n == 0:
            return m.group(0)
        total_width = 4.35  # inches, safely within 4.65in text width
        colwidth = total_width / n
        cols = ''.join([f'>{{\\raggedright\\arraybackslash}}p{{{colwidth:.2f}in}}' for _ in letters])
        return '{' + cols + '}'
    new_text = re.sub(r'\{(@\{\}[lcr]+@\{\})\}', repl, text)
    return new_text

for fname in glob.glob('chapters/*.tex'):
    text = open(fname, encoding='utf-8').read()
    new_text = fix(text)
    if new_text != text:
        open(fname, 'w', encoding='utf-8').write(new_text)
        print('fixed table widths in', fname)
