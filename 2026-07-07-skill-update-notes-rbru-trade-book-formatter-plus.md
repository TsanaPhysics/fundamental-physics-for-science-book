# บันทึกอัปเดตสกิล rbru-trade-book-formatter-plus

เอกสารนี้สรุปปัญหาทางเทคนิคที่พบจริงระหว่างจัดทำหนังสือ "ฟิสิกส์พื้นฐานสำหรับจุลชีววิทยา" (เล่มนำร่อง) และวิธีแก้ที่ยืนยันแล้วว่าใช้ได้ เพื่อให้นำไปปรับปรุงสกิล `rbru-trade-book-formatter-plus` ก่อนใช้ทำเล่มถัดไป (สิ่งแวดล้อม, คหกรรมศาสตร์)

**หมายเหตุสำคัญ**: ไม่สามารถแก้ไขไฟล์สกิลได้โดยตรงในเซสชันนี้ (ไฟล์สกิลเป็น read-only cache) กรุณานำเนื้อหาด้านล่างไปปรับปรุงผ่าน Settings > Capabilities หรือใช้สกิล `skill-creator` ในเซสชันที่รองรับการแก้ไขสกิล

## 1. แพ็กเกจ LaTeX ที่ style_template.sty ขาดไป (ต้องเพิ่ม)

`references/style_template.sty` ปัจจุบันไม่มี 3 แพ็กเกจนี้ ซึ่งจำเป็นทันทีที่เนื้อหามีสมการคำนวณ (`\text{}` ที่มีภาษาไทยในสมการ) หรือมีตาราง:

```latex
\RequirePackage{amsmath, amssymb}   % จำเป็นสำหรับ \text{} ในสมการ (ไม่มี = "Undefined control sequence")
\RequirePackage{array}              % จำเป็นสำหรับคอลัมน์ตาราง p{width} ที่ตัดคำอัตโนมัติ
```

เพิ่ม `positioning` เข้าไปในบรรทัด tikzlibrary เดิม:

```latex
\usetikzlibrary{shapes.geometric,arrows.meta,positioning}
```

(`positioning` จำเป็นสำหรับ syntax แบบ `above left=1pt and 1pt of nodeName` ที่ใช้วางป้ายกำกับข้าง node ไม่งั้นจะได้ error "Unknown operator `a` or `an`")

## 2. ตารางจาก pandoc pipe table ล้นขอบหน้าเสมอ ถ้าไม่แก้คอลัมน์

ปัญหาที่เจอจริง: pandoc แปลงตาราง markdown แบบ pipe table เป็น `\begin{longtable}[]{@{}lll@{}}` (คอลัมน์ `l` ธรรมดา ไม่มีความกว้างกำกับ) ทำให้ข้อความภาษาไทยยาว ๆ ไม่ตัดคำและล้นออกนอกขอบหน้าโดยไม่มี error ใด ๆ ขึ้นเตือน (เห็นปัญหาได้จากภาพเท่านั้น)

**วิธีแก้ที่ยืนยันแล้ว**: รันสคริปต์ post-process หลัง pandoc แปลงทุกครั้ง เพื่อแปลง column spec จาก `{@{}lll@{}}` เป็นคอลัมน์ `p{width}` ที่ตัดคำอัตโนมัติ:

```python
import re, glob

def fix(text):
    def repl(m):
        colspec = m.group(1)
        letters = re.findall(r'[lcr]', colspec)
        n = len(letters)
        if n == 0:
            return m.group(0)
        total_width = 4.35  # นิ้ว ปลอดภัยสำหรับ text width ~4.65in ของหน้า 6x9
        colwidth = total_width / n
        cols = ''.join([f'>{{\\raggedright\\arraybackslash}}p{{{colwidth:.2f}in}}' for _ in letters])
        return '{' + cols + '}'
    return re.sub(r'\{(@\{\}[lcr]+@\{\})\}', repl, text)

for fname in glob.glob('chapters/*.tex'):
    text = open(fname, encoding='utf-8').read()
    new_text = fix(text)
    if new_text != text:
        open(fname, 'w', encoding='utf-8').write(new_text)
```

