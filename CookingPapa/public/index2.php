<?php
require_once __DIR__ . '/../src/controller/loginController.php';

session_start();

$login = new loginController();
// MODEL送信用
$login->handleRequest();
// VIEW送信用
$viewsError = $login->viewErrors();

if (count($viewsError) === 0 && $login->getLoginExecute()) {
    header('Location: /lib/CookingPapa/public/index3.php');
    exit;
} else {
    include __DIR__ . '/../views/loginView.php';
}
