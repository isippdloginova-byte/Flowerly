<?php
require 'includes/header.php';

$q = trim($_GET['q'] ?? '');
$cat = $_GET['category'] ?? '';
$sort = $_GET['sort'] ?? 'popular';
$min = $_GET['min'] ?? '';
$max = $_GET['max'] ?? '';

$cats = $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();

$sql = "SELECT b.*, c.name AS category,
        COALESCE(ROUND(AVG(r.rating),1),5) AS rating,
        COUNT(r.id) AS review_count
        FROM bouquets b
        JOIN categories c ON c.id=b.category_id
        LEFT JOIN reviews r ON r.bouquet_id=b.id
        WHERE 1";
$params = [];

if ($q !== '') {
    $sql .= " AND (b.name LIKE ? OR b.description LIKE ? OR c.name LIKE ?)";
    $params[] = "%$q%";
    $params[] = "%$q%";
    $params[] = "%$q%";
}
if ($cat !== '') {
    $sql .= " AND c.id=?";
    $params[] = $cat;
}
if ($min !== '') {
    $sql .= " AND b.price >= ?";
    $params[] = (float)$min;
}
if ($max !== '') {
    $sql .= " AND b.price <= ?";
    $params[] = (float)$max;
}

$sql .= " GROUP BY b.id, c.name";

if ($sort === 'price_low') {
    $sql .= " ORDER BY b.price ASC";
} elseif ($sort === 'price_high') {
    $sql .= " ORDER BY b.price DESC";
} elseif ($sort === 'new') {
    $sql .= " ORDER BY b.created_at DESC";
} else {
    $sql .= " ORDER BY b.is_featured DESC, b.id DESC";
}

$st = $pdo->prepare($sql);
$st->execute($params);
$items = $st->fetchAll();
?>

<section class="shop-hero reveal">
  <div>
    <span class="eyebrow">Бутик премиальной флористики</span>
    <h1>Каталог букетов</h1>
    <p>Свежие букеты, романтические композиции и изысканные цветочные подарки для любого события.</p>
  </div>
  <div class="shop-hero-card">
    <span>Премиальная коллекция</span>
    <strong><?= count($items) ?> букетов</strong>
    <small>Каждый букет собирается вручную в день заказа</small>
  </div>
</section>

<section class="shop-layout">
  <aside class="shop-filter reveal">
    <form method="get">
      <div class="filter-title">
        <span>Фильтры</span>
        <a href="catalog.php">Сбросить</a>
      </div>

      <label>Поиск</label>
      <input name="q" placeholder="Введите название букета" value="<?= e($q) ?>">

      <label>Категория</label>
      <select name="category">
        <option value="">Все категории</option>
        <?php foreach($cats as $c): ?>
          <option value="<?= $c['id'] ?>" <?= $cat==$c['id']?'selected':'' ?>><?= e($c['name']) ?></option>
        <?php endforeach; ?>
      </select>

      <label>Диапазон цен, ₽</label>
      <div class="price-inputs">
        <input name="min" type="number" placeholder="От" value="<?= e($min) ?>">
        <input name="max" type="number" placeholder="До" value="<?= e($max) ?>">
      </div>

      <label>Сортировка</label>
      <select name="sort">
        <option value="popular" <?= $sort==='popular'?'selected':'' ?>>Популярные</option>
        <option value="new" <?= $sort==='new'?'selected':'' ?>>Новинки</option>
        <option value="price_low" <?= $sort==='price_low'?'selected':'' ?>>Сначала дешевле</option>
        <option value="price_high" <?= $sort==='price_high'?'selected':'' ?>>Сначала дороже</option>
      </select>

      <button class="btn filter-btn">Применить</button>
    </form>

    <div class="filter-note">
      <b>Нужна помощь?</b>
      <p>Наши флористы помогут подобрать идеальный букет для любого события.</p>
    </div>
  </aside>

  <div class="shop-content">
    <div class="shop-topline reveal">
      <div>
        <h2>Наши букеты</h2>
        <p>Найдено: <?= count($items) ?></p>
      </div>
      <span>Бесплатная доставка от 5 000 ₽</span>
    </div>

    <?php if (!$items): ?>
      <div class="empty-state">По вашему запросу ничего не найдено. Попробуйте изменить фильтры.</div>
    <?php else: ?>
      <div class="luxury-products">
        <?php foreach($items as $i => $b): ?>
          <article class="luxury-product-card reveal">
            <a class="luxury-img" href="product.php?id=<?= $b['id'] ?>">
              <img src="<?= e($b['image']) ?>" alt="<?= e($b['name']) ?>">
              <span class="heart">♡</span>
              <?php if($b['is_featured']): ?><span class="badge">Хит продаж</span><?php elseif($i % 2 === 0): ?><span class="badge soft">Новинка</span><?php endif; ?>
            </a>
            <div class="luxury-product-body">
              <div class="stars">★★★★★ <small>(<?= max(1,(int)$b['review_count']) ?> отзывов)</small></div>
              <h3><?= e($b['name']) ?></h3>
              <p><?= e($b['category']) ?></p>
              <div class="luxury-bottom">
                <strong><?= number_format($b['price'],0,' ',' ') ?> ₽</strong>
                <a href="product.php?id=<?= $b['id'] ?>">Подробнее</a>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require 'includes/footer.php'; ?>
