<?php
require 'includes/header.php';
$ok='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $pdo->prepare('INSERT INTO contacts(name,email,message) VALUES(?,?,?)')->execute([$_POST['name'],$_POST['email'],$_POST['message']]);
  $ok='Спасибо! Ваше сообщение отправлено.';
}
?>

<section class="api-hero contact-hero">
  <p class="eyebrow">Свяжитесь с нами</p>
  <h1>Контакты</h1>
  <p>Оставьте сообщение, и наш флорист свяжется с вами для консультации или оформления индивидуального букета.</p>
</section>

<section class="checkout-shell contact-shell">
  <form class="checkout-form" method="post">
    <h2>Напишите нам</h2>
    <?php if($ok):?><div class="success-banner inline-success"><?= e($ok) ?></div><?php endif;?>
    <label>Имя</label>
    <input name="name" placeholder="Ваше имя" required>
    <label>Email</label>
    <input type="email" name="email" placeholder="example@email.com" required>
    <label>Сообщение</label>
    <textarea name="message" placeholder="Расскажите, какой букет вам нужен" required></textarea>
    <button class="btn">Отправить</button>
  </form>

  <div class="checkout-summary contact-info-card">
    <h2>Fleuré</h2>
    <div class="summary-line"><span>Адрес</span><b>Москва, ул. Цветочная, 15</b></div>
    <div class="summary-line"><span>Телефон</span><b>+7 (999) 123-45-67</b></div>
    <div class="summary-line"><span>Email</span><b>info@fleure.local</b></div>
    <p class="summary-note">Мы работаем ежедневно и принимаем индивидуальные заказы на букеты, композиции и подарочные наборы.</p>
  </div>
</section>

<?php require 'includes/footer.php'; ?>
