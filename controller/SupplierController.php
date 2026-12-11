<?php
require_once __DIR__ . '/../DBmodel/connection.php';

class SupplierController {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect(); 
    }

    public function addSupplier($data) {
    try {
        // First check if supplier name already exists (active only)
        $checkQuery = "SELECT supp_id FROM supplier 
                      WHERE LOWER(supp_name) = LOWER(:name) 
                      AND supp_status = 'Active'";
        $checkStmt = $this->conn->prepare($checkQuery);
        $checkStmt->execute([':name' => $data['supp_name']]);
        
        if ($checkStmt->fetch()) {
            return ['status' => 'error', 'message' => 'Supplier name already exists'];
        }

        // If not, proceed with insertion
        $query = "INSERT INTO supplier 
                 (supp_name, supp_contact_person, supp_contact_number, supp_email, supp_address, supp_status)
                 VALUES (:name, :contact_person, :contact_num, :email, :address, 'Active')";
        
        $stmt = $this->conn->prepare($query);
        $success = $stmt->execute([
            ':name' => $data['supp_name'],
            ':contact_person' => $data['supp_contact_person'],
            ':contact_num' => $data['supp_contact_number'],
            ':email' => $data['supp_email'],
            ':address' => $data['supp_address']
        ]);
        
        return $success 
            ? ['status' => 'success', 'message' => 'Supplier added successfully']
            : ['status' => 'error', 'message' => 'Database error'];
            
    } catch (PDOException $e) {
        return ['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()];
    }
}

public function updateSupplier($data) {
    try {
        // Check if another active supplier has this name (excluding current supplier)
        $checkQuery = "SELECT supp_id FROM supplier 
                      WHERE LOWER(supp_name) = LOWER(:name) 
                      AND supp_status = 'Active'
                      AND supp_id != :id";
        $checkStmt = $this->conn->prepare($checkQuery);
        $checkStmt->execute([
            ':name' => $data['supp_name'],
            ':id' => $data['supp_id']
        ]);
        
        if ($checkStmt->fetch()) {
            return ['status' => 'error', 'message' => 'Supplier name already exists'];
        }

        // If no duplicate, proceed with update
        $query = "UPDATE supplier SET 
                 supp_name = :name,
                 supp_contact_person = :contact_person,
                 supp_contact_number = :contact_number,
                 supp_email = :email,
                 supp_address = :address
                 WHERE supp_id = :id";
    
        $stmt = $this->conn->prepare($query);
        $success = $stmt->execute([
            ':id' => $data['supp_id'],
            ':name' => $data['supp_name'],
            ':contact_person' => $data['supp_contact_person'],
            ':contact_number' => $data['supp_contact_number'],
            ':email' => $data['supp_email'],
            ':address' => $data['supp_address']
        ]);
        
        return $success 
            ? ['status' => 'success', 'message' => 'Supplier updated successfully']
            : ['status' => 'error', 'message' => 'Database error'];
            
    } catch (PDOException $e) {
        return ['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()];
    }
}

    public function deleteSupplier($supp_id) {
        try {
            // First check if supplier exists
            $checkQuery = "SELECT supp_id FROM supplier WHERE supp_id = :id";
            $checkStmt = $this->conn->prepare($checkQuery);
            $checkStmt->execute([':id' => $supp_id]);
            
            if (!$checkStmt->fetch()) {
                $_SESSION['swal_message'] = 'Supplier not found';
                $_SESSION['swal_type'] = 'error';
                return false;
            }
    
            // Perform deletion
            $deleteQuery = "UPDATE supplier SET supp_status = 'Deactive' WHERE supp_id = :id";
            $deleteStmt = $this->conn->prepare($deleteQuery);
            $deleteStmt->execute([':id' => $supp_id]);
    
            if ($deleteStmt->rowCount() > 0) {
                $_SESSION['swal_message'] = 'Supplier deleted successfully';
                $_SESSION['swal_type'] = 'success';
                return true;
            } else {
                $_SESSION['swal_message'] = 'No supplier was deleted (might not exist)';
                $_SESSION['swal_type'] = 'error';
                return false;
            }
        } catch (PDOException $e) {
            error_log("Delete Supplier Error: " . $e->getMessage());
            $_SESSION['swal_message'] = 'Database error occurred';
            $_SESSION['swal_type'] = 'error';
            return false;
        }
    }

    public function getSuppliers($search = '', $sort = 'name_asc') {
        $query = "SELECT * FROM supplier  WHERE supp_status = 'Active'";
        
        if (!empty($search)) {
            $query .= " AND (supp_id::text LIKE :search OR LOWER(supp_name) LIKE LOWER(:search))";
        }

        switch ($sort) {
            case 'name_asc':
                $query .= " ORDER BY supp_name ASC";
                break;
            case 'name_desc':
                $query .= " ORDER BY supp_name DESC";
                break;
            case 'id_asc':
                $query .= " ORDER BY supp_id ASC";
                break;
            case 'id_desc':
                $query .= " ORDER BY supp_id DESC";
                break;
            default:
                $query .= " ORDER BY supp_name ASC";
        }

        $stmt = $this->conn->prepare($query);
        
        if (!empty($search)) {
            $searchParam = "%$search%";
            $stmt->bindParam(':search', $searchParam);
        }
        
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function closeConnection() {
        $this->conn = null;
    }
}