<?php

require_once __DIR__ . '/Card.php';
require_once __DIR__ . '/Deck.php';

class Test_BLACKJACK_Deck extends Deck
{
    public function __construct()
    {
        $this->createCards();
    }

    // 52枚のカードを生成するクラス
    public function createCards(): void
    {
        $this->cards = [];
        foreach (['hearts'] as $suit) {
            foreach (['J', 'Q', 'A', '4', 'A', '6', '7', '8', '9', '10', 'J', 'Q', 'K'] as $rank) {
                $this->cards[] = new Card($suit, $rank);
            }
        }
    }
}
