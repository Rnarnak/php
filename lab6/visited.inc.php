<?php
declare(strict_types=1);
?>
<h2>Список посещённых страниц</h2>
<?php
if (!empty($_SESSION['visited_pages']) && is_array($_SESSION['visited_pages'])) {
	echo '<ul>';
	foreach ($_SESSION['visited_pages'] as $page) {
		echo '<li>' . htmlspecialchars((string) $page, ENT_QUOTES, 'UTF-8') . '</li>';
	}
	echo '</ul>';
}
?>