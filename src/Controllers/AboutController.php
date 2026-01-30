<?php

namespace App\Controllers;

use App\Core\BaseController;

class AboutController extends BaseController {
    public function index() {
        $this->render(__DIR__ . '/../../templates/about.php');
    }
}
