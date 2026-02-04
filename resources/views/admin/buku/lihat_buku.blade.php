<!DOCTYPE html>
<html lang="id">
<head>
  @include('admin.assets.css')
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

  <style>
    .page-content {
      background-color: #1f232a;
      min-height: 100vh;
    }

    .page-header {
      background: #262b34;
      border-radius: 18px;
      padding: 22px 26px;
      margin-bottom: 26px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .page-header h2 {
      color: #e5e7eb;
      font-weight: 600;
      margin: 0;
    }

    .content-card {
      background: #262b34;
      border-radius: 18px;
      padding: 22px;
    }

    .table {
      color: #d1d5db;
      font-size: 14px;
      margin-bottom: 0;
    }

    .table thead th {
      color: #9ca3af;
      border-bottom: 1px solid #374151;
      background-color: transparent;
      vertical-align: middle;
    }

    .table td {
      border-color: #2f3540;
      vertical-align: middle;
    }

    .table-hover tbody tr:hover {
      background-color: #1f232a;
    }

    .gambar_buku {
      width: 110px;
      border-radius: 10px;
    }

    .gambar_penulis {
      width: 55px;
      height: 55px;
      border-radius: 50%;
      object-fit: cover;
    }

    .btn {
      font-size: 13px;
      border-radius: 10px;
      padding: 6px 12px;
    }

    .badge {
      font-size: 12px;
      padding: 6px 10px;
      border-radius: 8px;
    }
  </style>
</head>

<body>
@include('admin.assets.header')

<div class="d-flex align-items-stretch">
@include('admin.assets.sidebar')

<div class="page-content">
<div class="container-fluid py-4">

<div class="page-header">
  <h2>Data Buku</h2>
  <div class="d-flex gap-2">
    <a href="{{ url('buku/terhapus') }}" class="btn btn-warning btn-sm">
      Buku Terhapus
    </a>
    <a href="{{ url('tambah_buku') }}" class="btn btn-primary btn-sm">
      Tambah Buku
    </a>
  </div>
</div>

<div class="content-card">
<div class="table-responsive">
<table class="table table-hover table-bordered text-center">
<thead>
<tr>
  <th>Gambar Buku</th>
  <th>Foto Penulis</th>
  <th>Judul</th>
  <th>Penulis</th>
  <th>Deskripsi</th>
  <th>Stok</th>
  <th>Kategori</th>
  <th width="170">Aksi</th>
</tr>
</thead>

<tbody>
@forelse ($buku as $b)
<tr>
  <td>
    <img src="{{ asset('buku/'.$b->gambar_buku) }}" class="gambar_buku">
  </td>
  <td>
    <img src="{{ asset('penulis/'.$b->gambar_penulis) }}" class="gambar_penulis">
  </td>
  <td>{{ $b->judul }}</td>
  <td>{{ $b->nama_penulis }}</td>
  <td class="text-left" style="max-width:300px;">
    {{ $b->deskripsi }}
  </td>
  <td>{{ $b->stok }}</td>
  <td>
    @forelse ($b->kategoris as $k)
      <span class="badge badge-info mb-1 d-inline-block">
        {{ $k->tema_kategori }}
      </span>
    @empty
      -
    @endforelse
  </td>
  <td>
    <div class="d-flex justify-content-center gap-2">
      <a href="{{ url('edit_buku', $b->id) }}" class="btn btn-info btn-sm">
        Update
      </a>
      <a href="{{ url('hapus_buku', $b->id) }}"
         onclick="confirmation(event,this)"
         class="btn btn-danger btn-sm">
        Hapus
      </a>
    </div>
  </td>
</tr>
@empty
<tr>
  <td colspan="8" class="py-4">
    <strong>Belum ada data buku</strong>
  </td>
</tr>
@endforelse
</tbody>
</table>
</div>
</div>

</div>
</div>
</div>

@include('admin.assets.footer')

<script>
function confirmation(ev, el) {
  ev.preventDefault()
  Swal.fire({
    title: 'Apa aetmin yakin?',
    text: 'Buku akan dipindahkan ke data terhapus.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#ef4444',
    cancelButtonColor: '#6b7280',
    confirmButtonText: 'Ya, hapus!',
    cancelButtonText: 'Batal'
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = el.getAttribute('href')
    }
  })
}
</script>

@if (session('message'))
<script>
Swal.fire({
  icon: 'success',
  title: 'Berhasil',
  text: "{{ session('message') }}",
  background: '#262b34',
  color: '#e5e7eb',
  confirmButtonColor: '#6366f1'
})
</script>
@endif

@if (session('error'))
<script>
Swal.fire({
  icon: 'error',
  title: 'Gagal',
  text: "{{ session('error') }}",
  background: '#262b34',
  color: '#e5e7eb',
  confirmButtonColor: '#ef4444'
})
</script>
@endif

</body>
</html>
