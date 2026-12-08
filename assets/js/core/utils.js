export const $ = selector => document.querySelector(selector);
export const $$ = selector => [...document.querySelectorAll(selector)];

export const rupiah = value =>
    'Rp ' + Number(value || 0).toLocaleString('id-ID', {
        maximumFractionDigits: 0
    });

export const number = value =>
    Number(value || 0).toLocaleString('id-ID', {
        maximumFractionDigits: 2
    });

export const dateTime = value =>
    new Date(value.replace(' ', 'T')).toLocaleString('id-ID', {
        dateStyle: 'medium',
        timeStyle: 'short'
    });

export function esc(value) {
    return String(value ?? '').replace(/[&<>"']/g, character => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;'
    })[character]);
}

export function status(product) {
    if (Number(product.stock) <= 0) {
        return '<span class="status out">Stok habis</span>';
    }

    if (Number(product.stock) <= Number(product.min_stock)) {
        return '<span class="status low">Stok menipis</span>';
    }

    return '<span class="status ok">Tersedia</span>';
}
