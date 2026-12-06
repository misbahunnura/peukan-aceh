const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

if (!reducedMotion) {
    const revealTargets = document.querySelectorAll('main > section, main > div.rounded-3xl');
    const revealTypes = ['up', 'left', 'right', 'scale'];

    if ('IntersectionObserver' in window && revealTargets.length) {
        document.documentElement.classList.add('motion-enhanced');

        revealTargets.forEach((element, index) => {
            element.dataset.motionReveal = revealTypes[index % revealTypes.length];
            element.style.setProperty('--motion-delay', `${Math.min(index % 4, 3) * 70}ms`);
        });

        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                entry.target.classList.toggle('is-in-view', entry.isIntersecting);
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -32px 0px' });

        revealTargets.forEach((element) => revealObserver.observe(element));
    }

    const cards = document.querySelectorAll('main a.group');
    cards.forEach((card) => {
        card.classList.add('motion-card');

        card.addEventListener('pointermove', (event) => {
            if (event.pointerType !== 'mouse') return;

            const bounds = card.getBoundingClientRect();
            const x = (event.clientX - bounds.left) / bounds.width;
            const y = (event.clientY - bounds.top) / bounds.height;

            card.style.setProperty('--tilt-x', `${((0.5 - y) * 7).toFixed(2)}deg`);
            card.style.setProperty('--tilt-y', `${((x - 0.5) * 7).toFixed(2)}deg`);
            card.style.setProperty('--light-x', `${(x * 100).toFixed(1)}%`);
            card.style.setProperty('--light-y', `${(y * 100).toFixed(1)}%`);
            card.classList.add('is-tilting');
        });

        const resetTilt = () => {
            card.style.setProperty('--tilt-x', '0deg');
            card.style.setProperty('--tilt-y', '0deg');
            card.classList.remove('is-tilting');
        };

        card.addEventListener('pointerleave', resetTilt);
        card.addEventListener('pointercancel', resetTilt);
    });

    const magneticTargets = document.querySelectorAll(
        'main a.rounded-full, main button, .site-header a.rounded-full, .site-header button'
    );

    magneticTargets.forEach((control) => {
        control.classList.add('motion-magnetic');

        control.addEventListener('pointermove', (event) => {
            if (event.pointerType !== 'mouse') return;

            const bounds = control.getBoundingClientRect();
            const offsetX = (event.clientX - bounds.left - bounds.width / 2) * 0.12;
            const offsetY = (event.clientY - bounds.top - bounds.height / 2) * 0.12;

            control.style.setProperty('--magnetic-x', `${offsetX.toFixed(1)}px`);
            control.style.setProperty('--magnetic-y', `${offsetY.toFixed(1)}px`);
        });

        const resetMagnet = () => {
            control.style.setProperty('--magnetic-x', '0px');
            control.style.setProperty('--magnetic-y', '0px');
        };

        control.addEventListener('pointerleave', resetMagnet);
        control.addEventListener('pointercancel', resetMagnet);
    });

    const heroImage = document.querySelector('main > section img[fetchpriority="high"]');
    const hero = heroImage?.closest('section');

    if (hero) {
        hero.classList.add('motion-hero');

        if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
            hero.addEventListener('pointermove', (event) => {
                const bounds = hero.getBoundingClientRect();
                const x = (event.clientX - bounds.left) / bounds.width - 0.5;
                const y = (event.clientY - bounds.top) / bounds.height - 0.5;

                hero.style.setProperty('--hero-pointer-x', `${(-x * 10).toFixed(1)}px`);
                hero.style.setProperty('--hero-pointer-y', `${(-y * 8).toFixed(1)}px`);
            });

            hero.addEventListener('pointerleave', () => {
                hero.style.setProperty('--hero-pointer-x', '0px');
                hero.style.setProperty('--hero-pointer-y', '0px');
            });
        }

        let framePending = false;
        const updateHeroDepth = () => {
            const bounds = hero.getBoundingClientRect();
            const offset = Math.max(-18, Math.min(18, bounds.top * -0.035));
            hero.style.setProperty('--hero-scroll-y', `${offset.toFixed(1)}px`);
            framePending = false;
        };
        const requestHeroDepthUpdate = () => {
            if (framePending) return;
            window.requestAnimationFrame(updateHeroDepth);
            framePending = true;
        };

        window.addEventListener('scroll', requestHeroDepthUpdate, { passive: true });
        updateHeroDepth();
    }
}
