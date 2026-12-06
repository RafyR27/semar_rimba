<?php

return [
    [
        'icon' => 'home',
        'route' => 'dashboard',
        'current' => ['dashboard', 'staff.dashboard'],
        'title' => 'Dashboard',
    ],
    [
        'icon' => 'photo',
        'route' => 'staff.hero-banners.index',
        'current' => 'staff.hero-banners.*',
        'title' => 'Hero Banner',
    ],
    [
        'icon' => 'calendar-days',
        'route' => 'staff.activities.index',
        'current' => 'staff.activities.*',
        'title' => 'Kegiatan',
    ],
    [
        'icon' => 'newspaper',
        'route' => 'staff.beritas.index',
        'current' => 'staff.beritas.*',
        'title' => 'Berita',
    ],
    [
        'icon' => 'squares-2x2',
        'route' => 'staff.galleries.index',
        'current' => 'staff.galleries.*',
        'title' => 'Galeri',
    ],
    [
        'icon' => 'folder-open',
        'route' => 'staff.divisi.index',
        'current' => 'staff.divisi.*',
        'title' => 'Divisi',
    ],
    [
        'icon' => 'user-group',
        'route' => 'staff.pengurus.index',
        'current' => 'staff.pengurus.*',
        'title' => 'Pengurus',
    ],
    [
        'icon' => 'building-office-2',
        'route' => 'staff.organization-profile.edit',
        'current' => 'staff.organization-profile.*',
        'title' => 'Profil & Kontak',
    ],
    [
        'icon' => 'chart-bar',
        'route' => 'staff.reports.index',
        'current' => 'staff.reports.*',
        'title' => 'Laporan',
    ],
];
