<?php
declare(strict_types=1);

if (!isset($_SESSION['visited_pages']) || !is_array($_SESSION['visited_pages'])) {
	$_SESSION['visited_pages'] = [];
}

$currentPage = (string) (parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH) ?: ($_SERVER['PHP_SELF'] ?? ''));
if ($currentPage !== '') {
	$_SESSION['visited_pages'][] = $currentPage;
}
