<?php
// filepath: c:\xampp\htdocs\Manga7-end\app\Config\Routes.php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('HomeController');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();

// Media files
$routes->get('uploads/(:segment)/(:any)', 'MediaController::serve/$1/$2');

// Public routes
$routes->get('/', 'HomeController::index');
$routes->get('search', 'Public\SearchController::index');
$routes->post('search', 'Public\SearchController::search');
$routes->post('subscribe', 'Public\SubscribeController::subscribe');
$routes->post('unsubscribe', 'Public\SubscribeController::unsubscribe');
// Ads tracking
$routes->get('ads/click/(:num)', 'Admin\AdsController::trackClick/$1');
$routes->post('ads/view/(:num)', 'Admin\AdsController::trackView/$1');
$routes->get('admin/ads/track-click/(:num)', 'Admin\AdsController::trackClick/$1');
$routes->post('admin/ads/track-view/(:num)', 'Admin\AdsController::trackView/$1');

// Manga public
$routes->group('manga', function($routes) {
    $routes->get('/', 'Public\PublicController::index');
    $routes->get('latest', 'Public\PublicController::latest');
    $routes->get('popular', 'Public\PublicController::popular');
    $routes->get('featured', 'Public\PublicController::featured');
    $routes->get('search', 'Public\PublicController::search');
    $routes->get('genre/(:segment)', 'Public\PublicController::byGenre/$1');
    $routes->get('(:segment)', 'Public\PublicController::detail/$1');
    $routes->get('(:segment)/chapter/(:segment)', 'Public\PublicController::readChapter/$1/$2');
});

// Genres public
$routes->group('genres', function($routes) {
    $routes->get('/', 'GenreController::index');
    $routes->get('(:segment)', 'GenreController::show/$1');
});

// Comments API
$routes->get('api/comments/manga/(:num)/chapter/(:num)', 'Public\CommentController::getCommentsByChapter/$1/$2');
$routes->post('api/comments', 'Public\CommentController::addComment');

// Authentication
$routes->group('auth', function($routes) {
    $routes->get('register', 'Authen\RegisterController::showForm');
    $routes->post('register', 'Authen\RegisterController::register');
    $routes->get('terms', 'Authen\RegisterController::terms');
    $routes->get('login', 'Authen\LoginController::index');
    $routes->post('login/authenticate', 'Authen\LoginController::authenticate');
    $routes->get('logout', 'Authen\LoginController::logout');
    $routes->get('forgot-password', 'ForgotPasswordController::index');
    $routes->post('process-forgot', 'ForgotPasswordController::processForgot');
    $routes->get('reset-password/(:segment)', 'Authen\PasswordController::resetForm/$1');
    $routes->post('reset-password', 'Authen\PasswordController::resetPassword');
});

// Routes của người dùng
$routes->group('user', ['filter' => 'auth'], function($routes) {
    $routes->get('profile', 'UserController::profile');
    $routes->get('settings', 'UserController::settings');
    $routes->post('update-profile', 'UserController::update');
    $routes->post('change-password', 'UserController::changePassword');
    $routes->post('upload-avatar', 'UserController::uploadAvatar');
    $routes->post('remove-avatar', 'UserController::removeAvatar');
    $routes->get('my-subscribes', 'Public\SubscribeController::mySubscribes');
    $routes->get('reading-history', 'Public\ReadingHistoryController::index');
    $routes->post('reading-history/update', 'Public\ReadingHistoryController::updateHistory');
    $routes->delete('reading-history/(:num)', 'Public\ReadingHistoryController::deleteHistory/$1');
    $routes->post('reading-history/clear-all', 'Public\ReadingHistoryController::clearAllHistory');
});

// Routes của Manager
$routes->group('manager', ['filter' => 'manager'], function($routes) {
    $routes->get('/', 'Manager\AdminController::index');
    
    // Quản lý Admin
    $routes->group('admin-management', function($routes) {
        $routes->get('/', 'Manager\AdminController::index');
        $routes->post('store', 'Manager\AdminController::store');
        $routes->get('get/(:num)', 'Manager\AdminController::get/$1');
        $routes->post('update/(:num)', 'Manager\AdminController::update/$1');
        $routes->post('toggle-status/(:num)', 'Manager\AdminController::toggleStatus/$1');
        $routes->delete('delete/(:num)', 'Manager\AdminController::delete/$1');
        $routes->put('update/(:num)', 'Manager\AdminController::update/$1');
        $routes->get('create', 'Manager\AdminController::create');
    });
    
    // Quản lý Role
    $routes->group('roles', function($routes) {
        $routes->get('/', 'Manager\RoleController::index');
        $routes->post('store', 'Manager\RoleController::store');
        $routes->get('get/(:num)', 'Manager\RoleController::get/$1');
        $routes->get('create', 'Manager\RoleController::create');
        $routes->get('edit/(:num)', 'Manager\RoleController::edit/$1');
        $routes->post('update/(:num)', 'Manager\RoleController::update/$1');
        $routes->delete('delete/(:num)', 'Manager\RoleController::delete/$1');
        $routes->get('permissions', 'Manager\RoleController::getPermissions');
    });
});

