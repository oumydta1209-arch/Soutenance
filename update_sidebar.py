with open('C:\\Users\\famara\\Documents\\Soutenance\\SenPME\\resources\\views\\dashboard\\pme\\profile.blade.php', 'r', encoding='utf-8') as f:
    content = f.read()

# Add social links trigger after the messages link in sidebar
old_sidebar_end = """    <a class="nav-link" href="{{ route('messages.index') }}"><i class="fa-regular fa-envelope"></i> Messages</a>
@endsection"""

new_sidebar_end = """    <a class="nav-link" href="{{ route('messages.index') }}"><i class="fa-regular fa-envelope"></i> Messages</a>
    <a class="nav-link" href="#social-modal" data-bs-toggle="modal"><i class="fa-brands fa-square-x-twitter"></i> Réseaux sociaux</a>
@endsection"""

if old_sidebar_end in content:
    content = content.replace(old_sidebar_end, new_sidebar_end)
    with open('C:\\Users\\famara\\Documents\\Soutenance\\SenPME\\resources\\views\\dashboard\\pme\\profile.blade.php', 'w', encoding='utf-8') as f:
        f.write(content)
    print('Sidebar updated successfully')
else:
    print('Old sidebar text not found')