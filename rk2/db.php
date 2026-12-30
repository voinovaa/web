<?php
// При первом запуске SQLite создаёт базу рядом с этим файлом.
$db = new PDO('sqlite:' . __DIR__ . '/shop.sqlite');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$db->exec('PRAGMA foreign_keys = ON');
$db->exec('CREATE TABLE IF NOT EXISTS products (
    id INTEGER PRIMARY KEY, title TEXT, price INTEGER, summary TEXT,
    description TEXT, size TEXT, paper TEXT, pages INTEGER, stock INTEGER
);
CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY, login TEXT UNIQUE, password TEXT
);
CREATE TABLE IF NOT EXISTS shopping (
    user_id INTEGER REFERENCES users(id),
    product_id INTEGER REFERENCES products(id),
    PRIMARY KEY (user_id, product_id)
);
CREATE TABLE IF NOT EXISTS feedback (
    id INTEGER PRIMARY KEY, user_id INTEGER REFERENCES users(id),
    email TEXT, message TEXT, created TEXT DEFAULT CURRENT_TIMESTAMP
)');

if (!$db->query('SELECT COUNT(*) FROM products')->fetchColumn()) {
    $items = [
        [1,'Рассвет',690,'Для утренних страниц','Тёплая кремовая бумага и тонкая линовка помогают вести дневник. Прошитый корешок позволяет раскрыть блокнот на весь разворот.','A5','Линейка, 90 г/м²',160,12],
        [2,'Прибой',540,'Для заметок в дороге','Карманный блокнот с плотной синей обложкой помещается в небольшую сумку. На клетчатой бумаге удобно рисовать схемы маршрутов и записывать расходы.','A6','Клетка, 80 г/м²',96,8],
        [3,'Роща',790,'Для зарисовок с натуры','Гладкие нелинованные листы подходят для карандаша и туши. Жёсткая задняя крышка служит опорой, когда рядом нет стола.','A5','Без разметки, 140 г/м²',112,6],
        [4,'Орбита',850,'Для планов на неделю','На точечной сетке легко разметить неделю под свой график. Две закладки помогут быстро найти текущий разворот и список дел.','B5','В точку, 100 г/м²',192,9],
        [5,'Дюны',490,'Для коротких записей','Лёгкая записная книжка на скобах для списков и быстрых идей. Матовая обложка приятна на ощупь и не бликует на солнце.','A6','Линейка, 80 г/м²',64,15],
        [6,'Сумерки',920,'Для творческих проектов','Широкие листы оставляют место и для эскиза, и для пояснений на полях. Во внутренний карман можно убрать фотографии и вырезки.','B5','Без разметки, 120 г/м²',144,4]
    ];
    $insert = $db->prepare('INSERT OR IGNORE INTO products VALUES (?,?,?,?,?,?,?,?,?)');
    foreach ($items as $item) {
        $insert->execute($item);
    }
}
