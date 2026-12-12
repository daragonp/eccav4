

const THEME_MODES = ['light', 'dark', 'system'];

function getSavedPanelThemeMode() {
    try {
        const saved = localStorage.getItem('theme');
        return THEME_MODES.includes(saved) ? saved : 'system';
    } catch (_) {
        return 'system';
    }
}

function resolvePanelDark(mode) {
    if (mode === 'dark') return true;
    if (mode === 'light') return false;
    return !!(window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches);
}

function updateThemeSwitcherUI(mode) {
    const labelMap = { light: 'Claro', dark: 'Oscuro', system: 'Sistema' };
    const activeIcon = document.getElementById('panelThemeActiveIcon');
    const activeLabel = document.getElementById('panelThemeActiveLabel');

    if (activeLabel) {
        activeLabel.textContent = labelMap[mode] || 'Sistema';
    }
    if (activeIcon) {
        activeIcon.className = mode === 'light'
            ? 'fa-solid fa-sun text-amber-500 text-sm'
            : (mode === 'dark'
                ? 'fa-solid fa-moon text-indigo-400 text-sm'
                : 'fa-solid fa-desktop text-emerald-600 dark:text-emerald-400 text-sm');
    }

    document.querySelectorAll('[data-panel-theme-option]').forEach((option) => {
        const isCurrent = option.getAttribute('data-panel-theme-option') === mode;
        const check = option.querySelector('[data-panel-theme-check]');
        option.classList.toggle('bg-emerald-50', isCurrent);
        option.classList.toggle('dark:bg-emerald-950/60', isCurrent);
        if (check) check.classList.toggle('opacity-0', !isCurrent);
    });
}

function applyTheme(mode) {
    const valid = THEME_MODES.includes(mode) ? mode : 'system';
    const isDark = resolvePanelDark(valid);
    const root = document.documentElement;

    root.classList.toggle('dark', isDark);
    root.dataset.themeMode = valid;

    try {
        localStorage.setItem('theme', valid);
    } catch (_) {}

    updateThemeSwitcherUI(valid);
}

function initTheme() {
    applyTheme(getSavedPanelThemeMode());
}

window.eccaPanelTheme = {
    getMode: getSavedPanelThemeMode,
    setMode: applyTheme,
};

