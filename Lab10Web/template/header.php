<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> | Lab10Web</title>
    <link rel="stylesheet" href="<?= e(assetUrl('assets/style.css')) ?>">
</head>
<body>
<header class="topbar">
    <a class="brand" href="<?= e(routeUrl('artikel')) ?>" aria-label="Lab10Web, beranda"><span class="brand-mark"><span></span><span></span><span></span></span><span>ruang<span class="brand-light">kata.</span></span></a>
    <nav class="top-nav" aria-label="Navigasi akun">
        <?php if (Auth::check()): ?>
            <a class="nav-profile" href="<?= e(routeUrl('dashboard')) ?>"><span class="profile-avatar"><?= e(strtoupper(substr((string) Auth::user()['nama'], 0, 1))) ?></span><span><?= e(Auth::user()['nama']) ?></span></a>
            <form method="post" action="<?= e(routeUrl('auth/logout')) ?>" class="inline-form"><?= Form::csrf() ?><button type="submit" class="nav-button">Keluar <span aria-hidden="true">↗</span></button></form>
        <?php else: ?>
            <a href="<?= e(routeUrl('auth/login')) ?>">Masuk</a>
            <a class="nav-register" href="<?= e(routeUrl('auth/register')) ?>">Buat akun <span aria-hidden="true">↗</span></a>
        <?php endif; ?>
    </nav>
</header>
<div class="layout">
