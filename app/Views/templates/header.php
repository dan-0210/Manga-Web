<?php
helper('auth'); 
?>
<!DOCTYPE html>
<html lang="vi" data-bs-theme="light">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Manga7</title>
    <link rel="stylesheet" href="<?= base_url('css/bootstraps/bootstrap.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('css/details/header.css') ?>" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script>
        const theme = localStorage.getItem('theme') ||
            (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
        document.documentElement.setAttribute('data-bs-theme', theme);
    </script>

    <script>
        const favicon = document.createElement('link');
        favicon.rel = 'icon';
        favicon.type = 'image/png';
        favicon.href = '<?= base_url('images/favicon.png') ?>' + '?v=' + new Date().getTime();
        document.head.appendChild(favicon);
    </script>

    <!-- ✅ HEADER CSS -->
    <style>
        /* Search bar positioning */
        #search-bar {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            width: 400px;
        }

        /* Search bar styling */
        #search-bar .form-control {
            border-radius: 25px 0 0 25px;
            border: 2px solid #e9ecef;
            padding: 0.6rem 1rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        #search-bar .btn {
            background: #7bc0e7;
            color: black !important;
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
            border: transparent !important;
            border-radius: 0 25px 25px 0;
        }

        #search-bar .btn:hover {
            background: #4bdf9a;
            transform: translateY(-1px);
            color: white !important;
            border: transparent !important;
        }

        /* ✅ SỬA: Avatar styling cho header */
        .header-avatar,
        .header-avatar-default,
        .header-large-avatar,
        .header-large-avatar-default {
            transition: all 0.3s ease;
            flex-shrink: 0;
        }

        .header-avatar:hover,
        .header-large-avatar:hover {
            transform: scale(1.1);
        }

        #userDropdownBtn {
            min-width: auto;
            white-space: nowrap;
        }

        .header-avatar-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        /* ✅ SỬA: Đảm bảo avatar được hiển thị đúng */
        .header-avatar-wrapper .avatar-img {
            display: block !important;
        }

        .header-avatar-wrapper .avatar-default {
            display: none !important;
        }

        .header-avatar-wrapper.no-avatar .avatar-img {
            display: none !important;
        }

        .header-avatar-wrapper.no-avatar .avatar-default {
            display: flex !important;
        }

        /* Role badges */
        .badge {
            font-size: 0.75em;
            vertical-align: middle;
        }

        /* Dropdown styling */
        .dropdown-menu {
            border-radius: 8px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            border: 1px solid rgba(0, 0, 0, 0.1);
        }

        .dropdown-item {
            padding: 0.6rem 1rem;
            transition: all 0.3s ease;
            border-radius: 4px;
            margin: 2px 4px;
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
            transform: translateX(4px);
        }

        /* Animation cho avatar update */
        @keyframes avatarUpdate {
            0% { opacity: 0.7; transform: scale(0.95); }
            50% { opacity: 1; transform: scale(1.05); }
            100% { opacity: 1; transform: scale(1); }
        }

        .avatar-updating {
            animation: avatarUpdate 0.6s ease-in-out;
        }

        /* Responsive */
        @media (max-width: 768px) {
            #userDropdownBtn {
                padding: 0.5rem;
            }
            
            .header-avatar-wrapper img,
            .header-avatar-wrapper div {
                width: 28px !important;
                height: 28px !important;
            }

            #search-bar {
                position: relative;
                left: auto;
                transform: none;
                width: 100%;
                margin: 10px 0;
            }
        }

        /* Admin panel styling */
        .nav-link.fw-bold {
            font-weight: 600 !important;
            padding: 0.5rem 1rem !important;
        }

        .dropdown-header {
            font-weight: 600;
            color: #495057;
            background-color: #f8f9fa;
            border-radius: 4px;
            margin-bottom: 4px;
            padding: 0.5rem 1rem;
        }
    </style>
</head>

