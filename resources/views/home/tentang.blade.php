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

        .about-wrapper {
            padding: 120px 0 100px;
        }

        .about-card {
            background: var(--card-dark);
            border-radius: 18px;
            padding: 26px 28px;
            border: 1px solid rgba(255,255,255,.08);
            box-shadow: 0 8px 22px rgba(0,0,0,.25);
            margin-bottom: 22px;
        }

        .about-title {
            font-size: 18px;
            font-weight: 600;
            color: #ffffff;
            margin-bottom: 4px;
        }

        .about-subtitle {
            font-size: 13px;
            color: var(--text-muted);
            margin-bottom: 14px;
        }

        .about-text {
            font-size: 14px;
            line-height: 1.7;
            color: var(--text-light);
        }

        .btn-jelajah {
            margin-top: 14px;
            padding: 10px 26px;
            border-radius: 999px;
            background: var(--primary);
            color: #ffffff;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            transition: background .2s, box-shadow .2s;
            box-shadow: 0 4px 14px rgba(124,58,237,.35);
        }

        .btn-jelajah:hover {
            background: var(--primary-dark);
        }
    </style>
</head>

<body>

@include('home.assets.header')

<div class="about-wrapper">
    <div class="container">
        <div class="row justify-content-center">

            <div class="col-lg-6">

                <div class="about-card">
                    <div class="about-title">Simple Perpus</div>
                    <div class="about-subtitle">
                        Sistem Informasi Perpustakaan Sederhana
                    </div>
                    <p class="about-text">
                        Simple Perpus merupakan aplikasi perpustakaan berbasis web yang dirancang
                        untuk membantu pengelolaan data buku, penulis, dan peminjaman secara lebih
                        terstruktur dan mudah digunakan.
                    </p>
                </div>

                <div class="about-card">
                    <div class="about-title">Tujuan Pengembangan</div>
                    <p class="about-text">
                        Aplikasi ini bertujuan untuk mempermudah proses pencarian buku, pengelolaan
                        stok, serta pencatatan peminjaman sehingga kegiatan perpustakaan dapat
                        berjalan lebih efektif dan efisien.
                    </p>

                    <a href="{{ url('jelajah') }}" class="btn-jelajah">
                        Jelajahi Buku
                    </a>
                </div>

            </div>

        </div>
    </div>
</div>

@include('home.assets.footer')

</body>
</html>
