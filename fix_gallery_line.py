#!/usr/bin/env python3
import re

with open('C:\\Users\\famara\\Documents\\Soutenance\\SenPME\\resources\\views\\dashboard\\pme\\profile.blade.php', 'r', encoding='utf-8') as f:
    content = f.read()

# Replace the broken gallery textarea line
# Current broken line (line 712):
# <textarea name="gallery" class="form-control" rows="4" placeholder="https://...jpg, https://...jpg">{{ old('gallery')(', ', $pme->gallery) : ($pme->gallery ?? '')) }}</textarea>
# Replace with:
# <textarea name="gallery" class="form-control" rows="4" placeholder="https://...jpg, https://...jpg">{{ old('gallery') }}</textarea>

# Use regex to find and replace
pattern = r'<textarea name="gallery" class="form-control" rows="4" placeholder="https://\\.\\.\\.jpg, https://\\.\\.\\.jpg">{{ old\\(\'gallery\'\\\', \\', \\$pme->gallery\\\\) : \\("$pme->gallery ?? \\'\\'")\\)\\)</textarea>'
replacement = '<textarea name="gallery" class="form-control" rows="4" placeholder="https://...jpg, https://...jpg">{{ old(\'gallery\') }}</textarea>'

# Try simpler approach - just replace the specific broken text
old_text = 'old' + chr(39) + 'gallery' + chr(39) + '(\', \', $pme->gallery) : ($pme->gallery ?? \'\'))'
new_text = "old('gallery')"

if old_text in content:
    content = content.replace(old_text, new_text)
    print('Replaced with simple old(gallery)')
else:
    print('Pattern not found')
    # Try to find the gallery textarea
    if 'name="gallery"' in content:
        print('Gallery textarea found')
    else:
        print('Gallery textarea not found')

with open('C:\\Users\\famara\\Documents\\Soutenance\\SenPME\\resources\\views\\dashboard\\pme\\profile.blade.php', 'w', encoding='utf-8') as f:
    f.write(content)
print('Done')