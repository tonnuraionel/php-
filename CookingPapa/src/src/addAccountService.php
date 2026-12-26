<?php
require_once __DIR__ . '/connectTable.php';
require_once __DIR__ . '/Errors.php';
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
            if (!isset($_POST['user_id']) || !isset($_POST['password1']) || !isset($_POST['password2'])) {
                throw new InvalidArgumentException('データを入力していません。');
            }

            if (!is_string($user) || !is_string($pass) || !is_string($re_pass)) {
                throw new InvalidArgumentException('入力値が正しくありません。');
            }

            $error = new Errors();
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
