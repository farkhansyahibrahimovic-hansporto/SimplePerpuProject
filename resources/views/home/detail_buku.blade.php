<!DOCTYPE html>
<html lang="id">
<head>
    <base href="/public">
    @include('home.assets.css')

    <style>
        :root {
            --primary: #7c3aed;
            --primary-dark: #5b21b6;
            --bg-dark: #1e1e1e;
            --card-dark: #343535;
            --text-light: #e5e7eb;
            --text-muted: #9ca3af;
        }

        html, body {
            margin: 0;
            padding: 0;
            background: var(--bg-dark);
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .detail-wrapper {
            padding: 120px 0 100px;
        }

        .detail-card {
            background: var(--card-dark);
            border-radius: 22px;
            padding: 32px;
            border: 1px solid rgba(255,255,255,.08);
            box-shadow: 0 10px 28px rgba(0,0,0,.25);
            margin-top: 20px;
        }

        .book-cover-wrapper {
            width: 82%;
            margin: 0 auto;
        }

        .detail-cover {
            width: 100%;
            height: auto;
            display: block;
            object-fit: contain;
            border-radius: 14px;
        }

        .detail-label {
            font-size: 12px;
            color: var(--text-muted);
            margin-bottom: 4px;
        }

        .detail-value {
            font-size: 24px;
            font-weight: 600;
            color: #ffffff;
            line-height: 1.3;
            margin-bottom: 6px;
        }

        .book-kategori {
            display: inline-block;
            font-size: 12px;
            padding: 4px 14px;
            border-radius: 999px;
            background: rgba(124,58,237,0.15);
            color: #c4b5fd;
            margin-bottom: 14px;
        }

        .author {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 6px;
        }

        .author img {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            object-fit: cover;
        }

        .author-info span {
            font-size: 12px;
            color: var(--text-muted);
        }

        .author-info strong {
            font-size: 15px;
            color: #ffffff;
            display: block;
            font-weight: 500;
        }

        .divider {
            height: 1px;
            margin: 22px 0;
            background: rgba(255,255,255,.08);
        }

        .stok-text {
            font-size: 14px;
            color: var(--text-light);
        }

        .stok-text span {
            color: var(--primary);
            font-weight: 600;
        }

        .stok-text.habis span {
            color: #f87171;
        }

        .desc-title {
            margin-top: 20px;
            font-size: 13px;
            color: var(--text-muted);
        }

        .desc-text {
            color: #d1d5db;
            line-height: 1.75;
            font-size: 15px;
            margin-top: 8px;
        }

        .action-btns {
            margin-top: 32px;
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }

        .btn-back {
            padding: 12px 28px;
            border-radius: 999px;
            background: transparent;
            border: 1px solid var(--primary);
            color: var(--primary);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: background .2s, color .2s;
        }

        .btn-back:hover {
            background: var(--primary);
            color: #ffffff;
        }

        .btn-pinjam {
            padding: 12px 34px;
            border-radius: 999px;
            background: var(--primary);
            color: #ffffff;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: background .2s;
            box-shadow: 0 4px 14px rgba(124,58,237,.35);
        }

        .btn-pinjam:hover {
            background: var(--primary-dark);
        }

        footer {
            background: var(--bg-dark);
            padding: 24px 0;
        }

        @media (max-width: 768px) {
            .book-cover-wrapper {
                width: 65%;
            }
        }
    </style>
</head>

<body>

@include('home.assets.header')

<div class="detail-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="detail-card">
                    <div class="row align-items-center">

                        <div class="col-md-5 mb-4 mb-md-0">
                            <div class="book-cover-wrapper">
                                <img src="buku/{{ $buku->gambar_buku }}" class="detail-cover">
                            </div>
                        </div>

                        <div class="col-md-7">

                            <div class="detail-label">Judul Buku</div>
                            <div class="detail-value">{{ $buku->judul }}</div>

                            @if($buku->kategoris->count())
    @foreach ($buku->kategoris as $kat)
        <span class="book-kategori">
            {{ $kat->tema_kategori }}
        </span>
    @endforeach
@endif


                            <div class="author">
                                <img src="penulis/{{ $buku->gambar_penulis }}">
                                <div class="author-info">
                                    <span>Penulis</span>
                                    <strong>{{ $buku->nama_penulis }}</strong>
                                </div>
                            </div>

                            <div class="divider"></div>

                            <div class="detail-label">Stok Buku</div>

                            @if($buku->stok > 0)
                                <div class="stok-text">
                                    <span>{{ $buku->stok }}</span> buku tersedia
                                </div>
                            @else
                                <div class="stok-text habis">
                                    <span>Habis</span>
                                </div>
                            @endif

                            <div class="desc-title">Deskripsi Buku</div>
                            <p class="desc-text">
                                {{ $buku->deskripsi }}
                            </p>

                            <div class="action-btns">
                                <a href="javascript:history.back()" class="btn-back">
                                    Kembali
                                </a>

                                @if ($buku->stok > 0)
                                    <a href="{{ url('pinjam_buku', $buku->id) }}" class="btn-pinjam">
                                        Pinjam
                                    </a>
                                @endif
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('home.assets.footer')

</body>
</html>
