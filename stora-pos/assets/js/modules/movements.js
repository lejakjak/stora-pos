import { api } from '../core/api.js';
import { $, dateTime, esc, number } from '../core/utils.js';

export async function loadMovements() {
    const rows = await api('movements');

    $('#movementRows').innerHTML = rows.length
        ? rows.map(movement => `
            <tr>
                <td>${dateTime(movement.created_at)}</td>
                <td><strong>${esc(movement.name)}</strong></td>
                <td>${esc(movement.sku)}</td>
                <td>${esc(movement.movement_type)}</td>
                <td>
                    ${number(movement.quantity)}
                    ${esc(movement.unit)}
                </td>
                <td>${esc(movement.note || '—')}</td>
            </tr>
        `).join('')
        : `
            <tr>
                <td colspan="6" class="empty">
                    Belum ada pergerakan stok.
                </td>
            </tr>
        `;
}
