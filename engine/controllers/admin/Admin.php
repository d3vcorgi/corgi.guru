<?php
use Core\Controller;

class Admin extends Controller {
    public function index() {
        $this->view('layout/header', isSystem: true);
        $this->view('admin/index', isSystem: true);
        $this->view('layout/footer', isSystem: true);
    }
}