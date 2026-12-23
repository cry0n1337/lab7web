<?php
require_once __DIR__ . '/includes/bootstrap.php'; require_auth();
$message='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $style=(string)($_POST['style']??'default');
    if (in_array($style,['default','dark','blue'],true)) {
        setcookie('site_style',$style,['expires'=>time()+60*60*24*365,'path'=>'/','samesite'=>'Lax']);
        $_COOKIE['site_style']=$style; $message='Настройки сохранены в cookie.';
    }
}
$pageTitle='Настройки оформления'; require __DIR__.'/includes/header.php';
?>
<h1>Настройки оформления</h1>
<div class="panel" style="max-width:620px"><p>Выберите один из трёх вариантов оформления. Выбор сохраняется в cookie и применяется на остальных страницах сайта.</p>
<?php if($message): ?><div class="notice success"><?=h($message)?></div><?php endif; ?>
<form method="post"><label>Тема сайта</label><select name="style">
<option value="default" <?=current_style()==='default'?'selected':''?>>Светлая</option>
<option value="dark" <?=current_style()==='dark'?'selected':''?>>Тёмная</option>
<option value="blue" <?=current_style()==='blue'?'selected':''?>>Синяя</option>
</select><button type="submit">Сохранить оформление</button></form></div>
<?php require __DIR__.'/includes/footer.php'; ?>
