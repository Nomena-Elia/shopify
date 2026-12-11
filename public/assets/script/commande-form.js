document.addEventListener('DOMContentLoaded', () => {
    const lines = document.getElementById('order-lines');
    const addButton = document.getElementById('add-order-line');
    const template = document.getElementById('order-line-template');

    if (!lines || !addButton || !template) return;

    const form = lines.closest('form');
    const totalOutput = document.getElementById('order-total');
    const formatPrice = (value) => `${Number(value).toLocaleString('fr-FR', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    })} MGA`;

    const updateTotals = () => {
        let orderTotal = 0;
        lines.querySelectorAll('.order-line').forEach((line) => {
            const productInput = line.querySelector('.order-product');
            const quantity = Number(line.querySelector('.order-quantity')?.value || 0);
            const price = Number(productInput?.dataset.selectedPrice);
            const unitPrice = line.querySelector('.unit-price');
            const lineTotal = line.querySelector('.line-total');

            if (!line.querySelector('.order-product-id')?.value || !Number.isFinite(price) || price < 0) {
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

    const closeSuggestions = (line) => {
        line.dataset.suggestionsOpen = 'false';
        line.querySelector('.product-suggestions')?.classList.add('hidden');
    };
    const refreshSuggestions = (line) => {
        const input = line.querySelector('.order-product');
        const suggestions = line.querySelector('.product-suggestions');
        const query = input.value.trim().toLocaleLowerCase();
        const currentId = line.querySelector('.order-product-id')?.value || '';
        const selectedIds = new Set([...lines.querySelectorAll('.order-product-id')]
            .map((field) => field.value)
            .filter(Boolean));
        let availableMatches = 0;
        let takenMatches = 0;

        suggestions.querySelectorAll('.product-suggestion').forEach((button) => {
            const matchesQuery = button.dataset.label.toLocaleLowerCase().includes(query);
            const selectedElsewhere = selectedIds.has(button.dataset.id) && button.dataset.id !== currentId;
            if (matchesQuery) {
                if (selectedElsewhere) takenMatches += 1;
            }
            const available = matchesQuery && !selectedElsewhere;
            button.classList.toggle('hidden', !available);
            if (available) availableMatches += 1;
        });
        const message = line.querySelector('.product-not-found');
        if (availableMatches > 0 || (query === '' && takenMatches === 0)) {
            message.classList.add('invisible');
        } else {
            message.textContent = takenMatches > 0
                ? (query === '' ? 'Tous les produits correspondants sont déjà sélectionnés.' : 'Ce produit est déjà sélectionné dans une autre ligne.')
                : 'Aucun produit correspondant n’existe.';
            message.classList.remove('invisible');
        }
        suggestions.classList.toggle('hidden', line.dataset.suggestionsOpen !== 'true' || availableMatches === 0);
    };

    const refreshAllSuggestions = () => {
        lines.querySelectorAll('.order-line').forEach(refreshSuggestions);
    };

    const initializeLine = (line) => {
        const input = line.querySelector('.order-product');
        const id = line.querySelector('.order-product-id')?.value;
        const selected = [...line.querySelectorAll('.product-suggestion')].find((button) => button.dataset.id === id);
        if (selected) input.dataset.selectedPrice = selected.dataset.price;
    };
    lines.querySelectorAll('.order-line').forEach(initializeLine);

    let nextIndex = lines.querySelectorAll('.order-line').length;
    addButton.addEventListener('click', () => {
        const markup = template.innerHTML.replace(/__INDEX__/g, String(nextIndex++));
        lines.insertAdjacentHTML('beforeend', markup);
        refreshAllSuggestions();
        updateTotals();
    });

    lines.addEventListener('focusin', (event) => {
        if (event.target.matches('.order-product')) {
            const line = event.target.closest('.order-line');
            line.dataset.suggestionsOpen = 'true';
            refreshSuggestions(line);
        }
    });
    lines.addEventListener('input', (event) => {
        if (event.target.matches('.order-product')) {
            const line = event.target.closest('.order-line');
            line.querySelector('.order-product-id').value = '';
            delete event.target.dataset.selectedPrice;
            refreshAllSuggestions();
            updateTotals();
        }
        if (event.target.matches('.order-quantity')) updateTotals();
    });
    lines.addEventListener('click', (event) => {
        const option = event.target.closest('.product-suggestion');
        if (option) {
            const line = option.closest('.order-line');
            const input = line.querySelector('.order-product');
            line.querySelector('.order-product-id').value = option.dataset.id;
            input.value = option.dataset.label;
            input.dataset.selectedPrice = option.dataset.price;
            line.querySelector('.product-not-found')?.classList.add('invisible');
            closeSuggestions(line);
            refreshAllSuggestions();
            updateTotals();
            return;
        }

        const removeButton = event.target.closest('.remove-order-line');
        if (!removeButton) return;
        const rows = lines.querySelectorAll('.order-line');
        if (rows.length === 1) {
            rows[0].querySelector('.order-product').value = '';
            rows[0].querySelector('.order-product-id').value = '';
            rows[0].querySelector('.order-quantity').value = '1';
            delete rows[0].querySelector('.order-product').dataset.selectedPrice;
            refreshAllSuggestions();
            updateTotals();
            return;
        }
        removeButton.closest('.order-line').remove();
        refreshAllSuggestions();
        updateTotals();
    });

    document.addEventListener('click', (event) => {
        if (!event.target.closest('.order-line')) {
            lines.querySelectorAll('.order-line').forEach(closeSuggestions);
        }
    });

    form?.addEventListener('submit', (event) => {
        const invalidLine = [...lines.querySelectorAll('.order-line')].find((line) => !line.querySelector('.order-product-id').value);
        if (invalidLine) {
            event.preventDefault();
            const input = invalidLine.querySelector('.order-product');
            const message = invalidLine.querySelector('.product-not-found');
            if (input.value.trim() && !message.classList.contains('invisible')) {
                refreshSuggestions(invalidLine);
            } else {
                message.textContent = 'Sélectionnez un produit dans les suggestions.';
                message.classList.remove('invisible');
            }
            input.focus();
        }
    });

    updateTotals();
});
