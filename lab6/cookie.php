<?php
declare(strict_types=1);

$visits = 0;
if (isset($_COOKIE['visits'])) {
	$visits = (int) $_COOKIE['visits'];
}
$visits++;

$lastVisit = '';
if (isset($_COOKIE['lastVisit'])) {
	$lastVisit = htmlspecialchars(trim((string) $_COOKIE['lastVisit']), ENT_QUOTES, 'UTF-8');
}

$expire = time() + 86400; // 1 сутки
$currentVisit = date('d-m-Y H:i:s');

setcookie('visits', (string) $visits, $expire, '/');
setcookie('lastVisit', $currentVisit, $expire, '/');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Последний визит</title>
</head>
<body>

<h1>Последний визит</h1>

<?php
if ($visits === 1 && $lastVisit === '') {
	echo '<h2>Добро пожаловать!</h2>';
} else {
	echo "<p>Вы зашли на страницу {$visits} раз</p>";
	if ($lastVisit !== '') {
		echo "<p>Последнее посещение: {$lastVisit}</p>";
	}
}
?>

</body>
</html>