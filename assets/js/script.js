const $ = selector => document.querySelector(selector);
$('#year').textContent = new Date().getFullYear();

// Desktop Services: opens directly on hover, with a short close delay so the
// pointer can travel into the list. Click, keyboard and touch still work.
const serviceNav = $('#serviceNavDropdown');
const serviceNavToggle = $('#serviceNavToggle');
const serviceNavList = $('#serviceNavList');
if (serviceNav && serviceNavToggle && serviceNavList) {
    let closeTimer;
    let pointerInside = false;
    const canHover = matchMedia('(hover: hover) and (pointer: fine)');
    const setOpen = open => {
        clearTimeout(closeTimer);
        serviceNavToggle.setAttribute('aria-expanded', String(open));
        serviceNavToggle.classList.toggle('show', open);
        serviceNavList.classList.toggle('show', open);
    };
    const isOpen = () => serviceNavToggle.getAttribute('aria-expanded') === 'true';
    serviceNav.addEventListener('pointerenter', event => {
        if (event.pointerType !== 'mouse' && event.pointerType !== 'pen') return;
        if (!canHover.matches) return;
        pointerInside = true;
        setOpen(true);
    });
    serviceNav.addEventListener('pointerleave', event => {
        if (event.pointerType !== 'mouse' && event.pointerType !== 'pen') return;
        if (!canHover.matches) return;
        pointerInside = false;
        clearTimeout(closeTimer);
        closeTimer = setTimeout(() => {
            if (!pointerInside && !serviceNavList.contains(document.activeElement)) setOpen(false);
        }, 180);
    });
    serviceNavToggle.addEventListener('click', () => setOpen(!isOpen()));
    serviceNav.addEventListener('focusout', () => {
        setTimeout(() => {
            if (!serviceNav.contains(document.activeElement) && !pointerInside) setOpen(false);
        }, 0);
    });
    serviceNav.addEventListener('keydown', event => {
        if (event.key === 'Escape' && isOpen()) {
            event.preventDefault();
            setOpen(false);
            serviceNavToggle.focus();
        } else if (event.key === 'ArrowDown' && event.target === serviceNavToggle) {
            event.preventDefault();
            setOpen(true);
            serviceNavList.querySelector('a')?.focus();
        }
    });
    serviceNavList.querySelectorAll('a').forEach(a => a.addEventListener('click', () => setOpen(false)));
    document.addEventListener('pointerdown', event => {
        if (!serviceNav.contains(event.target)) setOpen(false);
    });
    addEventListener('resize', () => {
        if (innerWidth < 992) { pointerInside = false; setOpen(false); }
    });
}


