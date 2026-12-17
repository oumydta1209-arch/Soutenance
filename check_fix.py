with open('C:\\Users\\famara\\Documents\\Soutenance\\SenPME\\resources\\views\\dashboard\\pme\\profile.blade.php', 'r', encoding='utf-8') as f:
    content = f.read()

old_pattern = "old('gallery', is_array"
new_pattern = "old('gallery')"

if old_pattern in content:
    print('Old pattern still exists')
else:
    print('Old pattern removed')

if new_pattern in content:
    print('New pattern exists')
else:
    print('New pattern not found')