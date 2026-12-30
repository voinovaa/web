<?php
include 'header.html';

$name = '';
$email = '';
$source = '';

if (isset($_GET['name'])) {
    $name = $_GET['name'];
    $email = $_GET['email'];
    $source = $_GET['source'];
}
?>
<main>
    <h1>Форма обратной связи</h1>

    <form action="home.php" method="post" enctype="multipart/form-data">
        <fieldset>
            <legend>Ваши данные</legend>

            <div class="row">
                <label for="name">ФИО</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>">
            </div>

            <div class="row">
                <label for="email">Ваш e-mail</label>
                <input type="email" id="email" name="email" placeholder="example@mail.ru" value="<?php echo htmlspecialchars($email); ?>">
            </div>
        </fieldset>

        <fieldset>
            <legend>Обращение</legend>

            <div class="row">
                <label for="category">Тема обращения</label>
                <select id="category" name="category">
                    <option value="propose">Предложение</option>
                    <option value="complaint">Жалоба</option>
                </select>
            </div>

            <div class="row">
                <label for="message">Сообщение</label>
                <textarea id="message" name="message" rows="5"></textarea>
            </div>

            <div class="row">
                <label for="attachment">Файл</label>
                <input type="file" id="attachment" name="attachment">
            </div>
        </fieldset>

        <fieldset>
            <legend>Дополнительно</legend>

            <div class="row">
                <span class="label">Откуда вы о нас узнали</span>
                <div>
                    <label class="inline">
                        <input type="radio" name="source" value="internet" <?php echo $source === 'internet' ? 'checked' : ''; ?>>
                        Реклама из интернета
                    </label>
                    <label class="inline">
                        <input type="radio" name="source" value="friends" <?php echo $source === 'friends' ? 'checked' : ''; ?>>
                        Рассказали друзья
                    </label>
                </div>
            </div>

            <div class="row">
                <span class="label">Согласие</span>
                <label class="inline">
                    <input type="checkbox" name="agree" value="1">
                    Даю согласие на обработку данных
                </label>
            </div>
        </fieldset>

        <button type="submit">Отправить</button>
    </form>
</main>

</body>
</html>