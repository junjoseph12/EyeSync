<?php
require_once __DIR__ . '/../DBmodel/connection.php';

class Item {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    // Add new item
    public function addItem($data) {
        $sql = "INSERT INTO ITEM (
                    ITEM_NAME, ITEM_CATEGORY, ITEM_DESCRIPTION, ITEM_QUANTITY, ITEM_PRICE, 
                    ITEM_ORIG_PRICE, ITEM_PROMO, BRD_ID, SUPP_ID
                ) VALUES (
                    :name, :category, :description, :quantity, :price, 
                    :orig_price, :promo, :brd_id, :supp_id
                )";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':name' => $data['item_name'],
            ':category' => $data['item_category'],
            ':description' => $data['item_description'],
            ':quantity' => $data['item_quantity'],
            ':price' => $data['item_price'],
            ':orig_price' => $data['item_orig_price'],
            ':promo' => $data['item_promo'],
            ':brd_id' => $data['brd_id'],
            ':supp_id' => $data['supp_id'],
        ]);
    }

    public function getItems() {
        $sql = "SELECT 
                    i.*, 
                    b.BRD_NAME, 
                    s.SUPP_NAME 
                FROM ITEM i
                JOIN BRAND b ON i.BRD_ID = b.BRD_ID
                JOIN SUPPLIER s ON i.SUPP_ID = s.SUPP_ID
                WHERE i.ITEM_STATUS = 'Active'
                ORDER BY i.ITEM_ID ASC";
    
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }    

    public function decrementItemQuantity($item_id) {
        $sql = "UPDATE ITEM SET ITEM_QUANTITY = ITEM_QUANTITY - 1 WHERE ITEM_ID = :item_id AND ITEM_QUANTITY > 0";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':item_id', $item_id, PDO::PARAM_INT);
        $stmt->execute();
    }
    
    public function getItemID($item_name) {
        $stmt = $this->conn->prepare("SELECT item_id FROM ITEM WHERE item_name = ?");
        $stmt->execute([$item_name]);
        $item = $stmt->fetch(PDO::FETCH_ASSOC);
        return $item ? $item['item_id'] : null;
    }
    
}
?>
