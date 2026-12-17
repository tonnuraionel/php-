<?php
require_once __DIR__ . '/connectTable.php';
require_once __DIR__ . '/Errors.php';

class addAccount
{
    private mysqli $link;
    private array $error;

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
        $this->error = $error->addAccountError($user, $pass, $re_pass);
        if (count($this->error) === 0) {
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
            "{$user}",
            "{$pass}",
            1,
            "{$getDate}"
        )
HIA;
        $result = mysqli_query($this->link, $sql);

        if (!$result) {
            // 要検討：だめだった時の処理をチャッピーと相談して決めたい。テーブル設定はあらかじめ決めるから考慮は不要？
            echo 'error::'. mysqli_error($this->link);
        }
        echo '登録完了';
    }
}
