<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Суперглобальні змінні PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f9f9f9;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: #fff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        th, td {
            border: 1px solid #ccc;
            padding: 12px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f7f7f7;
        }
        pre {
            margin: 0;
            white-space: pre-wrap;
            word-wrap: break-word;
            font-size: 13px;
            background: #f1f1f1;
            padding: 8px;
            border-radius: 4px;
        }
    </style>
</head>
<body>

    <h1>Суперглобальні змінні PHP</h1>

    <table>
        <thead>
            <tr>
                <th>Позначення змінної</th>
                <th>Характеристика</th>
                <th>Отримане значення</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>$GLOBALS</strong></td>
                <td>Асоціативний масив, що містить посилання на всі змінні, які наразі визначені в глобальній області видимості скрипта.</td>
                <td><pre><?php print_r($GLOBALS); ?></pre></td>
            </tr>
            
            <tr>
                <td><strong>$_SERVER</strong></td>
                <td>Масив, що містить інформацію про заголовки, шляхи та місцезнаходження скриптів. Створюється веб-сервером.</td>
                <td><pre><?php print_r($_SERVER); ?></pre></td>
            </tr>
            
            <tr>
                <td><strong>$_GET</strong></td>
                <td>Асоціативний масив змінних, переданих поточному скрипту через параметри URL (HTTP GET запит).</td>
                <td><pre><?php print_r($_GET); ?></pre></td>
            </tr>
            
            <tr>
                <td><strong>$_POST</strong></td>
                <td>Асоціативний масив змінних, переданих поточному скрипту через HTTP POST метод (наприклад, з HTML-форм).</td>
                <td><pre><?php print_r($_POST); ?></pre></td>
            </tr>
            
            <tr>
                <td><strong>$_FILES</strong></td>
                <td>Асоціативний масив елементів, завантажених у поточний скрипт за допомогою HTTP-методу POST (завантаження файлів).</td>
                <td><pre><?php print_r($_FILES); ?></pre></td>
            </tr>
            
            <tr>
                <td><strong>$_COOKIE</strong></td>
                <td>Асоціативний масив змінних, переданих поточному скрипту через HTTP Cookies.</td>
                <td><pre><?php print_r($_COOKIE); ?></pre></td>
            </tr>
            
            <tr>
                <td><strong>$_SESSION</strong></td>
                <td>Асоціативний масив, що містить сесійні змінні, які доступні для поточного скрипта (потребує запуску session_start()).</td>
                <td>
                    <pre><?php 
                    if (session_status() === PHP_SESSION_NONE) {
                        session_start();
                    }
                    print_r($_SESSION); 
                    ?></pre>
                </td>
            </tr>
            
            <tr>
                <td><strong>$_REQUEST</strong></td>
                <td>Асоціативний масив, який за замовчуванням містить вміст суперглобальних масивів $_GET, $_POST та $_COOKIE.</td>
                <td><pre><?php print_r($_REQUEST); ?></pre></td>
            </tr>
            
            <tr>
                <td><strong>$_ENV</strong></td>
                <td>Асоціативний масив змінних, переданих поточному скрипту через середовище виконання (Environment variables).</td>
                <td><pre><?php print_r($_ENV); ?></pre></td>
            </tr>
        </tbody>
    </table>

</body>
</html>