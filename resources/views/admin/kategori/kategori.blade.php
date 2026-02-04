<!DOCTYPE html>
<html lang="id">
<head>
  @include('admin.assets.css')
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.26.17/dist/sweetalert2.all.min.js"></script>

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
      justify-content: space-between;
      gap: 16px;
    }

    .page-header h3 {
      color: #e5e7eb;
      font-weight: 600;
      margin: 0;
    }

    .header-actions {
      display: flex;
      gap: 12px;
    }

    .content-card {
      background: #262b34;
      border-radius: 18px;
      padding: 26px;
    }

    .table {
      color: #d1d5db;
      background-color: transparent;
      font-size: 14px;
    }

    .table thead th {
      color: #9ca3af;
      border-bottom: 1px solid #374151;
      padding: 14px 12px;
    }

    .table td {
      border-color: #2f3540;
      padding: 14px 12px;
      vertical-align: middle;
    }

    .table-hover tbody tr:hover {
      background-color: #1f232a;
    }

    .btn {
      font-size: 13px;
      padding: 8px 14px;
      border-radius: 12px;
    }

    .btn-warning {
      background-color: #f59e0b;
      border-color: #f59e0b;
      color: #111827;
    }

    .btn-primary {
      background-color: #6366f1;
      border-color: #6366f1;
    }

    .btn-info {
      background-color: #0ea5e9;
      border-color: #0ea5e9;
    }

    .btn-danger {
      background-color: #ef4444;
      border-color: #ef4444;
    }

    .btn-group {
      display: flex;
      justify-content: center;
      gap: 10px;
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
    <h3>Data Kategori</h3>

    <div class="header-actions">
      <a href="{{ url('kategori/terhapus') }}" class="btn btn-warning btn-sm">
        Data Terhapus
      </a>
      <a href="{{ url('kategori/tambah') }}" class="btn btn-primary btn-sm">
        Tambah Kategori
      </a>
    </div>
  </div>

  <div class="content-card">
    <div class="table-responsive">
      <table class="table table-hover text-center mb-0">
        <thead>
          <tr>
            <th>Nama Kategori</th>
            <th width="220">Aksi</th>
          </tr>
        </thead>

        <tbody>
        @forelse ($data as $d)
          <tr>
            <td>{{ $d->tema_kategori }}</td>
            <td>
              <div class="btn-group">
                <a href="{{ url('edit_kategori', $d->id) }}" class="btn btn-info btn-sm">
                  Update
                </a>
                <a href="{{ url('hapus_kategori', $d->id) }}"
                   onclick="confirmation(event,this)"
                   class="btn btn-danger btn-sm">
                  Hapus
                </a>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="2" class="py-4">
              <strong>Belum ada kategori.</strong>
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
    text: 'Kategori akan dihapus.',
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
