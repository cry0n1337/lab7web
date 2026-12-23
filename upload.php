<?php
require_once __DIR__ . '/includes/bootstrap.php'; require_auth();
$message=''; $error=''; $original=''; $saved='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!isset($_FILES['user_file']) || $_FILES['user_file']['error']===UPLOAD_ERR_NO_FILE) $error='Выберите файл.';
 elseif($_FILES['user_file']['error']!==UPLOAD_ERR_OK) $error='При загрузке произошла ошибка (код '.(int)$_FILES['user_file']['error'].').';
 elseif($_FILES['user_file']['size']>8*1024*1024) $error='Размер файла не должен превышать 8 МБ.';
 else {
  $original=basename((string)$_FILES['user_file']['name']); $ext=strtolower(pathinfo($original,PATHINFO_EXTENSION));
  $allowed=['pdf','png','jpg','jpeg','txt','docx','zip'];
  if(!in_array($ext,$allowed,true)) $error='Разрешены только PDF, PNG, JPG, TXT, DOCX и ZIP.';
  else {
   $dir=__DIR__.'/uploads'; if(!is_dir($dir)) mkdir($dir,0755,true);
   $saved=bin2hex(random_bytes(8)).'.'.$ext;
   if(move_uploaded_file($_FILES['user_file']['tmp_name'],$dir.'/'.$saved)) $message='Файл успешно загружен.'; else $error='Не удалось сохранить файл. Проверьте права на папку uploads.';
  }
 }
}
$pageTitle='Загрузка файла'; require __DIR__.'/includes/header.php';
?>
<h1>Загрузка файла на сервер</h1><p class="lead">Разрешённые форматы: PDF, PNG, JPG, TXT, DOCX и ZIP. Максимальный размер — 8 МБ.</p>
<div class="panel" style="max-width:650px"><?php if($message):?><div class="notice success"><?=h($message)?><br>Имя загруженного файла: <strong><?=h($original)?></strong><br>Файл сохранён под именем: <code><?=h($saved)?></code></div><?php endif;?><?php if($error):?><div class="notice error"><?=h($error)?></div><?php endif;?>
<form method="post" enctype="multipart/form-data"><label>Выберите файл</label><input type="file" name="user_file" required accept=".pdf,.png,.jpg,.jpeg,.txt,.docx,.zip"><button type="submit">Загрузить на сервер</button></form></div>
<?php require __DIR__.'/includes/footer.php'; ?>
