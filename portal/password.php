<?php
require __DIR__ . '/common.php';
$user=portal_require(['teacher','learner','parent']); $error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf(); $one=(string)($_POST['password']??''); $two=(string)($_POST['confirm']??'');
    if (strlen($one)<12) $error='Choose a password with at least 12 characters.';
    elseif (!hash_equals($one,$two)) $error='The passwords do not match.';
    else { $db=portal_db(); $hash=password_hash($one,PASSWORD_DEFAULT); $stmt=$db->prepare('UPDATE portal_users SET password_hash=?,must_change_password=0 WHERE id=?'); $stmt->bind_param('si',$hash,$user['id']); $stmt->execute(); header('Location: dashboard.php'); exit; }
}
?><!doctype html><html lang="en-ZA"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Set your password | Mohaladitwe</title><link rel="stylesheet" href="../style.css"></head><body class="admin-body"><main class="admin-card"><a class="brand" href="../index.php"><span class="crest">M</span><span><strong>Mohaladitwe</strong><small>LEARNER &amp; STAFF PORTAL</small></span></a><p class="eyebrow green">ACCOUNT SETUP</p><h1>Choose a new password</h1><p>This is your first sign-in. Set a private password with at least 12 characters.</p><?php if($error): ?><div class="form-error"><?= h($error) ?></div><?php endif; ?><form method="post" class="admin-form"><input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>"><label>New password<input type="password" name="password" minlength="12" required autocomplete="new-password"></label><label>Confirm password<input type="password" name="confirm" minlength="12" required autocomplete="new-password"></label><button class="button button-dark" type="submit">Save password</button></form></main></body></html>
