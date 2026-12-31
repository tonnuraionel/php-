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

        $forErrorMaterial = [];
        foreach ($material['delete'] as $index => $materials) {
            if ($materials === false) {
                $forErrorMaterial['name'][] = $material['name'][$index];
                $forErrorMaterial['quantity'][] = $material['quantity'][$index];
            }
        }

        foreach ($forErrorMaterial['name'] as $index => $name) {
            $quantity = $forErrorMaterial['quantity'][$index];
            if ($name === '' || $quantity === '') {
            $materialError[] = '食材が入っていない項目があります。';
            }
        }

        return $materialError;
    }
    public function procedureError(array $procedure): array
    {
        $procedureError = [];

        $forErrorProcedure = [];
        foreach ($procedure['delete'] as $index => $procedures) {
            if ($procedures === false) {
                $forErrorProcedure['recipe'][] = $procedure['recipe'][$index];
            }
        }

        foreach ($forErrorProcedure['recipe'] as $procedures) {
            if ($procedures === '') {
            $procedureError[] = '手順が入っていない項目があります。';
            }
        }

        return $procedureError;
    }
}
