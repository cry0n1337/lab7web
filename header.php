<?php
require_once __DIR__ . '/bootstrap.php';
$pageTitle = $pageTitle ?? 'Лабораторная работа №7';
$style = current_style();
?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h($pageTitle) ?></title>
  <link rel="stylesheet" href="assets/css/main.css">
  <link rel="stylesheet" href="assets/css/theme-<?= h($style) ?>.css">
</head>
<body>
<header class="site-header">
  <div class="container header-row">
    <a class="brand" href="index.php">PHP • ЛР7</a>
    <nav class="main-nav">
      <?php if (!empty($_SESSION['username'])): ?>
        <a href="index.php">Главная</a>
        <a href="a.php">Страница A</a>
        <a href="b.php">Страница B</a>
        <a href="practice.php">Задания</a>
        <a href="calculator.php">Калькулятор</a>
        <a href="upload.php">Загрузка</a>
        <a href="groups.php">Группы</a>
        <a href="settings.php">Настройки</a>
        <a href="logout.php">Выход</a>
      <?php else: ?>
        <a href="login.php">Вход</a><a href="reg.php">Регистрация</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main class="container page-content">
