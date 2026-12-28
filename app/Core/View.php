<?php
class View
{
    public static function render(string $view, array $data = [], string $layout = 'layout/main'): void
    {
        $viewFile = APP_PATH . '/Views/' . $view . '.php';
        extract($data, EXTR_SKIP);
        ob_start();
        require $viewFile;
        $content = ob_get_clean();
        if ($layout === '') {
            echo $content;
            return;
        }
        require APP_PATH . '/Views/' . $layout . '.php';
    }
}
