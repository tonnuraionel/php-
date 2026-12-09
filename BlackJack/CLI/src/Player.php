<?php
// Player
require_once __DIR__ . '/Hand.php';

abstract class Player
{
    protected bool $isStand = false;

    public function __construct(protected string $name, protected Hand $hand)
    {
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function stand(): void
    {
        $this->isStand = true;
    }

    public function isStand(): bool
    {
        return $this->isStand;
    }

    public function isFinish(): bool
    {
        return $this->isStand() || $this->hand->isBust();
    }

    public function addCard(Card $card): void
    {
        $this->hand->addCard($card);
    }

    public function getPlayerHand(): Hand
    {
        return $this->hand;
    }

    public abstract function hitOrStand(): void;
    public abstract function playTurn(): bool;
    public abstract function firstTwoCardView(): void;
    public abstract function playerQuestion(): void;
}
