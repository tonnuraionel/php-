<?php
// HumanPlayer
require_once __DIR__ . '/Player.php';

class HumanPlayer extends Player
{
    private bool $hitOrStand = true;

    public function hitOrStand(): void
    {
        if ($this->hitOrStand === false) {
            $this->stand();
        }
    }

    public function setHitOrStand(bool $input): void
    {
        $this->hitOrStand = $input;
    }

    public function playTurn(): bool
    {
        return $this->hitOrStand;
    }

    public function firstTwoCardView(): void
    {
    }

    public function playerQuestion(): void
    {
        echo 'カードを引きますか? (Y/N)';
    }
}
