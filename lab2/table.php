<?php
declare(strict_types=1);

$cols = 10;
$rows = 10;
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
	echo '<table>';
	for ($tr = 1; $tr <= $rows; $tr++) {
		echo '<tr>';
		for ($td = 1; $td <= $cols; $td++) {
			if ($tr === 1 || $td === 1) {
				echo '<th>' . ($tr * $td) . '</th>';
			} else {
				echo '<td>' . ($tr * $td) . '</td>';
			}
		}
		echo '</tr>';
	}
	echo '</table>';
	?>
</body>
</html>