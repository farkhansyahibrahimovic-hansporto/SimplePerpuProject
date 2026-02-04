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
        text: @json(session('error'))
    });
});
</script>
@endif

</body>
</html>
