        <!-- PRODUCTS -->
        <section class="page" id="page-products">

            <div class="page-heading">
                <div>
                    <div class="eyebrow">TOKO SEJAHTERA / REGISTER #01</div>
                    <h1>Manajemen Produk</h1>
                    <p class="muted">Kelola katalog dan informasi produk toko.</p>
                </div>
                <img class="hero-brand-logo" src="assets/images/stora-brand-logo.png" alt="stora. — Smarter Retail, Simplified">

                <button class="btn btn-primary" id="addProductBtn">
                    ＋ Tambah produk
                </button>
            </div>

            <div class="toolbar">

                <div class="search-box">
                    <span>⌕</span>
                    <input
                        id="productSearch"
                        placeholder="Cari nama produk, SKU, atau barcode..."
                    >
                </div>

                <select id="categoryFilter">
                    <option value="">Semua kategori</option>
                </select>

                <select id="stockFilter">
                    <option value="">Semua stok</option>
                    <option value="low">Stok menipis</option>
                    <option value="out">Stok habis</option>
                </select>

            </div>

            <div class="panel table-panel">

                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th>PRODUK</th>
                                <th>SKU</th>
                                <th>KATEGORI</th>
                                <th>HARGA JUAL</th>
                                <th>STOK</th>
                                <th>STATUS</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody id="productRows">
                            <tr>
                                <td colspan="7" class="empty">
                                    Memuat produk...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="table-foot">
                    <span id="productCount">0 produk</span>
                    <span>Data inventori toko</span>
                </div>

            </div>

        </section>
