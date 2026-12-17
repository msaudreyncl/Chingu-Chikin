const categoryLinks = Array.from(document.querySelectorAll('[data-filter]'));
const cards = Array.from(document.querySelectorAll('[data-category]'));
const emptyMenu = document.querySelector('.empty-menu');

function applyCategory(category) {
    let visible = 0;

    categoryLinks.forEach((link) => {
        if (link.dataset.filter === category) {
            link.setAttribute('aria-current', 'true');
        } else {
            link.removeAttribute('aria-current');
        }
    });

    cards.forEach((card) => {
        card.hidden = category !== '0' && card.dataset.category !== category;
        if (!card.hidden) visible++;
    });

    emptyMenu.hidden = visible > 0;
}

categoryLinks.forEach((link) => {
    link.addEventListener('click', (event) => {
        if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        event.preventDefault();

        if (link.getAttribute('aria-current') !== 'true') {
            history.pushState(null, '', link.href);
            applyCategory(link.dataset.filter);
        }
    });
});

window.addEventListener('popstate', () => {
    const category = new URLSearchParams(location.search).get('category');
    applyCategory(String(Number.parseInt(category, 10) || 0));
});

document.querySelectorAll('.product-media img').forEach((img) => {
    img.addEventListener('error', () => { img.hidden = true; });
    if (img.complete && img.naturalWidth === 0) img.hidden = true;
});