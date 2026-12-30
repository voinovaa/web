<?php
ini_set('display_errors','0');
$mysql = new mysqli(...(require dirname(__DIR__, 2) . '/lab5-config.php'));
$mysql->set_charset('utf8mb4');
if (!$mysql->query("SHOW TABLES LIKE 'terms'")->num_rows) {
    $mysql->query(<<<'SQL'
CREATE TABLE IF NOT EXISTS `terms` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `definition` text NOT NULL,
  `image` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
SQL
    );
    $mysql->query(<<<'SQL'
INSERT IGNORE INTO `terms` VALUES (1,'HTML','Язык разметки гипертекста для создания структуры веб-страниц.','html.jpg'),(2,'CSS','Язык описания внешнего вида и оформления веб-страниц.','css.jpg'),(3,'PHP','Серверный язык программирования для разработки веб-приложений.','php.jpg'),(4,'MySQL','Система управления реляционными базами данных.','mysql.jpg'),(5,'Сервер','Компьютер или программа, предоставляющие ресурсы другим устройствам.','server.jpg'),(6,'Алгоритм','Последовательность действий для решения определённой задачи.','algorithm.jpg'),(7,'Браузер','Программа для просмотра веб-страниц.','browser.jpg'),(8,'Сеть','Совокупность устройств, соединённых для обмена данными.','network.jpg'),(9,'База данных','Организованная совокупность данных для хранения и обработки.','database.jpg'),(10,'JavaScript','Язык программирования для создания интерактивных веб-страниц.','javascript.jpg');
SQL
    );
}
