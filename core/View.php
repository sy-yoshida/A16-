<?php

class View
{
    public function __construct(private string $baseDir)
    {
    }

    public function render(string $template, array $params, $layout = 'layout'): string
    {
        extract($params);
        $contentPath = $this->baseDir . '/' . $template . '.php';
        $layoutPath = $this->baseDir . '/' . $layout . '.php';

        ob_start();
        include $contentPath;
        $content = ob_get_clean();
        return $content;

        // ob_start();
        // include $layoutPath;
        // return ob_get_clean();
    }
}