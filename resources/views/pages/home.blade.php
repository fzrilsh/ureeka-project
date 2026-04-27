<x-layouts.app>
    <div class="ribbon-top"></div>

    <x-sections.hero />

    <x-sections.partners :partners="$partners" />

    <x-sections.about />

    <x-sections.vision-mission />

    <x-sections.news :latestNews="$latestNews" :popularNews="$popularNews" />

    <x-sections.members :divisions="$divisions" />

    <x-sections.achievements :achievements="$achievements" />

    <x-sections.footer />

    <x-slot:scripts>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const navbar = document.getElementById('navbar');
                const hero = document.getElementById('hero-nav');
                if (!navbar || !hero) return;

                window.addEventListener('scroll', () => {
                    if (window.scrollY > hero.offsetTop) {
                        navbar.classList.remove('-translate-y-full');
                        navbar.classList.add('translate-y-0');
                    } else {
                        navbar.classList.add('-translate-y-full');
                        navbar.classList.remove('translate-y-0');
                    }
                });

                const links = [...document.querySelectorAll('a')].filter(e => e.href.includes('#'))
                links.forEach(element => {
                    const target = element.href.split('#')[1]
                    if (target) {
                        const section = document.getElementById(target)
                        if (section) {
                            element.onclick = function(event) {
                                event.preventDefault()
                                section.scrollIntoView()
                            }
                        }
                    }
                });
            });
        </script>

        <script type="module">
            document.addEventListener('DOMContentLoaded', () => {
                const tl = window.anime.createTimeline({
                    defaults: {
                        ease: 'outExpo',
                        duration: 1200
                    }
                });
                tl.add('.hero-title', {
                        opacity: [0, 1],
                        translateY: [50, 0]
                    }, 300)
                    .add('.hero-subtitle', {
                        opacity: [0, 1],
                        translateY: [30, 0]
                    }, '-=800')
                    .add('.hero-desc', {
                        opacity: [0, 1],
                        translateY: [20, 0]
                    }, '-=900')
                    .add('.hero-stat', {
                        opacity: [0, 1],
                        translateY: [20, 0],
                        delay: window.anime.stagger(150)
                    }, '-=800');

                const aboutCard = document.querySelector('.about-card');
                if (aboutCard) {
                    const aboutObserver = new IntersectionObserver((entries) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting) {
                                const tl = window.anime.createTimeline({
                                    defaults: {
                                        ease: 'outExpo',
                                        duration: 1000
                                    }
                                });

                                tl.add('.about-card', {
                                        opacity: [0, 1],
                                        scale: [0.95, 1]
                                    }, 0)
                                    .add('.about-image', {
                                        opacity: [0, 1],
                                        translateX: [-50, 0]
                                    }, '-=600')
                                    .add('.about-title', {
                                        opacity: [0, 1],
                                        translateX: [50, 0]
                                    }, '-=800')
                                    .add('.about-desc', {
                                        opacity: [0, 1],
                                        translateY: [20, 0]
                                    }, '-=700');

                                aboutObserver.unobserve(entry.target);
                            }
                        });
                    }, {
                        threshold: 0.3
                    });
                    aboutObserver.observe(aboutCard);
                }

                const visinMission = document.querySelectorAll('.visi-n-mission');
                if (visinMission) {
                    const observer = new IntersectionObserver((entries, observer) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting) {
                                window.anime.animate(entry.target, {
                                    opacity: [0, 1],
                                    translateY: [40,
                                        0
                                    ],
                                    ease: 'outExpo',
                                    duration: 1000
                                });

                                observer.unobserve(entry.target);
                            }
                        });
                    }, {
                        root: null,
                        rootMargin: '0px',
                        threshold: 0.1
                    });
                    visinMission.forEach(el => observer.observe(el));
                }

                const newsSection = document.querySelector('#news');
                if (newsSection) {
                    const newsObserver = new IntersectionObserver((entries) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting) {

                                const tl = window.anime.createTimeline({
                                    defaults: {
                                        ease: 'outExpo',
                                        duration: 1000
                                    }
                                });

                                tl.add('.news-badge', {
                                        opacity: [0, 1],
                                        translateY: [-30, 0]
                                    }, 0)

                                    .add('.news-latest-header', {
                                        opacity: [0, 1],
                                        translateX: [-30, 0]
                                    }, '-=600')

                                    .add('.news-latest-card', {
                                        opacity: [0, 1],
                                        translateY: [40, 0],
                                        delay: window.anime.stagger(150)
                                    }, '-=600')

                                    .add('.news-popular-header', {
                                        opacity: [0, 1],
                                        translateX: [-30, 0]
                                    }, '-=400')

                                    .add('.news-popular-card', {
                                        opacity: [0, 1],
                                        translateY: [40, 0],
                                        delay: window.anime.stagger(150)
                                    }, '-=600')

                                    .add('.news-btn', {
                                        opacity: [0, 1],
                                        translateY: [20, 0]
                                    }, '-=400');

                                newsObserver.unobserve(entry.target);
                            }
                        });
                    }, {
                        threshold: 0.15
                    });
                    newsObserver.observe(newsSection);
                }

                const teamHeader = document.querySelector('.team-header');
                if (teamHeader) {
                    const headerObserver = new IntersectionObserver((entries) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting) {
                                window.anime.animate(entry.target, {
                                    opacity: [0, 1],
                                    translateY: [30, 0],
                                    duration: 1000,
                                    ease: 'outExpo'
                                });
                                headerObserver.unobserve(entry.target);
                            }
                        });
                    }, {
                        threshold: 0.2
                    });
                    headerObserver.observe(teamHeader);
                }

                const divisions = [...document.querySelectorAll('.division-wrapper')];
                if (divisions.length > 0) {
                    const divObserver = new IntersectionObserver((entries) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting) {
                                const el = entry.target;
    
                                const tl = window.anime.createTimeline({
                                    defaults: {
                                        ease: 'outBack',
                                        duration: 800
                                    }
                                });
    
                                const title = el.querySelector('.division-title');
                                const leaders = el.querySelectorAll('.leader-card');
                                const line = el.querySelector('.connector-line');
                                const staffs = el.querySelectorAll('.staff-card');
    
                                if (title) {
                                    tl.add(title, {
                                        opacity: [0, 1],
                                        translateY: [20, 0]
                                    }, 0);
                                }
                                if (leaders.length > 0) {
                                    tl.add(leaders, {
                                        opacity: [0, 1],
                                        scale: [0.85, 1],
                                        translateY: [30, 0],
                                        delay: window.anime.stagger(100)
                                    }, '-=400');
                                }
                                if (line) {
                                    tl.add(line, {
                                        opacity: [0, 1],
                                        scaleY: [0, 1]
                                    }, '-=200');
                                }
                                if (staffs.length > 0) {
                                    tl.add(staffs, {
                                        opacity: [0, 1],
                                        scale: [0.85, 1],
                                        translateY: [30, 0],
                                        delay: window.anime.stagger(100)
                                    }, '-=400');
                                }
    
                                divObserver.unobserve(el);
                            }
                        });
                    }, {
                        threshold: 0.15
                    });
                    divisions.forEach(div => divObserver.observe(div));
                }

                const achievementsSection = document.querySelector('#achievements');
                if (achievementsSection) {
                    const achievementsObserver = new IntersectionObserver((entries) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting) {
    
                                const tl = window.anime.createTimeline({
                                    defaults: {
                                        ease: 'outExpo',
                                        duration: 1000
                                    }
                                });
    
                                tl.add('.achievements-title', {
                                        opacity: [0, 1],
                                        translateY: [-30, 0]
                                    }, 0)
    
                                    .add('.achievements-desc', {
                                        opacity: [0, 1],
                                        translateY: [20, 0]
                                    }, '-=700')
    
                                    .add('.achievements-btn', {
                                        opacity: [0, 1],
                                        translateX: [30, 0]
                                    }, '-=800')
    
                                    .add('.achievement-card', {
                                        opacity: [0, 1],
                                        translateY: [40, 0],
                                        scale: [0.95, 1],
                                        delay: window.anime.stagger(150)
                                    }, '-=500');
    
                                achievementsObserver.unobserve(entry.target);
                            }
                        });
                    }, {
                        threshold: 0.15
                    });
                    achievementsObserver.observe(achievementsSection);
                }
            });
        </script>
    </x-slot:scripts>
</x-layouts.app>
