<!DOCTYPE html>
<html lang="id">
<head>
  @include('admin.assets.css')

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
      max-width: 600px;
    }

    label {
      color: #d1d5db;
      font-weight: 500;
      margin-bottom: 6px;
    }

    .form-control {
      background-color: #1f232a;
      border: 1px solid #374151;
      color: #e5e7eb;
      font-size: 14px;
      padding: 10px 14px;
      border-radius: 12px;
    }

    .form-control:focus {
      background-color: #1f232a;
      border-color: #6366f1;
      color: #e5e7eb;
      box-shadow: none;
    }

    .btn {
      font-size: 13px;
      padding: 8px 18px;
      border-radius: 12px;
    }

    .btn-secondary {
      background-color: #6b7280;
      border-color: #6b7280;
    }

    .btn-info {
      background-color: #0ea5e9;
      border-color: #0ea5e9;
    }
  </style>
</head>

<body>
@include('admin.assets.header')

<div class="d-flex align-items-stretch">
@include('admin.assets.sidebar')

<div class="page-content">
<div class="container-fluid py-4">

  <!-- PAGE HEADER -->
  <div class="page-header">
    <a href="{{ url('halaman_kategori') }}" class="btn btn-secondary btn-sm">
      ← Kembali
    </a>
    <h3>Edit Kategori</h3>
  </div>

  <!-- FORM CARD -->
  <div class="content-card">
    <form action="{{ url('update_kategori', $data->id) }}" method="POST">
      @csrf

      <div class="mb-4">
        <label>Nama Kategori</label>
        <input
          type="text"
          name="nama_kategori"
          value="{{ $data->tema_kategori }}"
          class="form-control"
          required
        >
      </div>

      <div class="d-flex justify-content-end">
        <button class="btn btn-info btn-sm">
          Update
        </button>
      </div>
    </form>
  </div>

</div>
</div>
</div>

@include('admin.assets.footer')
</body>
</html>
