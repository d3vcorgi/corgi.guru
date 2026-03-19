<?php

namespace Core;

class Controller
{
    function __construct()
    {

    }

    public function view($view, $isSystem=false): void
    {
        if ($isSystem)
        {
            require_once '../engine/views/' . $view . '.php';
        } else {
            require_once '../public/views/' . $view . '.php';
        }
    }
}