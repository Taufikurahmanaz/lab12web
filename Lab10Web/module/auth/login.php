<?php
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Auth::verifyCsrf()) {
        $error = 'Permintaan tidak valid. Muat ulang halaman lalu coba kembali.';
    } elseif (Auth::login((string) ($_POST['email'] ?? ''), (string) ($_POST['password'] ?? ''))) {
        header('Location: ' . routeUrl('dashboard'));
        exit;
    } else {
        $error = 'Email atau kata sandi salah.';
    }
}
?>
<section class="card form-card narrow">
    <p class="eyebrow">Selamat datang kembali</p><h1>Login</h1>
    <?php if ($error): ?><p class="alert alert-error"><?= e($error) ?></p><?php endif; ?>
    <form method="post" action="<?= e(routeUrl('auth/login')) ?>">
        <?= Form::csrf() ?>
        <?= Form::input('email', 'Email', (string) ($_POST['email'] ?? ''), 'email', true) ?>
        <?= Form::input('password', 'Kata sandi', '', 'password', true) ?>
        <button class="button button-wide" type="submit">Login</button>
    </form>
    <p class="form-note">Belum punya akun? <a href="<?= e(routeUrl('auth/register')) ?>">Registrasi</a></p>
</section>
