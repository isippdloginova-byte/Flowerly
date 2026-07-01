<?php
require 'includes/header.php';

$featured = $pdo->query("SELECT b.*, c.name category FROM bouquets b JOIN categories c ON c.id=b.category_id WHERE is_featured=1 LIMIT 6")->fetchAll();
$categories = $pdo->query("SELECT * FROM categories LIMIT 4")->fetchAll();
?>

<section class="hero-luxury">
  <div class="hero-content reveal">
    <div class="eyebrow">Свежие цветы • Идеальный подарок</div>
    <h1>Роскошные букеты <em>для особенных моментов</em></h1>
    <p class="hero-text">Авторские букеты из свежайших цветов с премиальной упаковкой и элегантной флористической композицией.</p>

    <div class="hero-actions">
      <a class="btn" href="catalog.php">Перейти в каталог</a>
      <a class="btn outline" href="contact.php">Подробнее</a>
    </div>

    <div class="features glass">
      <div class="feature"><b>🚚 Бесплатная доставка</b><span>при заказе от 5 000 ₽</span></div>
      <div class="feature"><b>🌸 Гарантия свежести</b><span>до 7 дней</span></div>
      <div class="feature"><b>🔒 Безопасная оплата</b><span>100% защита платежей</span></div>
    </div>
  </div>

  <div class="hero-image-wrap reveal">
    <img src="https://images.unsplash.com/photo-1561181286-d3fee7d55364?auto=format&fit=crop&w=1300&q=85" alt="Роскошный букет">
    <div class="floating-card">
      <span>Новая коллекция</span>
      <strong>Романтический румянец</strong>
      <small>от 59 000 ₽</small>
    </div>
  </div>
</section>

<section class="section categories-section reveal">
  <div class="section-head">
    <span class="eyebrow">Выберите повод</span>
    <h2>Цветы для любого события</h2>
    <p>Элегантные букеты для дней рождения, свадеб, романтических свиданий и особенных подарков.</p>
  </div>

  <div class="category-grid">
    <a class="category-tile" href="catalog.php"><span>Романтические букеты</span></a>
    <a class="category-tile" href="catalog.php"><span>Премиальные розы</span></a>
    <a class="category-tile" href="catalog.php"><span>Свадебные букеты</span></a>
    <a class="category-tile" href="catalog.php"><span>Подарочные композиции</span></a>
  </div>
</section>

<section class="section reveal">
  <div class="section-head">
    <span class="eyebrow">Наша коллекция</span>
    <h2>Популярные букеты</h2>
    <p>Самые красивые цветочные композиции, созданные для незабываемых эмоций.</p>
  </div>

  <div class="grid products-grid">
    <?php foreach($featured as $b): ?>
      <div class="card product-card">
        <div class="product-img">
          <img src="<?= e($b['image']) ?>" alt="<?= e($b['name']) ?>">
          <span>♡</span>
        </div>

        <small><?= e($b['category']) ?></small>
        <h3><?= e($b['name']) ?></h3>
        <p><?= e($b['description']) ?></p>

        <div class="product-bottom">
          <b><?= number_format($b['price'], 0, ' ', ' ') ?> ₽</b>
          <a href="product.php?id=<?= $b['id'] ?>">Подробнее</a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="section split-section reveal">
  <div class="split-card dark-card">
    <span class="eyebrow">Почему Fleuré</span>
    <h2>Создаем букеты, которые дарят эмоции</h2>
    <p>Каждый букет создается вручную с использованием свежих цветов, премиальной упаковки и утонченной флористики. Мы уделяем внимание каждой детали, чтобы ваш подарок выглядел роскошно и запомнился надолго.</p>
    <a class="btn light" href="catalog.php">Смотреть каталог</a>
  </div>

  <div class="split-card image-card">
    <img src="https://images.unsplash.com/photo-1518895949257-7621c3c786d7?auto=format&fit=crop&w=1000&q=85" alt="Цветы">
  </div>
</section>

<section class="section reviews-section reveal">
  <div class="section-head">
    <span class="eyebrow">Отзывы клиентов</span>
    <h2>Что говорят наши покупатели</h2>
  </div>

  <div class="reviews-grid">
    <div class="review">«Очень элегантный букет. Вживую оказался даже красивее, чем на фотографиях.»<b>— Анна</b></div>
    <div class="review">«Свежие розы, красивая упаковка и очень быстрая доставка.»<b>— Мария</b></div>
    <div class="review">«Современный сайт, удобно оформлять заказ и отличный сервис.»<b>— София</b></div>
  </div>
</section>

<?php require 'includes/footer.php'; ?>