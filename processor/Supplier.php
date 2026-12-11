<?php

require_once __DIR__ . '/../DBmodel/connection.php';
require_once(__DIR__ . '/../controller/SupplierController.php');

class Supplier {
    private $supplierManager;

    public function __construct() {
        $this->supplierManager = new SupplierController();
    }

    public function handleRequest() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            if (isset($_POST['add_supplier'])) {
                $this->addSupplier($_POST);
            } elseif (isset($_POST['edit_supplier'])) {
                $this->updateSupplier($_POST);
            } elseif (isset($_POST['delete_supplier'])) {
                $this->deleteSupplier($_POST['supp_id']);
            }
        }
    }

    private function addSupplier($data) {
        $result = $this->supplierManager->addSupplier($data);
        
        if (is_array($result)) {
            $_SESSION['swal_message'] = $result['message'];
            $_SESSION['swal_type'] = $result['status'];
        } else {
            $_SESSION['swal_message'] = $result ? 'Supplier added successfully' : 'Error adding supplier';
            $_SESSION['swal_type'] = $result ? 'success' : 'error';
        }
        
        header("Location: admin-supplier.php");
        exit();
    }

    private function updateSupplier($data) {
        if (!isset($data['supp_contact_number'])) {
            $data['supp_contact_number'] = ''; 
        }
        
        $result = $this->supplierManager->updateSupplier($data);
        
        if (is_array($result)) {
            $_SESSION['swal_message'] = $result['message'];
            $_SESSION['swal_type'] = $result['status'];
        } else {
            $_SESSION['swal_message'] = $result ? 'Supplier updated successfully' : 'Error updating supplier';
            $_SESSION['swal_type'] = $result ? 'success' : 'error';
        }
        
        header("Location: admin-supplier.php");
        exit();
    }

    private function deleteSupplier($supp_id) {
        if (!is_numeric($supp_id) || $supp_id <= 0) {
            $_SESSION['swal_message'] = 'Invalid supplier ID';
            $_SESSION['swal_type'] = 'error';
            header("Location: admin-supplier.php");
            exit();
        }

        $result = $this->supplierManager->deleteSupplier($supp_id);

        header("Location: admin-supplier.php");
        exit();
    }

    public function getSuppliers($search = '', $sort = 'name_asc') {
        return $this->supplierManager->getSuppliers($search, $sort);
    }

    public function closeConnection() {
        $this->supplierManager->closeConnection();
    }
}
?>