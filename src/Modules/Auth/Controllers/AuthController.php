<?php

namespace Modules\Auth\Controllers;

use Core\Support\Render\View;

class AuthController
{
    protected View $view;

    public function __construct(private string $module)
    {
        $this->view = new View($module);
    }

    public function signIn()
    {
        var_dump($this->view->render('layout.app'));
        exit;
    }

    public function signUp()
    {

    }

    public function authenticate()
    {

    }

    public function register()
    {

    }

    public function logout()
    {

    }
}