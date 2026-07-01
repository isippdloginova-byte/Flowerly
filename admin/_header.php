<?php require_once __DIR__.'/../includes/db.php'; if(!is_admin()) redirect('../login.php'); ?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Fleuré — админ-панель</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="layout">
  <aside class="sidebar">
    <h2>✽ Fleuré Admin</h2>
    <a href="index.php">Панель управления</a>
    <a href="table.php?table=users">Пользователи</a>
    <a href="table.php?table=categories">Категории</a>
    <a href="table.php?table=flowers">Цветы</a>
    <a href="table.php?table=bouquets">Букеты</a>
    <a href="table.php?table=orders">Заказы</a>
    <a href="table.php?table=reviews">Отзывы</a>
    <a href="views.php">Представления</a>
    <a href="../index.php">На сайт</a>
    <a href="../logout.php">Выйти</a>
  </aside>
  <main>
