<?php
declare(strict_types=1);

/**
 * Отрисовывает таблицу умножения заданного размера и цвета заголовков.
 *
 * @param int $cols Количество столбцов таблицы.
 * @param int $rows Количество строк таблицы.
 * @param string $color Цвет фона для первой строки и первого столбца.
 * @return int Общее количество вызовов функции.
 */
function getTable(int $cols = 10, int $rows = 10, string $color = 'yellow'): int
{
	static $count = 0;
	$count++;

	echo '<table>';
	for ($tr = 1; $tr <= $rows; $tr++) {
		echo '<tr>';
		for ($td = 1; $td <= $cols; $td++) {
			if ($tr === 1 || $td === 1) {
				echo "<th style=\"background-color: {$color};\">" . ($tr * $td) . '</th>';
			} else {
				echo '<td>' . ($tr * $td) . '</td>';
			}
		}
		echo '</tr>';
	}
	echo '</table>';

	return $count;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Таблица умножения</title>
	<style>
		table {
			border: 2px solid black;
			border-collapse: collapse;
		}

		th,
		td {
			padding: 10px;
			border: 1px solid black;
		}

		th {
			background-color: yellow;
		}
	</style>
</head>
<body>
	<h1>Таблица умножения</h1>
	<?php
	getTable(5, 6, 'red');
	echo '<hr>';
	getTable();
	echo '<hr>';
	getTable(8);
	echo '<hr>';
	$totalCalls = getTable(5, 5);
	echo '<hr>';
	echo "<p>Таблица была отрисована {$totalCalls} раза</p>";
	?>
</body>
</html>