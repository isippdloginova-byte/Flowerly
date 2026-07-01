<?php
require '_header.php';

$stats = [
  'Заказы' => $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn(),
  'Продажи' => $pdo->query('SELECT COALESCE(SUM(total),0) FROM orders')->fetchColumn(),
  'Клиенты' => $pdo->query('SELECT COUNT(*) FROM users WHERE role_id=2')->fetchColumn(),
  'Букеты' => $pdo->query('SELECT COUNT(*) FROM bouquets')->fetchColumn()
];
?>

<section class="admin-hero">
  <p class="eyebrow">Админ-панель Fleuré</p>
  <h1>Панель управления</h1>
  <p>Управляйте букетами, заказами, клиентами и представлениями базы данных.</p>
</section>

<div class="dashboard luxury-dashboard">
  <?php foreach($stats as $k=>$v): ?>
    <div class="stat luxury-stat">
      <p><?= e($k) ?></p>
      <h2><?= is_numeric($v) ? number_format($v,0,' ',' ') : e($v) ?></h2>
      <span>Обновлено сейчас</span>
    </div>
  <?php endforeach; ?>
</div>

<div class="admin-dashboard-grid">
  <div class="panel luxury-panel">
    <h2>Статистика продаж</h2>
    <div class="admin-chart">
      <div style="height:45%"></div><div style="height:70%"></div><div style="height:55%"></div><div style="height:88%"></div><div style="height:62%"></div><div style="height:78%"></div>
    </div>
  </div>

  <div class="panel luxury-panel">
    <h2>Последние заказы</h2>
    <div class="admin-table-scroll">
      <table class="table admin-lux-table">
        <tr><th>ID</th><th>Клиент</th><th>Итого</th><th>Статус</th></tr>
        <?php foreach($pdo->query('SELECT o.*,u.full_name FROM orders o JOIN users u ON u.id=o.user_id ORDER BY o.id DESC LIMIT 8') as $o): ?>
          <tr>
            <td>#<?= $o['id'] ?></td>
            <td><?= e($o['full_name']) ?></td>
            <td><?= number_format($o['total'],0,' ',' ') ?> ₽</td>
            <td><span class="admin-status"><?= e($o['status']) ?></span></td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div>
</div>

<?php require '_footer.php'; ?>
