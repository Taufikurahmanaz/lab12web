<?php
$menuItems = [
    ['route' => 'artikel', 'label' => 'Semua artikel', 'icon' => '▤'],
];

if (Auth::check()) {
    $menuItems[] = ['route' => 'artikel/tambah', 'label' => 'Tulis artikel', 'icon' => '＋'];
    $menuItems[] = ['route' => 'dashboard', 'label' => 'Profil saya', 'icon' => '◉'];
    if (Auth::isAdmin()) {
        $menuItems[] = ['route' => 'dashboard/pengelolaan', 'label' => 'Pengguna', 'icon' => '⚙'];
    }
} else {
    $menuItems[] = ['route' => 'auth/login', 'label' => 'Masuk', 'icon' => '↪'];
    $menuItems[] = ['route' => 'auth/register', 'label' => 'Buat akun', 'icon' => '＋'];
}
?>
<aside class="sidebar">
    <p class="sidebar-label">JELAJAHI</p>
    <?php foreach ($menuItems as $item): ?>
        <?php $isActive = $route === $item['route']; ?>
        <a class="sidebar-link<?= $isActive ? ' is-active' : '' ?>" href="<?= e(routeUrl($item['route'])) ?>"<?= $isActive ? ' aria-current="page"' : '' ?>>
            <span class="sidebar-icon"><?= e($item['icon']) ?></span><?= e($item['label']) ?><span class="sidebar-chevron" aria-hidden="true">→</span>
        </a>
    <?php endforeach; ?>
    <div class="sidebar-note"><span class="note-spark">✦</span><strong>Punya cerita?</strong><span>Bagikan ide yang bisa menginspirasi banyak orang.</span>
        <?php if (Auth::check()): ?><a href="<?= e(routeUrl('artikel/tambah')) ?>">Mulai menulis <span aria-hidden="true">→</span></a><?php else: ?><a href="<?= e(routeUrl('auth/register')) ?>">Gabung sekarang <span aria-hidden="true">→</span></a><?php endif; ?>
    </div>
    <div class="sidebar-caption">TEMPAT IDE BERTUMBUH <span>© <?= date('Y') ?> ruangkata</span></div>
</aside>
