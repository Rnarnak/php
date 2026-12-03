<?php
$name = 'Иван';
$age = 20;

$nameType = gettype($name);
$ageType = gettype($age);

$outName = "Меня зовут: $name";
$outAge = "Мне $age лет";

unset($name, $age);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Переменные и вывод</title>
</head>
<body>
    <h1>Переменные и вывод</h1>
    <p><?= $outName ?></p>
    <p><?= $outAge ?></p>
    <p>Тип $name: <?= $nameType ?></p>
    <p>Тип $age: <?= $ageType ?></p>
</body>
</html>