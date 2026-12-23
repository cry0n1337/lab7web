<?php
require_once __DIR__ . '/includes/bootstrap.php'; require_auth();
$rows=read_group_rows(); $group=trim((string)($_GET['group']??'ИВТ-2')); $query=trim((string)($_GET['q']??''));
$filtered=array_values(array_filter($rows,function($r)use($group,$query){$matchGroup=$group===''||$r['group']===$group;$full=$r['surname'].' '.$r['name'].' '.$r['patronymic'];$matchName=$query===''||(preg_match('/'.preg_quote($query,'/').'/iu',$full)===1);return $matchGroup&&$matchName;}));
$countRequested=isset($_GET['count']);
$pageTitle='Список группы'; require __DIR__.'/includes/header.php';
?>
<h1>Список группы</h1><p class="lead">Данные берутся из файла <code>data/groups.csv</code>. Excel-шаблон groups.xlsx находится в корне проекта.</p>
<div class="panel"><form method="get" class="form-grid"><div><label>Группа</label><select name="group"><option value="">Все группы</option><option value="ИВТ-2" <?=$group==='ИВТ-2'?'selected':''?>>ИВТ-2</option></select></div><div><label>Фильтр по имени или фамилии</label><input name="q" value="<?=h($query)?>" placeholder="Например, Калинин"></div><div class="full actions"><button type="submit">Найти</button><button type="submit" name="count" value="1">Посчитать участников</button><a class="button secondary" href="groups.php">Сбросить</a></div></form></div>
<?php if($countRequested):?><div class="notice success">Количество участников по выбранному фильтру: <strong><?=count($filtered)?></strong></div><?php endif;?>
<table><thead><tr><th>№</th><th>Группа</th><th>Фамилия</th><th>Имя</th><th>Отчество</th><th>Примечание</th></tr></thead><tbody>
<?php if(!$filtered):?><tr><td colspan="6">Записи не найдены.</td></tr><?php else: foreach($filtered as $i=>$r):?><tr><td><?=$i+1?></td><td><?=h($r['group'])?></td><td><?=h($r['surname'])?></td><td><?=h($r['name'])?></td><td><?=h($r['patronymic'])?></td><td><?=h($r['note'])?></td></tr><?php endforeach; endif;?>
</tbody></table><p class="small muted">Прочерк (—) означает, что сведения об участнике не указаны.</p>
<?php require __DIR__.'/includes/footer.php'; ?>
