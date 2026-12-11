<?php
require_once __DIR__ . '/../DBmodel/connection.php';
require_once(__DIR__ . '/../controller/InventoryController.php');

class Inventory {
    private $inventoryController;

    public function __construct() {
        $this->inventoryController = new InventoryController();  
    }

    public function handleRequest() {
    if (isset($_POST['add_inventory'])) {
        $this->addInventory();
    }
    if (isset($_POST['update_inventory'])) {
        $this->editInventory();
    }
    if (isset($_POST['delete_item'])) {
        $this->deleteItem();
    }
}

    private function addInventory() {
        try {
            $item_id = $_POST['item_id'];

            $data = [
                'item_id' => $item_id,
                'item_name' => $_POST['item_name'],
                'item_quantity' => $_POST['item_quantity'],
                'item_price' => $_POST['item_price'],
                'item_orig_price' => $_POST['item_orig_price'],
                'item_category' => $_POST['item_category'],
                'item_description' => $_POST['item_description'],
                'item_brand' => $_POST['item_brand'],
                'item_supplier' => $_POST['item_supplier'],
                'item_promo' => $_POST['item_promo']
            ];

            error_log(print_r($data, true));

            $existsCheck = $this->inventoryController->itemExists($data['item_id']);
            
            if ($existsCheck['exists']) {
                $message = ($existsCheck['status'] == 'Active')
                    ? 'Item with ID ' . $data['item_id'] . ' already exists!'
                    : 'Item ID ' . $data['item_id'] . ' has a previous inactive record and cannot be reused!';
                
                $_SESSION['error_message'] = $message;
                header("Location: admin-items.php?error=item_exists");
                exit;
            }
            
            if ($this->inventoryController->addItem($data)) {
                header("Location: admin-items.php?success=added");
                exit;
            } else {
                throw new Exception('Failed to add item');
            }
        } catch (Exception $e) {
            $_SESSION['error_message'] = 'Error adding item: ' . $e->getMessage();
            header("Location: admin-items.php");
            exit;
        }
    }

    private function editInventory() {
        $data = [
            'item_id' => $_POST['item_id'],
            'item_name' => $_POST['item_name'],
            'item_quantity' => $_POST['item_quantity'],
            'item_price' => $_POST['item_price'],
            'item_orig_price' => $_POST['item_orig_price'],
            'item_category' => $_POST['item_category'],
            'item_description' => $_POST['item_description'],
            'item_brand' => $_POST['item_brand'],
            'item_supplier' => $_POST['item_supplier'],
            'item_promo' => $_POST['item_promo'],
        ];
        
        try {
            if ($this->inventoryController->updateItem($data)) {
                header("Location: admin-items.php?success=updated");
                exit;
            } else {
                throw new Exception('Failed to update item');
            }
        } catch (Exception $e) {
            $_SESSION['error_message'] = 'Error updating item: ' . $e->getMessage();
            header("Location: admin-items.php");
            exit;
        }
    }

    private function deleteItem() {
        $itemId = $_POST['item_id'];
        $itemName = $_POST['item_name'];
        $itemCategory = $_POST['item_category'];
        $this->inventoryController->deleteItem($itemId, $itemName, $itemCategory);
        header("Location: admin-items.php?success=deleted");
        exit;
    }

    public function getBrands() {
        $result = $this->inventoryController->getBrands();
        return $result;
    }
    
    public function getSuppliers() {
        $result = $this->inventoryController->getSuppliers();
        return $result;
    }
    
    public function getItems($search = '', $sort = 'name_asc') {
        return $this->inventoryController->getItems($search, $sort);
    }

    
    public function getItemHistory($search = '', $sort = 'date_desc') {
        $actionFilter = isset($_GET['action_filter']) ? $_GET['action_filter'] : '';
        return $this->inventoryController->getItemHistory($search, $sort, $actionFilter);
    }
}