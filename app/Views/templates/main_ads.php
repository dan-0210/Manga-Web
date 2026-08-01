<!DOCTYPE html>
<html lang="vi" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->renderSection('title') ?: 'Manga7' ?></title>
    <link rel="stylesheet" href="<?= base_url('css/bootstraps/bootstrap.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/details/main.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/details/navbar.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/details/post-manga.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/details/search.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/details/carousel.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/details/about-us.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/details/footer.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/details/side-bar.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    
    <script src="<?= base_url('js/bootstraps/bootstrap.min.js') ?>"></script>
    <script src="<?= base_url('js/home.js') ?>"></script>
    <script src="<?= base_url('js/script.js') ?>"></script>
    <script src="<?= base_url('js/bootstraps/bootstrap.js') ?>"></script>
    <script src="<?= base_url('js/details/theme.js') ?>"></script>
    <script src="<?= base_url('js/content-tracker.js') ?>"></script>
    
    <script>
        const baseUrl = '<?= base_url() ?>';
    </script>
    
    <?= $this->include('sections/background') ?>
    <?= $this->renderSection('styles') ?>
</head>

<body class="bg">
    <?= $this->include('templates/header') ?>
    
    <main>
        <div class="container-fluid" id="main-content">
            <div class="row">
                <div class="col-lg-2 col-md-3 d-none d-md-block sidebar-container">
                    <?= $this->include('sections/sidebar_left') ?>
                </div>
                <div class="col-lg-8 col-md-6 col-12">
                    <div class="main-content-wrapper">
                        <?= $this->renderSection('content') ?>
                    </div>
                </div>
                 <div class="col-lg-2 col-md-3 d-none d-md-block sidebar-container">
                    <?= $this->include('sections/sidebar_right') ?>
                </div>
            </div>
        </div>
    </main>
    <?= $this->include('templates/footer') ?>
    <?= $this->renderSection('modals') ?>
    <?= $this->renderSection('scripts') ?>
</body>
</html>