document.addEventListener('DOMContentLoaded', function () {
    // Animasi masuk dari kiri/kanan (sama dengan halaman Projects)
    function animateOnScroll(entries, observer) {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                setTimeout(() => entry.target.classList.add('active'), index * 100);
                observer.unobserve(entry.target);
            }
        });
    }

    const animated = document.querySelectorAll('.animate-left, .animate-right');
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(animateOnScroll, { root: null, threshold: 0.2 });
        animated.forEach((el) => observer.observe(el));
    } else {
        animated.forEach((el) => el.classList.add('active'));
    }

    // Titik-titik mengambang (sama persis dengan halaman Projects)
    const dotBackground = document.getElementById('dotBackground');
    if (!dotBackground) return;

    const maxDots = 50;
    let activeDots = 0;

    function createDot() {
        if (activeDots >= maxDots) return;

        const dot = document.createElement('div');
        dot.classList.add('dot');

        const size = Math.random() * 4 + 2;
        const duration = Math.random() * 30 + 20;
        const delay = Math.random() * 30;

        dot.style.width = `${size}px`;
        dot.style.height = `${size}px`;
        dot.style.left = `${Math.random() * 100}vw`;
        dot.style.animationDuration = `${duration}s`;
        dot.style.animationDelay = `${delay}s`;

        dotBackground.appendChild(dot);
        activeDots++;

        dot.addEventListener('animationend', function () {
            dot.remove();
            activeDots--;
        });
    }

    setInterval(createDot, 1000);
});
