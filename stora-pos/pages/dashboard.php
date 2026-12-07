        <!-- DASHBOARD -->
        <section class="page active" id="page-dashboard">

            <div class="page-heading">
                <div>
                    <div class="eyebrow">TOKO SEJAHTERA / REGISTER #01</div>

                    <h1 class="dashboard-title">
                        Dashboard
                    </h1>

                    <p class="muted">
                        Ringkasan aktivitas operasional toko hari ini.
                    </p>
                </div>
                <img class="hero-brand-logo" src="assets/images/stora-brand-logo.png" alt="stora. — Smarter Retail, Simplified">

            </div>

            <!-- METRICS -->
            <div class="metrics dashboard-metrics">

                <div class="metric">
                    <div class="metric-top">
                        <span>Total penjualan hari ini</span>
                        <span class="metric-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 7.5A2.5 2.5 0 0 1 5.5 5H19v3"/><path d="M3 7.5V17a2 2 0 0 0 2 2h14a1 1 0 0 0 1-1v-9a1 1 0 0 0-1-1H5.5A2.5 2.5 0 0 1 3 7.5Z"/><circle cx="16.5" cy="13.5" r="1" fill="currentColor"/></svg></span>
                    </div>
                    <strong id="salesToday">Rp 0</strong>
                    <small class="positive">↗ Ringkasan penjualan hari ini</small>
                </div>

                <div class="metric">
                    <div class="metric-top">
                        <span>Transaksi selesai</span>
                        <span class="metric-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M6 3h12v18l-3-2-3 2-3-2-3 2V3Z"/><path d="M9.5 8h5M9.5 12h5"/></svg></span>
                    </div>
                    <strong id="transactionCount">
                        0 <small class="metric-unit">Transaksi</small>
                    </strong>
                    <small class="positive">✓ Transaksi tercatat</small>
                </div>

                <div class="metric">
                    <div class="metric-top">
                        <span>Total produk aktif</span>
                        <span class="metric-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z"/><path d="m4 7.5 8 4.5 8-4.5M12 12v9"/></svg></span>
                    </div>
                    <strong id="totalProducts">
                        0 <small class="metric-unit">SKU</small>
                    </strong>
                    <small id="categorySummary">Produk terdaftar</small>
                </div>

                <div class="metric">
                    <div class="metric-top">
                        <span>Peringatan stok menipis</span>
                        <span class="metric-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 4 2.8 19.5h18.4L12 4Z"/><path d="M12 10v4.5M12 17.2v.1"/></svg></span>
                    </div>
                    <strong class="danger-number" id="lowStock">
                        0 <small class="metric-unit">Produk</small>
                    </strong>
                    <small id="outStockSummary">Perlu pemeriksaan stok</small>
                </div>

            </div>

            <!-- DASHBOARD CHARTS -->
            <div class="dashboard-grid">

                <div class="panel sales-panel">

                    <div class="panel-head">
                        <div>
                            <h3>Grafik Penjualan & Tren Transaksi</h3>
                            <p>Performa penjualan dalam 7 hari terakhir</p>
                        </div>

                        <span class="tag">7 hari terakhir</span>
                    </div>

                    <div class="chart-wrap">
                        <div class="chart-y">
                            <span>Rp 3 jt</span>
                            <span>Rp 2 jt</span>
                            <span>Rp 1 jt</span>
                            <span>Rp 0</span>
                        </div>

                        <div class="chart" id="salesChart">
                            <div class="empty-chart">
                                Belum ada data penjualan.
                            </div>
                        </div>
                    </div>

                    <div class="chart-legend">
                        <span>
                            <i class="legend-dot gold-dot"></i>
                            Penjualan
                        </span>
                        <span>
                            <i class="legend-dot neutral-dot"></i>
                            Hari tanpa transaksi
                        </span>
                    </div>

                </div>

                <div class="panel payment-panel">

                    <div class="panel-head">
                        <div>
                            <h3>Metode Pembayaran</h3>
                            <p>Sebaran transaksi hari ini</p>
                        </div>

                        <span class="tag">Hari ini</span>
                    </div>

                    <div class="payment-visual">
                        <div class="donut" id="paymentDonut">
                            <div>
                                <strong id="paymentTotal">0</strong>
                                <small>Transaksi</small>
                            </div>
                        </div>
                    </div>

                    <div id="paymentLegend" class="payment-legend">
                        <div class="empty">
                            Belum ada transaksi hari ini.
                        </div>
                    </div>

                    <div class="reconcile">
                        ✓ Data pembayaran tersimpan otomatis
                    </div>

                </div>

            </div>

            <!-- LOWER DASHBOARD -->
            <div class="dashboard-grid lower-dashboard">

                <div class="panel table-panel">

                    <div class="panel-head">
                        <div>
                            <h3>Daftar Transaksi Terbaru</h3>
                            <p>Aktivitas penjualan terakhir</p>
                        </div>

                        <button class="text-button" data-go="transactions">
                            Lihat semua →
                        </button>
                    </div>

                    <div class="table-scroll">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID TRANSAKSI</th>
                                    <th>WAKTU</th>
                                    <th>METODE</th>
                                    <th class="right">TOTAL (RP)</th>
                                    <th>STATUS</th>
                                </tr>
                            </thead>

                            <tbody id="recentTransactions">
                                <tr>
                                    <td colspan="5" class="empty">
                                        Belum ada transaksi.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>

                <div class="panel best-panel">

                    <div class="panel-head">
                        <div>
                            <h3>Produk Terlaris</h3>
                            <p>Produk dengan jumlah penjualan tertinggi</p>
                        </div>

                        <button class="text-button" data-go="products">
                            Katalog →
                        </button>
                    </div>

                    <div id="bestProducts" class="best-list">
                        <div class="empty">
                            Belum ada data penjualan.
                        </div>
                    </div>

                </div>

            </div>

        </section>