<body>
<header>
    <nav id="navbar-header" class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid" id="navbar-container">
            <!-- Logo -->
            <a class="navbar-brand" href="<?= base_url('/') ?>">
                <img src="<?= base_url('images/manga7-logo.png') ?>" alt="Manga7 Logo" height="70">
            </a>

            <!-- Mobile Toggle Button -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <!-- Left Side Menu -->
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <!-- Thể loại Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-body" href="#" role="button" data-bs-toggle="dropdown">Thể loại</a>
                        <ul class="dropdown-menu">
                            <?php foreach ($genres ?? [] as $genre): ?>
                                <li>
                                    <a class="dropdown-item" href="<?= base_url('manga/genre/' . $genre['slug']) ?>">
                                        <?= esc($genre['name']) ?>
                                    </a>
                                </li> 
                            <?php endforeach; ?>
                        </ul>
                    </li>
                    
                    <!-- Chức năng user (chỉ hiện khi đăng nhập) -->
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item">
                            <a class="nav-link text-body" href="<?= base_url('user/my-subscribes') ?>">
                                <i class="bi bi-heart-fill me-1"></i> Đã theo dõi
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link text-body" href="<?= base_url('user/reading-history') ?>">
                                <i class="bi bi-clock-history me-1"></i> Lịch sử đọc
                            </a>
                        </li>
                    <?php endif; ?>

                    <!-- MANAGER PANEL - Ưu tiên cao nhất -->
                    <?php if (isManager()): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-danger fw-bold" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-shield-fill me-1"></i> Manager Panel
                            </a>
                            <ul class="dropdown-menu">
                                <li><h6 class="dropdown-header">
                                    <span class="badge bg-danger">Manager</span> Quản lý toàn hệ thống
                                </h6></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="<?= base_url('manager/admin-management') ?>">
                                        <i class="bi bi-people-fill text-primary"></i> Quản lý Admin
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="<?= base_url('manager/roles') ?>">
                                        <i class="bi bi-shield-check text-warning"></i> Quản lý quyền
                                    </a>
                                </li>
                                
                                <li><hr class="dropdown-divider"></li>
                                
                                <!-- Access to all admin functions -->
                                <li>
                                    <a class="dropdown-item" href="<?= base_url('admin/manga/list') ?>">
                                        <i class="bi bi-book text-success"></i> Quản lý Manga
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="<?= base_url('admin/users') ?>">
                                        <i class="bi bi-person-gear text-secondary"></i> Quản lý User
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="<?= base_url('admin/ads') ?>">
                                        <i class="bi bi-badge-ad text-warning"></i> Quản lý Quảng cáo
                                    </a>
                                </li>
                            </ul>
                        </li>
                        
                    <!-- ADMIN PANELS - Phân quyền theo chức năng -->
                    <?php elseif (isAdmin()): ?>
                        <?php 
                        // Kiểm tra loại admin
                        $isContentAdmin = hasPermission('manage_manga') || hasPermission('manage_chapters') || hasPermission('manage_genres');
                        $isUIAdmin = hasPermission('manage_ads') || hasPermission('manage_settings');
                        $isSystemAdmin = hasPermission('manage_users');
                        ?>
                        
                        <!-- CONTENT ADMIN -->
                        <?php if ($isContentAdmin): ?>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle text-success fw-bold" href="#" role="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-pencil-square me-1"></i> Content Admin
                                </a>
                                <ul class="dropdown-menu">
                                    <li><h6 class="dropdown-header">
                                        <span class="badge bg-success">Content</span> Quản lý nội dung
                                    </h6></li>
                                    <li><hr class="dropdown-divider"></li>
                                    
                                    <?php if (hasPermission('manage_manga')): ?>
                                        <li>
                                            <a class="dropdown-item" href="<?= base_url('admin/manga/list') ?>">
                                                <i class="bi bi-book text-primary"></i> Quản lý Manga
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="<?= base_url('admin/manga/create') ?>">
                                                <i class="bi bi-plus-circle text-success"></i> Thêm Manga mới
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="<?= base_url('admin/genre') ?>">
                                                <i class="bi bi-tags text-warning"></i> Quản lý thể loại
                                            </a>
                                        </li>
                                    <?php endif; ?>
                                                                    
                                    <?php if (hasPermission('manage_comments')): ?>
                                        <li>
                                            <a class="dropdown-item" href="<?= base_url('admin/comments') ?>">
                                                <i class="bi bi-chat-dots text-secondary"></i> Quản lý bình luận
                                            </a>
                                        </li>
                                    <?php endif; ?>
                                </ul>
                            </li>
                        <?php endif; ?>
                        
                        <!-- UI ADMIN -->
                        <?php if ($isUIAdmin): ?>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle text-info fw-bold" href="#" role="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-palette me-1"></i> UI Admin
                                </a>
                                <ul class="dropdown-menu">
                                    <li><h6 class="dropdown-header">
                                        <span class="badge bg-info">UI/UX</span> Quản lý giao diện
                                    </h6></li>
                                    <li><hr class="dropdown-divider"></li>
                                    
                                    <?php if (hasPermission('manage_ads')): ?>
                                        <li>
                                            <a class="dropdown-item" href="<?= base_url('admin/ads') ?>">
                                                <i class="bi bi-badge-ad text-warning"></i> Quản lý Quảng cáo
                                            </a>
                                        </li>
                                    <?php endif; ?>
                                    
                                    <?php if (hasPermission('manage_settings')): ?>
                                        <li>
                                            <a class="dropdown-item" href="<?= base_url('/') ?>">
                                                <i class="bi bi-gear-fill text-dark"></i> Cài đặt hệ thống
                                            </a>
                                        </li>
                                    <?php endif; ?>
                                </ul>
                            </li>
                        <?php endif; ?>
                        
                        <?php if ($isSystemAdmin): ?>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle text-warning fw-bold" href="#" role="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-server me-1"></i> System Admin
                                </a>
                                <ul class="dropdown-menu">
                                    <li><h6 class="dropdown-header">
                                        <span class="badge bg-warning text-dark">System</span> Quản lý hệ thống
                                    </h6></li>
                                    <li><hr class="dropdown-divider"></li>
                                    
                                    <li>
                                        <a class="dropdown-item" href="<?= base_url('admin/users') ?>">
                                            <i class="bi bi-person-gear text-danger"></i> Quản lý User
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="<?= base_url('admin/users/banned') ?>">
                                            <i class="bi bi-person-x text-secondary"></i> User bị ban
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="<?= base_url('admin/reports') ?>">
                                            <i class="bi bi-graph-up text-primary"></i> Báo cáo hệ thống
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="<?= base_url('admin/logs') ?>">
                                            <i class="bi bi-list-ul text-info"></i> System Logs
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        <?php endif; ?>
                        
                        <!-- GENERAL ADMIN (fallback nếu không thuộc nhóm nào) -->
                        <?php if (!$isContentAdmin && !$isUIAdmin && !$isSystemAdmin): ?>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle text-secondary fw-bold" href="#" role="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-gear me-1"></i> Admin Panel
                                </a>
                                <ul class="dropdown-menu">
                                    <li><h6 class="dropdown-header">
                                        <span class="badge bg-secondary">Admin</span> Bảng điều khiển
                                    </h6></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item" href="<?= base_url('admin/') ?>">
                                            <i class="bi bi-house text-primary"></i> Dashboard
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="<?= base_url('admin/profile') ?>">
                                            <i class="bi bi-person-circle text-info"></i> Profile Admin
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        <?php endif; ?>
                    <?php endif; ?>
                </ul>

                <!-- Search Bar (Center) -->
                <form id="search-bar" class="d-flex mx-auto" role="search" action="<?= base_url('search') ?>" method="GET">
                    <div class="input-group">
                        <input class="form-control border-secondary-subtle" 
                               id="search-input" 
                               type="search" 
                               name="query" 
                               placeholder="Tìm kiếm truyện..."
                               value="<?= esc($query ?? '') ?>">
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="bi bi-search"></i> Tìm kiếm
                        </button>
                    </div>
                </form>

                <!-- Right Side Buttons -->
                <div class="d-flex gap-2 ms-3">
                    <!-- Theme Toggle Button -->
                    <button id="toggle-theme-btn" class="btn btn-outline-secondary">
                        <i class="bi bi-moon-fill theme-icon-dark d-none"></i>
                        <i class="bi bi-sun-fill theme-icon-light"></i>
                    </button>

                    <!-- Authentication Buttons -->
                    <?php if (!isLoggedIn()): ?>
                        <!-- Not logged in - Show login/register buttons -->
                        <a href="<?= base_url('auth/login') ?>" class="btn btn-outline-primary">ĐĂNG NHẬP</a>
                        <a href="<?= base_url('auth/register') ?>" class="btn btn-outline-warning">ĐĂNG KÝ</a>
                    <?php else: ?>
                        <!-- ✅ SỬA: Logged in - Avatar section với fresh data -->
                        <?php 
                        // Force fresh user data để đảm bảo avatar mới nhất
                        $currentUser = getCurrentUser(true);
                        $hasAvatar = !empty($currentUser['avatar']);
                        
                        // Debug trong development
                        if (ENVIRONMENT === 'development') {
                            log_message('info', 'Header - User: ' . ($currentUser['name'] ?? 'null') . ', Avatar: ' . ($currentUser['avatar'] ?? 'null'));
                        }
                        ?>
                        <div class="dropdown">
                            <button class="btn btn-outline-info dropdown-toggle d-flex align-items-center p-2" 
                                    type="button" 
                                    data-bs-toggle="dropdown" 
                                    id="userDropdownBtn">
                                <!-- ✅ SỬA: Avatar với logic rõ ràng -->
                                <div class="header-avatar-wrapper me-2 <?= $hasAvatar ? '' : 'no-avatar' ?>" id="header-avatar-wrapper">
                                    <?php if ($hasAvatar): ?>
                                        <!-- Avatar từ file -->
                                        <img src="<?= base_url($currentUser['avatar']) ?>?v=<?= time() ?>" 
                                             alt="Avatar" 
                                             class="rounded-circle header-avatar avatar-img" 
                                             id="header-avatar-img"
                                             width="32" 
                                             height="32"
                                             style="object-fit: cover; border: 2px solid rgba(0,0,0,0.1);"
                                             onload="console.log('✅ Avatar loaded successfully')"
                                             onerror="console.error('❌ Avatar load failed:', this.src); this.parentNode.classList.add('no-avatar');">
                                        <!-- Default avatar (hidden khi có avatar) -->
                                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center header-avatar-default avatar-default" 
                                             style="width: 32px; height: 32px; border: 2px solid rgba(0,0,0,0.1);">
                                            <i class="bi bi-person-fill" style="font-size: 1rem; color: #6c757d;"></i>
                                        </div>
                                    <?php else: ?>
                                        <!-- Chỉ default avatar -->
                                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center header-avatar-default avatar-default" 
                                             id="header-avatar-default"
                                             style="width: 32px; height: 32px; border: 2px solid rgba(0,0,0,0.1);">
                                            <i class="bi bi-person-fill" style="font-size: 1rem; color: #6c757d;"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <!-- Role Badge -->
                                <?= getUserRoleBadge() ?>
                            </button>
                            
                            <div class="dropdown-menu dropdown-menu-end p-3" style="min-width: 280px;">
                                <!-- User Info Section -->
                                <div class="text-center mb-3">
                                    <div class="mb-2" id="header-dropdown-avatar">
                                        <?php if ($hasAvatar): ?>
                                            <!-- ✅ SỬA: Large avatar trong dropdown với logic rõ ràng -->
                                            <img src="<?= base_url($currentUser['avatar']) ?>?v=<?= time() ?>" 
                                                alt="Avatar" 
                                                class="rounded-circle header-large-avatar" 
                                                id="header-large-avatar-img"
                                                width="60" 
                                                height="60"
                                                style="object-fit: cover; border: 2px solid rgba(0,0,0,0.1); display: block;"
                                                onload="console.log('✅ Dropdown avatar loaded successfully'); this.style.display='block'; if(this.nextElementSibling) this.nextElementSibling.style.display='none';"
                                                onerror="console.error('❌ Dropdown avatar load failed:', this.src); this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.style.display='flex';">
                                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center header-large-avatar-default" 
                                                style="width: 60px; height: 60px; border: 2px solid rgba(0,0,0,0.1); display: none;">
                                                <i class="bi bi-person-fill" style="font-size: 2rem; color: #6c757d;"></i>
                                            </div>
                                        <?php else: ?>
                                            <!-- ✅ Chỉ default avatar khi không có avatar -->
                                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center header-large-avatar-default" 
                                                id="header-large-avatar-default"
                                                style="width: 60px; height: 60px; border: 2px solid rgba(0,0,0,0.1); display: flex;">
                                                <i class="bi bi-person-fill" style="font-size: 2rem; color: #6c757d;"></i>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <h6 class="mb-1">
                                        <?= esc($currentUser['name'] ?? 'User') ?>
                                        <?= getUserRoleBadge() ?>
                                    </h6>
                                    <small class="text-muted"><?= esc($currentUser['email'] ?? '') ?></small>
                                </div>
                                <div class="dropdown-divider"></div>
                                
                                <!-- Quick Links -->
                                <a class="dropdown-item" href="<?= base_url('user/profile') ?>">
                                    <i class="bi bi-person-lines-fill text-primary"></i> Cài đặt tài khoản
                                </a>
                                
                                <?php if (isLoggedIn()): ?>
                                    <a class="dropdown-item" href="<?= base_url('user/my-subscribes') ?>">
                                        <i class="bi bi-heart text-danger"></i> Manga đã theo dõi
                                    </a>
                                    <a class="dropdown-item" href="<?= base_url('user/reading-history') ?>">
                                        <i class="bi bi-clock-history text-info"></i> Lịch sử đọc
                                    </a>
                                <?php endif; ?>
                            
                                <div class="dropdown-divider"></div>
                                
                                <!-- Logout -->
                                <a class="dropdown-item text-danger" href="<?= base_url('auth/logout') ?>">
                                    <i class="bi bi-box-arrow-right"></i> Đăng xuất
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
</header>

