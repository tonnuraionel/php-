<?php
use PHPUnit\Framework\TestCase;

use function PHPUnit\Framework\assertFalse;
use function PHPUnit\Framework\assertInstanceOf;
use function PHPUnit\Framework\assertSame;
use function PHPUnit\Framework\assertTrue;

require_once __DIR__. '/../../lib/BlackJack/Player.php';
require_once __DIR__. '/../../lib/BlackJack/HumanPlayer.php';
require_once __DIR__. '/../../lib/BlackJack/Hand.php';
require_once __DIR__. '/../../lib/BlackJack/Card.php';

final class PlayerTest extends TestCase
{
    // HumanPlayer
    public function testGetName(): void
    {
        // nameの出力値を確認する。
        $player = new HumanPlayer('竹内', new Hand());
        assertSame('竹内', $player->getName());
    }
    public function testStand(): void
    {
        // stand()を呼び出した時、$isStandがtrueとなることを確認する。
        $player = new HumanPlayer('竹内', new Hand());
        assertFalse($player->isStand());
        $player->stand();
        assertTrue($player->isStand());
    }
    public function testIsFinish(): void
    {
        // $isFinishが正しく返ることを確認する。
        $player = new HumanPlayer('竹内', new Hand());
        $hand = $player->getPlayerHand();
        $hand->addCard(new Card('a', 'J'));
        $hand->addCard(new Card('a', 'Q'));
        $hand->addCard(new Card('a', 'A'));
        assertFalse($player->isFinish());
        $player->stand();
        assertTrue($player->isFinish());

        $player2 = new HumanPlayer('竹内', new Hand());
        $bustHand = $player2->getPlayerHand();
        $bustHand->addCard(new Card('a', 'J'));
        $bustHand->addCard(new Card('a', 'Q'));
        $bustHand->addCard(new Card('a', '2'));
        assertTrue($player2->isFinish());
        }
    public function testGetPlayerHand(): void
    {
        // Handクラスが戻ってくることを確認する。
        $player = new HumanPlayer('竹内', new Hand());
        assertInstanceOf(Hand::class, $player->getPlayerHand());
    }
}
