import { api } from '../core/api.js';
import { products, setProducts } from '../core/state.js';
import { $, esc, number, rupiah, status } from '../core/utils.js';
import { toast } from '../components/toast.js';
import { loadProducts } from './products.js';

export async function loadInventory(refresh) {
    setProducts(await api('products'));

    const data = await api('dashboard');

    $('#inventoryValue').textContent =
        rupiah(data.counts.inventory_value);

    $('#inventoryLow').textContent =
        data.counts.low_stock || 0;

    $('#inventoryOut').textContent =
        data.counts.out_stock || 0;

    $('#inventoryRows').innerHTML = products.map(product => `
        <tr>
            <td><strong>${esc(product.name)}</strong></td>
            <td>${esc(product.sku)}</td>
            <td>${number(product.stock)} ${esc(product.unit)}</td>
            <td>${number(product.min_stock)} ${esc(product.unit)}</td>
            <td>${status(product)}</td>
        </tr>
    `).join('');

    $('#stockActionBtn').onclick = async () => {
        await loadProducts();

        $('#stockProduct').innerHTML = products.map(product => `
            <option value="${Number(product.id)}">
                ${esc(product.name)} — stok
                ${number(product.stock)} ${esc(product.unit)}
            </option>
        `).join('');

        $('#stockForm').reset();
        $('#stockModal').classList.add('open');
    };

    $('#stockForm').onsubmit = async event => {
        event.preventDefault();

        try {
            await api('stock', {
                method: 'POST',
                body: {
                    product_id: Number($('#stockProduct').value),
                    type: $('#stockType').value,
                    quantity: Number($('#stockQty').value),
                    note: $('#stockNote').value
                }
            });

            $('#stockModal').classList.remove('open');

            toast('Pergerakan stok tersimpan.');

            await refresh();

        } catch (error) {
            toast(error.message);
        }
    };
}
