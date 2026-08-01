<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\SecureHeaders;

class Filters extends BaseConfig
{
    /**
     * Configures aliases for Filter classes to
     * make reading things nicer and simpler.
     */
    public array $aliases = [
        'csrf'          => CSRF::class,
        'toolbar'       => DebugToolbar::class,
        'honeypot'      => Honeypot::class,
        'invalidchars'  => InvalidChars::class,
        'secureheaders' => SecureHeaders::class,
        'auth'          => \App\Filters\AuthFilter::class,
        'admin'         => \App\Filters\AdminFilter::class,
        'manager'       => \App\Filters\ManagerFilter::class,
        'permission'    => \App\Filters\PermissionFilter::class, // Thêm này
    ];

    /**
     * List of filter aliases that are always
     * applied before and after every request.
     */
    public array $globals = [
        'before' => [
            // 'honeypot',
            // 'csrf',
            // 'invalidchars',
        ],
        'after' => [
            'toolbar',
            'secureheaders',
        ],
    ];

    /**
     * List of filter aliases that works on a
     * particular HTTP method (GET, POST, etc.).
     */
    public array $methods = [];

    /**
     * List of filter aliases that should run on any
     * before or after URI patterns.
     */
    public array $filters = [
        // Manager filter - Chỉ Manager mới có quyền truy cập
        'manager' => [
            'before' => [
                'admin/admin-management',
                'admin/admin-management/*',
                'manager/*',
                'admin/system-settings',
                'admin/system-settings/*',
                'admin/reports/overview',
                'admin/database-backup',
                'admin/database-backup/*',
                'admin/maintenance',
                'admin/maintenance/*'
            ]
        ],
        
        // Admin filter - Cả Admin và Manager đều có quyền
        'admin' => [
            'before' => [
                'admin/*',
                'manga/create',
                'manga/edit/*',
                'manga/delete/*',
                'manga/save',
                'manga/update/*',
                'manga/publish/*',
                'genre/create',
                'genre/edit/*',
                'genre/delete/*',
                'users/manage',
                'users/manage/*'
            ]
        ],
        
        // Auth filter - Yêu cầu đăng nhập
        'auth' => [
            'before' => [
                'user/*',
                'profile/*',
                'comments/*',
                'rating/*',
                'bookmark/*',
                'history/*',
                'settings/*'
            ]
        ]
    ];
}