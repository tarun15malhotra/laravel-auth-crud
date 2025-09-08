<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Admin Theme Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains all the configuration options for the admin theme.
    | You can easily customize colors, fonts, and other UI elements here.
    |
    */

    'name' => env('APP_NAME', 'Laravel Admin'),
    
    'version' => '1.0.0',
    
    // Theme Mode: 'light', 'dark', 'auto'
    'mode' => env('THEME_MODE', 'light'),
    
    // Color Schemes
    'colors' => [
        'primary' => '#4f46e5',
        'secondary' => '#7c3aed',
        'success' => '#10b981',
        'danger' => '#ef4444',
        'warning' => '#f59e0b',
        'info' => '#3b82f6',
    ],
    
    // Gradient Themes (can be easily switched)
    'gradients' => [
        'default' => 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
        'ocean' => 'linear-gradient(135deg, #667eea 0%, #22d3ee 100%)',
        'sunset' => 'linear-gradient(135deg, #f97316 0%, #ec4899 100%)',
        'forest' => 'linear-gradient(135deg, #10b981 0%, #14b8a6 100%)',
        'royal' => 'linear-gradient(135deg, #8b5cf6 0%, #3b82f6 100%)',
        'fire' => 'linear-gradient(135deg, #ef4444 0%, #f97316 100%)',
    ],
    
    // Current active gradient
    'active_gradient' => env('THEME_GRADIENT', 'default'),
    
    // Layout Settings
    'layout' => [
        'sidebar_width' => '280px',
        'sidebar_collapsed_width' => '80px',
        'header_height' => '70px',
        'footer_height' => '60px',
        'sidebar_position' => 'left', // 'left' or 'right'
        'sidebar_style' => 'gradient', // 'gradient', 'solid', 'transparent'
    ],
    
    // Typography
    'fonts' => [
        'primary' => "'Inter', 'Figtree', system-ui, -apple-system, sans-serif",
        'mono' => "'JetBrains Mono', 'Fira Code', monospace",
    ],
    
    // Features
    'features' => [
        'dark_mode' => true,
        'sidebar_collapse' => true,
        'breadcrumbs' => true,
        'search' => true,
        'notifications' => true,
        'quick_actions' => true,
        'footer' => true,
    ],
    
    // Animation Settings
    'animations' => [
        'enabled' => true,
        'duration' => '300ms',
        'easing' => 'cubic-bezier(0.4, 0, 0.2, 1)',
    ],
    
    // Custom CSS Classes for Different Themes
    'theme_classes' => [
        'modern' => 'theme-modern',
        'classic' => 'theme-classic',
        'minimal' => 'theme-minimal',
        'colorful' => 'theme-colorful',
    ],
    
    // Active Theme Class
    'active_theme_class' => env('THEME_CLASS', 'modern'),
];
