<?php
namespace App\Core;

abstract class Controller
{
    protected function json(array $data): void
    {
        Security::jsonResponse($data);
    }

    protected function view(string $view, array $data = []): void
    {
        view($view, $data);
    }

    protected function redirect(string $url): void
    {
        redirect($url);
    }

    protected function validate(array $rules, array &$errors = []): bool
    {
        $valid = true;
        foreach ($rules as $field => $rule) {
            $value = Request::input($field);
            $required = str_contains($rule, 'required');
            if ($required && ($value === null || $value === '')) {
                $errors[$field] = ucfirst($field) . ' is required.';
                $valid = false;
            }
        }
        return $valid;
    }
}
