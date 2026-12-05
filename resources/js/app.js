import './bootstrap';

document.addEventListener('DOMContentLoaded', function () {
    // ── Toast auto-dismiss ──────────────────────────────────────────
    const toast = document.getElementById('toast-notification');
    if (toast) {
        setTimeout(() => {
            toast.style.transition = 'opacity 0.5s ease-in-out';
            toast.style.opacity = '0';
            setTimeout(() => toast.remove(), 500);
        }, 4000);
    }

    // ── Mobile nav toggle ──────────────────────────────────────────
    const menuBtn  = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    if (menuBtn && mobileMenu) {
        menuBtn.addEventListener('click', () => {
            const isHidden = mobileMenu.classList.contains('hidden');
            mobileMenu.classList.toggle('hidden', !isHidden);
            const bars = menuBtn.querySelectorAll('.icon-bar');
            bars.forEach(b => b.classList.toggle('hidden'));
        });
    }

    // ── Global Search Shortcut (⌘K or Ctrl+K) ─────────────────────
    const globalSearchInput = document.getElementById('global-search-input');
    window.addEventListener('keydown', (e) => {
        if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
            e.preventDefault();
            if (globalSearchInput) {
                globalSearchInput.focus();
                globalSearchInput.select();
            }
        }
    });

    // ── Password show/hide toggle ──────────────────────────────────
    document.querySelectorAll('[data-toggle-password]').forEach(btn => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-toggle-password');
            const input    = document.getElementById(targetId);
            if (!input) return;
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            const eyeOpen   = btn.querySelector('.eye-open');
            const eyeClosed = btn.querySelector('.eye-closed');
            if (eyeOpen)   eyeOpen.classList.toggle('hidden', !isPassword);
            if (eyeClosed) eyeClosed.classList.toggle('hidden', isPassword);
        });
    });

    // ── Qty stepper on books/show ──────────────────────────────────
    const qtyInput = document.getElementById('quantity');
    if (qtyInput) {
        const maxStock = parseInt(qtyInput.getAttribute('max') || '999', 10);

        document.getElementById('qty-increment')?.addEventListener('click', () => {
            const v = parseInt(qtyInput.value, 10);
            if (v < maxStock) qtyInput.value = v + 1;
        });
        document.getElementById('qty-decrement')?.addEventListener('click', () => {
            const v = parseInt(qtyInput.value, 10);
            if (v > 1) qtyInput.value = v - 1;
        });
    }

    // ── Cart qty steppers (multiple rows) ─────────────────────────
    document.querySelectorAll('[data-cart-increment]').forEach(btn => {
        btn.addEventListener('click', () => {
            const input = btn.closest('.qty-stepper')?.querySelector('.qty-input');
            if (input) input.value = parseInt(input.value, 10) + 1;
        });
    });
    document.querySelectorAll('[data-cart-decrement]').forEach(btn => {
        btn.addEventListener('click', () => {
            const input = btn.closest('.qty-stepper')?.querySelector('.qty-input');
            if (input && parseInt(input.value, 10) > 1) {
                input.value = parseInt(input.value, 10) - 1;
            }
        });
    });

    // ── Delete cart item confirmation ──────────────────────────────
    document.querySelectorAll('[data-confirm-delete]').forEach(form => {
        form.addEventListener('submit', e => {
            if (!confirm('Hapus item ini dari keranjang?')) e.preventDefault();
        });
    });
});
