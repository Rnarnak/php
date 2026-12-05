<?php
declare(strict_types=1);

/**
 * Применяет коллбэк-функцию к каждому элементу массива и возвращает новый массив.
 *
 * @param array $array Исходный массив.
 * @param callable $callback Функция обратного вызова.
 * @return array Изменённый массив.
 */
function map(array $array, callable $callback): array
{
	$result = [];
	foreach ($array as $key => $value) {
		$result[$key] = $callback($value);
	}
	return $result;
}

$numbers = [1, 2, 3, 4, 5];
$squared = map($numbers, fn(int|float $n): int|float => $n ** 2); #укороченная запись обычной анонимной функции, для одного выражения,как правило которое применится к каждому элементу
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Функция map</title>
</head>
<body>
	<h1>Функция map</h1>
	<pre><?php print_r($squared); ?></pre>
</body>
</html>
