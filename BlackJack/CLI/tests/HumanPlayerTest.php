<?php
use PHPUnit\Framework\TestCase;

use function PHPUnit\Framework\assertFalse;
use function PHPUnit\Framework\assertSame;
use function PHPUnit\Framework\assertTrue;

require_once __DIR__. '/../../lib/BlackJack/Player.php';
require_once __DIR__. '/../../lib/BlackJack/HumanPlayer.php';
require_once __DIR__. '/../../lib/BlackJack/Hand.php';

final class HumanPlayerTest extends TestCase
{
    public function testHitOrStand(): void
    {
        $human = new HumanPlayer('竹内', new Hand());
        $human->hitOrStand();
        assertFalse($human->isStand());

        $human->setHitOrStand(false);
        $human->hitOrStand();
        assertTrue($human->isStand());
    }
    public function testPlayTurn(): void
    {
        $human = new HumanPlayer('竹内', new Hand());
        assertTrue($human->playTurn());

        $human->setHitOrStand(false);
        assertFalse($human->playTurn());
    }
}
