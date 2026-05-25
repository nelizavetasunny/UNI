<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Математичні обчислення (GET)</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background-color: #f4f7f6;
        }
        .container {
            max-width: 500px;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h2 {
            color: #333;
            border-bottom: 2px solid #4CAF50;
            padding-bottom: 10px;
        }
        .result-item {
            font-size: 18px;
            margin: 12px 0;
            color: #444;
        }
        .error {
            color: #d9534f;
            font-weight: bold;
        }
        .notice {
            color: #666;
            font-style: italic;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Результати обчислень</h2>

    <?php
    // Перевіряємо, чи передані обидва параметри 'a' та 'b' в URL
    if (isset($_GET['a']) && isset($_GET['b'])) {
        
        // Приведення типів до Integer (ціле число)
        $a = (int)$_GET['a'];
        $b = (int)$_GET['b'];

        // Виконуємо обчислення
        $sum = $a + $b;
        $product = $a * $b;
        $difference = $a - $b;

        // Вивід вхідних даних
        echo "<p><strong>Вхідні числа:</strong> a = $a, b = $b</p><hr>";

        // Вивід результатів
        echo "<div class='result-item'><strong>Сума ($a + $b):</strong> $sum</div>";
        echo "<div class='result-item'><strong>Добуток ($a * $b):</strong> $product</div>";
        echo "<div class='result-item'><strong>Різниця ($a - $b):</strong> $difference</div>";

        // Перевірка на ділення на нуль
        if ($b !== 0) {
            $quotient = $a / $b;
            echo "<div class='result-item'><strong>Частка ($a / $b):</strong> $quotient</div>";
        } else {
            echo "<div class='result-item error'><strong>Частка:</strong> Помилка! Ділення на нуль неможливе.</div>";
        }

    } else {
        // Повідомлення, якщо параметри не передані в URL
        echo "<p class='notice'>Будь ласка, передайте змінні <b>a</b> та <b>b</b> через адресний рядок.</p>";
        echo "<p class='notice'>Приклад: <code>?a=15&b=3</code></p>";
    }
    ?>
</div>

</body>
</html>