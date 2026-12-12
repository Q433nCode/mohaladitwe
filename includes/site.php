<?php
declare(strict_types=1);
date_default_timezone_set('Africa/Johannesburg');
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name('mohaladitwe_session');
    session_set_cookie_params(['httponly'=>true, 'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off', 'samesite'=>'Lax']);
    session_start();
}
define('SITE_ROOT', dirname(__DIR__));
define('STORAGE', SITE_ROOT . '/storage');
function site_lang(): string {
    if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'st'], true)) $_SESSION['site_lang'] = $_GET['lang'];
    return ($_SESSION['site_lang'] ?? 'en') === 'st' ? 'st' : 'en';
}
function t(string $english, string $sesotho): string { return site_lang() === 'st' ? $sesotho : $english; }
function page_href(string $page): string {
    $lang = site_lang();
    return 'index.php' . ($page === 'home' ? '' : '?page=' . rawurlencode($page)) . ($lang === 'st' ? ($page === 'home' ? '?lang=st' : '&lang=st') : '');
}
function language_href(string $language, string $page): string {
    return 'index.php' . ($page === 'home' ? '?' : '?page=' . rawurlencode($page) . '&') . 'lang=' . rawurlencode($language);
}
function localized_item(array $item, string $field): string {
    $lang = site_lang();
    return (string)($item[$field . '_' . $lang] ?? $item[$field . '_en'] ?? $item[$field] ?? '');
}
function h(string $value): string { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function read_items(string $file): array {
    $path = STORAGE . '/' . $file;
    if (!is_file($path)) return [];
    $data = json_decode((string)file_get_contents($path), true);
    return is_array($data) ? $data : [];
}
function write_items(string $file, array $items): bool {
    if (!is_dir(STORAGE)) mkdir(STORAGE, 0750, true);
    $path = STORAGE . '/' . $file;
    $json = json_encode(array_values($items), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
    return $json !== false && file_put_contents($path, $json, LOCK_EX) !== false;
}
function date_label(string $date): string {
    $time = strtotime($date);
    return $time ? date('j F Y', $time) : 'School update';
}
function is_admin(): bool { return !empty($_SESSION['admin']); }
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verify_csrf(): void {
    $sent = $_POST['csrf'] ?? '';
    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        http_response_code(403); exit('Your session expired. Go back and try again.');
    }
}
function ensure_upload_directory(): void {
    $dir = STORAGE . '/uploads';
    if (!is_dir($dir)) mkdir($dir, 0750, true);
}
function save_upload(string $field, array $allowedMime, int $maxBytes): ?string {
    if (!isset($_FILES[$field]) || ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
    $file = $_FILES[$field];
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK || ($file['size'] ?? 0) > $maxBytes) throw new RuntimeException('The file could not be uploaded or is too large.');
    if (!is_uploaded_file($file['tmp_name'] ?? '')) throw new RuntimeException('Please choose a file from your device.');
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset($allowedMime[$mime])) throw new RuntimeException('Please upload a supported file type.');
    ensure_upload_directory();
    $name = bin2hex(random_bytes(16)) . '.' . $allowedMime[$mime];
    $destination = STORAGE . '/uploads/' . $name;
    if (!move_uploaded_file($file['tmp_name'], $destination)) throw new RuntimeException('The upload could not be saved. Check that storage/uploads is writable.');
    return 'storage/uploads/' . $name;
}
function require_admin(): void { if (!is_admin()) { header('Location: login.php'); exit; } }
