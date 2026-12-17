with open('C:\\Users\\famara\\Documents\\Soutenance\\SenPME\\resources\\views\\dashboard\\pme\\profile.blade.php', 'r', encoding='utf-8') as f:
    content = f.read()

# Replace the broken gallery textarea completely
# The broken line is:
# <textarea name="gallery" class="form-control" rows="4" placeholder="https://...jpg, https://...jpg">{{ old('gallery')(', ', $pme->gallery) : ($pme->gallery ?? '')) }}</textarea>
# We'll replace it with a simple disabled textarea

old = """<textarea name="gallery" class="form-control" rows="4" placeholder="https://...jpg, https://...jpg">{{ old('gallery')(', ', $pme->gallery) : ($pme->gallery ?? '')) }}</textarea>"""

new = """<textarea name="gallery" class="form-control" rows="4" placeholder="https://...jpg, https://...jpg" disabled value="{{ old('gallery') }}"></textarea>"""

if old in content:
    content = content.replace(old, new)
    print('Replaced broken textarea')
else:
    print('Pattern not found - showing first 200 chars of content around gallery:')
    idx = content.find('<textarea name="gallery"')
    if idx != -1:
        print(content[idx:idx+200])

with open('C:\\Users\\famara\\Documents\\Soutenance\\SenPME\\resources\\views\\dashboard\\pme\\profile.blade.php', 'w', encoding='utf-8') as f:
    f.write(content)