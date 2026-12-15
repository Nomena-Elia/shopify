(() => {
    let networkStatus;
    let onlineNoticeTimer;

    const getNetworkStatus = () => {
        if (networkStatus) return networkStatus;
        networkStatus = document.createElement('p');
        networkStatus.className = 'network-status-banner';
        networkStatus.setAttribute('role', 'status');
        networkStatus.setAttribute('aria-live', 'polite');
        networkStatus.hidden = true;
        const container = document.querySelector('.app-main') || document.body;
        container.prepend(networkStatus);
        return networkStatus;
    };

    const showOffline = () => {
        window.clearTimeout(onlineNoticeTimer);
        const status = getNetworkStatus();
        status.hidden = false;
        status.classList.add('is-offline');
        status.textContent = 'Vous êtes hors ligne. Les formulaires ne pourront pas être envoyés.';
    };

    const showOnline = () => {
        const status = getNetworkStatus();
        status.hidden = false;
        status.classList.remove('is-offline');
        status.textContent = 'Connexion rétablie.';
        onlineNoticeTimer = window.setTimeout(() => { status.hidden = true; }, 5000);
    };

    if (!navigator.onLine) showOffline();
    window.addEventListener('offline', showOffline);
    window.addEventListener('online', showOnline);

    const showNetworkError = (form, submitter) => {
        let feedback = form.querySelector('[data-submit-feedback]');
        if (!feedback) {
            feedback = document.createElement('p');
            feedback.className = 'form-submit-feedback';
            feedback.dataset.submitFeedback = '';
            feedback.setAttribute('role', 'alert');
            feedback.setAttribute('aria-live', 'assertive');
            form.append(feedback);
        }
        feedback.classList.add('is-error');
        feedback.textContent = 'La connexion a échoué. Votre saisie est conservée sur cette page ; vérifiez votre réseau puis réessayez.';

        let retryButton = form.querySelector('[data-network-retry]');
        if (!retryButton) {
            retryButton = document.createElement('button');
            retryButton.type = 'button';
            retryButton.dataset.networkRetry = '';
            retryButton.className = 'network-retry-button';
            retryButton.textContent = 'Réessayer';
            retryButton.addEventListener('click', () => {
                retryButton.remove();
                if (submitter instanceof HTMLElement && submitter.isConnected) {
                    form.requestSubmit(submitter);
                } else {
                    form.requestSubmit();
                }
            });
            form.append(retryButton);
        }
    };

    document.addEventListener('submit', async (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || event.defaultPrevented) return;
        const method = (form.getAttribute('method') || 'get').toLowerCase();
        if (method !== 'post') return;

        event.preventDefault();
        const submitter = event.submitter;
        form.querySelector('[data-network-retry]')?.remove();
        form.querySelector('[data-submit-feedback]')?.classList.remove('is-error');
        let tokenInput = form.querySelector('input[name="submission_token"]');
        if (!tokenInput) {
            tokenInput = document.createElement('input');
            tokenInput.type = 'hidden';
            tokenInput.name = 'submission_token';
            const random = new Uint8Array(16);
            window.crypto.getRandomValues(random);
            tokenInput.value = Array.from(random, (byte) => byte.toString(16).padStart(2, '0')).join('');
            form.append(tokenInput);
        }
        const action = form.action || window.location.href;
        const body = submitter ? new FormData(form, submitter) : new FormData(form);

        try {
            const response = await fetch(action, {
                method: 'POST',
                body,
                credentials: 'same-origin',
                redirect: 'follow',
            });

            if (response.redirected) {
                window.location.assign(response.url);
                return;
            }

            const contentType = response.headers.get('content-type') || '';
            if (contentType.includes('text/html')) {
                document.open();
                document.write(await response.text());
                document.close();
                return;
            }

            if (!response.ok) throw new Error(`Request failed: ${response.status}`);
            window.location.reload();
        } catch (_) {
            form.dataset.submitting = 'false';
            form.removeAttribute('aria-busy');
            showNetworkError(form, submitter);
        }
    });
})();