function openModal(modalId) {
    const modal = document.getElementById(modalId);
    const backdrop = document.getElementById('backdrop');

    if (!modal) return;

    document.body.style.overflow = 'hidden';

    if (modal.classList.contains('tw-modal')) {
        if (backdrop) {
            backdrop.classList.remove('hidden');
            backdrop.classList.add('open');
        }

        setTimeout(() => {
            modal.classList.remove('hidden');
            modal.classList.add('open');
        }, 10);
        return;
    }

    if (modal.hasAttribute('data-modal-container')) {
        modal.style.display = 'block';
        void modal.offsetWidth;
        modal.style.opacity = '1';
        modal.style.visibility = 'visible';
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    const backdrop = document.getElementById('backdrop');

    if (!modal) return;

    if (modal.classList.contains('tw-modal')) {
        modal.classList.remove('open');
        setTimeout(() => {
            modal.classList.add('hidden');
            if (backdrop) {
                backdrop.classList.remove('open');
                backdrop.classList.add('hidden');
            }
            document.body.style.overflow = '';
        }, 200);
        return;
    }

    if (modal.hasAttribute('data-modal-container')) {
        modal.style.opacity = '0';
        modal.style.visibility = 'hidden';
        setTimeout(() => {
            modal.style.display = 'none';
            document.body.style.overflow = '';
        }, 200);
    }
}

function closeMobileSidebar() {
    const sidebar = document.getElementById('sidebar');
    const shell = document.querySelector('.panel-shell') || document.body;
    const backdrop = document.getElementById('sidebar-backdrop');

    if (sidebar) sidebar.classList.remove('open');
    if (shell) shell.classList.remove('sidebar-mobile-open');
    if (backdrop) backdrop.classList.remove('active');
    document.body.classList.remove('overflow-hidden');
}

function bindSidebarToggle() {
    const toggleBtn = document.getElementById('toggleSidebar');
    const closeBtn = document.getElementById('closeSidebar');
    const sidebar = document.getElementById('sidebar');
    const shell = document.querySelector('.panel-shell') || document.body;

    let backdrop = document.getElementById('sidebar-backdrop');
    if (!backdrop) {
        backdrop = document.createElement('div');
        backdrop.id = 'sidebar-backdrop';
        backdrop.className = 'sidebar-backdrop';
        document.body.appendChild(backdrop);
    }

    if (backdrop && backdrop.dataset.bound !== '1') {
        backdrop.dataset.bound = '1';
        backdrop.addEventListener('click', closeMobileSidebar);
    }

    if (closeBtn && closeBtn.dataset.bound !== '1') {
        closeBtn.dataset.bound = '1';
        closeBtn.addEventListener('click', closeMobileSidebar);
    }

    if (toggleBtn && toggleBtn.dataset.bound !== '1') {
        toggleBtn.dataset.bound = '1';
        toggleBtn.addEventListener('click', (e) => {
            e.preventDefault();
            const isMobile = window.innerWidth < 1024;
            if (isMobile) {
                const isOpen = sidebar && sidebar.classList.toggle('open');
                if (shell) shell.classList.toggle('sidebar-mobile-open', isOpen);
                if (backdrop) backdrop.classList.toggle('active', isOpen);
                if (isOpen) {
                    document.body.classList.add('overflow-hidden');
                } else {
                    document.body.classList.remove('overflow-hidden');
                }
            } else {
                // Desktop: alternar colapso compacto y guardar preferencia
                const isCurrentlyCollapsed = document.documentElement.classList.contains('sidebar-collapsed');
                const willCollapse = !isCurrentlyCollapsed;
                document.documentElement.classList.toggle('sidebar-collapsed', willCollapse);
                if (shell) shell.classList.toggle('sidebar-collapsed', willCollapse);
                if (sidebar) sidebar.classList.toggle('collapsed', willCollapse);
                localStorage.setItem('sidebar_collapsed', willCollapse ? '1' : '0');
            }
        });
    }

    // Atajo de teclado: Ctrl+B o Cmd+B para colapsar en desktop
    if (!window._sidebarKeyboardBound) {
        window._sidebarKeyboardBound = true;
        document.addEventListener('keydown', (e) => {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'b') {
                e.preventDefault();
                if (toggleBtn) toggleBtn.click();
            }
            if (e.key === 'Escape') {
                closeMobileSidebar();
            }
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                closeMobileSidebar();
            }
        });
    }
}

function bindThemeToggle() {
    const btn = document.getElementById('panelThemeMenuBtn');
    const menu = document.getElementById('panelThemeMenu');

    if (btn && menu && btn.dataset.bound !== '1') {
        btn.dataset.bound = '1';
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            const isHidden = menu.classList.toggle('hidden');
            btn.setAttribute('aria-expanded', !isHidden ? 'true' : 'false');
            const quickMenu = document.getElementById('quickCreateMenu');
            const userMenu = document.getElementById('userMenu');
            if (quickMenu) quickMenu.classList.add('hidden');
            if (userMenu) userMenu.classList.add('hidden');
        });

        menu.querySelectorAll('[data-panel-theme-option]').forEach((item) => {
            item.addEventListener('click', () => {
                applyTheme(item.getAttribute('data-panel-theme-option'));
                menu.classList.add('hidden');
                btn.setAttribute('aria-expanded', 'false');
            });
        });

        document.addEventListener('click', (e) => {
            if (!menu.contains(e.target) && !btn.contains(e.target)) {
                menu.classList.add('hidden');
                btn.setAttribute('aria-expanded', 'false');
            }
        });
    }

    if (!window._panelSystemThemeListener && window.matchMedia) {
        window._panelSystemThemeListener = true;
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
            if (getSavedPanelThemeMode() === 'system') {
                applyTheme('system');
            }
        });
    }
}

