<?php
declare(strict_types=1);

$result = null;
$num1Input = '';
$num2Input = '';
$operator = '+';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$num1Input = trim($_POST['num1'] ?? '');
	$num2Input = trim($_POST['num2'] ?? '');
	$operator = trim($_POST['operator'] ?? '+');

	$num1 = filter_var(str_replace(',', '.', $num1Input), FILTER_VALIDATE_FLOAT);
	$num2 = filter_var(str_replace(',', '.', $num2Input), FILTER_VALIDATE_FLOAT);

	if ($num1 === false || $num2 === false) {
		$result = 'Ошибка: введите корректные числа!';
	} else {
		switch ($operator) {
			case '+':
				$result = "{$num1} + {$num2} = " . ($num1 + $num2);
				break;
			case '-':
				$result = "{$num1} - {$num2} = " . ($num1 - $num2);
				break;
			case '*':
				$result = "{$num1} * {$num2} = " . ($num1 * $num2);
				break;
			case '/':
				if ($num2 == 0.0) {
					$result = 'Ошибка: на ноль делить нельзя!';
				} else {
					$result = "{$num1} / {$num2} = " . ($num1 / $num2);
				}
				break;
			default:
				$result = 'Ошибка: неизвестный оператор!';
		}
	}
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Калькулятор</title>
</head>
<body>

<h1>Калькулятор</h1>

<?php if ($result !== null): ?>
	<p><strong>Результат:</strong> <?= htmlspecialchars((string) $result, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>

<form action="<?= htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') ?>" method="post">

<p><label for="num1">Число 1</label><br>
<input type="text" name="num1" id="num1" value="<?= htmlspecialchars($num1Input, ENT_QUOTES, 'UTF-8') ?>" required></p>

<p><label for="operator">Оператор</label><br>
<select name="operator" id="operator">
    <option value="+" <?= $operator === '+' ? 'selected' : '' ?>>+</option>
    <option value="-" <?= $operator === '-' ? 'selected' : '' ?>>-</option>
    <option value="*" <?= $operator === '*' ? 'selected' : '' ?>>*</option>
    <option value="/" <?= $operator === '/' ? 'selected' : '' ?>>/</option>
</select></p>

<p><label for="num2">Число 2</label><br>
<input type="text" name="num2" id="num2" value="<?= htmlspecialchars($num2Input, ENT_QUOTES, 'UTF-8') ?>" required></p>

<button type="submit">Считать!</button>

</form>

</body>
</html>