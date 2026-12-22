<?php
require_once __DIR__ . '/../src/controller/loginController.php';

$login = new loginController();
// MODEL送信用
$login->handleRequest();
// VIEW送信用
$viewsError = $login->viewErrors();

if (count($viewsError) === 0 && $_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Location: /lib/CookingPapa/views/Main.php');
    exit;
} else {
    include __DIR__ . '/../views/loginView.php';
}
