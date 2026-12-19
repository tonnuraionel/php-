<?php
require_once __DIR__ . '/../src/login.php';

class loginController
{
    private login $login;

    public function __construct()
    {
        $this->login = new login();
    }

    public function handleRequest()
    {
        if ($this->inputCheck()) {
            $this->login->login();
        } else {
            return;
        }
    }

    private function inputCheck(): bool
    {
        return isset($_POST['user_id']) && isset($_POST['password']) && $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    public function viewErrors(): array
    {
        return $this->login->getError();
    }
}
