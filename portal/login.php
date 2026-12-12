<?php
require __DIR__ . '/common.php';
if (is_admin()) { header('Location: manage.php'); exit; }
if (portal_user()) { header('Location: dashboard.php'); exit; }
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    try {
        $db=portal_db(); $username=trim((string)($_POST['username']??'')); $password=(string)($_POST['password']??'');
        $stmt=$db->prepare('SELECT id,password_hash,must_change_password FROM portal_users WHERE username=? AND active=1 LIMIT 1');
        $stmt->bind_param('s',$username); $stmt->execute(); $account=$stmt->get_result()->fetch_assoc();
        if ($account && password_verify($password,$account['password_hash'])) {
            session_regenerate_id(true); $_SESSION['portal_user_id']=(int)$account['id'];
            header('Location: '.((int)$account['must_change_password']?'password.php':'dashboard.php')); exit;
        }
        $error='Username or password not recognised.';
    } catch(Throwable $e) { $error='The portal database is not ready. Ask school staff to import portal/schema.sql in phpMyAdmin and check portal/config.php.'; }
}
?><!doctype html><html lang="en-ZA"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Portal sign in | Mohaladitwe</title><link rel="stylesheet" href="../style.css"></head><body class="admin-body"><main class="admin-card"><a class="brand" href="../index.php"><span class="crest">M</span><span><strong>Mohaladitwe</strong><small>LEARNER &amp; STAFF PORTAL</small></span></a><p class="eyebrow green">PRIVATE PORTAL</p><h1>Sign in</h1><p>For admitted learners, linked parents and school staff. Accounts are issued by the school.</p><?php if($error): ?><div class="form-error"><?= h($error) ?></div><?php endif; ?><form method="post" class="admin-form"><input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>"><label>Username<input name="username" required autocomplete="username"></label><label>Password<input type="password" name="password" required autocomplete="current-password"></label><button class="button button-dark" type="submit">Sign in to portal</button></form><a class="back-link" href="../index.php">← Back to school website</a><p class="portal-help">Need access? Contact the school office. Accounts are created and approved by staff.</p></main></body></html>
