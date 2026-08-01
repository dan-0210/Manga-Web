    document.addEventListener('DOMContentLoaded', function() {
        // Track ad views
        const ads = document.querySelectorAll('.ad-item');
        const observedAds = new Set();
        
        // Intersection Observer for tracking views
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && entry.intersectionRatio > 0.5) {
                    const adId = entry.target.dataset.adId;
                    
                    if (!observedAds.has(adId)) {
                        observedAds.add(adId);
                        
                        // Track view
                        fetch(`<?= base_url('api/ads/track-view') ?>/${adId}`, {
                            method: 'POST',
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        }).catch(error => {
                            console.log('Ad view tracking error:', error);
                        });
                        
                        // Unobserve this ad
                        observer.unobserve(entry.target);
                    }
                }
            });
        }, {
            threshold: 0.5,
            rootMargin: '0px 0px -50px 0px'
        });
        
        // Start observing ads
        ads.forEach(ad => {
            observer.observe(ad);
        });
        
        // Add click tracking
        document.querySelectorAll('.ad-link').forEach(link => {
            link.addEventListener('click', function(e) {
                const adItem = this.closest('.ad-item');
                const adId = adItem.dataset.adId;
                
                // Track click (already handled by server route, but we can add analytics here)
                console.log('Ad clicked:', adId);
            });
        });
        
        // BỎ PHẦN LAZY LOADING - để ảnh hiển thị bình thường
    });
