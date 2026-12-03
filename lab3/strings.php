<?php
declare(strict_types=1);

$login = ' User ';
$password = 'megaP@ssw0rd';
$name = 'иван';
$email = 'ivan@petrov.ru';
$code = '<?=$login?>';

/**
 * Проверяет сложность пароля: минимум 8 символов, хотя бы одна заглавная
 * латинская буква, одна строчная латинская буква и одна цифра.
 *
 * @param string $password Пароль для проверки.
 * @return bool Возвращает true, если пароль надёжный, иначе false.
 */
function checkPassword(string $password): bool
{
	if (strlen($password) < 8) {
		return false;
	}

	return preg_match('/[A-Z]/', $password) === 1
		&& preg_match('/[a-z]/', $password) === 1
		&& preg_match('/[0-9]/', $password) === 1;
}
?>
<!doctype html>
<html lang="ru">
<head>
	<meta charset="utf-8">
	<title>Использование функций обработки строк</title>
</head>
<body>
<?php
$login = strtolower(trim($login));
echo "Логин: {$login}<br>";

$isStrong = checkPassword($password) ? 'надёжный' : 'слишком простой';
echo "Пароль: {$isStrong}<br>";

$name = mb_ucfirst($name, 'UTF-8');
echo "Имя: {$name}<br>";

$isEmailValid = filter_var($email, FILTER_VALIDATE_EMAIL) !== false ? 'корректный' : 'некорректный';
echo "Email ({$email}): {$isEmailValid}<br>";

echo 'Код: ' . htmlspecialchars($code, ENT_QUOTES, 'UTF-8') . '<br>';
?>
</body>
</html>