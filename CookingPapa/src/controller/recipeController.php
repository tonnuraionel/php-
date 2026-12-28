<?php
require_once __DIR__ . '/../src/recipeService.php';

class recipeController
{
    public function handleRequest()
    {
        if ($this->inputCheck()) {
            // めも：一通りうまくいったら配列で渡すようにする。ブサイク。
            // $total = ['name' => $_POST['recipes']['name'], 'calorie' => $_POST['recipe']['calories'], 'protein' => $_POST['recipe']['protein'], 'fat' => $_POST['recipe']['fat'], 'time' => $_POST['recipe']['cookingTime'], 'memo' => $_POST['recipe']['memo'], 'material' => $_POST['material'], 'procedure' => $_POST['procedure']];
            $name = $_POST['recipes']['name'];
            $calorie = $_POST['recipes']['calories'];
            $protein = $_POST['recipes']['protein'];
            $fat = $_POST['recipes']['fat'];
            $time = $_POST['recipes']['cookingTime'];
            $memo = $_POST['recipes']['memo'];
            $material = $_POST['material'];
            $procedure = $_POST['procedure'];

            $service = new recipeService();
            $service->executeJudge($name, $calorie, $protein, $fat, $time, $memo, $material, $procedure);
        }
    }

    private function inputCheck(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['recipes']['name'])
        && is_string($_POST['recipes']['name']) && !empty($_POST['material'][0]) && !empty($_POST['procedure'][0]);
    }

    public function viewErrors(): array
    {
        $error = [];
        return $error;
    }

    public function prepareViewData(): array
    {
        $viewData = [];
        $viewData['recipe']['name'] = '';
        $viewData['recipe']['calories'] = '';
        $viewData['recipe']['protein'] = '';
        $viewData['recipe']['fat'] = '';
        $viewData['recipe']['cookingTime'] = '';
        $viewData['recipe']['memo'] = '';

        $viewData['material'] = [''];
        $viewData['procedure'] = [''];

        return $viewData;
    }
}
