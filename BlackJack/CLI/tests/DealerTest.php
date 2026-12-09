<?php
use PHPUnit\Framework\TestCase;

use function PHPUnit\Framework\assertFalse;
use function PHPUnit\Framework\assertSame;
use function PHPUnit\Framework\assertTrue;

require_once __DIR__. '/../../lib/BlackJack/Player.php';
require_once __DIR__. '/../../lib/BlackJack/Dealer.php';
require_once __DIR__. '/../../lib/BlackJack/Hand.php';
require_once __DIR__. '/../../lib/BlackJack/Card.php';

final class DealerTest extends TestCase
{
    public function testHitOrStand(): void
    {
        $dealer = new Dealer('竹内', new Hand());
        $dealer->getPlayerHand()->addCard(new Card('a', 'J'));
        $dealer->getPlayerHand()->addCard(new Card('a', '6'));
        $dealer->hitOrStand();
        $dealer2 = new Dealer('竹内', new Hand());
        $dealer2->getPlayerHand()->addCard(new Card('a', 'J'));
        $dealer2->getPlayerHand()->addCard(new Card('a', '7'));
        $dealer2->hitOrStand();
        assertFalse($dealer->isStand());
        assertTrue($dealer2->isStand());
    }
    public function testGetLimitScore(): void
    {
        $dealer = new Dealer('竹内', new Hand());
        assertSame(17, $dealer->getLimitScore());
    }
    public function testPlayTurn(): void
    {
        $dealer = new Dealer('竹内', new Hand());
        $dealer->getPlayerHand()->addCard(new Card('a', 'J'));
        $dealer->getPlayerHand()->addCard(new Card('a', '6'));
        $dealer2 = new Dealer('竹内', new Hand());
        $dealer2->getPlayerHand()->addCard(new Card('a', 'J'));
        $dealer2->getPlayerHand()->addCard(new Card('a', '7'));
        assertTrue($dealer->playTurn());
        assertFalse($dealer2->playTurn());
    }
}
