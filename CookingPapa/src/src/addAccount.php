<?php
require_once __DIR__ . '/connectTable.php';
require_once __DIR__ . '/Errors.php';

class addAccount
{
    private mysqli $link;
    private array $errors = [];

    public function __construct()
    {
        $connect = new connectTable();
        $this->link = $connect->connectTable();
    }

    public function addAccount()
    {
        $user = $_POST['user_id'];
        $pass = $_POST['password1'];
        $re_pass = $_POST['password2'];

        $error = new Errors();
        $this->errors = $error->addAccountError($user, $pass, $re_pass);
        if (count($this->errors) === 0) {
            $pass = password_hash($pass, PASSWORD_DEFAULT);
            try {
                $this->executeSql($user, $pass);
            } catch (RuntimeException $e) {
                $this->errors[] = $e->getMessage();
            }
        }
    }

    private function executeSql(string $user, string $pass)
    {
        $prepare = false;
        try {
            $getDate = date('Y-m-d H:i:s');

            $sql = <<<HIA
            insert into Users(
                login_id,
                password,
                role,
                updated_at
            ) values (
                ?,
                ?,
                'user',
                ?
            )
HIA;
            $prepare = mysqli_prepare($this->link, $sql);
            if (!$prepare) {
                throw new RuntimeException('データベースの処理中にエラーが発生しました。');
            }

            if (mysqli_stmt_bind_param($prepare, 'sss', $user, $pass, $getDate)) {
                $result = mysqli_stmt_execute($prepare);

                if (!$result) {
                    throw new RuntimeException('データベースの処理中にエラーが発生しました。');
                }
                    echo '登録完了';
            } else {
                throw new RuntimeException('データベースの処理中にエラーが発生しました。');
            }
        } finally {
            $prepare->close();
        }
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}
