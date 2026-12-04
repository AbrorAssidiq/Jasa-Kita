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

    const adminMenuToggle = document.querySelector('[data-admin-menu-toggle]');
    const adminSidebar = document.getElementById('admin-sidebar');
    const adminMenuClose = document.querySelector('[data-admin-menu-close]');

    if (adminMenuToggle && adminSidebar) {
        const closeAdminMenu = () => {
            document.body.classList.remove('admin-sidebar-open');
            adminMenuToggle.setAttribute('aria-expanded', 'false');
            adminMenuToggle.setAttribute('aria-label', 'Buka navigasi Admin');
        };

        adminMenuToggle.addEventListener('click', () => {
            const isOpen = document.body.classList.toggle('admin-sidebar-open');
            adminMenuToggle.setAttribute('aria-expanded', String(isOpen));
            adminMenuToggle.setAttribute(
                'aria-label',
                isOpen ? 'Tutup navigasi Admin' : 'Buka navigasi Admin'
            );
        });

        adminSidebar.addEventListener('click', (event) => {
            if (event.target instanceof Element && event.target.closest('a')) {
                closeAdminMenu();
            }
        });

        if (adminMenuClose) {
            adminMenuClose.addEventListener('click', closeAdminMenu);
        }

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeAdminMenu();
            }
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

    const nearbyForm = document.getElementById('provider-nearby-form');
    const nearbyButton = document.getElementById('provider-nearby-button');
    const nearbyStatus = document.getElementById('provider-nearby-status');

    if (nearbyForm && nearbyButton && nearbyStatus) {
        nearbyButton.addEventListener('click', () => {
            if (!navigator.geolocation) {
                nearbyStatus.textContent = 'Peramban ini tidak mendukung akses lokasi.';
                return;
            }

            nearbyButton.disabled = true;
            nearbyStatus.textContent = 'Meminta izin lokasi perangkat...';
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    document.getElementById('customer-latitude').value =
                        String(position.coords.latitude);
                    document.getElementById('customer-longitude').value =
                        String(position.coords.longitude);
                    nearbyForm.requestSubmit();
                },
                (error) => {
                    const messages = {
                        1: 'Akses lokasi ditolak. Izinkan lokasi pada pengaturan peramban lalu coba kembali.',
                        2: 'Lokasi perangkat tidak dapat ditentukan. Periksa GPS atau jaringan Anda.',
                        3: 'Permintaan lokasi terlalu lama. Coba kembali.',
                    };
                    nearbyStatus.textContent =
                        messages[error.code] || 'Lokasi tidak dapat diakses. Coba kembali.';
                    nearbyButton.disabled = false;
                },
                { enableHighAccuracy: true, timeout: 15000, maximumAge: 60000 }
            );
        });
    }

    const providerLocationButton = document.getElementById('provider-use-location');
    const providerLocationStatus = document.getElementById('provider-location-status');
    const providerLocationName = document.getElementById('provider-location-name');
    const providerLatitude = document.getElementById('provider-latitude');
    const providerLongitude = document.getElementById('provider-longitude');

    if (
        providerLocationButton
        && providerLocationStatus
        && providerLocationName
        && providerLatitude
        && providerLongitude
    ) {
        providerLocationName.addEventListener('input', () => {
            if (providerLocationName.value.trim() !== providerLocationName.dataset.savedLocation) {
                providerLatitude.value = '';
                providerLongitude.value = '';
                providerLocationStatus.textContent =
                    'Area layanan berubah. Ambil titik GPS baru sebelum menyimpan.';
            }
        });

        providerLocationButton.addEventListener('click', () => {
            if (!navigator.geolocation) {
                providerLocationStatus.textContent = 'Peramban ini tidak mendukung akses lokasi.';
                return;
            }

            providerLocationButton.disabled = true;
            providerLocationStatus.textContent = 'Meminta izin lokasi perangkat...';
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    providerLatitude.value = String(position.coords.latitude);
                    providerLongitude.value = String(position.coords.longitude);
                    providerLocationStatus.textContent =
                        'Titik GPS berhasil diambil. Simpan perubahan untuk membagikan jarak kepada pelanggan.';
                    providerLocationButton.disabled = false;
                },
                (error) => {
                    const messages = {
                        1: 'Akses lokasi ditolak. Izinkan lokasi pada pengaturan peramban lalu coba kembali.',
                        2: 'Lokasi perangkat tidak dapat ditentukan. Periksa GPS atau jaringan Anda.',
                        3: 'Permintaan lokasi terlalu lama. Coba kembali.',
                    };
                    providerLocationStatus.textContent =
                        messages[error.code] || 'Lokasi tidak dapat diakses. Coba kembali.';
                    providerLocationButton.disabled = false;
                },
                { enableHighAccuracy: true, timeout: 15000, maximumAge: 60000 }
            );
        });
    }
});