// Admin routes
$routes->group('admin', ['filter' => 'admin'], function($routes) {
    $routes->get('/', 'AdminController::index');
    $routes->post('manga/chapter/delete-image/(:num)', 'ChapterController::deleteImage/$1');

    // Quản lý Genre
    $routes->group('genre', ['filter' => 'permission:manage_manga','manage_genres'], function($routes) {
        $routes->get('/', 'Admin\GenreController::index');
        $routes->get('list', 'Admin\GenreController::list');
        $routes->get('create', 'Admin\GenreController::create');
        $routes->post('save', 'Admin\GenreController::save');
        $routes->get('edit/(:num)', 'Admin\GenreController::edit/$1');
        $routes->post('update/(:num)', 'Admin\GenreController::update/$1');
        $routes->post('delete/(:num)', 'Admin\GenreController::delete/$1');
    });

    // Quản lý Manga
    $routes->group('manga', ['filter' => 'permission:manage_manga'], function($routes) {
        $routes->get('/', 'Admin\MangaController::index');
        $routes->get('list', 'Admin\MangaController::list');
        $routes->get('create', 'Admin\MangaController::create');
        $routes->post('save', 'Admin\MangaController::save');
        $routes->get('edit/(:segment)', 'Admin\MangaController::edit/$1');
        $routes->post('update/(:num)', 'Admin\MangaController::update/$1');
        $routes->post('delete/(:num)', 'Admin\MangaController::delete/$1');
        
        $routes->group('(:num)', function($routes) {
            $routes->get('chapters', 'Admin\ChapterController::index/$1');
            $routes->get('chapter/create', 'Admin\ChapterController::create/$1');
            $routes->post('chapter/save', 'Admin\ChapterController::save/$1');
            $routes->get('chapter/edit/(:num)', 'Admin\ChapterController::edit/$1/$2');
            $routes->post('chapter/update/(:num)', 'Admin\ChapterController::update/$1/$2');
            $routes->post('chapter/delete/(:num)', 'Admin\ChapterController::delete/$1/$2');
            
            // Chapter image handling
            $routes->post('chapter/upload', 'Admin\ChapterController::uploadImage');
            $routes->post('chapter/delete-image/(:num)', 'Admin\ChapterController::deleteImage/$1');
            $routes->post('chapter/update-image-order', 'Admin\ChapterController::updateImageOrder');
        });
    });

    // Quản lý Người dùng
    $routes->group('users', ['filter' => 'permission:manage_users'], function($routes) {
        // Hiển thị danh sách
        $routes->get('/', 'UserController::index');
        $routes->get('list', 'UserController::index');
        
        $routes->get('create', 'UserController::create');
        $routes->post('store', 'UserController::store');
        $routes->get('edit/(:num)', 'UserController::edit/$1');
        $routes->post('update/(:num)', 'UserController::update/$1');
        $routes->delete('delete/(:num)', 'UserController::delete/$1');
         $routes->post('updateUser/(:num)', 'UserController::updateUser/$1');
        $routes->get('view/(:num)', 'UserController::view/$1');
        $routes->get('(:num)', 'UserController::show/$1');
        
        // Status management
        $routes->post('updateStatus/(:num)', 'UserController::updateStatus/$1');
        $routes->post('(:num)/ban', 'UserController::ban/$1');
        $routes->post('(:num)/unban', 'UserController::unban/$1');
        $routes->post('(:num)/activate', 'UserController::activate/$1');
        $routes->post('(:num)/deactivate', 'UserController::deactivate/$1');
        
        // Password management
        $routes->post('(:num)/reset-password', 'UserController::resetPassword/$1');
        $routes->post('(:num)/change-password', 'UserController::changePassword/$1');
        
        // Bulk operations
        $routes->post('bulk-delete', 'UserController::bulkDelete');
        $routes->post('bulk-status-update', 'UserController::bulkStatusUpdate');
        
        // User comments and activities
        $routes->get('(:num)/comments', 'UserController::comments/$1');
        $routes->get('(:num)/activity', 'UserController::activity/$1');
        $routes->get('(:num)/history', 'UserController::readingHistory/$1');
        
        
        // Search and filter
        $routes->get('search', 'UserController::search');
        $routes->post('filter', 'UserController::filter');
        
        // Statistics
        $routes->get('statistics', 'UserController::statistics');
        $routes->get('analytics', 'UserController::analytics');
    });
    
    // Quản lý quảng cáo
    $routes->group('ads', function($routes) {
        $routes->get('/', 'Admin\AdsController::index');
        $routes->get('list', 'Admin\AdsController::index');
        $routes->get('create', 'Admin\AdsController::create');
        $routes->post('store', 'Admin\AdsController::store');
        $routes->get('edit/(:num)', 'Admin\AdsController::edit/$1');
        $routes->post('update/(:num)', 'Admin\AdsController::update/$1');
        $routes->delete('delete/(:num)', 'Admin\AdsController::delete/$1');
        $routes->post('toggle-status/(:num)', 'Admin\AdsController::toggleStatus/$1');
    });
    
    // Quản lý cài đặt
    $routes->group('settings', ['filter' => 'permission:manage_settings'], function($routes) {
        $routes->get('/', 'Admin\SettingsController::index');
        $routes->post('update', 'Admin\SettingsController::update');
        $routes->get('site', 'Admin\SettingsController::siteSettings');
        $routes->post('site/update', 'Admin\SettingsController::updateSiteSettings');
        $routes->get('security', 'Admin\SettingsController::securitySettings');
        $routes->post('security/update', 'Admin\SettingsController::updateSecuritySettings');
    });
    
    // Thông tin admin
    $routes->get('profile', 'Admin\ProfileController::index');
    $routes->post('profile/update', 'Admin\ProfileController::update');
    $routes->post('profile/change-password', 'Admin\ProfileController::changePassword');
});

