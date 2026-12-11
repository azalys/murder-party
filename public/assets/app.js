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

// Bouton « Copier » (lien d'inscription).
document.addEventListener('click', async (event) => {
    const button = event.target.closest('[data-copy]');
    if (!button) return;
    const input = document.querySelector(button.dataset.copy);
    try {
        await navigator.clipboard.writeText(input.value);
    } catch {
        input.select();
        document.execCommand('copy');
    }
    const label = button.textContent;
    button.textContent = 'Copié !';
    setTimeout(() => { button.textContent = label; }, 2000);
});

// Bouton « Partager… » : menu de partage du téléphone (WhatsApp, SMS, Messenger…), seulement s'il existe.
document.querySelectorAll('[data-share-url]').forEach((button) => {
    if (!navigator.share) return;
    button.hidden = false;
    button.addEventListener('click', () => {
        navigator.share({ title: button.dataset.shareTitle, text: button.dataset.shareText, url: button.dataset.shareUrl }).catch(() => {});
    });
});

// Webapp : installable sur l'écran d'accueil, page claire hors ligne.
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').catch(() => {});
    });
}
