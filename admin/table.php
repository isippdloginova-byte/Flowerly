<?php require '_header.php';

$allowed = ['roles','users','categories','flowers','bouquets','bouquet_flowers','orders','order_items','favorites','reviews','contacts'];
$table = $_GET['table'] ?? 'bouquets';
if (!in_array($table, $allowed)) die('Таблица не разрешена');

$names = [
  'roles'=>'Роли','users'=>'Пользователи','categories'=>'Категории','flowers'=>'Цветы','bouquets'=>'Букеты','bouquet_flowers'=>'Состав букетов','orders'=>'Заказы','order_items'=>'Позиции заказов','favorites'=>'Избранное','reviews'=>'Отзывы','contacts'=>'Сообщения'
];

$cols = $pdo->query("SHOW COLUMNS FROM `$table`")->fetchAll();
$fields = array_filter(array_column($cols, 'Field'), fn($c) => $c !== 'id' && $c !== 'created_at');

if (isset($_GET['delete'])) {
  $st = $pdo->prepare("DELETE FROM `$table` WHERE id=?");
  $st->execute([(int)$_GET['delete']]);
  redirect('table.php?table=' . $table);
}

$edit = null;
if (isset($_GET['edit'])) {
  $st = $pdo->prepare("SELECT * FROM `$table` WHERE id=?");
  $st->execute([(int)$_GET['edit']]);
  $edit = $st->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $data = [];
  foreach ($fields as $f) $data[$f] = $_POST[$f] ?? '';
  if ($_POST['id'] ?? '') {
    $set = implode(',', array_map(fn($f) => "`$f`=?", array_keys($data)));
    $pdo->prepare("UPDATE `$table` SET $set WHERE id=?")->execute([...array_values($data), (int)$_POST['id']]);
  } else {
    $namesSql = '`' . implode('`,`', array_keys($data)) . '`';
    $qs = implode(',', array_fill(0, count($data), '?'));
    $pdo->prepare("INSERT INTO `$table` ($namesSql) VALUES ($qs)")->execute(array_values($data));
  }
  redirect('table.php?table=' . $table);
}

$rows = $pdo->query("SELECT * FROM `$table` ORDER BY id DESC LIMIT 100")->fetchAll();
?>

<section class="admin-hero">
  <p class="eyebrow">Управление базой данных</p>
  <h1><?= e($names[$table] ?? $table) ?></h1>
  <p>Добавление, редактирование и удаление записей выбранной таблицы.</p>
</section>

<div class="admin-table-tabs">
  <?php foreach($allowed as $t): ?>
    <a class="<?= $t === $table ? 'active' : '' ?>" href="table.php?table=<?= e($t) ?>"><?= e($names[$t] ?? $t) ?></a>
  <?php endforeach; ?>
</div>

<div class="admin-crud-grid">
  <div class="panel admin-form-panel">
    <h2><?= $edit ? 'Редактировать запись' : 'Добавить запись' ?></h2>
    <form method="post" class="admin-form">
      <input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>">
      <?php foreach($fields as $f): ?>
        <label><?= e(str_replace('_', ' ', $f)) ?></label>
        <?php if (strlen((string)($edit[$f] ?? '')) > 80): ?>
          <textarea name="<?= e($f) ?>"><?= e($edit[$f] ?? '') ?></textarea>
        <?php else: ?>
          <input name="<?= e($f) ?>" value="<?= e($edit[$f] ?? '') ?>">
        <?php endif; ?>
      <?php endforeach; ?>
      <button class="btn admin-save-btn">Сохранить</button>
      <?php if($edit): ?><a class="admin-cancel" href="table.php?table=<?= e($table) ?>">Отменить редактирование</a><?php endif; ?>
    </form>
  </div>

  <div class="panel admin-data-panel">
    <div class="admin-panel-head"><h2>Записи</h2><span><?= count($rows) ?> строк</span></div>
    <div class="admin-table-scroll">
      <table class="table admin-lux-table">
        <tr>
          <?php foreach($cols as $c): ?><th><?= e($c['Field']) ?></th><?php endforeach; ?>
          <th>Действия</th>
        </tr>
        <?php foreach($rows as $r): ?>
          <tr>
            <?php foreach($cols as $c): ?><td><?= e(mb_strimwidth((string)$r[$c['Field']], 0, 65, '...')) ?></td><?php endforeach; ?>
            <td class="admin-actions">
              <a class="edit" href="?table=<?= e($table) ?>&edit=<?= (int)$r['id'] ?>">Изменить</a>
              <a class="delete" onclick="return confirm('Удалить эту запись?')" href="?table=<?= e($table) ?>&delete=<?= (int)$r['id'] ?>">Удалить</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div>
</div>

<?php require '_footer.php'; ?>
