<!DOCTYPE html>
<html lang="en">
<head>
    @include('home.assets.css')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

@include('home.assets.header')
@include('home.assets.main_banner')
@include('home.assets.category')
@include('home.assets.book')
@include('home.assets.footer')

@if(session('error'))
<script>
document.addEventListener('DOMContentLoaded', function () {
    Swal.fire({
        icon: 'error',
        title: 'Akses Ditolak',
        text: @json(session('error')),
        background: '#262b34',
        color: '#e5e7eb',
        confirmButtonColor: '#6366f1'
    });
});
</script>
@endif

@auth
@php
    $notifications = \App\Models\Notification::where('user_id', auth()->id())
                        ->latest()
                        ->take(5)
                        ->get();
@endphp

@if($notifications->isNotEmpty())
<script>
document.addEventListener('DOMContentLoaded', function () {
    @foreach($notifications as $notif)
        Swal.fire({
            icon: 'info',
            title: 'Notifikasi',
            text: @json($notif->message),
            background: '#262b34',
            color: '#e5e7eb',
            confirmButtonColor: '#6366f1',
            timer: 5000,
            timerProgressBar: true,
            showConfirmButton: false
        });
    @endforeach
});
</script>
@endif
@endauth

</body>
</html>
