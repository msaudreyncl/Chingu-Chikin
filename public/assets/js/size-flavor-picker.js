const picker = document.getElementById('sizeFlavorPicker');
if (picker) {
    const variantGroup = document.getElementById('variantGroup');
    const variants = Array.from(variantGroup.querySelectorAll('input[name="variant_id"]'));
    const sizeButtons = picker.querySelectorAll('.pd-size');
    const flavorButtons = picker.querySelectorAll('.pd-flavor');
    const pesos = new Intl.NumberFormat('en-PH', {
        style: 'currency', currency: 'PHP', minimumFractionDigits: 0, maximumFractionDigits: 2,
    });
    const selected = () => variants.find((variant) => variant.checked);
    const variantsForSize = (size) => variants.filter((variant) => variant.dataset.size === size);

    function renderChoices() {
        const { size, flavor } = selected().dataset;
        const options = variantsForSize(size);
        const basePrice = Math.min(...options.map((variant) => Number(variant.dataset.price)));

        sizeButtons.forEach((button) => {
            button.setAttribute('aria-pressed', String(button.dataset.size === size));
        });
        flavorButtons.forEach((button) => {
            const option = options.find((variant) => variant.dataset.flavor === button.dataset.flavor);
            const extra = option ? Math.round((Number(option.dataset.price) - basePrice) * 100) / 100 : 0;
            button.disabled = !option;
            button.setAttribute('aria-pressed', String(button.dataset.flavor === flavor));
            button.querySelector('.pd-flavor-add').textContent = extra > 0 ? `+${pesos.format(extra)}` : '';
        });
    }

    sizeButtons.forEach((button) => button.addEventListener('click', () => {
        const options = variantsForSize(button.dataset.size);
        const matchingFlavor = options.find((variant) => variant.dataset.flavor === selected().dataset.flavor);
        (matchingFlavor ?? options[0]).click();
    }));
    flavorButtons.forEach((button) => button.addEventListener('click', () => {
        const option = variantsForSize(selected().dataset.size)
            .find((variant) => variant.dataset.flavor === button.dataset.flavor);
        option?.click();
    }));
    variants.forEach((variant) => variant.addEventListener('change', renderChoices));
    renderChoices();
    variantGroup.hidden = true;
    picker.hidden = false;
}
