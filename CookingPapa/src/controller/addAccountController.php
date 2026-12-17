<?php

require_once __DIR__ . '/../src/addAccount.php';

class addAccountController
{
    public function handleRequest()
    {
        // 確認用
        if ($this->inputCheck()) {
            $account = new addAccount();
            $account->addAccount();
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
        return [];
    }
}
