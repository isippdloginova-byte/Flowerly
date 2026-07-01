<?php
require 'includes/header.php';

$id = (int)($_GET['id'] ?? 1);
$st = $pdo->prepare('SELECT b.*, c.name category FROM bouquets b JOIN categories c ON c.id=b.category_id WHERE b.id=?');
$st->execute([$id]);
$b = $st->fetch();

if (!$b) {
    $st = $pdo->query('SELECT b.*, c.name category FROM bouquets b JOIN categories c ON c.id=b.category_id ORDER BY b.id LIMIT 1');
    $b = $st->fetch();
    $id = (int)$b['id'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $qty = max(1, min(10, (int)($_POST['qty'] ?? 1)));
    $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + $qty;
    redirect('cart.php');
}

$flowers = $pdo->prepare('SELECT f.*, bf.quantity FROM bouquet_flowers bf JOIN flowers f ON f.id=bf.flower_id WHERE bf.bouquet_id=?');
$flowers->execute([$id]);
$flowerRows = $flowers->fetchAll();
$firstFlower = $flowerRows[0]['name'] ?? 'rose';
?>

<section class="product-luxury-shell">
  <div class="product-breadcrumb">
    <a href="index.php">Главная</a>
    <span>/</span>
    <a href="catalog.php">Каталог</a>
    <span>/</span>
    <strong><?= e($b['name']) ?></strong>
  </div>

  <div class="product-luxury-card">
    <div class="product-gallery">
      <div class="product-main-photo">
        <span class="product-badge">Хит продаж</span>
        <img src="<?= e($b['image']) ?>" alt="<?= e($b['name']) ?>">
      </div>
      <div class="product-thumbs">
        <img src="<?= e($b['image']) ?>" alt="<?= e($b['name']) ?>">
        <img src="https://images.unsplash.com/photo-1561181286-d3fee7d55364?auto=format&fit=crop&w=600&q=80" alt="Упаковка букета">
        <img src="https://images.unsplash.com/photo-1525310072745-f49212b5ac6d?auto=format&fit=crop&w=600&q=80" alt="Свежие цветы">
      </div>
    </div>

    <div class="product-info-luxury">
      <p class="eyebrow"><?= e($b['category']) ?></p>
      <h1><?= e($b['name']) ?></h1>

      <div class="product-rating">
        <span>★★★★★</span>
        <small>4.9 / 5 • Авторская композиция</small>
      </div>

      <p class="product-price-luxury"><?= number_format($b['price'], 0, ' ', ' ') ?> ₽</p>
      <p class="product-desc-luxury"><?= e($b['description']) ?></p>

      <div class="product-options">
        <p>Размер</p>
        <div class="size-buttons">
          <label><input type="radio" name="size" checked> <span>Стандарт</span></label>
          <label><input type="radio" name="size"> <span>Люкс</span></label>
          <label><input type="radio" name="size"> <span>Премиум</span></label>
        </div>
      </div>

      <div class="composition-box">
        <h3>Состав букета</h3>
        <ul>
          <?php foreach ($flowerRows as $f): ?>
            <li>
              <span><?= e($f['name']) ?></span>
              <b><?= e($f['quantity']) ?> шт.</b>
              <small><?= e($f['care']) ?></small>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <form method="post" class="product-buy-row">
        <div class="qty-control">
          <label>Количество</label>
          <input type="number" name="qty" value="1" min="1" max="10">
        </div>
        <button class="btn" type="submit">Добавить в корзину</button>
        <a class="wishlist-btn" href="#" onclick="return false;">♡</a>
      </form>

      <div class="product-service-row">
        <div><b>Бесплатная доставка</b><span>При заказе от 5 000 ₽</span></div>
        <div><b>Свежие цветы</b><span>Ежедневный отбор флористами</span></div>
        <div><b>Безопасная оплата</b><span>Защищённое оформление заказа</span></div>
      </div>
    </div>
  </div>

  <div class="product-tabs-luxury">
    <div class="tab-panel-luxury">
      <h2>Описание</h2>
      <p>Этот букет создан для особенных моментов: дней рождения, романтических встреч, семейных праздников и изысканных подарков. Каждая композиция оформляется вручную с использованием свежих сезонных цветов и премиальной упаковки.</p>
    </div>
    <div class="tab-panel-luxury">
      <h2>Доставка</h2>
      <p>Мы осуществляем доставку в день заказа. Все букеты перевозятся в специальной защитной упаковке, чтобы сохранить свежесть и идеальный внешний вид.</p>
    </div>
    <div class="tab-panel-luxury api-care-card">
      <h2>Уход за цветами</h2>
      <p>Получите рекомендации по уходу за цветами, входящими в состав этого букета, используя подключённый Plant API.</p>
      <a class="btn outline" href="api_page.php?flower=<?= urlencode($firstFlower) ?>">Открыть рекомендации по уходу</a>
    </div>
  </div>
</section>

<?php require 'includes/footer.php'; ?>
