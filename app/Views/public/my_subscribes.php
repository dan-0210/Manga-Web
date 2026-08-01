<?= $this->extend('templates/main') ?>

<?= $this->section('title') ?>
Truyện đã theo dõi - Manga7
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-heart me-2"></i>Truyện đã theo dõi</h2>
                <a href="<?= base_url() ?>" class="btn btn-outline-primary">
                    <i class="fas fa-home me-1"></i> Về trang chủ
                </a>
            </div>

            <?php if (empty($subscribes)): ?>
                <div class="text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-heart-broken fa-5x text-muted"></i>
                    </div>
                    <h4 class="text-muted">Bạn chưa theo dõi truyện nào</h4>
                    <p class="text-muted">Hãy khám phá và theo dõi những bộ truyện yêu thích của bạn!</p>
                    <a href="<?= base_url() ?>" class="btn btn-primary">
                        <i class="fas fa-search me-1"></i> Khám phá truyện
                    </a>
                </div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($subscribes as $subscribe): ?>
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                            <div class="card h-100 shadow-sm">
                                <div class="position-relative">
                                    <img src="<?= base_url($subscribe['cover_image']) ?>" 
                                         class="card-img-top" 
                                         alt="<?= esc($subscribe['title']) ?>"
                                         style="height: 300px; object-fit: cover;">
                                    
                                    <!-- Status badge -->
                                    <span class="badge <?= $subscribe['status'] === 'Ongoing' ? 'bg-success' : 'bg-secondary' ?> position-absolute top-0 end-0 m-2">
                                        <?= $subscribe['status'] ?>
                                    </span>
                                    
                                    <!-- Unsubscribe button -->
                                    <button class="btn btn-danger btn-sm position-absolute top-0 start-0 m-2 unsubscribe-btn" 
                                            data-manga-id="<?= $subscribe['manga_id'] ?>"
                                            title="Hủy theo dõi">
                                        <i class="fas fa-heart-broken"></i>
                                    </button>
                                </div>
                                
                                <div class="card-body d-flex flex-column">
                                    <h6 class="card-title">
                                        <a href="<?= base_url('manga/' . $subscribe['slug']) ?>" 
                                           class="text-decoration-none text-dark">
                                            <?= esc($subscribe['title']) ?>
                                        </a>
                                    </h6>
                                    
                                    <div class="mt-auto">
                                        <small class="text-muted">
                                            <i class="far fa-clock me-1"></i>
                                            Theo dõi từ: <?= date('d/m/Y', strtotime($subscribe['created_at'])) ?>
                                        </small>
                                        
                                        <?php if ($subscribe['manga_updated']): ?>
                                            <br>
                                            <small class="text-muted">
                                                <i class="fas fa-sync-alt me-1"></i>
                                                Cập nhật: <?= date('d/m/Y', strtotime($subscribe['manga_updated'])) ?>
                                            </small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <div class="card-footer bg-transparent">
                                    <a href="<?= base_url('manga/' . $subscribe['slug']) ?>" 
                                       class="btn btn-primary btn-sm w-100">
                                        <i class="fas fa-book-open me-1"></i> Đọc truyện
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const baseUrl = '<?= base_url() ?>';
    const csrfToken = '<?= csrf_hash() ?>';
    const csrfName = '<?= csrf_token() ?>';
    
    // Handle unsubscribe buttons
    document.querySelectorAll('.unsubscribe-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            const mangaId = this.getAttribute('data-manga-id');
            const card = this.closest('.col-lg-3, .col-md-4, .col-sm-6');
            
            if (confirm('Bạn có chắc chắn muốn hủy theo dõi truyện này?')) {
                // Disable button
                this.disabled = true;
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                
                // Prepare form data
                const formData = new FormData();
                formData.append('manga_id', mangaId);
                formData.append(csrfName, csrfToken);
                
                fetch(baseUrl + 'unsubscribe', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Remove card with animation
                        card.style.transition = 'opacity 0.3s ease';
                        card.style.opacity = '0';
                        
                        setTimeout(() => {
                            card.remove();
                            
                            // Check if no more subscribes
                            if (document.querySelectorAll('.unsubscribe-btn').length === 0) {
                                location.reload();
                            }
                        }, 300);
                        
                        showNotification(data.message, 'success');
                    } else {
                        showNotification(data.message, 'error');
                        this.disabled = false;
                        this.innerHTML = '<i class="fas fa-heart-broken"></i>';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Có lỗi xảy ra, vui lòng thử lại', 'error');
                    this.disabled = false;
                    this.innerHTML = '<i class="fas fa-heart-broken"></i>';
                });
            }
        });
    });
    
    // Function to show notifications
    function showNotification(message, type) {
        const notification = document.createElement('div');
        notification.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show position-fixed`;
        notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        notification.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 3000);
    }
});
</script>
<?= $this->endSection() ?>
<?= $this->section('styles') ?>
<style>
    /* Ẩn dropdown Thể loại khi ở trang my-subscribes */
    #genre-dropdown {
        display: none !important;
    }
</style>
<?= $this->endSection() ?>
