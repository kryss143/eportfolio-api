import Alpine from 'alpinejs';

// Admin interactions are plain Alpine directives in the Blade views
// (the layout's root x-data drives the sidebar drawer + theme toggle).
// Destructive actions opt in with data-confirm on the form; this keeps
// confirmation behavior out of inline handlers so a strict CSP can work.
document.addEventListener('submit', (event) => {
    const form = event.target.closest('form[data-confirm]');
    if (form && !window.confirm(form.dataset.confirm)) {
        event.preventDefault();
    }
});

window.Alpine = Alpine;
Alpine.start();
