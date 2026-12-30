<?php
$correct_login = getenv('LAB4_LOGIN');
$correct_password = getenv('LAB4_PASSWORD');

$message = '';
$login = '';

if (isset($_POST['login'])) {
    $login = $_POST['login'];
    if (is_string($correct_login) && $correct_login !== '' &&
        is_string($correct_password) && $correct_password !== '' &&
        $login === $correct_login && ($_POST['password'] ?? null) === $correct_password) {
        $message = '<p class="ok">Авторизация прошла успешно!</p>';
    } else {
        $message = '<p class="error">Неверный логин или пароль</p>';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Авторизация</title>
    <link rel="stylesheet" href="styles/auth.css">
</head>
<body>
    <form class="auth" action="auth.php" method="post">
        <h1>Вход</h1>

        <?php echo $message; ?>

        <label for="login">Логин</label>
        <input type="text" id="login" name="login" value="<?php echo htmlspecialchars($login); ?>">

        <label for="password">Пароль</label>
        <input type="password" id="password" name="password">

        <label class="remember">
            <input type="checkbox" name="remember" value="1">
            Запомнить меня
        </label>

        <button type="submit">Войти</button>
        <p class="back"><a href="index.php">Форма обратной связи</a></p>
    </form>
</body>
</html>
