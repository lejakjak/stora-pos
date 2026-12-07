import { $, $$ } from './utils.js';

export function bindNavigation(pages) {
    function go(page) {
        $$('.page').forEach(element => {
            element.classList.toggle('active', element.id === 'page-' + page);
        });

        $$('.nav-item').forEach(element => {
            element.classList.toggle('active', element.dataset.page === page);
        });

        const route = Object.hasOwn(pages, page) ? pages[page] : undefined;

        $('#pageCrumb').textContent = route?.label || 'Ringkasan';
        route?.load();

        history.replaceState(null, '', '#' + page);
    }

    $$('[data-page]').forEach(button => {
        button.addEventListener('click', () => {
            go(button.dataset.page);
        });
    });

    $$('[data-go]').forEach(button => {
        button.addEventListener('click', () => {
            go(button.dataset.go);
        });
    });

    return go;
}
