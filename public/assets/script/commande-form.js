document.addEventListener('DOMContentLoaded', () => {
    const lines = document.getElementById('order-lines');
    const addButton = document.getElementById('add-order-line');
    const template = document.getElementById('order-line-template');

    if (!lines || !addButton || !template) return;

    let nextIndex = lines.querySelectorAll('.order-line').length;
    addButton.addEventListener('click', () => {
        const markup = template.innerHTML.replace(/__INDEX__/g, String(nextIndex++));
        lines.insertAdjacentHTML('beforeend', markup);
    });

    lines.addEventListener('click', (event) => {
        const button = event.target.closest('.remove-order-line');
        if (!button) return;
        const rows = lines.querySelectorAll('.order-line');
        if (rows.length === 1) {
            rows[0].querySelector('select').value = '';
            rows[0].querySelector('input').value = '1';
            return;
        }
        button.closest('.order-line').remove();
    });
});
