document.addEventListener('DOMContentLoaded', () => {
    const variants = document.querySelectorAll('input[name="variant_id"]');
    const quantity = document.getElementById('qtyInput');
    if (!quantity) return;

    const count = () => Math.min(Number(quantity.max), Math.max(1, Number(quantity.value) || 1));
    const currency = new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP' });
    const render = () => {
        const selected = document.querySelector('input[name="variant_id"]:checked');
        const price = Number(selected.dataset.price);
        document.getElementById('pdSelected').textContent = selected.dataset.label;
        document.getElementById('displayUnitPrice').textContent = currency.format(price);
        document.getElementById('displayTotal').textContent = currency.format(price * count());
    };
    const adjust = (difference) => {
        quantity.value = Math.min(Number(quantity.max), Math.max(1, count() + difference));
        render();
    };

    variants.forEach((variant) => variant.addEventListener('change', render));
    quantity.addEventListener('input', render);
    document.getElementById('qtyMinus').addEventListener('click', () => adjust(-1));
    document.getElementById('qtyPlus').addEventListener('click', () => adjust(1));
    render();
});
