<?php
// Функція для зчитування та десеріалізації всіх підписок з файлу subscriptions.ser
function get_subscriptions() {
    $file = 'subscriptions.ser';
    if (!file_exists($file)) {
        return [];
    }
    
    $subscribers = [];
    // Зчитуємо файл порядково
    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    
    foreach ($lines as $line) {
        $data = unserialize($line);
        if ($data) {
            $subscribers[] = $data;
        }
    }
    return $subscribers;
}
?>