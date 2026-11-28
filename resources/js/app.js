import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

let paginationController = null;

async function swapPaginatedSection(container, url, pushHistory = true) {
    if (!container || !container.id) {
        window.location.href = url;
        return;
    }

    if (paginationController) {
        paginationController.abort();
    }
    paginationController = new AbortController();

    container.classList.add('opacity-60', 'pointer-events-none');

    try {
        const response = await fetch(url, {
            signal: paginationController.signal,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                Accept: 'text/html',
            },
        });

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const html = await response.text();
        const doc = new DOMParser().parseFromString(html, 'text/html');
        const nextContainer = doc.getElementById(container.id);

        if (!nextContainer) {
            window.location.href = url;
            return;
        }

        container.innerHTML = nextContainer.innerHTML;

        const scrollBox = container.querySelector('.custom-scrollbar');
        if (scrollBox) {
            scrollBox.scrollTop = 0;
        }

        if (pushHistory) {
            window.history.pushState({ ajaxPaginationContainer: container.id }, '', url);
        }
    } catch (error) {
        if (error.name !== 'AbortError') {
            window.location.href = url;
        }
    } finally {
        container.classList.remove('opacity-60', 'pointer-events-none');
    }
}

document.addEventListener('click', (event) => {
    if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0) {
        return;
    }

    const link = event.target.closest('[data-ajax-pagination] nav[aria-label] a[href]');
    if (!link) {
        return;
    }

    const container = link.closest('[data-ajax-pagination]');
    if (!container) {
        return;
    }

    event.preventDefault();
    swapPaginatedSection(container, link.href, true);
});

window.addEventListener('popstate', () => {
    const container = document.querySelector('[data-ajax-pagination]');
    if (container) {
        swapPaginatedSection(container, window.location.href, false);
    }
});
