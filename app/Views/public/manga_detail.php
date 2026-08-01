<?= $this->extend('templates/main') ?>

<?= $this->section('title') ?>
<?= esc($manga['title']) ?> - Manga7
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container mt-4">
    <!-- Manga Detail Card -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="row g-0">
            <!-- Manga Cover Column -->
            <div class="col-md-4 col-lg-3">
                <div class="p-3">
                    <img src="<?= base_url($manga['cover_image']) ?>" 
                         class="img-fluid rounded shadow" 
                         alt="<?= esc($manga['title']) ?>"
                         id="manga-cover-image"
                         style="width: 100%; height: auto; max-height: 400px; object-fit: cover;">
                    
                    <!-- Manga Stats -->
                    <div class="mt-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted">Trạng thái:</span>
                            <span class="badge <?= ($manga['status'] ?? '') === 'Ongoing' ? 'bg-success' : 'bg-secondary' ?>">
                                <?= esc($manga['status'] ?? 'Unknown') ?>
                            </span>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted">Tác giả:</span>
                            <span class="fw-medium"><?= esc($manga['author'] ?? 'Unknown') ?></span>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted">Lượt xem:</span>
                            <span class="badge bg-info">
                                <?= number_format($manga['views'] ?? 0) ?>
                            </span>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted">Theo dõi:</span>
                            <span class="badge bg-warning" id="subscriber-count">
                                <?= number_format($subscriberCount ?? 0) ?>
                            </span>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted">Ngày tạo:</span>
                            <span class="text-sm"><?= date('d/m/Y', strtotime($manga['created_at'] ?? 'now')) ?></span>
                        </div>
                        
                        <?php if (!empty($manga['genres'])): ?>
                        <div class="mt-3">
                            <span class="text-muted d-block mb-2">Thể loại:</span>
                            <div class="d-flex flex-wrap gap-1">
                                <?php foreach ($manga['genres'] as $genre): ?>
                                    <a href="<?= base_url('manga/genre/' . $genre['slug']) ?>" 
                                       class="badge bg-secondary text-decoration-none">
                                        <?= esc($genre['name']) ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Manga Details Column -->
            <div class="col-md-8 col-lg-9">
                <div class="card-body">
                    <!-- Title -->
                    <h1 class="card-title h2 mb-3 text-primary" id="manga-title">
                        <?= esc($manga['title']) ?>
                    </h1>
                    
                    <!-- Alternative Title -->
                    <?php if (!empty($manga['alternative_title'])): ?>
                    <h6 class="text-muted mb-3">
                        <i class="fas fa-tag me-1"></i>
                        <?= esc($manga['alternative_title']) ?>
                    </h6>
                    <?php endif; ?>
                    
                    <!-- Description -->
                    <div class="mb-4">
                        <h5 class="mb-3"> Nội dung </h5>
                        <div class="card bg">
                            <div class="card-body">
                                <p class="card-text mb-0" id="manga-description">
                                    <?= nl2br(esc($manga['description'] ?? 'Chưa có mô tả.')) ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <!-- Subscribe Button -->
                        <?php if(session()->get('logged_in')): ?>
                            <button class="btn <?= ($isSubscribed ?? false) ? 'btn-danger' : 'btn-primary' ?> subscribe-btn" 
                                    data-manga-id="<?= $manga['id'] ?>"
                                    data-subscribed="<?= ($isSubscribed ?? false) ? 'true' : 'false' ?>">
                                <i class="fas <?= ($isSubscribed ?? false) ? 'fa-heart-broken' : 'fa-heart' ?> me-1"></i> 
                                <span class="btn-text"><?= ($isSubscribed ?? false) ? 'Hủy theo dõi' : 'Theo dõi' ?></span>
                            </button>
                        <?php else: ?>
                            <a href="<?= base_url('auth/login') ?>" class="btn btn-primary">
                                <i class="fas fa-heart me-1"></i> Theo dõi
                            </a>
                        <?php endif; ?>
                        
                        <!-- Share Button -->
                        <button class="btn btn-outline-primary" 
                                data-bs-toggle="modal" 
                                data-bs-target="#shareModal">
                            <i class="fas fa-share-alt me-1"></i> Chia sẻ
                        </button>
                        
                        <!-- Read First Chapter Button -->
                        <?php if (!empty($chapters)): ?>
                            <a href="<?= base_url('manga/' . $manga['slug'] . '/chapter/' . $chapters[count($chapters) - 1]['chapter_number']) ?>" 
                               class="btn btn-success">
                                <i class="fas fa-play me-1"></i> Đọc từ đầu
                            </a>
                            
                            <!-- Read Latest Chapter Button -->
                            <a href="<?= base_url('manga/' . $manga['slug'] . '/chapter/' . $chapters[0]['chapter_number']) ?>" 
                               class="btn btn-warning">
                                <i class="fas fa-forward me-1"></i> Đọc mới nhất
                            </a>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Chapter List -->
                    <div class="chapter-list">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h3 class="h4 mb-0">
                                <i class="fas fa-list me-2"></i>Danh sách Chapter
                                <?php if (!empty($chapters)): ?>
                                    <span class="badge bg-primary ms-2"><?= count($chapters) ?> chapter</span>
                                <?php endif; ?>
                            </h3>
                            
                            <?php if (!empty($chapters)): ?>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" 
                                        type="button" id="sortDropdown"
                                        data-bs-toggle="dropdown">
                                    <i class="fas fa-sort me-1"></i> Sắp xếp
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item sort-chapters" href="#" data-sort="desc">
                                        <i class="fas fa-arrow-down me-2"></i>Mới nhất
                                    </a></li>
                                    <li><a class="dropdown-item sort-chapters" href="#" data-sort="asc">
                                        <i class="fas fa-arrow-up me-2"></i>Cũ nhất
                                    </a></li>
                                </ul>
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Chapter Items -->
                        <div class="chapter-items">
                            <?php if (!empty($chapters)): ?>
                                <div class="list-group">
                                    <?php foreach ($chapters as $index => $chapter): ?>
                                        <a href="<?= base_url('manga/' . $manga['slug'] . '/chapter/' . $chapter['chapter_number']) ?>" 
                                           class="list-group-item list-group-item-action d-flex justify-content-between align-items-center chapter-item">
                                            <div class="d-flex align-items-center">
                                                <span class="chapter-badge badge bg-primary me-3">
                                                    <?= $chapter['chapter_number'] ?>
                                                </span>
                                                <div>
                                                    <div class="chapter-title fw-medium">
                                                        Chapter <?= $chapter['chapter_number'] ?>
                                                        <?php if (!empty($chapter['title'])): ?>
                                                            <span class="text-muted">- <?= esc($chapter['title']) ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <small class="text-muted">
                                                        <i class="far fa-clock me-1"></i>
                                                        <?= date('d/m/Y H:i', strtotime($chapter['created_at'])) ?>
                                                    </small>
                                                </div>
                                            </div>
                                            
                                            <div class="d-flex align-items-center">
                                                <?php if ($index === 0): ?>
                                                    <span class="badge bg-success me-2">
                                                        <i class="fas fa-star me-1"></i>Mới
                                                    </span>
                                                <?php endif; ?>
                                                
                                                <span class="badge bg-secondary">
                                                    <i class="far fa-eye me-1"></i>
                                                    <?= number_format($chapter['views'] ?? 0) ?>
                                                </span>
                                            </div>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-info text-center">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>Chưa có chapter nào được đăng</strong>
                                    <br>
                                    <small class="text-muted">Hãy theo dõi để được thông báo khi có chapter mới!</small>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Share Modal -->
