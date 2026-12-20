<?php
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Auth::verifyCsrf()) {
        $error = 'Permintaan tidak valid. Muat ulang halaman lalu coba kembali.';
    } else {
        $judul = trim((string) ($_POST['judul'] ?? ''));
        $isi = trim((string) ($_POST['isi'] ?? ''));
        if ($judul === '' || $isi === '') {
            $error = 'Judul dan isi artikel wajib diisi.';
        } else {
            $statement = Database::connection()->prepare('INSERT INTO artikel (judul, isi) VALUES (:judul, :isi)');
            $statement->execute(['judul' => $judul, 'isi' => $isi]);
            header('Location: ' . routeUrl('artikel'));
            exit;
        }
    }
}
?>
<section class="card form-card">
    <p class="eyebrow">Artikel</p><h1>Tambah artikel</h1>
    <?php if ($error): ?><p class="alert alert-error"><?= e($error) ?></p><?php endif; ?>
    <form method="post" action="<?= e(routeUrl('artikel/tambah')) ?>" data-artikel-form data-api-method="POST" data-success-url="<?= e(routeUrl('artikel')) ?>">
        <?= Form::csrf() ?>
        <?= Form::input('judul', 'Judul', (string) ($_POST['judul'] ?? ''), 'text', true) ?>
        <?= Form::textarea('isi', 'Isi artikel', (string) ($_POST['isi'] ?? ''), true) ?>
        <p class="alert alert-success" data-fetch-status role="status" aria-live="polite" hidden></p>
        <div class="actions"><button class="button" type="submit">Simpan artikel</button><a class="button button-light" href="<?= e(routeUrl('artikel')) ?>">Batal</a></div>
    </form>
</section>
