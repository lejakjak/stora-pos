        <!-- INVENTORY -->
        <section class="page" id="page-inventory">

            <div class="page-heading">
                <div>
                    <div class="eyebrow">TOKO SEJAHTERA / REGISTER #01</div>
                    <h1>Persediaan</h1>
                    <p class="muted">
                        Pantau ketersediaan stok produk.
                    </p>
                </div>
                <img class="hero-brand-logo" src="assets/images/stora-brand-logo.png" alt="stora. — Smarter Retail, Simplified">

                <button class="btn btn-primary" id="stockActionBtn">
                    ＋ Perbarui stok
                </button>
            </div>

            <div class="metrics compact">

                <div class="metric">
                    <span>Nilai persediaan</span>
                    <strong id="inventoryValue">Rp 0</strong>
                    <small>Berdasarkan harga modal</small>
                </div>

                <div class="metric">
                    <span>Stok menipis</span>
                    <strong id="inventoryLow">0</strong>
                    <small>Di bawah batas minimum</small>
                </div>

                <div class="metric">
                    <span>Stok habis</span>
                    <strong id="inventoryOut">0</strong>
                    <small>Perlu restock</small>
                </div>

            </div>

            <div class="panel table-panel">

                <div class="panel-head">
                    <div>
                        <h3>Kondisi persediaan</h3>
                        <p>Jumlah stok saat ini per produk</p>
                    </div>
                </div>

                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th>PRODUK</th>
                                <th>SKU</th>
                                <th>STOK SAAT INI</th>
                                <th>STOK MINIMUM</th>
                                <th>STATUS</th>
                            </tr>
                        </thead>

                        <tbody id="inventoryRows"></tbody>
                    </table>
                </div>

            </div>

        </section>
