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
            --card-dark: #2a2a2a;
            --text-light: #e5e7eb;
            --text-muted: #9ca3af;
        }

        html, body {
            margin: 0;
            padding: 0;
            background: var(--bg-dark);
            color: var(--text-light);
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .profile-wrapper {
            padding: 110px 0 80px;
        }

        .card-main {
            background: var(--card-dark);
            border-radius: 18px;
            padding: 24px;
            border: 1px solid rgba(255,255,255,.06);
            box-shadow: 0 8px 24px rgba(0,0,0,.25);
            margin-bottom: 18px;
        }

        .title {
            font-size: 17px;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .muted {
            font-size: 13px;
            color: var(--text-muted);
        }

        .btn-main {
            padding: 8px 18px;
            border-radius: 999px;
            background: var(--primary);
            color: #fff;
            text-decoration: none;
            font-size: 13px;
            border: none;
            transition: .2s;
        }

        .btn-main:hover {
            background: var(--primary-dark);
        }

        .btn-danger {
            background: #ef4444;
        }

        .notif-item {
            background: rgba(255,255,255,.03);
            border-radius: 12px;
            padding: 14px;
            margin-bottom: 10px;
            border: 1px solid rgba(255,255,255,.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .notif-left {
            max-width: 70%;
        }

        .notif-title {
            font-size: 14px;
            font-weight: 500;
        }

        .notif-time {
            font-size: 12px;
            color: var(--text-muted);
        }

        .notif-actions {
            display: flex;
            gap: 6px;
        }

        .modal-bg {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.7);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 999;
        }

        .modal-box {
            background: var(--card-dark);
            padding: 22px;
            border-radius: 14px;
            width: 90%;
            max-width: 420px;
            border: 1px solid rgba(255,255,255,.08);
        }

        .modal-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .modal-text {
            font-size: 14px;
            color: var(--text-light);
            margin-bottom: 12px;
        }
    </style>
</head>

<body>

@include('home.assets.header')

<div class="profile-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">

                <div class="card-main">
                    <div class="title">Profil Saya</div>
                    <div class="muted">{{ $user->name }}</div>
                    <div class="muted">{{ $user->email }}</div>

                    @if ($user->is_banned)
                        <div class="muted" style="color:#ef4444;margin-top:6px;">
                            Akun diblokir sampai {{ $user->banned_until->format('d M Y') }}
                        </div>

                        <div style="margin-top:14px;">
                            <a href="{{ url('home/unban_request') }}" class="btn-main">Ajukan Unban</a>
                        </div>
                    @endif
                </div>

                <div class="card-main">
                    <div class="title">Notifikasi</div>

                    @forelse ($notifications as $notif)
                        <div class="notif-item" style="opacity:{{ $notif->is_read ? '0.6':'1' }}">
                            <div class="notif-left">
                                <div class="notif-title">{{ $notif->title }}</div>
                                <div class="notif-time">{{ $notif->created_at->diffForHumans() }}</div>
                            </div>

                            <div class="notif-actions">
                                <button onclick="openModal('{{ $notif->title }}','{{ $notif->message }}')" class="btn-main">Detail</button>

                                @if(!$notif->is_read)
                                <form method="POST" action="{{ url('notification/read/'.$notif->id) }}">
                                    @csrf
                                    <button class="btn-main">Baca</button>
                                </form>
                                @endif

                                <form method="POST" action="{{ url('notification/delete/'.$notif->id) }}" onsubmit="return confirm('Hapus notifikasi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn-main btn-danger">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="muted">Tidak ada notifikasi</div>
                    @endforelse
                </div>

            </div>
        </div>
    </div>
</div>

<div class="modal-bg" id="modal">
    <div class="modal-box">
        <div class="modal-title" id="modalTitle"></div>
        <div class="modal-text" id="modalText"></div>
        <button onclick="closeModal()" class="btn-main">Tutup</button>
    </div>
</div>

@include('home.assets.footer')

<script>
function openModal(title, message){
    document.getElementById('modal').style.display='flex';
    document.getElementById('modalTitle').innerText=title;
    document.getElementById('modalText').innerText=message;
}
function closeModal(){
    document.getElementById('modal').style.display='none';
}
</script>

</body>
</html>
