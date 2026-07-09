import os

filepath = '/Applications/XAMPP/xamppfiles/htdocs/new_book2026/fundamental_physics_handout/src/md/chapter_04.md'

with open(filepath, 'r', encoding='utf-8') as f:
    lines = f.readlines()

print(f"Total lines read: {len(lines)}")

# Let's inspect specific lines to confirm they match our expectation
print("Line 416 (0-indexed 415):", lines[415].strip())
print("Line 453 (0-indexed 452):", lines[452].strip())
print("Line 770 (0-indexed 769):", lines[769].strip())

part1 = lines[0:415]
part2 = lines[415:452]
part2[0] = part2[0].replace('## 4.12', '## 4.5')

part3 = lines[769:]
part3[0] = part3[0].replace('## 4.13', '## 4.6')

new_content = "".join(part1 + part2 + part3)

with open(filepath, 'w', encoding='utf-8') as f:
    f.write(new_content)

print("Chapter 4 Markdown fixed successfully!")
