<?php
require_once dirname(__DIR__) . '/includes/site.php';
require_once __DIR__ . '/config.php';

function portal_db(): mysqli {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $db = new mysqli(PORTAL_DB_HOST, PORTAL_DB_USER, PORTAL_DB_PASS, PORTAL_DB_NAME);
    $db->set_charset('utf8mb4');
    $db->query("SET time_zone = '+02:00'");
    return $db;
}
function portal_user(): ?array {
    if (empty($_SESSION['portal_user_id'])) return null;
    static $user = null;
    if ($user !== null) return $user;
    try {
        $stmt = portal_db()->prepare('SELECT id, username, full_name, role, must_change_password, active FROM portal_users WHERE id = ? LIMIT 1');
        $stmt->bind_param('i', $_SESSION['portal_user_id']); $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc() ?: null;
        if (!$user || !(int)$user['active']) { unset($_SESSION['portal_user_id']); return null; }
        return $user;
    } catch (Throwable $e) { return null; }
}
function portal_require(array $roles): array {
    if (is_admin()) {
        if (in_array('admin',$roles,true)) return ['id'=>0, 'full_name'=>'School administrator', 'role'=>'admin', 'username'=>'admin'];
        header('Location: manage.php'); exit;
    }
    $user = portal_user();
    if (!$user) { header('Location: login.php'); exit; }
    if ((int)$user['must_change_password'] && basename($_SERVER['SCRIPT_NAME']) !== 'password.php') { header('Location: password.php'); exit; }
    if (!in_array($user['role'], $roles, true)) { http_response_code(403); exit('You do not have access to this page.'); }
    return $user;
}
function portal_lang(): string { return site_lang(); }
function portal_text(array $row, string $field): string {
    $suffix = portal_lang() === 'st' ? '_st' : '_en';
    return (string)($row[$field . $suffix] ?? $row[$field . '_en'] ?? '');
}
function portal_flash(?string $message = null): ?string {
    if ($message !== null) { $_SESSION['portal_flash'] = $message; return null; }
    $value = $_SESSION['portal_flash'] ?? null; unset($_SESSION['portal_flash']); return $value;
}
function portal_header(string $title, array $user): void {
    $lang = site_lang();
    ?><!doctype html><html lang="<?= $lang==='st'?'st-ZA':'en-ZA' ?>"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= h($title) ?> | Mohaladitwe Portal</title><link rel="stylesheet" href="../style.css"></head><body class="portal-body"><header class="portal-head"><div class="wrap portal-head-inner"><a class="brand" href="dashboard.php"><span class="crest">M</span><span><strong>Mohaladitwe</strong><small><?= t('LEARNER & STAFF PORTAL','PORTALE EA BAITHUTI LE BASEBETSI') ?></small></span></a><div class="portal-nav"><span><?= h($user['full_name']) ?> · <?= h(ucfirst($user['role'])) ?></span><a href="../index.php"><?= t('School website','Webosaete ea sekolo') ?></a><a href="logout.php"><?= t('Sign out','Tsoa') ?></a><span class="language-switch"><a href="?lang=en">English</a> | <a href="?lang=st">Sesotho</a></span></div></div></header><?php
}
function portal_footer(): void { echo '</body></html>'; }
