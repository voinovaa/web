
<?php
include 'db.php';

$name = trim($_POST['name'] ?? '');
$definition = trim($_POST['definition'] ?? '');

$success = false;
$message = 'Заполните все поля и выберите фотографию.';

if (
    $name != '' &&
    $definition != '' &&
    isset($_FILES['image']) &&
    $_FILES['image']['error'] == UPLOAD_ERR_OK
) {

    $file = $_FILES['image'];
    $info = getimagesize($file['tmp_name']);

    if ($info !== false) {

        if ($info[2] == IMAGETYPE_JPEG) {
            $extension = '.jpg';
        } elseif ($info[2] == IMAGETYPE_PNG) {
            $extension = '.png';
        } else {
            $extension = '';
        }

        if ($extension != '') {

            $image = uniqid('photo_') . $extension;

            if (move_uploaded_file($file['tmp_name'], __DIR__ . '/img/' . $image)) {

                $stmt = $mysql->prepare(
                    'INSERT INTO terms (name, definition, image) VALUES (?, ?, ?)'
                );

                $stmt->bind_param('sss', $name, $definition, $image);

                if ($stmt->execute()) {
                    $success = true;
                } else {
                    $message = 'Ошибка базы данных: ' . $stmt->error;
                }

                $stmt->close();

            } else {
                $message = 'Ошибка загрузки фотографии.';
            }

        } else {
            $message = 'Допустимы только JPG и PNG.';
        }

    } else {
        $message = 'Выбранный файл не является изображением.';
    }
}
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>Добавление термина</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            padding: 40px;
        }

        .form {
            background: white;
            max-width: 500px;
            margin: auto;
            padding: 25px;
            border-radius: 10px;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            box-sizing: border-box;
        }

        button {
            padding: 12px;
            width: 100%;
            background: #333;
            color: white;
            border: none;
            cursor: pointer;
        }

        a {
            display: block;
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>

<body>

<div class="form">

    <?php if ($success): ?>

        <h1>Термин добавлен!</h1>
        <p>Новая запись и фотография сохранены.</p>

    <?php else: ?>

        <h2>Добавление нового термина</h2>

        <?php if ($_SERVER['REQUEST_METHOD'] == 'POST'): ?>
            <p><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>

        <form action="add.php" method="post" enctype="multipart/form-data">

            <label>Название термина</label>
            <input type="text" name="name" required>

            <label>Определение</label>
            <textarea name="definition" rows="3" required></textarea>

            <label>Фотография (JPG или PNG)</label>
            <input type="file" name="image" accept=".jpg,.jpeg,.png" required>

            <button type="submit">Добавить</button>

        </form>

    <?php endif; ?>

    <a href="index.php">На главную</a>

</div>

</body>
</html>
