<?php

require_once __DIR__ . '/Card.php';

class Hand
{
    private array $cards = [];
    private const BUST_SCORE = 21;

    public function addCard(Card $card): void
    {
        $this->cards[] = $card;
    }

    public function getScore(): int
    {
        $score = 0;
        $A_exists_flag = false;
        foreach ($this->cards as $card) {
            $score += Card::CARD_RANKS[$card->getRank()];
            if ($card->getRank() === 'A') {
                $A_exists_flag = true;
            }
        }
        if ($score < 12 && $A_exists_flag) {
            $score += Card::RANK_A_PLUS;
        }
        return $score;
    }

    public function getCards(): array
    {
        return $this->cards;
    }

    public function isBust(): bool
    {
        return $this->getScore() > self::BUST_SCORE;
    }
}
