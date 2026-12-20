<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/class/Database.php';
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Auth.php';

$route = trim((string) ($_GET['route'] ?? 'artikel'), '/');
$route = $route === '' ? 'artikel' : $route;
$title = 'Lab10Web';
$page = null;
$allowedRoutes = [
    'artikel' => ['file' => 'module/artikel/index.php', 'title' => 'Daftar Artikel'],
    'artikel/tambah' => ['file' => 'module/artikel/tambah.php', 'title' => 'Tambah Artikel', 'login' => true],
    'artikel/ubah' => ['file' => 'module/artikel/ubah.php', 'title' => 'Ubah Artikel', 'login' => true],
    'artikel/hapus' => ['file' => 'module/artikel/hapus.php', 'title' => 'Hapus Artikel', 'login' => true],
    'auth/register' => ['file' => 'module/auth/register.php', 'title' => 'Registrasi', 'guest' => true],
    'auth/login' => ['file' => 'module/auth/login.php', 'title' => 'Login', 'guest' => true],
    'auth/logout' => ['file' => 'module/auth/logout.php', 'title' => 'Logout', 'login' => true],
    'dashboard' => ['file' => 'module/dashboard/index.php', 'title' => 'Profil', 'login' => true],
    'dashboard/pengelolaan' => ['file' => 'module/dashboard/pengelolaan.php', 'title' => 'Pengelolaan Pengguna', 'admin' => true],
];

http_response_code(200);
if (!isset($allowedRoutes[$route])) {
    http_response_code(404);
    $title = 'Halaman Tidak Ditemukan';
    $page = null;
} else {
    $definition = $allowedRoutes[$route];
    $title = $definition['title'];

    if (!empty($definition['guest']) && Auth::check()) {
        header('Location: ' . routeUrl('dashboard'));
        exit;
    }
    if (!empty($definition['login']) && !Auth::check()) {
        header('Location: ' . routeUrl('auth/login'));
        exit;
    }
    if (!empty($definition['admin']) && !Auth::isAdmin()) {
        http_response_code(Auth::check() ? 403 : 401);
        $title = Auth::check() ? 'Akses Ditolak' : 'Login Diperlukan';
        $page = null;
    } else {
        $page = __DIR__ . '/' . $definition['file'];
    }
}

require __DIR__ . '/template/header.php';
require __DIR__ . '/template/sidebar.php';
?>
<main class="content">
    <?php if ($page !== null): ?>
        <?php require $page; ?>
    <?php elseif (http_response_code() === 404): ?>
        <section class="card"><h1>Halaman tidak ditemukan</h1><p>Route yang diminta tidak tersedia.</p></section>
    <?php else: ?>
        <section class="card"><h1>Akses ditolak</h1><p>Route ini hanya dapat dibuka oleh admin.</p></section>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/template/footer.php'; ?>
