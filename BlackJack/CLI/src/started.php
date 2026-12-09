<?php

require_once __DIR__ . '/Game.php';
require_once __DIR__ . '/Hand.php';
require_once __DIR__ . '/Card.php';


$game = new Game(2);
$game->start();
$game->dealCards();
$game->play();


// $hand = new Hand();
// $hand->addCard(new Card('a', '9'));
// $hand->addCard(new Card('a', '9'));
// $hand->addCard(new Card('a', 'A'));
// $hand->addCard(new Card('a', '8'));
// echo $hand->getScore();
// $hand2 = new Hand();
// $hand2->addCard(new Card('a', 'A'));
// $hand2->addCard(new Card('a', '10'));
// $hand3 = new Hand();
// $hand3->addCard(new Card('a', 'A'));
// $hand3->addCard(new Card('a', 'A'));
// $hand4 = new Hand();
// $hand4->addCard(new Card('a', 'A'));
// $hand4->addCard(new Card('a', 'A'));
// $hand4->addCard(new Card('a', '9'));
// $hand5 = new Hand();
// $hand5->addCard(new Card('a', 'A'));
// $hand5->addCard(new Card('a', '9'));
// $hand5->addCard(new Card('a', '5'));
// echo $hand->getScore();
// echo $hand2->getScore();
// echo $hand3->getScore();
// echo $hand4->getScore();
// echo $hand5->getScore();
// $hand6 = new Hand();
// $hand6->addCard(new Card('a', 'A'));
// $hand6->addCard(new Card('a', '9'));
// $hand6->addCard(new Card('a', '5'));
// $hand6->addCard(new Card('a', '8'));
// var_export($hand6->isBust());
