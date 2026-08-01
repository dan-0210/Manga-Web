<?= $this->extend('templates/main') ?>

<?= $this->section('title') ?>
Truyện thể loại: <?= esc($genre['name']) ?>
<?= $this->endSection() ?>
<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('css/details/search-by-genre.css') ?>">
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="container mt-4">
    <section class="manga-section">
        <div class="section-header">
            <h2 class="section-title">
                Truyện thể loại: <?= esc($genre['name']) ?>
            </h2>
            <?php if (!empty($mangas)): ?>
                <div class="section-meta">
                    <span class="manga-count">                        
                        <?= count($mangas) ?> truyện
                    </span>
                </div>
            <?php endif; ?>
        </div>
        <?php if (empty($mangas)): ?>
            <div class="empty-state">
                <div class="empty-state-content">
                    <div class="empty-state-icon">
                        <i class="bi bi-journal-x"></i>
                    </div>
                    <div class="empty-state-text">
                        <h3>Không có truyện nào</h3>
                        <p class="empty-state-description">
                            Thể loại <strong>"<?= esc($genre['name']) ?>"</strong> hiện chưa có truyện nào. 
                            <br>Hãy khám phá các thể loại khác hoặc quay lại trang chủ.
                        </p>
                    </div>
                    <div class="empty-state-actions">
                        <a href="<?= base_url() ?>" class="btn btn-primary btn-lg">
                            <i class="bi bi-house-door me-2"></i>
                            Về trang chủ
                        </a>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-5 g-4">
                <?php foreach ($mangas as $manga): ?>
                    <div class="col">
                        <div class="manga-card" data-genres="<?= isset($manga['genres']) ? implode(',', array_map(fn($g) => $g['name'], $manga['genres'])) : $genre['name'] ?>">
                            <div class="card-img-wrapper">
                                <?php if ($manga['cover_image']): ?>
                                    <img src="<?= base_url($manga['cover_image']) ?>" 
                                         alt="<?= esc($manga['title']) ?>"
                                         loading="lazy"
                                         onerror="this.onerror=null; this.src='<?= base_url('images/no-image.png') ?>';">
                                <?php else: ?>
                                    <div class="no-image">
                                        <i class="bi bi-image"></i>
                                    </div>
                                <?php endif; ?>

                                <?php
                                $statusClasses = [
                                    'ongoing' => 'status-ongoing',
                                    'completed' => 'status-completed',
                                    'hiatus' => 'status-hiatus'
                                ];
                                $statusLabels = [
                                    'ongoing' => 'Đang tiến hành',
                                    'completed' => 'Hoàn thành',
                                    'hiatus' => 'Tạm ngừng'
                                ];
                                $status = $manga['status'] ?? 'ongoing';
                                ?>
                                <div class="status-badge <?= $statusClasses[$status] ?>">
                                    <i class="bi bi-circle-fill"></i>
                                    <?= $statusLabels[$status] ?>
                                </div>

                                <!-- Rating badge if available -->
                                <?php if (!empty($manga['rating'])): ?>
                                    <div class="rating-badge">
                                        <i class="bi bi-star-fill"></i>
                                        <?= number_format($manga['rating'], 1) ?>
                                    </div>
                                <?php endif; ?>

                                <!-- New/Hot badge -->
                                <?php if (isset($manga['created_at']) && strtotime($manga['created_at']) > strtotime('-7 days')): ?>
                                    <div class="new-badge">
                                        <i class="bi bi-lightning-fill"></i>
                                        Mới
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="card-content">
                                <div class="title-row">
                                    <h5 class="manga-title" title="<?= esc($manga['title']) ?>">
                                        <?= esc($manga['title']) ?>
                                    </h5>
                                </div>

                                <?php if (!empty($manga['author'])): ?>
                                    <div class="manga-author">
                                        <i class="bi bi-person"></i>
                                        <?= esc($manga['author']) ?>
                                    </div>
                                <?php endif; ?>

                                <!-- Views count if available -->
                                <?php if (!empty($manga['views'])): ?>
                                    <div class="manga-views">
                                        <i class="bi bi-eye"></i>
                                        <?= number_format($manga['views']) ?> lượt xem
                                    </div>
                                <?php endif; ?>

                                <!-- Genres -->
                                <?php if (!empty($manga['genres'])): ?>
                                    <div class="manga-genres">
                                        <?php foreach ($manga['genres'] as $genreItem): ?>
                                            <span class="genre-tag">
                                                <?= esc($genreItem['name']) ?>
                                            </span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="manga-genres">
                                        <span class="genre-tag">
                                            <?= esc($genre['name']) ?>
                                        </span>
                                    </div>
                                <?php endif; ?>

                                <!-- Chapter count if available -->
                                <?php if (!empty($manga['chapter_count'])): ?>
                                    <div class="manga-chapters">
                                        <i class="bi bi-journal-text"></i>
                                        <?= $manga['chapter_count'] ?> chapter
                                    </div>
                                <?php endif; ?>

                                <div class="manga-actions">
                                    <a href="<?= base_url('manga/' . $manga['slug']) ?>" class="btn-read">
                                        <i class="bi bi-book-open me-1"></i>
                                        Đọc ngay
                                    </a>
                            
                                    <!-- Admin edit button -->
                                    <?php if (session()->get('isAdmin')): ?>
                                        <a href="<?= base_url('admin/manga/edit/' . $manga['slug']) ?>" 
                                           class="btn-edit" 
                                           title="Sửa">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination if needed -->
            <?php if (isset($pager)): ?>
                <div class="pagination-wrapper mt-5">
                    <?= $pager->links() ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </section>
</div>

<!-- Loading overlay -->
<div class="loading-overlay" id="loadingOverlay" style="display: none;">
    <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Đang tải...</span>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Bookmark functionality
    const bookmarkButtons = document.querySelectorAll('.btn-bookmark');
    bookmarkButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const mangaId = this.dataset.mangaId;
            
            // Add bookmark logic here
            fetch(`<?= base_url('api/bookmark') ?>`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    manga_id: mangaId,
                    <?= csrf_token() ?>: '<?= csrf_hash() ?>'
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    this.classList.toggle('bookmarked');
                    const icon = this.querySelector('i');
                    icon.className = this.classList.contains('bookmarked') ? 
                        'bi bi-heart-fill' : 'bi bi-heart';
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        });
    });

    // Lazy loading for images
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });

        document.querySelectorAll('img[data-src]').forEach(img => {
            imageObserver.observe(img);
        });
    }

    // Smooth scroll for back to top
    const backToTopBtn = document.getElementById('backToTop');
    if (backToTopBtn) {
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                backToTopBtn.style.display = 'block';
            } else {
                backToTopBtn.style.display = 'none';
            }
        });

        backToTopBtn.addEventListener('click', (e) => {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }
});
</script>
<?= $this->endSection() ?>