<!-- ✅ SỬA: JavaScript để update avatar -->
<script>
// Global function để update header avatar
window.updateHeaderAvatar = function(avatarUrl) {
    console.log('🔄 Updating header avatar:', avatarUrl);
    
    const headerAvatarWrapper = document.getElementById('header-avatar-wrapper');
    const headerDropdownAvatar = document.getElementById('header-dropdown-avatar');
    
    if (!headerAvatarWrapper || !headerDropdownAvatar) {
        console.error('❌ Header avatar elements not found');
        return;
    }
    
    const timestamp = '?v=' + new Date().getTime();
    
    if (avatarUrl) {
        // ✅ Update small avatar trong button
        headerAvatarWrapper.className = 'header-avatar-wrapper me-2';
        headerAvatarWrapper.innerHTML = `
            <img src="${avatarUrl}${timestamp}" 
                 alt="Avatar" 
                 class="rounded-circle header-avatar avatar-img avatar-updating" 
                 id="header-avatar-img"
                 width="32" 
                 height="32"
                 style="object-fit: cover; border: 2px solid rgba(0,0,0,0.1); display: block;"
                 onload="console.log('✅ Header button avatar updated'); this.style.display='block'; if(this.nextElementSibling) this.nextElementSibling.style.display='none';"
                 onerror="console.error('❌ Header button avatar failed:', this.src); this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.style.display='flex';">
            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center header-avatar-default avatar-default" 
                 style="width: 32px; height: 32px; border: 2px solid rgba(0,0,0,0.1); display: none;">
                <i class="bi bi-person-fill" style="font-size: 1rem; color: #6c757d;"></i>
            </div>
        `;
        
        // ✅ SỬA: Update large avatar trong dropdown
        headerDropdownAvatar.innerHTML = `
            <img src="${avatarUrl}${timestamp}" 
                 alt="Avatar" 
                 class="rounded-circle header-large-avatar avatar-updating" 
                 id="header-large-avatar-img"
                 width="60" 
                 height="60"
                 style="object-fit: cover; border: 2px solid rgba(0,0,0,0.1); display: block;"
                 onload="console.log('✅ Dropdown avatar updated successfully'); this.style.display='block'; if(this.nextElementSibling) this.nextElementSibling.style.display='none';"
                 onerror="console.error('❌ Dropdown avatar update failed:', this.src); this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.style.display='flex';">
            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center header-large-avatar-default" 
                 style="width: 60px; height: 60px; border: 2px solid rgba(0,0,0,0.1); display: none;">
                <i class="bi bi-person-fill" style="font-size: 2rem; color: #6c757d;"></i>
            </div>
        `;
        
        console.log('✅ Both header and dropdown avatars updated successfully');
    } else {
        // ✅ Show default avatar cho cả hai
        headerAvatarWrapper.className = 'header-avatar-wrapper me-2 no-avatar';
        headerAvatarWrapper.innerHTML = `
            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center header-avatar-default avatar-default avatar-updating" 
                 id="header-avatar-default"
                 style="width: 32px; height: 32px; border: 2px solid rgba(0,0,0,0.1); display: flex;">
                <i class="bi bi-person-fill" style="font-size: 1rem; color: #6c757d;"></i>
            </div>
        `;
        
        headerDropdownAvatar.innerHTML = `
            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center header-large-avatar-default avatar-updating" 
                 id="header-large-avatar-default"
                 style="width: 60px; height: 60px; border: 2px solid rgba(0,0,0,0.1); display: flex;">
                <i class="bi bi-person-fill" style="font-size: 2rem; color: #6c757d;"></i>
            </div>
        `;
        
        console.log('✅ Default avatars restored for both header and dropdown');
    }
    
    // Remove animation class after animation
    setTimeout(() => {
        document.querySelectorAll('.avatar-updating').forEach(el => {
            el.classList.remove('avatar-updating');
        });
    }, 600);
};

