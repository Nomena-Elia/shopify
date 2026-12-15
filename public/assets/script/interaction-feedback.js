(() => {
    const listSections = new Set(['/clients', '/produits', '/commandes']);
    const path = window.location.pathname.replace(/\/$/, '') || '/';

    if (listSections.has(path)) {
        try {
            sessionStorage.setItem(`list-context:${path}`, window.location.pathname + window.location.search + window.location.hash);
        } catch (_) {
            // Navigation still works when browser storage is unavailable.
        }
    }

    document.querySelectorAll('a[href]').forEach((link) => {
        const target = new URL(link.href, window.location.href);
        const targetPath = target.pathname.replace(/\/$/, '') || '/';
        if (!listSections.has(targetPath) || target.search || target.hash) return;
        try {
            const saved = sessionStorage.getItem(`list-context:${targetPath}`);
            if (saved) link.href = saved;
        } catch (_) {
            // Keep the server-rendered destination.
        }
    });

    document.querySelectorAll('form[method="post" i], form[method="delete" i], form[method="put" i]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (event.defaultPrevented) return;
            if (form.dataset.submitting === 'true') {
                event.preventDefault();
                return;
            }

            form.dataset.submitting = 'true';
            form.setAttribute('aria-busy', 'true');
            let feedback = form.querySelector('[data-submit-feedback]');
            if (!feedback) {
                feedback = document.createElement('p');
                feedback.className = 'form-submit-feedback';
                feedback.dataset.submitFeedback = '';
                feedback.setAttribute('role', 'status');
                feedback.setAttribute('aria-live', 'polite');
                form.append(feedback);
            }
            feedback.textContent = '⏳ Traitement en cours…';
        });
    });
})();
