<?php
require 'includes/header.php';

$cart = $_SESSION['cart'] ?? [];

if (isset($_GET['remove'])) {
    $removeId = (int)$_GET['remove'];
    unset($_SESSION['cart'][$removeId]);
    redirect('cart.php');
}

if (isset($_GET['clear'])) {
    unset($_SESSION['cart']);
    redirect('cart.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    foreach (($_POST['qty'] ?? []) as $id => $qty) {
        $id = (int)$id;
        $qty = max(0, min(10, (int)$qty));
        if ($qty === 0) unset($_SESSION['cart'][$id]);
        else $_SESSION['cart'][$id] = $qty;
    }
    redirect('cart.php');
}

$items = [];
$subtotal = 0;

foreach ($cart as $id => $qty) {
    $st = $pdo->prepare('SELECT b.*, c.name category FROM bouquets b JOIN categories c ON c.id=b.category_id WHERE b.id=?');
    $st->execute([(int)$id]);
    if ($b = $st->fetch()) {
        $b['qty'] = (int)$qty;
        $b['sum'] = $b['qty'] * (float)$b['price'];
        $subtotal += $b['sum'];
        $items[] = $b;
    }
}

$delivery = $subtotal > 0 && $subtotal < 5000 ? 300 : 0;
$total = $subtotal + $delivery;

if (isset($_POST['checkout']) && is_logged() && $items) {
    $pdo->prepare('INSERT INTO orders(user_id,total,status,delivery_address) VALUES(?,?,?,?)')
        ->execute([$_SESSION['user']['id'], $total, 'Новый', $_SESSION['user']['address'] ?? '']);
    $oid = $pdo->lastInsertId();

    foreach ($items as $it) {
        $pdo->prepare('INSERT INTO order_items(order_id,bouquet_id,quantity,price) VALUES(?,?,?,?)')
            ->execute([$oid, $it['id'], $it['qty'], $it['price']]);
    }

    unset($_SESSION['cart']);
    redirect('profile.php?success=order');
}
?>

<section class="cart-hero">
  <p class="eyebrow">Оформление заказа</p>
  <h1>Корзина</h1>
  <p>Проверьте выбранные букеты перед оформлением заказа.</p>
</section>

<section class="cart-shell">
  <?php if (!$items): ?>
    <div class="empty-cart-card">
      <span>♡</span>
      <h2>Ваша корзина пуста</h2>
      <p>Выберите понравившийся букет в нашем каталоге, и он появится здесь.</p>
      <a class="btn" href="catalog.php">Перейти в каталог</a>
    </div>
  <?php else: ?>
    <form method="post" class="cart-layout">
      <div class="cart-items-card">
        <div class="cart-table-head">
          <span>Букет</span>
          <span>Количество</span>
          <span>Стоимость</span>
        </div>

        <?php foreach ($items as $it): ?>
          <div class="cart-item-row">
            <div class="cart-product-info">
              <img src="<?= e($it['image']) ?>" alt="<?= e($it['name']) ?>">
              <div>
                <small><?= e($it['category']) ?></small>
                <h3><?= e($it['name']) ?></h3>
                <p><?= number_format($it['price'], 0, ' ', ' ') ?> ₽</p>
                <a href="cart.php?remove=<?= (int)$it['id'] ?>">Удалить</a>
              </div>
            </div>
            <div class="cart-qty-box">
              <input type="number" name="qty[<?= (int)$it['id'] ?>]" min="0" max="10" value="<?= (int)$it['qty'] ?>">
            </div>
            <div class="cart-item-total"><?= number_format($it['sum'], 0, ' ', ' ') ?> ₽</div>
          </div>
        <?php endforeach; ?>

        <div class="cart-actions-row">
          <a class="btn outline" href="catalog.php">Продолжить покупки</a>
          <button class="btn light-gold" name="update_cart" type="submit">Обновить корзину</button>
        </div>
      </div>

      <aside class="order-summary-card">
        <p class="eyebrow">Ваш заказ</p>
        <h2>Итого</h2>
        <div class="summary-line"><span>Стоимость товаров</span><b><?= number_format($subtotal, 0, ' ', ' ') ?> ₽</b></div>
        <div class="summary-line"><span>Доставка</span><b><?= $delivery ? number_format($delivery, 0, ' ', ' ') . ' ₽' : 'Бесплатно' ?></b></div>
        <div class="summary-line muted-line"><span>Гарантия свежести</span><b>7 дней</b></div>
        <div class="summary-total"><span>Итого</span><strong><?= number_format($total, 0, ' ', ' ') ?> ₽</strong></div>

        <?php if (is_logged()): ?>
          <a class="btn checkout-btn" href="checkout.php">Оформить заказ</a>
        <?php else: ?>
          <a class="btn checkout-btn" href="login.php">Войти для оформления заказа</a>
          <p class="summary-note">Войдите в аккаунт, чтобы оформить заказ и сохранить его в истории покупок.</p>
        <?php endif; ?>

        <a class="clear-link" href="cart.php?clear=1">Очистить корзину</a>
      </aside>
    </form>
  <?php endif; ?>
</section>

<?php require 'includes/footer.php'; ?>
