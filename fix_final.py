with open('C:\\Users\\famara\\Documents\\Soutenance\\SenPME\\resources\\views\\dashboard\\pme\\profile.blade.php', 'r', encoding='utf-8') as f:
    content = f.read()

# Replace the broken textarea with a simple static version
old = "                        <textarea name=\"gallery\" class=\"form-control\" rows=\"4\" placeholder=\"https://...jpg, https://...jpg\">{{ old('gallery')(', ', \$pme->gallery) : (\$pme->gallery ?? '')) }}</textarea>"

new = "                        <textarea name=\"gallery\" class=\"form-control\" rows=\"4\" placeholder=\"https://...jpg, https://...jpg\" value=\"---\"></textarea>"

if old in content:
    content = content.replace(old, new)
    print('Replaced broken textarea')
else:
    print('Pattern not found')
    # Try to find the textarea
    idx = content.find('<textarea name=\"gallery\"')
    if idx != -1:
        print('Found textarea at index', idx)
        print(content[idx:idx+150])

with open('C:\\Users\\famara\\Documents\\Soutenance\\SenPME\\resources\\views\\dashboard\\pme\\profile.blade.php', 'w', encoding='utf-8') as f:
    f.write(content)