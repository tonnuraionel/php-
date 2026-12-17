<?php

class Errors
{
    public function addAccountError(string $user, string $pass, string $re_pass): array
    {
        $error = [];


        return $error;
    }

    public function loginError(string $inputPass, ?string $tablePass): array
    {
        $error = [];

        if ($tablePass === null) {
            $error[] = 'IDが間違っています。';
        }
        if ($tablePass !== $inputPass) {
            $error[] = 'パスワードが間違っています。';
        }

        return $error;
    }
}
