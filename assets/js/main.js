const header = document.getElementById('site-header');
const logo = document.getElementById('header-logo');
const headerSocials = document.getElementById('header-socials');
const isHome = document.querySelector('.hero-section') !== null; // Check if we are on home

const updateHeaderState = () => {
    if (window.scrollY > 50) {
        // Scrolled state
        header.classList.remove('bg-transparent', 'text-white');
        header.classList.add('bg-white', 'text-gray-900', 'shadow-md');

        // Show Socials
        if (headerSocials) {
            headerSocials.classList.remove('hidden');
            headerSocials.classList.add('flex');
        }

        if (isHome) {
            logo.classList.remove('brightness-0', 'invert');
        }
    } else {
        // Top state
        if (isHome) {
            header.classList.add('bg-transparent', 'text-white');
            header.classList.remove('bg-white', 'text-gray-900', 'shadow-md');
            logo.classList.add('brightness-0', 'invert');

            // Hide Socials
            if (headerSocials) {
                headerSocials.classList.add('hidden');
                headerSocials.classList.remove('flex');
            }
        } else {
            // Keep white on other pages
            header.classList.add('bg-white', 'text-gray-900', 'shadow-md');
            header.classList.remove('bg-transparent', 'text-white');
            if (headerSocials) {
                headerSocials.classList.remove('hidden');
                headerSocials.classList.add('flex');
            }
        }
    }
};

window.addEventListener('scroll', updateHeaderState);
// Initialize on load
updateHeaderState();

// Hero Slider Logic
document.addEventListener('DOMContentLoaded', function () {
    const slides = document.querySelectorAll('.hero-slide');
    if (slides.length > 0) {
        let currentSlide = 0;

        // Initial state
        slides[0].classList.add('active');

        setInterval(() => {
            // Remove active from current
            slides[currentSlide].classList.remove('active');

            // Move to next
            currentSlide = (currentSlide + 1) % slides.length;

            // Add active to next
            slides[currentSlide].classList.add('active');
        }, 5000); // 5 seconds per slide
    }
});

// Mobile Menu Logic
const menuBtn = document.getElementById('mobile-menu-btn');
const closeBtn = document.getElementById('close-menu-btn');
const sidebar = document.getElementById('mobile-menu-sidebar');
const overlay = document.getElementById('mobile-menu-overlay');

function openMenu() {
    sidebar.classList.remove('translate-x-full');
    overlay.classList.remove('opacity-0', 'pointer-events-none');
    document.body.style.overflow = 'hidden'; // Prevent scrolling
}

function closeMenu() {
    sidebar.classList.add('translate-x-full');
    overlay.classList.add('opacity-0', 'pointer-events-none');
    document.body.style.overflow = ''; // Restore scrolling
}

if (menuBtn) {
    menuBtn.addEventListener('click', openMenu);
}

if (closeBtn) {
    closeBtn.addEventListener('click', closeMenu);
}

if (overlay) {
    overlay.addEventListener('click', closeMenu);
}

// Close menu on link click
const mobileLinks = document.querySelectorAll('#mobile-menu-sidebar a');
mobileLinks.forEach(link => {
    link.addEventListener('click', closeMenu);
});

