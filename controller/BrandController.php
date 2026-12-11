<?php
require_once __DIR__ . '/../DBmodel/connection.php';

class BrandController {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect(); 
    }

    public function addBrand($brd_name) {
        try {
            $checkStmt = $this->conn->prepare(
                "SELECT brd_id FROM brand 
                WHERE LOWER(brd_name) = LOWER(:brd_name) 
                AND brd_status = 'Active'"
            );
            $checkStmt->bindParam(':brd_name', $brd_name, PDO::PARAM_STR);
            $checkStmt->execute();

            if ($checkStmt->fetch()) {
                return ['status' => 'error', 'message' => 'Brand already exists'];
            }

            $insertStmt = $this->conn->prepare(
                "INSERT INTO brand (brd_name, brd_status) 
                VALUES (:brd_name, 'Active')"
            );
            $insertStmt->bindParam(':brd_name', $brd_name, PDO::PARAM_STR);
            
            if ($insertStmt->execute()) {
                return ['status' => 'success', 'message' => 'Brand added'];
            } else {
                return ['status' => 'error', 'message' => 'Database error'];
            }
        } catch (PDOException $e) {
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    public function updateBrand($brd_id, $brd_name) {
        try {
            $checkStmt = $this->conn->prepare(
                "SELECT brd_id FROM brand 
                WHERE LOWER(brd_name) = LOWER(:brd_name) 
                AND brd_status = 'Active'
                AND brd_id != :brd_id"
            );
            $checkStmt->bindParam(':brd_name', $brd_name, PDO::PARAM_STR);
            $checkStmt->bindParam(':brd_id', $brd_id, PDO::PARAM_INT);
            $checkStmt->execute();

            if ($checkStmt->fetch()) {
                return ['status' => 'error', 'message' => 'Brand name already exists'];
            }

            // If no duplicate, proceed with update
            $stmt = $this->conn->prepare(
                "UPDATE brand SET brd_name = :brd_name 
                WHERE brd_id = :brd_id"
            );
            $stmt->bindParam(':brd_id', $brd_id, PDO::PARAM_INT);
            $stmt->bindParam(':brd_name', $brd_name, PDO::PARAM_STR);
            
            if ($stmt->execute()) {
                return ['status' => 'success', 'message' => 'Brand updated successfully'];
            } else {
                return ['status' => 'error', 'message' => 'Database error'];
            }
        } catch (PDOException $e) {
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    public function deleteBrand($brd_id) {
        $stmt = $this->conn->prepare("UPDATE brand SET brd_status = 'Deactive' WHERE brd_id = :brd_id");
        $stmt->bindParam(':brd_id', $brd_id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function getBrands($search = '', $sort = 'name_asc') {
        $query = "SELECT * FROM brand WHERE brd_status = 'Active'";
        $params = [];

        if (!empty($search)) {
            $query .= "AND (supp_id::text LIKE :search OR LOWER(supp_name) LIKE LOWER(:search))";
            $params[':search'] = "%$search%";
        }

        switch ($sort) {
            case 'name_asc':
                $query .= " ORDER BY brd_name ASC";
                break;
            case 'name_desc':
                $query .= " ORDER BY brd_name DESC";
                break;
            case 'id_asc':
                $query .= " ORDER BY brd_id ASC";
                break;
            case 'id_desc':
                $query .= " ORDER BY brd_id DESC";
                break;
            default:
                $query .= " ORDER BY brd_name ASC";
        }

        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function closeConnection() {
        $this->conn = null;
    }
}
?>