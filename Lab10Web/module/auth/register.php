<?php
$error = null;
$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Auth::verifyCsrf()) {
        $error = 'Permintaan tidak valid. Muat ulang halaman lalu coba kembali.';
    } else {
        $error = Auth::register(
            (string) ($_POST['nama'] ?? ''),
            (string) ($_POST['email'] ?? ''),
            (string) ($_POST['password'] ?? '')
        );
        $success = $error === null;
    }
}
?>
<section class="card form-card narrow">
    <p class="eyebrow">Akun baru</p><h1>Registrasi</h1>
    <p class="muted">Akun publik dibuat dengan role user.</p>
    <?php if ($error): ?><p class="alert alert-error"><?= e($error) ?></p><?php endif; ?>
    <?php if ($success): ?>
        <p class="alert alert-success">Registrasi berhasil. Silakan <a href="<?= e(routeUrl('auth/login')) ?>">login</a>.</p>
    <?php else: ?>
        <form method="post" action="<?= e(routeUrl('auth/register')) ?>">
            <?= Form::csrf() ?>
            <?= Form::input('nama', 'Nama', (string) ($_POST['nama'] ?? ''), 'text', true) ?>
            <?= Form::input('email', 'Email', (string) ($_POST['email'] ?? ''), 'email', true) ?>
            <?= Form::input('password', 'Kata sandi (minimal 8 karakter)', '', 'password', true) ?>
            <button class="button button-wide" type="submit">Buat akun</button>
        </form>
        <p class="form-note">Sudah punya akun? <a href="<?= e(routeUrl('auth/login')) ?>">Login</a></p>
    <?php endif; ?>
</section>
