const initApp = () => {
    // 0. Theme Switch (Light / Dark) persisted in localStorage
    const syncThemeButtons = () => {
        const isDark = document.documentElement.classList.contains('dark');
        document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
            btn.setAttribute('aria-pressed', String(isDark));
            btn.setAttribute('title', isDark ? 'สลับเป็นโหมดสว่าง' : 'สลับเป็นโหมดมืด');
        });
    };

    document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const nextDark = !document.documentElement.classList.contains('dark');
            document.documentElement.classList.toggle('dark', nextDark);
            try {
                localStorage.setItem('theme', nextDark ? 'dark' : 'light');
            } catch (_) {
                // ignore storage restrictions
            }
            syncThemeButtons();
        });
    });
    syncThemeButtons();

    // 1. Confirmation dialog on destructive forms
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            const message = form.getAttribute('data-confirm') || 'คุณแน่ใจหรือไม่ว่าต้องการดำเนินการนี้?';
            if (!window.confirm(message)) {
                e.preventDefault();
            }
        });
    });

    // 2. Single-click accordion toggles (fixes legacy double-click issue)
    document.querySelectorAll('[data-accordion-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-accordion-toggle');
            const panel = document.getElementById(targetId);
            if (!panel) return;
            const isHidden = panel.classList.toggle('hidden');
            btn.setAttribute('aria-expanded', String(!isHidden));
            const chevron = btn.querySelector('[data-chevron]');
            if (chevron) {
                chevron.classList.toggle('rotate-180', !isHidden);
            }
        });
    });

    // 3. Single-click tab switchers (e.g., Score Matrix vs Comments)
    document.querySelectorAll('[data-tab-group]').forEach((group) => {
        const buttons = group.querySelectorAll('[data-tab-target]');
        buttons.forEach((btn) => {
            btn.addEventListener('click', () => {
                buttons.forEach((b) => {
                    const active = b === btn;
                    b.setAttribute('aria-selected', String(active));
                    b.classList.toggle('bg-[#111111]', active);
                    b.classList.toggle('text-white', active);
                    b.classList.toggle('bg-white', !active);
                    b.classList.toggle('text-[#111111]', !active);

                    const p = document.getElementById(b.getAttribute('data-tab-target'));
                    if (p) {
                        p.classList.toggle('hidden', !active);
                    }
                });
            });
        });
    });

    // 4. Select-all checkboxes for bulk delete tables
    document.querySelectorAll('[data-select-all]').forEach((master) => {
        const selector = master.getAttribute('data-select-all');
        master.addEventListener('change', () => {
            document.querySelectorAll(selector).forEach((cb) => {
                cb.checked = master.checked;
            });
        });
    });

    // 5. Role-dependent student fields toggle in User create/edit forms
    const roleSelect = document.querySelector('[data-role-select]');
    const studentFields = document.querySelectorAll('[data-student-field]');
    if (roleSelect && studentFields.length > 0) {
        const syncRoleFields = () => {
            const isStudent = roleSelect.value === 'student';
            studentFields.forEach((el) => {
                el.classList.toggle('opacity-40', !isStudent);
                const input = el.querySelector('input, select');
                if (input) {
                    input.required = isStudent && input.hasAttribute('data-required-student');
                }
            });
        };
        roleSelect.addEventListener('change', syncRoleFields);
        syncRoleFields();
    }
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initApp);
} else {
    initApp();
}
