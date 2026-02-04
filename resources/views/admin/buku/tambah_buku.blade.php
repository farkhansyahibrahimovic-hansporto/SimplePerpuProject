<!DOCTYPE html>
<html>
  <head> 
    @include('admin.assets.css')

    <style type="text/css">
        .div_center{
            text-align: center;
        }

        .title_deg{
            color: white;
            padding: 35px;
            font-size: 40px;
            font-weight: bold;
        }

        .div_pad{
            padding: 15px;
        }

        label{
            display: inline-block;
            width: 200px;
        }
    </style>
  </head>
  <body>  
      @include('admin.assets.header')
    <div class="d-flex align-items-stretch">

     @include('admin.assets.sidebar')

<div class="page-content">

    <div class="page-header">
        <div class="container-fluid">

            <div class="div_center">
                <h1 class="title_deg">Tambah Buku</h1>
                <form action="{{ url('store_buku') }}" method="post" enctype="multipart/form-data">
@csrf

<div class="div_pad">
    <label>Judul Buku</label>
    <input type="text" name="judul_buku" required>
</div>

<div class="div_pad">
    <label>Nama Penulis</label>
    <input type="text" name="nama_penulis" required>
</div>

<div class="div_pad">
    <label>Deskripsi</label>
    <textarea name="deskripsi"></textarea>
</div>

<div class="div_pad">
    <label>Stok</label>
    <input type="number" name="stok" required>
</div>

<div class="div_pad">
    <label>Kategori</label>
    <div>
        @foreach ($data as $kategori)
            <label style="width:auto">
                <input type="checkbox" name="kategori_id[]" value="{{ $kategori->id }}">
                {{ $kategori->tema_kategori }}
            </label><br>
        @endforeach
    </div>
</div>

<div class="div_pad">
    <label>Gambar Buku</label>
    <input type="file" name="gambar_buku">
</div>

<div class="div_pad">
    <label>Gambar Penulis</label>
    <input type="file" name="gambar_penulis">
</div>

<div class="div_pad">
    <input type="submit" value="Tambah Buku" class="btn btn-warning">
</div>

</form>

            </div>
        </div>
    </div>
</div>
    </div>
     @include('admin.assets.footer')
  </body>
</html>
