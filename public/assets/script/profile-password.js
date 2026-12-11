document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.password-toggle').forEach((button) => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.target);
            if (!input) return;

            const reveal = input.type === 'password';
            input.type = reveal ? 'text' : 'password';
            button.setAttribute('aria-pressed', String(reveal));
            button.setAttribute(
                'aria-label',
                `${reveal ? 'Masquer' : 'Afficher'} ${input.labels?.[0]?.textContent.trim().toLocaleLowerCase() || 'le mot de passe'}`
            );
        });
    });

    const form = document.querySelector('[data-password-form]');
    if (!form) return;

    const currentPassword = form.querySelector('#current_password');
    const newPassword = form.querySelector('#new_password');
    const confirmation = form.querySelector('#password_confirmation');
    const currentFeedback = form.querySelector('#current-password-feedback');
    const matchFeedback = form.querySelector('#password-match-feedback');
    let verificationTimer;
    let requestNumber = 0;
    let activeRequest;

    const showCurrentFeedback = (message, colorClass) => {
        currentFeedback.textContent = message;
        currentFeedback.className = `min-h-5 text-xs ${colorClass}`;
    };

    currentPassword.addEventListener('input', () => {
        window.clearTimeout(verificationTimer);
        if (activeRequest) activeRequest.abort();
        const password = currentPassword.value;
        const thisRequest = ++requestNumber;

        if (!password) {
            showCurrentFeedback('', 'text-red-600');
            return;
        }

        showCurrentFeedback('Vérification…', 'text-slate-500');
        verificationTimer = window.setTimeout(async () => {
            activeRequest = new AbortController();
            const body = new URLSearchParams({
                password,
                csrf_token: form.dataset.csrfToken,
            });
            try {
                const response = await fetch('/profil/verifier-mot-de-passe', {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body,
                    signal: activeRequest.signal,
                });
                const result = await response.json();
                if (thisRequest !== requestNumber) return;
                if (response.ok && result.valid) {
                    showCurrentFeedback('Le mot de passe actuel est correct.', 'text-green-700');
                } else if (response.ok) {
                    showCurrentFeedback('Le mot de passe actuel est incorrect.', 'text-red-600');
                } else {
                    showCurrentFeedback(result.error || 'Vérification impossible.', 'text-red-600');
                }
            } catch (error) {
                if (error.name !== 'AbortError' && thisRequest === requestNumber) {
                    showCurrentFeedback('Vérification impossible pour le moment.', 'text-red-600');
                }
            }
        }, 450);
    });

    const comparePasswords = () => {
        const newValue = newPassword.value;
        const confirmationValue = confirmation.value;
        if (!newValue || !confirmationValue) {
            matchFeedback.textContent = '';
            return;
        }
        if (newValue === confirmationValue) {
            matchFeedback.textContent = 'Les mots de passe correspondent.';
            matchFeedback.className = 'min-h-5 text-xs text-green-700';
        } else {
            matchFeedback.textContent = 'Les mots de passe ne correspondent pas.';
            matchFeedback.className = 'min-h-5 text-xs text-red-600';
        }
    };

    newPassword.addEventListener('input', comparePasswords);
    confirmation.addEventListener('input', comparePasswords);
});
