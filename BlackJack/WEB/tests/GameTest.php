<?php
use PHPUnit\Framework\TestCase;

use function PHPUnit\Framework\assertInstanceOf;
use function PHPUnit\Framework\assertNotEmpty;
use function PHPUnit\Framework\assertNotSame;
use function PHPUnit\Framework\assertSame;
use function PHPUnit\Framework\assertTrue;

require_once __DIR__. '/../../lib/BlackJack_Web/src/BlackJack/Game.php';
require_once __DIR__. '/../../lib/BlackJack_Web/src/BlackJack/Player.php';
require_once __DIR__. '/../../lib/BlackJack_Web/src/BlackJack/HumanPlayer.php';
require_once __DIR__. '/../../lib/BlackJack_Web/src/BlackJack/Dealer.php';
require_once __DIR__. '/../../lib/BlackJack_Web/src/BlackJack/Hand.php';
require_once __DIR__. '/../../lib/BlackJack_Web/src/BlackJack/Deck.php';
require_once __DIR__. '/../../lib/BlackJack_Web/src/BlackJack/Card.php';

require_once __DIR__. '/../../lib/BlackJack_Web/src/BlackJack/Test_BLACKJACK_Deck.php';
require_once __DIR__. '/../../lib/BlackJack_Web/src/BlackJack/Test_BUST_Deck.php';

final class GameTest extends TestCase
{
    public function testStart(): void
    {
        $game = new Game();
        $game->start();
        $player = $game->getPlayers();
        foreach ($player as $players) {
            assertSame(2, count($players->getPlayerHand()->getCards()));
        }
        assertSame('PLAYER_TURN', $game->getGameStatus());
    }
    public function testHit(): void
    {
        $game2 = new Game(new Test_BLACKJACK_Deck());
        $game2->start();
        $game2->hit();
        assertSame(3, count($game2->getPlayers()[0]->getPlayerHand()->getCards()));
        assertSame('PLAYER_TURN', $game2->getGameStatus());
        assertSame(0, count($game2->getWinner()));

        $game3 = new Game(new Test_BUST_Deck());
        $game3->start();
        $game3->hit();
        assertSame(3, count($game3->getPlayers()[0]->getPlayerHand()->getCards()));
        assertSame('FINISHED', $game3->getGameStatus());
        assertSame(1, count($game3->getWinner()));
    }
}
