<?php
require_once __DIR__ . '/../../src/src/connectTable.php';
require_once __DIR__ . '/../../src/src/recipeErrors.php';

class recipeService
{
    private mysqli $link;
    private array $errors = [];

    public function __construct()
    {
        $connect = new connectTable();
        $this->link = $connect->connectTable();
    }

    public function executeJudge(string $name, float $calorie, float $protein, float $fat, int $time, string $memo,
    array $material, array $procedure): void
    {
        $errors = new recipeErrors();
        $recipeError = $errors->recipeError($name);
        $materialError = $errors->materialError($material);
        $procedureError = $errors->procedureError($procedure);
        $this->errors = array_merge($recipeError, $materialError, $procedureError);
        if (count($this->errors) === 0) {
            $this->recipeRepository($name, $calorie, $protein, $fat, $time, $memo);
            $this->materialRepository($material);
            $this->procedureRepository($procedure);
        }
    }

    private function recipeRepository(string $name, float $calorie, float $protein, float $fat, int $time, string $memo): void
    {
        $sql =<<<Hia
        insert into Recipes (
            login_id,
            recipe_name,
            calories,
            protein,
            fat,
            cooking_time,
            memo
        ) values (
            2222,
            '{$name}',
            '{$calorie}',
            '{$protein}',
            '{$fat}',
            '{$time}',
            '{$memo}'
        )
Hia;

        mysqli_query($this->link, $sql);
    }
    private function materialRepository(array $material): void
    {
        $sql =<<<Hia
        insert into Materials (
            login_id,
            recipe_id,
            material_name
        ) values (
            2222,
            2,
            '{$material[0]}'
        )
Hia;

        mysqli_query($this->link, $sql);
    }
    private function procedureRepository(array $procedure): void
    {
        $sql =<<<Hia
        insert into Procedures (
            login_id,
            recipe_id,
            procedure_recipe
        ) values (
            2222,
            2,
            '{$procedure[0]}'
        )
Hia;

        mysqli_query($this->link, $sql);
    }
}
