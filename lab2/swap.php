<?php
declare(strict_types=1);

/**
 * Меняет местами значения двух переменных, переданных по ссылке.
 *
 * @param mixed $a Первая переменная.
 * @param mixed $b Вторая переменная.
 * @return void
 */
$swap = function (mixed &$a, mixed &$b): void {
	$temp = $a;
	$a = $b;
	$b = $temp;
};

$a = 5;
$b = 8;
$swap($a, $b);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Анонимная функция swap</title>
</head>
<body>
	<h1>Анонимная функция swap</h1>
	<p>5 === $b: <?php var_dump(5 === $b); ?></p>
	<p>8 === $a: <?php var_dump(8 === $a); ?></p>
</body>
</html>