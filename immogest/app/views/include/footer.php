</main>
<footer>
    <p>ImmoGest, projet d'apprentissage Flight PHP</p>
</footer>
<script>
document.querySelectorAll('form[data-prevent-double-submit]').forEach((form) => {
    form.addEventListener('submit', () => {
        if (!form.checkValidity()) return;
        form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach((button) => {
            button.disabled = true;
        });
        form.setAttribute('aria-busy', 'true');
    });
});
</script>
</body>
</html>
