<?php

class loginErrors
{
    public function addAccountError(string $user, string $pass, string $re_pass): array
    {
        $error = [];

        // ユーザIDの場合
        if (strlen($user) > 20 || strlen($user) < 1) {
            $error[] = 'ユーザIDは1文字以上20文字以内で入力してください';
        }
        // パスワードの場合
        if (strlen($pass) > 255 || strlen($pass) < 1) {
            $error[] = 'パスワードは1文字以上255文字以内で入力してください';
        }
        if ($pass !== $re_pass) {
            $error[] = 'パスワードが一致しません';
        }

        return $error;
    }

    public function loginError(string $inputPass, ?string $tablePass): array
    {
        $error = [];

        if ($tablePass === null) {
            $error[] = 'IDまたはパスワードが間違っています。';
        } elseif (!password_verify($inputPass, $tablePass)) {
            $error[] = 'IDまたはパスワードが間違っています。';
        }

        return $error;
    }
}
