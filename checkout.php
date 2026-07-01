<?php
require 'includes/header.php';

if (!is_logged()) redirect('login.php');

$cart = $_SESSION['cart'] ?? [];
if (!$cart) redirect('cart.php');

$items = [];
$subtotal = 0;
foreach ($cart as $id => $qty) {
  $st = $pdo->prepare('SELECT * FROM bouquets WHERE id=?');
  $st->execute([(int)$id]);
  if ($b = $st->fetch()) {
    $b['qty'] = max(1, (int)$qty);
    $b['sum'] = $b['qty'] * (float)$b['price'];
    $subtotal += $b['sum'];
    $items[] = $b;
  }
}
$delivery = $subtotal > 0 && $subtotal < 5000 ? 300 : 0;
$total = $subtotal + $delivery;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $address = trim($_POST['address'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $comment = trim($_POST['comment'] ?? '');
  $deliveryAddress = $address . ($phone ? ' | Телефон: '.$phone : '') . ($comment ? ' | Комментарий: '.$comment : '');

  $stmt = $pdo->prepare('INSERT INTO orders (user_id,total,status,delivery_address) VALUES (?, ?, ?, ?)');
  $stmt->execute([$_SESSION['user']['id'], $total, 'Новый', $deliveryAddress]);
  $orderId = $pdo->lastInsertId();

  foreach ($items as $item) {
    $stmt = $pdo->prepare('INSERT INTO order_items (order_id,bouquet_id,quantity,price) VALUES (?, ?, ?, ?)');
    $stmt->execute([$orderId, $item['id'], $item['qty'], $item['price']]);
  }
  unset($_SESSION['cart']);
  redirect('profile.php?success=order');
}
?>

<section class="cart-hero">
  <p class="eyebrow">Безопасное оформление</p>
  <h1>Оформление заказа</h1>
  <p>Заполните данные доставки, и наши флористы подготовят ваш букет с особым вниманием.</p>
</section>

<section class="checkout-shell">
  <form method="post" class="checkout-form">
    <h2>Данные доставки</h2>
    <label>Телефон</label>
    <input type="text" name="phone" required placeholder="+7 (___) ___-__-__">
    <label>Адрес доставки</label>
    <input type="text" name="address" required placeholder="Город, улица, дом, квартира">
    <label>Комментарий</label>
    <textarea name="comment" placeholder="Удобное время доставки, текст открытки и другие пожелания"></textarea>
    <button class="btn">Подтвердить заказ</button>
  </form>

  <div class="checkout-summary">
    <h2>Ваш заказ</h2>
    <?php foreach($items as $item): ?>
      <div class="checkout-item">
        <span><?= e($item['name']) ?> × <?= (int)$item['qty'] ?></span>
        <b><?= number_format($item['sum'], 0, ' ', ' ') ?> ₽</b>
      </div>
    <?php endforeach; ?>
    <div class="checkout-item"><span>Доставка</span><b><?= $delivery ? number_format($delivery, 0, ' ', ' ') . ' ₽' : 'Бесплатно' ?></b></div>
    <div class="checkout-total"><span>Итого</span><strong><?= number_format($total, 0, ' ', ' ') ?> ₽</strong></div>
  </div>
</section>

<?php require 'includes/footer.php'; ?>
