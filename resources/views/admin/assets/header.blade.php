<header class="header">
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid d-flex align-items-center justify-content-between">

            <div class="navbar-header d-flex align-items-center">
                <a href="{{ url('/admin') }}" class="navbar-brand">
                    <div class="brand-text brand-big visible text-uppercase">
                        <strong class="text-primary">ADMIN</strong><strong>PERPUS</strong>
                    </div>
                    <div class="brand-text brand-sm">
                        <strong class="text-primary">D</strong><strong>A</strong>
                    </div>
                </a>

                <button class="sidebar-toggle">
                    <i class="fa fa-long-arrow-left"></i>
                </button>
            </div>

            <div class="right-menu list-inline no-margin-bottom">
                <div class="list-inline-item admin-menu">
                    <button class="admin-trigger" onclick="toggleAdminMenu()">
                        <span>Admin</span>
                        <span class="admin-arrow">▾</span>
                    </button>

                    <div class="admin-dropdown" id="adminMenu">
                        <a href="{{ route('profile.show') }}">Profile</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit">Logout</button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </nav>
</header>

<style>
.text-primary {
    color: #7c3aed !important;
}

.admin-menu {
    position: relative;
}

.admin-trigger {
    background: transparent;
    border: 1.5px solid rgba(124,58,237,.6);
    color: #fff;
    padding: 6px 16px;
    border-radius: 20px;
    cursor: pointer;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 6px;
}

.admin-trigger:hover {
    background: rgba(124,58,237,.12);
}

.admin-arrow {
    font-size: 12px;
}

.admin-dropdown {
    position: absolute;
    right: 0;
    top: 120%;
    background: #2f333a;
    border-radius: 10px;
    min-width: 160px;
    box-shadow: 0 10px 25px rgba(0,0,0,.25);
    opacity: 0;
    transform: translateY(-8px);
    pointer-events: none;
    transition: .2s ease;
    overflow: hidden;
    z-index: 999;
}

.admin-dropdown.show {
    opacity: 1;
    transform: translateY(0);
    pointer-events: auto;
}

.admin-dropdown a,
.admin-dropdown button {
    display: block;
    width: 100%;
    padding: 11px 16px;
    background: transparent;
    border: none;
    color: #ddd;
    text-align: left;
    font-size: 14px;
    cursor: pointer;
}

.admin-dropdown a:hover,
.admin-dropdown button:hover {
    background: rgba(124,58,237,.18);
    color: #fff;
}
</style>

<script>
function toggleAdminMenu() {
    document.getElementById('adminMenu').classList.toggle('show')
}

document.addEventListener('click', function(e) {
    if (!e.target.closest('.admin-menu')) {
        document.getElementById('adminMenu').classList.remove('show')
    }
})
</script>
