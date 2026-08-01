<?= $this->extend('templates/main') ?>

<?= $this->section('title') ?>
Lịch sử đọc truyện - Manga7
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="bi bi-clock-history me-2"></i>Lịch sử đọc truyện</h2>
                <div class="d-flex gap-2">
                    <a href="<?= base_url('user/my-subscribes') ?>" class="btn btn-outline-primary">
                        <i class="bi bi-heart-fill me-1"></i> Truyện đã theo dõi
                    </a>
                    <a href="<?= base_url() ?>" class="btn btn-outline-secondary">
                        <i class="bi bi-house me-1"></i> Về trang chủ
                    </a>
                </div>
            </div>

            <!-- Action Buttons -->
            <?php if (!empty($histories)): ?>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <p class="text-muted mb-0">
                    <i class="bi bi-info-circle me-1"></i>
                    Hiển thị <?= count($histories) ?> truyện gần đây nhất
                </p>
                <button class="btn btn-outline-danger btn-sm" onclick="clearAllHistory()">
                    <i class="bi bi-trash me-1"></i> Xóa tất cả lịch sử
                </button>
            </div>
            <?php endif; ?>

            <!-- Reading History List -->
            <?php if (empty($histories)): ?>
                <div class="text-center py-5">
                    <div class="mb-4">
                        <i class="bi bi-clock-history" style="font-size: 5rem; color: #ccc;"></i>
                    </div>
                    <h4 class="text-muted">Chưa có lịch sử đọc truyện</h4>
                    <p class="text-muted">Hãy bắt đầu đọc những bộ truyện yêu thích của bạn!</p>
                    <a href="<?= base_url() ?>" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i> Khám phá truyện
                    </a>
                </div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($histories as $history): ?>
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                            <div class="card h-100 shadow-sm reading-history-card" data-history-id="<?= $history['id'] ?>">
                                <div class="position-relative">
                                    <img src="<?= base_url($history['cover_image']) ?>" 
                                         class="card-img-top" 
                                         alt="<?= esc($history['manga_title']) ?>"
                                         style="height: 300px; object-fit: cover;">
                                    
                                    <!-- Status badge -->
                                    <span class="badge <?= $history['manga_status'] === 'Ongoing' ? 'bg-success' : 'bg-secondary' ?> position-absolute top-0 end-0 m-2">
                                        <?= $history['manga_status'] ?>
                                    </span>
                                    
                                    
                                    
                                    <!-- Delete button -->
                                    <button class="btn btn-danger btn-sm position-absolute" 
                                            style="top: 10px; left: 30px;"
                                            onclick="deleteHistory(<?= $history['id'] ?>)"
                                            title="Xóa khỏi lịch sử">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                                
                                <div class="card-body d-flex flex-column">
                                    <h6 class="card-title">
                                        <a href="<?= base_url('manga/' . $history['manga_slug']) ?>" 
                                           class="text-decoration-none text-dark">
                                            <?= esc($history['manga_title']) ?>
                                        </a>
                                    </h6>
                                    
                                    <!-- Chapter info -->
                                    <div class="mb-2">
                                        <small class="text-primary">
                                            <i class="bi bi-bookmark-fill me-1"></i>
                                            <strong>Chapter <?= $history['chapter_number'] ?></strong>
                                            <?php if ($history['chapter_title']): ?>
                                                <br><span class="text-muted"><?= esc($history['chapter_title']) ?></span>
                                            <?php endif; ?>
                                        </small>
                                    </div>
                                    
                                    <div class="mt-auto">
                                        <small class="text-muted">
                                            <i class="bi bi-clock me-1"></i>
                                            Đọc lần cuối: <?= date('d/m/Y H:i', strtotime($history['last_read_at'])) ?>
                                        </small>
                                    </div>
                                </div>
                                
                                <div class="card-footer bg-transparent">
                                    <div class="d-grid gap-2">
                                        <a href="<?= base_url('manga/' . $history['manga_slug'] . '/chapter/' . $history['chapter_number']) ?>" 
                                           class="btn btn-primary btn-sm">
                                            <i class="bi bi-play-fill me-1"></i> 
                                            Đọc tiếp Chapter <?= $history['chapter_number'] ?>
                                        </a>
                                        <a href="<?= base_url('manga/' . $history['manga_slug']) ?>" 
                                           class="btn btn-outline-secondary btn-sm"> Xem chi tiết truyện</a>
                                    </div>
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
    
    // Global functions
    window.deleteHistory = function(historyId) {
        if (confirm('Bạn có chắc chắn muốn xóa truyện này khỏi lịch sử?')) {
            fetch(baseUrl + 'user/reading-history/' + historyId, {
                method: 'DELETE',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    [csrfName]: csrfToken
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Remove card with animation
                    const card = document.querySelector(`[data-history-id="${historyId}"]`).closest('.col-lg-3, .col-md-4, .col-sm-6');
                    card.style.transition = 'opacity 0.3s ease';
                    card.style.opacity = '0';
                    
                    setTimeout(() => {
                        card.remove();
                        
                        // Check if no more histories
                        if (document.querySelectorAll('.reading-history-card').length === 0) {
                            location.reload();
                        }
                    }, 300);
                    
                    showNotification(data.message, 'success');
                } else {
                    showNotification(data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Có lỗi xảy ra, vui lòng thử lại', 'error');
            });
        }
    };
    
    window.clearAllHistory = function() {
        if (confirm('Bạn có chắc chắn muốn xóa TOÀN BỘ lịch sử đọc?\n\nHành động này không thể hoàn tác!')) {
            const formData = new FormData();
            formData.append(csrfName, csrfToken);
            
            fetch(baseUrl + 'user/reading-history/clear-all', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification(data.message, 'success');
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                } else {
                    showNotification(data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Có lỗi xảy ra, vui lòng thử lại', 'error');
            });
        }
    };
    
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

<?php

// Helper function for time ago (tiếp)
if (!function_exists('timeAgo')) {
    function timeAgo($datetime) {
        $time = time() - strtotime($datetime);
        
        if ($time < 60) return 'Vừa xong';
        if ($time < 3600) return floor($time/60) . ' phút trước';
        if ($time < 86400) return floor($time/3600) . ' giờ trước';
        if ($time < 2592000) return floor($time/86400) . ' ngày trước';
        if ($time < 31536000) return floor($time/2592000) . ' tháng trước';
        return floor($time/31536000) . ' năm trước';
    }
}
?>
