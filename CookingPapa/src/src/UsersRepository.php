<?php
require_once __DIR__ . '/connectTable.php';
require_once __DIR__ . '/loginErrors.php';

class UsersRepository
{

    public function __construct(private mysqli $link)
    {
    }

    public function executeLogin(string $user): ?string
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

    public function executeAddAccount(string $user, string $pass)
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
            if ($prepare !== false) {
                $prepare->close();
            }
        }
    }
}
