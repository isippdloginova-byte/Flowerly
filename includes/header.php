<?php require_once __DIR__.'/db.php'; ?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Flowerly — бутик премиальных цветов</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="topbar">
  <a class="logo" href="index.php">✽ Flowerly <span>БУТИК ЦВЕТОВ</span></a>
  <nav>
    <a href="index.php">Главная</a>
    <a href="catalog.php">Каталог</a>
    <a href="api_page.php">Уход за цветами</a>
    <a href="contact.php">Контакты</a>
    <?php if(is_logged()): ?>
      <a href="profile.php">Личный кабинет</a>
      <a href="logout.php">Выйти</a>
    <?php else: ?>
      <a href="login.php">Войти</a>
    <?php endif; ?>
    <?php if(is_admin()): ?>
      <a href="admin/index.php">Админ-панель</a>
    <?php endif; ?>
  </nav>
  <a class="cart" href="cart.php">Корзина</a>
</header>
<main>
