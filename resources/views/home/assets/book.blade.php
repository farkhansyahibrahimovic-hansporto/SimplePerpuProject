<style>
.currently-market .item {
    background: #343535;
    border-radius: 20px;
    padding: 16px;
    display: flex;
    gap: 16px;
    height: 100%;
    border: 1px solid rgba(255,255,255,.07);
    align-items: flex-start;
    position: relative;
}

.book-number {
    position: absolute;
    top: 10px;
    left: 10px;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: #7c3aed;
    color: #ffffff;
    font-size: 12px;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: center;
}

.book-filter-info {
    font-size: 11.5px;
    padding: 5px 10px;
    border-radius: 999px;
    width: fit-content;
    margin-bottom: 6px;
    background: rgba(255,255,255,.08);
    color: #e5e7eb;
}

.book-filter-info.populer {
    background: rgba(124,58,237,0.2);
    color: #c4b5fd;
}

.book-filter-info.terbaru {
    background: rgba(34,197,94,0.2);
    color: #bbf7d0;
}

.book-filter-info.stok {
    background: rgba(59,130,246,0.2);
    color: #bfdbfe;
}

.book-filter-info.hampir {
    background: rgba(248,113,113,0.2);
    color: #fecaca;
}

.currently-market .left-image img {
    width: 130px;
    height: 190px;
    object-fit: cover;
    border-radius: 14px;
    flex-shrink: 0;
}

.currently-market .right-content {
    flex: 1;
    display: flex;
    flex-direction: column;
    min-height: 190px;
}

.currently-market .right-content h4 {
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 6px;
    line-height: 1.3;
    color: #ffffff;
}

.book-kategori {
    display: inline-block;
    font-size: 11.5px;
    padding: 3px 10px;
    border-radius: 999px;
    background: rgba(124,58,237,0.15);
    color: #c4b5fd;
    margin-bottom: 6px;
    width: fit-content;
}

.filter-bar {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin: 6px 0 20px;
}

.filter-btn {
    height: 34px;
    padding: 0 16px;
    border-radius: 999px;
    font-size: 12.5px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    border: 1px solid #7c3aed;
    color: #7c3aed;
    transition: all 0.3s;
}

.filter-btn.active,
.filter-btn:hover {
    background: #7c3aed;
    color: #ffffff;
}

.currently-market .author {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 6px;
}

.currently-market .author img {
    width: 28px;
    height: 28px;
    object-fit: cover;
    border-radius: 50%;
}

.currently-market .author h6 {
    font-size: 12.5px;
    margin: 0;
    color: #d1d5db;
    font-weight: 400;
}

.book-desc {
    font-size: 13.5px;
    color: #d1d5db;
    line-height: 1.55;
    margin-bottom: 8px;
}

.book-stok {
    font-size: 12.5px;
    margin-bottom: 10px;
    color: #e5e7eb;
}

.book-stok strong {
    color: #7c3aed;
}

.book-stok.habis strong {
    color: #f87171;
}

.card-actions {
    margin-top: auto;
    display: flex;
    gap: 10px;
    align-items: center;
}

.btn-detail {
    height: 34px;
    padding: 0 16px;
    border-radius: 999px;
    border: 1px solid #7c3aed;
    color: #7c3aed;
    font-size: 12.5px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s;
}

.btn-detail:hover {
    background: #7c3aed;
    color: #ffffff;
}

.btn-pinjam {
    height: 34px;
    padding: 0 18px;
    border-radius: 999px;
    background: #7c3aed;
    color: #ffffff;
    font-size: 12.5px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s;
}

.btn-pinjam:hover {
    background: #5b21b6;
}

.btn-disabled {
    height: 34px;
    padding: 0 18px;
    border-radius: 999px;
    background: #6b7280;
    color: #ffffff;
    font-size: 12.5px;
    display: inline-flex;
    align-items: center;
}
</style>

@php $active = request('filter'); @endphp

<div class="currently-market">
  <div class="container">
    <div class="row">

      <div class="col-lg-6">
        <div class="section-heading" style="margin-bottom:6px;">
          <div class="line-dec"></div>
          <h2><em>Koleksi Buku </em>Simple Perpus.</h2>
        </div>
      </div>

      <div class="col-lg-12">
        <div class="filter-bar">
          <a href="{{ url('/') }}" class="filter-btn {{ !$active?'active':'' }}">𓍢ִ໋🀦 Semua Buku</a>
          <a href="{{ url('/?filter=populer') }}" class="filter-btn {{ $active=='populer'?'active':'' }}">☆ Populer</a>
          <a href="{{ url('/?filter=terbaru') }}" class="filter-btn {{ $active=='terbaru'?'active':'' }}">ᯓ Terbaru</a>
          <a href="{{ url('/?filter=stok') }}" class="filter-btn {{ $active=='stok'?'active':'' }}">🗒 Stok Banyak</a>
          <a href="{{ url('/?filter=hampir_habis') }}" class="filter-btn {{ $active=='hampir_habis'?'active':'' }}">ঌ Hampir Habis</a>
        </div>
      </div>

      <div class="col-lg-12">
        <div class="row grid">

          @forelse ($data as $d)
          <div class="col-lg-6 currently-market-item all msc">
            <div class="item">

              @if(request('filter'))
                <div class="book-number">{{ $loop->iteration }}</div>
              @endif

              <div class="left-image">
                <img src="buku/{{ $d->gambar_buku }}">
              </div>

              <div class="right-content">
                <h4>{{ $d->judul }}</h4>

                @if(request('filter') == 'populer')
                  <div class="book-filter-info populer">
                    𓍢ִ໋🀦 Dipinjam <strong>{{ $d->pinjams_count }}</strong> kali
                  </div>
                @elseif(request('filter') == 'terbaru')
                  <div class="book-filter-info terbaru">
                    𓇬 Ditambahkan {{ $d->created_at->locale('id')->diffForHumans() }}
                  </div>
                @elseif(request('filter') == 'stok')
                  <div class="book-filter-info stok">
                    🗒 Stok buku <strong>{{ $d->stok }}</strong>
                  </div>
                @elseif(request('filter') == 'hampir_habis')
                  <div class="book-filter-info hampir">
                    ⚠︎ Sisa <strong>{{ $d->stok }}</strong> buku
                  </div>
                @endif

                @if ($d->kategoris->count())
                <div style="display:flex; gap:6px; flex-wrap:wrap; margin-bottom:6px;">
                  @foreach ($d->kategoris as $k)
                    <span class="book-kategori">{{ $k->tema_kategori }}</span>
                  @endforeach
                </div>
                @endif

                <div class="author">
                  <img src="penulis/{{ $d->gambar_penulis }}">
                  <h6>{{ $d->nama_penulis }}</h6>
                </div>

                <p class="book-desc">{{ Str::limit($d->deskripsi, 80) }}</p>

                @if ($d->stok > 0)
                  <div class="book-stok">Stok tersedia <strong>{{ $d->stok }}</strong></div>
                @else
                  <div class="book-stok habis">Stok <strong>Habis</strong></div>
                @endif

                <div class="card-actions">
                  <a href="{{ url('detail_buku', $d->id) }}" class="btn-detail">Detail</a>
                  @if ($d->stok > 0)
                  <a href="{{ url('pinjam', $d->id) }}" class="btn-pinjam">Pinjam</a>
                  @else
                    <span class="btn-disabled">Tidak tersedia</span>
                  @endif
                </div>
              </div>

            </div>
          </div>
          @empty
            <h3 style="color:#fff">Belum ada buku yang tersedia.</h3>
          @endforelse

        </div>
      </div>

    </div>
  </div>
</div>
