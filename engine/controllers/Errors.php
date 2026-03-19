<?php

use Core\Controller;

class Errors extends Controller {
    public function index() {
        $this->view('layout/header', isSystem: true);
        $this->view('errors', isSystem: true);
        $this->view('layout/footer', isSystem: true);
    }
}