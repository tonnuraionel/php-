<?php
require_once __DIR__ . '/connectTable.php';
require_once __DIR__ . '/Errors.php';
require_once __DIR__ . '/UsersRepository.php';

class loginService
{
    private mysqli $link;
    private array $error = [];

    public function __construct()
    {
        $connect = new connectTable();
        $this->link = $connect->connectTable();
    }

    public function executeJudge(): void
    {
        try {
            if (!isset($_POST['user_id']) || !isset($_POST['password'])) {
                throw new InvalidArgumentException('データを入力していません。');
            }

            $user = $_POST['user_id'];
            $pass = $_POST['password'];

            if (!is_string($user) || !is_string($pass)) {
                throw new InvalidArgumentException('入力値が正しくありません。');
            }

            try{
                $repository = new usersRepository($this->link);
                $tablePass = $repository->executeSql($user);
                $error = new Errors();
                $this->error = $error->loginError($pass, $tablePass);
            } catch (RuntimeException $e) {
                $this->error[] = $e->getMessage();
            }
        } catch (InvalidArgumentException $e) {
            $this->error[] = $e->getMessage();
        }
    }

    public function getError(): array
    {
        return $this->error;
    }
}