function bindQuickCreateToggle() {
    const btn = document.getElementById('quickCreateBtn');
    const menu = document.getElementById('quickCreateMenu');
    if (!btn || !menu || btn.dataset.bound === '1') return;

    btn.dataset.bound = '1';
    btn.addEventListener('click', (e) => {
        e.stopPropagation();
        const isHidden = menu.classList.toggle('hidden');
        btn.setAttribute('aria-expanded', !isHidden ? 'true' : 'false');
        const themeMenu = document.getElementById('panelThemeMenu');
        const userMenu = document.getElementById('userMenu');
        if (themeMenu) themeMenu.classList.add('hidden');
        if (userMenu) userMenu.classList.add('hidden');
    });

    document.addEventListener('click', (e) => {
        if (!menu.contains(e.target) && !btn.contains(e.target)) {
            menu.classList.add('hidden');
            btn.setAttribute('aria-expanded', 'false');
        }
    });
}

function bindCollapsibleSidebarGroups() {
    document.querySelectorAll('[data-nav-group-toggle]').forEach((btn) => {
        if (btn.dataset.bound === '1') return;
        btn.dataset.bound = '1';

        const key = btn.getAttribute('data-nav-group-toggle');
        const group = btn.closest('.nav-group');
        const list = group?.querySelector('.nav-group-items');
        const chevron = btn.querySelector('[data-nav-group-chevron]');
        const hasActive = !!group?.querySelector('.nav-item.active');

        if (!list) return;

        let isCollapsed = false;
        try {
            isCollapsed = localStorage.getItem('panel_nav_group_' + key) === '1';
        } catch (_) {}

        if (hasActive) {
            isCollapsed = false;
        }

        const applyGroupState = (collapsed) => {
            list.classList.toggle('hidden', collapsed);
            btn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
            if (chevron) chevron.classList.toggle('-rotate-90', collapsed);
        };

        applyGroupState(isCollapsed);

        btn.addEventListener('click', () => {
            const next = !list.classList.contains('hidden');
            applyGroupState(next);
            try {
                localStorage.setItem('panel_nav_group_' + key, next ? '1' : '0');
            } catch (_) {}
        });
    });
}

function bindCommandPalette() {
    const modal = document.getElementById('panelCommandPalette');
    const trigger = document.getElementById('openCommandPalette');
    const closeBtn = document.getElementById('closeCommandPalette');
    const input = document.getElementById('commandPaletteInput');
    const list = document.getElementById('commandPaletteResults');

    if (!modal || !input || !list || modal.dataset.bound === '1') return;
    modal.dataset.bound = '1';

    const items = Array.from(list.querySelectorAll('[data-cmd-item]'));

    const openPalette = () => {
        modal.classList.remove('hidden');
        input.value = '';
        filterItems('');
        setTimeout(() => input.focus(), 20);
    };

    const closePalette = () => {
        modal.classList.add('hidden');
    };

    const filterItems = (query) => {
        const q = query.trim().toLowerCase();
        let visibleCount = 0;
        items.forEach((item) => {
            const text = (item.getAttribute('data-cmd-keywords') || item.textContent || '').toLowerCase();
            const match = q === '' || text.includes(q);
            item.classList.toggle('hidden', !match);
            if (match) visibleCount++;
        });
        const emptyMsg = document.getElementById('commandPaletteEmpty');
        if (emptyMsg) emptyMsg.classList.toggle('hidden', visibleCount > 0);
    };

    if (trigger) trigger.addEventListener('click', openPalette);
    if (closeBtn) closeBtn.addEventListener('click', closePalette);
    modal.addEventListener('click', (e) => {
        if (e.target === modal) closePalette();
    });

    input.addEventListener('input', (e) => filterItems(e.target.value));
    input.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            const firstVisible = items.find((i) => !i.classList.contains('hidden'));
            if (firstVisible) {
                e.preventDefault();
                firstVisible.click();
            }
        }
    });

    document.addEventListener('keydown', (e) => {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
            e.preventDefault();
            if (modal.classList.contains('hidden')) openPalette();
            else closePalette();
        } else if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            closePalette();
        }
    });
}

