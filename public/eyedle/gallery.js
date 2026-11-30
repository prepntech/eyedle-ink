const filters = document.querySelector('.filters');
const tattoos = document.querySelectorAll('[data-style]');
const status = document.querySelector('#gallery-status');

filters.hidden = false;
filters.addEventListener('click', (event) => {
    const selected = event.target.closest('[data-filter]');
    if (!selected) {
        return;
    }

    for (const filter of filters.querySelectorAll('[data-filter]')) {
        filter.setAttribute('aria-pressed', String(filter === selected));
    }

    let visible = 0;
    for (const tattoo of tattoos) {
        tattoo.hidden = selected.dataset.filter !== 'All work' && selected.dataset.filter !== tattoo.dataset.style;
        visible += Number(!tattoo.hidden);
    }

    status.textContent = visible === 1 ? '1 tattoo shown' : visible + ' tattoos shown';
});
