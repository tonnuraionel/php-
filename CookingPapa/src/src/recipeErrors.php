<?php

class recipeErrors
{
    public function recipeError(string $name): array
    {
        $recipeError = [];
        if (empty($name)) {
            $recipeError[] = 'メニュー名を入力してください';
        }

        return $recipeError;
    }
    public function materialError(array $material): array
    {
        $materialError = [];
        foreach ($material as $materials) {
            if ($materials === '') {
            $materialError[] = '食材が入っていない項目があります。';
            }
        }

        return $materialError;
    }
    public function procedureError(array $procedure): array
    {
        $procedureError = [];
        foreach ($procedure as $procedures) {
            if ($procedures === '') {
            $procedureError[] = '手順が入っていない項目があります。';
            }
        }

        return $procedureError;
    }
}
