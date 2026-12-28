<?php
require_once __DIR__ . '/../src/recipeService.php';

class recipeController
{
    private recipeService $service;

    public function __construct()
    {
        $this->service = new recipeService;
    }

    public function handleRequest()
    {
        if ($this->inputCheck()) {
            // めも：一通りうまくいったら配列で渡すようにする。ブサイク。
            // $total = ['name' => $_POST['recipes']['name'], 'calorie' => $_POST['recipe']['calories'], 'protein' => $_POST['recipe']['protein'], 'fat' => $_POST['recipe']['fat'], 'time' => $_POST['recipe']['cookingTime'], 'memo' => $_POST['recipe']['memo'], 'material' => $_POST['material'], 'procedure' => $_POST['procedure']];
            $name = $_POST['recipes']['name'];
            $calorie = ($_POST['recipes']['calories'] ?? '')?: null;
            $protein = ($_POST['recipes']['protein'] ?? '')?: null;
            $fat = ($_POST['recipes']['fat'] ?? '')?: null;
            $time = ($_POST['recipes']['cookingTime'] ?? '')?: null;
            $memo = $_POST['recipes']['memo'];
            $material = $_POST['material'];
            $procedure = $_POST['procedure'];


            $this->service->executeJudge($name, $calorie, $protein, $fat, $time, $memo, $material, $procedure);
        } else {
            return;
        }
    }

    private function inputCheck(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['recipes']['name'])
        && is_string($_POST['recipes']['name']) && !empty($_POST['material'][0]) && !empty($_POST['procedure'][0])
        && is_array($_POST['material']) && is_array($_POST['procedure']);
    }

    public function viewErrors(): array
    {
        return $this->service->getErrors();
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
