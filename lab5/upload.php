<?php
declare(strict_types=1);

const UPLOAD_DIR = __DIR__ . '/../../upload';

$uploadInfo = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['fupload'])) {
	$file = $_FILES['fupload'];
	$name = (string) ($file['name'] ?? '');
	$size = (int) ($file['size'] ?? 0);
	$tmpName = (string) ($file['tmp_name'] ?? '');
	$error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);

	$mimeType = ($tmpName !== '' && is_file($tmpName))
		? (string) mime_content_type($tmpName)
		: (string) ($file['type'] ?? '');

	$uploadInfo .= '<p>Имя файла: ' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '<br>';
	$uploadInfo .= 'Размер: ' . $size . ' байт<br>';
	$uploadInfo .= 'Временный файл: ' . htmlspecialchars($tmpName, ENT_QUOTES, 'UTF-8') . '<br>';
	$uploadInfo .= 'Тип (mime_content_type): ' . htmlspecialchars($mimeType, ENT_QUOTES, 'UTF-8') . '<br>';
	$uploadInfo .= 'Код ошибки: ' . $error . '</p>';

	if ($error === UPLOAD_ERR_OK && $mimeType === 'image/jpeg' && is_file($tmpName)) {
		if (!is_dir(UPLOAD_DIR)) {
			mkdir(UPLOAD_DIR, 0755, true);
		}

		$hash = hash_file('sha256', $tmpName);
		$targetPath = UPLOAD_DIR . '/' . $hash . '.jpg';

		if (move_uploaded_file($tmpName, $targetPath)) {
			$uploadInfo .= '<p>Файл сохранён как: <code>' . htmlspecialchars($hash . '.jpg', ENT_QUOTES, 'UTF-8') . '</code></p>';
		} else {
			$uploadInfo .= '<p>Ошибка при перемещении файла в каталог upload.</p>';
		}
	} elseif ($error === UPLOAD_ERR_OK) {
		$uploadInfo .= '<p>Файл не перемещён: допускаются только изображения типа image/jpeg.</p>';
	}
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Загрузка файла на сервер</title>
</head>
<body>
	<h1>Загрузка изображения</h1>
	<div>
		<?= $uploadInfo ?>
	</div>
	<form enctype="multipart/form-data"
		  action="<?= htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') ?>" method="post">
		<p>
			<input type="hidden" name="MAX_FILE_SIZE" value="10485760">
			<input type="file" name="fupload" accept="image/jpeg"><br><br>
			<button type="submit">Загрузить</button>
		</p>
	</form>
	<p><a href="gallery.php">Перейти в галерею →</a></p>
</body>
</html>
