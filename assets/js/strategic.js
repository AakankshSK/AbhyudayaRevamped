// Smooth FAQ: measure the visible panel height, then animate to the new
// height. In-flight animation cancels and resumes from its current height.
document.querySelectorAll('.strategic-faq-list').forEach(group => {
    const entries = [...group.querySelectorAll('.strategic-faq-item')].map(item => ({
        item,
        button: item.querySelector('.strategic-faq-toggle'),
        panel: item.querySelector('.strategic-faq-panel'),
        inner: item.querySelector('.strategic-faq-inner'),
        animation: null,
        open: item.classList.contains('is-open')
    }));
    if (!entries.length || entries.some(e => !e.button || !e.panel || !e.inner)) return;
    const reduceMotion = matchMedia('(prefers-reduced-motion: reduce)');
    let active = entries.findIndex(e => e.open);

    function setPanel(entry, open, animate) {
        const {item, button, panel, inner} = entry;
        // Sample animated height before canceling so rapid clicks never jump.
        const from = panel.getBoundingClientRect().height;
        if (entry.animation) {
            entry.animation.cancel();
            entry.animation = null;
        }
        entry.open = open;
        item.classList.toggle('is-open', open);
        button.setAttribute('aria-expanded', String(open));
        panel.setAttribute('aria-hidden', String(!open));
        panel.inert = !open;
        const target = open ? inner.getBoundingClientRect().height : 0;
        if (!animate || reduceMotion.matches || typeof panel.animate !== 'function' || Math.abs(from - target) < 1) {
            panel.style.height = open ? 'auto' : '0px';
            return;
        }
        panel.style.height = from + 'px';
        const animation = panel.animate(
            [{height: from + 'px'}, {height: target + 'px'}],
            {duration: 300, easing: 'cubic-bezier(.25,.7,.25,1)', fill: 'forwards'}
        );
        entry.animation = animation;
        animation.finished.then(() => {
            if (entry.animation !== animation) return;
            panel.style.height = entry.open ? 'auto' : '0px';
            entry.animation = null;
            animation.cancel();
        }).catch(() => {}); // A new click intentionally cancels the prior animation.
    }

    entries.forEach((entry, index) => setPanel(entry, index === active, false));
    group.classList.add('faq-ready');
    entries.forEach(({button}, index) => {
        button.addEventListener('click', () => {
            active = active === index ? -1 : index;
            entries.forEach((entry, i) => {
                const next = i === active;
                if (entry.open !== next) setPanel(entry, next, true);
            });
        });
        button.addEventListener('keydown', event => {
            const count = entries.length;
            let next;
            switch (event.key) {
                case 'ArrowDown': next = (index + 1) % count; break;
                case 'ArrowUp': next = (index + count - 1) % count; break;
                case 'Home': next = 0; break;
                case 'End': next = count - 1; break;
                default: return;
            }
            event.preventDefault();
            entries[next].button.focus();
        });
    });
});
