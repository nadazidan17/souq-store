// Two small behaviours, no dependencies.
document.addEventListener('submit', function (event) {
    const form = event.target;
    const message = form.dataset ? form.dataset.confirm : null;
    if (message && !window.confirm(message)) {
        event.preventDefault();
    }
});

// Keep quantity inputs inside the stock range the server rendered.
document.addEventListener('input', function (event) {
    const input = event.target;
    if (!input.classList || !input.classList.contains('qty-input')) return;
    const max = Number(input.max || 0);
    const value = Number(input.value || 0);
    if (max > 0 && value > max) input.value = String(max);
    if (value < 0) input.value = '0';
});
