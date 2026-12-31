<?php
// Game
require_once __DIR__ . '/Deck.php';
require_once __DIR__ . '/Hand.php';
require_once __DIR__ . '/HumanPlayer.php';
require_once __DIR__ . '/Dealer.php';
require_once __DIR__ . '/CpuPlayer.php';
require_once __DIR__ . '/CliInput.php';

class Game
{
    /** @var Player[] */
    private array $player = [];
    private Deck $deck;
    private const MIN_PLAYER = 2;
    private const MAX_PLAYER = 4;
    private array $winner = [];

    public function __construct(private int $playNumber)
    {
        $this->playNumberJudge($playNumber);
        $this->player[] = new HumanPlayer('金沢海斗', new Hand());
        $this->player[] = new Dealer('金沢遥斗', new Hand());

        for ($i=1;$i<$playNumber-1;$i++) {
            $this->player[] = new CpuPlayer('CPU'. $i, new Hand());
        }
        $this->deck = new Deck();
    }

    private function playNumberJudge(int $judge): bool
    {
        if ($judge < self::MIN_PLAYER || $judge > self::MAX_PLAYER) {
            throw new InvalidArgumentException('引数が不正です。');
        }
        return true;
    }

    public function start(): void
    {
        $this->deck->createCards();
        $this->deck->shuffle();
    }

    public function dealCards(): void
    {
        foreach ($this->player as $players) {
            $card1 = $this->deck->drawCard();
            $players->addCard($card1);
            $card2 = $this->deck->drawCard();
            $players->addCard($card2);
        }
    }

    public function play(): void
    {
        echo 'ブラックジャックを開始します。'.PHP_EOL;
        echo count($this->player) . '人でプレイします。'. PHP_EOL;

        foreach ($this->player as $players) {
            if ($players instanceof HumanPlayer) {
                foreach ($players->getPlayerHand()->getCards() as $card) {
                    echo $players->getName(). 'の引いたカードは'. $card->getSuit(). 'の'. $card->getRank(). 'です。'. PHP_EOL;
                }
            } else {
                echo $players->getName(). 'の引いたカードは'. $players->getPlayerHand()->getCards()[0]->getSuit(). 'の'. $players->getPlayerHand()->getCards()[0]->getRank(). 'です。'. PHP_EOL;
                echo $players->getName(). 'の引いた2枚目のカードはわかりません。'. PHP_EOL;
            }
        }

        foreach ($this->player as $players) {
            $this->playersTurn($players);
        }

        foreach ($this->player as $players) {
            echo $players->getName(). 'の得点は'. $players->getPlayerHand()->getScore(). 'です。'. PHP_EOL;
        }
        $this->judgeWinner();
        $this->announceWinner();
        echo 'ブラックジャックを終了します。'. PHP_EOL;
    }

    private function playersTurn(Player $player): void
    {
        $player->firstTwoCardView();
        while ($player->isFinish() === false) {
            echo $player->getName(). 'の現在の点数は'. $player->getPlayerHand()->getScore(). 'です。';
            $player->playerQuestion();
            echo PHP_EOL;

            if ($player instanceof HumanPlayer) {
                $cli = new CliInput();
                $input = $cli->getYesOrNo();
                $player->setHitOrStand($input);
            }

            $judgeContinue = $player->playTurn();
            if ($judgeContinue) {
                $lastCards = $this->cardMove($player);
                echo $player->getName(). 'の引いたカードは'. $lastCards->getSuit(). 'の'. $lastCards->getRank(). 'です。'. PHP_EOL;
                $player->hitOrStand();
            } else {
                $player->hitOrStand();
            }
        }
    }

    private function cardMove(Player $player): Card
    {
        $card = $this->deck->drawCard();
        $player->addCard($card);

        if ($this->deck->outCards()) {
            $this->deck->createCards();
            $this->deck->shuffle();
        }
        return $card;
    }

    private function judgeWinner(): void
    {
        $this->winner = [];
        $score = [];

        foreach ($this->player as $players) {
            if ($players->getPlayerHand()->isBust()) {
                $score[] = 0;
            } else {
                $score[] = $players->getPlayerHand()->getScore();
            }
        }
        if ($this->judgeTie($score)) {
            foreach (array_keys($score, max($score), true) as $keys) {
                $this->winner[] = $this->player[$keys]->getName();
            }
        } else {
            $this->winner[] = $this->player[array_search(max($score), $score)]->getName();
        }
    }

    private function judgeTie(array $score): bool
    {
        return count(array_keys($score, max($score), true)) > 1;
    }

    public function getPlayer(): array
    {
        return $this->player;
    }

    public function getWinner(): array
    {
        return $this->winner;
    }

    private function announceWinner(): void
    {
        $tiePlayer = implode('と', $this->winner);
        if (count($this->winner) !== 1) {
            echo $tiePlayer . 'の引き分け'. PHP_EOL;
        } else {
            echo $this->winner[0]. 'の勝ち'. PHP_EOL;
        }
    }
}
