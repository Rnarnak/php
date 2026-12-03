<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Функции PHP</title>
</head>
<body>
	<h1>Загруженные модули</h1>
	<pre>
<?php
$extensions = get_loaded_extensions();
$totalFunctions = 0;

foreach ($extensions as $extension) {
	echo "<h2>{$extension}</h2>\n";
	$functions = get_extension_funcs($extension);
	if (is_array($functions)) {
		print_r($functions);
		$totalFunctions += count($functions);
	}
}

echo "\nОбщее количество функций: {$totalFunctions}\n";
?>
	</pre>
</body>
</html>