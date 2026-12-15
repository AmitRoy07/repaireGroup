const stickyHeader = document.querySelector('[data-sticky-header]');
const headerTop = document.querySelector('[data-header-top]');

if (stickyHeader && headerTop && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver(([entry]) => {
        stickyHeader.classList.toggle('is-stuck', entry.boundingClientRect.bottom <= 0);
    });
    observer.observe(headerTop);
}

const menu = document.querySelector('#menu');
const toggle = document.querySelector('.toggle');
function setMenu(open) {
    toggle.setAttribute('aria-expanded', String(open));
    toggle.textContent = open ? '×' : '☰';
    menu.classList.toggle('open', open);
    if (open) menu.querySelector('a')?.focus();
}
toggle.addEventListener('click', () => setMenu(!menu.classList.contains('open')));
document.addEventListener('click', event => {
    if (!toggle.contains(event.target)) setMenu(false);
});
document.addEventListener('focusin', event => {
    if (menu.classList.contains('open') && !menu.contains(event.target) && event.target !== toggle) setMenu(false);
});
document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && menu.classList.contains('open')) {
        setMenu(false);
        toggle.focus();
    }
});

const search = document.querySelector('.search input');
if (search) {
    search.parentElement.hidden = false;
    const results = document.querySelector('#results');
    const cards = [...document.querySelectorAll('[data-search]')];
    function filterCards() {
        const query = search.value.toLowerCase().trim();
        let count = 0;
        for (const card of cards) {
            const text = (card.dataset.search + ' ' + card.textContent).toLowerCase();
            card.hidden = !query.split(/\s+/).every(word => text.includes(word));
            if (!card.hidden) count++;
        }
        results.textContent = !query ? '' : count
            ? (count === 1 ? results.dataset.singular : results.dataset.plural).replace(':count', String(count))
            : results.dataset.noMatch;
    }
    search.addEventListener('input', filterCards);
    window.addEventListener('pageshow', filterCards);
}

function initializeServiceSlider(slider, $) {
    const track = slider.querySelector('.service-slider__track');
    const controls = slider.querySelector('.service-slider__controls');
    const previous = slider.querySelector('[data-slider-prev]');
    const next = slider.querySelector('[data-slider-next]');

    if (!track.querySelector('.appliance')) return;

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const carousel = $(track);
    carousel.on('init reInit breakpoint', (_event, slick) => {
        controls.hidden = slick.slideCount <= slick.options.slidesToShow;
    });
    carousel.slick({
        slidesToShow: Number(slider.dataset.desktop) || 5,
        autoplay: slider.dataset.autoplay === '1' && !reducedMotion,
        autoplaySpeed: (Number(slider.dataset.interval) || 5) * 1000,
        slidesToScroll: 1,
        infinite: false,
        prevArrow: $(previous),
        nextArrow: $(next),
        speed: reducedMotion ? 0 : 350,
        responsive: [
            { breakpoint: 1100, settings: { slidesToShow: 4 } },
            { breakpoint: 1000, settings: { slidesToShow: 3 } },
            { breakpoint: 600, settings: { slidesToShow: 2 } },
        ],
    });
}

const serviceSliders = document.querySelectorAll('[data-service-slider]');
if (serviceSliders.length) {
    Promise.all([import('jquery'), import('slick-carousel'), import('slick-carousel/slick/slick.css')])
        .then(([{ default: $ }]) => serviceSliders.forEach(slider => initializeServiceSlider(slider, $)))
        .catch(() => { /* The non-enhanced service cards remain available. */ });
}

const visit = document.querySelector('#visit');
if (visit) {
    const date = visit.elements.date;
    function refreshSlots() {
        for (const slot of visit.querySelectorAll('[name=slot]')) {
            slot.disabled = date.value === date.dataset.today && slot.dataset.expired === '1';
            if (slot.disabled) slot.checked = false;
        }
    }
    date.addEventListener('change', refreshSlots);
    refreshSlots();
    window.addEventListener('pageshow', refreshSlots);
}

const areaCheck = document.querySelector('[data-area-check]');
if (areaCheck) {
    const result = areaCheck.querySelector('[data-area-result]');
    const button = areaCheck.querySelector('button[type="submit"]');
    const buttonLabel = button.textContent;
    areaCheck.addEventListener('submit', async event => {
        event.preventDefault();
        if (!areaCheck.reportValidity()) return;
        result.textContent = '';
        result.removeAttribute('data-state');
        button.disabled = true;
        button.textContent = button.dataset.checkingLabel;
        areaCheck.setAttribute('aria-busy', 'true');
        try {
            const response = await fetch(areaCheck.action, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: new FormData(areaCheck),
            });
            if (response.status === 422) {
                result.textContent = 'Enter a valid six-digit PIN code.';
                result.dataset.state = 'error';
            } else if (!response.ok) {
                throw new Error('Service area check failed');
            } else {
                const data = await response.json();
                result.textContent = data.message;
                result.dataset.state = {
                    available: 'success',
                    unavailable: 'error',
                }[data.status] ?? 'neutral';
            }
        } catch {
            result.textContent = 'We could not check right now. Please contact us to confirm availability.';
            result.dataset.state = 'error';
        } finally {
            button.disabled = false;
            button.textContent = buttonLabel;
            areaCheck.removeAttribute('aria-busy');
        }
    });
}


const notice = document.querySelector('[data-load-notice]');
const noticeLabel = notice.querySelector('[data-load-label]');
let pendingTimer;

function showPending(message, delay = 0) {
    clearTimeout(pendingTimer);
    pendingTimer = setTimeout(() => {
        notice.hidden = false;
        noticeLabel.textContent = message;
    }, delay);
}

document.addEventListener('submit', event => {
    const form = event.target;
    if (event.defaultPrevented || !form.matches('form[data-pending]')) return;
    if (form.dataset.submitting) {
        event.preventDefault();
        return;
    }

    form.dataset.submitting = 'true';
    form.setAttribute('aria-busy', 'true');
    showPending(form.dataset.pending);

    // Keep a named submit button in the native form submission.
    setTimeout(() => {
        if (!event.submitter || event.submitter.name) return;
        event.submitter.disabled = true;
        event.submitter.dataset.pendingDisabled = 'true';
    }, 0);
});

document.addEventListener('click', event => {
    if (event.defaultPrevented || event.button !== 0 || event.altKey || event.ctrlKey || event.metaKey || event.shiftKey) return;

    const link = event.target.closest('a[href]');
    if (!link || link.hasAttribute('download') || (link.target && link.target !== '_self')) return;

    const destination = new URL(link.href, location.href);
    if (destination.origin !== location.origin) return;
    if (destination.pathname === location.pathname && destination.search === location.search && destination.hash) return;

    showPending('Loading page…', 250);
});

window.addEventListener('pageshow', () => {
    clearTimeout(pendingTimer);
    notice.hidden = true;
    noticeLabel.textContent = '';
    document.querySelectorAll('form[data-submitting]').forEach(form => {
        delete form.dataset.submitting;
        form.removeAttribute('aria-busy');
    });
    document.querySelectorAll('[data-pending-disabled]').forEach(button => {
        button.disabled = false;
        delete button.dataset.pendingDisabled;
    });
});
