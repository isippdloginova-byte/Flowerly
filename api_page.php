<?php require 'includes/header.php'; ?>

<section class="api-hero">
  <p class="eyebrow">Технологии во флористике</p>
  <h1>Уход за цветами</h1>
  <p>Выберите цветок и получите рекомендации по уходу с помощью подключённого Perenual Plant API.</p>
</section>

<section class="api-shell">
  <div class="api-search-card">
    <h2>Рекомендации по уходу</h2>
    <p>Сервис получает данные из внешнего API и показывает информацию о поливе, освещении и жизненном цикле растения.</p>
    <div class="api-search-row">
      <select id="plant">
        <option value="rosa">Rose / Роза 🌹</option>
        <option value="tulipa">Tulip / Тюльпан 🌷</option>
        <option value="paeonia">Peony / Пион 🌸</option>
        <option value="lilium">Lily / Лилия 🤍</option>
        <option value="orchidaceae">Orchid / Орхидея 🪷</option>
        <option value="helianthus">Sunflower / Подсолнух 🌻</option>
        <option value="lavandula">Lavender / Лаванда 💜</option>
        <option value="hydrangea">Hydrangea / Гортензия</option>
        <option value="dianthus">Carnation / Гвоздика</option>
        <option value="bellis">Daisy / Маргаритка</option>
      </select>
      <button class="btn" onclick="loadPlant()">Загрузить из API</button>
    </div>
  </div>

  <div id="apiResult" class="api-result-card">
    <div class="api-empty">
      <span>🌿</span>
      <h3>Результат появится здесь</h3>
      <p>Выберите цветок из списка и нажмите кнопку загрузки.</p>
    </div>
  </div>
</section>

<script>
function esc(value){
  return String(value ?? '').replace(/[&<>'"]/g, function(s){
    return {'&':'&amp;','<':'&lt;','>':'&gt;',"'":'&#39;','"':'&quot;'}[s];
  });
}
async function loadPlant(){
  const q = document.getElementById('plant').value;
  const result = document.getElementById('apiResult');
  result.innerHTML = `<div class="api-empty"><span>⏳</span><h3>Загружаем данные...</h3><p>Подключаемся к внешнему API.</p></div>`;
  try{
    const res = await fetch('api/plants.php?q=' + encodeURIComponent(q));
    const data = await res.json();
    if(!data.success){
      result.innerHTML = `<div class="api-empty"><span>🌧️</span><h3>${esc(data.message)}</h3><p>Попробуйте выбрать другой цветок.</p></div>`;
      return;
    }
    const p = data.plant;
    const sunlight = Array.isArray(p.sunlight) && p.sunlight.length ? p.sunlight.join(', ') : 'Нет данных';
    result.innerHTML = `
      <div class="api-plant-card">
        <div class="api-plant-image"><img src="${esc(p.image)}" alt="${esc(p.name)}"></div>
        <div class="api-plant-info">
          <p class="eyebrow">Данные загружены из API</p>
          <h2>${esc(p.name)}</h2>
          <div class="api-care-grid">
            <div><span>Научное название</span><b>${esc(p.scientific_name)}</b></div>
            <div><span>Семейство</span><b>${esc(p.family)}</b></div>
            <div><span>Полив</span><b>${esc(p.watering)}</b></div>
            <div><span>Освещение</span><b>${esc(sunlight)}</b></div>
            <div><span>Жизненный цикл</span><b>${esc(p.cycle)}</b></div>
          </div>
          <p class="api-description">${esc(p.description)}</p>
        </div>
      </div>`;
  } catch(e){
    result.innerHTML = `<div class="api-empty"><span>❌</span><h3>Ошибка API</h3><p>${esc(e.message)}</p></div>`;
  }
}
</script>

<?php require 'includes/footer.php'; ?>
