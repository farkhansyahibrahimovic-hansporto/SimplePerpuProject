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

        /* ⬇️ INI KUNCI UTAMANYA */
        .unban-wrapper {
            flex: 1;
            padding: 120px 0 100px;
        }

        .unban-card {
            background: var(--card-dark);
            border-radius: 22px;
            padding: 32px;
            border: 1px solid rgba(255,255,255,.08);
            box-shadow: 0 10px 28px rgba(0,0,0,.25);
        }

        .unban-title {
            font-size: 18px;
            font-weight: 600;
            color: #ffffff;
            margin-bottom: 6px;
        }

        .unban-subtitle {
            font-size: 13px;
            color: var(--text-muted);
            margin-bottom: 18px;
            line-height: 1.6;
        }

        textarea.form-control {
            background: #1e1e1e;
            color: var(--text-light);
            border: 1px solid rgba(255,255,255,.12);
            font-size: 14px;
            resize: none;
            border-radius: 14px;
            padding: 14px;
        }

        textarea.form-control:focus {
            background: #1e1e1e;
            color: #ffffff;
            border-color: var(--primary);
            box-shadow: none;
        }

        .btn-submit {
            padding: 12px 34px;
            border-radius: 999px;
            background: var(--primary);
            color: #ffffff;
            font-size: 14px;
            font-weight: 500;
            border: none;
            transition: background .2s;
            box-shadow: 0 4px 14px rgba(124,58,237,.35);
        }

        .btn-submit:hover {
            background: var(--primary-dark);
        }

        footer {
            background: var(--bg-dark);
            padding: 24px 0;
        }
    </style>
</head>

<body>

@include('home.assets.header')

<div class="unban-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="unban-card">

                    <div class="unban-title">Permohonan Unban Akun</div>
                    <div class="unban-subtitle">
                        Akun Anda saat ini diblokir.  
                        Silakan jelaskan alasan pengajuan unban dengan sopan dan jelas.
                    </div>

                    @if(session('message'))
                        <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: @json(session('message')),
                                confirmButtonColor: '#22c55e'
                            });
                        });
                        </script>
                    @endif

                    @if($errors->any())
                        <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: @json($errors->first()),
                                confirmButtonColor: '#ef4444'
                            });
                        });
                        </script>
                    @endif

                    <form method="POST" action="{{ url('/request-unban') }}">
                        @csrf

                        <div class="mb-4">
                            <textarea
                                name="alasan_user"
                                class="form-control"
                                rows="5"
                                placeholder="Contoh: Saya berjanji akan mematuhi peraturan dan tidak mengulangi pelanggaran sebelumnya."
                                required>{{ old('alasan_user') }}</textarea>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn-submit">
                                Kirim Permohonan
                            </button>
                        </div>
                    </form>

                </div>

            </div>
        </div>
    </div>
</div>

@include('home.assets.footer')

</body>
</html>
