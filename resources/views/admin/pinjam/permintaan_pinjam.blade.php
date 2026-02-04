<!DOCTYPE html>
<html lang="id">
<head>
  @include('admin.assets.css')
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    .page-content { background:#1f232a; min-height:100vh; padding:15px; }
    h3 { color:#e5e7eb; font-weight:600; font-size:16px; }
    .content-card { background:#1b1f26; border:1px solid #2f3540; border-radius:12px; padding:15px; }
    table { color:#d1d5db; font-size:12px; margin-bottom:0; border-collapse:collapse; width:100%; }
    table th, table td { text-align:center; vertical-align:middle; padding:8px; border:1px solid #2f3540; }
    table thead th { color:#9ca3af; background:transparent; }
    .table-hover tbody tr:hover { background:#262b34; }
    .gambar-buku { width:60px; border-radius:6px; display:block; margin:0 auto; }
    .btn { font-size:11px; padding:4px 8px; border-radius:999px; text-decoration:none; cursor:pointer; }
    .btn-group .btn { margin:1px; }
    .alert-custom { background:#1b1f26; border:1px solid #2f3540; color:#e5e7eb; border-radius:10px; padding:8px 12px; margin-bottom:15px; display:flex; justify-content:space-between; align-items:center; font-size:12px; }
    .alert-custom.success { border-left:3px solid #22c55e; }
    .alert-custom.error { border-left:3px solid #ef4444; }
    .alert-close { background:transparent; border:none; color:#9ca3af; font-size:16px; cursor:pointer; }
    .badge-status { padding:3px 6px; border-radius:6px; font-size:11px; display:inline-block; }
    .sisa-hari { font-weight:bold; display:block; margin-top:2px; font-size:11px; }
  </style>
</head>
<body>
@include('admin.assets.header')
<div class="d-flex align-items-stretch">
@include('admin.assets.sidebar')
<div class="page-content">
<div class="container-fluid py-2">

@if (session('message'))
<div class="alert-custom success">
  <span>{{ session('message') }}</span>
  <button class="alert-close" onclick="this.parentElement.remove()">×</button>
</div>
@endif
@if (session('error'))
<div class="alert-custom error">
  <span>{{ session('error') }}</span>
  <button class="alert-close" onclick="this.parentElement.remove()">×</button>
</div>
@endif

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Data Peminjaman Buku</h3>
  <a href="{{ url('pinjam/terhapus') }}" class="btn btn-warning btn-sm">Data Terhapus</a>
</div>

<div class="content-card">
<div class="table-responsive">
<table class="table table-hover table-bordered">
<thead>
<tr>
  <th>Gambar</th>
  <th>User</th>
  <th>Email</th>
  <th>No HP</th>
  <th>NIK</th>
  <th>Judul Buku</th>
  <th>Stok</th>
  <th>Status</th>
  <th>Tanggal Pinjam</th>
  <th>Jatuh Tempo</th>
  <th>Sisa Waktu</th>
  <th>Aksi</th>
</tr>
</thead>
<tbody>
@forelse ($data as $d)
<tr>
  <td>@if($d->buku)<img src="{{ asset('buku/'.$d->buku->gambar_buku) }}" class="gambar-buku">@else - @endif</td>
  <td>{{ $d->user->name }}</td>
  <td>{{ $d->user->email }}</td>
  <td>{{ $d->user->nomor_hp ?? '-' }}</td>
  <td>{{ $d->user->nik ?? '-' }}</td>
  <td>{{ $d->buku->judul ?? '-' }}</td>
  <td>{{ $d->buku->stok ?? '-' }}</td>
  <td>
    @if($d->status==='menunggu')<span class="badge-status bg-info text-white">Menunggu</span>
    @elseif($d->status==='disetujui')<span class="badge-status bg-success text-white">Dipinjam</span>
    @elseif($d->status==='minta_kembali')<span class="badge-status bg-warning text-dark">Ajukan Kembali</span>
    @elseif($d->status==='dikembalikan')<span class="badge-status bg-primary text-white">Selesai</span>
    @elseif($d->status==='ditolak')<span class="badge-status bg-danger text-white">Ditolak</span>
    @endif
  </td>
  <td>{{ $d->tanggal_pinjam ? \Carbon\Carbon::parse($d->tanggal_pinjam)->format('d M Y') : '-' }}</td>
  <td>{{ $d->jatuh_tempo ? \Carbon\Carbon::parse($d->jatuh_tempo)->format('d M Y') : '-' }}</td>
  <td>
    @php
    $today = \Carbon\Carbon::today();
    $jatuhTempo = $d->jatuh_tempo ? \Carbon\Carbon::parse($d->jatuh_tempo) : null;
    $sisaHari = $jatuhTempo ? $today->diffInDays($jatuhTempo,false) : null;
    @endphp
    @if($d->status==='disetujui' && $sisaHari!==null)
      @if($sisaHari>0)<span class="sisa-hari" style="color:lightgreen">{{$sisaHari}} hari</span>
      @elseif($sisaHari==0)<span class="sisa-hari" style="color:orange">Hari terakhir</span>
      @else<span class="sisa-hari" style="color:red">Telat {{abs($sisaHari)}} hari</span>
      @endif
    @else -
    @endif
  </td>
  <td>
    <div class="btn-group btn-group-sm">
      @if($d->status==='menunggu')
        <a href="{{ url('buku_disetujui',$d->id) }}" class="btn btn-success" onclick="confirmAction(event,this,'Setujui peminjaman ini?')">Setujui</a>
        <a href="{{ url('buku_ditolak',$d->id) }}" class="btn btn-danger" onclick="confirmAction(event,this,'Tolak peminjaman ini?')">Tolak</a>
      @elseif($d->status==='minta_kembali')
        <a href="{{ url('konfirmasi_pengembalian',$d->id) }}" class="btn btn-warning" onclick="confirmAction(event,this,'Konfirmasi pengembalian buku?')">Konfirmasi</a>
      @elseif($d->status==='disetujui')
        <a href="{{ url('pengembalian_manual',$d->id) }}" class="btn btn-info" onclick="confirmAction(event,this,'Kembalikan buku secara manual?')">Kembalikan</a>
      @endif
      <a href="{{ url('hapus_pinjam',$d->id) }}" class="btn btn-secondary" onclick="confirmAction(event,this,'Hapus data peminjaman ini?')">Hapus</a>
    </div>
  </td>
</tr>
@empty
<tr><td colspan="12" class="py-2 text-center"><strong>Belum ada data peminjaman</strong></td></tr>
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
function confirmAction(e, el, text){
  e.preventDefault();
  const url=el.getAttribute('href');
  Swal.fire({
    title:'Apakah admin yakin?',
    text:text,
    icon:'warning',
    showCancelButton:true,
    confirmButtonColor:'#ef4444',
    cancelButtonColor:'#6b7280',
    confirmButtonText:'Ya',
    cancelButtonText:'Batal'
  }).then((result)=>{if(result.isConfirmed){window.location.href=url}});
}
</script>
</body>
</html>
