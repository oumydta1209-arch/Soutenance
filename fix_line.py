#!/usr/bin/env python3
with open('C:\\Users\\famara\\Documents\\Soutenance\\SenPME\\resources\\views\\dashboard\\pme\\profile.blade.php', 'r', encoding='utf-8') as f:
    content = f.read()

# Replace the broken gallery line
# The exact string from the file (note the backslash-escaped single quotes in repr, 
# but in the actual file they are just regular single quotes)
old = "                        <textarea name=\"gallery\" class=\"form-control\" rows=\"4\" placeholder=\"https://...jpg, https://...jpg\">{{ old('gallery')(', ', \$pme->gallery) : (\$pme->gallery ?? '')) }}</textarea>"

new = "                        <textarea name=\"gallery\" class=\"form-control\" rows=\"4\" placeholder=\"https://...jpg, https://...jpg\">{{ old('gallery') }}</textarea>"

print('Old string found:', old in content)
print('New string:', new)

if old in content:
    content = content.replace(old, new)
    with open('C:\\Users\\famara\\Documents\\Soutenance\\SenPME\\resources\\views\\dashboard\\pme\\profile.blade.php', 'w', encoding='utf-8') as f:
        f.write(content)
    print('Replaced successfully')
else:
    print('Pattern not found')
    # Debug: show what's at the location
    idx = content.find('name=\"gallery\"')
    if idx != -1:
        print('Found at index', idx)
        print('Context:', content[idx:idx+150])