<?php

namespace Modules\Site\Controllers;

use Core\Support\Render\View;

class SiteController
{
    private View $view;

    public function __construct(private string $module)
    {
        $this->view = new View($this->module);
    }

    public function index()
    {
        echo $this->view->render("layout.welcome", [
            "name" => "test",
            "message" => "sucozinho"
        ]);
    }
}