// Listen for avatar updates
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Header avatar system initialized');
    
    // ✅ SỬA: Check localStorage với delay ngắn hơn
    setTimeout(() => {
        const avatarTimestamp = localStorage.getItem('avatar_updated_timestamp');
        const currentAvatarUrl = localStorage.getItem('current_avatar_url');
        
        if (avatarTimestamp) {
            const timeDiff = new Date().getTime() - parseInt(avatarTimestamp);
            // If avatar was updated within 10 seconds, force update header
            if (timeDiff < 10000) {
                console.log('🔄 Detected recent avatar update, refreshing header...');
                updateHeaderAvatar(currentAvatarUrl || null);
                
                // Clear flag after update
                localStorage.removeItem('avatar_updated_timestamp');
            }
        }
    }, 500);
    
    // Listen for custom avatar update event
    document.addEventListener('avatarUpdated', function(e) {
        console.log('📢 Avatar update event received:', e.detail);
        if (e.detail && e.detail.avatarUrl !== undefined) {
            updateHeaderAvatar(e.detail.avatarUrl);
        }
    });
    
    // Listen for storage events (for cross-tab updates)
    window.addEventListener('storage', function(e) {
        if (e.key === 'avatar_updated') {
            const avatarUrl = e.newValue;
            console.log('📢 Avatar updated from storage:', avatarUrl);
            updateHeaderAvatar(avatarUrl === 'null' ? null : avatarUrl);
        }
    });
});
</script>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="<?= base_url('js/bootstraps/bootstrap.js') ?>"></script>
<script src="<?= base_url('js/details/theme.js') ?>"></script>
</body>
</html>