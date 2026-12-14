<?php
use PHPUnit\Framework\TestCase;

use function PHPUnit\Framework\assertInstanceOf;
use function PHPUnit\Framework\assertSame;

require_once __DIR__. '/../../lib/BlackJack_Web/src/Controller/GameController.php';
require_once __DIR__. '/../../lib/BlackJack_Web/src/BlackJack/Game.php';
require_once __DIR__. '/../../lib/BlackJack_Web/src/BlackJack/Test_Player_Win.php';

final class GameControllerTest extends TestCase
{
    public function testHandleRequest(): void
    {
        $_SERVER['REQUEST_METHOD'] = 'POST';

        $control = new GameController;

        $_POST['views'] = 'start';
        $control->handleRequest();
        assertSame('PLAYER_TURN', $_SESSION['game']->getGameStatus());
        $_POST['views'] = 'start';
        $control->handleRequest();
        $_POST['views'] = 'hit';
        $control->handleRequest();
        assertSame(3, count($_SESSION['game']->getPlayers()[0]->getPlayerHand()->getCards()));
        $_POST['views'] = 'stand';
        $control->handleRequest();
        assertSame('FINISHED', $_SESSION['game']->getGameStatus());

        unset($_SESSION['game']);
        $_SERVER['REQUEST_METHOD'] = 'GET';
        $_POST['views'] = 'start';
        $control->handleRequest();
        assertSame('READY', $_SESSION['game']->getGameStatus());
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_POST['views'] = 'unchi_buriburi';
        $control->handleRequest();
        assertSame('READY', $_SESSION['game']->getGameStatus());
        $_POST['views'] = 'start';
        $control->handleRequest();
        $_POST['views'] = 'hit';
        $control->handleRequest();
        $_POST['views'] = 'reset';
        $control->handleRequest();
        assertSame(0, count($_SESSION['game']->getPlayers()[0]->getPlayerHand()->getCards()));

        assertInstanceOf(Game::class, $_SESSION['game']);
    }

    public function testPrepareViewData(): void
    {
        $control = new GameController;
        $_SESSION['game'] = new Game(new Test_Player_Win);
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_POST['views'] = 'start';
        $control->handleRequest();
        $_POST['views'] = 'hit';
        $control->handleRequest();
        $_POST['views'] = 'stand';
        $control->handleRequest();
        $viewData = $control->prepareViewData();
        assertSame(21, $viewData['players'][0]['score']);
        assertSame(false, $viewData['players'][0]['hidden']);
        assertSame(true, $viewData['players'][1]['hidden']);
        assertSame(['あなた'], $viewData['winner']);
        assertSame(2, count($viewData['players']));
        assertSame('FINISHED', $viewData['gameStatus']);
        $_POST['views'] = 'reset';
        $control->handleRequest();
        $_SESSION['game'] = new Game(new Test_Dealer_Win);
        $_POST['views'] = 'start';
        $control->handleRequest();
        $_POST['views'] = 'hit';
        $control->handleRequest();
        $_POST['views'] = 'stand';
        $control->handleRequest();
        $viewData = $control->prepareViewData();
        assertSame(['ディーラー'], $viewData['winner']);
    }
}
