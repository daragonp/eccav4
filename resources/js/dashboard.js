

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
        closeBtn.addEventListener('click', (e) => {
            e.preventDefault();
            if (window.innerWidth < 1024) {
                closeMobileSidebar();
            } else if (toggleBtn) {
                toggleBtn.click();
            }
        });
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

function closeTopbarMenus(exceptId = null) {
    const menus = [
        { menuId: 'panelThemeMenu', btnId: 'panelThemeMenuBtn' },
        { menuId: 'quickCreateMenu', btnId: 'quickCreateBtn' },
        { menuId: 'userMenu', btnId: 'userMenuBtn' },
    ];
    menus.forEach(({ menuId, btnId }) => {
        if (menuId === exceptId) return;
        const menu = document.getElementById(menuId);
        const btn = document.getElementById(btnId);
        if (menu) menu.classList.add('hidden');
        if (btn) btn.setAttribute('aria-expanded', 'false');
    });
}

function bindThemeToggle() {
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
    // Manejado por delegación global en bindDelegatedEvents()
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
    // Manejado por delegación global en bindDelegatedEvents()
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
    if (document.documentElement.dataset.dashboardDelegated === '1') return;
    document.documentElement.dataset.dashboardDelegated = '1';

    document.addEventListener('click', (e) => {
        const userMenuBtn = e.target.closest('#userMenuBtn');
        if (userMenuBtn) {
            e.preventDefault();
            e.stopPropagation();
            const userMenu = document.getElementById('userMenu');
            if (userMenu) {
                const isHidden = userMenu.classList.toggle('hidden');
                userMenuBtn.setAttribute('aria-expanded', !isHidden ? 'true' : 'false');
                closeTopbarMenus('userMenu');
            }
            return;
        }

        const quickCreateBtn = e.target.closest('#quickCreateBtn');
        if (quickCreateBtn) {
            e.preventDefault();
            e.stopPropagation();
            const quickMenu = document.getElementById('quickCreateMenu');
            if (quickMenu) {
                const isHidden = quickMenu.classList.toggle('hidden');
                quickCreateBtn.setAttribute('aria-expanded', !isHidden ? 'true' : 'false');
                closeTopbarMenus('quickCreateMenu');
            }
            return;
        }

        const themeBtn = e.target.closest('#panelThemeMenuBtn');
        if (themeBtn) {
            e.preventDefault();
            e.stopPropagation();
            const themeMenu = document.getElementById('panelThemeMenu');
            if (themeMenu) {
                const isHidden = themeMenu.classList.toggle('hidden');
                themeBtn.setAttribute('aria-expanded', !isHidden ? 'true' : 'false');
                closeTopbarMenus('panelThemeMenu');
            }
            return;
        }

        const themeOpt = e.target.closest('[data-panel-theme-option]');
        if (themeOpt) {
            applyTheme(themeOpt.getAttribute('data-panel-theme-option'));
            closeTopbarMenus();
            return;
        }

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
        const userMenuBtnEl = document.getElementById('userMenuBtn');
        if (userMenu && userMenuBtnEl && !userMenu.contains(e.target) && !userMenuBtnEl.contains(e.target)) {
            userMenu.classList.add('hidden');
            userMenuBtnEl.setAttribute('aria-expanded', 'false');
        }

        const quickMenu = document.getElementById('quickCreateMenu');
        const quickBtnEl = document.getElementById('quickCreateBtn');
        if (quickMenu && quickBtnEl && !quickMenu.contains(e.target) && !quickBtnEl.contains(e.target)) {
            quickMenu.classList.add('hidden');
            quickBtnEl.setAttribute('aria-expanded', 'false');
        }

        const themeMenu = document.getElementById('panelThemeMenu');
        const themeBtnEl = document.getElementById('panelThemeMenuBtn');
        if (themeMenu && themeBtnEl && !themeMenu.contains(e.target) && !themeBtnEl.contains(e.target)) {
            themeMenu.classList.add('hidden');
            themeBtnEl.setAttribute('aria-expanded', 'false');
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
        openModals.forEach((modal) => {
            if (modal.id === 'confirmActionModal') hideConfirmModal();
            else closeModal(modal.id);
        });

        const logoutModal = document.getElementById('logoutModal');
        if (logoutModal && !logoutModal.classList.contains('hidden')) {
            hideLogoutModal();
        }

        const dynModal = document.querySelector('#dynamic-modal-container [data-modal-container]');
        if (dynModal && dynModal.style.display === 'block') {
            closeEditModal(dynModal.id);
        }
        const previewModal = document.getElementById('imagePreviewModal');
        if (previewModal && previewModal.style.display === 'block') {
            closeImagePreview();
        }
    });

    // Confirmación unificada para formularios o botones con data-confirm="..."
    document.addEventListener('submit', (e) => {
        const form = e.target;
        if (!(form instanceof HTMLFormElement)) return;
        const msg = form.getAttribute('data-confirm');
        if (!msg || form.dataset.confirmed === '1') return;

        e.preventDefault();
        const tone = form.getAttribute('data-confirm-tone') || 'danger';
        const label = form.getAttribute('data-confirm-label') || 'Confirmar';
        showConfirmModal(msg, { tone, label }, () => {
            form.dataset.confirmed = '1';
            if (typeof form.requestSubmit === 'function') {
                form.requestSubmit();
            } else {
                form.submit();
            }
        });
    });

    document.addEventListener('click', (e) => {
        const confirmBtn = e.target.closest('button[data-confirm], a[data-confirm]');
        if (!confirmBtn) return;

        const msg = confirmBtn.getAttribute('data-confirm');
        const form = confirmBtn.closest('form');

        if (confirmBtn.tagName === 'BUTTON' && form) {
            if (confirmBtn.dataset.confirmed === '1') {
                delete confirmBtn.dataset.confirmed;
                return;
            }
            e.preventDefault();
            const tone = confirmBtn.getAttribute('data-confirm-tone') || 'primary';
            const label = confirmBtn.getAttribute('data-confirm-label') || 'Confirmar';
            showConfirmModal(msg, { tone, label }, () => {
                confirmBtn.dataset.confirmed = '1';
                form.dataset.confirmed = '1';
                if (typeof form.requestSubmit === 'function') {
                    form.requestSubmit(confirmBtn);
                } else {
                    form.submit();
                }
            });
        } else if (confirmBtn.tagName === 'A' && confirmBtn.href) {
            e.preventDefault();
            const tone = confirmBtn.getAttribute('data-confirm-tone') || 'primary';
            const label = confirmBtn.getAttribute('data-confirm-label') || 'Continuar';
            showConfirmModal(msg, { tone, label }, () => {
                window.location.href = confirmBtn.href;
            });
        }

        const previewBtn = e.target.closest('[data-preview-url]');
        if (previewBtn) {
            e.preventDefault();
            const url = previewBtn.getAttribute('data-preview-url');
            if (url) showImagePreview(url);
        }
    });

    document.addEventListener('click', (e) => {
        const previewBtn = e.target.closest('[data-preview-url]');
        if (previewBtn) {
            e.preventDefault();
            const url = previewBtn.getAttribute('data-preview-url');
            if (url) showImagePreview(url);
        }
    });
}

let _confirmCallback = null;

function showConfirmModal(message, options = {}, onConfirm = null) {
    const modal = document.getElementById('confirmActionModal');
    const panel = modal?.querySelector('.tw-modal-panel');
    const msgEl = document.getElementById('confirmActionMessage');
    const acceptBtn = document.getElementById('confirmActionAccept');
    const iconEl = document.getElementById('confirmActionIcon');
    const backdrop = document.getElementById('backdrop');

    if (!modal || !panel || !msgEl || !acceptBtn) {
        if (typeof onConfirm === 'function') onConfirm();
        return;
    }

    _confirmCallback = onConfirm;
    msgEl.textContent = message || '¿Deseas continuar con esta acción?';

    const tone = options.tone || 'danger';
    acceptBtn.textContent = options.label || 'Confirmar';
    if (tone === 'primary' || tone === 'emerald') {
        acceptBtn.className = 'btn btn-primary bg-emerald-600 hover:bg-emerald-700 border-emerald-600 text-white';
        if (iconEl) iconEl.className = 'fa-solid fa-circle-question text-emerald-600';
    } else {
        acceptBtn.className = 'btn btn-primary bg-rose-600 hover:bg-rose-700 border-rose-600 text-white';
        if (iconEl) iconEl.className = 'fa-solid fa-triangle-exclamation text-rose-500';
    }

    if (modal.dataset.bound !== '1') {
        modal.dataset.bound = '1';
        document.getElementById('confirmActionCancel')?.addEventListener('click', hideConfirmModal);
        document.getElementById('confirmActionClose')?.addEventListener('click', hideConfirmModal);
        modal.addEventListener('click', (e) => {
            if (e.target === modal) hideConfirmModal();
        });
        acceptBtn.addEventListener('click', () => {
            const cb = _confirmCallback;
            hideConfirmModal();
            if (typeof cb === 'function') cb();
        });
    }

    modal.classList.remove('hidden');
    modal.classList.add('open');
    modal.setAttribute('aria-hidden', 'false');
    if (backdrop) {
        backdrop.classList.remove('hidden');
        backdrop.classList.add('open');
    }
    panel.classList.remove('scale-95', 'opacity-0');
    panel.classList.add('scale-100', 'opacity-100');
}

function hideConfirmModal() {
    const modal = document.getElementById('confirmActionModal');
    const panel = modal?.querySelector('.tw-modal-panel');
    const backdrop = document.getElementById('backdrop');
    _confirmCallback = null;

    if (!modal || !panel) return;
    panel.classList.remove('scale-100', 'opacity-100');
    panel.classList.add('scale-95', 'opacity-0');
    setTimeout(() => {
        modal.classList.remove('open');
        modal.classList.add('hidden');
        modal.setAttribute('aria-hidden', 'true');
        if (backdrop) {
            backdrop.classList.remove('open');
            backdrop.classList.add('hidden');
        }
    }, 180);
}

function eccaToast(message, type = 'info') {
    const container = document.getElementById('panelToastContainer');
    if (!container) return;

    const palette = {
        success: 'border-emerald-300 bg-emerald-50 text-emerald-900 dark:border-emerald-800 dark:bg-emerald-950/90 dark:text-emerald-200',
        error: 'border-rose-300 bg-rose-50 text-rose-900 dark:border-rose-800 dark:bg-rose-950/90 dark:text-rose-200',
        warning: 'border-amber-300 bg-amber-50 text-amber-900 dark:border-amber-800 dark:bg-amber-950/90 dark:text-amber-200',
        info: 'border-slate-300 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100',
    };

    const el = document.createElement('div');
    el.className = `pointer-events-auto flex items-center justify-between gap-3 px-4 py-3 rounded-xl border shadow-lg text-xs sm:text-sm font-medium transition-all duration-200 ${palette[type] || palette.info}`;
    el.innerHTML = `<span class="flex-1"></span><button type="button" class="opacity-70 hover:opacity-100 text-xs" aria-label="Cerrar">✕</button>`;
    el.querySelector('span').textContent = message;
    el.querySelector('button').addEventListener('click', () => el.remove());

    container.appendChild(el);
    setTimeout(() => el.remove(), 4500);
}

function openEditModal(modalId) {
    const modal = document.getElementById(modalId);
    if (!modal) return;
    modal.style.display = 'block';
    void modal.offsetWidth;
    modal.style.opacity = '1';
    modal.style.visibility = 'visible';
    document.body.style.overflow = 'hidden';
}

function closeEditModal(modalId) {
    const modal = document.getElementById(modalId);
    if (!modal) {
        closeModal(modalId);
        return;
    }
    if (modal.hasAttribute('data-modal-container')) {
        modal.style.opacity = '0';
        modal.style.visibility = 'hidden';
        setTimeout(() => {
            modal.style.display = 'none';
            document.body.style.overflow = '';
        }, 250);
    } else {
        closeModal(modalId);
    }
}

function showImagePreview(imageUrl) {
    const modal = document.getElementById('imagePreviewModal');
    const img = document.getElementById('previewImage');
    if (modal && img) {
        img.src = imageUrl;
        modal.style.display = 'block';
        void modal.offsetWidth;
        modal.style.opacity = '1';
        modal.style.visibility = 'visible';
        document.body.style.overflow = 'hidden';
    }
}

function closeImagePreview() {
    const modal = document.getElementById('imagePreviewModal');
    if (modal) {
        modal.style.opacity = '0';
        modal.style.visibility = 'hidden';
        setTimeout(() => {
            modal.style.display = 'none';
            document.body.style.overflow = '';
        }, 250);
    }
}

function initDynamicEditModal(modalEl) {
    if (!modalEl) return;

    modalEl.addEventListener('click', (e) => {
        if (e.target === modalEl) {
            closeEditModal(modalEl.id);
        }
    });

    const sectionType = modalEl.getAttribute('data-section') || '';
    modalEl.querySelectorAll('input[type="file"]').forEach((input) => {
        input.addEventListener('change', (e) => {
            const file = e.target.files && e.target.files[0];
            if (!file || !file.type.startsWith('image/')) return;
            const previewContainer = input.closest('.relative') || input.parentElement;
            if (!previewContainer) return;

            const reader = new FileReader();
            reader.onload = (evt) => {
                const src = evt.target.result;
                if (sectionType === 'verse' && input.id === 'image') {
                    const previewVerse = document.getElementById('preview-verse');
                    if (previewVerse) {
                        previewVerse.innerHTML = `<img src="${src}" alt="Imagen" class="w-full h-full object-cover rounded-lg cursor-pointer">`;
                        previewVerse.querySelector('img')?.addEventListener('click', () => showImagePreview(src));
                    }
                    return;
                }
                let localPreview = previewContainer.querySelector('.local-image-preview');
                if (!localPreview) {
                    localPreview = document.createElement('div');
                    localPreview.className = 'local-image-preview mt-3';
                    previewContainer.appendChild(localPreview);
                }
                localPreview.innerHTML = `<img src="${src}" alt="Vista previa" class="max-w-full max-h-40 object-cover rounded-lg cursor-pointer">`;
                localPreview.querySelector('img')?.addEventListener('click', () => showImagePreview(src));
            };
            reader.readAsDataURL(file);
        });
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
                initDynamicEditModal(modal);
            }
        })
        .catch(error => {
            document.body.style.cursor = '';
            console.error('Error:', error);
            eccaToast('No se pudo cargar el formulario de edición. Intenta de nuevo.', 'error');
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

if (document.readyState !== 'loading') {
    initDashboard();
}
document.addEventListener('DOMContentLoaded', initDashboard);
document.addEventListener('turbo:load', initDashboard);

window.openModal = openModal;
window.closeModal = closeModal;
window.openEditModal = openEditModal;
window.closeEditModal = closeEditModal;
window.showImagePreview = showImagePreview;
window.closeImagePreview = closeImagePreview;
window.eccaConfirm = showConfirmModal;
window.eccaToast = eccaToast;
window.openDynamicEditModal = openDynamicEditModal;
