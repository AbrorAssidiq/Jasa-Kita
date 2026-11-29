document.addEventListener('DOMContentLoaded', () => {
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) {
                    return;
                }

                entry.target.classList.add('revealed');
                observer.unobserve(entry.target);
            });
        },
        { threshold: 0.12 }
    );

    document.querySelectorAll('[data-reveal]').forEach((element) => {
        observer.observe(element);
    });

    const menu = document.querySelector('.mobile-menu');
    const nav = document.querySelector('.main-nav');

    if (menu && nav) {
        menu.addEventListener('click', () => {
            const isOpen = nav.classList.toggle('open');
            menu.setAttribute('aria-expanded', String(isOpen));
            menu.setAttribute(
                'aria-label',
                isOpen ? 'Tutup navigasi' : 'Buka navigasi'
            );
        });
    }

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!form.reportValidity()) {
                event.preventDefault();
            }
        });
    });

    document.querySelectorAll('[data-click-feedback]').forEach((element) => {
        element.addEventListener('click', () => {
            element.classList.add('clicked');
            setTimeout(() => element.classList.remove('clicked'), 180);
        });
    });

    document.querySelectorAll('.password-toggle').forEach((button) => {
        button.addEventListener('click', () => {
            const input = document.getElementById(
                button.getAttribute('aria-controls')
            );

            if (!(input instanceof HTMLInputElement)) {
                throw new Error('Input kata sandi tidak ditemukan.');
            }

            const isVisible = input.type === 'password';
            input.type = isVisible ? 'text' : 'password';
            button.textContent = isVisible ? 'Sembunyikan' : 'Tampilkan';
            button.setAttribute(
                'aria-label',
                isVisible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'
            );
            button.setAttribute('aria-pressed', String(isVisible));
        });
    });
});
