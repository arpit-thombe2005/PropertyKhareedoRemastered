
// Landing Page Class
class LandingPage {
    constructor() {
        this.currentSlide = 0;
        this.slides = document.querySelectorAll('.slide');
        this.landingContainer = document.getElementById('landingPage');
        this.slideInterval = null;
        this.init();
    }
    
    init() {
        // Removed fade-in animation - landing page loads immediately
        this.startSlideshow();
        this.addClickListener();
        this.preloadImages();
    }
    
    startSlideshow() {
        if (this.slides.length > 0) {
            this.slideInterval = setInterval(() => {
                this.nextSlide();
            }, 4000); // Change slide every 4 seconds
        }
    }
    
    nextSlide() {
        if (this.slides.length > 0) {
            this.slides[this.currentSlide].classList.remove('active');
            this.currentSlide = (this.currentSlide + 1) % this.slides.length;
            this.slides[this.currentSlide].classList.add('active');
        }
    }
    
    addClickListener() {
        if (this.landingContainer) {
            this.landingContainer.addEventListener('click', (e) => {
                this.redirectToHome();
            });
            
            // Also handle Enter key and Space bar for accessibility
            document.addEventListener('keydown', (e) => {
                if (e.code === 'Enter' || e.code === 'Space') {
                    e.preventDefault();
                    this.redirectToHome();
                }
            });
        }
    }
    
    redirectToHome() {
        // Clear the slideshow interval
        clearInterval(this.slideInterval);
        
        // Show transition overlay
        const overlay = document.getElementById('transition-overlay');
        if (overlay) {
            overlay.classList.add('active');
        }
        
        // Add enhanced exit animation
        if (this.landingContainer) {
            this.landingContainer.style.transition = 'all 0.8s cubic-bezier(0.4, 0, 0.2, 1)';
            this.landingContainer.style.opacity = '0';
            this.landingContainer.style.transform = 'scale(1.05)';
            this.landingContainer.style.filter = 'blur(2px)';
        }
        
        // Redirect after animation
        setTimeout(() => {
            window.location.href = 'homepage.html';
        }, 800);
    }

    
    
    
    preloadImages() {
        // Preload slideshow images for smooth transitions
        this.slides.forEach(slide => {
            const img = slide.querySelector('img');
            if (img && img.src) {
                const preloadImg = new Image();
                preloadImg.src = img.src;
            }
        });
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    // Initialize landing page if it exists
    if (document.getElementById('landingPage')) {
        new LandingPage();
    }
    
    // Add smooth animations for form elements on registration page
    if (document.getElementById('contactForm')) {
        document.querySelectorAll('.form-group').forEach((group, index) => {
            setTimeout(() => {
                group.style.opacity = '1';
                group.style.transform = 'translateY(0)';
            }, index * 100);
        });
    }
});

// Add loading screen functionality
window.addEventListener('load', () => {
    document.body.classList.add('loaded');
    
    // Hide transition overlay after page loads
    setTimeout(() => {
        const overlay = document.getElementById('transition-overlay');
        if (overlay) {
            overlay.classList.remove('active');
        }
    }, 300);
});

// Homepage JavaScript functionality
document.addEventListener('DOMContentLoaded', function() {
    
    // Get references to DOM elements
    const logo = document.querySelector('.logo');
    const tcBtn = document.getElementById('tcBtn');
    const tcModal = document.getElementById('tcModal');
    const tcClose = document.getElementById('tcClose');
    
    // Logo click handler - return to homepage
    if (logo) {
        logo.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Smooth scroll to top
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }
    
    // Terms & Conditions button click handler
    if (tcBtn && tcModal) {
        tcBtn.addEventListener('click', function(e) {
            e.preventDefault();
            tcModal.style.display = 'block';
            document.body.style.overflow = 'hidden'; // Prevent background scrolling
        });
    }
    
    // Close modal when X button is clicked
    if (tcClose && tcModal) {
        tcClose.addEventListener('click', function(e) {
            e.preventDefault();
            tcModal.style.display = 'none';
            document.body.style.overflow = 'auto'; // Restore scrolling
        });
    }
    
    // Close modal when clicking outside of it
    if (tcModal) {
        window.addEventListener('click', function(event) {
            if (event.target === tcModal) {
                tcModal.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        });
    }
    
    // Close modal with Escape key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape' && tcModal && tcModal.style.display === 'block') {
            tcModal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    });
    
    // Add some interactive hover effects
    const interactiveElements = document.querySelectorAll('.tc-btn, .account-btn');
    
    interactiveElements.forEach(element => {
        element.addEventListener('mouseenter', function() {
            this.style.transition = 'all 0.3s ease';
        });
        
        element.addEventListener('mouseleave', function() {
            this.style.transform = '';
        });
    });
    
    // Smooth scrolling for any anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Add loading animation when page loads
    document.body.style.opacity = '0';
    document.body.style.transition = 'opacity 0.5s ease-in-out';
    
    setTimeout(() => {
        document.body.style.opacity = '1';
    }, 100);
});

