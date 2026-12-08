document.addEventListener('DOMContentLoaded', () => {
    const lines = document.getElementById('order-lines');
    const addButton = document.getElementById('add-order-line');
    const template = document.getElementById('order-line-template');

    if (!lines || !addButton || !template) return;

    const totalOutput = document.getElementById('order-total');
    const formatPrice = (value) => `${Number(value).toLocaleString('fr-FR', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    })} MGA`;

    const updateTotals = () => {
        let orderTotal = 0;
        lines.querySelectorAll('.order-line').forEach((line) => {
            const select = line.querySelector('.order-product');
            const quantity = Number(line.querySelector('.order-quantity')?.value || 0);
            const selectedOption = select?.selectedOptions[0];
            const price = Number(selectedOption?.dataset.price);
            const unitPrice = line.querySelector('.unit-price');
            const lineTotal = line.querySelector('.line-total');

            if (!selectedOption?.value || !Number.isFinite(price) || price < 0) {
                if (unitPrice) unitPrice.value = '';
                if (lineTotal) lineTotal.textContent = '—';
                return;
            }

            const safeQuantity = Number.isFinite(quantity) && quantity > 0 ? quantity : 0;
            const subtotal = price * safeQuantity;
            if (unitPrice) unitPrice.value = formatPrice(price);
            if (lineTotal) lineTotal.textContent = formatPrice(subtotal);
            orderTotal += subtotal;
        });
        if (totalOutput) totalOutput.textContent = formatPrice(orderTotal);
    };

    let nextIndex = lines.querySelectorAll('.order-line').length;
    addButton.addEventListener('click', () => {
        const markup = template.innerHTML.replace(/__INDEX__/g, String(nextIndex++));
        lines.insertAdjacentHTML('beforeend', markup);
        updateTotals();
    });

    lines.addEventListener('change', (event) => {
        if (event.target.matches('.order-product')) updateTotals();
    });
    lines.addEventListener('input', (event) => {
        if (event.target.matches('.order-quantity')) updateTotals();
    });

    lines.addEventListener('click', (event) => {
        const button = event.target.closest('.remove-order-line');
        if (!button) return;
        const rows = lines.querySelectorAll('.order-line');
        if (rows.length === 1) {
            rows[0].querySelector('select').value = '';
            rows[0].querySelector('input').value = '1';
            updateTotals();
            return;
        }
        button.closest('.order-line').remove();
        updateTotals();
    });

    updateTotals();
});
