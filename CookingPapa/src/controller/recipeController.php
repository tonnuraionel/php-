<?php

class recipeController
{
    public function handleRequest()
    {
        return;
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

        $viewData['material'] = ['', ''];
        $viewData['procedure'] = [''];

        return $viewData;
    }
}
