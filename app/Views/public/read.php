<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= esc($manga['title']) ?> Chapter <?= esc($chapter['chapter_number']) ?>">
    <title><?= esc($manga['title']) ?> - Chapter <?= esc($chapter['chapter_number']) ?></title>
    
    <!-- CSS -->
    <link rel="stylesheet" href="<?= base_url('css/bootstraps/bootstrap.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/details/chapter.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
  .fixed-chapter-nav {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 1000;
    background-color: white;
    padding: 10px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    display: none;
    transform: translateY(-30px);
  }
</style>

</head> 
<?= $this->extend('templates/main') ?>
<?= $this->section('title') ?>
<?= esc($manga['title']) ?> - Chapter <?= esc($chapter['chapter_number']) ?>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<body class="reader-mode-vertical">
        <!-- Thanh tiến trình đọc -->
    <div id="readingProgress" class="reading-progress-bar"></div>

    <main class="container mt-4">
        <!-- Điều hướng breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url() ?>">Trang chủ</a></li>
                <li class="breadcrumb-item">
                    <a href="<?= base_url('manga/' . $manga['slug']) ?>"><?= esc($manga['title']) ?></a>
                </li>
                <li class="breadcrumb-item active">Chapter <?= $chapter['chapter_number'] ?></li>
            </ol>
        </nav>

        <div class="manga-reader-container">
            <!-- Thông tin chapter -->
            <div class="chapter-header mb-4">
                <h1 class="text-center chapter-title">
                    <?= esc($manga['title']) ?> 
                    <span class="chapter-number">Chapter <?= $chapter['chapter_number'] ?></span>
                </h1>
                
                <?php if($chapter['title']): ?>
                    <h5 class="text-center text-muted"><?= esc($chapter['title']) ?></h5>
                <?php endif; ?>

                <!-- Điều hướng chapter -->
                <div class="chapter-controls mt-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <!-- Nút chapter trước -->
                        <div class="chapter-nav">
                            <?php if($prevChapter): ?>
                                <a href="<?= base_url("manga/{$manga['slug']}/chapter/{$prevChapter['chapter_number']}") ?>" 
                                   class="btn btn-outline-primary btn-prev-chapter"
                                   data-bs-toggle="tooltip"
                                   title="Chapter <?= $prevChapter['chapter_number'] ?>">
                                    <i class="fas fa-arrow-left me-2"></i>Chapter trước
                                </a>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Chọn chapter -->
                        <div class="chapter-selector">
                            <select class="form-select" id="chapterSelect">
                                <?php foreach($chapters as $c): ?>
                                    <option value="<?= $c['chapter_number'] ?>" 
                                            <?= $c['chapter_number'] == $chapter['chapter_number'] ? 'selected' : '' ?>>
                                        Chapter <?= $c['chapter_number'] ?>
                                        <?= $c['title'] ? "- {$c['title']}" : '' ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Nút chapter sau -->
                        <div class="chapter-nav">
                            <?php if($nextChapter): ?>
                                <a href="<?= base_url("manga/{$manga['slug']}/chapter/{$nextChapter['chapter_number']}") ?>" 
                                   class="btn btn-outline-primary btn-next-chapter"
                                   data-bs-toggle="tooltip"
                                   title="Chapter <?= $nextChapter['chapter_number'] ?>">
                                    Chapter sau<i class="fas fa-arrow-right ms-2"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Nội dung chapter -->
            <div class="chapter-content" id="chapterContent">
                <?php if (empty($images)): ?>
                    <div class="text-center py-5">
                        <div class="alert alert-warning">
                            Không có ảnh cho chapter này.
                        </div>
                    </div>
                <?php else: ?>
                    <?php foreach($images as $index => $image): ?>
                        <div class="page-container" id="page-<?= $index + 1 ?>">
                            <img src="<?= base_url($image['image_url']) ?>" 
                                class="manga-page" 
                                alt="<?= esc($manga['title']) ?> Chapter <?= $chapter['chapter_number'] ?> - Trang <?= $index + 1 ?>"
                                loading="lazy"
                                onerror="this.onerror=null; this.src='<?= base_url('images/image-not-found.png') ?>';">
                            <div class="page-number">Trang <?= $index + 1 ?></div>
                        </div>
                    <?php endforeach; ?>
                    <!-- Thông báo tự động chuyển chapter -->
                    <?php if($nextChapter): ?>
                        <div class="auto-next-notice text-center py-5" style="display: none;">
                            <p>Chuyển đến chapter tiếp theo sau <span id="autoNextCounter">5</span> giây</p>
                            <button class="btn btn-sm btn-secondary" id="cancelAutoNext">Hủy</button>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

            <!-- Giao diện bình luận -->
            <div class="comment-section mt-5">
                <h4>Bình luận</h4>
                <?php if(session()->get('logged_in')): ?>
                    <div class="mb-3">
                        <textarea id="comment-content" class="form-control" rows="3" placeholder="Nhập bình luận..."></textarea>
                        <button id="submit-comment" class="btn btn-primary mt-2">Gửi bình luận</button>
                    </div>
                <?php else: ?>
                    <p><a href="<?= base_url('auth/login?redirect=' . current_url()) ?>">Đăng nhập</a>để bình luận.</p>
                <?php endif; ?>
                <div id="comments-container"></div>
            </div>
            </div>
    </div>
