<!-- RECEIPT POPUP -->
<div class="modal-backdrop" id="receiptModal" role="dialog" aria-modal="true" aria-labelledby="receiptTitle">

    <div class="modal receipt-modal">

        <div class="receipt-check" aria-hidden="true">
            <svg viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
        </div>

        <h2 id="receiptTitle">Cetak struk berhasil</h2>
        <p class="muted receipt-sub">Transaksi sudah tersimpan dan stok diperbarui.</p>

        <dl class="receipt-list">
            <div><dt>No. invoice</dt><dd id="receiptInvoice">-</dd></div>
            <div><dt>Metode</dt><dd id="receiptMethod">-</dd></div>
            <div><dt>Total</dt><dd id="receiptTotal">-</dd></div>
            <div><dt>Dibayar</dt><dd id="receiptPaid">-</dd></div>
            <div class="receipt-change"><dt>Kembalian</dt><dd id="receiptChange">-</dd></div>
        </dl>

        <div class="modal-actions">
            <button type="button" class="btn btn-primary" id="receiptClose">Selesai</button>
        </div>

    </div>

</div>

