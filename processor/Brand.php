<?php

require_once __DIR__ . '/../DBmodel/connection.php';
require_once(__DIR__ . '/../controller/BrandController.php');

class Brand {
    private $brandController;

    public function __construct() {
        $this->brandController = new BrandController();
    }

    public function handleFormSubmission() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            if (isset($_POST['add_brand'])) {
                $result = $this->addBrand($_POST['brd_name']);
                if (is_array($result)) {
                    header("Location: admin-brand.php?status=".$result['status']."&message=".urlencode($result['message']));
                    exit();
                } else {
                    $this->redirectWithMessage($result, 'Brand added successfully', 'Error adding brand');
                }
            } elseif (isset($_POST['update_brand'])) {
                $result = $this->updateBrand($_POST['brd_id'], $_POST['brd_name']);
                if (is_array($result)) {
                    header("Location: admin-brand.php?status=".$result['status']."&message=".urlencode($result['message']));
                    exit();
                } else {
                    $this->redirectWithMessage($result, 'Brand updated successfully', 'Error updating brand');
                }
            } elseif (isset($_POST['delete_brand'])) {
                $success = $this->deleteBrand($_POST['brd_id']);
                $this->redirectWithMessage($success, 'Brand deleted successfully', 'Error deleting brand');
            }
        }
    }
    
    private function redirectWithMessage($success, $successMsg, $errorMsg) {
        $status = $success ? 'success' : 'error';
        $message = urlencode($success ? $successMsg : $errorMsg);
        header("Location: admin-brand.php?status=$status&message=$message");
        exit();
    }
    

    public function addBrand($brd_name) {
        return $this->brandController->addBrand($brd_name);
    }

    public function updateBrand($brd_id, $brd_name) {
        return $this->brandController->updateBrand($brd_id, $brd_name);
    }
    
    public function deleteBrand($brd_id) {
        return $this->brandController->deleteBrand($brd_id);
    }

    public function getBrands($search = '', $sort = 'name_asc') {
        return $this->brandController->getBrands($search, $sort);
    }
}
?>