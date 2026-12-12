<?php
// Dealer
require_once __DIR__ . '/Player.php';

class Dealer extends Player
{
    private const LIMIT_SCORE = 17;

    public function playTurn(): bool
    {
        return $this->getPlayerHand()->getScore() < self::LIMIT_SCORE;
    }
}
