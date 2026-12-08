import { api } from '../core/api.js';
import { cart, products, setCart, setProducts } from '../core/state.js';
import { $, $$, esc, number, rupiah } from '../core/utils.js';
import { bindReceiptEvents, showReceipt } from '../components/modal.js';
import { toast } from '../components/toast.js';

let activePosCategory = 'all';

/* Load POS products */
export async function loadPos() {
    setProducts(await api('products'));
    renderPosProducts();
}

/* Render product catalog */
export function renderPosProducts() {
    const query = $('#posSearch').value.toLowerCase();

    const list = products.filter(p => {
        const matchesSearch =
            p.name.toLowerCase().includes(query) ||
            p.sku.toLowerCase().includes(query) ||
            (p.barcode || '').includes(query);

        const matchesCategory =
            activePosCategory === 'all' ||
            p.category === activePosCategory;

        return Number(p.stock) > 0 &&
            matchesSearch &&
            matchesCategory;
    });

    $('#posProductCount').textContent = `${list.length} produk`;

    $('#posProductGrid').innerHTML = list.length
        ? list.map(p => `
            <button
                type="button"
                class="pos-product"
                onclick="addCart(${Number(p.id)})"
            >
                <div class="pos-product-image">
                    ${
                        p.image
                        ? `<img
                            src="${esc(p.image)}"
                            alt="${esc(p.name)}"
                            loading="lazy"
                            onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"
                        >
                        <div class="pos-product-placeholder" style="display:none">
                            ${esc(p.name.charAt(0).toUpperCase())}
                        </div>`
                        : `<div class="pos-product-placeholder">
                            ${esc(p.name.charAt(0).toUpperCase())}
                        </div>`
                    }

                    <span class="pos-stock-badge ${
                        Number(p.stock) <= Number(p.min_stock) ? 'low' : ''
                    }">
                        ${number(p.stock)} ${esc(p.unit)}
                    </span>
                </div>

                <strong>${esc(p.name)}</strong>

                <small>
                    ${esc(p.sku)} · ${number(p.stock)} ${esc(p.unit)}
                </small>

                <b>${rupiah(p.selling_price)}</b>
            </button>
        `).join('')
        : '<div class="empty">Produk tidak ditemukan atau stok habis.</div>';
}

function addCart(id) {
    const product = products.find(
        item => Number(item.id) === id
    );

    if (!product) return;

    const item = cart.find(
        entry => entry.product_id === id
    );

    if (item) {
        if (item.quantity + 1 > Number(product.stock)) {
            toast('Jumlah melebihi stok tersedia.');
            return;
        }

        item.quantity++;

    } else {
        cart.push({
            product_id: id,
            quantity: 1
        });
    }

    renderCart();
}

function qtyCart(id, delta) {
    const item = cart.find(
        entry => entry.product_id === id
    );

    const product = products.find(
        entry => Number(entry.id) === id
    );

    if (!item || !product) return;

    item.quantity += delta;

    if (item.quantity <= 0) {
        setCart(cart.filter(entry => entry.product_id !== id));

    } else if (item.quantity > Number(product.stock)) {
        item.quantity = Number(product.stock);

        toast('Jumlah dibatasi stok tersedia.');
    }

    renderCart();
}

function cartSubtotal() {
    return cart.reduce((sum, item) => {
        const product = products.find(
            entry => Number(entry.id) === item.product_id
        );

        return sum +
            Number(product?.selling_price || 0) * item.quantity;
    }, 0);
}

function renderCart() {
    const subtotal = cartSubtotal();

    const discount = Number($('#discountInput').value || 0);
    const total = Math.max(0, subtotal - discount);

    const isCash = $('#paymentMethod').value === 'Tunai';
    const paid = isCash ? Number($('#paidInput').value || 0) : total;

    $('#paidInput').classList.toggle(
        'is-short',
        isCash && cart.length > 0 && $('#paidInput').value !== '' && paid < total
    );

    $('#cartCount').textContent =
        cart.reduce((sum, item) => sum + item.quantity, 0) + ' item';

    $('#cartSubtotal').textContent = rupiah(subtotal);
    $('#cartTotal').textContent = rupiah(total);

    $('#changeAmount').textContent = rupiah(
        isCash ? Math.max(0, paid - total) : 0
    );

    $('#cartItems').innerHTML = cart.length
        ? cart.map(item => {
            const product = products.find(
                entry => Number(entry.id) === item.product_id
            );

            if (!product) return '';

            return `
                <div class="cart-item">

                    <div>
                        <strong>${esc(product.name)}</strong>

                        <small>
                            ${rupiah(product.selling_price)}
                            / ${esc(product.unit)}
                        </small>
                    </div>

                    <div class="qty-control">

                        <button onclick="qtyCart(${Number(product.id)}, -1)">
                            −
                        </button>

                        <span>${number(item.quantity)}</span>

                        <button onclick="qtyCart(${Number(product.id)}, 1)">
                            +
                        </button>

                    </div>

                </div>
            `;
        }).join('')
        : `
            <div class="cart-empty">
                Keranjang masih kosong.<br>
                <small>Pilih produk untuk memulai transaksi.</small>
            </div>
        `;
}

