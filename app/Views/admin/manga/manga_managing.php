<?= $this->extend('templates/main') ?>

<?= $this->section('content') ?>
<div class="container mt-4">
    <h2>Quản lý Manga</h2>
    
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Ảnh bìa</th>
                    <th>Tiêu đề</th>
                    <th>Thể loại</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($mangas as $manga): ?>
                    <tr>
                        <td>
                            <img src="<?= base_url($manga['cover_image']) ?>" 
                                 alt="<?= $manga['title'] ?>" 
                                 style="height: 50px;">
                        </td>
                        <td><?= $manga['title'] ?></td>
                        <td>
                            <?php foreach ($manga['genres'] as $genre): ?>
                                <span class="badge bg-secondary"><?= $genre['name'] ?></span>
                            <?php endforeach; ?>
                        </td>
                        <td>
                            <div class="btn-group">
                                <a href="<?= base_url('manga/edit/' . $manga['slug']) ?>" 
                                   class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i> Sửa
                                </a>
                                <button type="button" 
                                        class="btn btn-danger btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteMangaModal"
                                        data-manga-id="<?= $manga['id'] ?>"
                                        data-manga-title="<?= $manga['title'] ?>">
                                    <i class="bi bi-trash"></i> Xóa
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->include('manga/delete_modal') ?>
<?= $this->endSection() ?>