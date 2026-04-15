<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
$_SESSION = [];
session_destroy();
header('Location: ' . BASE_PATH . '/login.php');
exit;
