with open('C:\\Users\\famara\\Documents\\Soutenance\\SenPME\\resources\\views\\dashboard\\pme\\profile.blade.php', 'r', encoding='utf-8') as f:
    content = f.read()

# Find and replace the entire old() call for gallery
# Look for the pattern and replace the whole thing
old = "old('gallery')'"
# Actually we need to find the full expression and replace it

# Let's find where 'gallery' starts in the old() call
idx = content.find("old('gallery'")
if idx != -1:
    # Find the end - look for ))
    end_idx = content.find("))", idx)
    if end_idx != -1:
        # Replace from idx to end_idx+2
        replacement = "{{ old('gallery') }}"
        content = content[:idx] + replacement + content[end_idx+2:]
        print(f'Replaced from {idx} to {end_idx+2}')
        print(f'New content at that location: {{ placement.content[idx:idx+50] }}')
    
with open('C:\\Users\\famara\\Documents\\Soutenance\\SenPME\\resources\\views\\dashboard\\pme\\profile.blade.php', 'w', encoding='utf-8') as f:
    f.write(content)
    
# Verify
with open('C:\\Users\\famara\\Documents\\Soutenance\\SenPME\\resources\\views\\dashboard\\pme\\profile.blade.php', 'r', encoding='utf-8') as f:
    lines = f.readlines()
    print('Line 716:')
    print(lines[715][:200])