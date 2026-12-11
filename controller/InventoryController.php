<?php
require_once __DIR__ . '/../DBmodel/connection.php';

class InventoryController {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect(); 
    }

    public function getBrands() {
        $stmt = $this->conn->query("SELECT * FROM brand");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getSuppliers() {
        $stmt = $this->conn->query("SELECT * FROM supplier ORDER BY supp_name ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addItem($data) {
        $this->conn->beginTransaction();
        try {
            $query = "INSERT INTO item (
                item_id, item_name, item_quantity, item_price, item_orig_price, 
                item_category, brd_id, supp_id, item_promo, item_description, item_status
            ) VALUES (
                :item_id, :item_name, :item_quantity, :item_price, :item_orig_price,
                :item_category, :brd_id, :supp_id, :item_promo, :item_description, 'Active'
            )";
        
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':item_id', $data['item_id']);
            $stmt->bindParam(':item_name', $data['item_name']);
            $stmt->bindParam(':item_quantity', $data['item_quantity']);
            $stmt->bindParam(':item_price', $data['item_price']);
            $stmt->bindParam(':item_orig_price', $data['item_orig_price']);
            $stmt->bindParam(':item_category', $data['item_category']);
            $stmt->bindParam(':brd_id', $data['item_brand']);
            $stmt->bindParam(':supp_id', $data['item_supplier']);
            $stmt->bindParam(':item_promo', $data['item_promo']);
            $stmt->bindParam(':item_description', $data['item_description']);
            
            $result = $stmt->execute();
            
            // Log the action
            $this->logItemAction($data['item_id'], $data['item_name'], $data['item_category'], 'Added');
            
            $this->conn->commit();
            return $result;
        } catch (Exception $e) {
            $this->conn->rollBack();
            error_log("Error in addItem: " . $e->getMessage());
            throw $e;
        }
    }
    
    public function updateItem($data) {
        $this->conn->beginTransaction();
        try {
            $query = "UPDATE item SET
                item_name = :item_name,
                item_quantity = :item_quantity,
                item_price = :item_price,
                item_orig_price = :item_orig_price,
                item_category = :item_category,
                brd_id = :brd_id,
                supp_id = :supp_id,
                item_promo = :item_promo,
                item_description = :item_description
                WHERE item_id = :item_id";
        
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':item_id', $data['item_id']);
            $stmt->bindParam(':item_name', $data['item_name']);
            $stmt->bindParam(':item_quantity', $data['item_quantity']);
            $stmt->bindParam(':item_price', $data['item_price']);
            $stmt->bindParam(':item_orig_price', $data['item_orig_price']);
            $stmt->bindParam(':item_category', $data['item_category']);
            $stmt->bindParam(':brd_id', $data['item_brand']);
            $stmt->bindParam(':supp_id', $data['item_supplier']);
            $stmt->bindParam(':item_promo', $data['item_promo']);
            $stmt->bindParam(':item_description', $data['item_description']);
            
            $result = $stmt->execute();
            
            // Log the action
            $this->logItemAction($data['item_id'], $data['item_name'], $data['item_category'],'Updated');
            
            $this->conn->commit();
            return $result;
        } catch (Exception $e) {
            $this->conn->rollBack();
            throw $e;
        }
    }
    
    public function deleteItem($itemId, $item_name, $item_category) {
        $this->conn->beginTransaction();
        try {
            // First log the action (since we need the item_id before deletion)
            $this->logItemAction($itemId, $item_name, $item_category, 'Deleted');
            
            $query = "UPDATE item SET ITEM_STATUS = 'Inactive' WHERE item_id = :item_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':item_id', $itemId);
            $result = $stmt->execute();
            
            $this->conn->commit();
            return $result;
        } catch (Exception $e) {
            $this->conn->rollBack();
            throw $e;
        }
    }

    private function logItemAction($itemId, $item_name, $item_category, $action) {
        // Insert into item_history with all required fields
        $query = "INSERT INTO item_history (item_history_action, item_id, item_name, item_category) 
                  VALUES (:action, :item_id, :item_name, :item_category)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':action', $action);
        $stmt->bindParam(':item_id', $itemId);
        $stmt->bindParam(':item_name', $item_name);
        $stmt->bindParam(':item_category', $item_category);
        $stmt->execute();
    }
    
    public function getItemById($itemId) {
        $stmt = $this->conn->prepare("SELECT * FROM item WHERE item_id = :item_id");
        $stmt->bindParam(':item_id', $itemId);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function getItems($search = '', $sort = 'name_asc') {
        $sql = "SELECT i.*, b.brd_id, b.brd_name, s.supp_id, s.supp_name 
            FROM item i
            LEFT JOIN brand b ON i.brd_id = b.brd_id
            LEFT JOIN supplier s ON i.supp_id = s.supp_id
            WHERE (i.item_name LIKE :search OR i.item_id::text LIKE :search)
            AND i.item_status = 'Active' 
            ORDER BY ";
        
        switch ($sort) {
            case 'name_asc': $sql .= "i.item_name ASC"; break;
            case 'name_desc': $sql .= "i.item_name DESC"; break;
            case 'brand_asc': $sql .= "b.brd_name ASC"; break;
            case 'brand_desc': $sql .= "b.brd_name DESC"; break;
            case 'category_asc': $sql .= "i.item_category ASC"; break;
            case 'category_desc': $sql .= "i.item_category DESC"; break;
            default: $sql .= "i.item_name ASC"; break;
        }
    
        try {
            $stmt = $this->conn->prepare($sql);
            $searchParam = '%' . $search . '%';
            $stmt->bindParam(':search', $searchParam);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return []; // Return empty array on error
        }
    }

    public function getItemHistory($search = '', $sort = 'date_desc', $actionFilter = '') {
        $sql = "SELECT * FROM item_history 
                WHERE (item_id::text LIKE :search 
                OR item_name ILIKE :search 
                OR item_category ILIKE :search)";
        
        if ($actionFilter) {
            $sql .= " AND item_history_action = :action";
        }
        
        $sql .= " ORDER BY ";
        
        switch ($sort) {
            case 'date_asc': $sql .= "item_history_date ASC"; break;
            case 'date_desc': $sql .= "item_history_date DESC"; break;
            case 'action_asc': $sql .= "item_history_action ASC"; break;
            case 'action_desc': $sql .= "item_history_action DESC"; break;
            default: $sql .= "item_history_date DESC"; break;
        }
        
        try {
            $stmt = $this->conn->prepare($sql);
            $searchParam = '%' . $search . '%';
            $stmt->bindParam(':search', $searchParam);
            
            if ($actionFilter) {
                $stmt->bindParam(':action', $actionFilter);
            }
            
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return [];
        }
    }

    public function itemExists($itemId) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) as count, MAX(item_status) as status FROM item WHERE item_id = :item_id");
        $stmt->bindParam(':item_id', $itemId);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return [
            'exists' => $result['count'] > 0,
            'status' => $result['status'] ?? null
        ];
    }
    
}