function bindUserMenuToggle() {
    const userMenuBtn = document.getElementById('userMenuBtn');
    const userMenu = document.getElementById('userMenu');

    if (!userMenuBtn || !userMenu || userMenuBtn.dataset.bound === '1') return;

    userMenuBtn.dataset.bound = '1';
    userMenuBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        const isHidden = userMenu.classList.toggle('hidden');
        userMenuBtn.setAttribute('aria-expanded', !isHidden ? 'true' : 'false');
        const quickMenu = document.getElementById('quickCreateMenu');
        const themeMenu = document.getElementById('panelThemeMenu');
        if (quickMenu) quickMenu.classList.add('hidden');
        if (themeMenu) themeMenu.classList.add('hidden');
    });

    // Cerrar al hacer clic fuera
    document.addEventListener('click', (e) => {
        if (!userMenu.contains(e.target) && !userMenuBtn.contains(e.target)) {
            userMenu.classList.add('hidden');
            userMenuBtn.setAttribute('aria-expanded', 'false');
        }
    });
}

function showLogoutModal() {
    const logoutModal = document.getElementById('logoutModal');
    const modalContent = logoutModal?.querySelector('.tw-modal-panel');
    const backdrop = document.getElementById('backdrop');

    if (!logoutModal || !modalContent) return;

    logoutModal.classList.remove('hidden');
    logoutModal.classList.add('open');
    logoutModal.setAttribute('aria-hidden', 'false');

    if (backdrop) {
        backdrop.classList.remove('hidden');
        backdrop.classList.add('open');
    }

    modalContent.classList.remove('scale-95', 'opacity-0');
    modalContent.classList.add('scale-100', 'opacity-100');
}

function hideLogoutModal() {
    const logoutModal = document.getElementById('logoutModal');
    const modalContent = logoutModal?.querySelector('.tw-modal-panel');
    const backdrop = document.getElementById('backdrop');

    if (!logoutModal || !modalContent) return;

    modalContent.classList.remove('scale-100', 'opacity-100');
    modalContent.classList.add('scale-95', 'opacity-0');

    setTimeout(() => {
        logoutModal.classList.remove('open');
        logoutModal.classList.add('hidden');
        logoutModal.setAttribute('aria-hidden', 'true');

        if (backdrop) {
            backdrop.classList.remove('open');
            backdrop.classList.add('hidden');
        }
    }, 200);
}

