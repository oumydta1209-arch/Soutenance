#!/usr/bin/env python3
with open('C:\\Users\\famara\\Documents\\Soutenance\\SenPME\\resources\\views\\dashboard\\pme\\profile.blade.php', 'r', encoding='utf-8') as f:
    content = f.read()

# Find and replace the broken gallery textarea line
# The broken content has: old('gallery')(', ', $pme->gallery)
# We want to replace the whole textarea with a simpler version

# Search for the specific broken pattern
search = "old('gallery')'
"

# Actually, let's just find the textarea and replace its content
idx = content.find('name="gallery"')
if idx != -1:
    # Get the line
    line_start = content.rfind('\n', 0, idx)
    line_end = content.find('\n', idx)
    line = content[line_start:line_end]
    print('Found line:', line[:100])
    
    # Replace the entire line with a simpler version
    new_line = '                        <textarea name="gallery" class="form-control" rows="4" placeholder="https://...jpg, https://...jpg" disabled>{{ old(\'gallery\') }}</textarea>'
    content = content.replace(line, new_line)
    
with open('C:\\Users\\famara\\Documents\\Soutenance\\SenPME\\resources\\views\\dashboard\\pme\\profile.blade.php', 'w', encoding='utf-8') as f:
    f.write(content)
    
print('Done')
"