// Mobile offcanvas: accessible expanded state, close on all local links,
// and scroll to a homepage section after the drawer has finished closing.
const mobileMenu = $('#mobileMenu');
const mobileToggle = $('.menu-toggle');
const mobileServicesToggle = $('#mobileServicesToggle');
const mobileServices = $('#mobileServices');
if (mobileMenu && mobileToggle) {
    mobileMenu.addEventListener('show.bs.offcanvas', () => {
        mobileToggle.setAttribute('aria-expanded', 'true');
        mobileToggle.setAttribute('aria-label', 'Close navigation');
    });
    mobileMenu.addEventListener('hidden.bs.offcanvas', () => {
        mobileToggle.setAttribute('aria-expanded', 'false');
        mobileToggle.setAttribute('aria-label', 'Open navigation');
    });
    mobileMenu.querySelectorAll('a[href]').forEach(link => {
        link.addEventListener('click', event => {
            if (typeof bootstrap === 'undefined' || !bootstrap.Offcanvas) return;
            if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey || event.button > 0) return;
            const href = link.getAttribute('href');
            const drawer = bootstrap.Offcanvas.getOrCreateInstance(mobileMenu);
            if (href && href.startsWith('#')) {
                const target = document.getElementById(href.slice(1));
                if (target && mobileMenu.classList.contains('show')) {
                    event.preventDefault();
                    mobileMenu.addEventListener('hidden.bs.offcanvas', () => {
                        if (location.hash !== href) history.pushState(null, '', href);
                        target.scrollIntoView({behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth'});
                    }, {once: true});
                }
            }
            drawer.hide();
        });
    });
    addEventListener('resize', () => {
        if (innerWidth >= 992 && typeof bootstrap !== 'undefined' && bootstrap.Offcanvas) {
            bootstrap.Offcanvas.getInstance(mobileMenu)?.hide();
        }
    });
    // Lightweight fallback when the Bootstrap bundle is unavailable.
    if (typeof bootstrap === 'undefined' || !bootstrap.Offcanvas) {
        mobileMenu.classList.add('offcanvas-fallback');
        mobileMenu.setAttribute('aria-hidden', 'true');
        const fallbackOpen = open => {
            mobileMenu.classList.toggle('fallback-open', open);
            mobileMenu.classList.toggle('show', open);
            mobileToggle.setAttribute('aria-expanded', String(open));
            mobileToggle.setAttribute('aria-label', open ? 'Close navigation' : 'Open navigation');
            mobileMenu.setAttribute('aria-hidden', String(!open));
            if (open) mobileMenu.querySelector('.btn-close')?.focus();
            else mobileToggle.focus();
        };
        mobileToggle.addEventListener('click', () => fallbackOpen(!mobileMenu.classList.contains('fallback-open')));
        mobileMenu.querySelector('.btn-close')?.addEventListener('click', () => fallbackOpen(false));
        mobileMenu.querySelectorAll('a[href]').forEach(link => link.addEventListener('click', () => fallbackOpen(false)));
        mobileMenu.addEventListener('keydown', e => { if (e.key === 'Escape') fallbackOpen(false); });
        addEventListener('resize', () => { if (innerWidth >= 992 && mobileMenu.classList.contains('fallback-open')) fallbackOpen(false); });
    }
    // Keep submenu usable without the Bootstrap Collapse component.
    if (mobileServicesToggle && mobileServices && (typeof bootstrap === 'undefined' || !bootstrap.Collapse)) {
        mobileServicesToggle.addEventListener('click', () => {
            const expanded = mobileServicesToggle.getAttribute('aria-expanded') !== 'true';
            mobileServicesToggle.setAttribute('aria-expanded', String(expanded));
            mobileServices.classList.toggle('show', expanded);
        });
    }
}

// Review stars
document.querySelectorAll('.review-card[data-rating]').forEach(card => {
    const rating = Number(card.dataset.rating);
    if (!(rating >= 1 && rating <= 5)) return;
    const stars = document.createElement('div');
    stars.className = 'review-stars';
    stars.setAttribute('role','img');
    stars.setAttribute('aria-label','Rated '+rating+' out of 5');
    stars.innerHTML = [1,2,3,4,5].map(n => '<i class="bi '+(n <= rating ? 'bi-star-fill' : n-.5 <= rating ? 'bi-star-half' : 'bi-star')+'"></i>').join('');
    card.querySelector('blockquote').before(stars);
});
$('.float-top')?.addEventListener('click', () => window.scrollTo({top:0}));

// Website enquiry: posted to send-enquiry.php, which emails it with PHP mail().
// On success a popup is shown and the page reloads after a short countdown.
function showEnquirySuccess(message, seconds = 4) {
    const overlay = document.createElement('div');
    overlay.className = 'enquiry-modal';
    overlay.style.setProperty('--redirect', seconds + 's');
    overlay.innerHTML =
        '<div class="enquiry-modal-card" role="alertdialog" aria-modal="true" aria-labelledby="enquiryPopupTitle">' +
            '<div class="enquiry-check"><svg viewBox="0 0 52 52" aria-hidden="true"><circle cx="26" cy="26" r="24"/><path d="M15 27l7 7 15-16"/></svg></div>' +
            '<h3 id="enquiryPopupTitle">Thank You!</h3>' +
            '<p></p>' +
            '<div class="enquiry-progress"><span></span></div>' +
            '<small>Refreshing in <b>' + seconds + '</b>s</small>' +
            '<button type="button" class="enquiry-modal-btn">OK</button>' +
        '</div>';
    overlay.querySelector('p').textContent = message;
    document.body.appendChild(overlay);
    requestAnimationFrame(() => overlay.classList.add('show'));

    const reload = () => { window.location.href = window.location.pathname; };
    const counter = overlay.querySelector('small b');
    let left = seconds;
    const timer = setInterval(() => {
        left -= 1;
        counter.textContent = Math.max(left, 0);
        if (left <= 0) { clearInterval(timer); reload(); }
    }, 1000);
    const okButton = overlay.querySelector('button');
    okButton.addEventListener('click', () => { clearInterval(timer); reload(); });
    okButton.focus();
}

const contactForm = $('#contactForm');
if (contactForm) {
    const selected = new URLSearchParams(location.search).get('service');
    const select = $('#serviceInterest');
    if (selected && [...select.options].some(o => o.value === selected)) select.value = selected;
    // Phone: numbers only, max 10 digits (letters and symbols are removed as you type)
    const phone = $('#phoneNumber');
    phone.addEventListener('input', () => {
        const digits = phone.value.replace(/\D/g, '').slice(0, 10);
        if (phone.value !== digits) phone.value = digits;
        phone.setCustomValidity(digits.length === 10 || digits.length === 0 ? '' : 'Please enter a 10-digit phone number.');
    });
    const status = $('#enquiryStatus');
    const button = contactForm.querySelector('button[type="submit"]');
    const buttonHtml = button.innerHTML;
    contactForm.addEventListener('submit', async event => {
        event.preventDefault();
        if (!contactForm.reportValidity()) return;
        button.disabled = true;
        button.textContent = 'Sending...';
        status.textContent = 'Sending your enquiry...';
        status.style.color = '';
        try {
            const res = await fetch(contactForm.action, {
                method: 'POST',
                body: new FormData(contactForm),
                headers: { 'X-Requested-With': 'fetch' }
            });
            const json = await res.json().catch(() => ({ ok: false, message: 'Unexpected server response.' }));
            if (json.ok) {
                contactForm.reset();
                status.textContent = '';
                showEnquirySuccess(json.message, 4);
            } else {
                status.textContent = json.message;
                status.style.color = '#b91c1c';
            }
        } catch (e) {
            status.textContent = 'Network error. Please try again or call +91 82962 39898.';
            status.style.color = '#b91c1c';
        } finally {
            button.disabled = false;
            button.innerHTML = buttonHtml;
        }
    });
}
