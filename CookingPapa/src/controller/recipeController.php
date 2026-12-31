<?php
require_once __DIR__ . '/../src/recipeService.php';

class recipeController
{
    private recipeService $service;

    private array $material = [
        'name'=> [''],
        'quantity'=> [''],
        'delete'=>[false],
    ];

    private array $procedure = [
        'recipe' => [''],
        'delete' => [false],
    ];

    private string $name = '';
    private ?float $calorie = null;
    private ?float $protein = null;
    private ?float $fat = null;
    private ?int $time = null;
    private string $memo = '';

    public function __construct()
    {
        $this->service = new recipeService;
    }

    public function handleRequest()
    {
        if ($this->inputCheck()) {
            $this->name = $_POST['recipes']['name'];
            $this->calorie = ($_POST['recipes']['calories'] ?? '')?: null;
            $this->protein = ($_POST['recipes']['protein'] ?? '')?: null;
            $this->fat = ($_POST['recipes']['fat'] ?? '')?: null;
            $this->time = ($_POST['recipes']['cookingTime'] ?? '')?: null;
            $this->memo = $_POST['recipes']['memo'];
            $this->material['name'] = $_POST['material'];
            $this->material['quantity'] = $_POST['quantity'];
            $this->material['delete'] = $_POST['delete'];
            foreach ($this->material['delete'] as $index => $delete) {
                $this->material['delete'][$index] = filter_var($delete, FILTER_VALIDATE_BOOLEAN);
            }

            $this->procedure['recipe'] = $_POST['procedure'];
            $this->procedure['delete'] = $_POST['procedureDelete'];
            foreach ($this->procedure['delete'] as $index => $delete) {
                $this->procedure['delete'][$index] = filter_var($delete, FILTER_VALIDATE_BOOLEAN);
            }

            $this->actionCheck();
        }
    }

    private function inputCheck(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST'
        && isset($_POST['recipes'])
        && isset($_POST['recipes']['name'])
        && is_string($_POST['recipes']['name'])
        && is_array($_POST['material'])
        && is_array($_POST['quantity'])
        && is_array($_POST['delete'])
        && count($_POST['material']) === count($_POST['quantity'])
        && count($_POST['material']) === count($_POST['delete'])
        && is_array($_POST['procedure'])
        && is_array($_POST['procedureDelete'])
        && count($_POST['procedure']) === count($_POST['procedureDelete'])
        && !empty($_POST['material'])
        && !empty($_POST['quantity'])
        && !empty($_POST['procedure']);
    }

    private function actionCheck()
    {
        if (isset($_POST['register'])) {
            $results = $this->service->executeJudge($this->name, $this->calorie, $this->protein, $this->fat, $this->time, $this->memo, $this->material, $this->procedure);

            if ($results) {
                $this->material['name'] = [''];
                $this->material['quantity'] = [''];
                $this->material['delete'] = [false];
                $this->procedure['recipe'] = [''];
                $this->procedure['delete'] = [false];

                $this->name = '';
                $this->calorie = null;
                $this->protein = null;
                $this->fat = null;
                $this->time = null;
                $this->memo = '';
            }

        } elseif (isset($_POST['add_material'])) {
            $this->material = $this->addMaterial();

        } elseif (isset($_POST['add_procedure'])) {
            $this->procedure = $this->addProcedure();

        } elseif (isset($_POST['delete_material'])) {
            $this->material = $this->deleteMaterial();

        } elseif (isset($_POST['delete_procedure'])) {
            $this->procedure = $this->deleteProcedure();

        } else {
            return;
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

    private function deleteMaterial(): array
    {
        return $this->service->deleteMaterial($this->material, $_POST['delete_material']);
    }

    private function deleteProcedure(): array
    {
        return $this->service->deleteProcedure($this->procedure, $_POST['delete_procedure']);
    }

    public function viewErrors(): array
    {
        return $this->service->getErrors();
    }

    public function prepareViewData(): array
    {
        $viewData = [];
        $viewData['recipe']['name'] = $this->name;
        $viewData['recipe']['calories'] = $this->calorie;
        $viewData['recipe']['protein'] = $this->protein;
        $viewData['recipe']['fat'] = $this->fat;
        $viewData['recipe']['cookingTime'] = $this->time;
        $viewData['recipe']['memo'] = $this->memo;

        foreach ($this->material['delete'] as $index => $deletes) {
            if ($deletes === false) {
                $viewData['material']['name'][] = $this->material['name'][$index];
                $viewData['material']['quantity'][] = $this->material['quantity'][$index];
                $viewData['material']['delete'][] = $this->material['delete'][$index];
            }
        }
        if (!isset($viewData['material']['name'])) {
            $viewData['material']['name'] = [''];
            $viewData['material']['quantity'] = [''];
            $viewData['material']['delete'] = [false];
        }

        foreach ($this->procedure['delete'] as $index => $deletes) {
            if ($deletes === false) {
                $viewData['procedure']['recipe'][] = $this->procedure['recipe'][$index];
                $viewData['procedure']['delete'][] = $this->procedure['delete'][$index];
            }
        }
        if (!isset($viewData['procedure']['recipe'])) {
            $viewData['procedure']['recipe'] = [''];
            $viewData['procedure']['delete'] = [false];
        }

        return $viewData;
    }
}
