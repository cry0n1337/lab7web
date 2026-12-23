<?php
require_once __DIR__ . '/includes/bootstrap.php'; require_auth();
if(!isset($_SESSION['calculator'])) $_SESSION['calculator']=['a'=>'','b'=>'','operation'=>'+','result'=>null,'error'=>''];
$calc=&$_SESSION['calculator'];
if($_SERVER['REQUEST_METHOD']==='POST'){
 $calc['a']=(string)($_POST['a']??''); $calc['b']=(string)($_POST['b']??''); $calc['operation']=(string)($_POST['operation']??'+'); $calc['error']=''; $calc['result']=null;
 if(!is_numeric($calc['a']) || !is_numeric($calc['b'])) $calc['error']='Введите два числа.';
 else { $a=(float)$calc['a']; $b=(float)$calc['b']; switch($calc['operation']){case '+':$calc['result']=$a+$b;break;case '-':$calc['result']=$a-$b;break;case '*':$calc['result']=$a*$b;break;case '/':if($b==0)$calc['error']='На ноль делить нельзя.';else $calc['result']=$a/$b;break;default:$calc['error']='Неизвестная операция.';} }
}
$pageTitle='Калькулятор'; require __DIR__.'/includes/header.php';
?>
<h1>Калькулятор</h1><p class="lead">Операция выбирается нажатием соответствующей кнопки. Введённые числа и результат сохраняются в сессии.</p>
<div class="panel" style="max-width:620px"><form method="post"><div class="form-grid"><div><label>Первое число</label><input name="a" type="number" step="any" value="<?=h($calc['a'])?>" required></div><div><label>Второе число</label><input name="b" type="number" step="any" value="<?=h($calc['b'])?>" required></div></div><p>Выберите операцию:</p><div class="actions"><?php foreach(['+','-','*','/'] as $op):?><button name="operation" value="<?=h($op)?>" type="submit"><?=h($op)?></button><?php endforeach;?></div></form>
<?php if($calc['error']):?><div class="notice error"><?=h($calc['error'])?></div><?php elseif($calc['result']!==null):?><div class="notice success"><strong><?=h($calc['a'])?> <?=h($calc['operation'])?> <?=h($calc['b'])?> = <?=h($calc['result'])?></strong></div><?php endif;?></div>
<?php require __DIR__.'/includes/footer.php'; ?>
