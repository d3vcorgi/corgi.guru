<?php
use Core\Controller;

class Home extends Controller
{
    public function index(): void
    {
        $this->view('home/index');
    }
}