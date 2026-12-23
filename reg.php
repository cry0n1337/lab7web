<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (!empty($_SESSION['username'])) { header('Location: index.php'); exit; }
$errors=[]; $username='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $username=trim((string)($_POST['username']??''));
    $password=(string)($_POST['password']??'');
    $confirm=(string)($_POST['confirm']??'');
    if (!preg_match('/^[a-zA-Z0-9_.-]{3,24}$/',$username)) $errors[]='Логин: от 3 до 24 символов, латинские буквы и цифры.';
    if (strlen($password)<6) $errors[]='Пароль должен содержать не менее 6 символов.';
    if ($password!==$confirm) $errors[]='Пароли не совпадают.';
    if (find_user($username)) $errors[]='Такой логин уже зарегистрирован.';
    if (!$errors) {
        $users=read_users();
        $users[]=['username'=>$username,'password'=>password_hash($password,PASSWORD_DEFAULT),'last_page'=>'a.php','created_at'=>date('c')];
        if (write_users($users)) {
            session_regenerate_id(true); $_SESSION['username']=$username; $_SESSION['last_page']='a.php';
            header('Location: a.php'); exit;
        }
        $errors[]='Не удалось сохранить пользователя. Проверьте права на папку data.';
    }
}
$pageTitle='Регистрация'; require __DIR__.'/includes/header.php';
?>
<h1>Регистрация</h1><p class="lead">Создайте учебную учётную запись для доступа к страницам проекта.</p>
<div class="panel" style="max-width:520px">
<?php foreach($errors as $e): ?><div class="notice error"><?=h($e)?></div><?php endforeach; ?>
<form method="post">
<label>Логин</label><input name="username" value="<?=h($username)?>" required minlength="3" maxlength="24" autocomplete="username">
<label>Пароль</label><input type="password" name="password" required minlength="6" autocomplete="new-password">
<label>Повторите пароль</label><input type="password" name="confirm" required minlength="6" autocomplete="new-password">
<button type="submit">Создать аккаунт</button>
</form><p class="small">Уже зарегистрированы? <a href="login.php">Войти</a>.</p>
</div>
<?php require __DIR__.'/includes/footer.php'; ?>
