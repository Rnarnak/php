<?php
declare(strict_types=1);

$result = null;
$num1Input = '';
$num2Input = '';
$operator = '+';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$num1Input = trim((string) ($_POST['num1'] ?? ''));
	$num2Input = trim((string) ($_POST['num2'] ?? ''));
	$operator = trim((string) ($_POST['operator'] ?? '+'));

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

<?php if ($result !== null): ?>
	<p><strong>Результат:</strong> <?= htmlspecialchars((string) $result, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>

<form action="<?= htmlspecialchars($_SERVER['REQUEST_URI'], ENT_QUOTES, 'UTF-8') ?>" method="post">
  <label>Число 1:</label>
  <br>
  <input name="num1" type="text" value="<?= htmlspecialchars($num1Input, ENT_QUOTES, 'UTF-8') ?>" required>
  <br>
  <label>Оператор:</label>
  <br>
  <input name="operator" type="text" value="<?= htmlspecialchars($operator, ENT_QUOTES, 'UTF-8') ?>" required>
  <br>
  <label>Число 2:</label>
  <br>
  <input name="num2" type="text" value="<?= htmlspecialchars($num2Input, ENT_QUOTES, 'UTF-8') ?>" required>
  <br>
  <br>
  <input type="submit" value="Считать">
</form>
