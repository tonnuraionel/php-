<?php
require_once __DIR__ . '/../src/loginService.php';

class loginController
{
    private loginService $loginService;
    private bool $loginServiceExecute = false;

    public function __construct()
    {
        $this->loginService = new loginService();
    }

    public function handleRequest()
    {
        if ($this->inputCheck()) {
            $user = $_POST['user_id'];
            $pass = $_POST['password'];

            $this->loginService->executeJudge($user, $pass);
            $this->loginServiceExecute = true;
        } else {
            return;
        }
    }

    private function inputCheck(): bool
    {
        return isset($_POST['user_id']) && isset($_POST['password']) && $_SERVER['REQUEST_METHOD'] === 'POST' && is_string($_POST['user_id']) && is_string($_POST['password']);
    }

    public function viewErrors(): array
    {
        return $this->loginService->getError();
    }

    public function getLoginExecute(): bool
    {
        return $this->loginServiceExecute;
    }
}
