import 'bootstrap-icons/font/bootstrap-icons.css';
import { Collapse, Dropdown, Modal, Offcanvas } from 'bootstrap';
import './forms';

// Confirmation for destructive actions: <form data-confirm="Cancel this appointment?">
const confirmModalEl = document.getElementById('confirm-modal');
if (confirmModalEl) {
    const modal = new Modal(confirmModalEl);
    const messageEl = confirmModalEl.querySelector('[data-confirm-message]');
    const acceptBtn = confirmModalEl.querySelector('[data-confirm-accept]');
    let pendingForm = null;

    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || !form.dataset.confirm || form.dataset.confirmed) {
            return;
        }
        event.preventDefault();
        pendingForm = form;
        messageEl.textContent = form.dataset.confirm;
        acceptBtn.textContent = form.dataset.confirmButton || 'Confirm';
        modal.show();
    }, true);

    acceptBtn.addEventListener('click', () => {
        if (!pendingForm) return;
        pendingForm.dataset.confirmed = '1';
        modal.hide();
        pendingForm.requestSubmit();
    });

    confirmModalEl.addEventListener('hidden.bs.modal', () => {
        if (pendingForm && !pendingForm.dataset.confirmed) pendingForm = null;
    });
}

// Prevent double submission and show progress on the submit button.
document.addEventListener('submit', (event) => {
    const form = event.target;
    if (event.defaultPrevented || !(form instanceof HTMLFormElement) || form.method.toLowerCase() === 'get') {
        return;
    }
    const button = event.submitter || form.querySelector('[type="submit"]');
    if (button && !button.disabled) {
        // Keep the submitter's name/value in the request after disabling it.
        if (button.name) {
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = button.name;
            hidden.value = button.value;
            form.appendChild(hidden);
        }
        button.disabled = true;
        button.insertAdjacentHTML('afterbegin', '<span class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span>');
    }
});

// Auto-submit filter selects marked with data-autosubmit.
document.querySelectorAll('[data-autosubmit]').forEach((el) => {
    el.addEventListener('change', () => el.form?.requestSubmit());
});

// Booking: picking a time highlights it, fills the summary and enables "Continue to Review".
// Without JavaScript each time is a plain link to the review page.
document.querySelectorAll('[data-slot-picker]').forEach((picker) => {
    const next = picker.querySelector('[data-continue]');
    if (!next) return;
    picker.addEventListener('click', (event) => {
        const slot = event.target.closest('a.slot[data-pick]');
        if (!slot) return;
        event.preventDefault();
        picker.querySelectorAll('a.slot.is-selected').forEach((el) => el.classList.remove('is-selected'));
        slot.classList.add('is-selected');
        next.href = slot.href;
        next.classList.remove('disabled');
        next.removeAttribute('aria-disabled');
        const time = document.querySelector('[data-summary-time]');
        const date = document.querySelector('[data-summary-date]');
        if (time) time.textContent = slot.dataset.time;
        if (date) date.textContent = slot.dataset.date;
    });
});

// Copy a value to the clipboard: <button data-copy="#ref-code">
document.querySelectorAll('[data-copy]').forEach((button) => {
    button.addEventListener('click', async () => {
        const source = document.querySelector(button.dataset.copy);
        if (!source) return;
        try {
            await navigator.clipboard.writeText(source.textContent.trim());
            button.classList.add('is-copied');
            button.innerHTML = '<i class="bi bi-check-lg" aria-hidden="true"></i>';
            button.setAttribute('aria-label', 'Copied');
        } catch {
            // Clipboard not available (for example over plain http); the reference stays visible to copy by hand.
        }
    });
});

// Live filter: <input data-filter="[data-service-card]"> hides cards whose data-search does not match.
document.querySelectorAll('[data-filter]').forEach((input) => {
    const selector = input.dataset.filter;
    const empty = document.querySelector(`[data-filter-empty="${selector}"]`);
    input.addEventListener('input', () => {
        const q = input.value.trim().toLowerCase();
        let shown = 0;
        document.querySelectorAll(selector).forEach((card) => {
            const match = !q || (card.dataset.search || '').includes(q);
            card.classList.toggle('d-none', !match);
            if (match) shown++;
        });
        empty?.classList.toggle('d-none', shown > 0);
    });
});

// Review page: the submit button waits for the confirmation tick box.
document.querySelectorAll('[data-needs-agree]').forEach((button) => {
    const box = button.form?.querySelector('#agree');
    if (!box) return;
    const sync = () => { button.disabled = !box.checked; };
    box.addEventListener('change', sync);
    sync();
});

// Sign-in and sign-up pop-ups: reopen the right one after a failed submit, and focus its first field.
document.querySelectorAll('.jc-auth-modal').forEach((el) => {
    el.addEventListener('shown.bs.modal', () => {
        el.querySelector('.is-invalid, input:not([type=hidden])')?.focus();
    });
});
const reopen = document.querySelector('[data-open-modal]');
if (reopen) {
    const target = document.querySelector(reopen.dataset.openModal);
    if (target) Modal.getOrCreateInstance(target).show();
}

// Hero photo slider: cross-fades every 5 seconds; the dots pick a photo. Pauses on hover,
// and does not rotate on its own when the visitor prefers reduced motion.
document.querySelectorAll('[data-slider]').forEach((slider) => {
    const slides = [...slider.querySelectorAll('.jc-slide')];
    const dots = [...slider.querySelectorAll('[data-slide]')];
    if (slides.length < 2) return;
    let current = 0;
    let timer = null;
    const show = (index) => {
        current = (index + slides.length) % slides.length;
        slides.forEach((img, i) => img.classList.toggle('is-active', i === current));
        dots.forEach((dot, i) => {
            dot.classList.toggle('is-active', i === current);
            if (i === current) dot.setAttribute('aria-current', 'true'); else dot.removeAttribute('aria-current');
        });
    };
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const start = () => { if (!reduced && !timer) timer = setInterval(() => show(current + 1), 5000); };
    const stop = () => { clearInterval(timer); timer = null; };
    dots.forEach((dot) => dot.addEventListener('click', () => { stop(); show(Number(dot.dataset.slide)); start(); }));
    slider.addEventListener('mouseenter', stop);
    slider.addEventListener('mouseleave', start);
    start();
});

// Charts are only loaded on pages that contain one.
const charts = document.querySelectorAll('canvas[data-chart]');
if (charts.length) {
    import('chart.js/auto').then(({ default: Chart }) => {
        Chart.defaults.font.family = getComputedStyle(document.body).fontFamily;
        Chart.defaults.font.size = 12;
        Chart.defaults.color = '#5f6f78';
        Chart.defaults.borderColor = '#edf1f3';
        Chart.defaults.plugins.legend.labels.usePointStyle = true;
        Chart.defaults.plugins.legend.labels.pointStyle = 'rectRounded';
        Chart.defaults.plugins.legend.labels.boxWidth = 10;
        Chart.defaults.plugins.legend.labels.boxHeight = 10;
        Chart.defaults.plugins.legend.labels.padding = 16;
        Object.assign(Chart.defaults.plugins.tooltip, {
            backgroundColor: '#15232b',
            padding: 10,
            cornerRadius: 8,
            boxPadding: 4,
            usePointStyle: true,
            titleFont: { weight: '600' },
        });

        charts.forEach((canvas) => {
            const box = canvas.parentElement;
            if (box?.dataset.chartHeight) {
                box.style.height = `${box.dataset.chartHeight}px`;
            }
            new Chart(canvas, JSON.parse(canvas.dataset.chart));
        });
    });
}

export { Collapse, Dropdown, Offcanvas };
