<?php
require dirname(__DIR__) . '/actions.php';
$page = $_GET['page'] ?? 'home';
$titles = ['home'=>'Главная','shop'=>'Магазин','about'=>'О магазине',
           'list'=>'Список покупок','auth'=>'Вход и регистрация','item'=>'Блокнот'];
if (!is_string($page) || !isset($titles[$page])) {
    $page = 'home';
}
if ($page === 'list' && !$uid) {
    redirectTo('?page=auth','Для просмотра списка войдите в аккаунт.');
}
$products = $db->query('SELECT * FROM products ORDER BY id')->fetchAll();
$stmt = $db->prepare('SELECT product_id FROM shopping WHERE user_id=?');
$stmt->execute([$uid]);
$saved = $stmt->fetchAll(PDO::FETCH_COLUMN);
if ($page === 'item') {
    $stmt = $db->prepare('SELECT * FROM products WHERE id=?');
    $stmt->execute([(int)($_GET['id'] ?? 0)]);
    $item = $stmt->fetch();
    $titles['item'] = $item ? $item['title'] : 'Товар не найден';
    if (!$item) http_response_code(404);
}

function tokenField() {
    echo '<input type="hidden" name="token" value="' . h($_SESSION['token']) . '">';
}

function shoppingButton($id, $inList) {
    if (!isset($_SESSION['uid'])) {
        echo '<a href="?page=auth">Войти для добавления</a>';
        return;
    }
    ?>
    <form method="post">
        <?php tokenField(); ?>
        <input type="hidden" name="id" value="<?= $id ?>">
        <button name="action" value="<?= $inList ? 'remove' : 'add' ?>">
            <?= $inList ? 'Убрать из списка' : 'В список' ?>
        </button>
    </form>
    <?php
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($titles[$page]) ?> · Разворот</title>
    <link rel="stylesheet" href="style.css">
    <script defer src="slider.js"></script>
</head>
<body>
<header>
    <nav class="wrap">
        <a class="brand" href="index.php"><img src="img/logo.svg" alt="" width="34">Разворот</a>
        <?php foreach (['home','shop','about'] as $key): ?>
            <a href="?page=<?= $key ?>" class="<?= $page === $key ? 'current' : '' ?>"><?= $titles[$key] ?></a>
        <?php endforeach; ?>
        <a href="index.php#collection">Коллекция</a>
        <a href="#contacts">Контакты</a>
        <?php if ($uid): ?>
            <a href="?page=list">Список (<?= count($saved) ?>)</a>
            <form method="post">
                <?php tokenField(); ?>
                <button name="action" value="logout">Выйти · <?= h($_SESSION['login']) ?></button>
            </form>
        <?php else: ?>
            <a class="btn" href="?page=auth">Войти</a>
        <?php endif; ?>
    </nav>
</header>
<main class="wrap">
    <?php if (isset($_SESSION['notice'])): ?>
        <p class="notice" role="status"><?= h($_SESSION['notice']) ?></p>
        <?php unset($_SESSION['notice']); ?>
    <?php endif; ?>

    <?php if ($page === 'home'): ?>
        <section class="hero">
            <div>
                <small>МАГАЗИН БЛОКНОТОВ</small>
                <h1>Разворот</h1>
                <p>Подбираем блокноты для записей, планов и рисунков. От карманной книжки в клетку до большого альбома с чистыми листами.</p>
                <a class="btn" href="?page=shop">Перейти в магазин →</a>
            </div>
            <div class="slider" aria-label="Обложки блокнотов">
                <?php foreach ($products as $i => $p): ?>
                    <a class="slide" href="?page=item&amp;id=<?= $p['id'] ?>" <?= $i ? 'hidden' : '' ?>>
                        <img src="img/<?= $p['id'] ?>.svg" alt="Блокнот <?= h($p['title']) ?>">
                        <?= h($p['title']) ?> · <?= $p['price'] ?> ₽
                    </a>
                <?php endforeach; ?>
                <button id="prev" aria-label="Назад">←</button>
                <button id="play" aria-label="Пауза">Ⅱ</button>
                <button id="next" aria-label="Вперёд">→</button>
            </div>
        </section>
        <section id="collection">
            <h2>Коллекция</h2>
            <div class="cards">
                <?php foreach ($products as $p): ?>
                    <a href="?page=item&amp;id=<?= $p['id'] ?>">
                        <img src="img/<?= $p['id'] ?>.svg" alt="">
                        <strong><?= h($p['title']) ?></strong> · <?= $p['price'] ?> ₽
                        <div><?= h($p['summary']) ?></div>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>

    <?php elseif ($page === 'shop' || $page === 'list'): ?>
        <h1><?= $titles[$page] ?></h1>
        <?php if ($page === 'list' && !$saved): ?>
            <p>Список пока пуст. <a href="?page=shop">Выбрать блокнот</a></p>
        <?php else: ?>
            <table>
                <thead><tr><th>Обложка</th><th>Блокнот</th><th>Цена</th><th>Список покупок</th></tr></thead>
                <tbody>
                <?php $sum = 0;
                foreach ($products as $p):
                    $id = $p['id'];
                    $inList = in_array($id, $saved);
                    if ($page === 'list' && !$inList) continue;
                    $sum += $p['price'];
                    $url = '?page=item&amp;id=' . $id;
                ?>
                    <tr>
                        <td><a href="<?= $url ?>"><img src="img/<?= $id ?>.svg" alt="<?= h($p['title']) ?>"></a></td>
                        <td><a href="<?= $url ?>"><strong><?= h($p['title']) ?></strong></a><br><?= h($p['summary']) ?></td>
                        <td><?= $p['price'] ?> ₽</td>
                        <td><?php shoppingButton($id, $inList); ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php if ($page === 'list'): ?>
                <p>Итого <strong><?= $sum ?> ₽</strong> · <a href="?page=shop">Продолжить выбор</a></p>
            <?php endif; ?>
        <?php endif; ?>

    <?php elseif ($page === 'item'): ?>
        <a href="?page=shop">← В магазин</a>
        <?php if (!$item): ?>
            <h1>Товар не найден</h1>
        <?php else: ?>
            <article class="detail">
                <img src="img/<?= $item['id'] ?>.svg" alt="Обложка <?= h($item['title']) ?>">
                <div>
                    <h1><?= h($item['title']) ?></h1>
                    <p><?= h($item['description']) ?></p>
                    <ul>
                        <li>Формат — <?= h($item['size']) ?></li>
                        <li>Бумага — <?= h($item['paper']) ?></li>
                        <li>Страниц — <?= $item['pages'] ?></li>
                        <li>В наличии — <?= $item['stock'] ?> шт.</li>
                    </ul>
                    <h2><?= $item['price'] ?> ₽</h2>
                    <?php shoppingButton($item['id'], in_array($item['id'],$saved)); ?>
                </div>
            </article>
        <?php endif; ?>

    <?php elseif ($page === 'auth'): ?>
        <section class="narrow">
            <h1>Вход и регистрация</h1>
            <p>Для нового аккаунта придумайте логин и пароль, затем нажмите «Регистрация».</p>
            <form method="post">
                <?php tokenField(); ?>
                <label>Логин (3–24 буквы, цифры, дефис или _)
                    <input name="login" required minlength="3" maxlength="24" autocomplete="username">
                </label>
                <label>Пароль (от 6 символов, до 72 байт)
                    <input name="password" type="password" minlength="6" maxlength="72" required>
                </label>
                <button name="action" value="login">Войти</button>
                <button name="action" value="register">Регистрация</button>
            </form>
        </section>
    <?php elseif ($page === 'about'): ?>
        <section class="narrow">
            <h1>О магазине</h1>
            <p>«Разворот» — небольшой московский магазин бумажных блокнотов. Для каждой серии мы подбираем свою обложку и разметку листов.</p>
            <h2>Как выбрать формат</h2>
            <p>А6 помещается в карман куртки. А5 удобно брать на лекции. В5 подойдёт для больших схем и рисунков.</p>
            <h2>Обратная связь</h2>
            <?php if ($uid): ?>
                <form method="post">
                    <?php tokenField(); ?>
                    <label>Почта для ответа<input type="email" name="email" required></label>
                    <label>Сообщение<textarea rows="4" name="message" maxlength="1000" required></textarea></label>
                    <button name="action" value="feedback">Отправить</button>
                </form>
            <?php else: ?>
                <a href="?page=auth">Войдите, чтобы написать нам</a>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</main>
<footer id="contacts">
    <div class="wrap">
        <span>© 2026 Разворот</span>
        <span>Москва · Ежедневно с 10 до 19</span>
        <a href="mailto:razvorot@example.com">razvorot@example.com</a>
    </div>
</footer>
</body>
</html>
