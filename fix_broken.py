with open('C:\\Users\\famara\\Documents\\Soutenance\\SenPME\\resources\\views\\dashboard\\pme\\profile.blade.php', 'r', encoding='utf-8') as f:
    content = f.read()

# Fix the broken line - replace the partial old() call
old = "={{ old('gallery') ? implode(', ', \$pme->gallery) : (\$pme->gallery ?? '')) }}"

new = "={{ old('gallery') }}"

if old in content:
    content = content.replace(old, new)
    print('Fixed the broken line')
else:
    print('Pattern not found')

# Try another pattern
old2 = "old('gallery') ? implode"
if old2 in content:
    content = content.replace(old2, "old('gallery')")
    print('Fixed second pattern')

with open('C:\\Users\\famara\\Documents\\Soutenance\\SenPME\\resources\\views\\dashboard\\pme\\profile.blade.php', 'w', encoding='utf-8') as f:
    f.write(content)

# Verify
import re
# Check for the problematic pattern
if "old('gallery') ? implode" in content:
    print('Still has broken pattern')
else:
    print('Broken pattern fixed')
"