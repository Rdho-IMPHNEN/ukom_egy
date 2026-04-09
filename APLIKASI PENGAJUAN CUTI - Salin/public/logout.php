<?php
require_once __DIR__ . '/../app/bootstrap.php';
use function App\logout;

logout();

header('Location: ' . BASE_URL . 'login-modern.php');
exit;
?>