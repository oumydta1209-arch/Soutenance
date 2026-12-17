with open('C:\\Users\\famara\\Documents\\Soutenance\\SenPME\\resources\\views\\dashboard\\pme\\profile.blade.php', 'r', encoding='utf-8') as f:
    content = f.read()

# Replace the complex old() call with a simpler one
old = """{{ old('gallery', is_array($pme->gallery) ? implode(', ', $pme->gallery) : ($pme->gallery ?? '')) }}"""

new = """{{ old('gallery') }}"""

if old in content:
    content = content.replace(old, new)
    with open('C:\\Users\\famara\\Documents\\Soutenance\\SenPME\\resources\\views\\dashboard\\pme\\profile.blade.php', 'w', encoding='utf-8') as f:
        f.write(content)
    print('Replaced old() call successfully')
else:
    print('Pattern not found')