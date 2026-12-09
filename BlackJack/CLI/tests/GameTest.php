<?php
use PHPUnit\Framework\TestCase;

use function PHPUnit\Framework\assertInstanceOf;
use function PHPUnit\Framework\assertNotEmpty;
use function PHPUnit\Framework\assertNotSame;
use function PHPUnit\Framework\assertSame;
use function PHPUnit\Framework\assertTrue;

require_once __DIR__. '/../../lib/BlackJack/Game.php';
require_once __DIR__. '/../../lib/BlackJack/Player.php';
require_once __DIR__. '/../../lib/BlackJack/HumanPlayer.php';
require_once __DIR__. '/../../lib/BlackJack/Dealer.php';
require_once __DIR__. '/../../lib/BlackJack/CpuPlayer.php';
require_once __DIR__. '/../../lib/BlackJack/Hand.php';
require_once __DIR__. '/../../lib/BlackJack/Deck.php';
require_once __DIR__. '/../../lib/BlackJack/Card.php';

final class GameTest extends TestCase
{
    public function testGetPlayer(): void
    {
        $game = new Game(3);
        $player = $game->getPlayer();
        foreach($player as $players) {
            assertInstanceOf(Player::class, $players);
        }
    }
    public function testGetWinner(): void
    {
        $game = new Game(3);
        assertSame([], $game->getWinner());
    }
    public function testDealCards(): void
    {
        $game = new Game(3);
        $game->start();
        $game->dealCards();
        $player = $game->getPlayer();
        foreach ($player as $players) {
            assertSame(2, count($players->getPlayerHand()->getCards()));
        }
    }
    public function testPlay(): void
    {
        $game = new Game(3);
        $game->start();
        $game->dealCards();
        $game->play();
        assertNotSame([], $game->getWinner());
    }
}
