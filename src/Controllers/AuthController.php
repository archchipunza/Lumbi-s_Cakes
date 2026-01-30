<?php

namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Database;

class AuthController extends BaseController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function loginForm() {
        $this->render(__DIR__ . '/../../templates/auth/login.php');
    }

    public function login() {
        // TODO: Implement login logic
        header('Location: /');
        exit;
    }

    public function registerForm() {
        $this->render(__DIR__ . '/../../templates/auth/register.php');
    }

    public function register() {
        // TODO: Implement registration logic
        header('Location: /login');
        exit;
    }
}
