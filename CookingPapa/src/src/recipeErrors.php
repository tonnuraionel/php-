<?php

class recipeErrors
{
    public function recipeError(string $name): array
    {
        $recipeError = [];
        if (!isset($name)) {
            $recipeError[] = 'メニュー名は必ず入力してください';
        }

        return $recipeError;
    }
    public function materialError(array $material): array
    {
        $materialError = [];
        if ($material[0] === '') {
            $materialError[] = '食材を入れてください';
        }

        return $materialError;
    }
    public function procedureError(array $procedure): array
    {
        $procedureError = [];
        if ($procedure[0] === '') {
            $procedureError[] = '手順を入れてください';
        }

        return $procedureError;
    }
}
