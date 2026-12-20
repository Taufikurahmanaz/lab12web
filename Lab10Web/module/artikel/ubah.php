<?php
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$statement = Database::connection()->prepare('SELECT id, judul, isi FROM artikel WHERE id = :id');
$statement->execute(['id' => $id ?: 0]);
$article = $statement->fetch();
if (!$article) {
    http_response_code(404);
    ?><section class="card"><h1>Artikel tidak ditemukan</h1><p><a href="<?= e(routeUrl('artikel')) ?>">Kembali ke daftar artikel</a></p></section><?php
    return;
}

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
            $update = Database::connection()->prepare('UPDATE artikel SET judul = :judul, isi = :isi WHERE id = :id');
            $update->execute(['judul' => $judul, 'isi' => $isi, 'id' => $article['id']]);
            header('Location: ' . routeUrl('artikel'));
            exit;
        }
    }
}
?>
<section class="card form-card">
    <p class="eyebrow">Artikel</p><h1>Ubah artikel</h1>
    <?php if ($error): ?><p class="alert alert-error"><?= e($error) ?></p><?php endif; ?>
    <form method="post" action="<?= e(routeUrl('artikel/ubah', ['id' => (int) $article['id']])) ?>" data-artikel-form data-article-id="<?= (int) $article['id'] ?>" data-success-url="<?= e(routeUrl('artikel')) ?>">
        <?= Form::csrf() ?>
        <?= Form::input('judul', 'Judul', (string) ($_POST['judul'] ?? $article['judul']), 'text', true) ?>
        <?= Form::textarea('isi', 'Isi artikel', (string) ($_POST['isi'] ?? $article['isi']), true) ?>
        <label class="form-field">Metode update API
            <select name="api_method">
                <option value="PUT">PUT — ganti seluruh data</option>
                <option value="PATCH">PATCH — ubah kolom yang diedit</option>
            </select>
        </label>
        <p class="alert alert-success" data-fetch-status role="status" aria-live="polite" hidden></p>
        <div class="actions"><button class="button" type="submit">Simpan perubahan</button><a class="button button-light" href="<?= e(routeUrl('artikel')) ?>">Batal</a></div>
    </form>
</section>
