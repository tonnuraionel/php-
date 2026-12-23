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
        try {
            if (!isset($_POST['user_id']) || !isset($_POST['password'])) {
                throw new InvalidArgumentException('データを入力していません。');
            }

            $user = $_POST['user_id'];
            $this->pass = $_POST['password'];

            if (!is_string($user) || !is_string($this->pass)) {
                throw new InvalidArgumentException('入力値が正しくありません。');
            }

            try{
                $tablePass = $this->executeSql($user);
                $error = new Errors();
                $this->error = $error->loginError($this->pass, $tablePass);
            } catch (RuntimeException $e) {
                $this->error[] = $e->getMessage();
            }
        } catch (InvalidArgumentException $e) {
            $this->error[] = $e->getMessage();
        }
    }

    private function executeSql(string $user): ?string
    {
        $prepare = false;
        try {
            // $sql = "select password from Users where login_id = '{$user}'";
            $sql = "select password from Users where login_id = ?";

            $prepare = mysqli_prepare($this->link, $sql);
            if (!$prepare) {
                    throw new RuntimeException('データベースの処理中にエラーが発生しました。');
            }

            if (mysqli_stmt_bind_param($prepare, 's', $user)) {

                if (!mysqli_stmt_execute($prepare)) {
                    throw new RuntimeException('データベースの処理中にエラーが発生しました。');
                }

                $result = mysqli_stmt_get_result($prepare);
                if (!$result) {
                    throw new RuntimeException('データベースの処理中にエラーが発生しました。');
                }

                $pass = mysqli_fetch_assoc($result);

                if (is_null($pass)) {
                    return null;
                }
                    return $pass['password'];
            } else {
                    throw new RuntimeException('データベースの処理中にエラーが発生しました。');
            }
        } finally {
            if ($prepare !== false) {
                $prepare->close();
            }
        }
    }

    public function getError(): array
    {
        return $this->error;
    }
}
