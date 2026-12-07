import { api, uploadProductImage } from '../core/api.js';
import { categories, products, setCategories, setProducts } from '../core/state.js';
import { $, esc, number, rupiah, status } from '../core/utils.js';
import { confirmDialog } from '../components/modal.js';
import { toast } from '../components/toast.js';

export async function loadCategories() {
    setCategories(await api('categories'));

    const options = categories.map(category => `
        <option value="${esc(category.id)}">
            ${esc(category.name)}
        </option>
    `).join('');

    $('#categoryFilter').innerHTML =
        '<option value="">Semua kategori</option>' + options;

    $('#pCategory').innerHTML =
        '<option value="">Tanpa kategori</option>' + options;
}

export async function loadProducts() {
    setProducts(await api('products'));
    renderProducts();
}

function renderProducts() {
    let q = $('#productSearch').value.toLowerCase();
    let cat = $('#categoryFilter').value;
    let filter = $('#stockFilter').value;

    let rows = products.filter(p =>
        (p.name.toLowerCase().includes(q) ||
        p.sku.toLowerCase().includes(q) ||
        (p.barcode || '').includes(q)) &&
        (!cat || String(p.category_id) === cat) &&
        (!filter ||
            (filter === 'low' &&
            Number(p.stock) > 0 &&
            Number(p.stock) <= Number(p.min_stock)) ||
            (filter === 'out' && Number(p.stock) <= 0))
    );

    $('#productCount').textContent = rows.length + ' produk';

    $('#productRows').innerHTML = rows.length
        ? rows.map(p => `
            <tr>
                <td>
                    <div class="table-product">
                        ${
                            p.image
                            ? `<img src="${esc(p.image)}"
                                alt="${esc(p.name)}"
                                style="width:48px;height:48px;object-fit:cover;border-radius:9px;">`
                            : `<div class="product-thumb">${esc(p.name.slice(0,1).toUpperCase())}</div>`
                        }

                        <div>
                            <strong>${esc(p.name)}</strong>
                            <small>${esc(p.supplier || 'Tanpa pemasok')}</small>
                        </div>
                    </div>
                </td>

                <td>${esc(p.sku)}</td>
                <td>${esc(p.category || '—')}</td>
                <td>${rupiah(p.selling_price)}</td>
                <td>${number(p.stock)} ${esc(p.unit)}</td>
                <td>${status(p)}</td>

                <td>
                    <div class="row-actions">
                        <button
                            type="button"
                            class="row-action"
                            title="Edit produk"
                            aria-label="Edit ${esc(p.name)}"
                            onclick="editProduct(${p.id})"
                        >
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M4 20h4L19 9a2.1 2.1 0 0 0-3-3L5 17v3Z"/>
                                <path d="m14.5 7.5 3 3"/>
                            </svg>
                        </button>

                        <button
                            type="button"
                            class="row-action danger"
                            title="Hapus produk"
                            aria-label="Hapus ${esc(p.name)}"
                            onclick="deleteProduct(${p.id})"
                        >
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13M10 11v6M14 11v6"/>
                            </svg>
                        </button>
                    </div>
                </td>
            </tr>
        `).join('')
        : '<tr><td colspan="7" class="empty">Produk tidak ditemukan.</td></tr>';
}

function openProduct(product) {
    $('#productForm').reset();

    $('#pId').value = product?.id || '';

    $('#productModalTitle').textContent = product
        ? 'Edit produk'
        : 'Tambah produk';

    $('#pName').value = product?.name || '';
    $('#pSku').value = product?.sku || '';
    $('#pBarcode').value = product?.barcode || '';
    $('#pCategory').value = product?.category_id || '';
    $('#pCost').value = product?.cost_price || 0;
    $('#pPrice').value = product?.selling_price || 0;
    $('#pStock').value = product?.stock || 0;
    $('#pUnit').value = product?.unit || 'pcs';
    $('#pMin').value = product?.min_stock ?? 5;
    $('#pExpiry').value = product?.expiry_date || '';
    $('#pSupplier').value = product?.supplier || '';

    $('#productModal').classList.add('open');
}

export function bindProductEvents(refresh) {
    $('#productSearch').addEventListener('input', renderProducts);
    $('#categoryFilter').addEventListener('change', renderProducts);
    $('#stockFilter').addEventListener('change', renderProducts);

    $('#addProductBtn').onclick = () => openProduct();

    window.editProduct = id => {
        const product = products.find(item => Number(item.id) === id);

        if (product) openProduct(product);
    };

    window.deleteProduct = async id => {
        const product = products.find(item => Number(item.id) === id);

        const confirmed = await confirmDialog({
            title: 'Hapus produk?',
            message: `${product ? '"' + product.name + '"' : 'Produk ini'} akan dihapus dari katalog. ` +
                'Produk yang sudah memiliki transaksi tidak dapat dihapus.',
            confirmText: 'Hapus produk'
        });

        if (!confirmed) return;

        try {
            await api('products', {
                method: 'DELETE',
                query: '&id=' + encodeURIComponent(id)
            });

            toast('Produk dihapus.');
            await refresh();

        } catch (error) {
            toast(error.message);
        }
    };

    $('#productForm').onsubmit = async e => {
        e.preventDefault();

        const id = $('#pId').value;
        const imageFile = $('#pImage').files[0];

        if (imageFile) {
            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(imageFile.type)) {
                toast('Format foto harus JPG, PNG, atau WEBP.');
                return;
            }

            if (imageFile.size > 3 * 1024 * 1024) {
                toast('Ukuran foto maksimal 3 MB.');
                return;
            }
        }

        const body = {
            id: Number(id),
            name: $('#pName').value,
            sku: $('#pSku').value,
            barcode: $('#pBarcode').value,
            category_id: $('#pCategory').value,
            cost_price: Number($('#pCost').value),
            selling_price: Number($('#pPrice').value),
            stock: Number($('#pStock').value),
            unit: $('#pUnit').value,
            min_stock: Number($('#pMin').value),
            expiry_date: $('#pExpiry').value,
            supplier: $('#pSupplier').value
        };

        try {
            const result = await api('products', {
                method: id ? 'PUT' : 'POST',
                body
            });

            const productId = id || result.id;

            if (imageFile) {
                await uploadProductImage(productId, imageFile);
            }

            $('#productModal').classList.remove('open');

            toast(
                id
                    ? 'Produk berhasil diperbarui.'
                    : 'Produk berhasil ditambahkan.'
            );

            await refresh();

        } catch (error) {
            toast(error.message);
        }
    };
}
