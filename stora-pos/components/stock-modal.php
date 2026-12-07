<!-- STOCK MODAL -->
<div class="modal-backdrop" id="stockModal">

    <form class="modal small-modal" id="stockForm">

        <div class="modal-head">
            <div>
                <div class="eyebrow">INVENTORY CONTROL</div>
                <h2>Perbarui stok</h2>
            </div>

            <button type="button" class="close-btn" data-close="stockModal">
                ×
            </button>
        </div>

        <label>
            Produk
            <select id="stockProduct" required></select>
        </label>

        <label>
            Jenis pergerakan
            <select id="stockType">
                <option>Masuk</option>
                <option>Keluar</option>
                <option>Penyesuaian</option>
            </select>
        </label>

        <label>
            Jumlah
            <input id="stockQty" type="number" min="0.01" step="0.01" required>
        </label>

        <label>
            Catatan
            <input id="stockNote" placeholder="Contoh: Pembelian dari pemasok">
        </label>

        <div class="modal-actions">
            <button type="button" class="btn btn-secondary" data-close="stockModal">
                Batal
            </button>

            <button class="btn btn-primary">
                Simpan perubahan
            </button>
        </div>

    </form>

</div>

