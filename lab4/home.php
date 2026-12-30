<?php
include 'header.html';
?>
<main>
<?php
if (isset($_POST['name'])) {
    $name = htmlspecialchars($_POST['name']);
    $message = htmlspecialchars($_POST['message']);

    echo '<h1>Ответ на обращение</h1>';
    echo '<p>Здравствуйте, ' . $name . '!</p>';

    if ($_POST['category'] == 'propose') {
        echo '<p>Спасибо за ваше предложение:</p>';
    } else {
        echo '<p>Мы рассмотрим вашу жалобу:</p>';
    }
    echo '<textarea readonly rows="5">' . $message . '</textarea>';

    if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK) {
        echo '<p>Вы приложили следующий файл: ' . htmlspecialchars($_FILES['attachment']['name']) . '</p>';
    }

    $source = isset($_POST['source']) ? $_POST['source'] : '';
    echo '<a class="btn" href="index.php?name=' . urlencode($_POST['name'])
        . '&email=' . urlencode($_POST['email'])
        . '&source=' . urlencode($source) . '">Заполнить снова</a>';
} else {
    echo '<p>Форма не была отправлена.</p>';
    echo '<a class="btn" href="index.php">Перейти к форме</a>';
}
?>
</main>

</body>
</html>