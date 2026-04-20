<!DOCTYPE html>
<html lang="id">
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


@auth
    @if (!empty($approvedNotification))
        <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: 'success',
                title: 'Pengajuan Disetujui',
                text: 'Akun Anda telah berhasil dibuka kembali',
                confirmButtonColor: '#22c55e'
            });
        });
        </script>
    @endif

    @if (!empty($rejectedNotification))
        <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: 'error',
                title: 'Pengajuan Ditolak',
                text: @json($rejectedNotification->alasan_admin ?? 'Permohonan unban ditolak oleh admin'),
                confirmButtonColor: '#ef4444'
            });
        });
        </script>
    @endif
@endauth

@if(session('error') && auth()->check() && auth()->user()->is_banned)
<script>
document.addEventListener('DOMContentLoaded', function () {
    Swal.fire({
        icon: 'warning',
        title: 'Akun Diblokir',
        text: @json(session('error')),
        showCancelButton: true,
        confirmButtonText: 'Ajukan Unban',
        cancelButtonText: 'Tutup',
        confirmButtonColor: '#6366f1',
        cancelButtonColor: '#6b7280'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "{{ url('/home/unban_request') }}";
        }
    });
});
</script>
@endif

@if(session('error') && (!auth()->check() || !auth()->user()->is_banned))
<script>
document.addEventListener('DOMContentLoaded', function () {
    Swal.fire({
        icon: 'error',
        title: 'Akses Ditolak',
        text: @json(session('error')),
        confirmButtonColor: '#ef4444'
    });
});
</script>
@endif

</body>
</html>
