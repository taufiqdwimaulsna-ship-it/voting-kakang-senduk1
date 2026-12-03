<?php
require_once __DIR__ . '/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$baseUrl = '/voting-kakang-senduk1';

function e($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void {
    global $baseUrl;
    header('Location: ' . $baseUrl . $path);
    exit;
}

function activePeriod(PDO $pdo): ?array {
    $now = date('Y-m-d H:i:s');
    $stmt = $pdo->prepare(
        "SELECT * FROM periode_voting
         WHERE status = 'Aktif'
           AND tanggal_mulai <= ?
           AND tanggal_selesai >= ?
         ORDER BY tanggal_mulai DESC
         LIMIT 1"
    );
    $stmt->execute([$now, $now]);
    $period = $stmt->fetch();
    return $period ?: null;
}

function flash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function saveContestantPhoto(array $file): string {
    $allowed = ['image/jpeg', 'image/png', 'image/webp'];
    if ($file['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Upload foto gagal.');
    if ($file['size'] > 2 * 1024 * 1024) throw new RuntimeException('Ukuran foto maksimal 2 MB.');
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    if (!in_array($mime, $allowed, true)) throw new RuntimeException('Foto harus JPG, PNG, atau WebP.');
    $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $name = 'kontestan_' . bin2hex(random_bytes(12)) . '.' . $extensions[$mime];
    $target = dirname(__DIR__) . '/uploads/kontestan/' . $name;
    if (!move_uploaded_file($file['tmp_name'], $target)) throw new RuntimeException('Foto gagal disimpan.');
    return 'uploads/kontestan/' . $name;
}

function consumeFlash(): ?array {
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}
