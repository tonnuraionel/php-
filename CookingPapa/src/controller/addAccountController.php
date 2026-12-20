<?php

require_once __DIR__ . '/../src/addAccount.php';

class addAccountController
{
    private addAccount $account;

    public function __construct()
    {
        $this->account = new addAccount();
    }

    public function handleRequest()
    {
        if ($this->inputCheck()) {
            $this->account->addAccount();
        } else {
            return;
        }

    }

    private function inputCheck(): bool
    {
        return isset($_POST['user_id']) && isset($_POST['password1']) && isset($_POST['password2']) && $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    public function viewErrors(): array
    {
        return $this->account->getErrors();
    }
}
