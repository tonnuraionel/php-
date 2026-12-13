<?php

require_once __DIR__ . '/../BlackJack/Game.php';
require_once __DIR__ . '/../BlackJack/GameStatus.php';

class GameController
{
    private const SESSION_KEY = 'game';
    private const FORM_KEY = 'views';
    private Game $game;

    public function handleRequest(): void
    {
        $this->getGame();

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST[self::FORM_KEY])) {
            $this->processAction($_POST[self::FORM_KEY]);
        }
    }

    private function getGame(): void
    {
        if (!isset($_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY] = new Game();
        }
        $this->game = $_SESSION[self::SESSION_KEY];
    }

    public function processAction(string $action): void
    {
        if ($action === 'start') {
            $this->start();
        } elseif ($action === 'hit') {
            $this->hit();
        } elseif ($action === 'stand') {
            $this->stand();
        }elseif ($action === 'reset') {
            unset($_SESSION['game']);
            $this->game = new Game();
            $_SESSION[self::SESSION_KEY] = $this->game;
        }
    }

    public function prepareViewData(): array
    {
        $viewData = [
            'players' => [],
            'winner' => [],
            'tie' => count($this->game->getWinner()) > 1,
            'gameStatus' => $this->game->getGameStatus(),
        ];

        foreach ($this->game->getPlayers() as $player) {
            $viewData['players'][] = [
                'cards' => $player->getPlayerHand()->getCards(),
                'score' => $player->getPlayerHand()->getScore(),
                'hidden' => $player instanceof Dealer,
            ];
        }

        foreach ($this->game->getWinner() as $winner) {
            if ($winner instanceof HumanPlayer) {
                $viewData['winner'][] = 'あなた';
            } else {
                $viewData['winner'][] = 'ディーラー';
            }
        }
        return $viewData;
    }

    public function start(): void
    {
        if ($this->game->getGameStatus() === GameStatus::STATUS['ready']) {
            $this->game->start();
        }
    }

    public function hit(): void
    {
        if ($this->game->getGameStatus() === GameStatus::STATUS['player_turn']) {
            $this->game->hit();
        }
    }

    public function stand(): void
    {
        if ($this->game->getGameStatus() === GameStatus::STATUS['player_turn']) {
            $this->game->stand();
        }
    }
}
