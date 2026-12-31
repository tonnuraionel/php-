<?php
require_once __DIR__ . '/../src/controller/recipeController.php';

session_start();

$controller = new recipeController();

// MODEL送信用
$controller->handleRequest();

// VIEW送信用
$viewsErrors = $controller->viewErrors();
$viewData = $controller->prepareViewData();

include __DIR__ . '/../views/recipeView.php';
