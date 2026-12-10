@php
    $activeRole = session('role');
    $nextRole = $activeRole === 'admin' ? 'user' : 'admin';
    $nextRoleLabel = $nextRole === 'admin' ? 'Admin' : 'User';
    $email = session('email', '');
@endphp

<div class="profile-menu" data-profile-menu>
    <button
        type="button"
        class="profile-avatar"
        aria-label="Buka menu profil untuk {{ $email }}"
        aria-haspopup="true"
        aria-expanded="false"
        aria-controls="profile-dropdown"
        data-profile-toggle
    >{{ strtoupper(substr($email, 0, 1)) }}</button>
    <div class="profile-dropdown" id="profile-dropdown" hidden data-profile-dropdown>
        <div class="profile-menu-account">
            <span class="profile-menu-email">{{ $email }}</span>
            <span class="profile-menu-role">{{ $activeRole === 'admin' ? 'Admin' : 'User' }}</span>
        </div>
        <form action="{{ route('role.choose') }}" method="POST">
            @csrf
            <input type="hidden" name="role" value="{{ $nextRole }}">
            <button type="submit" class="profile-menu-action">Beralih ke {{ $nextRoleLabel }}</button>
        </form>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="profile-menu-action profile-menu-logout">Logout</button>
        </form>
    </div>
</div>

@once
    @push('scripts')
        <script>
            document.querySelectorAll('[data-profile-menu]').forEach((menu) => {
                const toggle = menu.querySelector('[data-profile-toggle]');
                const dropdown = menu.querySelector('[data-profile-dropdown]');

                const setOpen = (open) => {
                    toggle.setAttribute('aria-expanded', String(open));
                    dropdown.hidden = !open;

                    if (open) {
                        dropdown.querySelector('button').focus();
                    }
                };

                toggle.addEventListener('click', () => {
                    setOpen(toggle.getAttribute('aria-expanded') !== 'true');
                });

                document.addEventListener('click', (event) => {
                    if (!menu.contains(event.target)) {
                        setOpen(false);
                    }
                });

                document.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
                        setOpen(false);
                        toggle.focus();
                    }
                });
            });
        </script>
    @endpush
@endonce
