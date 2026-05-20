<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Вхід в систему — Cheffest Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #111; color: #fff; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-card { background: #222; padding: 40px; border-radius: 12px; width: 100%; max-width: 360px; box-shadow: 0 8px 25px rgba(0,0,0,0.6); border-top: 4px solid #ff7a00; }
        h3 { margin-top: 0; text-align: center; color: #ff7a00; font-size: 1.5rem; }
        .input-group { margin-bottom: 20px; }
        label { display: block; font-size: 0.85rem; margin-bottom: 6px; color: #aaa; }
        input { width: 100%; padding: 10px; background: #333; border: 1px solid #444; border-radius: 6px; color: white; box-sizing: border-box; font-size: 1rem; }
        input:focus { border-color: #ff7a00; outline: none; }
        .btn-submit { width: 100%; padding: 12px; background: #ff7a00; border: none; border-radius: 6px; color: #111; font-weight: bold; font-size: 1rem; cursor: pointer; transition: 0.2s; }
        .btn-submit:hover { background: #e06b00; }
        .btn-submit:disabled { background: #555; color: #aaa; cursor: not-allowed; }
        #error-msg { color: #ff4444; font-size: 0.85rem; text-align: center; margin-bottom: 15px; display: none; }
    </style>
</head>
<body>

<div class="login-card">
    <h3>Авторизація адміна</h3>
    <div id="error-msg"></div>
    
    <form id="loginForm">
        <div class="input-group">
            <label for="username">Логін</label>
            <input type="text" id="username" required autocomplete="off">
        </div>
        <div class="input-group">
            <label for="password">Пароль</label>
            <input type="password" id="password" required>
        </div>
        <button type="submit" id="submitBtn" class="btn-submit">Увійти</button>
    </form>
</div>

<script>
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const btn = document.getElementById('submitBtn');
        const errorBox = document.getElementById('error-msg');
        
        btn.disabled = true;
        btn.innerText = 'Зачекайте...';
        errorBox.style.display = 'none';

        const credentials = {
            user: document.getElementById('username').value,
            pass: document.getElementById('password').value
        };

        fetch('login_process.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(credentials)
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                // Перенаправляємо в адмінку при успіху
                window.location.href = 'admin.php';
            } else {
                errorBox.innerText = data.message;
                errorBox.style.display = 'block';
                btn.disabled = false;
                btn.innerText = 'Увійти';
            }
        })
        .catch(err => {
            errorBox.innerText = 'Помилка зв\'язку з сервером';
            errorBox.style.display = 'block';
            btn.disabled = false;
            btn.innerText = 'Увійти';
        });
    });
</script>

</body>
</html>