// Petites améliorations ; tout fonctionne aussi sans JavaScript.

document.addEventListener('submit', (event) => {
    const form = event.target;

    // Confirmation avant une suppression.
    if (form.dataset.confirm && !window.confirm(form.dataset.confirm)) {
        event.preventDefault();
        return;
    }

    // Évite un double envoi (double clic) et indique que ça travaille.
    const button = form.querySelector('button[type="submit"]');
    if (button) {
        if (form.dataset.submitted) {
            event.preventDefault();
            return;
        }
        form.dataset.submitted = '1';
        if (form.dataset.busy) {
            button.textContent = form.dataset.busy;
        }
        // Désactivé après l'envoi du formulaire, pour ne pas l'annuler.
        setTimeout(() => { button.disabled = true; }, 0);
    }
});

// Retour arrière (cache du navigateur) : réactive les boutons.
window.addEventListener('pageshow', () => {
    document.querySelectorAll('form[data-submitted]').forEach((form) => {
        delete form.dataset.submitted;
        const button = form.querySelector('button[type="submit"]');
        if (button) button.disabled = false;
    });
});
