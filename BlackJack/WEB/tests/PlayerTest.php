<?php
use PHPUnit\Framework\TestCase;

use function PHPUnit\Framework\assertFalse;
use function PHPUnit\Framework\assertInstanceOf;
use function PHPUnit\Framework\assertTrue;

require_once __DIR__. '/../../lib/BlackJack_Web/src/BlackJack/Player.php';
require_once __DIR__. '/../../lib/BlackJack_Web/src/BlackJack/HumanPlayer.php';
require_once __DIR__. '/../../lib/BlackJack_Web/src/BlackJack/Hand.php';
require_once __DIR__. '/../../lib/BlackJack_Web/src/BlackJack/Card.php';

final class PlayerTest extends TestCase
{
    public function testStand(): void
    {
        $player = new HumanPlayer(new Hand());
        assertFalse($player->isStand());
        $player->stand();
        assertTrue($player->isStand());
    }

    public function testGetPlayerHand(): void
    {
        $player = new HumanPlayer(new Hand());
        assertInstanceOf(Hand::class, $player->getPlayerHand());
    }
}
