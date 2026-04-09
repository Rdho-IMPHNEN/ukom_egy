<?php
require_once __DIR__ . '/../app/bootstrap.php';
use function App\current_user;

if (current_user()) {
	header('Location: ' . BASE_URL . 'dashboard.php');
	exit;
} else {

	header('Location: ' . BASE_URL . 'login-modern.php');
	exit;
} 