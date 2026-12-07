import { $ } from './core/utils.js';
import { bindNavigation } from './core/navigation.js';
import { bindDropdownEvents, enhanceDropdowns } from './components/dropdown.js';
import { bindModalCloseButtons } from './components/modal.js';
import { toast } from './components/toast.js';
import { loadDashboard } from './modules/dashboard.js';
import { bindProductEvents, loadCategories, loadProducts } from './modules/products.js';
import { loadInventory } from './modules/inventory.js';
import { bindPosEvents, loadPos, renderPosProducts, syncPaymentMethod } from './modules/pos.js';
import { loadMovements } from './modules/movements.js';
import { loadTransactions } from './modules/transactions.js';
import { loadReport } from './modules/reports.js';

async function refresh() {
    await loadProducts();
    await loadDashboard();

    if ($('#page-inventory').classList.contains('active')) {
        await loadInventory(refresh);
    }

    if ($('#page-pos').classList.contains('active')) {
        renderPosProducts();
    }
}

bindDropdownEvents();

const go = bindNavigation({
    dashboard: { label: 'Dashboard', load: loadDashboard },
    products: { label: 'Manajemen Produk', load: loadProducts },
    inventory: { label: 'Persediaan', load: () => loadInventory(refresh) },
    pos: { label: 'Kasir & Penjualan POS', load: loadPos },
    movements: { label: 'Pergerakan Stok', load: loadMovements },
    transactions: { label: 'Riwayat Transaksi', load: loadTransactions },
    reports: { label: 'Laporan Penjualan', load: loadReport }
});

bindModalCloseButtons();
bindProductEvents(refresh);
bindPosEvents({ refresh, go });
enhanceDropdowns();

async function init() {
    const now = new Date();

    $('#todayLabel').textContent = now.toLocaleDateString('id-ID', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    });

    await loadCategories();
    await loadProducts();
    await loadDashboard();

    const initialPage = location.hash.slice(1);

    if (initialPage && $('#page-' + initialPage)) {
        go(initialPage);
    }

    syncPaymentMethod();
}

init().catch(error => {
    toast(error.message);
});
