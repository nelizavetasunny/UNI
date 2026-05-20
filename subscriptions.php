<?php
// 1. Вмикаємо відображення помилок на випадок збоїв, щоб не було білого екрана
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 2. Встановлюємо правильні заголовки
header('Content-Type: application/json; charset=utf-8');

// 3. Зчитуємо дані
$jsonInput = file_get_contents('php://input');
$data = json_decode($jsonInput, true);

// Якщо запит прийшов порожнім (наприклад, коли ти просто відкриваєш файл у браузері)
if (json_last_error() !== JSON_ERROR_NONE || empty($data)) {
    // Повертаємо тестовий успішний JSON, щоб перевірити працездатність файлу
    echo json_encode([
        'success' => true,
        'message' => 'PHP-скрипт працює в штатному режимі! Очікую POST-запит з JSON.'
    ]);
    exit;
}

// 4. Обробляємо дані замовлення безпечно
$name  = isset($data['name']) ? strip_tags(trim($data['name'])) : 'Анонім';
$phone = isset($data['phone']) ? strip_tags(trim($data['phone'])) : 'Не вказано';
$email = isset($data['email']) ? strip_tags(trim($data['email'])) : 'Не вказано';
$total = isset($data['total']) ? intval($data['total']) : 0;
$free  = isset($data['free']) ? intval($data['free']) : 0;

// Збираємо інформацію про види шаурми
$order = isset($data['order']) ? $data['order'] : [];
$m     = isset($order['M']) ? intval($order['M']) : 0;
$xl    = isset($order['XL']) ? intval($order['XL']) : 0;
$xxl   = isset($order['XXL']) ? intval($order['XXL']) : 0;
$spicy = isset($order['Pepper']) ? intval($order['Pepper']) : 0;
$vegan = isset($order['Vegan']) ? intval($order['Vegan']) : 0;

// 5. ЗАПИС У ТЕКСТОВИЙ ЛОГ (log.txt)
$dateLog = date('Y-m-d H:i:s');
$logMessage = "[{$dateLog}] Клієнт: {$name} | Тел: {$phone} | Склад замовлення: [M:{$m}, XL:{$xl}, XXL:{$xxl}, Spicy:{$spicy}, Vegan:{$vegan}] | Разом: {$total} шт. (Акційні безкоштовні: {$free} шт.)\n";

file_put_contents('log.txt', $logMessage, FILE_APPEND);

// 6. СЕРІАЛІЗАЦІЯ ДАНИХ (subscriptions.ser)
$serializedData = serialize($data) . PHP_EOL;
file_put_contents('subscriptions.ser', $serializedData, FILE_APPEND);

// 7. УСПІШНА ВІДПОВІДЬ ДЛЯ JS
echo json_encode([
    'success' => true,
    'message' => 'Дані успішно оброблено автоматичною системою «Наминайко»!'
]);
exit;