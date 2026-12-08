import { $, $$, rupiah } from '../core/utils.js';

export function bindModalCloseButtons() {
    $$('[data-close]').forEach(button => {
        button.addEventListener('click', () => {
            $('#' + button.dataset.close).classList.remove('open');
        });
    });
}

/* Dialog konfirmasi bertema (pengganti confirm() bawaan browser) */
export function confirmDialog({ title, message, confirmText = 'Hapus' }) {
    return new Promise(resolve => {
        const modal = $('#confirmModal');
        const ok = $('#confirmOk');
        const cancel = $('#confirmCancel');

        $('#confirmTitle').textContent = title;
        $('#confirmMessage').textContent = message;
        ok.textContent = confirmText;

        const finish = answer => {
            modal.classList.remove('open');
            ok.removeEventListener('click', onOk);
            cancel.removeEventListener('click', onCancel);
            modal.removeEventListener('click', onBackdrop);
            document.removeEventListener('keydown', onKey, true);
            resolve(answer);
        };

        const onOk = () => finish(true);
        const onCancel = () => finish(false);
        const onBackdrop = event => {
            if (event.target === modal) finish(false);
        };
        const onKey = event => {
            if (event.key === 'Escape') {
                event.stopPropagation();
                finish(false);
            }
        };

        ok.addEventListener('click', onOk);
        cancel.addEventListener('click', onCancel);
        modal.addEventListener('click', onBackdrop);
        document.addEventListener('keydown', onKey, true);

        modal.classList.add('open');

        /* Fokus awal di "Batal" supaya Enter tidak langsung menghapus */
        cancel.focus();
    });
}

export function showReceipt(result) {
    $('#receiptInvoice').textContent = result.invoice_no;
    $('#receiptMethod').textContent = result.payment_method;
    $('#receiptTotal').textContent = rupiah(result.total);
    $('#receiptPaid').textContent = rupiah(result.paid);
    $('#receiptChange').textContent = rupiah(result.change);

    $('#receiptModal').classList.add('open');
    $('#receiptClose').focus();
}

function closeReceipt() {
    $('#receiptModal').classList.remove('open');
}

export function bindReceiptEvents() {
    $('#receiptClose').addEventListener('click', closeReceipt);

    $('#receiptModal').addEventListener('click', event => {
        if (event.target === event.currentTarget) closeReceipt();
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') closeReceipt();
    });
}
