
<?php
function calc($x)
{
    if ($x <= 10) {
        if ($x == 5) {
            return 'error';
        }
        $f = 6 / ($x - 5) * $x - 5;
    } elseif ($x < 20) {
        $f = ($x * $x - 1) * $x + 7;
    } else {
        $f = 4 * $x + 5;
    }
    return round($f, 3) + 0.0;
}

function out_of_range($f, $min, $max)
{
    return is_numeric($f) && ($f >= $max || $f < $min);
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Воинова Екатерина Алексеевна, группа 251-361, лабораторная работа № 9, вариант 7</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<header>
    <img src="logo.jpg" alt="Логотип университета">
    <div>
        <h1>Воинова Екатерина Алексеевна</h1>
        <p>Группа 251-361 &middot; Лабораторная работа № 9 &middot; Вариант 7</p>
    </div>
</header>

<main>
<?php

$x_start   = -10;
$count     = 100;
$step      = 1;
$min_value = -50;
$max_value = 5000;

$type = 'E';
$loop = 'for';

$xs = array();
$fs = array();

switch ($loop) {
    case 'while':
        $i = 0;
        $x = $x_start;
        $stop = false;

        while ($i < $count && !$stop) {
            $f = calc($x);
            $xs[] = $x;
            $fs[] = $f;
            $stop = out_of_range($f, $min_value, $max_value);
            $i++;
            $x += $step;
        }
        break;

    case 'do':
        $i = 0;
        $x = $x_start;

        do {
            $f = calc($x);
            $xs[] = $x;
            $fs[] = $f;
            $stop = out_of_range($f, $min_value, $max_value);
            $i++;
            $x += $step;
        } while ($i < $count && !$stop);
        break;

    default:
        $x = $x_start;

        for ($i = 0; $i < $count; $i++, $x += $step) {
            $f = calc($x);
            $xs[] = $x;
            $fs[] = $f;

            if (out_of_range($f, $min_value, $max_value)) {
                break;
            }
        }
}


$nums = array_values(array_filter($fs, 'is_numeric'));

if (count($nums) > 0) {
    $st_max = max($nums);
    $st_min = min($nums);
    $sum = array_sum($nums);
    $st_sum = round($sum, 3);
    $st_avg = round($sum / count($nums), 3);
} else {
    $st_max = $st_min = $st_sum = $st_avg = 'нет данных';
}

$n = count($xs);

switch ($type) {
    case 'A': $type_name = 'A: простая верстка текстом'; break;
    case 'B': $type_name = 'B: маркированный список'; break;
    case 'C': $type_name = 'C: нумерованный список'; break;
    case 'D': $type_name = 'D: табличная верстка'; break;
    case 'E': $type_name = 'E: блочная верстка'; break;
    default:  $type_name = 'неизвестный тип верстки';
}


switch ($type) {
    case 'A':
        for ($k = 0; $k < $n; $k++) {
            if ($k > 0) {
                echo '<br>';
            }
            echo 'f(' . $xs[$k] . ')=' . $fs[$k];
        }
        break;

    case 'B':
        echo '<ul>';
        for ($k = 0; $k < $n; $k++) {
            echo '<li>f(' . $xs[$k] . ')=' . $fs[$k] . '</li>';
        }
        echo '</ul>';
        break;

    case 'C':
        echo '<ol>';
        for ($k = 0; $k < $n; $k++) {
            echo '<li>f(' . $xs[$k] . ')=' . $fs[$k] . '</li>';
        }
        echo '</ol>';
        break;

    case 'D':
        echo '<table class="result">';
        echo '<tr><th>№</th><th>x</th><th>f(x)</th></tr>';
        for ($k = 0; $k < $n; $k++) {
            echo '<tr><td>' . ($k + 1) . '</td><td>' . $xs[$k] . '</td><td>' . $fs[$k] . '</td></tr>';
        }
        echo '</table>';
        break;

    case 'E':
        echo '<div class="blocks">';
        for ($k = 0; $k < $n; $k++) {
            echo '<div class="item">f(' . $xs[$k] . ')=' . $fs[$k] . '</div>';
        }
        echo '</div>';
        break;

    default:
        echo '<p>Неизвестный тип верстки.</p>';
}


?>

<div class="stats">
    <p>Максимальное значение: <?php echo $st_max; ?><br>
    Минимальное значение: <?php echo $st_min; ?><br>
    Среднее арифметическое: <?php echo $st_avg; ?><br>
    Сумма значений: <?php echo $st_sum; ?></p>
</div>

</main>

<footer>
    Тип верстки: <?php echo $type_name; ?>
</footer>

</body>
</html>
