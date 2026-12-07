import { api } from '../core/api.js';
import { $, rupiah } from '../core/utils.js';

export async function loadReport() {
    const data = await api('report');

    const max = Math.max(
        1,
        ...data.sales.map(item => Number(item.total))
    );

    $('#reportContent').innerHTML = data.sales.length
        ? data.sales.map(item => `
            <div class="report-row">

                <span>
                    ${new Date(item.day + 'T00:00:00')
                        .toLocaleDateString('id-ID', {
                            day: '2-digit',
                            month: 'short'
                        })}
                </span>

                <div class="report-track">
                    <span style="width:${Number(item.total) / max * 100}%"></span>
                </div>

                <strong>${rupiah(item.total)}</strong>

            </div>
        `).join('')
        : 'Belum ada transaksi dalam 7 hari terakhir.';
}
