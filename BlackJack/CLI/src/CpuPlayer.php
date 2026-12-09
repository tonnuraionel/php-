<?php
// CpuPlayer
require_once __DIR__ . '/Player.php';

class CpuPlayer extends Player
{
    private const LIMIT_SCORE = 17;

    public function hitOrStand(): void
    {
        if ($this->hand->getScore() >= self::LIMIT_SCORE) {
            $this->stand();
        }
    }

    public function getLimitScore(): int
    {
        return self::LIMIT_SCORE;
    }

    public function playTurn(): bool
    {
        return $this->getPlayerHand()->getScore() < $this->getLimitScore();
    }

    public function firstTwoCardView(): void
    {
        echo $this->getName(). 'の引いた2枚目のカードは'. $this->getPlayerHand()->getCards()[1]->getSuit(). 'の'.
        $this->getPlayerHand()->getCards()[1]->getRank(). 'でした。'. PHP_EOL;
    }

    public function playerQuestion(): void
    {
    }
}
