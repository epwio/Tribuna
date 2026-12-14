// Тема применяется до первого отображения страницы.
const root = document.documentElement;
const key = 'tribuna.theme';
try {
    root.dataset.theme = localStorage.getItem(key) === 'dark' ? 'dark' : 'light';
} catch {
    root.dataset.theme = 'light';
}

document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('#theme');
    function showTheme() {
        const dark = root.dataset.theme === 'dark';
        toggle.textContent = dark ? '☀' : '☾';
        toggle.title = dark ? 'Включить светлую тему' : 'Включить тёмную тему';
        toggle.setAttribute('aria-label', toggle.title);
    }
    showTheme();
    toggle.addEventListener('click', () => {
        root.dataset.theme = root.dataset.theme === 'dark' ? 'light' : 'dark';
        try { localStorage.setItem(key, root.dataset.theme); } catch { /* Без доступа к хранилищу тема действует на странице. */ }
        showTheme();
    });

    const bars = [...document.querySelectorAll('.bar')];
    if (!bars.length) return;
    const modes = document.querySelectorAll('[data-mode]');
    const link = document.querySelector('#selection');
    let current = bars.at(-1);
    let metric = 'goals';

    function describe(bar) {
        const label = metric === 'goals' ? 'Голов' : 'Оценка';
        return bar.dataset.label + ' · ' + label + ' ' + bar.dataset[metric];
    }
    function select(bar) {
        current.setAttribute('aria-pressed', 'false');
        current = bar;
        current.setAttribute('aria-pressed', 'true');
        link.textContent = describe(current) + ' ↗';
        link.href = '/games/' + current.dataset.id;
    }
    function draw(mode) {
        metric = mode;
        const max = mode === 'rating' ? 5 : Math.max(1, ...bars.map(b => Number(b.dataset.goals)));
        modes.forEach(b => b.setAttribute('aria-pressed', String(b.dataset.mode === mode)));
        for (const bar of bars) {
            const value = Number(bar.dataset[mode]);
            bar.querySelector('span').textContent = value;
            bar.style.setProperty('--level', (value / max * 100) + '%');
            bar.setAttribute('aria-label', describe(bar));
            bar.title = describe(bar);
        }
        select(current);
    }
    bars.forEach(bar => bar.addEventListener('click', () => select(bar)));
    modes.forEach(b => b.addEventListener('click', () => draw(b.dataset.mode)));
    draw(metric);
});
