</main>
<footer>
    <p>ImmoGest, projet d'apprentissage Flight PHP</p>
</footer>
<script>
document.querySelectorAll('form[data-prevent-double-submit]').forEach((form) => {
    form.addEventListener('submit', () => {
        if (!form.checkValidity()) return;
        form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach((button) => {
            button.dataset.originalLabel = button.tagName === 'INPUT' ? button.value : button.textContent;
            const loadingLabel = form.dataset.loadingLabel || 'Envoi en cours…';
            if (button.tagName === 'INPUT') button.value = loadingLabel;
            else button.textContent = loadingLabel;
            button.disabled = true;
        });
        form.setAttribute('aria-busy', 'true');
    });
});
window.addEventListener('pageshow', (event) => {
    if (!event.persisted) return;
    document.querySelectorAll('form[aria-busy="true"]').forEach((form) => {
        form.querySelectorAll('button[disabled], input[disabled]').forEach((button) => {
            if (button.dataset.originalLabel !== undefined) {
                if (button.tagName === 'INPUT') button.value = button.dataset.originalLabel;
                else button.textContent = button.dataset.originalLabel;
            }
            button.disabled = false;
        });
        form.removeAttribute('aria-busy');
    });
});
</script>
</body>
</html>
