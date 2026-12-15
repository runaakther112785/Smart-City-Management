<?php
require_once __DIR__ . '/config.php';
header('Location: ' . BASE_URL . (empty($_SESSION['admin_id']) ? '/login.php' : '/dashboard.php'));
exit;
