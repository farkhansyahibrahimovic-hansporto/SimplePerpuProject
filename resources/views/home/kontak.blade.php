<!DOCTYPE html>
<html lang="id">
<head>
    <base href="/public">
    @include('home.assets.css')

    <style>
        :root {
            --primary: #7c3aed;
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

        .contact-wrapper {
            padding: 120px 0 100px;
        }

        .contact-card {
            background: var(--card-dark);
            border-radius: 18px;
            padding: 26px 28px;
            border: 1px solid rgba(255,255,255,.08);
            box-shadow: 0 8px 22px rgba(0,0,0,.25);
            margin-bottom: 22px;
        }

        .contact-title {
            font-size: 18px;
            font-weight: 600;
            color: #ffffff;
            margin-bottom: 4px;
        }

        .contact-subtitle {
            font-size: 13px;
            color: var(--text-muted);
            margin-bottom: 14px;
        }

        .contact-text {
            font-size: 14px;
            line-height: 1.7;
            color: var(--text-light);
        }

        .contact-info {
            margin-top: 10px;
        }

        .contact-info p {
            margin-bottom: 10px;
            font-size: 14px;
            color: var(--text-light);
        }

        .contact-info strong {
            color: var(--primary);
            font-weight: 500;
        }
    </style>
</head>

<body>

@include('home.assets.header')

<div class="contact-wrapper">
    <div class="container">
        <div class="row justify-content-center">

            <div class="col-lg-6">

                <div class="contact-card">
                    <div class="contact-title">Kontak</div>
                    <div class="contact-subtitle">Simple Perpus</div>
                    <p class="contact-text">
                        Jika Anda memiliki pertanyaan, saran, atau membutuhkan bantuan
                        terkait penggunaan aplikasi Simple Perpus, silakan menghubungi
                        kami melalui informasi di bawah ini.
                    </p>
                </div>

                <div class="contact-card">
                    <div class="contact-title">Informasi Kontak</div>

                    <div class="contact-info">
                        <p>Email: <strong>simpleperpus@gmail.com</strong></p>
                        <p>Telepon: <strong>08xxxxxxxxxx</strong></p>
                        <p>Alamat: <strong>Indonesia</strong></p>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>

@include('home.assets.footer')

</body>
</html>
