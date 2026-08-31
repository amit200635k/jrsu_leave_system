<?php
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function view(string $view, array $data = []): void
{
    extract($data);
    $path = APP_PATH . '/resources/views/' . $view . '.php';
    if (file_exists($path)) {
        require $path;
    } else {
        http_response_code(404);
        echo "View not found: " . $view;
    }
}
