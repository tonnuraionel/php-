<?php

require_once __DIR__ . '/../src/Controller/GameController.php';
require_once __DIR__ . '/../src/BlackJack/GameStatus.php';

session_start();

$game = new GameController();

// gameへの送信データ
$game->handleRequest();

// viewへの送信データ
$viewData  = $game->prepareViewData();

include __DIR__ . '/../views/gameViews.php';
