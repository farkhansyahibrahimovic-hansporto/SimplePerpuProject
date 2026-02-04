<div class="page-content">

    <section class="no-padding-top no-padding-bottom">
        <div class="container-fluid">

            <style>
                .page-content {
                    padding: 36px 42px;
                }

                @media (max-width: 768px) {
                    .page-content {
                        padding: 24px 18px;
                    }
                }

                .block {
                    margin-bottom: 28px;
                }

                .admin-title {
                    font-size: 22px;
                    font-weight: 600;
                    margin-top: 6px;
                    margin-bottom: 6px;
                }

                .admin-subtitle {
                    font-size: 14px;
                    color: #6b7280;
                    margin-bottom: 28px;
                }

                .welcome-card h3 {
                    font-size: 20px;
                    margin-bottom: 6px;
                }

                .welcome-card p {
                    font-size: 14px;
                    color: #6b7280;
                    margin: 0;
                }

                .chart-card {
                    padding: 28px;
                }

                .chart-title {
                    font-size: 16px;
                    margin-bottom: 20px;
                }

                .line-chart {
                    position: relative;
                    height: 180px;
                    margin-bottom: 28px;
                }

                .line-chart svg {
                    width: 100%;
                    height: 100%;
                }

                .line-path {
                    fill: none;
                    stroke: #7c3aed;
                    stroke-width: 3;
                }

                .line-area {
                    fill: rgba(124,58,237,.12);
                }

                .stat-grid {
                    display: grid;
                    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
                    gap: 22px;
                }

                .stat-item span {
                    font-size: 13px;
                    color: #6b7280;
                }

                .stat-item strong {
                    display: block;
                    font-size: 22px;
                    margin-top: 6px;
                    font-weight: 600;
                }
            </style>

            <div class="row">
                <div class="col-lg-12">
                    <div class="admin-title">Beranda Admin</div>
                    <div class="admin-subtitle">
                        Ringkasan dan aktivitas utama sistem perpustakaan
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="block welcome-card">
                        <h3>Selamat Datang, Admin</h3>
                        <p>Pantau perkembangan aktivitas perpustakaan hari ini.</p>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="block chart-card">

                        <h4 class="chart-title">Aktivitas Perpustakaan</h4>

                        <div class="line-chart">
                            <svg viewBox="0 0 100 100" preserveAspectRatio="none">
                                <path class="line-area" d="M0,80 L20,60 L40,70 L60,40 L80,50 L100,30 L100,100 L0,100 Z"></path>
                                <path class="line-path" d="M0,80 L20,60 L40,70 L60,40 L80,50 L100,30"></path>
                            </svg>
                        </div>

                        <div class="stat-grid">
                            <div class="stat-item">
                                <span>Total User</span>
                                <strong>{{ $user }}</strong>
                            </div>
                            <div class="stat-item">
                                <span>Total Buku</span>
                                <strong>{{ $buku }}</strong>
                            </div>
                            <div class="stat-item">
                                <span>Peminjaman</span>
                                <strong>{{ $pinjam }}</strong>
                            </div>
                            <div class="stat-item">
                                <span>Pengembalian</span>
                                <strong>{{ $pengembalian }}</strong>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </section>

</div>
