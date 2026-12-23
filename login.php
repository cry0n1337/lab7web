<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (!empty($_SESSION['username'])) { header('Location: index.php'); exit; }
$error=''; $username='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $username=trim((string)($_POST['username']??'')); $password=(string)($_POST['password']??'');
    $user=find_user($username);
    if ($user && password_verify($password,(string)$user['password'])) {
        session_regenerate_id(true); $_SESSION['username']=$user['username'];
        $_SESSION['last_page']=$user['last_page']??'a.php';
        header('Location: index.php'); exit;
    }
    $error='Неверный логин или пароль.';
}
$pageTitle='Вход'; require __DIR__.'/includes/header.php';
?>
<h1>Вход в проект</h1><p class="lead">Авторизуйтесь, чтобы открыть страницы A и B.</p>
<div class="panel" style="max-width:520px">
<?php if($error): ?><div class="notice error"><?=h($error)?></div><?php endif; ?>
<form method="post">
<label>Логин</label><input name="username" value="<?=h($username)?>" required autocomplete="username">
<label>Пароль</label><input type="password" name="password" required autocomplete="current-password">
<button type="submit">Войти</button>
</form><p class="small">Нет аккаунта? <a href="reg.php">Зарегистрироваться</a>.</p>
</div>
<?php require __DIR__.'/includes/footer.php'; ?>
