with open('C:\\Users\\famara\\Documents\\Soutenance\\SenPME\\resources\\views\\dashboard\\pme\\profile.blade.php', 'r', encoding='utf-8') as f:
    content = f.read()

# Replace the broken gallery line
# Current: {{ old('gallery') ? implode(', ', $pme->gallery) : ($pme->gallery ?? '')) }}
# Target: {{ old('gallery') }}

import_pattern = "old('gallery') ? implode"
if import_pattern in content:
    content = content.replace(import_pattern, "old('gallery')")
    print('Replaced import pattern')

with open('C:\\Users\\famara\\Documents\\Soutenance\\SenPME\\resources\\views\\dashboard\\pme\\profile.blade.php', 'w', encoding='utf-8') as f:
    f.write(content)
    
# Verify
if "old('gallery') ? implode" in content:
    print('Still has issue')
else:
    print('Fixed')