<?php
require __DIR__ . '/common.php';
if (is_admin()) { header('Location: ../admin/logout.php'); exit; }
unset($_SESSION['portal_user_id']); header('Location: login.php'); exit;
