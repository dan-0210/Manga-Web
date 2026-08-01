<?= $this->extend('templates/admin') ?>

<?= $this->section('content') ?>
<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Thêm truyện mới</h2>
        </div>
        <div class="card-body">
            <form action="<?= base_url('admin/manga/save') ?>" method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="title" class="form-label">Tiêu đề</label>
                    <input type="text" class="form-control" id="title" name="title" 
                        value="<?= old('title') ?>" required>
                </div>

                <div class="mb-3">
                    <label for="author" class="form-label">Tác giả</label>
                    <input type="text" class="form-control" id="author" name="author" 
                        value="<?= old('author') ?>" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Mô tả</label>
                    <textarea class="form-control" id="description" name="description" 
                            rows="3" required><?= old('description') ?></textarea>
                </div>


                <div class="mb-3">
                    <label for="cover_image" class="form-label">Ảnh bìa</label>
                    <input type="file" class="form-control" id="cover_image" name="cover_image" required>
                    <div class="form-text">Chọn ảnh bìa cho manga (JPG, PNG)</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Thể loại</label>
                    <div class="row g-3">
                        <?php foreach ($genres as $genre): ?>
                            <div class="col-md-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" 
                                           name="genres[]" value="<?= $genre['id'] ?>" 
                                           id="genre<?= $genre['id'] ?>"
                                           <?= in_array($genre['id'], old('genres', [])) ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="genre<?= $genre['id'] ?>">
                                        <?= esc($genre['name']) ?>
                                    </label>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">Thêm Manga</button>
                    <a href="<?= base_url('admin/manga/list') ?>" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Hủy
                    </a>
                </div>
            </form>
        </div>
    </div>

    <?php if (session()->has('errors')): ?>
        <div class="alert alert-danger mt-3">
            <ul class="mb-0">
                <?php foreach (session('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>