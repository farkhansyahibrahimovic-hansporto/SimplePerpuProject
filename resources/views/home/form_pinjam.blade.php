<!DOCTYPE html>
<html lang="id">
<head>
    <base href="/public">
    @include('home.assets.css')

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --primary: #7c3aed;
            --primary-dark: #5b21b6;
            --bg-dark: #1e1e1e;
            --card-dark: #343535;
            --text-light: #e5e7eb;
            --text-muted: #9ca3af;
        }

        html, body { margin: 0; padding: 0; background: var(--bg-dark); }
        body { min-height: 100vh; display: flex; flex-direction: column; }

        .pinjam-wrapper { padding: 120px 0 100px; }
        .pinjam-card {
            background: var(--card-dark);
            border-radius: 22px;
            padding: 32px;
            border: 1px solid rgba(255,255,255,.08);
            box-shadow: 0 10px 28px rgba(0,0,0,.25);
        }

        .book-cover-wrapper { width: 75%; margin: 0 auto; }
        .detail-cover { width: 100%; border-radius: 14px; object-fit: contain; }
        .detail-label { font-size: 12px; color: var(--text-muted); margin-bottom: 4px; }
        .detail-value { font-size: 24px; font-weight: 600; color: #fff; margin-bottom: 10px; }

        .stok-text { font-size: 14px; color: var(--text-light); margin-bottom: 18px; }
        .stok-text span { color: var(--primary); font-weight: 600; }

        .form-group label { font-size: 13px; color: var(--text-muted); margin-bottom: 6px; }
        .form-group select {
            width: 100%;
            background: #1f1f2b;
            color: #fff;
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 999px;
            padding: 10px 18px;
            font-size: 14px;
        }

        .action-btns { margin-top: 30px; display: flex; gap: 14px; flex-wrap: wrap; }
        .btn-back {
            padding: 12px 28px;
            border-radius: 999px;
            background: transparent;
            border: 1px solid var(--primary);
            color: var(--primary);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }
        .btn-back:hover { background: var(--primary); color: #fff; }
        .btn-pinjam {
            padding: 12px 34px;
            border-radius: 999px;
            background: var(--primary);
            color: #fff;
            border: none;
            font-size: 14px;
            font-weight: 500;
            box-shadow: 0 4px 14px rgba(124,58,237,.35);
        }
        .btn-pinjam:hover { background: var(--primary-dark); }

        footer { background: var(--bg-dark); }
    </style>
</head>

<body>

@include('home.assets.header')

<div class="pinjam-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">

                <div class="pinjam-card">
                    <div class="row align-items-center">

                        <div class="col-md-5 mb-4 mb-md-0">
                            <div class="book-cover-wrapper">
                                <img src="buku/{{ $buku->gambar_buku }}" class="detail-cover">
                            </div>
                        </div>

                        <div class="col-md-7">

                            <div class="detail-label">Judul Buku</div>
                            <div class="detail-value">{{ $buku->judul }}</div>

                            <div class="stok-text">
                                Stok tersedia <span>{{ $buku->stok }}</span>
                            </div>

                            <form action="{{ url('/pinjam') }}" method="POST">
                                @csrf
                                <input type="hidden" name="buku_id" value="{{ $buku->id }}">

                                <div class="form-group mb-3">
                                    <label>Durasi Peminjaman</label>
                                    <select name="durasi" required>
                                        <option value="">-- Pilih Durasi --</option>
                                        <option value="3">3 Hari</option>
                                        <option value="7">7 Hari</option>
                                        <option value="14">14 Hari</option>
                                    </select>
                                </div>

                                <div class="action-btns">
                                    <a href="javascript:history.back()" class="btn-back">Kembali</a>
                                    <button type="submit" class="btn-pinjam">Ajukan Peminjaman</button>
                                </div>
                            </form>

                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

@include('home.assets.footer')

<script>
    @if(session('message'))
        Swal.fire({
            icon: 'info', 
            title: 'Informasi',
            text: '{{ session('message') }}',
            confirmButtonColor: '#7c3aed',
        });
    @elseif(session('error'))
        Swal.fire({
            icon: 'info',
            title: 'Informasi',
            text: '{{ session('error') }}',
            confirmButtonColor: '#7c3aed',
        });
    @endif
</script>

</body>
</html>
