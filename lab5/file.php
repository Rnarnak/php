<?php
declare(strict_types=1);

const USERS_FILE = __DIR__ . '/users.txt';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$fname = htmlspecialchars(strip_tags(trim((string) ($_POST['fname'] ?? ''))), ENT_QUOTES, 'UTF-8');
	$lname = htmlspecialchars(strip_tags(trim((string) ($_POST['lname'] ?? ''))), ENT_QUOTES, 'UTF-8');

	if ($fname !== '' && $lname !== '') {
		$line = "{$fname} {$lname}" . PHP_EOL;
		$handle = fopen(USERS_FILE, 'ab');
		if ($handle !== false) {
			fwrite($handle, $line);
			fclose($handle);
		}
	}

	header('Location: ' . $_SERVER['PHP_SELF']);
	exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Работа с файлами</title>
</head>
<body>

<h1>Заполните форму</h1>

<form method="post" action="<?= htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') ?>">

Имя: <input type="text" name="fname"><br>
Фамилия: <input type="text" name="lname"><br>

<br>

<input type="submit" value="Отправить!">

</form>

<?php
if (is_file(USERS_FILE)) {
	$lines = file(USERS_FILE, FILE_IGNORE_NEW_LINES);
	if (is_array($lines)) {
		echo '<hr><pre>';
		foreach ($lines as $index => $row) {
			$lineNumber = $index + 1;
			echo $lineNumber . ' ' . htmlspecialchars($row, ENT_QUOTES, 'UTF-8') . '<br>' . PHP_EOL;
		}
		echo '</pre>';
	}
	echo '<p>Размер файла: ' . filesize(USERS_FILE) . ' байт</p>';
}
?>

</body>
</html>