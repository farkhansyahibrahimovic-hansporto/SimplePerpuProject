<!DOCTYPE html>
<html>
<head> 
    @include('admin.assets.css')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>  
    @include('admin.assets.header')
    <div class="d-flex align-items-stretch">
        @include('admin.assets.sidebar')
        @include('admin.assets.body')
    </div>

    @auth
    @php
        use App\Models\Notification;

        // Ambil notifikasi khusus admin (user_id = null) terbaru 5
        $adminNotifications = Notification::whereNull('user_id')
                                ->latest()
                                ->take(5)
                                ->get();
    @endphp

    @if($adminNotifications->isNotEmpty())
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        let delay = 0;
        @foreach($adminNotifications as $notif)
            setTimeout(() => {
                Swal.fire({
                    icon: 'info',
                    title: 'Notifikasi Admin',
                    text: @json($notif->message),
                    background: '#262b34',
                    color: '#e5e7eb',
                    confirmButtonColor: '#6366f1',
                    timer: 5000,
                    timerProgressBar: true,
                    showConfirmButton: false
                });
            }, delay);
            delay += 1000; // jeda 1 detik antar notifikasi
        @endforeach
    });
    </script>
    @endif
    @endauth

    @include('admin.assets.footer')
</body>
</html>
