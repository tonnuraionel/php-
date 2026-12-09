<?php
use PHPUnit\Framework\TestCase;

use function PHPUnit\Framework\assertCount;
use function PHPUnit\Framework\assertFalse;
use function PHPUnit\Framework\assertInstanceOf;
use function PHPUnit\Framework\assertSame;
use function PHPUnit\Framework\assertTrue;
use function PHPUnit\Framework\assertEquals;
use function PHPUnit\Framework\assertEqualsCanonicalizing;

require_once __DIR__. '/../../lib/BlackJack/Deck.php';
require_once __DIR__. '/../../lib/BlackJack/Card.php';

final class DeckTest extends TestCase
{
    public function testCreateCards(): void
    {
        $deck = new Deck();
        $deck->createCards();
        $cards = [];
        $suit = [];
        $rank = [];

        for ($i=0;$i<52;$i++) {
            $cards[] = $deck->drawCard();
        }

        foreach ($cards as $card) {
            $suit[] = $card->getSuit();
            $rank[] = $card->getRank();
        }
        // suitとrankに想定通りの値が入っていること
        assertEquals(['hearts', 'diamonds', 'clubs', 'spades'],
        array_values(array_unique($suit)));
        assertEquals(['A', '2', '3', '4', '5', '6', '7', '8', '9', '10', 'J', 'Q', 'K'], array_values(array_unique($rank)));

        // それぞれのsuitに13個ずつ入っていること
        foreach (array_count_values($suit) as $count) {
            assertSame(13,$count);
        }
    }

    public function testShuffle(): void
    {
        $deck = new Deck();
        $deck->createCards();
        $deck->shuffle();
        $cards = [];
        $suit = [];
        $rank = [];

        for ($i=0;$i<52;$i++) {
            $cards[] = $deck->drawCard();
        }

        foreach ($cards as $card) {
            $suit[] = $card->getSuit();
            $rank[] = $card->getRank();
        }
        // suitとrankに想定通りの値が入っていること
        assertEqualsCanonicalizing(['hearts', 'diamonds', 'clubs', 'spades'],
        array_values(array_unique($suit)));
        assertEqualsCanonicalizing(['A', '2', '3', '4', '5', '6', '7', '8', '9', '10', 'J', 'Q', 'K'], array_values(array_unique($rank)));
    }

    public function testOutCards(): void
    {
        $deck = new Deck();
        $deck->createCards();
        $deck2 = new Deck();
        $deck2->createCards();

        $drawCards = [];
        $drawCards2 = [];
        for ($i=0;$i<51;$i++) {
            $drawCards[] = $deck->drawCard();
        }
        for ($i=0;$i<52;$i++) {
            $drawCards2[] = $deck2->drawCard();
        }
        // 51枚と52枚引いたとき空になるかどうか
        assertFalse($deck->outCards());
        assertTrue($deck2->outCards());
    }
    public function testDrawCard(): void
    {
        $deck = new Deck();
        $deck->createCards();

        $card[] = $deck->drawCard();
        // 引いたカードがCardクラスであること
        assertInstanceOf(Card::class, $card[0]);

        // 想定通りカードが引けること。
        assertFalse($deck->outCards());
        for ($i=0;$i<51;$i++) {
            $card[] = $deck->drawCard();
        }
        assertTrue($deck->outCards());
    }
}
