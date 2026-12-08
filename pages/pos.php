        <!-- POS -->
        <section class="page" id="page-pos">

    <div class="page-heading">
        <div>
            <div class="eyebrow">TOKO SEJAHTERA / REGISTER #01</div>
            <h1>Kasir &amp; Penjualan POS</h1>
            <p class="muted">
                Kelola transaksi penjualan toko.
            </p>
        </div>
        <img class="hero-brand-logo" src="assets/images/stora-brand-logo.png" alt="stora. — Smarter Retail, Simplified">

    </div>

    <div class="pos-layout">

        <!-- AREA KATALOG PRODUK -->
        <div class="pos-products">

            <!-- PENCARIAN -->
            <div class="pos-toolbar">

                <div class="search-box pos-search">
                    <span>⌕</span>
                    <input
                        id="posSearch"
                        type="search"
                        placeholder="Cari produk atau scan barcode..."
                    >
                </div>

                <span class="pos-register-status">
                    <span class="register-dot"></span>
                    Register #01 aktif
                </span>

            </div>

            <!-- KATEGORI -->
            <div class="pos-category-list" id="posCategoryList">

                <button
                    class="pos-category active"
                    type="button"
                    data-category="all"
                >
                    Semua produk
                </button>

                <button
                    class="pos-category"
                    type="button"
                    data-category="Sembako"
                >
                    Sembako
                </button>

                <button
                    class="pos-category"
                    type="button"
                    data-category="Minuman"
                >
                    Minuman
                </button>

                <button
                    class="pos-category"
                    type="button"
                    data-category="Makanan & Camilan"
                >
                    Makanan & Camilan
                </button>

                <button
                    class="pos-category"
                    type="button"
                    data-category="Telur & Protein"
                >
                    Telur & Protein
                </button>

                <button
                    class="pos-category"
                    type="button"
                    data-category="Susu & Olahan"
                >
                    Susu & Olahan
                </button>

            </div>

            <!-- INFORMASI KATALOG -->
            <div class="pos-catalog-heading">
                <div>
                    <h3>Katalog produk</h3>
                    <p>Pilih produk untuk memasukkannya ke keranjang.</p>
                </div>

                <span id="posProductCount">0 produk</span>
            </div>

            <!-- GRID PRODUK -->
            <div id="posProductGrid" class="product-grid">

                <div class="pos-loading">
                    Memuat katalog produk...
                </div>

            </div>

        </div>

        <!-- PANEL KERANJANG -->
        <aside class="cart-panel">

            <div class="cart-title">
                <div>
                    <div class="eyebrow">ACTIVE CHECKOUT</div>
                    <h3>Keranjang belanja</h3>
                    <p id="cartCount">0 item</p>
                </div>

                <button
                    class="text-button"
                    id="clearCart"
                    type="button"
                >
                    Kosongkan
                </button>
            </div>

            <!-- ITEM KERANJANG -->
            <div id="cartItems" class="cart-items">

                <div class="cart-empty">
                    Keranjang masih kosong.
                    <br>
                    <small>
                        Pilih produk untuk memulai transaksi.
                    </small>
                </div>

            </div>

            <!-- RINGKASAN PEMBAYARAN -->
            <div class="cart-summary">

                <div>
                    <span>Subtotal</span>
                    <strong id="cartSubtotal">Rp 0</strong>
                </div>

                <div>
                    <span>Diskon (Rp)</span>
                    <input
                        id="discountInput"
                        type="number"
                        min="0"
                        value="0"
                    >
                </div>

                <div class="grand-total">
                    <span>Total pembayaran</span>
                    <strong id="cartTotal">Rp 0</strong>
                </div>

                <label>
                    Metode pembayaran

                    <select id="paymentMethod">
                        <option>Tunai</option>
                        <option>QRIS</option>
                        <option>Transfer Bank</option>
                        <option>Kartu Debit</option>
                    </select>
                </label>

                <label id="paidField">
                    Uang diterima

                    <input
                        id="paidInput"
                        type="number"
                        min="0"
                        placeholder="Masukkan nominal"
                    >
                </label>

                <div class="quick-cash" id="quickCashGroup" aria-label="Pilihan pecahan uang cepat">
                    <button type="button" class="quick-cash-btn" data-cash="exact">Uang Pas</button>
                    <button type="button" class="quick-cash-btn" data-cash="5000">Rp 5 rb</button>
                    <button type="button" class="quick-cash-btn" data-cash="10000">Rp 10 rb</button>
                    <button type="button" class="quick-cash-btn" data-cash="20000">Rp 20 rb</button>
                    <button type="button" class="quick-cash-btn" data-cash="50000">Rp 50 rb</button>
                    <button type="button" class="quick-cash-btn" data-cash="100000">Rp 100 rb</button>
                </div>

                <div class="change-line">
                    <span>Kembalian</span>
                    <strong id="changeAmount">Rp 0</strong>
                </div>

                <button
                    class="btn btn-primary pay-button"
                    id="payButton"
                    type="button"
                >
                    Proses pembayaran
                </button>

            </div>

        </aside>

    </div>

      </section>
