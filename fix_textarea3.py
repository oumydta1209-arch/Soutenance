with open('C:\\Users\\famara\\Documents\\Soutenance\\SenPME\\resources\\views\\dashboard\\pme\\profile.blade.php', 'r', encoding='utf-8') as f:
    content = f.read()

# Replace the textarea at line 716 with a simpler version
# Exact pattern from the file
old = "                        <textarea name=\"gallery\" class=\"form-control\" rows=\"4\" placeholder=\"https://...jpg, https://...jpg\">{{ old('gallery', is_array($pme->gallery) ? implode(', ', $pme->gallery) : ($pme->gallery ?? '')) }}</textarea>"

new = "                        <textarea name=\"gallery\" class=\"form-control\" rows=\"4\" placeholder=\"https://...jpg, https://...jpg\">{{ old('gallery') }}</textarea>"

if old in content:
    content = content.replace(old, new)
    with open('C:\\Users\\famara\\Documents\\Soutenance\\SenPME\\resources\\views\\dashboard\\pme\\profile.blade.php', 'w', encoding='utf-8') as f:
        f.write(content)
    print('Replaced textarea successfully')
else:
    print('Pattern not found')
    # Show first 100 chars
    idx = content.find('<textarea name=\"gallery\"')
    if idx != -1:
        print('Found at index:', idx)
        print(content[idx:idx+150])