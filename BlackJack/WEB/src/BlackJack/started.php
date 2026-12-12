<?php

require_once __DIR__ . '/../BlackJack/Game.php';
require_once __DIR__ . '/../Controller/GameController.php';
require_once __DIR__ . '/../BlackJack/Player.php';
require_once __DIR__ . '/../BlackJack/HumanPlayer.php';
require_once __DIR__ . '/../BlackJack/Dealer.php';

$game = new Game;
$con = new GameController;

$con->getGame();
$con->game->start();
$con->sample();