ควรบันทึกสคริปต์นี้เป็น `references/fix_tables.py` ในสกิล และเพิ่มขั้นตอน "รัน fix_tables.py หลัง pandoc ทุกครั้งที่มีตาราง" เข้าไปในขั้นตอนการทำงานหลักของสกิล (ระหว่างขั้นตอน 4 และ 5 ของ SKILL.md เดิม)

## 3. TikZ node ที่มีข้อความยาวต้องกำหนด `text width` ไม่ใช่แค่ `minimum width`

ปัญหาที่เจอจริง: กล่อง TikZ ที่ตั้งค่าแค่ `minimum width=2.6cm` (ไม่มี `text width`) จะไม่ตัดคำเมื่อข้อความยาวเกินความกว้างที่ตั้งไว้ กล่องจะขยายออกด้านข้างจนล้นขอบหน้าแทนที่จะขึ้นบรรทัดใหม่

**วิธีแก้**: ใช้ `text width=Xcm` แทนหรือร่วมกับ `minimum width` เสมอเมื่อ label มีโอกาสยาว:

```latex
node1/.style={draw=..., text width=2.3cm, minimum height=1.3cm, align=center, font=\thaifont\footnotesize}
```

## 4. บทนำแบบไม่มีเลข (chapter 0) ที่ต้องอยู่ก่อนบทที่ 1

รูปแบบที่ใช้ได้ผลดีสำหรับหนังสือที่มีบท "บทนำ" ก่อนเนื้อหาบทที่ 1: ใช้ `\chapter*{บทนำ: ...}` พร้อม `\addcontentsline{toc}{chapter}{...}` วางไว้ต้น `\mainmatter` ก่อน `\include` บทที่ 1 แทนที่จะใช้ `\setcounter{chapter}{-1}` แบบเอกสารต้นฉบับเดิม วิธีนี้ทำให้หัวข้อบทนำแสดงเป็นบรรทัดเดียวชิดขวา (ตามกฎ chapter* ของสไตล์เดิม) โดยไม่ต้องปรับ counter ให้ซับซ้อน ภาพ/ตารางในบทนี้จะถูกนับเป็น "0.1", "0.2" ตามปกติเพราะ chapter counter ยังเป็น 0 อยู่

## 5. ผลลัพธ์ที่ยืนยันแล้วว่าใช้งานได้จริง

- ฟอนต์ Sarabun ที่ merge ด้วย pyftmerge (ตาม `font_setup.md` เดิม) ใช้งานได้ดี ไม่ต้องแก้ไข
- โครงสร้าง 7 กล่องเนื้อหา (keyconcept, insight, application, worked, caution, protocol, homework) ใช้งานได้ดีทั้งหมด กล่อง `homework` ที่มีแบบฝึกหัด 10 ข้อ (ยาวเกิน 1 หน้า) แตกหน้าได้ถูกต้องเพราะมี `breakable` อยู่แล้วใน style เดิม ไม่ต้องแก้ไข

## สรุปการเปลี่ยนแปลงที่ต้องทำใน SKILL.md / style_template.sty

1. เพิ่ม `\RequirePackage{amsmath, amssymb}` และ `\RequirePackage{array}` ใน style_template.sty
2. เพิ่ม `positioning` ใน `\usetikzlibrary{...}`
3. เพิ่มไฟล์ `references/fix_tables.py` และขั้นตอน "รันหลัง pandoc ทุกครั้งที่มีตาราง" ใน SKILL.md
4. เพิ่มคำแนะนำ "ใช้ `text width` แทน `minimum width` เมื่อ TikZ node มีข้อความยาว" ในหัวข้อกล่องเนื้อหา/ภาพประกอบของ SKILL.md
5. เพิ่มตัวอย่างโครงสร้าง "บทนำแบบไม่มีเลขก่อนบทที่ 1" ในหัวข้อการปรับแต่งต่อเล่มของ SKILL.md
