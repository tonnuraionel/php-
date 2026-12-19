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

        if ($tablePass !== $inputPass) {
            $error[] = 'IDまたはパスワードが間違っています。';
        }

        return $error;
    }
}
