<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Завдання 4: Робота з рядками (POST)</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7f6;
            margin: 40px;
        }
        .container {
            max-width: 500px;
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
            border-bottom: 2px solid #28a745;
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
        input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 16px;
        }
        button, .btn-back {
            display: block;
            width: 100%;
            padding: 12px;
            background-color: #28a745;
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
            background-color: #218838;
        }
        .btn-back {
            background-color: #6c757d;
            margin-top: 20px;
        }
        .btn-back:hover {
            background-color: #5a6268;
        }
        .section-title {
            font-weight: bold;
            color: #007BFF;
            margin-top: 15px;
            margin-bottom: 5px;
        }
        .output-box {
            background-color: #e9ecef;
            padding: 12px;
            border-left: 4px solid #28a745;
            border-radius: 4px;
            font-size: 16px;
            word-wrap: break-word;
        }
    </style>
</head>
<body>

<div class="container">

    <?php
    // Перевіряємо, чи форма була надіслана методом POST
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['e']) && isset($_POST['f'])) {
        
        // Отримуємо значення, приводимо до String та очищаємо від зайвих пробілів
        $e = trim((string)$_POST['e']);
        $f = trim((string)$_POST['f']);

        echo "<h2>Результати обробки рядків</h2>";
        echo "<p><strong>Вхідні дані:</strong><br> \$e = \"$e\"<br> \$f = \"$f\"</p><hr>";

        // а) Вивести першу, потім другу
        echo "<div class='section-title'>а) Перший рядок, потім другий (\$e . \$f):</div>";
        echo "<div class='output-box'>" . $e . " " . $f . "</div>";

        // б) Вивести другу, потім першу
        echo "<div class='section-title'>б) Другий рядок, потім перший (\$f . \$e):</div>";
        echo "<div class='output-box'>" . $f . " " . $e . "</div>";

        // Кнопка скидання результату (повернення до форми)
        echo "<a href='" . $_SERVER['PHP_SELF'] . "' class='btn-back'>Ввести нові рядки</a>";

    } else {
        // Якщо сторінку щойно відкрили — показуємо HTML-форму
        ?>
        <h2>Введення рядків (POST)</h2>
        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
            <div class="form-group">
                <label for="e">Введіть перший рядок ($e):</label>
                <input type="text" id="e" name="e" required placeholder="Наприклад: Привіт">
            </div>
            <div class="form-group">
                <label for="f">Введіть другий рядок ($f):</label>
                <input type="text" id="f" name="f" required placeholder="Наприклад: Світ!">
            </div>
            <button type="submit">Обробити рядки</button>
        </form>
        <?php
    }
    ?>

</div>

</body>
</html>