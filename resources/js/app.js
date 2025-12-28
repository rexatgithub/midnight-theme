// Import CSS for Vite build process (processed through PostCSS/Tailwind)
// Note: This import is only for the build - WordPress enqueues the compiled CSS separately
import '../css/app.css';

// Main JavaScript file for Midnight Theme
document.addEventListener('DOMContentLoaded', function() {
    // Close promotional banner
    const closeBanner = document.getElementById('close-banner');
    const promoBanner = document.getElementById('promo-banner');
    
    if (closeBanner && promoBanner) {
        closeBanner.addEventListener('click', function() {
            promoBanner.style.transition = 'opacity 0.3s ease-out';
            promoBanner.style.opacity = '0';
            setTimeout(() => {
                promoBanner.style.display = 'none';
            }, 300);
            localStorage.setItem('promo-banner-closed', 'true');
        });
        
        // Check if banner was previously closed
        if (localStorage.getItem('promo-banner-closed') === 'true') {
            promoBanner.style.display = 'none';
        }
    }
    
    // Mobile menu toggle with smooth animations
    const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    
    if (mobileMenuToggle && mobileMenu) {
        const icon = mobileMenuToggle.querySelector('svg');
        
        function openMenu() {
            // Remove hidden class first to make element visible
            mobileMenu.classList.remove('hidden');
            
            // Force reflow to ensure transition works
            mobileMenu.offsetHeight;
            
            // Set initial state
            mobileMenu.style.maxHeight = '0';
            mobileMenu.style.opacity = '0';
            mobileMenu.style.transform = 'translateY(-10px)';
            
            // Animate to open state
            requestAnimationFrame(() => {
                mobileMenu.style.maxHeight = '600px';
                mobileMenu.style.opacity = '1';
                mobileMenu.style.transform = 'translateY(0)';
            });
            
            mobileMenuToggle.setAttribute('aria-expanded', 'true');
            
            // Change to X icon with smooth transition
            if (icon) {
                icon.style.transition = 'transform 0.4s cubic-bezier(0.4, 0, 0.2, 1)';
                setTimeout(() => {
                    icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>';
                }, 200);
            }
        }
        
        function closeMenu() {
            // Start closing animation with smooth easing
            mobileMenu.style.maxHeight = '0';
            mobileMenu.style.opacity = '0';
            mobileMenu.style.transform = 'translateY(-10px)';
            
            mobileMenuToggle.setAttribute('aria-expanded', 'false');
            
            // Change back to hamburger
            if (icon) {
                setTimeout(() => {
                    icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>';
                }, 200);
            }
            
            // Hide after animation completes
            setTimeout(() => {
                mobileMenu.classList.add('hidden');
                mobileMenu.style.maxHeight = '';
                mobileMenu.style.opacity = '';
                mobileMenu.style.transform = '';
            }, 400);
        }
        
        mobileMenuToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            const isExpanded = mobileMenuToggle.getAttribute('aria-expanded') === 'true';
            
            if (isExpanded) {
                closeMenu();
            } else {
                openMenu();
            }
        });
        
        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            if (!mobileMenu.contains(event.target) && !mobileMenuToggle.contains(event.target)) {
                const isExpanded = mobileMenuToggle.getAttribute('aria-expanded') === 'true';
                if (isExpanded) {
                    closeMenu();
                }
            }
        });
        
        // Close menu when clicking on menu links
        const menuLinks = mobileMenu.querySelectorAll('a');
        menuLinks.forEach(link => {
            link.addEventListener('click', function() {
                closeMenu();
            });
        });

         //Paginated AJAX - Using event delegation to persist after innerHTML replacement
        document.addEventListener('click', function(event){
            const linkElement = event.target.closest('.pagination-link');
            if (!linkElement) return;

            event.preventDefault();

            const page = linkElement.getAttribute('data-page') || 1;
            const container = linkElement.closest('.paginated-container');
            if (!container) return;
            
            const action = container.getAttribute('data-action');
            // Detect viewport: mobile gets 1 item, desktop gets 3
            const isMobile = window.innerWidth < 768;
            const perPage = isMobile ? 1 : 3;

            fetchPosts(page, perPage, action ,container);
           
        });

        function fetchPosts(page, perPage, action, container){
             fetch(FeaturedProps.ajaxUrl, {
                method: 'POST',
                headers: {'Content-Type':  'application/x-www-form-urlencoded'},
                body: new URLSearchParams({
                    action : action,
                    page: page,
                    per_page: perPage
                })
            })
            .then(res => res.json())
            .then(res => {
                if(res.success && res.data && res.data.html) {
                    container.innerHTML = res.data.html;
                }
            })
            .catch(error => {
                console.error('AJAX error:', error);
            });
        }

        // On initial load, reload with correct per_page based on viewport
        function adjustInitialLoad() {
            const containers = document.querySelectorAll('.paginated-container');
            console.log(containers);
            const isMobile = window.innerWidth < 768;
            
            // Only reload if we're on desktop (mobile already shows 1 item via CSS)
            if (!isMobile) {
                console.log('mobile');
                containers.forEach(container => {
                    const action = container.getAttribute('data-action');
                    fetchPosts(1, 3, action, container);
                });
            }
        }

        // Adjust on page load
        adjustInitialLoad();
    }
});

