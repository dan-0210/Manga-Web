<style>
    /* Global background styles for all pages */
    body {
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed;
        transition: background-image 0.5s ease-in-out;
        min-height: 100vh;
    }

    /* Light theme background */
    html[data-bs-theme="light"] body {
        background-image: url('<?= base_url('images/sky-light.jpg') ?>');
    }

    /* Dark theme background */
    html[data-bs-theme="dark"] body {
        background-image: url('<?= base_url('images/sky-night-bats.jpg') ?>');
    }

    /* Ensure content is readable over background */
    .container, .container-fluid, .container-md, .container-lg, .container-xl {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        padding: 20px;
        margin-top: 20px;
        margin-bottom: 20px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        background: transparent ;
    }

    /* Dark theme container adjustments */
    html[data-bs-theme="dark"] .container,
    html[data-bs-theme="dark"] .container-fluid,
    html[data-bs-theme="dark"] .container-md,
    html[data-bs-theme="dark"] .container-lg,
    html[data-bs-theme="dark"] .container-xl {
        background: transparent;
        box-shadow: transparent;
        /* border: none; */
    }

    /* Header and navigation adjustments */
    header {
        background: rgba(255, 255, 255, 0.95) !important;
        backdrop-filter: blur(20px);
        border-bottom: 1px solid rgba(0, 0, 0, 0.1);
    }

    html[data-bs-theme="dark"] header {
        background: rgba(26, 32, 44, 0.95) !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    /* Footer adjustments */
    footer {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-top: 1px solid rgba(0, 0, 0, 0.1);
    }

    html[data-bs-theme="dark"] footer {
        background: rgba(26, 32, 44, 0.95);
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    /* Card and component adjustments */
    .card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    html[data-bs-theme="dark"] .card {
        background: rgba(45, 55, 72, 0.95);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    /* Modal adjustments */
    .modal-content {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    html[data-bs-theme="dark"] .modal-content {
        background: rgba(26, 32, 44, 0.95);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        body {
            background-attachment: scroll; /* Better performance on mobile */
        }
        
        .container, .container-fluid, .container-md, .container-lg, .container-xl {
            margin: 10px;
            padding: 15px;
            border-radius: 10px;
        }
        
        .carousel {
            border-radius: 10px;
            margin-bottom: 15px;
        }
    }

    /* Animation for smooth background transitions */
    @keyframes backgroundShift {
        0%, 100% { 
            background-position: center center; 
        }
        50% { 
            background-position: center top; 
        }
    }

    /* Optional subtle animation */
    body.animated-bg {
        animation: backgroundShift 60s ease-in-out infinite;
    }

    /* Loading state */
    body.loading-bg {
        background-image: none;
        background-color: #f8f9fa;
    }

    html[data-bs-theme="dark"] body.loading-bg {
        background-color: #1a202c;
    }

    /* Ensure proper z-index layering */
    header {
        position: relative;
        z-index: 1030;
    }

    .modal {
        z-index: 1050;
    }

    .dropdown-menu {
        z-index: 1040;
    }

    /* Performance optimization */
    body::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: inherit;
        z-index: -1;
        will-change: background-image;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Preload background images for smooth transitions
    const lightBg = new Image();
    const darkBg = new Image();
    
    lightBg.src = '<?= base_url('images/sky-day.jpg') ?>';
    darkBg.src = '<?= base_url('images/sky-night-bats.jpg') ?>';
    
    // Add loading class initially
    document.body.classList.add('loading-bg');
    
    // Remove loading class once images are loaded
    Promise.all([
        new Promise(resolve => {
            if (lightBg.complete) {
                resolve();
            } else {
                lightBg.onload = resolve;
                lightBg.onerror = resolve; // Still resolve on error
            }
        }),
        new Promise(resolve => {
            if (darkBg.complete) {
                resolve();
            } else {
                darkBg.onload = resolve;
                darkBg.onerror = resolve; // Still resolve on error
            }
        })
    ]).then(() => {
        document.body.classList.remove('loading-bg');
        // Optional: Add subtle animation
        document.body.classList.add('animated-bg');
    });
    
    // Theme change handler
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.type === 'attributes' && mutation.attributeName === 'data-bs-theme') {
                // Theme changed, brief loading state
                document.body.classList.add('loading-bg');
                setTimeout(() => {
                    document.body.classList.remove('loading-bg');
                }, 100);
            }
        });
    });
    
    observer.observe(document.documentElement, {
        attributes: true,
        attributeFilter: ['data-bs-theme']
    });
});
</script>