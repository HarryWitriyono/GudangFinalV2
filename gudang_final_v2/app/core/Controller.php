<?php

class Controller
{
    protected function view($view, $data = [])
    {
        extract($data);
        $viewFile = __DIR__ . '/../views/' . $view . '.php';
        if (file_exists($viewFile)) {
            require __DIR__ . '/../views/layouts/main.php';
        } else {
            echo 'View ' . htmlspecialchars($view) . ' tidak ditemukan.';
        }
    }

    // diganti di main.php
    public function getViewFilePath($view)
    {
        return __DIR__ . '/../views/' . $view . '.php';
    }
}
