<?php
require_once __DIR__ . '/../src/login.php';

class loginController
{
    public function handleRequest()
    {
        if ($this->inputCheck()) {
            $login = new login();
            $login->login();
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
        return new login()->getError();
    }
}
