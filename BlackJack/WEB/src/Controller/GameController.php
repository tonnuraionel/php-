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

        if (isset($_POST[self::FORM_KEY])) {
            $action = $_POST[self::FORM_KEY];
        } else {
            $action = null;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($action) && is_string($action) && $this->receiveDataCheck($action)) {
            $this->processAction($action);
        }
    }

    private function receiveDataCheck(string $input): bool
    {
        $checkData = ['start', 'hit', 'stand', 'reset'];
        return in_array($input, $checkData, true);
    }

    private function getGame(): void
    {
        if (!isset($_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY] = new Game();
        }
        $this->game = $_SESSION[self::SESSION_KEY];
    }

    private function processAction(string $action): void
    {
        if ($action === 'start') {
            $this->start();
        } elseif ($action === 'hit') {
            $this->hit();
        } elseif ($action === 'stand') {
            $this->stand();
        }elseif ($action === 'reset') {
            unset($_SESSION[self::SESSION_KEY]);
            $this->game = new Game();
            $_SESSION[self::SESSION_KEY] = $this->game;
        }
    }

    public function prepareViewData(): array
    {
        $viewData = [
            'players' => [],
            'winner' => [],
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

    private function start(): void
    {
        if ($this->game->getGameStatus() === GameStatus::STATUS['ready']) {
            $this->game->start();
        }
    }

    private function hit(): void
    {
        if ($this->game->getGameStatus() === GameStatus::STATUS['player_turn']) {
            $this->game->hit();
        }
    }

    private function stand(): void
    {
        if ($this->game->getGameStatus() === GameStatus::STATUS['player_turn']) {
            $this->game->stand();
        }
    }
}
