<?php

return [
    [
        'icon' => 'home',
        'route' => 'dashboard',
        'current' => ['dashboard', 'admin.dashboard'],
        'title' => 'Dashboard',
    ],
    [
        'icon' => 'user',
        'route' => 'admin.users-management.index',
        'current' => 'admin.users-management.*',
        'title' => 'Kelola Pengguna',
    ],
    [
        'icon' => 'photo',
        'route' => 'admin.hero-banners.index',
        'current' => 'admin.hero-banners.*',
        'title' => 'Hero Banner',
    ],
    [
        'icon' => 'calendar-days',
        'route' => 'admin.activities.index',
        'current' => 'admin.activities.*',
        'title' => 'Kegiatan',
    ],
    [
        'icon' => 'newspaper',
        'route' => 'admin.beritas.index',
        'current' => 'admin.beritas.*',
        'title' => 'Berita',
    ],
    [
        'icon' => 'squares-2x2',
        'route' => 'admin.galleries.index',
        'current' => 'admin.galleries.*',
        'title' => 'Galeri',
    ],
    [
        'icon' => 'folder-open',
        'route' => 'admin.divisi.index',
        'current' => 'admin.divisi.*',
        'title' => 'Divisi',
    ],
    [
        'icon' => 'user-group',
        'route' => 'admin.pengurus.index',
        'current' => 'admin.pengurus.*',
        'title' => 'Pengurus',
    ],
    [
        'icon' => 'building-office-2',
        'route' => 'admin.organization-profile.edit',
        'current' => 'admin.organization-profile.*',
        'title' => 'Profil & Kontak',
    ],
    [
        'icon' => 'chart-bar',
        'route' => 'admin.reports.index',
        'current' => 'admin.reports.*',
        'title' => 'Laporan',
    ],
];
