<?php

namespace Core\Support\Render;

use Exception;

class View
{

    private string $module;
    private $path = "";

    public function __construct(string $module)
    {
        $this->module = $module;
    }

    public function render(string $pathToView = "", mixed $data = [])
    {

        $this->path = $this->formatPath($pathToView);

        if (!file_exists($this->path)) {
            throw new Exception("Arquivo não encontrado");
        }

        ob_start();

        extract($data);

        include($this->path);
        
        return ob_get_clean();
    }

    private function formatPath(string $path = ""): string
    {
        $formatted_path = str_replace(".", "/", $path);

        return BASE_PATH . "/Modules/$this->module/Views/$formatted_path.php";
    }
}