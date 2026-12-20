<?php
declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../class/Database.php';
require_once __DIR__ . '/../class/Auth.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function respond(int $status, array $payload): void
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function requestData(): array
{
    $rawBody = file_get_contents('php://input');
    $data = json_decode($rawBody, true);

    if (!is_array($data)) {
        respond(400, ['error' => 'Isi permintaan harus berupa JSON yang valid.']);
    }

    return $data;
}

function articleId($value): int
{
    $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false) {
        respond(400, ['error' => 'ID artikel tidak valid.']);
    }

    return $id;
}

function articleFields(array $data): array
{
    $title = isset($data['judul']) && is_string($data['judul']) ? trim($data['judul']) : '';
    $content = isset($data['isi']) && is_string($data['isi']) ? trim($data['isi']) : '';

    if ($title === '' || $content === '') {
        respond(422, ['error' => 'Judul dan isi artikel wajib diisi.']);
    }
    $titleLength = preg_match_all('/./u', $title);
    if ($titleLength === false || $titleLength > 200) {
        respond(422, ['error' => 'Judul artikel maksimal 200 karakter.']);
    }

    return [$title, $content];
}

$method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
if (!in_array($method, ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'], true)) {
    header('Allow: GET, POST, PUT, PATCH, DELETE');
    respond(405, ['error' => 'Metode permintaan tidak diizinkan.']);
}

$database = Database::connection();

if ($method === 'GET') {
    $id = $_GET['id'] ?? null;
    if ($id !== null) {
        $statement = $database->prepare(
            'SELECT id, judul, isi, created_at, updated_at FROM artikel WHERE id = :id'
        );
        $statement->execute(['id' => articleId($id)]);
        $article = $statement->fetch();
        if (!$article) {
            respond(404, ['error' => 'Artikel tidak ditemukan.']);
        }

        respond(200, ['data' => $article, 'csrf_token' => Auth::csrfToken()]);
    }

    $articles = $database->query(
        'SELECT id, judul, isi, created_at, updated_at FROM artikel ORDER BY created_at DESC, id DESC'
    )->fetchAll();
    respond(200, ['data' => $articles, 'csrf_token' => Auth::csrfToken()]);
}

if (!Auth::check()) {
    respond(401, ['error' => 'Login diperlukan untuk mengubah artikel.']);
}

$csrfToken = (string) ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
if ($csrfToken === '' || !hash_equals(Auth::csrfToken(), $csrfToken)) {
    respond(403, ['error' => 'Token CSRF tidak valid. Muat ulang data lalu coba kembali.']);
}

if ($method === 'POST') {
    [$title, $content] = articleFields(requestData());
    $statement = $database->prepare('INSERT INTO artikel (judul, isi) VALUES (:judul, :isi)');
    $statement->execute(['judul' => $title, 'isi' => $content]);

    $articleId = (int) $database->lastInsertId();
    $statement = $database->prepare(
        'SELECT id, judul, isi, created_at, updated_at FROM artikel WHERE id = :id'
    );
    $statement->execute(['id' => $articleId]);
    respond(201, ['data' => $statement->fetch()]);
}

if ($method === 'PUT' || $method === 'PATCH') {
    $data = requestData();
    $id = articleId($data['id'] ?? $_GET['id'] ?? null);

    if ($method === 'PUT') {
        [$title, $content] = articleFields($data);
    } else {
        $hasTitle = array_key_exists('judul', $data);
        $hasContent = array_key_exists('isi', $data);
        if (!$hasTitle && !$hasContent) {
            respond(422, ['error' => 'PATCH harus mengirim setidaknya satu kolom artikel.']);
        }

        $existing = $database->prepare('SELECT judul, isi FROM artikel WHERE id = :id');
        $existing->execute(['id' => $id]);
        $article = $existing->fetch();
        if (!$article) {
            respond(404, ['error' => 'Artikel tidak ditemukan.']);
        }

        [$title, $content] = articleFields([
            'judul' => $hasTitle ? $data['judul'] : $article['judul'],
            'isi' => $hasContent ? $data['isi'] : $article['isi'],
        ]);
    }

    $statement = $database->prepare('UPDATE artikel SET judul = :judul, isi = :isi WHERE id = :id');
    $statement->execute(['judul' => $title, 'isi' => $content, 'id' => $id]);

    if ($statement->rowCount() === 0) {
        $exists = $database->prepare('SELECT 1 FROM artikel WHERE id = :id');
        $exists->execute(['id' => $id]);
        if (!$exists->fetchColumn()) {
            respond(404, ['error' => 'Artikel tidak ditemukan.']);
        }
    }

    $statement = $database->prepare(
        'SELECT id, judul, isi, created_at, updated_at FROM artikel WHERE id = :id'
    );
    $statement->execute(['id' => $id]);
    respond(200, ['data' => $statement->fetch()]);
}

$rawBody = file_get_contents('php://input');
$data = trim($rawBody) === '' ? [] : json_decode($rawBody, true);
if (!is_array($data)) {
    respond(400, ['error' => 'Isi permintaan harus berupa JSON yang valid.']);
}
$id = articleId($data['id'] ?? $_GET['id'] ?? null);
$statement = $database->prepare('DELETE FROM artikel WHERE id = :id');
$statement->execute(['id' => $id]);
if ($statement->rowCount() === 0) {
    respond(404, ['error' => 'Artikel tidak ditemukan.']);
}

respond(200, ['message' => 'Artikel berhasil dihapus.']);