function bindDelegatedEvents() {
    if (document.body.dataset.dashboardDelegated === '1') return;
    document.body.dataset.dashboardDelegated = '1';

    document.addEventListener('click', (e) => {
        const closeBtn = e.target.closest('[data-close]');
        if (closeBtn) {
            const alert = closeBtn.closest('.alert');
            if (alert) alert.remove();
            return;
        }

        const modalTrigger = e.target.closest('[data-modal-open]');
        if (modalTrigger) {
            e.preventDefault();
            openModal(modalTrigger.getAttribute('data-modal-open'));
            return;
        }

        const modalClose = e.target.closest('[data-modal-close]');
        if (modalClose) {
            e.preventDefault();
            const modal = modalClose.closest('.tw-modal');
            if (modal) closeModal(modal.id);
            return;
        }

        const logoutBtn = e.target.closest('#logout-button');
        if (logoutBtn) {
            e.preventDefault();
            showLogoutModal();
            return;
        }

        if (e.target.closest('#cancelLogout') || e.target.closest('#logoutModalClose')) {
            e.preventDefault();
            hideLogoutModal();
            return;
        }

        const confirmBtn = e.target.closest('#confirmLogout');
        if (confirmBtn) {
            e.preventDefault();
            const logoutForm = document.getElementById('logoutForm');
            if (logoutForm) logoutForm.submit();
            return;
        }

        const userMenu = document.getElementById('userMenu');
        const userMenuBtn = document.getElementById('userMenuBtn');
        if (userMenu && userMenuBtn && !userMenu.contains(e.target) && !userMenuBtn.contains(e.target)) {
            userMenu.classList.add('hidden');
        }

        if (e.target.classList.contains('tw-modal')) {
            const panel = e.target.querySelector('.tw-modal-panel');
            if (panel && !panel.contains(e.target)) {
                closeModal(e.target.id);
            }
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;

        const openModals = document.querySelectorAll('.tw-modal.open');
        openModals.forEach((modal) => closeModal(modal.id));

        const logoutModal = document.getElementById('logoutModal');
        if (logoutModal && !logoutModal.classList.contains('hidden')) {
            hideLogoutModal();
        }
    });
}

function scrollActiveMenuItemIntoView() {
    const activeItem = document.querySelector('.nav-item.active, .nav-item-collapsed.active');
    if (activeItem) {
        activeItem.scrollIntoView({ block: 'nearest', behavior: 'auto' });
    }
}

function openDynamicEditModal(type, id) {
    const container = document.getElementById('dynamic-modal-container');
    if (!container) return;

    // Mostrar cursor de carga
    document.body.style.cursor = 'wait';

    fetch(`/admin/edit-modal/${type}/${id}`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Error al cargar el modal de edición.');
            }
            return response.text();
        })
        .then(html => {
            document.body.style.cursor = '';
            container.innerHTML = html;
            const modal = container.querySelector('.tw-modal, [data-modal-container]');
            if (modal) {
                // Recrear y ejecutar scripts que vengan en el modal para que se ejecuten
                const scripts = container.querySelectorAll('script');
                scripts.forEach(oldScript => {
                    const newScript = document.createElement('script');
                    Array.from(oldScript.attributes).forEach(attr => newScript.setAttribute(attr.name, attr.value));
                    newScript.appendChild(document.createTextNode(oldScript.innerHTML));
                    oldScript.parentNode.replaceChild(newScript, oldScript);
                });

                openModal(modal.id);
            }
        })
        .catch(error => {
            document.body.style.cursor = '';
            console.error('Error:', error);
            const mainArea = document.querySelector('.panel-main > div');
            if (mainArea) {
                const banner = document.createElement('div');
                banner.className = 'alert alert-danger shadow-xs';
                banner.innerHTML = '<button class="close-btn" data-close aria-label="Cerrar">✕</button><span>No se pudo cargar el formulario de edición. Recarga la página e intenta de nuevo.</span>';
                mainArea.prepend(banner);
            }
        });
}

function initDashboard() {
    initTheme();
    bindSidebarToggle();
    bindThemeToggle();
    bindQuickCreateToggle();
    bindCollapsibleSidebarGroups();
    bindCommandPalette();
    bindUserMenuToggle();
    bindDelegatedEvents();
    scrollActiveMenuItemIntoView();

    // Reset sidebar mobile open state on page transitions
    const sidebar = document.getElementById('sidebar');
    if (sidebar) {
        sidebar.classList.remove('open');
    }
    const backdrop = document.getElementById('sidebar-backdrop');
    if (backdrop) {
        backdrop.classList.remove('active');
    }
}

document.addEventListener('DOMContentLoaded', initDashboard);
document.addEventListener('turbo:load', initDashboard);

window.openModal = openModal;
window.closeModal = closeModal;
window.closeEditModal = closeModal;
window.openDynamicEditModal = openDynamicEditModal;
