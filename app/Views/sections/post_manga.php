<?php $displayedManga = []; ?>

<?php if (!empty($posts)): ?>
    <?php foreach ($posts as $post): ?>
        <section id="<?= $post['id'] ?>" class="manga-section">
            <div class="section-header">
                <h2 class="section-title"><?= $post["title"] ?></h2>
            </div>

            <?php if (isset($post["buttons"]) && !empty($post["buttons"])): ?>
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-5 g-4">
                    <?php foreach ($post["buttons"] as $manga): ?>

                        <?php
                        if (isset($manualGenres[$manga['title']])) {
                            $manga['genres'] = array_map(fn($name) => ['name' => $name], $manualGenres[$manga['title']]);
                        }
                        ?>

                        <?php if (!in_array($manga['id'], $displayedManga)): ?>
                            <?php $displayedManga[] = $manga['id']; ?>
                            <div class="col">
                                <div class="manga-card" data-genres="<?= isset($manga['genres']) ? implode(',', array_map(fn($g) => $g['name'], $manga['genres'])) : '' ?>">
                                    <div class="card-img-wrapper image-hover-container">
                                        <?php if ($manga['cover_image']): ?>
                                            <img src="<?= base_url($manga['cover_image']) ?>" alt="<?= esc($manga['title']) ?>">
                                            <a href="<?= base_url('manga/' . $manga['slug']) ?>" class="btn-read hover-show">Đọc ngay</a>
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
                                    </div>

                                    <div class="card-content">
                                        <div class="title-row">
                                            <h5 class="manga-title" title="<?= esc($manga['title']) ?>">
                                                <?= esc($manga['title']) ?>
                                            </h5>
                                            <div class="status-badge <?= $statusClasses[$status] ?>">
                                                <i class="bi bi-circle-fill"></i>
                                                <?= $statusLabels[$status] ?>
                                            </div>
                                        </div>

                                        <?php if (!empty($manga['author'])): ?>
                                            <div class="manga-author">
                                                <i class="bi bi-person"></i>
                                                <?= esc($manga['author']) ?>
                                            </div>
                                        <?php endif; ?>

                                        <?php if (!empty($manga['genres'])): ?>
                                            <div class="manga-genres">
                                                <?php foreach ($manga['genres'] as $genre): ?>
                                                    <span class="genre-tag">
                                                        <?= esc($genre['name']) ?>
                                                    </span>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <p>Chưa có manga nào trong mục này.</p>
                </div>
            <?php endif; ?>
        </section>
    <?php endforeach; ?>
<?php endif; ?>

<!-- Pagination -->
<?php if (isset($pager) && $pager['totalPages'] > 1): ?>
    <div class="pagination">
        <?php for ($i = 1; $i <= $pager['totalPages']; $i++): ?>
            <a href="?page=<?= $i ?>" class="<?= $pager['current'] == $i ? 'active' : '' ?>">
                <?= $i ?>
            </a>
        <?php endfor; ?>
    </div>
<?php endif; ?>


