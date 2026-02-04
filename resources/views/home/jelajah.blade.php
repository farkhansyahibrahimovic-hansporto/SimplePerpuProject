<!DOCTYPE html>
<html lang="id">
<head>
    <base href="/public">
    @include('home.assets.css')

    <style>
        :root {
            --primary: #7c3aed;
            --primary-dark: #5b21b6;
            --bg-page: #1e1e1e;
            --bg-card: #343535;
            --bg-input: #2a2a2a;
            --text-main: #ffffff;
            --text-muted: #cbd5e1;
            --border-soft: rgba(255,255,255,.08);
        }

        body {
            background: var(--bg-page);
            color: var(--text-main);
        }

        .section-gap {
            margin-bottom: 32px;
        }

        .search-filter {
            display: flex;
            align-items: center;
            gap: 12px;
            max-width: 980px;
        }

        .search-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            background: var(--bg-input);
            border-radius: 999px;
            padding: 6px 8px;
            border: 1px solid var(--border-soft);
        }

        .search-wrapper input {
            flex: 1;
            background: transparent;
            border: none;
            outline: none;
            color: #fff;
            padding: 10px 16px;
            font-size: 14px;
        }

        .icon-btn {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: none;
            cursor: pointer;
            font-size: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            background: var(--primary);
        }

        .icon-btn:hover {
            background: var(--primary-dark);
        }

        .filter-dropdown {
            position: relative;
        }

        .filter-btn {
            height: 42px;
            padding: 0 20px;
            border-radius: 999px;
            background: var(--bg-input);
            color: #fff;
            border: 1px solid var(--border-soft);
            cursor: pointer;
            font-size: 13px;
            display: flex;
            align-items: center;
        }

        .filter-menu {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            width: 240px;
            background: #2f2f2f;
            border-radius: 16px;
            padding: 14px;
            display: none;
            z-index: 50;
            border: 1px solid var(--border-soft);
        }

        .filter-dropdown.active .filter-menu {
            display: block;
        }

        .filter-menu label {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            color: #e5e7eb;
            margin-bottom: 10px;
            cursor: pointer;
        }

        .filter-menu input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: var(--primary);
        }

        .book-card {
            background: var(--bg-card);
            border-radius: 20px;
            padding: 22px;
            display: flex;
            gap: 20px;
            border: 1px solid var(--border-soft);
            height: 100%;
        }

        .book-cover {
            width: 150px;
            flex-shrink: 0;
        }

        .book-cover img {
            width: 100%;
            height: auto;
            border-radius: 14px;
            object-fit: cover;
            display: block;
        }

        .book-title {
            font-size: 18px;
            margin: 0;
        }

        .category-badge {
            font-size: 12px;
            background: rgba(124,58,237,.15);
            padding: 4px 12px;
            border-radius: 999px;
            color: #ddd6fe;
        }

        .author {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 10px 0;
        }

        .author img {
            width: 36px;
            height: 36px;
            border-radius: 50%;
        }

        .author small {
            color: var(--text-muted);
        }

        .book-desc {
            font-size: 14px;
            color: var(--text-muted);
            margin-bottom: 10px;
        }

        .stok-text {
            font-size: 13px;
            margin-bottom: 14px;
        }

        .stok-text span {
            color: var(--primary);
            font-weight: 600;
        }

        .stok-habis span {
            color: #ef4444;
        }

        .book-actions {
            display: flex;
            gap: 10px;
            margin-top: auto;
        }

        .btn-detail,
        .btn-pinjam {
            padding: 8px 22px;
            border-radius: 999px;
            text-decoration: none;
            font-size: 13px;
        }

        .btn-detail {
            border: 1px solid var(--primary);
            color: var(--primary);
        }

        .btn-detail:hover {
            background: var(--primary);
            color: #fff;
        }

        .btn-pinjam {
            background: var(--primary);
            color: #fff;
        }

        .btn-pinjam:hover {
            background: var(--primary-dark);
        }
    </style>
</head>

<body>

@include('home.assets.header')

<div class="currently-market">
    <div class="container">

        <div class="section-gap">
            <form action="{{ url('jelajah') }}" method="get">
                <div class="search-filter">
                    <div class="search-wrapper">
                        <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari judul buku atau penulis">
                        <button class="icon-btn">⌕</button>
                    </div>

                    <a href="{{ url('jelajah') }}" class="icon-btn">⟳</a>

                    <div class="filter-dropdown">
                        <div class="filter-btn">Kategori</div>
                        <div class="filter-menu">
                            <label>
                                <input type="checkbox" name="kategori[]" value="all"
                                {{ !request()->has('kategori') || in_array('all', (array)request('kategori')) ? 'checked' : '' }}>
                                Semua Buku
                            </label>

                            @foreach ($kategori as $k)
                                <label>
                                    <input type="checkbox" name="kategori[]" value="{{ $k->id }}"
                                    {{ request()->has('kategori') && in_array($k->id, (array)request('kategori')) ? 'checked' : '' }}>
                                    {{ $k->tema_kategori }}
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="row section-gap">
            @forelse ($data as $d)
                <div class="col-lg-6 mb-4">
                    <div class="book-card">
                        <div class="book-cover">
                            <img src="buku/{{ $d->gambar_buku }}" alt="{{ $d->judul }}">
                        </div>

                        <div class="d-flex flex-column w-100">
                            <h4 class="book-title">{{ $d->judul }}</h4>

                            <div class="d-flex flex-wrap gap-2 mt-1">
                                @forelse ($d->kategoris as $kat)
                                    <span class="category-badge">{{ $kat->tema_kategori }}</span>
                                @empty
                                    <span class="category-badge">Tanpa Kategori</span>
                                @endforelse
                            </div>

                            <div class="author">
                                <img src="penulis/{{ $d->gambar_penulis }}">
                                <small>{{ $d->nama_penulis }}</small>
                            </div>

                            <p class="book-desc">
                                {{ Str::limit($d->deskripsi, 90) }}
                            </p>

                            @if($d->stok > 0)
                                <div class="stok-text">
                                    Stok tersedia: <span>{{ $d->stok }}</span>
                                </div>
                            @else
                                <div class="stok-text stok-habis">
                                    Stok: <span>Habis</span>
                                </div>
                            @endif

                            <div class="book-actions">
                                <a href="{{ url('detail_buku', $d->id) }}" class="btn-detail">Detail</a>
                                @if ($d->stok > 0)
                                    <a href="{{ url('pinjam_buku', $d->id) }}" class="btn-pinjam">Pinjam</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p style="text-align:center;margin-top:60px;">Data buku belum tersedia</p>
            @endforelse
        </div>

    </div>
</div>

@include('home.assets.footer')

<script>
    const dropdown = document.querySelector('.filter-dropdown')
    const btn = dropdown.querySelector('.filter-btn')

    btn.onclick = e => {
        e.stopPropagation()
        dropdown.classList.toggle('active')
    }

    document.onclick = () => dropdown.classList.remove('active')

    document.querySelectorAll('.filter-menu input').forEach(cb => {
        cb.onchange = () => cb.closest('form').submit()
    })
</script>

</body>
</html>
