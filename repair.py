#!/usr/bin/env python3
import re

with open('C:\\Users\\famara\\Documents\\Soutenance\\SenPME\\resources\\views\\dashboard\\pme\\profile.blade.php', 'r', encoding='utf-8') as f:
    content = f.read()

# Find the broken gallery textarea and replace it
# Pattern: <textarea name="gallery" class="form-control" rows="4" placeholder="https://...jpg, https://...jpg">{{ old('gallery')(', ', $pme->gallery) : ($pme->gallery ?? '')) }}</textarea>
# Replace with: <textarea name="gallery" class="form-control" rows="4" placeholder="https://...jpg, https://...jpg" disabled>{{ old('gallery') }}</textarea>

old_pattern = '''<textarea name="gallery" class="form-control" rows="4" placeholder="https://...jpg, https://...jpg">{{ old('gallery')(', ', $pme->gallery) : ($pme->gallery ?? '')) }}</textarea>'''

new_pattern = '''<textarea name="gallery" class="form-control" rows="4" placeholder="https://...jpg, https://...jpg" disabled>{{ old('gallery') }}</textarea>'''

if old_pattern in content:
    content = content.replace(old_pattern, new_pattern)
    print('Replaced broken textarea')
else:
    print('Pattern not found')
    # Try to find what's there
    idx = content.find('name="gallery"')
    if idx != -1:
        print('Found textarea at', idx)
        print('Context:', content[idx:idx+100])

with open('C:\\Users\\famara\\Documents\\Soutenance\\SenPME\\resources\\views\\dashboard\\pme\\profile.blade.php', 'w', encoding='utf-8') as f:
    f.write(content)

print('Done')