function clearQuickCashActive() {
    $$('.quick-cash-btn').forEach(btn => btn.classList.remove('active'));
}

/* Tampilkan/sembunyikan kolom uang diterima sesuai metode */
export function syncPaymentMethod() {
    const isCash = $('#paymentMethod').value === 'Tunai';

    $('#paidField').hidden = !isCash;
    if ($('#quickCashGroup')) {
        $('#quickCashGroup').hidden = !isCash;
    }
    $('#paidInput').disabled = !isCash;

    if (!isCash) $('#paidInput').value = '';

    renderCart();
}

const wait = ms => new Promise(resolve => setTimeout(resolve, ms));

let isPaying = false;

async function checkout(refresh, go) {
    if (isPaying) return;

    if (!cart.length) {
        toast('Keranjang masih kosong.');
        return;
    }

    const subtotal = cartSubtotal();

    const discount = Number($('#discountInput').value || 0);

    if (!Number.isFinite(discount) || discount < 0) {
        toast('Diskon tidak boleh negatif.');
        return;
    }

    if (discount > subtotal) {
        toast('Diskon tidak boleh melebihi subtotal.');
        return;
    }

    const total = subtotal - discount;
    const method = $('#paymentMethod').value;
    const isCash = method === 'Tunai';

    const paid = isCash
        ? Number($('#paidInput').value || 0)
        : total;

    if (isCash && (!Number.isFinite(paid) || paid < total)) {
        toast(
            paid > 0
                ? `Uang diterima kurang ${rupiah(total - paid)}.`
                : 'Masukkan uang yang diterima.'
        );
        $('#paidInput').focus();
        return;
    }

    const button = $('#payButton');
    const label = button.textContent;

    isPaying = true;
    button.disabled = true;
    button.textContent = 'Memproses…';

    try {
        const result = await api('checkout', {
            method: 'POST',
            body: {
                items: cart,
                discount,
                payment_method: method,
                paid
            }
        });

        setCart([]);

        $('#discountInput').value = 0;
        $('#paidInput').value = '';

        renderCart();

        button.textContent = 'Mencetak struk…';

        /* Jeda singkat, lalu popup muncul setelah data ter-refresh */
        await Promise.all([refresh(), wait(900)]);

        go('pos');
        showReceipt({
            ...result,
            paid: result.paid ?? paid,
            payment_method: result.payment_method ?? method
        });

    } catch (error) {
        toast(error.message);

    } finally {
        isPaying = false;
        button.disabled = false;
        button.textContent = label;
    }
}

export function bindPosEvents({ refresh, go }) {
    // The generated buttons call these handlers from their HTML attributes.
    window.addCart = addCart;
    window.qtyCart = qtyCart;

    /* Product search */
    $('#posSearch').addEventListener(
        'input',
        renderPosProducts
    );

    $$('#posCategoryList .pos-category').forEach(button => {
        button.addEventListener('click', () => {
            $$('#posCategoryList .pos-category').forEach(item => {
                item.classList.remove('active');
            });

            button.classList.add('active');
            activePosCategory = button.dataset.category;

            renderPosProducts();
        });
    });

    $('#discountInput').addEventListener('input', () => {
        clearQuickCashActive();
        renderCart();
    });

    $('#paidInput').addEventListener('input', () => {
        clearQuickCashActive();
        renderCart();
    });

    $('#clearCart').onclick = () => {
        setCart([]);
        $('#paidInput').value = '';
        clearQuickCashActive();
        renderCart();
    };

    document.addEventListener('click', event => {
        const button = event.target.closest('.quick-cash-btn');
        if (!button) return;

        if ($('#paymentMethod').value !== 'Tunai') return;

        if (!cart.length) {
            toast('Pilih produk ke keranjang terlebih dahulu.');
            return;
        }

        const subtotal = cartSubtotal();

        const discount = Math.max(0, Number($('#discountInput').value || 0));
        const total = Math.max(0, subtotal - discount);
        const value = button.dataset.cash;

        $('#paidInput').value = value === 'exact' ? total : Number(value);

        clearQuickCashActive();
        button.classList.add('active');

        renderCart();
    });

    $('#paymentMethod').addEventListener('change', syncPaymentMethod);
    bindReceiptEvents();

    $('#payButton').onclick = () => checkout(refresh, go);
}
