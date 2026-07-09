import * as bootstrap from 'bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('adminSidebar');

    if (!sidebar || typeof bootstrap === 'undefined') {
        return;
    }

    const storageKey = 'labcentral.admin.sidebar.open';
    const sidebarInstance = bootstrap.Offcanvas.getOrCreateInstance(sidebar, {
        backdrop: false,
        scroll: true,
    });

    const applyStoredState = () => {
        const storedState = localStorage.getItem(storageKey);

        if (storedState === 'open') {
            sidebarInstance.show();
            return;
        }

        sidebarInstance.hide();
    };

    applyStoredState();

    sidebar.addEventListener('shown.bs.offcanvas', () => {
        localStorage.setItem(storageKey, 'open');
    });

    sidebar.addEventListener('hidden.bs.offcanvas', () => {
        localStorage.setItem(storageKey, 'closed');
    });
});
