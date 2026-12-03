<?php
declare(strict_types=1);

use App\Classes\SuperUser;
use App\Classes\User;

spl_autoload_register(function (string $className): void {
	$prefix = 'App\\Classes\\';
	if (str_starts_with($className, $prefix)) {
		$relativeClass = substr($className, strlen($prefix));
		$file = __DIR__ . '/src/Classes/' . str_replace('\\', '/', $relativeClass) . '.php';
		if (is_file($file)) {
			require_once $file;
		}
	}
});
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Пользователи</title>
</head>
<body>

<h1>Пользователи</h1>

<?php
$user1 = new User('Иван Иванов', 'ivan', 'pass123');
$user2 = new User('Мария Петрова', 'maria', 'qwerty');
$user3 = new User('Алексей Смирнов', 'alex', 'secret');

$user1->showInfo();
$user2->showInfo();
$user3->showInfo();

$user = new SuperUser('Администратор', 'admin', 'rootpass', 'administrator');
$user->showInfo();
?>

<hr>
<p><em>Сообщения деструкторов появятся при завершении работы скрипта:</em></p>

</body>
</html>