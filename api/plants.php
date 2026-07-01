<?php
require '../includes/db.php';
header('Content-Type: application/json; charset=utf-8');

$q = trim($_GET['q'] ?? 'rosa');
if ($q === '') {
    echo json_encode(['success' => false, 'message' => 'Выберите растение.'], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($PERENUAL_API_KEY === '') {
    echo json_encode([
        'success' => true,
        'demo' => true,
        'plant' => [
            'name' => 'Rose / Роза',
            'scientific_name' => 'Rosa',
            'family' => 'Rosaceae',
            'image' => 'https://images.unsplash.com/photo-1518895949257-7621c3c786d7?auto=format&fit=crop&w=1200&q=85',
            'watering' => 'Средний',
            'sunlight' => ['Яркий солнечный свет'],
            'cycle' => 'Многолетнее растение',
            'description' => 'Демо-данные: розы любят свежую воду, прохладное место и регулярную подрезку стеблей.'
        ]
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$url = 'https://perenual.com/api/v2/species-list?key=' . urlencode($PERENUAL_API_KEY) . '&q=' . urlencode($q);
$response = @file_get_contents($url);

if ($response === false) {
    echo json_encode(['success' => false, 'message' => 'Не удалось получить данные от API.'], JSON_UNESCAPED_UNICODE);
    exit;
}

$data = json_decode($response, true);
if (!$data || empty($data['data'])) {
    echo json_encode(['success' => false, 'message' => 'Растение не найдено.'], JSON_UNESCAPED_UNICODE);
    exit;
}

$plant = $data['data'][0];
echo json_encode([
    'success' => true,
    'plant' => [
        'name' => $plant['common_name'] ?? 'Неизвестное растение',
        'scientific_name' => $plant['scientific_name'][0] ?? 'Нет данных',
        'family' => $plant['family'] ?? 'Нет данных',
        'image' => $plant['default_image']['regular_url'] ?? 'https://images.unsplash.com/photo-1490750967868-88aa4486c946?auto=format&fit=crop&w=1200&q=85',
        'watering' => $plant['watering'] ?? 'Нет данных',
        'sunlight' => $plant['sunlight'] ?? [],
        'cycle' => $plant['cycle'] ?? 'Нет данных',
        'description' => 'Информация загружена через Perenual Plant API. Эти данные помогают покупателям узнать базовые рекомендации по уходу за выбранным растением.'
    ]
], JSON_UNESCAPED_UNICODE);
