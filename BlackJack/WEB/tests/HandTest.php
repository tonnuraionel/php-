<?php
use PHPUnit\Framework\TestCase;
require_once __DIR__. '/../../lib/BlackJack_Web/src/BlackJack/Card.php';
require_once __DIR__. '/../../lib/BlackJack_Web/src/BlackJack/Hand.php';

final class HandTest extends TestCase
{
    public function testGetScore(): void
    {
        // スコアが想定通り出力できること
        $hand = new Hand();
        $hand->addCard(new Card('a', '9'));
        $hand->addCard(new Card('a', 'J'));
        $hand2 = new Hand();
        $hand3 = new Hand();
        $hand3->addCard(new Card('a', '5'));
        $hand3->addCard(new Card('a', '7'));
        $hand4 = new Hand();
        $hand4->addCard(new Card('a', 'J'));
        $hand4->addCard(new Card('a', 'Q'));
        $hand5 = new Hand();
        $hand5->addCard(new Card('a', 'A'));
        $hand5->addCard(new Card('a', '9'));
        $hand6 = new Hand();
        $hand6->addCard(new Card('a', 'A'));
        $hand6->addCard(new Card('a', 'A'));
        $hand6->addCard(new Card('a', '9'));
        $hand7 = new Hand();
        $hand7->addCard(new Card('a', 'A'));
        $hand7->addCard(new Card('a', 'A'));
        $hand7->addCard(new Card('a', 'J'));
        $hand8 = new Hand();
        $hand8->addCard(new Card('a', '10'));
        $hand8->addCard(new Card('a', '9'));
        $hand8->addCard(new Card('a', '2'));
        $this->assertSame(19, $hand->getScore());
        $this->assertSame(0, $hand2->getScore());
        $this->assertSame(12, $hand3->getScore());
        $this->assertSame(20, $hand4->getScore());
        $this->assertSame(20, $hand5->getScore());
        $this->assertSame(21, $hand6->getScore());
        $this->assertSame(12, $hand7->getScore());
        $this->assertSame(21, $hand8->getScore());
    }
    public function testGetCards(): void
    {
        $card1 = new Card('a', 'J');
        $card2 = new Card('a', 'K');
        $hand = new Hand();
        $hand2 = new Hand();
        $hand2->addCard($card1);
        $hand2->addCard($card2);
        // 手札の中が想定通りか確認
        $this->assertSame(0,count($hand->getCards()));
        $this->assertSame(2,count($hand2->getCards()));
        $this->assertSame([$card1, $card2],$hand2->getCards());
    }
    public function testIsBust(): void
    {
        // 21点、22点、23点でバーストするか確認
        $hand = new Hand();
        $hand->addCard(new Card('a', 'J'));
        $hand->addCard(new Card('a', 'J'));
        $hand->addCard(new Card('a', 'A'));
        $hand2 = new Hand();
        $hand2->addCard(new Card('a', 'J'));
        $hand2->addCard(new Card('a', 'J'));
        $hand2->addCard(new Card('a', '2'));
        $hand3 = new Hand();
        $hand3->addCard(new Card('a', 'J'));
        $hand3->addCard(new Card('a', 'J'));
        $hand3->addCard(new Card('a', '3'));
        $this->assertFalse($hand->isBust());
        $this->assertTrue($hand2->isBust());
        $this->assertTrue($hand3->isBust());
    }
}
