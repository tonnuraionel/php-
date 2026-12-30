<?php
require_once __DIR__ . '/connectTable.php';
require_once __DIR__ . '/loginErrors.php';
require_once __DIR__ . '/UsersRepository.php';

class addAccountService
{
    private mysqli $link;
    private array $errors = [];

    public function __construct()
    {
        $connect = new connectTable();
        $this->link = $connect->connectTable();
    }

    public function addAccount(string $user, string $pass, string $re_pass)
    {
        try {
            $error = new loginErrors();
            $this->errors = $error->addAccountError($user, $pass, $re_pass);
            if (count($this->errors) === 0) {
                $pass = password_hash($pass, PASSWORD_DEFAULT);
                try {
                    $repository = new UsersRepository($this->link);
                    $repository->executeAddAccount($user, $pass);
                } catch (RuntimeException $e) {
                    $this->errors[] = $e->getMessage();
                }
            }
        } catch (InvalidArgumentException $e) {
            $this->errors[] = $e->getMessage();
        }
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}
