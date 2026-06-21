(() => {
    'use strict';

    const ready = (callback) => {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', callback, { once: true });
            return;
        }

        callback();
    };

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function initHeaderAndProgress() {
        const progress = document.querySelector('[data-page-progress]');
        const header = document.querySelector('[data-header]');

        const update = () => {
            const scrollTop = window.scrollY || document.documentElement.scrollTop;
            const scrollHeight = document.documentElement.scrollHeight - window.innerHeight;
            const percentage = scrollHeight > 0 ? Math.min(100, (scrollTop / scrollHeight) * 100) : 0;

            if (progress) {
                progress.style.width = `${percentage}%`;
            }

            header?.classList.toggle('is-scrolled', scrollTop > 12);
        };

        update();
        window.addEventListener('scroll', update, { passive: true });
        window.addEventListener('resize', update);
    }

    function initMobileMenu() {
        const button = document.querySelector('[data-mobile-menu-button]');
        const menu = document.querySelector('[data-mobile-menu]');
        const icon = document.querySelector('[data-menu-icon]');

        if (! button || ! menu) {
            return;
        }

        const close = () => {
            menu.classList.add('hidden');
            button.setAttribute('aria-expanded', 'false');

            if (icon) {
                icon.textContent = '☰';
            }
        };

        const open = () => {
            menu.classList.remove('hidden');
            button.setAttribute('aria-expanded', 'true');

            if (icon) {
                icon.textContent = '×';
            }
        };

        button.addEventListener('click', () => {
            menu.classList.contains('hidden') ? open() : close();
        });

        menu.querySelectorAll('a').forEach((link) => link.addEventListener('click', close));

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                close();
            }
        });

        document.addEventListener('click', (event) => {
            if (! menu.classList.contains('hidden') && ! menu.contains(event.target) && ! button.contains(event.target)) {
                close();
            }
        });
    }

    function initAdminSidebar() {
        const sidebar = document.querySelector('[data-sidebar]');
        const overlay = document.querySelector('[data-sidebar-overlay]');
        const openButton = document.querySelector('[data-sidebar-toggle]');
        const closeButton = document.querySelector('[data-sidebar-close]');

        if (! sidebar || ! openButton) {
            return;
        }

        const close = () => {
            sidebar.classList.remove('is-open');
            overlay?.classList.add('hidden');
            openButton.setAttribute('aria-expanded', 'false');
            document.body.style.removeProperty('overflow');
        };

        const open = () => {
            sidebar.classList.add('is-open');
            overlay?.classList.remove('hidden');
            openButton.setAttribute('aria-expanded', 'true');
            document.body.style.overflow = 'hidden';
        };

        openButton.addEventListener('click', open);
        closeButton?.addEventListener('click', close);
        overlay?.addEventListener('click', close);

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                close();
            }
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                close();
            }
        });
    }

    function initRevealAnimations() {
        const elements = [...document.querySelectorAll('[data-reveal]')];

        if (! elements.length) {
            return;
        }

        if (prefersReducedMotion || ! ('IntersectionObserver' in window)) {
            elements.forEach((element) => element.classList.add('is-visible'));
            return;
        }

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (! entry.isIntersecting) {
                    return;
                }

                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            });
        }, {
            threshold: 0.14,
            rootMargin: '0px 0px -45px 0px',
        });

        elements.forEach((element, index) => {
            element.style.transitionDelay = `${Math.min(index % 4, 3) * 70}ms`;
            observer.observe(element);
        });
    }

    function initCounters() {
        const counters = [...document.querySelectorAll('[data-counter]')];

        if (! counters.length) {
            return;
        }

        const animate = (element) => {
            const target = Number.parseFloat(element.dataset.counter || '0');

            if (! Number.isFinite(target)) {
                element.textContent = '0';
                return;
            }

            if (prefersReducedMotion) {
                element.textContent = String(target);
                return;
            }

            const duration = 900;
            const startTime = performance.now();

            const frame = (currentTime) => {
                const progress = Math.min(1, (currentTime - startTime) / duration);
                const eased = 1 - Math.pow(1 - progress, 3);
                const current = target * eased;
                const hasDecimal = ! Number.isInteger(target);

                element.textContent = hasDecimal ? current.toFixed(1) : String(Math.round(current));

                if (progress < 1) {
                    requestAnimationFrame(frame);
                }
            };

            requestAnimationFrame(frame);
        };

        if (! ('IntersectionObserver' in window)) {
            counters.forEach(animate);
            return;
        }

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (! entry.isIntersecting) {
                    return;
                }

                animate(entry.target);
                observer.unobserve(entry.target);
            });
        }, { threshold: 0.5 });

        counters.forEach((counter) => observer.observe(counter));
    }

    function initSkillProgress() {
        const bars = [...document.querySelectorAll('[data-progress]')];

        if (! bars.length) {
            return;
        }

        const fill = (bar) => {
            const value = Math.min(100, Math.max(0, Number.parseFloat(bar.dataset.progress || '0')));
            bar.style.width = `${value}%`;
        };

        if (prefersReducedMotion || ! ('IntersectionObserver' in window)) {
            bars.forEach(fill);
            return;
        }

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (! entry.isIntersecting) {
                    return;
                }

                fill(entry.target);
                observer.unobserve(entry.target);
            });
        }, { threshold: 0.45 });

        bars.forEach((bar) => observer.observe(bar));
    }

    function initBackToTop() {
        const button = document.querySelector('[data-back-to-top]');

        if (! button) {
            return;
        }

        const update = () => button.classList.toggle('is-visible', window.scrollY > 500);

        update();
        window.addEventListener('scroll', update, { passive: true });
        button.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: prefersReducedMotion ? 'auto' : 'smooth' });
        });
    }

    function initGlowCards() {
        if (prefersReducedMotion) {
            return;
        }

        document.querySelectorAll('[data-glow-card]').forEach((card) => {
            card.addEventListener('pointermove', (event) => {
                const rect = card.getBoundingClientRect();
                card.style.setProperty('--mouse-x', `${event.clientX - rect.left}px`);
                card.style.setProperty('--mouse-y', `${event.clientY - rect.top}px`);
            });
        });
    }

    function initImagePreviews() {
        document.querySelectorAll('[data-image-input]').forEach((input) => {
            input.addEventListener('change', () => {
                const file = input.files?.[0];
                const targetId = input.dataset.previewTarget;
                const preview = targetId ? document.getElementById(targetId) : null;

                if (! file || ! preview || ! file.type.startsWith('image/')) {
                    return;
                }

                const previousUrl = preview.dataset.objectUrl;
                if (previousUrl) {
                    URL.revokeObjectURL(previousUrl);
                }

                const objectUrl = URL.createObjectURL(file);
                preview.src = objectUrl;
                preview.dataset.objectUrl = objectUrl;
                preview.classList.remove('hidden');
                preview.closest('.admin-file-field')?.querySelector('[data-preview-placeholder]')?.classList.add('hidden');

                preview.addEventListener('load', () => {
                    URL.revokeObjectURL(objectUrl);
                    delete preview.dataset.objectUrl;
                }, { once: true });
            });
        });
    }

    function initLoadingForms() {
        document.querySelectorAll('[data-loading-form]').forEach((form) => {
            form.addEventListener('submit', (event) => {
                if (event.defaultPrevented || ! form.checkValidity()) {
                    return;
                }

                const button = form.querySelector('[data-submit-button]');
                if (! button) {
                    return;
                }

                button.disabled = true;
                button.setAttribute('aria-busy', 'true');

                const label = button.querySelector('[data-button-label]');
                const spinner = button.querySelector('[data-button-spinner]');
                const loadingText = button.dataset.loadingText || 'Memproses...';

                if (label) {
                    label.dataset.originalText = label.textContent;
                    label.textContent = loadingText;
                }

                spinner?.classList.remove('hidden');
            });
        });
    }

    function initConfirmForms() {
        document.querySelectorAll('[data-confirm-form]').forEach((form) => {
            form.addEventListener('submit', (event) => {
                const message = form.dataset.confirmMessage || 'Lanjutkan tindakan ini?';

                if (! window.confirm(message)) {
                    event.preventDefault();
                }
            });
        });
    }

    function initAlerts() {
        document.querySelectorAll('[data-dismiss-alert]').forEach((button) => {
            button.addEventListener('click', () => button.closest('.admin-alert')?.remove());
        });

        document.querySelectorAll('[data-auto-dismiss]').forEach((alert) => {
            window.setTimeout(() => {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-8px)';
                window.setTimeout(() => alert.remove(), 220);
            }, 4500);
        });

        const summary = document.getElementById('validation-summary')
            || document.getElementById('contact-validation-summary');
        const firstInvalid = document.querySelector('.is-invalid, [aria-invalid="true"]');

        if (summary) {
            summary.focus({ preventScroll: true });
            summary.scrollIntoView({ behavior: prefersReducedMotion ? 'auto' : 'smooth', block: 'center' });
        } else if (firstInvalid) {
            firstInvalid.focus({ preventScroll: true });
            firstInvalid.scrollIntoView({ behavior: prefersReducedMotion ? 'auto' : 'smooth', block: 'center' });
        }
    }


    function initGalleryLightbox() {
        const items = [...document.querySelectorAll('[data-gallery-item]')];
        const lightbox = document.querySelector('[data-gallery-lightbox]');
        const image = lightbox?.querySelector('[data-gallery-lightbox-image]');
        const caption = lightbox?.querySelector('[data-gallery-lightbox-caption]');
        const closeButton = lightbox?.querySelector('[data-gallery-close]');
        const previousButton = lightbox?.querySelector('[data-gallery-prev]');
        const nextButton = lightbox?.querySelector('[data-gallery-next]');

        if (! items.length || ! lightbox || ! image || ! caption) {
            return;
        }

        let activeIndex = 0;
        let previouslyFocused = null;

        const render = () => {
            const item = items[activeIndex];
            image.src = item.dataset.gallerySrc || '';
            image.alt = item.dataset.galleryAlt || 'Gambar galeri proyek';
            caption.textContent = item.dataset.galleryCaption || `${activeIndex + 1} dari ${items.length}`;
            previousButton?.toggleAttribute('disabled', items.length < 2);
            nextButton?.toggleAttribute('disabled', items.length < 2);
        };

        const open = (index) => {
            activeIndex = index;
            previouslyFocused = document.activeElement;
            render();
            lightbox.hidden = false;
            lightbox.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            closeButton?.focus();
        };

        const close = () => {
            lightbox.hidden = true;
            lightbox.setAttribute('aria-hidden', 'true');
            document.body.style.removeProperty('overflow');
            image.src = '';

            if (previouslyFocused instanceof HTMLElement) {
                previouslyFocused.focus();
            }
        };

        const move = (direction) => {
            activeIndex = (activeIndex + direction + items.length) % items.length;
            render();
        };

        items.forEach((item, index) => item.addEventListener('click', () => open(index)));
        closeButton?.addEventListener('click', close);
        previousButton?.addEventListener('click', () => move(-1));
        nextButton?.addEventListener('click', () => move(1));

        lightbox.addEventListener('click', (event) => {
            if (event.target === lightbox) {
                close();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (lightbox.hidden) {
                return;
            }

            if (event.key === 'Escape') {
                close();
            } else if (event.key === 'ArrowLeft') {
                move(-1);
            } else if (event.key === 'ArrowRight') {
                move(1);
            }
        });
    }

    function initCopyButtons() {
        document.querySelectorAll('[data-copy-url]').forEach((button) => {
            button.addEventListener('click', async () => {
                const url = button.dataset.copyUrl || window.location.href;
                const label = button.querySelector('[data-copy-button-label]');
                const originalLabel = button.dataset.copyLabel || label?.textContent || 'Salin tautan';

                try {
                    await navigator.clipboard.writeText(url);

                    if (label) {
                        label.textContent = 'Tautan tersalin';
                    }

                    button.classList.add('is-copied');
                    window.setTimeout(() => {
                        if (label) {
                            label.textContent = originalLabel;
                        }
                        button.classList.remove('is-copied');
                    }, 1800);
                } catch {
                    window.prompt('Salin tautan berikut:', url);
                }
            });
        });
    }

    function initCharacterCounters() {
        document.querySelectorAll('[data-character-input]').forEach((input) => {
            const output = input.closest('.contact-field')?.querySelector('[data-character-output]');

            if (! output) {
                return;
            }

            const update = () => {
                const maximum = Number.parseInt(input.getAttribute('maxlength') || '5000', 10);
                output.textContent = `${input.value.length} / ${maximum}`;
                output.classList.toggle('is-near-limit', input.value.length >= maximum * 0.9);
            };

            input.addEventListener('input', update);
            update();
        });
    }

    function initMessageBulkActions() {
        const form = document.querySelector('[data-message-bulk-form]');

        if (! form) {
            return;
        }

        const selectAll = form.querySelector('[data-message-select-all]');
        const checkboxes = [...form.querySelectorAll('[data-message-checkbox]')];
        const action = form.querySelector('[data-message-bulk-action]');
        const submit = form.querySelector('[data-message-bulk-submit]');
        const countOutput = form.querySelector('[data-message-selected-count]');

        const updateState = () => {
            const checked = checkboxes.filter((checkbox) => checkbox.checked);
            const total = checked.length;

            if (countOutput) {
                countOutput.textContent = `${total} pesan dipilih`;
            }

            if (submit) {
                submit.disabled = total === 0 || ! action?.value;
            }

            if (selectAll) {
                selectAll.checked = checkboxes.length > 0 && total === checkboxes.length;
                selectAll.indeterminate = total > 0 && total < checkboxes.length;
            }
        };

        selectAll?.addEventListener('change', () => {
            checkboxes.forEach((checkbox) => {
                checkbox.checked = selectAll.checked;
            });
            updateState();
        });

        checkboxes.forEach((checkbox) => checkbox.addEventListener('change', updateState));
        action?.addEventListener('change', updateState);

        form.addEventListener('submit', (event) => {
            const total = checkboxes.filter((checkbox) => checkbox.checked).length;

            if (total === 0 || ! action?.value) {
                event.preventDefault();
                updateState();
                return;
            }

            if (action.value === 'delete') {
                const confirmed = window.confirm(`Hapus permanen ${total} pesan terpilih?`);

                if (! confirmed) {
                    event.preventDefault();
                }
            }
        });

        updateState();
    }

    function initServiceWorker() {
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js').catch(() => {});
            }, { once: true });
        }
    }

    ready(() => {
        initHeaderAndProgress();
        initMobileMenu();
        initAdminSidebar();
        initRevealAnimations();
        initCounters();
        initSkillProgress();
        initBackToTop();
        initGlowCards();
        initImagePreviews();
        initLoadingForms();
        initConfirmForms();
        initAlerts();
        initGalleryLightbox();
        initCopyButtons();
        initCharacterCounters();
        initMessageBulkActions();
        initServiceWorker();
    });
})();