<div class="modal fade" id="shareModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-share-alt me-2"></i>Chia sẻ truyện
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <!-- Manga Preview -->
                <div class="d-flex mb-4 p-3 bg-light rounded">
                    <img src="<?= base_url($manga['cover_image']) ?>" 
                         alt="<?= esc($manga['title']) ?>" 
                         class="rounded me-3" 
                         style="width: 60px; height: 80px; object-fit: cover;">
                    <div class="flex-grow-1">
                        <h6 class="mb-1"><?= esc($manga['title']) ?></h6>
                        <small class="text-muted">Đọc miễn phí tại Manga7</small>
                    </div>
                </div>
                
                <!-- Copy Link -->
                <div class="mb-4">
                    <label class="form-label fw-medium">
                        <i class="fas fa-link me-1"></i>Link truyện:
                    </label>
                    <div class="input-group">
                        <input type="text" 
                               class="form-control" 
                               id="share-url-input" 
                               value="<?= current_url() ?>" 
                               readonly>
                        <button class="btn btn-outline-primary" type="button" id="copy-link-btn">
                            <i class="fas fa-copy me-1"></i>Copy
                        </button>
                    </div>
                </div>
                
                <!-- Social Share Buttons -->
                <div class="text-center">
                    <h6 class="mb-3">Chia sẻ qua mạng xã hội:</h6>
                    <div class="row g-2">
                        <div class="col-6">
                            <button class="btn btn-primary w-100 share-social-btn" data-platform="facebook">
                                <i class="fab fa-facebook-f me-2"></i>Facebook
                            </button>
                        </div>
                        <div class="col-6">
                            <button class="btn btn-info w-100 share-social-btn" data-platform="zalo">
                                <i class="fas fa-comment me-2"></i>Zalo
                            </button>
                        </div>
                        <div class="col-6">
                            <button class="btn btn-dark w-100 share-social-btn" data-platform="twitter">
                                <i class="fab fa-twitter me-2"></i>Twitter
                            </button>
                        </div>
                        <div class="col-6">
                            <button class="btn btn-primary w-100 share-social-btn" data-platform="telegram">
                                <i class="fab fa-telegram-plane me-2"></i>Telegram
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Đóng
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
.chapter-item {
    transition: all 0.3s ease;
    border-left: 3px solid transparent;
}

