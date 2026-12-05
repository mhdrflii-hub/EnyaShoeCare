<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Admin EnyaShoeCare</title>
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body>
<div class="admin-shell">
    <aside class="admin-sidebar" data-admin-sidebar>
        <a class="admin-brand" href="{{ route('admin.dashboard') }}">Enya<span>ShoeCare</span></a>
        <nav class="admin-nav" aria-label="Navigasi administrator">
            <a href="{{ route('admin.dashboard') }}" @class(['active' => request()->routeIs('admin.dashboard')])>Dashboard</a>
            <a href="{{ route('admin.services.index') }}" @class(['active' => request()->routeIs('admin.services.*')])>Kelola Layanan</a>
            <a href="{{ route('admin.articles.index') }}" @class(['active' => request()->routeIs('admin.articles.*')])>Kelola Artikel</a>
            <a href="{{ route('admin.company-profiles.index') }}" @class(['active' => request()->routeIs('admin.company-profiles.*')])>Profil Perusahaan</a>
            <a href="{{ route('admin.galleries.index') }}" @class(['active' => request()->routeIs('admin.galleries.*')])>Kelola Galeri</a>
            <a href="{{ route('admin.reports.services') }}" @class(['active' => request()->routeIs('admin.reports.*')])>Laporan PDF</a>
            <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer">Lihat Website ↗</a>
            <form action="{{ route('admin.logout') }}" method="POST" class="admin-logout">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </nav>
        <div class="admin-sidebar-foot">Administrator EnyaShoeCare</div>
    </aside>
    <button class="admin-overlay" type="button" aria-label="Tutup menu" data-admin-overlay></button>
    <main class="admin-main">
        <header class="admin-topbar">
            <div style="display:flex;align-items:center;gap:14px">
                <button class="admin-menu-toggle" type="button" aria-label="Buka menu" aria-expanded="false" data-admin-menu-toggle>☰</button>
                <span class="admin-topbar-title">Panel Administrator</span>
            </div>
            <span class="admin-user">{{ $administrator->name ?? 'Administrator' }}</span>
        </header>
        <div class="admin-content">
            @if (session('success'))
                <div class="admin-flash" role="status">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="admin-errors" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </div>
    </main>
</div>
</body>
</html>
