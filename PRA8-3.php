<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Математичні обчислення (POST в одному файлі)</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7f6;
            margin: 40px;
        }
        .container {
            max-width: 450px;
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            margin: 0 auto;
        }
        h2 {
            margin-top: 0;
            color: #333;
            text-align: center;
            border-bottom: 2px solid #007BFF;
            padding-bottom: 10px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        input[type="number"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button, .btn-back {
            display: block;
            width: 100%;
            padding: 12px;
            background-color: #007BFF;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            box-sizing: border-box;
        }
        button:hover {
            background-color: #0056b3;
        }
        .btn-back {
            background-color: #6c757d;
            margin-top: 20px;
        }
        .btn-back:hover {
            background-color: #5a6268;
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
    </style>
</head>
<body>

<div class="container">

    <?php
    // Перевіряємо, чи форма була надіслана методом POST
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['c']) && isset($_POST['d'])) {
        
        // Крок 1. Отримуємо змінні та приводимо їх до типу Integer
        $c = (int)$_POST['c'];
        $d = (int)$_POST['d'];

        // Крок 2. Виконуємо обчислення
        $sum = $c + $d;
        $product = $c * $d;
        $difference = $c - $d;

        // Крок 3. Виводимо результати
        echo "<h2>Результати обчислень</h2>";
        echo "<p><strong>Отримані числа:</strong> c = $c, d = $d</p><hr>";
        echo "<div class='result-item'><strong>Сума ($c + $d):</strong> $sum</div>";
        echo "<div class='result-item'><strong>Добуток ($c * $d):</strong> $product</div>";
        echo "<div class='result-item'><strong>Різниця ($c - $d):</strong> $difference</div>";

        // Перевірка на нуль для частки
        if ($d !== 0) {
            $quotient = $c / $d;
            echo "<div class='result-item'><strong>Частка ($c / $d):</strong> $quotient</div>";
        } else {
            echo "<div class='result-item error'><strong>Частка:</strong> Помилка! Ділення на нуль неможливе.</div>";
        }

        // Кнопка для повернення до стану форми (просто перезавантажує сторінку без POST даних)
        echo "<a href='" . $_SERVER['PHP_SELF'] . "' class='btn-back'>Порахувати знову</a>";

    } else {
        // Якщо форма НЕ надіслана (перший запуск сторінки), виводимо HTML-форму
        ?>
        <h2>Введення даних (POST)</h2>
        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
            <div class="form-group">
                <label for="c">Введіть число c:</label>
                <input type="number" id="c" name="c" required>
            </div>
            <div class="form-group">
                <label for="d">Введіть число d:</label>
                <input type="number" id="d" name="d" required>
            </div>
            <button type="submit">Обчислити</button>
        </form>
        <?php
    }
    ?>

</div>

</body>
</html>