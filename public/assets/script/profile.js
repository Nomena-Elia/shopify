document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.getElementById('toggle-profile-settings');
    const options = document.getElementById('profile-settings');
    if (!toggle || !options) return;

    toggle.addEventListener('click', () => {
        const isExpanded = toggle.getAttribute('aria-expanded') === 'true';
        toggle.setAttribute('aria-expanded', String(!isExpanded));
        options.classList.toggle('hidden', isExpanded);
        toggle.textContent = isExpanded ? 'Modifier les informations' : 'Masquer les options';
    });
});
