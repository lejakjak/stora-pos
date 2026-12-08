import { api } from '../core/api.js';
import { $, dateTime, esc, number, rupiah } from '../core/utils.js';

export async function loadDashboard() {
    const data = await api('dashboard');

    $('#salesToday').textContent = rupiah(data.today.sales);

    $('#transactionCount').innerHTML = `
        ${data.today.transactions || 0}
        <small class="metric-unit">Transaksi</small>
    `;

    $('#totalProducts').innerHTML = `
        ${data.counts.total_products || 0}
        <small class="metric-unit">SKU</small>
    `;

    $('#lowStock').innerHTML = `
        ${data.counts.low_stock || 0}
        <small class="metric-unit">Produk</small>
    `;

    $('#outStockSummary').textContent =
        `${data.counts.out_stock || 0} produk stok habis`;

    $('#categorySummary').textContent =
        'Produk terdaftar dalam katalog';

    $('#recentTransactions').innerHTML = data.recent.length
        ? data.recent.map(transaction => `
            <tr>
                <td><strong>${esc(transaction.invoice_no)}</strong></td>
                <td>${dateTime(transaction.created_at)}</td>
                <td>${esc(transaction.payment_method)}</td>
                <td class="right">${rupiah(transaction.total)}</td>
                <td><span class="status ok">Selesai</span></td>
            </tr>
        `).join('')
        : `
            <tr>
                <td colspan="5" class="empty">
                    Belum ada transaksi.
                </td>
            </tr>
        `;

    const sales = await api('report');

    renderChart(sales.sales);
    renderPayments(
        data.payments || [],
        Number(data.today.transactions || 0)
    );

    renderBest(data.best || []);
}

function renderPayments(rows, total) {
    const colors = [
        '#DDB45D',
        '#76594C',
        '#66836A',
        '#B9A58C'
    ];

    const sum = rows.reduce(
        (amount, row) => amount + Number(row.amount),
        0
    );

    $('#paymentTotal').textContent = total;

    if (!rows.length) {
        $('#paymentDonut').style.background = '#EEE8DF';

        $('#paymentLegend').innerHTML = `
            <div class="empty">
                Belum ada transaksi hari ini.
            </div>
        `;

        return;
    }

    let offset = 0;
    const stops = [];

    rows.forEach((row, index) => {
        const percentage = sum
            ? Number(row.amount) / sum * 100
            : 0;

        stops.push(
            `${colors[index % colors.length]} ${offset}% ${offset + percentage}%`
        );

        offset += percentage;
    });

    $('#paymentDonut').style.background =
        `conic-gradient(${stops.join(',')})`;

    $('#paymentLegend').innerHTML = rows.map((row, index) => `
        <div class="payment-row">
            <span class="payment-label">
                <i style="background:${colors[index % colors.length]}"></i>

                <span>
                    ${esc(row.payment_method)}
                    <small>${Number(row.transactions)} transaksi</small>
                </span>
            </span>

            <strong>${rupiah(row.amount)}</strong>
        </div>
    `).join('');
}

function renderBest(rows) {
    $('#bestProducts').innerHTML = rows.length
        ? rows.map((product, index) => `
            <div class="best-row">
                <span class="best-rank">${index + 1}</span>

                <div class="best-product">
                    <strong>${esc(product.product_name)}</strong>
                    <small>${number(product.qty)} unit terjual</small>
                </div>

                <strong class="best-revenue">
                    ${rupiah(product.revenue)}
                </strong>
            </div>
        `).join('')
        : `
            <div class="empty">
                Belum ada data penjualan.
            </div>
        `;
}

function renderChart(rows) {
    const normalized = rows || [];

    const max = Math.max(
        1,
        ...normalized.map(row => Number(row.total))
    );

    if (!normalized.length) {
        $('#salesChart').innerHTML = `
            <div class="empty-chart">
                Belum ada data penjualan. Transaksi akan tampil di sini.
            </div>
        `;

        return;
    }

    $('#salesChart').innerHTML = normalized.map((row, index) => `
        <div class="chart-column">

            <div class="chart-value">
                ${Number(row.total) > 0 ? rupiah(row.total) : ''}
            </div>

            <div
                class="chart-bar ${index === normalized.length - 1 ? 'today' : ''}"
                style="height:${Math.max(2, Number(row.total) / max * 82)}%"
            ></div>

            <span>
                ${new Date(row.day + 'T00:00:00').toLocaleDateString(
                    'id-ID',
                    { weekday: 'short' }
                )}
            </span>

        </div>
    `).join('');
}
