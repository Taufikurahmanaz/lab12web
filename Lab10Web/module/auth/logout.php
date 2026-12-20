<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Auth::verifyCsrf()) {
    http_response_code(400);
    ?><section class="card"><h1>Permintaan tidak valid</h1><p>Gunakan tombol logout dari aplikasi.</p></section><?php
    return;
}

Auth::logout();
header('Location: ' . routeUrl('artikel'));
exit;
