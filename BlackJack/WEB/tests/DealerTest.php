<?php
use PHPUnit\Framework\TestCase;

use function PHPUnit\Framework\assertFalse;
use function PHPUnit\Framework\assertSame;
use function PHPUnit\Framework\assertTrue;

require_once __DIR__. '/../../lib/BlackJack_Web/src/BlackJack/Player.php';
require_once __DIR__. '/../../lib/BlackJack_Web/src/BlackJack/Dealer.php';
require_once __DIR__. '/../../lib/BlackJack_Web/src/BlackJack/Hand.php';
require_once __DIR__. '/../../lib/BlackJack_Web/src/BlackJack/Card.php';

final class DealerTest extends TestCase
{
    public function testPlayTurn(): void
    {
        $dealer = new Dealer(new Hand());
        $dealer->getPlayerHand()->addCard(new Card('a', 'J'));
        $dealer->getPlayerHand()->addCard(new Card('a', '6'));
        $dealer2 = new Dealer(new Hand());
        $dealer2->getPlayerHand()->addCard(new Card('a', 'J'));
        $dealer2->getPlayerHand()->addCard(new Card('a', '7'));
        assertTrue($dealer->playTurn());
        assertFalse($dealer2->playTurn());
    }
}
