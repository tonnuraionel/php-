<?php

require_once __DIR__ . '/Deck.php';
require_once __DIR__ . '/GameStatus.php';
require_once __DIR__ . '/Player.php';
require_once __DIR__ . '/HumanPlayer.php';
require_once __DIR__ . '/Dealer.php';


class Game
{
    private array $players = [];
    private Deck $deck;
    private string $gameStatus = '';
    private array $winner = [];

    public function __construct()
    {
        $this->players[] = new HumanPlayer(new Hand());
        $this->players[] = new Dealer(new Hand());

        $this->gameStatus = GameStatus::STATUS['ready'];
        $this->deck = new Deck();
    }

    public function start(): void
    {
        if ($this->gameStatus !== GameStatus::STATUS['ready']) {
            return;
        }
        // controllerから呼ばれるクラス
        // 呼ばれたらカードを配る？
        $this->dealCards();
        $this->gameStatus = GameStatus::STATUS['player_turn'];
    }

    private function dealCards(): void
    {
        foreach ($this->players as $player) {
            $this->cardMove($player);
            $this->cardMove($player);
        }
    }

    public function hit(): void
    {
        if ($this->gameStatus !== GameStatus::STATUS['player_turn']) {
            return;
        }
        // hitボタンを押したら、controllerから呼ばれる？
        $this->cardMove($this->players[0]);
        if ($this->players[0]->getPlayerHand()->isBust()) {
            $this->winner[] = $this->players[1];
            $this->gameStatus = GameStatus::STATUS['finished'];
        }

    }
    public function stand(): void
    {
        if ($this->gameStatus !== GameStatus::STATUS['player_turn']) {
            return;
        }
        $this->playDealerTurn();
        $this->judgeWinner();
        $this->gameStatus = GameStatus::STATUS['finished'];
    }

    private function playDealerTurn(): void
    {
        $this->gameStatus = GameStatus::STATUS['dealer_turn'];

        while ($this->players[1]->isStand() === false) {
            // $lastCardsに引いたカードをいれてview側に送る想定。
            if ($this->players[1]->playTurn()) {
                $this->cardMove($this->players[1]);
            } else {
                $this->players[1]->stand();
            }
        }
    }

    private function cardMove(Player $player): void
    {
        $card = $this->deck->drawCard();
        $player->addCard($card);

        if ($this->deck->outCards()) {
            $this->deck->createCards();
            $this->deck->shuffle();
        }
    }

    private function judgeWinner(): void
    {
        $this->winner = [];
        $score = [];

        foreach ($this->players as $player) {
            if ($player->getPlayerHand()->isBust()) {
                $score[] = 0;
            } else {
                $score[] = $player->getPlayerHand()->getScore();
            }
        }
        if ($this->judgeTie($score)) {
            foreach ($this->players as $player) {
                $this->winner[] = $player;
            }
        } else {
            $this->winner[] = $this->players[array_search(max($score), $score)];
        }
    }

    private function judgeTie(array $score): bool
    {
        return count(array_keys($score, max($score), true)) > 1;
    }

    // getter
    public function getWinner(): array
    {
        return $this->winner;
    }
    public function getPlayers(): array
    {
        return $this->players;
    }
    public function getGameStatus(): string
    {
        return $this->gameStatus;
    }
}
