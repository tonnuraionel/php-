<?php
require_once __DIR__ . '/../src/recipeService.php';

class recipeController
{
    private recipeService $service;

    private array $material = [''];
    private array $procedure = [''];

    public function __construct()
    {
        $this->service = new recipeService;
    }

    public function handleRequest()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['recipes']['name'];
            $calorie = ($_POST['recipes']['calories'] ?? '')?: null;
            $protein = ($_POST['recipes']['protein'] ?? '')?: null;
            $fat = ($_POST['recipes']['fat'] ?? '')?: null;
            $time = ($_POST['recipes']['cookingTime'] ?? '')?: null;
            $memo = $_POST['recipes']['memo'];
            $this->material = $_POST['material'];
            $this->procedure = $_POST['procedure'];

            if (isset($_POST['register'])) {
                if ($this->inputCheck()) {
                    $this->service->executeJudge($name, $calorie, $protein, $fat, $time, $memo, $this->material, $this->procedure);

                    $this->material = [''];
                    $this->procedure = [''];
                }
            } elseif (isset($_POST['add_material'])) {
                $this->material = $this->addMaterial();
            } elseif (isset($_POST['add_procedure'])) {
                $this->procedure = $this->addProcedure();
            } else {
                return;
            }
        }
    }

    private function addMaterial(): array
    {
        return $this->service->addMaterial($this->material);
    }

    private function addProcedure(): array
    {
        return $this->service->addProcedure($this->procedure);
    }

    private function inputCheck(): bool
    {
        return isset($_POST['recipes']['name'])
        && is_string($_POST['recipes']['name']) && !empty($_POST['material']) && !empty($_POST['procedure'])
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

        $viewData['material'] = $this->material;
        $viewData['procedure'] = $this->procedure;

        return $viewData;
    }
}
