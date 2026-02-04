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

    .page-header h3 {
      color: #e5e7eb;
      font-weight: 600;
      margin: 0;
    }

    .content-card {
      background: #262b34;
      border-radius: 18px;
      padding: 26px;
    }

    .table {
      color: #d1d5db;
      font-size: 14px;
    }

    .table thead th {
      color: #9ca3af;
      font-weight: 500;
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
      min-width: 92px;
    }

    .btn-secondary {
      background-color: #6b7280;
      border-color: #6b7280;
    }

    .btn-success {
      background-color: #22c55e;
      border-color: #22c55e;
    }

    .btn-danger {
      background-color: #ef4444;
      border-color: #ef4444;
    }

    .btn-group {
      display: flex;
      gap: 10px;
      justify-content: center;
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
    <a href="{{ url('pengguna') }}" class="btn btn-secondary btn-sm">
      ← Kembali
    </a>
    <h3>Pengguna Terhapus</h3>
  </div>

  <div class="content-card">
    <div class="table-responsive">
      <table class="table table-hover text-center mb-0">
        <thead>
          <tr>
            <th>Nama</th>
            <th>Email</th>
            <th>Role</th>
            <th>Dihapus Pada</th>
            <th width="220">Aksi</th>
          </tr>
        </thead>

        <tbody>
        @forelse ($user as $u)
          <tr>
            <td>{{ $u->name }}</td>
            <td>{{ $u->email }}</td>
            <td>{{ ucfirst($u->role) }}</td>
            <td>{{ $u->deleted_at->format('d M Y H:i') }}</td>
            <td>
              <div class="btn-group">
                <a href="{{ url('restore_user', $u->id) }}" class="btn btn-success btn-sm">
                  Restore
                </a>
                <a onclick="forceDeleteConfirm(event,this)"
                   href="{{ url('force_delete_user', $u->id) }}"
                   class="btn btn-danger btn-sm">
                  Hapus Permanen
                </a>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="py-4">
              <strong>Tidak ada data terhapus.</strong>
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
function forceDeleteConfirm(ev, el) {
  ev.preventDefault()
  Swal.fire({
    title: 'Apa aetmin yakin?',
    text: 'User akan dihapus permanen dan tidak bisa dikembalikan.',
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
  icon: 'info',
  title: 'Informasi',
  text: "{{ session('message') }}",
  background: '#262b34',
  color: '#e5e7eb',
  confirmButtonColor: '#6366f1'
})
</script>
@endif

</body>
</html>
