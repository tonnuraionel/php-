<?php
require_once __DIR__ . '/connectTable.php';
require_once __DIR__ . '/Errors.php';

class UsersRepository
{

    public function __construct(private mysqli $link)
    {
    }

    public function executeSql(string $user): ?string
    {
        $prepare = false;
        try {
            $this->link->begin_transaction();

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
}
