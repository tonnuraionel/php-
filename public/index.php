<?php
require_once __DIR__ . '/../src/controller/addAccountController.php';

$controller = new addAccountController();

// MODEL送信用
$controller->handleRequest();

// VIEW送信用
$viewsErrors = $controller->viewErrors();


include __DIR__ . '/../views/addAccountView.php';
