document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('input.showable[type="password"]').forEach((input) => {
        const wrapper = document.createElement('span');
        wrapper.className = 'password-field';
        input.parentNode.insertBefore(wrapper, input);
        wrapper.append(input);

        const toggle = document.createElement('button');
        toggle.type = 'button';
        toggle.className = 'password-toggle';
        toggle.setAttribute('aria-label', 'Afficher le mot de passe');
        toggle.setAttribute('aria-pressed', 'false');
        toggle.setAttribute('aria-controls', input.id);
        toggle.innerHTML = `
            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                <path d="M2.25 12s3.5-6.5 9.75-6.5 9.75 6.5 9.75 6.5-3.5 6.5-9.75 6.5S2.25 12 2.25 12Z"></path>
                <circle cx="12" cy="12" r="3"></circle>
                <path class="password-eye-slash" d="m3 3 18 18"></path>
            </svg>
        `;

        toggle.addEventListener('click', () => {
            const showPassword = input.type === 'password';
            input.type = showPassword ? 'text' : 'password';
            toggle.setAttribute('aria-pressed', String(showPassword));
            toggle.setAttribute('aria-label', showPassword ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
            wrapper.classList.toggle('is-visible', showPassword);
        });

        wrapper.append(toggle);
    });
});
