<?php
require_once __DIR__ . '/connectTable.php';
require_once __DIR__ . '/Errors.php';

class login
{
    private mysqli $link;
    private string $pass;
    private array $error = [];

    public function __construct()
    {
        $connect = new connectTable();
        $this->link = $connect->connectTable();
    }

    public function login(): void
    {
        $user = $_POST['user_id'];
        $this->pass = $_POST['password'];
        $tablePass = $this->executeSql($user);

        $error = new Errors();
        $this->error[] = $error->loginError($this->pass, $tablePass);
    }

    private function executeSql(string $user): ?string
    {
        $sql = "select password from Users where login_id = '{$user}'";
        $result = mysqli_query($this->link, $sql);
        $pass = mysqli_fetch_assoc($result);

        if (is_null($pass['password'])) {
            return null;
        }
        return $pass['password'];
    }

    public function getError(): array
    {
        return $this->error;
    }
}
