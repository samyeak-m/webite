<?php

class PremiumController {

    public function products($limit = -1) {
        include __DIR__ . '/../../home/premiumproducts/premiumproducts.php';
    }
    
    public function singleproduct($id) {
        $premiumproductId = $id;
        include __DIR__ . '/../../home/premiumproducts/premiumsingleproduct.php';
    }

    public function productdetail($premiumproductId) {
        $id = $premiumproductId;
        include __DIR__ . '/../../home/premiumproducts/premiumproductdetail.php';
    }

    
    public function allpremiumproducts() {
        include __DIR__ . '/../../home/menubar/allpremiumproducts.php';
    }

}