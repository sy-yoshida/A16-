<?php

class Controller
{
    protected View $view;

    public function __construct(Application $app)
    {
        $this->view = $app->getView();
    }

    public function run(string $actionName): Response
    {
        return $this->$actionName();
    }

    protected function render(string $template, array $params = [], string $layout = 'layout'): string
    {
        return $this->view->render($template, $params, $layout);
    }
}