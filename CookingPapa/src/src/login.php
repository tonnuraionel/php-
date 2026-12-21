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
        $this->error = $error->loginError($this->pass, $tablePass);
    }

    private function executeSql(string $user): ?string
    {
        // $sql = "select password from Users where login_id = '{$user}'";
        $sql = "select password from Users where login_id = ?";
        $prepare = mysqli_prepare($this->link, $sql);

        if (mysqli_stmt_bind_param($prepare, 's', $user)) {
            mysqli_stmt_execute($prepare);
            $result = mysqli_stmt_get_result($prepare);

            $pass = mysqli_fetch_assoc($result);

            if (is_null($pass)) {
                return null;
            }
                return $pass['password'];
        } else {
                return null;
        }
    }

    public function getError(): array
    {
        return $this->error;
    }
}
