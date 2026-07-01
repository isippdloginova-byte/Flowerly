<?php
require 'includes/header.php';
$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $name=trim($_POST['full_name'] ?? '');
  $email=trim($_POST['email'] ?? '');
  $phone=trim($_POST['phone'] ?? '');
  $pass=trim($_POST['password'] ?? '');
  $confirm=trim($_POST['confirm_password'] ?? '');

  if(!$name || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($pass)<4 || $pass!==$confirm){
    $err='Пожалуйста, заполните поля корректно. Пароли должны совпадать.';
  } else {
    try{
      $pdo->prepare('INSERT INTO users(role_id,full_name,email,phone,password) VALUES(2,?,?,?,?)')->execute([$name,$email,$phone,$pass]);
      redirect('login.php');
    }catch(Exception $e){
      $err='Пользователь с таким email уже существует';
    }
  }
}
?>

<main class="auth-page register-page">
  <section class="auth-shell reverse">
    <form class="auth-card" method="post">
      <p class="eyebrow">Присоединяйтесь к Flowerly</p>
      <h2>Регистрация</h2>
      <p class="auth-subtitle">Создайте аккаунт и пользуйтесь персональным кабинетом покупателя.</p>
      <?php if($err):?><div class="notice"><?=e($err)?></div><?php endif;?>

      <label>ФИО</label>
      <input name="full_name" placeholder="Ваше имя" required>

      <label>Email</label>
      <input type="email" name="email" placeholder="example@email.com" required>

      <label>Телефон</label>
      <input name="phone" placeholder="+7 (___) ___-__-__" pattern="[+0-9 ()-]{6,}">

      <div class="auth-two-cols">
        <div>
          <label>Пароль</label>
          <input type="password" name="password" placeholder="Пароль" minlength="4" required>
        </div>
        <div>
          <label>Повторите пароль</label>
          <input type="password" name="confirm_password" placeholder="Повторите пароль" minlength="4" required>
        </div>
      </div>

      <button class="btn auth-btn" type="submit">Создать аккаунт</button>
      <p class="auth-switch">Уже есть аккаунт? <a href="login.php">Войти</a></p>
    </form>

    <div class="auth-visual register-visual">
      <div class="auth-logo-mark">✤</div>
      <p class="eyebrow">Премиальный цветочный сервис</p>
      <h1>Создавайте красивые моменты</h1>
      <p>Заказывайте авторские букеты, управляйте профилем и сохраняйте любимые цветочные композиции в одном месте.</p>
      <div class="auth-benefits">
        <span>Свежесть до 7 дней</span>
        <span>Премиальная упаковка</span>
        <span>Элегантные подарки</span>
      </div>
    </div>
  </section>
</main>

<?php require 'includes/footer.php'; ?>
