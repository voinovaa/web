<?php
session_name('rk2shop');
session_start();
require __DIR__ . '/db.php';

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirectTo($url, $message) {
    $_SESSION['notice'] = $message;
    header('Location: ' . $url, true, 303);
    exit;
}

$_SESSION['token'] ??= bin2hex(random_bytes(24));
$uid = $_SESSION['uid'] ?? null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['token'], (string)($_POST['token'] ?? ''))) {
        http_response_code(403);
        exit('Обновите страницу и повторите действие.');
    }
    $action = $_POST['action'] ?? '';
    if ($action === 'login' || $action === 'register') {
        $login = trim($_POST['login'] ?? '');
        $password = $_POST['password'] ?? '';
        if (!preg_match('/^[а-яёa-z0-9_-]{3,24}$/iu', $login) ||
            mb_strlen($password) < 6 || strlen($password) > 72) {
            redirectTo('?page=auth','Проверьте логин и длину пароля.');
        }
        if ($action === 'register') {
            $stmt = $db->prepare('INSERT OR IGNORE INTO users(login,password) VALUES (?,?)');
            $stmt->execute([$login, password_hash($password, PASSWORD_DEFAULT)]);
            if (!$stmt->rowCount()) {
                redirectTo('?page=auth','Логин занят. Выберите другой.');
            }
        }
        $stmt = $db->prepare('SELECT * FROM users WHERE login=?');
        $stmt->execute([$login]);
        $user = $stmt->fetch();
        if (!$user || !password_verify($password, $user['password'])) {
            redirectTo('?page=auth','Неверный логин или пароль.');
        }
        session_regenerate_id(true);
        $_SESSION['uid'] = $user['id'];
        $_SESSION['login'] = $login;
        redirectTo('?page=shop','Вы вошли в магазин.');
    }
    if (!$uid) {
        redirectTo('?page=auth','Сначала войдите в аккаунт.');
    }
    if ($action === 'logout') {
        $_SESSION = [];
        session_regenerate_id(true);
        redirectTo('index.php','Вы вышли из аккаунта.');
    }
    if ($action === 'feedback') {
        $email = trim($_POST['email'] ?? '');
        $message = trim($_POST['message'] ?? '');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !$message || mb_strlen($message)>1000) {
            redirectTo('?page=about','Проверьте почту и текст сообщения.');
        }
        $stmt = $db->prepare('INSERT INTO feedback(user_id,email,message) VALUES (?,?,?)');
        $stmt->execute([$uid,$email,$message]);
        redirectTo('?page=about','Спасибо! Сообщение сохранено.');
    }
    $id = (int)($_POST['id'] ?? 0);
    if ($action === 'add') {
        $stmt = $db->prepare('INSERT OR IGNORE INTO shopping SELECT ?,id FROM products WHERE id=? AND stock>0');
        $stmt->execute([$uid,$id]);
        redirectTo('?page=list','Список обновлён.');
    }
    if ($action === 'remove') {
        $stmt = $db->prepare('DELETE FROM shopping WHERE user_id=? AND product_id=?');
        $stmt->execute([$uid,$id]);
        redirectTo('?page=list','Товар удалён из списка.');
    }
}
