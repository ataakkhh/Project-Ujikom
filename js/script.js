document.addEventListener("DOMContentLoaded", () => {
    console.log("Website Spa siap digunakan!");

    // Hamburger Menu Toggle
    const hamburger = document.querySelector('.hamburger');
    const navMenu = document.querySelector('.nav-menu');

    if (hamburger) {
        hamburger.addEventListener('click', () => {
            navMenu.classList.toggle('active');
        });
    }

    // Close menu when nav link is clicked
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            navMenu.classList.remove('active');
        });
    });

    // Smooth scroll for anchor links
    navLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            const href = link.getAttribute('href');
            if (href.startsWith('#')) {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }
        });
    });

    // Set active nav link based on current page
    const currentPage = window.location.pathname;
    navLinks.forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href') === 'index.php' && currentPage.includes('index.php') || currentPage.endsWith('/')) {
            link.classList.add('active');
        }
    });
});

