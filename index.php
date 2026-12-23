<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (empty($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
$page = $_SESSION['last_page'] ?? (current_user()['last_page'] ?? 'a.php');
if (!in_array($page, ['a.php','b.php'], true)) $page = 'a.php';
header('Location: ' . $page);
exit;
