<?php
declare(strict_types=1);

const UPLOAD_DIR = __DIR__ . '/../../upload';

// Безопасная отдача изображения из закрытого каталога выше public_html
if (isset($_GET['img'])) {
	$imgName = (string) $_GET['img'];
	if (preg_match('/^[a-f0-9]{64}\.jpg$/i', $imgName) === 1) {
		$imgPath = UPLOAD_DIR . '/' . $imgName;
		if (is_file($imgPath)) {
			header('Content-Type: image/jpeg');
			header('Content-Length: ' . (string) filesize($imgPath));
			readfile($imgPath);
			exit;
		}
	}
	http_response_code(404);
	exit;
}

$images = is_dir(UPLOAD_DIR) ? glob(UPLOAD_DIR . '/*.jpg') : [];
if (!is_array($images)) {
	$images = [];
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Галерея изображений</title>
	<style>
		.gallery {
			display: flex;
			flex-wrap: wrap;
			gap: 14px;
			margin-top: 20px;
		}
		.gallery img {
			max-width: 240px;
			height: auto;
			border: 1px solid #ccc;
			padding: 4px;
		}
	</style>
</head>
<body>
	<h1>Галерея изображений</h1>
	<p><a href="upload.php">← Загрузить новое изображение</a></p>

	<?php if (count($images) === 0): ?>
		<p>Изображений пока нет.</p>
	<?php else: ?>
		<div class="gallery">
			<?php foreach ($images as $path): ?>
				<?php
				$fileName = basename($path);
				if (preg_match('/^[a-f0-9]{64}\.jpg$/i', $fileName) !== 1) {
					continue;
				}
				$src = htmlspecialchars($_SERVER['PHP_SELF'] . '?img=' . urlencode($fileName), ENT_QUOTES, 'UTF-8');
				?>
				<img src="<?= $src ?>" alt="Загруженное изображение">
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</body>
</html>
