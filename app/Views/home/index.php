<?= $this->extend('templates/main_ads') ?>

<?= $this->section('title') ?>
Manga7
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<main>
    <?= $this->include('sections/carousel') ?>
    <div class="container">
        <?= $this->include('sections/navbar2') ?>
        <?= $this->include('sections/post_manga') ?>
    </div>
</main>
<?= $this->include('sections/about_us') ?>
<?= $this->endSection() ?>
