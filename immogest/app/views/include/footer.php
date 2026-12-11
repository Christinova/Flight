</main>
<footer>
    <p>ImmoGest, projet d'apprentissage Flight PHP</p>
</footer>
<script>
const labelsNetwork = document.documentElement.lang === 'en'
    ? {
        offline: 'You are offline. Form submissions are paused.',
        online: 'Connection restored.',
        failed: 'The request could not be confirmed. Your entries are kept; retry when the connection is back.',
        retry: 'Retry',
        sending: 'Sending…'
    }
    : {
        offline: 'Vous êtes hors ligne. Les formulaires ne peuvent pas être envoyés.',
        online: 'La connexion est rétablie.',
        failed: 'La requête n’a pas pu être confirmée. Votre saisie est conservée; réessayez quand la connexion revient.',
        retry: 'Réessayer',
        sending: 'Envoi en cours…'
    };

const networkStatus = document.createElement('div');
networkStatus.className = 'network-status';
networkStatus.setAttribute('role', 'status');
networkStatus.setAttribute('aria-live', 'polite');
networkStatus.hidden = true;
document.querySelector('main')?.prepend(networkStatus);

function showNetworkStatus(message) {
    networkStatus.textContent = message;
    networkStatus.hidden = false;
}

function updateNetworkStatus() {
    if (navigator.onLine) {
        networkStatus.hidden = true;
    } else {
        showNetworkStatus(labelsNetwork.offline);
    }
}

window.addEventListener('online', () => {
    showNetworkStatus(labelsNetwork.online);
    window.setTimeout(updateNetworkStatus, 3000);
});
window.addEventListener('offline', updateNetworkStatus);
updateNetworkStatus();

document.querySelectorAll('form[method="post"]').forEach((form) => {
    form.setAttribute('data-network-resilient', '');
});

document.querySelectorAll('form[data-prevent-double-submit]').forEach((form) => {
    if (form.hasAttribute('data-network-resilient')) return;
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

document.querySelectorAll('form[data-network-resilient]').forEach((form) => {
    let feedback = null;

    function restoreSubmitButtons() {
        form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach((button) => {
            if (button.dataset.originalLabel !== undefined) {
                if (button.tagName === 'INPUT') button.value = button.dataset.originalLabel;
                else button.textContent = button.dataset.originalLabel;
            }
            button.disabled = false;
        });
        form.removeAttribute('aria-busy');
    }

    function showRetryMessage() {
        restoreSubmitButtons();
        if (!feedback) {
            feedback = document.createElement('div');
            feedback.className = 'network-retry';
            feedback.setAttribute('role', 'alert');
            feedback.setAttribute('aria-live', 'assertive');
            const message = document.createElement('p');
            message.textContent = labelsNetwork.failed;
            const retry = document.createElement('button');
            retry.type = 'button';
            retry.className = 'bouton';
            retry.textContent = labelsNetwork.retry;
            retry.addEventListener('click', () => form.requestSubmit());
            feedback.append(message, retry);
            form.insertAdjacentElement('afterend', feedback);
        }
        feedback.hidden = false;
        if (!navigator.onLine) updateNetworkStatus();
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (!form.reportValidity()) return;

        if (feedback) feedback.hidden = true;
        form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach((button) => {
            button.dataset.originalLabel = button.tagName === 'INPUT' ? button.value : button.textContent;
            if (button.tagName === 'INPUT') button.value = labelsNetwork.sending;
            else button.textContent = labelsNetwork.sending;
            button.disabled = true;
        });
        form.setAttribute('aria-busy', 'true');

        try {
            const response = await fetch(form.action, {
                method: form.method || 'POST',
                body: new FormData(form),
                credentials: 'same-origin',
                headers: { 'Accept': 'text/html' }
            });
            if (response.status >= 500) throw new Error('server');

            const html = await response.text();
            history.replaceState({}, '', response.url);
            document.open();
            document.write(html);
            document.close();
        } catch {
            showRetryMessage();
        }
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
