import './bootstrap';
import * as anime from 'animejs';
import { initHomeAnimations } from './home';

window.anime = anime;
import.meta.glob([
    '../images/**',
]);

document.addEventListener('DOMContentLoaded', () => {
    const navbar = document.getElementById('navbar');
    if (navbar) {
        const trigger = document.getElementById('hero-nav') ?? document.getElementById('counter');
        const toggleNavbar = () => {
            const threshold = trigger ? trigger.offsetTop : 120;
            if (window.scrollY > threshold) {
                navbar.classList.remove('-translate-y-full');
                navbar.classList.add('translate-y-0');
            } else {
                navbar.classList.add('-translate-y-full');
                navbar.classList.remove('translate-y-0');
            }
        };

        window.addEventListener('scroll', toggleNavbar, { passive: true });
        toggleNavbar();
    }

    document.querySelectorAll('a[href*="#"]').forEach((link) => {
        const [, hash] = link.getAttribute('href').split('#');
        if (!hash) return;

        const target = document.getElementById(hash);
        if (!target) return;

        link.addEventListener('click', (event) => {
            event.preventDefault();
            target.scrollIntoView({ behavior: 'smooth' });
        });
    });

    document.querySelectorAll('[data-copy-link]').forEach((button) => {
        button.addEventListener('click', async () => {
            if (!navigator.clipboard) return;
            await navigator.clipboard.writeText(window.location.href);
            button.classList.add('bg-ureeka-orange', 'text-white');
            setTimeout(() => {
                button.classList.remove('bg-ureeka-orange', 'text-white');
            }, 1500);
        });
    });

    initHomeAnimations();
});
