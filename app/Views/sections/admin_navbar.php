
<?php helper('auth'); ?>
<nav class="navbar navbar-expand-lg bg-body-tertiary" id="admin-navbar">
    <div class="container-fluid">
        <span class="navbar-brand">
            <i class="bi bi-gear text-primary"></i> Admin Panel
        </span>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="adminNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <?php if (hasAdminAccess()): ?>
                    <!-- Quản lý Manga -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-book"></i> Manga
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="<?= base_url('admin/manga/list') ?>" class="dropdown-item">
                                <i class="bi bi-list"></i> Danh sách
                            </a></li>
                            <li><a href="<?= base_url('admin/manga/create') ?>" class="dropdown-item">
                                <i class="bi bi-plus-circle"></i> Thêm mới
                            </a></li>
                        </ul>
                    </li>

                    <!-- Quản lý thể loại -->
                    <li class="nav-item">
                        <a href="<?= base_url('admin/genre') ?>" class="nav-link">
                            <i class="bi bi-tags"></i> Thể loại
                        </a>
                    </li>

                    <!-- Quản lý User -->
                    <li class="nav-item">
                        <a href="<?= base_url('admin/users') ?>" class="nav-link">
                            <i class="bi bi-people"></i> Users
                        </a>
                    </li>

                    <!-- Quản lý quảng cáo -->
                    <li class="nav-item">
                        <a href="<?= base_url('admin/ads') ?>" class="nav-link">
                            <i class="bi bi-megaphone"></i> Quảng cáo
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
