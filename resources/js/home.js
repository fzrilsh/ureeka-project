import * as anime from 'animejs';

function revealWithoutMotion() {
    document.querySelectorAll(
        '.hero-title, .hero-subtitle, .hero-desc, .hero-stat, ' +
        '.about-card, .about-image, .about-title, .about-desc, .visi-n-mission, ' +
        '.news-badge, .news-latest-header, .news-latest-card, .news-popular-header, .news-popular-card, .news-btn, ' +
        '.team-header, .division-title, .leader-card, .connector-line, .staff-card, ' +
        '.achievements-title, .achievements-desc, .achievements-btn, .achievement-card'
    ).forEach((el) => {
        el.style.opacity = '1';
        el.style.transform = 'none';
    });
}

function observeOnce(target, onIntersect, threshold = 0.15) {
    if (!target) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            onIntersect(entry.target);
            observer.unobserve(entry.target);
        });
    }, { threshold });

    observer.observe(target);
}

export function initHomeAnimations() {
    if (!document.getElementById('hero-section')) return;

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        revealWithoutMotion();
        return;
    }

    anime.createTimeline({
        defaults: { ease: 'outExpo', duration: 1200 },
    })
        .add('.hero-title', { opacity: [0, 1], translateY: [50, 0] }, 300)
        .add('.hero-subtitle', { opacity: [0, 1], translateY: [30, 0] }, '-=800')
        .add('.hero-desc', { opacity: [0, 1], translateY: [20, 0] }, '-=900')
        .add('.hero-stat', { opacity: [0, 1], translateY: [20, 0], delay: anime.stagger(150) }, '-=800');

    observeOnce(document.querySelector('.about-card'), () => {
        anime.createTimeline({ defaults: { ease: 'outExpo', duration: 1000 } })
            .add('.about-card', { opacity: [0, 1], scale: [0.95, 1] }, 0)
            .add('.about-image', { opacity: [0, 1], translateX: [-50, 0] }, '-=600')
            .add('.about-title', { opacity: [0, 1], translateX: [50, 0] }, '-=800')
            .add('.about-desc', { opacity: [0, 1], translateY: [20, 0] }, '-=700');
    }, 0.3);

    document.querySelectorAll('.visi-n-mission').forEach((el) => {
        observeOnce(el, (target) => {
            anime.animate(target, {
                opacity: [0, 1],
                translateY: [40, 0],
                ease: 'outExpo',
                duration: 1000,
            });
        }, 0.1);
    });

    observeOnce(document.querySelector('#news'), () => {
        anime.createTimeline({ defaults: { ease: 'outExpo', duration: 1000 } })
            .add('.news-badge', { opacity: [0, 1], translateY: [-30, 0] }, 0)
            .add('.news-latest-header', { opacity: [0, 1], translateX: [-30, 0] }, '-=600')
            .add('.news-latest-card', { opacity: [0, 1], translateY: [40, 0], delay: anime.stagger(150) }, '-=600')
            .add('.news-popular-header', { opacity: [0, 1], translateX: [-30, 0] }, '-=400')
            .add('.news-popular-card', { opacity: [0, 1], translateY: [40, 0], delay: anime.stagger(150) }, '-=600')
            .add('.news-btn', { opacity: [0, 1], translateY: [20, 0] }, '-=400');
    });

    observeOnce(document.querySelector('.team-header'), (target) => {
        anime.animate(target, {
            opacity: [0, 1],
            translateY: [30, 0],
            duration: 1000,
            ease: 'outExpo',
        });
    }, 0.2);

    document.querySelectorAll('.division-wrapper').forEach((el) => {
        observeOnce(el, (wrapper) => {
            const tl = anime.createTimeline({ defaults: { ease: 'outBack', duration: 800 } });
            const title = wrapper.querySelector('.division-title');
            const leaders = wrapper.querySelectorAll('.leader-card');
            const line = wrapper.querySelector('.connector-line');
            const staffs = wrapper.querySelectorAll('.staff-card');

            if (title) {
                tl.add(title, { opacity: [0, 1], translateY: [20, 0] }, 0);
            }
            if (leaders.length > 0) {
                tl.add(leaders, { opacity: [0, 1], scale: [0.85, 1], translateY: [30, 0], delay: anime.stagger(100) }, '-=400');
            }
            if (line) {
                tl.add(line, { opacity: [0, 1], scaleY: [0, 1] }, '-=200');
            }
            if (staffs.length > 0) {
                tl.add(staffs, { opacity: [0, 1], scale: [0.85, 1], translateY: [30, 0], delay: anime.stagger(100) }, '-=400');
            }
        });
    });

    observeOnce(document.querySelector('#achievements'), () => {
        anime.createTimeline({ defaults: { ease: 'outExpo', duration: 1000 } })
            .add('.achievements-title', { opacity: [0, 1], translateY: [-30, 0] }, 0)
            .add('.achievements-desc', { opacity: [0, 1], translateY: [20, 0] }, '-=700')
            .add('.achievements-btn', { opacity: [0, 1], translateX: [30, 0] }, '-=800')
            .add('.achievement-card', { opacity: [0, 1], translateY: [40, 0], scale: [0.95, 1], delay: anime.stagger(150) }, '-=500');
    });
}
