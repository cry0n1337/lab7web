<?php
require_once __DIR__ . '/includes/bootstrap.php'; require_auth(); set_last_page('b.php');
$pageTitle='Страница B — ЧистоДом'; require __DIR__.'/includes/header.php';
$products=[['Универсальный спрей','Средство для ежедневной уборки',249],['Гель для стирки','Для цветных и светлых тканей',499],['Средство для посуды','Удаляет жир и загрязнения',179],['Очиститель стекла','Для окон и зеркал',219]];
?>
<div class="hero"><span class="tag">Страница B • макет лабораторной №2</span><h1>ЧистоДом — магазин бытовой химии</h1><p class="lead">Каталог товаров для чистоты и ухода за домом.</p></div>
<div class="grid">
<?php foreach($products as $product): ?><article class="card"><span class="tag">Товар</span><h2><?=h($product[0])?></h2><p><?=h($product[1])?></p><strong><?=number_format($product[2],0,',',' ')?> ₽</strong></article><?php endforeach; ?>
</div>
<div class="panel"><h2>Информация о странице</h2><p>Эта страница повторяет общий подход к каталогу интернет-магазина из лабораторной работы №2. Для демонстрации используются тестовые карточки и цены.</p><div class="actions"><a class="button" href="a.php">Перейти на страницу A</a><a class="button secondary" href="settings.php">Изменить тему</a></div></div>
<?php require __DIR__.'/includes/footer.php'; ?>
