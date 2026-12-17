with open('C:\\Users\\famara\\Documents\\Soutenance\\SenPME\\resources\\views\\dashboard\\pme\\profile.blade.php', 'r', encoding='utf-8') as f:
    content = f.read()

# Replace the broken textarea line
old = "                        <textarea name=\"gallery\" class=\"form-control\" rows=\"4\" placeholder=\"https://...jpg, https://...jpg\">{{ old('gallery')(', ', \$pme->gallery) : (\$pme->gallery ?? '')) }}</textarea>"

new = "                        <textarea name=\"gallery\" class=\"form-control\" rows=\"4\" placeholder=\"https://...jpg, https://...jpg\" disabled>{{ old('gallery') }}</textarea>"

if old in content:
    content = content.replace(old, new)
    print('Replaced broken textarea')
else:
    print('Pattern not found')
    # Try simpler search
    if '<textarea name=\"gallery\"' in content:
        print('Found textarea')
    else:
        print('Textarea not found')

with open('C:\\Users\\famara\\Documents\\Soutenance\\SenPME\\resources\\views\\dashboard\\pme\\profile.blade.php', 'w', encoding='utf-8') as f:
    f.write(content)