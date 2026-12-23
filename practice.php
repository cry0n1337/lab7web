<?php
require_once __DIR__ . '/includes/bootstrap.php'; require_auth();
$base=isset($_POST['base'])?(float)$_POST['base']:2; $exp=isset($_POST['exp'])?(int)$_POST['exp']:5; $powerResult=null; $powerError='';
if(isset($_POST['calc_power'])) { try { $powerResult=power_recursive($base,$exp); } catch(Throwable $e){$powerError=$e->getMessage();} }
$timeInput=(string)($_POST['time']??date('H:i')); $timeText='';
if(preg_match('/^(\d{1,2}):(\d{2})$/',$timeInput,$m) && (int)$m[1]<=23 && (int)$m[2]<=59) $timeText=format_russian_time((int)$m[1],(int)$m[2]);
$div3=[]; $i=0; while($i<=100){if($i%3===0)$div3[]=$i;$i++;}
$evenodd=[]; $i=0; do {$evenodd[]=$i===0?'0 — это ноль':$i.' — '.($i%2?'нечётное число':'чётное число');$i++;}while($i<=10);
ob_start(); for($i=0;$i<10;print($i.' '),$i++); $forOutput=ob_get_clean();
$regions=['Московская область'=>['Москва','Зеленоград','Клин'],'Ленинградская область'=>['Санкт-Петербург','Всеволожск','Павловск','Кронштадт'],'Рязанская область'=>['Рязань','Касимов','Скопин']];
$citiesK=[]; foreach($regions as $area=>$cities){foreach($cities as $city){if(preg_match('/^К/iu',$city))$citiesK[]=$city;}}
$sampleText=(string)($_POST['text']??'Привет, мир! Мариуполь'); $translit=transliterate_ru($sampleText); $slug=slug_from_russian($sampleText);
$pageTitle='Практические задания PHP'; require __DIR__.'/includes/header.php';
?>
<h1>Практические задания PHP</h1><p class="lead">Демонстрация основных конструкций языка PHP, рекурсии, массивов, строк и функций.</p>
<section class="panel"><h2>1. Рекурсивное возведение в степень</h2><form method="post" class="form-grid"><div><label>Число a</label><input type="number" step="any" name="base" value="<?=h($base)?>"></div><div><label>Степень n</label><input type="number" name="exp" value="<?=h($exp)?>"></div><div class="full"><button name="calc_power" value="1">Вычислить a в степени n</button></div></form><?php if($powerResult!==null):?><div class="notice success">Результат: <?=h($base)?>^<?=h($exp)?> = <strong><?=h($powerResult)?></strong></div><?php elseif($powerError):?><p class="error"><?=h($powerError)?></p><?php endif;?></section>
<section class="panel"><h2>2. Текущее время с правильными склонениями</h2><p>Сейчас: <strong><?=h(format_russian_time((int)date('G'),(int)date('i')))?></strong></p><form method="post" class="inline"><label for="time">Проверить время</label><input id="time" type="time" name="time" value="<?=h($timeInput)?>"><button>Показать</button></form><?php if($timeText):?><p class="notice">Выбрано: <?=h($timeText)?></p><?php endif;?></section>
<section class="panel"><h2>3. Цикл while: числа от 0 до 100, кратные 3</h2><div class="code-output"><?=h(implode(', ',$div3))?></div></section>
<section class="panel"><h2>4. Цикл do...while: чётность чисел от 0 до 10</h2><div class="code-output"><?=h(implode("\n",$evenodd))?></div></section>
<section class="panel"><h2>5. Цикл for без тела</h2><p>Числа от 0 до 9 выводятся в третьей части заголовка цикла:</p><div class="code-output"><?=h(trim($forOutput))?></div></section>
<section class="panel"><h2>6. Массив областей и городов</h2><?php foreach($regions as $area=>$cities):?><p><strong><?=h($area)?>:</strong> <?=h(implode(', ',$cities))?></p><?php endforeach;?></section>
<section class="panel"><h2>7. Только города на букву «К»</h2><p><?=h(implode(', ',$citiesK))?></p></section>
<section class="panel"><h2>8–9. Транслитерация и замена пробелов на подчёркивания</h2><form method="post"><label>Введите русский текст</label><input name="text" value="<?=h($sampleText)?>"><button>Преобразовать</button></form><p><strong>Транслитерация:</strong> <?=h($translit)?></p><p><strong>Строка для URL:</strong> <?=h($slug)?></p></section>
<?php require __DIR__.'/includes/footer.php'; ?>
