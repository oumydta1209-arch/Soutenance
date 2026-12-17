with open('C:\\Users\\famara\\Documents\\Soutenance\\SenPME\\resources\\views\\dashboard\\pme\\profile.blade.php', 'r', encoding='utf-8') as f:
    content = f.read()

# Replace ALL occurrences of the complex old() call for gallery
old = "old('gallery', is_array($pme->gallery)"
new = "old('gallery')"

count = 0
while old in content:
    content = content.replace(old, new, 1)  # Replace one at a time
    count += 1

print(f'Replaced {count} occurrences')

with open('C:\\Users\\famara\\Documents\\Soutenance\\SenPME\\resources\\views\\dashboard\\pme\\profile.blade.php', 'w', encoding='utf-8') as f:
    f.write(content)

# Verify
import re
remaining = len(re.findall(r"is_array\(\\$pme->gallery\)", content))
print(f'Remaining is_array references: {remaining}')