<?php
require 'includes/header.php';
$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $email=trim($_POST['email'] ?? '');
  $pass=trim($_POST['password'] ?? '');
  $st=$pdo->prepare('SELECT * FROM users WHERE email=?');
  $st->execute([$email]);
  $u=$st->fetch();
  if($u && ($pass===$u['password'] || password_verify($pass,$u['password']))){
    $_SESSION['user']=$u;
    redirect($u['role_id']==1?'admin/index.php':'profile.php');
  } else {
    $err='Неверный email или пароль';
  }
}
?>

<main class="auth-page">
  <section class="auth-shell">
    <div class="auth-visual">
      <div class="auth-logo-mark">✤</div>
      <p class="eyebrow">Бутик премиальной флористики</p>
      <h1>Добро пожаловать в Flowerly</h1>
      <p>Войдите в аккаунт, чтобы управлять заказами, сохранять любимые букеты и продолжить покупки.</p>
      <div class="auth-benefits">
        <span>Свежие букеты</span>
        <span>Безопасная оплата</span>
        <span>Премиальная доставка</span>
      </div>
    </div>

    <form class="auth-card" method="post">
      <p class="eyebrow">Вход в аккаунт</p>
      <h2>Авторизация</h2>
      <p class="auth-subtitle">Введите данные, чтобы продолжить.</p>
      <?php if($err):?><div class="notice"><?=e($err)?></div><?php endif;?>

      <label>Email</label>
      <input type="email" name="email" placeholder="example@email.com" required>

      <label>Пароль</label>
      <input type="password" name="password" placeholder="Введите пароль" required>

      <div class="auth-row">
        <label class="remember"><input type="checkbox" name="remember"> Запомнить меня</label>
        <a href="#">Забыли пароль?</a>
      </div>

      <button class="btn auth-btn" type="submit">Войти</button>
      <p class="auth-switch">Нет аккаунта? <a href="register.php">Зарегистрироваться</a></p>
    </form>
  </section>
</main>

<?php require 'includes/footer.php'; ?>
