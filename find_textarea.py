with open('C:\\Users\\famara\\Documents\\Soutenance\\SenPME\\resources\\views\\dashboard\\pme\\profile.blade.php', 'r', encoding='utf-8') as f:
    content = f.read()

# Find the textarea at line 716 - look for the specific pattern
# We'll search for the old() call for gallery
search = "implode(', ', $pme->gallery)"
idx = content.find(search)
if idx != -1:
    print('Found implode at index:', idx)
    print('Context:')
    print(content[idx-50:idx+100])
else:
    print('implode not found')
    
# Also try to find the exact textarea
search2 = '<textarea name=\"gallery\"'
idx2 = content.find(search2)
if idx2 != -1:
    print('Found textarea at index:', idx2)
    print('Context:')
    print(content[idx2-10:idx2+200])