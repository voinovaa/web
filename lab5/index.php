
<?php
include 'db.php';
$result = mysqli_query($mysql, 'SELECT * FROM terms ORDER BY id');
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>Справочник IT-терминов</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            margin: 0;
            padding: 30px;
        }

        h1, h2 {
            text-align: center;
        }

        table {
            width: 80%;
            margin: 30px auto;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 15px;
            text-align: center;
        }

        th {
            background: #333;
            color: white;
        }

        .images {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
            margin: 30px auto;
            max-width: 1000px;
        }

        .images img {
            width: 150px;
            height: 120px;
            object-fit: cover;
            border-radius: 8px;
        }

        .add {
            display: block;
            width: 200px;
            margin: 30px auto;
            padding: 12px;
            text-align: center;
            background: #333;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<h1>Справочник IT-терминов</h1>

<h2>Таблица терминов и определений</h2>

<table>
    <tr>
        <th>№</th>
        <th>Термин</th>
        <th>Определение</th>
    </tr>

    <?php
    $number = 1;

    while ($row = mysqli_fetch_assoc($result)) {
    ?>

    <tr>
        <td><?php echo $number++; ?></td>
        <td><?php echo htmlspecialchars($row['name']); ?></td>
        <td><?php echo htmlspecialchars($row['definition']); ?></td>
    </tr>

    <?php
    }
    ?>

</table>

<h2>Изображения терминов</h2>

<div class="images">

    <?php
    $result = mysqli_query($mysql, 'SELECT * FROM terms ORDER BY id');

    while ($term = mysqli_fetch_assoc($result)):
    ?>

        <div>
            <img
                src="img/<?php echo htmlspecialchars($term['image']); ?>"
                title="<?php echo htmlspecialchars($term['name']); ?>"
                alt="<?php echo htmlspecialchars($term['name']); ?>"
            >
        </div>

    <?php endwhile; ?>

</div>

<a href="add.php" class="add">Добавить термин</a>

</body>
</html>
