document.addEventListener('DOMContentLoaded', function () {
    const navbar = document.querySelector('.site-header .navbar');
    if (navbar) {
        window.addEventListener('scroll', function () {
            navbar.classList.toggle('scrolled', window.scrollY > 20);
        });
    }

    if (window.AOS) {
        window.AOS.init({
            duration: 800,
            once: true,
            offset: 80
        });
    }

    const counters = document.querySelectorAll('.counter');
    const animateCounters = () => {
        counters.forEach((counter) => {
            const target = Number(counter.getAttribute('data-target'));
            const duration = 1400;
            const startTime = performance.now();

            const step = (time) => {
                const progress = Math.min((time - startTime) / duration, 1);
                const value = Math.floor(progress * target);
                let suffix = '+';
                if (target === 98) suffix = '%';
                if (target === 24) suffix = '+';
                counter.textContent = value + suffix;
                if (progress < 1) {
                    requestAnimationFrame(step);
                } else {
                    counter.textContent = target + suffix;
                }
            };

            requestAnimationFrame(step);
        });
    };

    const statsSection = document.querySelector('.stats-section');
    if (statsSection) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    animateCounters();
                    observer.disconnect();
                }
            });
        }, { threshold: 0.4 });

        observer.observe(statsSection);
    }

    document.querySelectorAll('.filter-btn').forEach((button) => {
        button.addEventListener('click', () => {
            document.querySelectorAll('.filter-btn').forEach((btn) => btn.classList.remove('active'));
            button.classList.add('active');
            const filter = button.getAttribute('data-filter');
            document.querySelectorAll('.portfolio-item').forEach((item) => {
                const match = filter === '*' || item.classList.contains(filter);
                item.style.display = match ? 'block' : 'none';
            });
        });
    });

    document.querySelectorAll('.faq-item').forEach((item) => {
        const title = item.querySelector('h4');
        if (title) {
            title.addEventListener('click', () => {
                item.classList.toggle('active');
            });
        }
    });

    const testimonialSlider = document.querySelector('.testimonial-slider');
    if (testimonialSlider) {
        let slideIndex = 0;
        const slides = testimonialSlider.querySelectorAll('.testimonial-card');
        if (slides.length > 1) {
            setInterval(() => {
                slides.forEach((slide) => slide.style.display = 'none');
                slideIndex = (slideIndex + 1) % slides.length;
                slides[slideIndex].style.display = 'block';
            }, 5000);
        }
    }
});
