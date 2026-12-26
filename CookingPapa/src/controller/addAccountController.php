<?php

require_once __DIR__ . '/../src/addAccountService.php';

class addAccountController
{
    private addAccountService $account;

    public function __construct()
    {
        $this->account = new addAccountService();
    }

    public function handleRequest()
    {
        if ($this->inputCheck()) {
            $user = $_POST['user_id'];
            $pass = $_POST['password1'];
            $re_pass = $_POST['password2'];

            $this->account->addAccount($user, $pass, $re_pass);
        } else {
            return;
        }

    }

    private function inputCheck(): bool
    {
        return isset($_POST['user_id']) && isset($_POST['password1']) && isset($_POST['password2']) && $_SERVER['REQUEST_METHOD'] === 'POST' && is_string($_POST['user_id']) && is_string($_POST['password1']) && is_string($_POST['password2']);
    }

    public function viewErrors(): array
    {
        return $this->account->getErrors();
    }
}