.chapter-item:hover {
    background-color: #f8f9fa;
    border-left-color: #0d6efd;
    transform: translateX(5px);
}

.chapter-badge {
    min-width: 50px;
    font-weight: bold;
}

.manga-stats .stat-item {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 10px;
    padding: 15px;
    text-align: center;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

#manga-cover-image {
    transition: transform 0.3s ease;
}

#manga-cover-image:hover {
    transform: scale(1.05);
}

.share-social-btn {
    transition: all 0.3s ease;
}

.share-social-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

.badge {
    font-size: 0.75em;
}

.list-group-item {
    border: 1px solid #dee2e6;
    margin-bottom: 2px;
    border-radius: 5px !important;
}

.alert {
    border: none;
    border-radius: 10px;
}
</style>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// Initialize variables
const mangaId = <?= json_encode($manga['id']) ?>;
const isLoggedIn = <?= json_encode(session()->get('logged_in') ?? false) ?>;
const baseUrl = '<?= base_url() ?>';
const csrfToken = '<?= csrf_hash() ?>';
const csrfName = '<?= csrf_token() ?>';

// Share data
const shareData = {
    title: <?= json_encode($manga['title']) ?>,
    url: <?= json_encode(current_url()) ?>,
    description: <?= json_encode($manga['description'] ?? '') ?>,
    image: <?= json_encode(base_url($manga['cover_image'])) ?>
};

