<?php
require dirname(__DIR__) . '/includes/site.php';
if (is_admin()) { header('Location: dashboard.php'); exit; }
$usersFile = STORAGE . '/private/admin.json';
$setup = !is_file($usersFile);
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    if ($setup) {
        if ($username === '' || strlen($password) < 12) $error = 'Choose a username and a password with at least 12 characters.';
        else {
            if (!is_dir(dirname($usersFile))) mkdir(dirname($usersFile), 0750, true);
            $saved = file_put_contents($usersFile, json_encode(['username'=>$username, 'password'=>password_hash($password, PASSWORD_DEFAULT)]), LOCK_EX);
            if ($saved === false) $error = 'Could not save the staff account. Check that storage/private is writable.';
            else { session_regenerate_id(true); $_SESSION['admin'] = true; header('Location: dashboard.php'); exit; }
        }
    } else {
        $user = json_decode((string)file_get_contents($usersFile), true) ?: [];
        if (hash_equals((string)($user['username'] ?? ''), $username) && password_verify($password, (string)($user['password'] ?? ''))) {
            session_regenerate_id(true); $_SESSION['admin'] = true; header('Location: dashboard.php'); exit;
        }
        $error = 'The username or password was not recognised.';
    }
}
?><!doctype html><html lang="en-ZA"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Staff access | Mohaladitwe</title><link rel="stylesheet" href="../style.css"></head><body class="admin-body"><main class="admin-card"><a class="brand" href="../index.php"><span class="crest">M</span><span><strong>Mohaladitwe</strong><small>SECONDARY SCHOOL</small></span></a><p class="eyebrow green"><?= $setup ? 'FIRST-TIME SETUP' : 'STAFF AREA' ?></p><h1><?= $setup ? 'Create staff access' : 'Welcome back' ?></h1><p><?= $setup ? 'Set the staff username and password that will protect school updates and photo uploads.' : 'Sign in to manage school news, gallery photos and notices.' ?></p><?php if ($error): ?><div class="form-error"><?= h($error) ?></div><?php endif; ?><form method="post" class="admin-form"><input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>"><label>Username<input name="username" required autocomplete="username" value="<?= h((string)($_POST['username'] ?? '')) ?>"></label><label>Password<input name="password" type="password" required autocomplete="<?= $setup?'new-password':'current-password' ?>" <?= $setup?'minlength="12"':'' ?>></label><?php if ($setup): ?><small>Use at least 12 characters and keep it somewhere safe.</small><?php endif; ?><button class="button button-dark" type="submit"><?= $setup ? 'Create staff account' : 'Sign in' ?></button></form><a class="back-link" href="../index.php">← Back to school website</a></main></body></html>