</main>
<?= $this->endSection() ?>

    <!-- Modal cài đặt và phím tắt -->
    <?= $this->include('public/partials/settings_modal') ?>
    <?= $this->include('public/partials/keyboard_modal') ?>

        <!-- Biến JavaScript -->
        <script>
        const mangaId = <?= json_encode($manga['id']) ?>; // Gắn biến mangaId cho JS 
        const chapterId = <?= json_encode($chapter['id']) ?>;
        const isLoggedIn = <?= json_encode(session()->get('logged_in')) ?>;
        const baseUrl = '<?= base_url() ?>';
        const totalPages = <?= count($images) ?>;
        const hasNextChapter = <?= json_encode(!!$nextChapter) ?>;
        const hasPrevChapter = <?= json_encode(!!$prevChapter) ?>;
    </script>

    <!-- Script chuyển chapter khi chọn -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const chapterSelect = document.getElementById('chapterSelect');
            if (chapterSelect) {
                chapterSelect.addEventListener('change', function () {
                    const selectedChapter = this.value;
                    const slug = <?= json_encode($manga['slug']) ?>;
                    window.location.href = `${baseUrl}manga/${slug}/chapter/${selectedChapter}`;
                });
            }
        });
    </script>

    <!-- JavaScript -->
    <script src="<?= base_url('js/bootstraps/bootstrap.min.js') ?>"></script>
    <script src="<?= base_url('js/bootstraps/bootstrap.js') ?>"></script>
    <script src="<?= base_url('js/comment.js') ?>"></script>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const originalNav = document.querySelector('.chapter-controls');
    const fixedNav = originalNav.cloneNode(true);
    fixedNav.classList.add('fixed-chapter-nav');

    // Ensure same width and horizontal alignment
    function updateFixedNavStyle() {
      const rect = originalNav.getBoundingClientRect();
      fixedNav.style.width = rect.width + 'px';
      fixedNav.style.left = rect.left + 'px';
    }

    updateFixedNavStyle();
    window.addEventListener('resize', updateFixedNavStyle);

    document.body.appendChild(fixedNav);

    window.addEventListener('scroll', () => {
      const rect = originalNav.getBoundingClientRect();
      if (rect.bottom < 0) {
        updateFixedNavStyle();
        fixedNav.style.display = 'block';
      } else {
        fixedNav.style.display = 'none';
      }
    });
  });
</script>

</body>
</html>