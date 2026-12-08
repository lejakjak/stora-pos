import { api } from '../core/api.js';
import { $, dateTime, esc, rupiah } from '../core/utils.js';

export async function loadTransactions() {
    const rows = await api('transactions');

    $('#transactionRows').innerHTML = rows.length
        ? rows.map(transaction => `
            <tr>
                <td><strong>${esc(transaction.invoice_no)}</strong></td>
                <td>${dateTime(transaction.created_at)}</td>
                <td>${esc(transaction.payment_method)}</td>
                <td class="right">${rupiah(transaction.total)}</td>
                <td class="right">${rupiah(transaction.paid)}</td>
                <td class="right">${rupiah(transaction.change_amount)}</td>
            </tr>
        `).join('')
        : `
            <tr>
                <td colspan="6" class="empty">
                    Belum ada transaksi.
                </td>
            </tr>
        `;
}
