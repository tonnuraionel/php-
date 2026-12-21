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
            $this->executeSql($user, $pass);
        }
    }

    private function executeSql(string $user, string $pass)
    {
        $getDate = date("Y/m/d H:i:s");

        $sql = <<<HIA
        insert into Users(
            login_id,
            password,
            role,
            updated_at
        ) values (
            ?,
            ?,
            1,
            ?
        )
HIA;
        $prepare = mysqli_prepare($this->link, $sql);

        if (mysqli_stmt_bind_param($prepare, 'sss', $user, $pass, $getDate)) {
            $result = mysqli_stmt_execute($prepare);

            if (!$result) {
                // 要検討：だめだった時の処理をチャッピーと相談して決めたい。テーブル設定はあらかじめ決めるから考慮は不要？
                echo 'error::'. mysqli_error($this->link);
            }
                echo '登録完了';
        }
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}
