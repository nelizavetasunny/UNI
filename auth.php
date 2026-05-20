<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Функція перевірки адмінських даних
function login($username, $password) {
    if ($username === 'admin' && $password === 'admin') {
        $_SESSION['is_admin'] = true;
        $_SESSION['username'] = $username;
        return true;
    }
    return false;
}

// Функція перевірки, чи залогінений користувач
function is_authorized() {
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;
}

// Функція логауту
function logout() {
    unset($_SESSION['is_admin']);
    unset($_SESSION['username']);
    session_destroy();
}
?>