document.addEventListener('DOMContentLoaded', function() {
    // Subscribe functionality
    const subscribeBtn = document.querySelector('.subscribe-btn');
    
    if (subscribeBtn && isLoggedIn) {
        subscribeBtn.addEventListener('click', function(e) {
            e.preventDefault();
            
            const mangaId = this.getAttribute('data-manga-id');
            const isSubscribed = this.getAttribute('data-subscribed') === 'true';
            const action = isSubscribed ? 'unsubscribe' : 'subscribe';
            
            this.disabled = true;
            const originalHtml = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Đang xử lý...';
            
            const formData = new FormData();
            formData.append('manga_id', mangaId);
            formData.append(csrfName, csrfToken);
            
            fetch(baseUrl + action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(response => {
                if (response.redirected) {
                    throw new Error('Session expired');
                }
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    const newIsSubscribed = data.action === 'subscribed';
                    this.setAttribute('data-subscribed', newIsSubscribed ? 'true' : 'false');
                    
                    if (newIsSubscribed) {
                        this.className = 'btn btn-danger subscribe-btn';
                        this.innerHTML = '<i class="fas fa-heart-broken me-1"></i> <span class="btn-text">Hủy theo dõi</span>';
                    } else {
                        this.className = 'btn btn-primary subscribe-btn';
                        this.innerHTML = '<i class="fas fa-heart me-1"></i> <span class="btn-text">Theo dõi</span>';
                    }
                    
                    // Update subscriber count
                    const subscriberCountElement = document.getElementById('subscriber-count');
                    if (subscriberCountElement && data.subscriberCount !== undefined) {
                        subscriberCountElement.textContent = new Intl.NumberFormat().format(data.subscriberCount);
                    }
                    
                    showNotification(data.message, 'success');
                } else {
                    showNotification(data.message || 'Có lỗi xảy ra', 'error');
                    if (data.redirect) {
                        setTimeout(() => window.location.href = data.redirect, 1500);
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                if (error.message === 'Session expired') {
                    showNotification('Phiên đăng nhập đã hết hạn', 'error');
                    setTimeout(() => window.location.href = baseUrl + 'auth/login', 2000);
                } else {
                    showNotification('Có lỗi xảy ra', 'error');
                }
                this.innerHTML = originalHtml;
            })
            .finally(() => {
                this.disabled = false;
            });
        });
    }
    
    // Chapter sorting
    const sortBtns = document.querySelectorAll('.sort-chapters');
    const chapterItems = document.querySelector('.chapter-items .list-group');
    
    if (sortBtns.length > 0 && chapterItems) {
        sortBtns.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const sortOrder = this.getAttribute('data-sort');
                const chapters = Array.from(chapterItems.querySelectorAll('.chapter-item'));
                
                chapters.sort((a, b) => {
                    const aNum = parseInt(a.querySelector('.chapter-badge').textContent);
                    const bNum = parseInt(b.querySelector('.chapter-badge').textContent);
                    
                    return sortOrder === 'asc' ? aNum - bNum : bNum - aNum;
                });
                
                // Clear and re-append sorted chapters
                chapterItems.innerHTML = '';
                chapters.forEach(chapter => chapterItems.appendChild(chapter));
                
                // Update dropdown text
                document.getElementById('sortDropdown').innerHTML = 
                    `<i class="fas fa-sort me-1"></i> ${sortOrder === 'asc' ? 'Cũ nhất' : 'Mới nhất'}`;
            });
        });
    }
    
    // Copy link functionality
    const copyBtn = document.getElementById('copy-link-btn');
    const urlInput = document.getElementById('share-url-input');
    
    if (copyBtn && urlInput) {
        copyBtn.addEventListener('click', function() {
            urlInput.select();
            urlInput.setSelectionRange(0, 99999);
            
            try {
                document.execCommand('copy');
                
                const originalHtml = this.innerHTML;
                this.innerHTML = '<i class="fas fa-check me-1"></i>Đã copy!';
                this.classList.replace('btn-outline-primary', 'btn-success');
                
                setTimeout(() => {
                    this.innerHTML = originalHtml;
                    this.classList.replace('btn-success', 'btn-outline-primary');
                }, 2000);
                
                showNotification('Đã sao chép link!', 'success');
            } catch (err) {
                showNotification('Không thể sao chép link', 'error');
            }
        });
    }
    
    // Social share buttons
    const socialBtns = document.querySelectorAll('.share-social-btn');
    
    socialBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const platform = this.getAttribute('data-platform');
            const url = encodeURIComponent(shareData.url);
            const title = encodeURIComponent(shareData.title);
            const description = encodeURIComponent(`Đọc "${shareData.title}" tại Manga7`);
            
            const shareUrls = {
                facebook: `https://www.facebook.com/sharer/sharer.php?u=${url}`,
                twitter: `https://twitter.com/intent/tweet?url=${url}&text=${title}`,
                zalo: `https://zalo.me/share?url=${url}`,
                telegram: `https://t.me/share/url?url=${url}&text=${description}`
            };
            
            const shareUrl = shareUrls[platform];
            if (shareUrl) {
                const originalHtml = this.innerHTML;
                this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Đang mở...';
                this.disabled = true;
                
                const shareWindow = window.open(shareUrl, 'share', 'width=600,height=400');
                
                setTimeout(() => {
                    this.innerHTML = originalHtml;
                    this.disabled = false;
                }, 2000);
                
                if (!shareWindow) {
                    showNotification('Popup bị chặn! Vui lòng cho phép popup.', 'error');
                }
            }
        });
    });
    
    // Notification function
    function showNotification(message, type) {
        // Remove existing notifications
        document.querySelectorAll('.notification-alert').forEach(el => el.remove());
        
        const notification = document.createElement('div');
        notification.className = `alert alert-${type === 'success' ? 'success' : type === 'error' ? 'danger' : 'info'} alert-dismissible fade show position-fixed notification-alert`;
        notification.style.cssText = 'top: 80px; right: 20px; z-index: 9999; min-width: 300px; max-width: 400px;';
        notification.innerHTML = `
            <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'} me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            if (notification && notification.parentNode) {
                try {
                    const alert = new bootstrap.Alert(notification);
                    alert.close();
                } catch (e) {
                    notification.remove();
                }
            }
        }, 4000);
    }
});
</script>
<?= $this->endSection() ?>