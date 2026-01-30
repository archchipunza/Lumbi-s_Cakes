<?php

namespace App\Controllers;

use App\Core\BaseController;

class DeliveryController extends BaseController {
    
    public function index() {
        $this->render(__DIR__ . '/../../templates/delivery.php', [
            'pageTitle' => 'Delivery Information'
        ]);
    }
}
