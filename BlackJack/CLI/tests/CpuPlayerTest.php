<?php
use PHPUnit\Framework\TestCase;

use function PHPUnit\Framework\assertFalse;
use function PHPUnit\Framework\assertSame;
use function PHPUnit\Framework\assertTrue;

require_once __DIR__. '/../../lib/BlackJack/Player.php';
require_once __DIR__. '/../../lib/BlackJack/CpuPlayer.php';
require_once __DIR__. '/../../lib/BlackJack/Hand.php';
require_once __DIR__. '/../../lib/BlackJack/Card.php';

final class CpuPlayerTest extends TestCase
{
    public function testHitOrStand(): void
    {
        $cpu = new CpuPlayer('竹内', new Hand());
        $cpu->getPlayerHand()->addCard(new Card('a', 'J'));
        $cpu->getPlayerHand()->addCard(new Card('a', '6'));
        $cpu->hitOrStand();
        $cpu2 = new CpuPlayer('竹内', new Hand());
        $cpu2->getPlayerHand()->addCard(new Card('a', 'J'));
        $cpu2->getPlayerHand()->addCard(new Card('a', '7'));
        $cpu2->hitOrStand();
        assertFalse($cpu->isStand());
        assertTrue($cpu2->isStand());
    }
    public function testGetLimitScore(): void
    {
        $cpu = new CpuPlayer('竹内', new Hand());
        assertSame(17, $cpu->getLimitScore());
    }
    public function testPlayTurn(): void
    {
        $cpu = new CpuPlayer('竹内', new Hand());
        $cpu->getPlayerHand()->addCard(new Card('a', 'J'));
        $cpu->getPlayerHand()->addCard(new Card('a', '6'));
        $cpu2 = new CpuPlayer('竹内', new Hand());
        $cpu2->getPlayerHand()->addCard(new Card('a', 'J'));
        $cpu2->getPlayerHand()->addCard(new Card('a', '7'));
        assertTrue($cpu->playTurn());
        assertFalse($cpu2->playTurn());
    }
}
