<?php

require_once __DIR__ . '/Card.php';

class Deck
{
    protected array $cards = [];

    public function __construct()
    {
        $this->createCards();
        $this->shuffle();
    }

    // 52枚のカードを生成するクラス
    public function createCards(): void
    {
        $this->cards = [];
        foreach (['hearts', 'diamonds', 'clubs', 'spades'] as $suit) {
            foreach (['A', '2', '3', '4', '5', '6', '7', '8', '9', '10', 'J', 'Q', 'K'] as $rank) {
                $this->cards[] = new Card($suit, $rank);
            }
        }
    }

    public function outCards(): bool
    {
        return count($this->cards) === 0;
    }

    // シャッフルするクラス
    public function shuffle(): void
    {
        shuffle($this->cards);
    }

    // カードを一枚ドローするクラス
    public function drawCard(): Card
    {
        $drawCard = $this->cards[0];
        array_splice($this->cards, 0, 1);

        return $drawCard;
    }
}
