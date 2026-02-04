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
      align-items: center;
      gap: 16px;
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

    .btn {
      font-size: 13px;
      border-radius: 10px;
      padding: 6px 12px;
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
  <a href="{{ url('lihat_buku') }}" class="btn btn-secondary btn-sm">
    ← Kembali
  </a>
  <h2>Buku Terhapus</h2>
</div>

<div class="content-card">
  <div class="table-responsive">
    <table class="table table-hover table-bordered text-center">
      <thead>
        <tr>
          <th>Judul</th>
          <th>Penulis</th>
          <th>Dihapus Pada</th>
          <th width="220">Aksi</th>
        </tr>
      </thead>

      <tbody>
      @forelse ($buku as $b)
        <tr>
          <td>{{ $b->judul }}</td>
          <td>{{ $b->nama_penulis }}</td>
          <td>{{ $b->deleted_at->format('d M Y H:i') }}</td>
          <td>
            <div class="d-flex justify-content-center gap-2">
              <a href="{{ url('buku/restore', $b->id) }}"
                 class="btn btn-info btn-sm">
                Restore
              </a>
              <a href="{{ url('buku/force-delete', $b->id) }}"
                 onclick="confirmation(event,this)"
                 class="btn btn-danger btn-sm">
                Hapus Permanen
              </a>
            </div>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="4" class="py-4">
            <strong>Tidak ada buku terhapus</strong>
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
    text: 'Buku akan dihapus permanen.',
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
