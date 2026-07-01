<?php
require 'includes/header.php';

if(!is_logged()) redirect('login.php');
$u = $_SESSION['user'];

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $pdo->prepare('UPDATE users SET full_name=?, phone=?, address=? WHERE id=?')
        ->execute([$_POST['full_name'], $_POST['phone'], $_POST['address'], $u['id']]);
    $st = $pdo->prepare('SELECT * FROM users WHERE id=?');
    $st->execute([$u['id']]);
    $_SESSION['user'] = $st->fetch();
    redirect('profile.php');
}

$orders = $pdo->prepare('SELECT * FROM orders WHERE user_id=? ORDER BY id DESC');
$orders->execute([$u['id']]);
?>

<?php if(isset($_GET['success'])): ?>
<div class="success-banner">✓ Заказ успешно оформлен. Мы скоро свяжемся с вами.</div>
<?php endif; ?>

<section class="section">
  <div class="section-head">
    <p class="eyebrow">Личный кабинет</p>
    <h2>Мой профиль</h2>
    <p>Управляйте личными данными и просматривайте историю заказов.</p>
  </div>

  <div class="profile-layout">
    <div class="panel profile-card">
      <h2>Мои данные</h2>
      <form method="post">
        <label>ФИО</label>
        <input name="full_name" value="<?= e($u['full_name']) ?>">
        <label>Телефон</label>
        <input name="phone" value="<?= e($u['phone']) ?>">
        <label>Адрес доставки</label>
        <input name="address" value="<?= e($u['address']) ?>">
        <button class="btn">Сохранить изменения</button>
      </form>
    </div>

    <div class="panel orders-card">
      <h2>Мои заказы</h2>
      <div class="admin-table-scroll">
        <table class="table">
          <tr><th>ID</th><th>Итого</th><th>Статус</th><th>Дата</th></tr>
          <?php foreach($orders as $o): ?>
            <tr>
              <td>#<?= $o['id'] ?></td>
              <td><?= number_format($o['total'], 0, ' ', ' ') ?> ₽</td>
              <td><span class="order-status <?= strtolower($o['status']) ?>"><?= e($o['status']) ?></span></td>
              <td><?= e(date('d.m.Y H:i', strtotime($o['created_at']))) ?></td>
            </tr>
          <?php endforeach; ?>
        </table>
      </div>
    </div>
  </div>
</section>

<?php require 'includes/footer.php'; ?>
