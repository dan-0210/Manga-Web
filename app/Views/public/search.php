<?= $this->extend('templates/main') ?>

<?= $this->section('title') ?>
Tìm kiếm: <?= esc($query) ?> - Manga7
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('css/details/search.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="search-page">
    <div class="container-fluid px-4 py-4">
        <!-- Search Header -->
        <div class="search-header">
            <div class="search-info">
                <h1 class="search-title">
                    <i class="fas fa-search me-2"></i>
                    Kết quả tìm kiếm
                </h1>
                <p class="search-query">
                    Từ khóa: <span class="fw-bold text-primary">"<?= esc($query) ?>"</span>
                    <?php if (!empty($results)): ?>
                        <span class="text-muted ms-2">(<?= count($results) ?> kết quả)</span>
                    <?php endif; ?>
                </p>
            </div>
        </div>

        <!-- Search Results -->
        <?php if (empty($results)): ?>
            <div class="empty-state">
                <div class="empty-content">
                    <div class="empty-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <h3 class="empty-title">Không tìm thấy kết quả</h3>
                    <p class="empty-description">
                        Không tìm thấy manga nào phù hợp với từ khóa "<strong><?= esc($query) ?></strong>".
                    </p>
                    <div class="empty-suggestions">
                        <h5>Gợi ý:</h5>
                        <ul>
                            <li>Kiểm tra lại chính tả</li>
                            <li>Thử sử dụng từ khóa khác</li>
                            <li>Sử dụng từ khóa ngắn gọn hơn</li>
                        </ul>
                    </div>
                    <a href="<?= base_url('/') ?>" class="btn btn-primary mt-3">
                        <i class="fas fa-home me-2"></i>Về trang chủ
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="search-results">
                <div class="row g-4">
                    <?php foreach ($results as $manga): ?>
                        <div class="col-6 col-md-4 col-lg-3 col-xl-2">
                            <div class="manga-card h-100">
                                <!-- Cover Image -->
                                <div class="card-image-container">
                                    <?php if (!empty($manga['cover_image'])): ?>
                                        <img src="<?= base_url($manga['cover_image']) ?>" 
                                             alt="<?= esc($manga['title']) ?>"
                                             class="card-image"
                                             loading="lazy">
                                    <?php else: ?>
                                        <div class="card-image-placeholder">
                                            <i class="fas fa-book-open"></i>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <!-- Status Badge -->
                                    <?php
                                    $statusClasses = [
                                        'ongoing' => 'status-ongoing',
                                        'completed' => 'status-completed',
                                        'hiatus' => 'status-hiatus',
                                        'dropped' => 'status-dropped'
                                    ];
                                    $statusLabels = [
                                        'ongoing' => 'Đang cập nhật',
                                        'completed' => 'Hoàn thành',
                                        'hiatus' => 'Tạm dừng',
                                        'dropped' => 'Đã dừng'
                                    ];
                                    $status = $manga['status'] ?? 'ongoing';
                                    ?>
                                    <div id="status-badge-search" class="status-badge <?= $statusClasses[$status] ?? 'status-ongoing' ?>">
                                        <?= $statusLabels[$status] ?? 'Đang cập nhật' ?>
                                    </div>

                                    <!-- Rating Badge -->
                                    <?php if (!empty($manga['rating'])): ?>
                                        <div class="rating-badge">
                                            <i class="fas fa-star"></i>
                                            <span><?= number_format($manga['rating'], 1) ?></span>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Quick Actions -->
                                    <div class="card-overlay">
                                        <div class="overlay-actions">
                                            <a href="<?= base_url('manga/' . $manga['slug']) ?>" 
                                               class="btn btn-primary" id="read-now-insearch">Đọc ngay
                                            </a>
                                            <?php if (session()->get('logged_in')): ?>
                                                <button class="btn btn-outline-light btn-sm" 
                                                        onclick="toggleBookmark(<?= $manga['id'] ?>)">
                                                    <i class="fas fa-bookmark"></i>
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- Card Content -->
                                <div class="card-content">
                                    <h5 class="manga-title" title="<?= esc($manga['title']) ?>">
                                        <a href="<?= base_url('manga/' . $manga['slug']) ?>">
                                            <?= esc($manga['title']) ?>
                                        </a>
                                    </h5>

                                    <?php if (!empty($manga['author'])): ?>
                                        <div class="manga-meta">
                                            <i class="fas fa-user-edit"></i>
                                            <span><?= esc($manga['author']) ?></span>
                                        </div>
                                    <?php endif; ?>

                                    <?php if (!empty($manga['year'])): ?>
                                        <div class="manga-meta">
                                            <i class="fas fa-calendar-alt"></i>
                                            <span><?= esc($manga['year']) ?></span>
                                        </div>
                                    <?php endif; ?>

                                    <?php if (!empty($manga['genres'])): ?>
                                        <div class="manga-genres">
                                            <?php 
                                            $displayGenres = array_slice($manga['genres'], 0, 3);
                                            foreach ($displayGenres as $index => $genre): 
                                            ?>
                                                <span class="genre-tag">
                                                    <?= esc($genre['name']) ?>
                                                </span>
                                            <?php endforeach; ?>
                                            
                                            <?php if (count($manga['genres']) > 3): ?>
                                                <span class="genre-tag genre-more" 
                                                      title="<?= implode(', ', array_column(array_slice($manga['genres'], 3), 'name')) ?>">
                                                    +<?= count($manga['genres']) - 3 ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Lazy loading for images
    const images = document.querySelectorAll('img[loading="lazy"]');
    const imageObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.src;
                img.classList.remove('lazy');
                imageObserver.unobserve(img);
            }
        });
    });

    images.forEach(img => imageObserver.observe(img));

    // Card hover effects
    const cards = document.querySelectorAll('.manga-card');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
});

// Bookmark functionality
<?php if (session()->get('logged_in')): ?>
function toggleBookmark(mangaId) {
    fetch(`<?= base_url('api/bookmark/toggle') ?>/${mangaId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update bookmark button state
            const btn = event.target.closest('button');
            const icon = btn.querySelector('i');
            if (data.bookmarked) {
                icon.className = 'fas fa-bookmark';
                btn.classList.add('bookmarked');
            } else {
                icon.className = 'far fa-bookmark';
                btn.classList.remove('bookmarked');
            }
        }
    })
    .catch(error => console.error('Error:', error));
}
<?php endif; ?>
</script>
<?= $this->endSection() ?>