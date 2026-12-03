<?php
define('MY_CONST', 'Привет, мир!');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Константы</title>
</head>
<body>
    <h1>Константы</h1>
    <?php
    if (defined('MY_CONST')) {
        echo 'Значение константы MY_CONST: ' . MY_CONST . '<br>';
    } else {
        echo 'Константа MY_CONST не определена<br>';
    }

    echo 'Текущая версия PHP: ' . PHP_VERSION . '<br>';
    echo 'Директория скрипта: ' . __DIR__ . '<br>';
    ?>
</body>
</html>