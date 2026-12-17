with open('C:\\Users\\famara\\Documents\\Soutenance\\SenPME\\resources\\views\\dashboard\\pme\\profile.blade.php', 'r', encoding='utf-8') as f:
    content = f.read()

# Add social links modal before @endsection
old_end = """@endif
@endsection"""

new_end = """@endif
@endsection

<!-- Social Links Modal -->
<div class="modal fade" id="social-modal" tabindex="-1" aria-labelledby="social-modal-label" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            @include('dashboard.pme.edit-social-links', ['pme' => $pme])
        </div>
    </div>
</div>"""

if old_end in content:
    content = content.replace(old_end, new_end)
    with open('C:\\Users\\famara\\Documents\\Soutenance\\SenPME\\resources\\views\\dashboard\\pme\\profile.blade.php', 'w', encoding='utf-8') as f:
        f.write(content)
    print('Modal added successfully')
else:
    print('Old end text not found')
    # Show what's at the end
    print('Last 50 chars:', repr(content[-50:]))