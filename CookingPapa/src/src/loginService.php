<?php
require_once __DIR__ . '/connectTable.php';
require_once __DIR__ . '/loginErrors.php';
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

    public function executeJudge(string $user, string $pass): void
    {
        try {
            try{
                $repository = new usersRepository($this->link);
                $tablePass = $repository->executeLogin($user);
                $error = new loginErrors();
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
