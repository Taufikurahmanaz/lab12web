<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    ?><section class="card"><h1>Metode tidak diizinkan</h1><p>Penghapusan artikel harus menggunakan formulir.</p></section><?php
    return;
}

if (!Auth::verifyCsrf()) {
    http_response_code(400);
    ?><section class="card"><h1>Permintaan tidak valid</h1><p>Muat ulang halaman lalu coba kembali.</p></section><?php
    return;
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(400);
    ?><section class="card"><h1>ID artikel tidak valid</h1><p><a href="<?= e(routeUrl('artikel')) ?>">Kembali ke artikel</a></p></section><?php
    return;
}

$statement = Database::connection()->prepare('DELETE FROM artikel WHERE id = :id');
$statement->execute(['id' => $id]);
header('Location: ' . routeUrl('artikel'));
exit;
