<?php
declare(strict_types=1);

if (!isset($_SESSION['visited_pages']) || !is_array($_SESSION['visited_pages'])) {
	$_SESSION['visited_pages'] = [];
}

$currentPage = (string) ($_SERVER['REQUEST_URI'] ?? $_SERVER['PHP_SELF'] ?? '');
if ($currentPage !== '') {
	$_SESSION['visited_pages'][] = $currentPage;
}