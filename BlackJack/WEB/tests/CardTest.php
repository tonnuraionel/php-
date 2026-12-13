<?php
use PHPUnit\Framework\TestCase;

use function PHPUnit\Framework\assertSame;

require_once __DIR__. '/../../lib/BlackJack_Web/src/BlackJack/Card.php';

final class CardTest extends TestCase
{
    public function testGetSuit(): void
    {
        // suitの出力値を確認する。
        $card = new Card('hearts', 'A');
        assertSame('hearts', $card->getSuit());
    }
    public function testGetRank(): void
    {
        // rankの出力値を確認する。
        $card = new Card('hearts', 'A');
        assertSame('A', $card->getRank());
    }
}
