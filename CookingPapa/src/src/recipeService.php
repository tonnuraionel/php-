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

    public function executeJudge(string $name, ?float $calorie, ?float $protein, ?float $fat, ?int $time, string $memo, array $material, array $procedure): bool
    {
        $errors = new recipeErrors();
        $recipeError = $errors->recipeError($name);
        $materialError = $errors->materialError($material);
        $procedureError = $errors->procedureError($procedure);
        $this->errors = array_merge($recipeError, $materialError, $procedureError);
        if (count($this->errors) === 0) {
            try {
                $this->link->begin_transaction();
                $recipeId = $this->recipeRepository($name, $calorie, $protein, $fat, $time, $memo);
                $this->materialRepository($material, $recipeId);
                $this->procedureRepository($procedure, $recipeId);
                $this->link->commit();
                return true;
            } catch (Throwable $e) {
                $this->link->rollback();
                $this->errors[] = $e->getMessage();
            }
        }
        return false;
    }

    private function recipeRepository(string $name, ?float $calorie, ?float $protein, ?float $fat, ?int $time, string $memo): int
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
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?
        )
Hia;
        $prepare = mysqli_prepare($this->link, $sql);
        if (!$prepare) {
            throw new RuntimeException('データベースの処理中にエラーが発生しました。');
        }
        $resultsParam = mysqli_stmt_bind_param($prepare, 'ssdddis', $_SESSION['user_id'], $name, $calorie, $protein, $fat, $time, $memo);
        if (!$resultsParam) {
            throw new RuntimeException('データベースの処理中にエラーが発生しました。');
        }
        $resultsExecute = mysqli_stmt_execute($prepare);
        if (!$resultsExecute) {
            throw new RuntimeException('データベースの処理中にエラーが発生しました。');
        }
        return mysqli_insert_id($this->link);
    }

    private function materialRepository(array $material, int $recipeId): void
    {
        $forInsertMaterial = [];
        foreach ($material['delete'] as $index => $deletes) {
            if ($deletes === false) {
                $forInsertMaterial['name'][] = $material['name'][$index];
                $forInsertMaterial['quantity'][] = $material['quantity'][$index];
            }
        }
        foreach ($forInsertMaterial['name'] as $index =>$name) {
            $quantity = $forInsertMaterial['quantity'][$index];
            $sql =<<<Hia
            insert into Materials (
                login_id,
                recipe_id,
                material_name,
                material_number,
                quantity
            ) values (
                ?,
                ?,
                ?,
                ?,
                ?
            )
    Hia;
            $prepare = mysqli_prepare($this->link, $sql);
            if (!$prepare) {
                throw new RuntimeException('データベースの処理中にエラーが発生しました。');
            }
            $resultsParam = mysqli_stmt_bind_param($prepare, 'sisis',
            $_SESSION['user_id'], $recipeId, $name, $index, $quantity);
            if (!$resultsParam) {
                throw new RuntimeException('データベースの処理中にエラーが発生しました。');
            }
            $resultsExecute = mysqli_stmt_execute($prepare);
            if (!$resultsExecute) {
                throw new RuntimeException('データベースの処理中にエラーが発生しました。');
            }
        }
    }

    private function procedureRepository(array $procedure, int $recipeId): void
    {
        $forInsertProcedure = [];
        foreach ($procedure['delete'] as $index => $deletes) {
            if ($deletes === false) {
                $forInsertProcedure['recipe'][] = $procedure['recipe'][$index];
            }
        }

        foreach ($forInsertProcedure['recipe'] as $index => $procedures) {
            $sql =<<<Hia
            insert into Procedures (
                login_id,
                recipe_id,
                step_number,
                procedure_recipe
            ) values (
                ?,
                ?,
                ?,
                ?
            )
    Hia;
            $prepare = mysqli_prepare($this->link, $sql);
            if (!$prepare) {
                throw new RuntimeException('データベースの処理中にエラーが発生しました。');
            }
            $resultsParam = mysqli_stmt_bind_param($prepare, 'siis',
            $_SESSION['user_id'], $recipeId, $index,$procedures);
            if (!$resultsParam) {
                throw new RuntimeException('データベースの処理中にエラーが発生しました。');
            }
            $resultsExecute = mysqli_stmt_execute($prepare);
            if (!$resultsExecute) {
                throw new RuntimeException('データベースの処理中にエラーが発生しました。');
            }
        }
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    public function addMaterial(array $material): array
    {
        $material['name'][] = '';
        $material['quantity'][] = '';
        $material['delete'][] = false;
        return $material;
    }

    public function addProcedure(array $procedure): array
    {
        $procedure['recipe'][] = '';
        $procedure['delete'][] = false;
        return $procedure;
    }

    public function deleteMaterial(array $material, int $deleteButton): array
    {
        $material['delete'][$deleteButton] = true;
        return $material;
    }

    public function deleteProcedure(array $procedure, int $deleteButton): array
    {
        $procedure['delete'][$deleteButton] = true;
        return $procedure;
    }
}
