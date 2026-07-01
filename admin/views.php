<?php
require '_header.php';
$views = ['view_featured_bouquets','view_order_details','view_bouquet_composition','view_reviews','view_sales_by_category'];
$viewNames = [
  'view_featured_bouquets'=>'Популярные букеты',
  'view_order_details'=>'Детали заказов',
  'view_bouquet_composition'=>'Состав букетов',
  'view_reviews'=>'Отзывы',
  'view_sales_by_category'=>'Продажи по категориям'
];
?>
<section class="admin-hero">
  <p class="eyebrow">SQL Views</p>
  <h1>Представления базы данных</h1>
  <p>Данные из SQL-представлений выводятся только для просмотра.</p>
</section>
<?php foreach($views as $v): $rows=$pdo->query("SELECT * FROM `$v` LIMIT 100")->fetchAll(); ?>
  <div class="panel admin-data-panel" style="margin-bottom:28px">
    <div class="admin-panel-head"><h2><?= e($viewNames[$v] ?? $v) ?></h2><span><?= e($v) ?></span></div>
    <div class="admin-table-scroll">
      <table class="table admin-lux-table">
        <?php if($rows): ?>
          <tr><?php foreach(array_keys($rows[0]) as $h):?><th><?=e($h)?></th><?php endforeach;?></tr>
          <?php foreach($rows as $r):?><tr><?php foreach($r as $cell):?><td><?=e($cell)?></td><?php endforeach;?></tr><?php endforeach; ?>
        <?php else: ?>
          <tr><td>Нет данных</td></tr>
        <?php endif; ?>
      </table>
    </div>
  </div>
<?php endforeach; ?>
<?php require '_footer.php'; ?>
