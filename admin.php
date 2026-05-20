<?php
require_once 'auth.php';
require_once 'subs_methods.php';

// Викликаємо метод рефакторингу
$subscribers = get_subscriptions();
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Панель Адміністратора — Наминайко</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #111; color: #fff; padding: 40px; }
        .container { max-width: 1000px; margin: 0 auto; background: #222; padding: 30px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.5); }
        h2 { color: #ff7a00; border-bottom: 2px solid #333; padding-bottom: 10px; display: flex; justify-content: space-between; align-items: center; }
        .btn-logout { background: #e74c3c; color: white; padding: 8px 16px; border: none; border-radius: 6px; text-decoration: none; font-size: 0.9rem; cursor: pointer; }
        .btn-logout:hover { background: #c0392b; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #333; }
        th { background: #ff7a00; color: #111; font-weight: 600; }
        tr:hover { background: #2a2a2a; }
        .error-box { text-align: center; padding: 50px; background: #2d1f1f; border: 1px solid #cc3333; border-radius: 8px; }
        .error-box h3 { color: #ff4444; margin-top:0; }
        .error-box a { color: #ff7a00; text-decoration: underline; }
    </style>
</head>
<body>

<div class="container">
    <?php if (is_authorized()): ?>
        <h2>
            Панель керування підписками «Наминайко»
            <a href="logout.php" class="btn-logout">Вийти з аккаунту</a>
        </h2>
        
        <?php if (empty($subscribers)): ?>
            <p style="color: #aaa; text-align: center; margin-top: 20px;">Замовлень на підписку поки немає.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Ім'я</th>
                        <th>Email</th>
                        <th>Телефон</th>
                        <th>Склад замовлення (M / XL / XXL / Spicy / Vegan)</th>
                        <th>Всього (шт)</th>
                        <th>Сума замовлення</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($subscribers as $sub): ?>
                        <tr>
                            <td><?= htmlspecialchars($sub['name'] ?? '') ?></td>
                            <td><?= htmlspecialchars($sub['email'] ?? '') ?></td>
                            <td><?= htmlspecialchars($sub['phone'] ?? '') ?></td>
                            <td>
                                M: <?= $sub['order']['M'] ?? 0 ?> | 
                                XL: <?= $sub['order']['XL'] ?? 0 ?> | 
                                XXL: <?= $sub['order']['XXL'] ?? 0 ?> | 
                                Spicy: <?= $sub['order']['Pepper'] ?? 0 ?> | 
                                Vegan: <?= $sub['order']['Vegan'] ?? 0 ?>
                            </td>
                            <td><strong><?= $sub['total'] ?? 0 ?></strong></td>
                            <td style="color: #ff7a00; font-weight: bold;"><?= isset($sub['totalCost']) ? $sub['totalCost'] . ' ₴' : 'Не розраховано' ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

    <?php else: ?>
        <div class="error-box">
            <h3>Увага! Помилка доступу</h3>
            <p>У вас недостатньо прав для перегляду цієї сторінки. Сторінка доступна лише для авторизованих адміністраторів.</p>
            <p><a href="login.php">Будь ласка, авторизуйтесь у системі</a></p>
        </div>
    <?php endif; ?>
</div>

</body>
</html>