// Famous Technology Plus — app.js

document.addEventListener('DOMContentLoaded', () => {

    // ── Sticky header shadow on scroll
    const header = document.getElementById('header');
    window.addEventListener('scroll', () => {
        header.classList.toggle('scrolled', window.scrollY > 20);
    });

    // ── Hamburger menu toggle
    const hamburger = document.getElementById('hamburger');
    const nav = document.getElementById('nav');
    if (hamburger && nav) {
        hamburger.addEventListener('click', () => {
            nav.classList.toggle('open');
            hamburger.classList.toggle('open');
        });
        // Close on outside click
        document.addEventListener('click', (e) => {
            if (!header.contains(e.target)) {
                nav.classList.remove('open');
                hamburger.classList.remove('open');
            }
        });
    }

    // ── Mobile dropdown toggles
    const dropdownItems = document.querySelectorAll('.nav__item.has-dropdown');
    if (window.innerWidth <= 768) {
        dropdownItems.forEach(item => {
            const link = item.querySelector('.nav__link');
            link.addEventListener('click', (e) => {
                if (window.innerWidth <= 768) {
                    e.preventDefault();
                    item.classList.toggle('open');
                }
            });
        });
    }

    // ── Smooth scroll for anchor links
    document.querySelectorAll('a[href*="#"]').forEach(link => {
        link.addEventListener('click', (e) => {
            const url = new URL(link.href, window.location.href);
            if (url.pathname === window.location.pathname && url.hash) {
                const target = document.querySelector(url.hash);
                if (target) {
                    e.preventDefault();
                    const offset = 80;
                    const top = target.getBoundingClientRect().top + window.scrollY - offset;
                    window.scrollTo({ top, behavior: 'smooth' });
                    if (nav) nav.classList.remove('open');
                }
            }
        });
    });

    

    // ── Intersection Observer for animate-up
    const animEls = document.querySelectorAll('.animate-up');
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animationPlayState = 'running';
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.15 });
        animEls.forEach(el => {
            el.style.animationPlayState = 'paused';
            observer.observe(el);
        });
    }

    // ── Contact form submission (placeholder — wire to backend later)
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const btn = contactForm.querySelector('button[type="submit"]');
            btn.textContent = 'Sending…';
            btn.disabled = true;
            setTimeout(() => {
                btn.textContent = '✓ Message Sent!';
                btn.style.background = '#2E7D52';
                contactForm.reset();
            }, 1400);
        });
    }

    // ── Hamburger animation
    const style = document.createElement('style');
    style.textContent = `
        .hamburger.open span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
        .hamburger.open span:nth-child(2) { opacity: 0; }
        .hamburger.open span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }
    `;
    document.head.appendChild(style);
});

document.querySelectorAll('.product-card--rotator').forEach(card => {
    const imgs = card.querySelectorAll('.rotator-img');
    let timer  = null;
    let current = 0;

    function next() {
        imgs[current].classList.remove('active');
        current = (current + 1) % imgs.length;
        imgs[current].classList.add('active');
    }

    card.addEventListener('mouseenter', () => {
        timer = setInterval(next, 2000); // swap every 2 seconds
    });

    card.addEventListener('mouseleave', () => {
        clearInterval(timer);
        // reset back to first image
        imgs.forEach(img => img.classList.remove('active'));
        current = 0;
        imgs[0].classList.add('active');
    });
});
