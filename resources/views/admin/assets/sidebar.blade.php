<nav id="sidebar">
    <div class="sidebar-header d-flex align-items-center">
        <div class="avatar">
            <img src="{{ asset('Admin-assets/img/photos/admin.jpeg') }}" alt="Admin" class="img-fluid rounded-circle">
        </div>
        <div class="title">
            <h1 class="h5">Aetmin</h1>
            <p>Simple Perpus</p>
        </div>
    </div>

    <span class="heading">Main</span>

    <ul class="list-unstyled">
        <li class="{{ request()->is('home') ? 'active' : '' }}">
            <a href="{{ url('home') }}">
                <i class="icon-home"></i>
                Beranda
            </a>
        </li>

        <li class="{{ request()->is('pengguna') ? 'active' : '' }}">
            <a href="{{ url('pengguna') }}">
                <i class="icon-user"></i>
                Pengguna
            </a>
        </li>

        <li class="{{ request()->is('halaman_kategori') ? 'active' : '' }}">
            <a href="{{ url('halaman_kategori') }}">
                <i class="icon-grid"></i>
                Kategori
            </a>
        </li>

        <li class="{{ request()->is('lihat_buku') ? 'active' : '' }}">
            <a href="{{ url('lihat_buku') }}">
                <i class="icon-paper-and-pencil"></i>
                Buku
            </a>
        </li>

        <li class="{{ request()->is('permintaan_pinjam') ? 'active' : '' }}">
            <a href="{{ url('permintaan_pinjam') }}">
                <i class="icon-paper-and-pencil"></i>
                Peminjaman
            </a>
        </li>

        <li class="{{ request()->is('riwayat_pinjam') ? 'active' : '' }}">
            <a href="{{ url('riwayat_pinjam') }}">
                <i class="icon-paper-and-pencil"></i>
                Riwayat Pinjam
            </a>
        </li>
    </ul>
    
        <li class="{{ request()->is('unban') ? 'active' : '' }}">
            <a href="{{ url('unban') }}">
                <i class="icon-paper-and-pencil"></i>
                Pengajuan Banding
            </a>
        </li>
    </ul>
</nav>

<style>
#sidebar {
    background: #2b2f36;
}

#sidebar ul li {
    position: relative;
}

#sidebar ul li::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    height: 100%;
    width: 4px;
    background: transparent;
    transition: .25s;
}

#sidebar ul li.active::before {
    background: #7c3aed;
}

#sidebar ul li a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 20px;
    color: #cfd2da;
    transition: .25s;
}

#sidebar ul li a i {
    font-size: 18px;
    color: #9aa0aa;
    min-width: 20px;
    text-align: center;
}

#sidebar ul li.active > a {
    background: rgba(124,58,237,.25);
    color: #ffffff;
}

#sidebar ul li.active > a i {
    color: #ffffff;
}

#sidebar ul li a:hover {
    background: rgba(124,58,237,.15);
    color: #ffffff;
}

#sidebar ul li a:hover i {
    color: #ffffff;
}
</style>
