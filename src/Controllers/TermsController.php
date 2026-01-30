<?php

namespace App\Controllers;

use App\Core\BaseController;

class TermsController extends BaseController {
    
    public function index() {
        $this->render(__DIR__ . '/../../templates/terms.php', [
            'pageTitle' => 'Terms & Conditions'
        ]);
    }
}
