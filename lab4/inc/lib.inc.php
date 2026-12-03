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
function drawTable(int $cols = 10, int $rows = 10, string $color = '#ffff00'): int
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

/**
 * Отрисовывает навигационное меню (вертикальное или горизонтальное).
 *
 * @param array $menu Массив с пунктами меню (ключи 'link' и 'href').
 * @param bool $vertical Ориентация меню: true — вертикальное, false — горизонтальное.
 * @return void
 */
function getMenu(array $menu, bool $vertical = true): void
{
	$class = $vertical ? 'menu' : 'menu horizontal';
	echo "<ul class=\"{$class}\">";
	foreach ($menu as $item) {
		echo "<li><a href='{$item['href']}'>{$item['link']}</a></li>";
	}
	echo '</ul>';
}