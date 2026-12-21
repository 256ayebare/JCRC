// Form enhancements: a custom calendar for date fields and a show/hide button for passwords.
// Both build on plain inputs, so the forms still work if this script does not run.

const MONTHS = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
const DAYS = ['Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa', 'Su'];
const pad = (n) => String(n).padStart(2, '0');
const toIso = (d) => `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
const toDmy = (d) => `${pad(d.getDate())}/${pad(d.getMonth() + 1)}/${d.getFullYear()}`;
const sameDay = (a, b) => a && b && toIso(a) === toIso(b);

function makeDate(y, m, d) {
    const date = new Date(y, m, d);
    return date.getFullYear() === y && date.getMonth() === m && date.getDate() === d ? date : null;
}

function parseIso(value) {
    const m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(value || '');
    return m ? makeDate(+m[1], +m[2] - 1, +m[3]) : null;
}

function parseDmy(value) {
    const m = /^\s*(\d{1,2})[/.\-\s](\d{1,2})[/.\-\s](\d{4})\s*$/.exec(value || '');
    return m ? makeDate(+m[3], +m[2] - 1, +m[1]) : null;
}

function el(tag, attrs = {}, children = []) {
    const node = document.createElement(tag);
    Object.entries(attrs).forEach(([key, value]) => {
        if (key === 'class') node.className = value;
        else if (key === 'text') node.textContent = value;
        else node.setAttribute(key, value);
    });
    children.forEach((child) => node.append(child));
    return node;
}

// Date picker ------------------------------------------------------------------
// <input type="date" name="date_of_birth" max="..." data-datepicker data-start-year="1995">
// becomes a dd/mm/yyyy text field with a calendar; a hidden input sends yyyy-mm-dd.
function enhanceDate(input) {
    const max = parseIso(input.max);
    const min = parseIso(input.min) || new Date(1900, 0, 1);
    const hidden = el('input', { type: 'hidden', name: input.name, value: input.value });
    let selected = parseIso(input.value);

    input.removeAttribute('name');
    input.type = 'text';
    input.placeholder = 'dd/mm/yyyy';
    input.inputMode = 'numeric';
    input.autocomplete = 'off';
    input.value = selected ? toDmy(selected) : '';

    const startYear = Number(input.dataset.startYear) || (max || new Date()).getFullYear();
    let view = selected ? new Date(selected.getFullYear(), selected.getMonth(), 1) : new Date(startYear, 0, 1);

    const button = el('button', { type: 'button', class: 'jc-field-btn', 'aria-label': 'Open calendar', 'aria-expanded': 'false' }, [el('i', { class: 'bi bi-calendar3', 'aria-hidden': 'true' })]);
    const panel = el('div', { class: 'jc-date-panel', role: 'dialog', 'aria-label': 'Choose a date', hidden: '' });
    const wrap = el('div', { class: 'jc-date' });
    input.replaceWith(wrap);
    wrap.append(input, button, hidden, panel);

    const inRange = (d) => (!min || d >= min) && (!max || d <= max);

    function commit(date) {
        selected = date;
        hidden.value = date ? toIso(date) : '';
        input.value = date ? toDmy(date) : input.value;
        input.dispatchEvent(new Event('change', { bubbles: true }));
    }

    function render() {
        panel.replaceChildren();
        const y = view.getFullYear();
        const m = view.getMonth();

        const monthSelect = el('select', { class: 'form-select form-select-sm', 'aria-label': 'Month' });
        MONTHS.forEach((name, i) => monthSelect.append(el('option', { value: i, text: name })));
        monthSelect.value = m;
        const yearSelect = el('select', { class: 'form-select form-select-sm', 'aria-label': 'Year' });
        for (let year = max ? max.getFullYear() : new Date().getFullYear() + 5; year >= min.getFullYear(); year--) {
            yearSelect.append(el('option', { value: year, text: year }));
        }
        yearSelect.value = y;
        monthSelect.addEventListener('change', () => { view = new Date(y, +monthSelect.value, 1); render(); panel.querySelector('[aria-label=Month]').focus(); });
        yearSelect.addEventListener('change', () => { view = new Date(+yearSelect.value, m, 1); render(); panel.querySelector('[aria-label=Year]').focus(); });

        const prev = el('button', { type: 'button', class: 'jc-date-nav', 'aria-label': 'Previous month' }, [el('i', { class: 'bi bi-chevron-left', 'aria-hidden': 'true' })]);
        const next = el('button', { type: 'button', class: 'jc-date-nav', 'aria-label': 'Next month' }, [el('i', { class: 'bi bi-chevron-right', 'aria-hidden': 'true' })]);
        prev.addEventListener('click', () => { view = new Date(y, m - 1, 1); render(); });
        next.addEventListener('click', () => { view = new Date(y, m + 1, 1); render(); });
        if (new Date(y, m, 0) < min) prev.disabled = true;
        if (max && new Date(y, m + 1, 1) > max) next.disabled = true;

        panel.append(el('div', { class: 'jc-date-head' }, [prev, monthSelect, yearSelect, next]));

        const grid = el('div', { class: 'jc-date-grid' });
        DAYS.forEach((d) => grid.append(el('span', { class: 'jc-date-dow', text: d })));
        const offset = (new Date(y, m, 1).getDay() + 6) % 7;
        for (let i = 0; i < offset; i++) grid.append(el('span'));
        const daysInMonth = new Date(y, m + 1, 0).getDate();
        for (let d = 1; d <= daysInMonth; d++) {
            const date = new Date(y, m, d);
            const day = el('button', { type: 'button', class: 'jc-date-day', text: d, 'aria-label': date.toDateString() });
            if (sameDay(date, selected)) { day.classList.add('is-selected'); day.setAttribute('aria-pressed', 'true'); }
            if (sameDay(date, new Date())) day.classList.add('is-today');
            if (!inRange(date)) day.disabled = true;
            day.addEventListener('click', () => { commit(date); close(); input.focus(); });
            grid.append(day);
        }
        panel.append(grid);
    }

    function open() {
        if (!panel.hidden) return;
        if (selected) view = new Date(selected.getFullYear(), selected.getMonth(), 1);
        render();
        panel.hidden = false;
        button.setAttribute('aria-expanded', 'true');
        document.addEventListener('mousedown', outside);
    }

    function close() {
        panel.hidden = true;
        button.setAttribute('aria-expanded', 'false');
        document.removeEventListener('mousedown', outside);
    }

    function outside(event) {
        if (!wrap.contains(event.target)) close();
    }

    button.addEventListener('click', () => (panel.hidden ? open() : close()));
    input.addEventListener('click', open);
    wrap.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !panel.hidden) { event.preventDefault(); event.stopPropagation(); close(); input.focus(); }
    });

    // Typing is allowed too: 15/03/1990 is accepted; anything unreadable is sent as typed so the server explains the problem.
    input.addEventListener('input', () => {
        const typed = parseDmy(input.value);
        selected = typed && inRange(typed) ? typed : null;
        hidden.value = selected ? toIso(selected) : input.value.trim();
    });
    input.addEventListener('blur', () => { if (selected) input.value = toDmy(selected); });
}

// Password show/hide ----------------------------------------------------------
function enhancePassword(input) {
    const button = el('button', { type: 'button', class: 'jc-field-btn', 'aria-label': 'Show password', 'aria-pressed': 'false' }, [el('i', { class: 'bi bi-eye', 'aria-hidden': 'true' })]);
    if (input.id) button.setAttribute('aria-controls', input.id);
    const wrap = el('div', { class: 'jc-pass' });
    input.replaceWith(wrap);
    wrap.append(input, button);

    button.addEventListener('click', () => {
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        button.setAttribute('aria-pressed', String(show));
        button.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        button.querySelector('i').className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
    });

    // Never leave a password readable after submitting.
    input.form?.addEventListener('submit', () => { input.type = 'password'; });
}

document.querySelectorAll('input[type=date][data-datepicker]').forEach(enhanceDate);
document.querySelectorAll('input[type=password]').forEach(enhancePassword);
