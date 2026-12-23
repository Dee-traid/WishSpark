function initLanding() {
    document.documentElement.classList.add('js');

    const btn = document.querySelector('.menu-btn');
    const menu = document.querySelector('.menu');
    if (btn && menu) {
        btn.onclick = () => btn.setAttribute('aria-expanded', menu.classList.toggle('open'));
        menu.onclick = (e) => {
            if (e.target.closest('a')) {
                menu.classList.remove('open');
                btn.setAttribute('aria-expanded', false);
            }
        };
    }

    const root = document.documentElement;
    const theme = document.querySelector('.theme');
    if (theme) {
        const label = () => (theme.textContent = root.dataset.theme === 'light' ? '🌙 Dark' : '❄️ Snow');
        label();
        theme.onclick = () => {
            root.dataset.theme = root.dataset.theme === 'light' ? 'dark' : 'light';
            try { localStorage.setItem('theme', root.dataset.theme); } catch (e) {}
            label();
        };
    }

    const copy = document.querySelector('.copy-link');
    if (copy) {
        copy.onclick = async () => {
            try {
                await navigator.clipboard.writeText(window.location.href);
                copy.textContent = '✅ Copied';
            } catch (e) {
                copy.textContent = 'Copy failed';
            }
        };
    }

    const observer = new IntersectionObserver((entries) => entries.forEach((e) => {
        if (e.isIntersecting) {
            e.target.classList.add('show');
            observer.unobserve(e.target);
        }
    }));
    document.querySelectorAll('.reveal').forEach((el) => observer.observe(el));
}

initLanding();
document.addEventListener('turbo:load', initLanding);