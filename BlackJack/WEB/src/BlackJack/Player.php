<?php
// Player
require_once __DIR__ . '/Hand.php';

abstract class Player
{
    protected bool $isStand = false;

    public function __construct(protected Hand $hand)
    {
    }

    public function stand(): void
    {
        $this->isStand = true;
    }

    public function isStand(): bool
    {
        return $this->isStand;
    }

    public function addCard(Card $card): void
    {
        $this->hand->addCard($card);
    }

    public function getPlayerHand(): Hand
    {
        return $this->hand;
    }
}
