<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

$link = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
if ($link === false) {
	exit('Ошибка подключения к базе данных: ' . mysqli_connect_error());
}

if (!mysqli_set_charset($link, DB_CHARSET)) {
	exit('Ошибка установки кодировки: ' . mysqli_error($link));
}

// Удаление записи по GET-параметру del
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['del'])) {
	$id = (int) filter_input(INPUT_GET, 'del', FILTER_VALIDATE_INT);
	if ($id > 0) {
		$sqlDelete = "DELETE FROM `msgs` WHERE `id` = {$id}";
		mysqli_query($link, $sqlDelete);
	}
	header('Location: ' . $_SERVER['PHP_SELF']);
	exit;
}

// Приём данных из формы (POST) и вставка в таблицу msgs
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$rawName = trim((string) ($_POST['name'] ?? ''));
	$rawEmail = trim((string) ($_POST['email'] ?? ''));
	$rawMsg = trim((string) ($_POST['msg'] ?? ''));

	if ($rawName !== '' && $rawEmail !== '' && $rawMsg !== '') {
		$nameEsc = mysqli_real_escape_string($link, htmlspecialchars($rawName, ENT_QUOTES, 'UTF-8'));
		$emailEsc = mysqli_real_escape_string($link, htmlspecialchars($rawEmail, ENT_QUOTES, 'UTF-8'));
		$msgEsc = mysqli_real_escape_string($link, htmlspecialchars($rawMsg, ENT_QUOTES, 'UTF-8'));

		$sqlInsert = "INSERT INTO `msgs` (`name`, `email`, `msg`) VALUES ('{$nameEsc}', '{$emailEsc}', '{$msgEsc}')";
		mysqli_query($link, $sqlInsert);
	}

	header('Location: ' . $_SERVER['PHP_SELF']);
	exit;
}

// Выборка всех записей в обратном порядке
$sqlSelect = 'SELECT `id`, `name`, `email`, `msg` FROM `msgs` ORDER BY `id` DESC';
$result = mysqli_query($link, $sqlSelect);

mysqli_close($link);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Гостевая книга</title>
</head>
<body>

<h1>Гостевая книга</h1>

<form action="<?= htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') ?>" method="post">

Ваше имя:<br>
<input type="text" name="name" required><br>
Ваш E-mail:<br>
<input type="email" name="email" required><br>
Сообщение:<br>
<textarea name="msg" cols="50" rows="5" required></textarea><br>
<br>
<input type="submit" value="Добавить!">

</form>

<?php
if ($result !== false) {
	$count = mysqli_num_rows($result);
	echo '<p>Записей в гостевой книге: ' . $count . '</p>';

	while ($row = mysqli_fetch_assoc($result)) {
		$id = (int) $row['id'];
		$name = (string) $row['name'];
		$email = (string) $row['email'];
		$msg = nl2br((string) $row['msg']);
		$delUrl = htmlspecialchars($_SERVER['PHP_SELF'] . '?del=' . $id, ENT_QUOTES, 'UTF-8');

		echo '<hr>';
		echo "<p><strong>{$name}</strong> (<a href=\"mailto:{$email}\">{$email}</a>)</p>";
		echo "<p>{$msg}</p>";
		echo "<p><a href=\"{$delUrl}\" onclick=\"return confirm('Удалить эту запись?');\">Удалить</a></p>";
	}

	mysqli_free_result($result);
}
?>

</body>
</html>