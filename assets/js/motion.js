(() => {
    const header = document.querySelector('.site-header');
    const topButton = document.querySelector('.float-top');
    const nav = document.querySelector('#desktopNav');

    const homeNav = nav?.querySelector('a.nav-link[href="#home"]');
    const servicesNav = nav?.querySelector('#serviceNavToggle');
    const servicesSection = document.getElementById('services');

    let queued = false;
    function paint() {
        queued = false;
        const y = window.scrollY;
        header?.classList.toggle('is-scrolled', y > 24);
        if (topButton) topButton.hidden = y < 400;
        if (homeNav && servicesNav && servicesSection) {
            const bounds = servicesSection.getBoundingClientRect();
            const inServices = bounds.top <= innerHeight * .4 && bounds.bottom > innerHeight * .4;
            homeNav.classList.toggle('active', !inServices);
            servicesNav.classList.toggle('active', inServices);
        }
    }
    function schedule() {
        if (!queued) {
            queued = true;
            requestAnimationFrame(paint);
        }
    }
    addEventListener('scroll', schedule, { passive: true });
    addEventListener('resize', schedule);
    paint();

    // Reveal on scroll
    if (matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) return;
    const groups = ['.section-heading', '.strategic-intro-image', '.strategic-intro-copy', '.strategic-solution-card', '.strategic-benefit-grid article', '.strategic-process-grid', '.strategic-why-visual', '.strategic-why-list article', '.strategic-cta', '.story-image', '.story-copy', '.vision-card', '.value-card', '.leader-profile', '.leader-copy', '.team-copy', '.team-visual', '.technology-visual', '.contact-info-card', '.contact-panel', '.location-heading', '.about-copy', '.about-visual', '.service-card', '.turnkey-intro', '.turnkey-card', '.technology-intro', '.technology-pillars li', '.why-card', '.industry-card', '.community-panel', '.review-card', '.cta-grid > *', '.footer-columns > *'];
    const observer = new IntersectionObserver(entries => {
        for (const { isIntersecting, target } of entries) {
            if (!isIntersecting) continue;
            target.classList.add('in-view');
            observer.unobserve(target);
            // Drop the reveal rule once it has played, so each card's own hover transition applies.
            setTimeout(() => {
                target.classList.remove('motion-reveal', 'in-view');
                target.style.removeProperty('--motion-delay');
            }, 1400);
        }
    }, { threshold: .08 });
    groups.forEach(selector => document.querySelectorAll(selector).forEach((el, i) => {
        el.classList.add('motion-reveal');
        el.style.setProperty('--motion-delay', `${(i % 4) * 80}ms`);
        observer.observe(el);
    }));
    document.documentElement.classList.add('motion-ready');
})();
