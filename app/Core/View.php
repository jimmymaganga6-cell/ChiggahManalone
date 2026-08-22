<?php
declare(strict_types=1);

class View
{
    public static function render(string $view, array $data = [], ?string $layout = 'public'): void
    {
        $data['title'] = $data['title'] ?? app_config('name');
        extract($data, EXTR_SKIP);
        $file = APP . '/Views/' . $view . '.php';
        if (!is_file($file)) {
            throw new RuntimeException('View not found: ' . $view);
        }
        ob_start();
        include $file;
        $content = ob_get_clean();
        if ($layout) {
            $layoutFile = APP . '/Views/layouts/' . $layout . '.php';
            include $layoutFile;
        } else {
            echo $content;
        }
    }

    public static function partial(string $name, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        include APP . '/Views/partials/' . $name . '.php';
    }
}
