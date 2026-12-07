import { $ } from '../core/utils.js';

export function toast(message) {
    const element = $('#toast');

    element.textContent = message;
    element.classList.add('show');

    setTimeout(() => {
        element.classList.remove('show');
    }, 2600);
}
