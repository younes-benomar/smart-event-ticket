document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-autohide]').forEach((element) => {
        window.setTimeout(() => {
            element.classList.add('is-hidden');

            window.setTimeout(() => {
                element.remove();
            }, 220);
        }, 2200);
    });

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const message = form.getAttribute('data-confirm');

            if (message && !window.confirm(message)) {
                event.preventDefault();
            }
        });
    });

    const cityBrowser = document.querySelector('[data-city-browser]');
    const citySelect = cityBrowser?.querySelector('[data-city-select]');
    const cityPanels = cityBrowser ? Array.from(cityBrowser.querySelectorAll('[data-city-panel]')) : [];
    const cityEmptyState = cityBrowser?.querySelector('[data-city-empty-state]');
    const cityShortcuts = document.querySelectorAll('[data-city-shortcut]');

    if (citySelect) {
        const updateCityPanels = () => {
            let visibleCount = 0;

            cityPanels.forEach((panel) => {
                const isActive = panel.getAttribute('data-city-panel') === citySelect.value;
                panel.classList.toggle('d-none', !isActive);

                if (isActive) {
                    visibleCount += 1;
                }
            });

            if (cityEmptyState) {
                cityEmptyState.classList.toggle('d-none', visibleCount > 0);
            }
        };

        updateCityPanels();
        citySelect.addEventListener('change', updateCityPanels);

        cityShortcuts.forEach((shortcut) => {
            shortcut.addEventListener('click', () => {
                const city = shortcut.getAttribute('data-city-shortcut');

                if (!city) {
                    return;
                }

                citySelect.value = city;
                updateCityPanels();
                cityBrowser?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });
    }

    const imageInput = document.querySelector('[data-image-input]');
    const imagePreviewBox = document.querySelector('[data-image-preview-box]');
    const imagePreviewPlaceholder = document.querySelector('[data-image-preview-placeholder]');

    if (imageInput && imagePreviewBox) {
        imagePreviewBox.addEventListener('click', () => imageInput.click());

        imageInput.addEventListener('change', () => {
            const [file] = imageInput.files || [];

            if (!file) {
                imagePreviewBox.style.backgroundImage = '';

                if (imagePreviewPlaceholder) {
                    imagePreviewPlaceholder.classList.remove('d-none');
                }

                return;
            }

            const imageUrl = URL.createObjectURL(file);
            imagePreviewBox.style.backgroundImage = `url('${imageUrl}')`;
            imagePreviewBox.style.backgroundSize = 'cover';
            imagePreviewBox.style.backgroundPosition = 'center';
            imagePreviewBox.style.borderColor = 'var(--hazel-green)';

            if (imagePreviewPlaceholder) {
                imagePreviewPlaceholder.classList.add('d-none');
            }
        });
    }

    document.querySelectorAll('[data-qr-code]').forEach((container) => {
        const text = container.getAttribute('data-qr-text');

        if (!text) {
            return;
        }

        if (window.QRCode) {
            container.innerHTML = '';

            new window.QRCode(container, {
                text,
                width: 132,
                height: 132,
                colorDark: '#1f2937',
                colorLight: '#ffffff',
                correctLevel: window.QRCode.CorrectLevel.M,
            });

            return;
        }

        const fallbackLabel = container.getAttribute('data-qr-label') || 'QR indisponible';
        container.textContent = fallbackLabel;
        container.classList.add('ticket-qr-fallback');
    });
});
