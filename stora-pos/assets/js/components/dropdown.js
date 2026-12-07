import { $$ } from '../core/utils.js';

/* The original select remains the source of value and change events. */
const selectValue = Object.getOwnPropertyDescriptor(
    HTMLSelectElement.prototype,
    'value'
);

let openDropdown = null;

function closeDropdown() {
    if (!openDropdown) return;

    openDropdown.close();
    openDropdown = null;
}

function enhanceSelect(select) {
    if (select.dataset.enhanced) return;
    select.dataset.enhanced = '1';

    const wrap = document.createElement('div');
    wrap.className = 'dd';

    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'dd-btn';
    button.setAttribute('aria-haspopup', 'listbox');
    button.setAttribute('aria-expanded', 'false');
    button.innerHTML = `
        <span class="dd-label"></span>
        <svg class="dd-chevron" viewBox="0 0 24 24" aria-hidden="true">
            <path d="m6 9 6 6 6-6"/>
        </svg>
    `;

    const menu = document.createElement('div');
    menu.className = 'dd-menu';
    menu.setAttribute('role', 'listbox');

    select.parentNode.insertBefore(wrap, select);
    wrap.append(button, select, menu);

    select.classList.add('dd-native');
    select.tabIndex = -1;
    select.setAttribute('aria-hidden', 'true');

    const label = button.querySelector('.dd-label');
    let items = [];
    let focusIndex = -1;

    const text = option =>
        option.textContent.replace(/\s+/g, ' ').trim();

    /* Samakan label tombol & item terpilih dengan <select> */
    function sync() {
        const selected = select.options[select.selectedIndex];

        label.textContent = selected ? text(selected) : 'Pilih';
        label.classList.toggle(
            'dd-placeholder',
            !selected || selected.value === ''
        );

        button.disabled = select.disabled;

        items.forEach((item, index) => {
            const isSelected = index === select.selectedIndex;

            item.classList.toggle('selected', isSelected);
            item.setAttribute('aria-selected', String(isSelected));
        });
    }

    /* Bangun ulang daftar pilihan dari <option> */
    function build() {
        menu.innerHTML = '';

        items = [...select.options].map((option, index) => {
            const item = document.createElement('div');

            item.className = 'dd-item';
            item.setAttribute('role', 'option');
            item.tabIndex = -1;
            item.dataset.index = index;

            const itemLabel = document.createElement('span');
            itemLabel.textContent = text(option);

            item.appendChild(itemLabel);
            item.insertAdjacentHTML(
                'beforeend',
                '<svg class="dd-check" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>'
            );

            menu.appendChild(item);

            return item;
        });

        sync();
    }

    function place() {
        const rect = button.getBoundingClientRect();
        const gap = 6;
        const maxHeight = 264;

        menu.style.minWidth = rect.width + 'px';
        menu.style.left = rect.left + 'px';

        const below = window.innerHeight - rect.bottom - gap;
        const above = rect.top - gap;
        const openUp = below < Math.min(menu.scrollHeight, maxHeight)
            && above > below;

        menu.style.maxHeight =
            Math.max(120, Math.min(maxHeight, openUp ? above : below) - 8) + 'px';

        if (openUp) {
            menu.style.top = '';
            menu.style.bottom =
                (window.innerHeight - rect.top + gap) + 'px';
        } else {
            menu.style.bottom = '';
            menu.style.top = (rect.bottom + gap) + 'px';
        }
    }

    function focusItem(index) {
        if (!items.length) return;

        focusIndex = Math.max(0, Math.min(items.length - 1, index));

        items.forEach((item, i) =>
            item.classList.toggle('focus', i === focusIndex)
        );

        items[focusIndex].scrollIntoView({ block: 'nearest' });
    }

    function open() {
        if (select.disabled || !items.length) return;

        closeDropdown();
        openDropdown = controller;

        menu.classList.add('open');
        button.setAttribute('aria-expanded', 'true');
        wrap.classList.add('is-open');

        place();
        focusItem(Math.max(0, select.selectedIndex));
    }

    function close() {
        menu.classList.remove('open');
        button.setAttribute('aria-expanded', 'false');
        wrap.classList.remove('is-open');

        items.forEach(item => item.classList.remove('focus'));
    }

    function choose(index) {
        selectValue.set.call(select, select.options[index].value);
        sync();
        closeDropdown();
        button.focus();

        select.dispatchEvent(new Event('change', { bubbles: true }));
    }

    const controller = { close };

    button.addEventListener('click', () => {
        menu.classList.contains('open') ? closeDropdown() : open();
    });

    button.addEventListener('keydown', event => {
        const isOpen = menu.classList.contains('open');

        if (['ArrowDown', 'ArrowUp', 'Enter', ' '].includes(event.key)) {
            event.preventDefault();

            if (!isOpen) {
                open();
                return;
            }

            if (event.key === 'ArrowDown') focusItem(focusIndex + 1);
            if (event.key === 'ArrowUp') focusItem(focusIndex - 1);

            if (event.key === 'Enter' || event.key === ' ') {
                choose(focusIndex);
            }
        }

        if (event.key === 'Home' && isOpen) {
            event.preventDefault();
            focusItem(0);
        }

        if (event.key === 'End' && isOpen) {
            event.preventDefault();
            focusItem(items.length - 1);
        }

        if (event.key === 'Escape' && isOpen) {
            event.stopPropagation();
            closeDropdown();
        }

        if (event.key === 'Tab') closeDropdown();
    });

    menu.addEventListener('pointermove', event => {
        const item = event.target.closest('.dd-item');

        if (item) focusItem(Number(item.dataset.index));
    });

    menu.addEventListener('click', event => {
        /* Menu berada di dalam <label>; tanpa ini klik item
           diteruskan ke tombol dan menu terbuka lagi. */
        event.preventDefault();

        const item = event.target.closest('.dd-item');

        if (item) choose(Number(item.dataset.index));
    });

    /* Nilai diubah lewat kode: select.value = ... */
    Object.defineProperty(select, 'value', {
        configurable: true,
        get() {
            return selectValue.get.call(this);
        },
        set(value) {
            selectValue.set.call(this, value);
            sync();
        }
    });

    /* Opsi diganti lewat kode: select.innerHTML = ... */
    new MutationObserver(build).observe(select, {
        childList: true,
        subtree: true,
        characterData: true
    });

    /* form.reset() mengembalikan nilai awal */
    select.form?.addEventListener('reset', () => {
        setTimeout(sync, 0);
    });

    build();
}

export function bindDropdownEvents() {
    document.addEventListener('pointerdown', event => {
        if (openDropdown && !event.target.closest('.dd')) {
            closeDropdown();
        }
    });

    window.addEventListener('resize', closeDropdown);

    window.addEventListener('scroll', event => {
        if (openDropdown && !event.target.closest?.('.dd-menu')) {
            closeDropdown();
        }
    }, true);
}

export function enhanceDropdowns() {
    $$('select').forEach(enhanceSelect);
}
