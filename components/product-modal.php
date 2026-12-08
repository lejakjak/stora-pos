<!-- PRODUCT MODAL -->
<div class="modal-backdrop" id="productModal">

    <form class="modal" id="productForm">

        <div class="modal-head">
            <div>
                <div class="eyebrow">MASTER DATA</div>
                <h2 id="productModalTitle">Tambah produk</h2>
            </div>

            <button type="button" class="close-btn" data-close="productModal">
                ×
            </button>
        </div>

        <input type="hidden" id="pId">

        <div class="form-grid">

            <label>
                Nama produk *
                <input id="pName" required maxlength="160">
            </label>

            <label>
                SKU *
                <input id="pSku" required maxlength="40">
            </label>

            <label>
                Barcode
                <input id="pBarcode">
            </label>

            <label>
                Kategori
                <select id="pCategory"></select>
            </label>

            <label>
                Harga modal (Rp) *
                <input id="pCost" type="number" min="0" required>
            </label>

            <label>
                Harga jual (Rp) *
                <input id="pPrice" type="number" min="0" required>
            </label>

            <label>
                Stok awal *
                <input id="pStock" type="number" min="0" step="0.01" required>
            </label>

            <label>
                Satuan
                <select id="pUnit">
                    <option>pcs</option>
                    <option>kg</option>
                    <option>gram</option>
                    <option>liter</option>
                    <option>ml</option>
                    <option>botol</option>
                    <option>bungkus</option>
                    <option>kotak</option>
                    <option>tray</option>
                    <option>karung</option>
                </select>
            </label>

            <label>
                Stok minimum
                <input id="pMin" type="number" min="0" step="0.01" value="5">
            </label>

            <label>
                Tanggal kedaluwarsa
                <input id="pExpiry" type="date">
            </label>

            <label class="full">
                Pemasok
                <input id="pSupplier">
            </label>

            <label class="full">
              Foto produk
              <input
                  id="pImage"
                  type="file"
                  accept="image/jpeg,image/png,image/webp"
              >
              <small class="muted">
                  Format JPG, PNG, atau WEBP. Maksimal 3 MB.
              </small>
          </label>
        </div>

        <div class="modal-actions">
            <button type="button" class="btn btn-secondary" data-close="productModal">
                Batal
            </button>

            <button class="btn btn-primary" type="submit">
                Simpan produk
            </button>
        </div>

    </form>

</div>

