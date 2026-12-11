<?php
require_once __DIR__ . '/../DBmodel/connection.php';

class AccountController {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect(); 
    }

    public function createAccount($data) {
        // Validate password match
        if ($data['acc_password'] !== $data['confirm_password']) {
            throw new Exception('Passwords do not match');
        }
        
        // Check username uniqueness
        if ($this->checkUsernameExists($data['acc_username'])) {
            throw new Exception('Username already exists');
        }
        
        // Check email uniqueness
        if ($this->checkEmailExists($data['acc_email'])) {
            throw new Exception('Email already exists');
        }

        $query = "INSERT INTO account (
            acc_fname, acc_initial, acc_lname, acc_email, 
            acc_phone_num, acc_role, acc_username, acc_password, acc_status
        ) VALUES (
            :acc_fname, :acc_initial, :acc_lname, :acc_email,
            :acc_phone_num, :acc_role, :acc_username, crypt(:acc_password, gen_salt('bf')), 'Active'
        )";
    
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':acc_fname', $data['acc_fname']);
        $stmt->bindParam(':acc_initial', $data['acc_initial']);
        $stmt->bindParam(':acc_lname', $data['acc_lname']);
        $stmt->bindParam(':acc_email', $data['acc_email']);
        $stmt->bindParam(':acc_phone_num', $data['acc_phone_num']);
        $stmt->bindParam(':acc_role', $data['acc_role']);
        $stmt->bindParam(':acc_username', $data['acc_username']);
        $stmt->bindParam(':acc_password', $data['acc_password']);
    
        return $stmt->execute();
    }
    
    public function updateAccount($data) {
        // Check username uniqueness (excluding current account)
        if ($this->checkUsernameExists($data['acc_username'], $data['acc_id'])) {
            throw new Exception('Username already exists');
        }
        
        // Check email uniqueness (excluding current account)
        if ($this->checkEmailExists($data['acc_email'], $data['acc_id'])) {
            throw new Exception('Email already exists');
        }
    
        // Build the update query
        $query = "UPDATE account SET
            acc_fname = :acc_fname,
            acc_initial = :acc_initial,
            acc_lname = :acc_lname,
            acc_email = :acc_email,
            acc_phone_num = :acc_phone_num,
            acc_role = :acc_role";
        
        if (!empty($data['acc_username'])) {
            $query .= ", acc_username = :acc_username";
        }
        // Add password update if provided
        if (!empty($data['acc_password'])) {
            $query .= ", acc_password = crypt(:acc_password, gen_salt('bf'))";
        }
        
        $query .= " WHERE acc_id = :acc_id";
    
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':acc_id', $data['acc_id']);
        $stmt->bindParam(':acc_fname', $data['acc_fname']);
        $stmt->bindParam(':acc_initial', $data['acc_initial']);
        $stmt->bindParam(':acc_lname', $data['acc_lname']);
        $stmt->bindParam(':acc_email', $data['acc_email']);
        $stmt->bindParam(':acc_phone_num', $data['acc_phone_num']);
        $stmt->bindParam(':acc_role', $data['acc_role']);
        $stmt->bindParam(':acc_username', $data['acc_username']);
        
        if (!empty($data['acc_password'])) {
            $stmt->bindParam(':acc_password', $data['acc_password']);
        }
        
        return $stmt->execute();
    }

    public function getLogHistory($accId = null) {
        $sql = "SELECT l.*, a.acc_fname, a.acc_lname, a.acc_username 
                FROM log_history l
                JOIN account a ON l.acc_id = a.acc_id";
        
        if ($accId) {
            $sql .= " WHERE l.acc_id = :acc_id";
        }
        
        $sql .= " ORDER BY l.login_time DESC";
        
        $stmt = $this->conn->prepare($sql);
        
        if ($accId) {
            $stmt->bindParam(':acc_id', $accId);
        }
        
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function recordLogin($accId) {
        $sql = "INSERT INTO log_history (acc_id, login_time) 
                VALUES (:acc_id, CURRENT_TIMESTAMP)
                RETURNING log_id";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':acc_id', $accId);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC)['log_id'];
    }
    
    public function recordLogout($logId) {
        $sql = "UPDATE log_history 
                SET logout_time = CURRENT_TIMESTAMP
                WHERE log_id = :log_id";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':log_id', $logId);
        return $stmt->execute();
    }
    
    public function deactivateAccount($accId) {
        $query = "UPDATE account SET acc_status = 'Inactive' WHERE acc_id = :acc_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':acc_id', $accId);
        return $stmt->execute();
    }
    
    public function getAccounts($search = '', $sort = '') {
        $sql = "SELECT * FROM account WHERE 1=1";
        
        if (!empty($search)) {
            $sql .= " AND (
                LOWER(acc_fname) LIKE LOWER(:search) OR
                LOWER(acc_lname) LIKE LOWER(:search) OR
                LOWER(acc_username) LIKE LOWER(:search) OR
                LOWER(acc_email) LIKE LOWER(:search)
            )";
        }
        
        // Apply sorting
        switch ($sort) {
            case 'name_asc':
                $sql .= " ORDER BY acc_fname ASC, acc_lname ASC";
                break;
            case 'name_desc':
                $sql .= " ORDER BY acc_fname DESC, acc_lname DESC";
                break;
            case 'role_asc':
                $sql .= " ORDER BY acc_role ASC";
                break;
            case 'role_desc':
                $sql .= " ORDER BY acc_role DESC";
                break;
            case 'username_asc':
                $sql .= " ORDER BY acc_username ASC";
                break;
            case 'username_desc':
                $sql .= " ORDER BY acc_username DESC";
                break;
            case 'status_asc':
                $sql .= " ORDER BY acc_status ASC";
                break;
            case 'status_desc':
                $sql .= " ORDER BY acc_status DESC";
                break;
            default:
                $sql .= " ORDER BY acc_status DESC, acc_role, acc_fname ASC";
                break;
        }
    
        try {
            $stmt = $this->conn->prepare($sql);
            
            if (!empty($search)) {
                $searchTerm = '%' . $search . '%';
                $stmt->bindParam(':search', $searchTerm);
            }
            
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Database error in getAccounts: " . $e->getMessage());
            return [];
        }
    }
    
    public function getAccountById($accId) {
        $sql = "SELECT * FROM account WHERE acc_id = :acc_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':acc_id', $accId);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    private function checkUsernameExists($username, $excludeId = null) {
        $sql = "SELECT acc_id FROM account WHERE acc_username = :username";
        $params = [':username' => $username];
        
        if ($excludeId) {
            $sql .= " AND acc_id != :exclude_id";
            $params[':exclude_id'] = $excludeId;
        }
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount() > 0;
    }
    
    private function checkEmailExists($email, $excludeId = null) {
        $sql = "SELECT acc_id FROM account WHERE acc_email = :email";
        $params = [':email' => $email];
        
        if ($excludeId) {
            $sql .= " AND acc_id != :exclude_id";
            $params[':exclude_id'] = $excludeId;
        }
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount() > 0;
    }

    public function toggleAccountStatus($accountId, $currentStatus) {
        $newStatus = ($currentStatus == 'Active') ? 'Inactive' : 'Active';
        $query = "UPDATE account SET acc_status = :new_status WHERE acc_id = :account_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':new_status', $newStatus);
        $stmt->bindParam(':account_id', $accountId);
        
        return $stmt->execute();
    }
    
    public function exportAccounts($format, $search, $sort) {
        $accounts = $this->getAccounts($search, $sort);
        
        if ($format === 'csv') {
            return $this->generateCSV($accounts);
        } elseif ($format === 'pdf') {
            return $this->generatePDF($accounts);
        }
    }
    
    private function generateCSV($accounts) {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="accounts_export_' . date('Y-m-d') . '.csv"');
        
        $output = fopen('php://output', 'w');
        
        // Header row
        fputcsv($output, [
            'ID', 'First Name', 'Initial', 'Last Name', 'Email', 
            'Phone', 'Role', 'Username', 'Status'
        ]);
        
        // Data rows
        foreach ($accounts as $account) {
            fputcsv($output, [
                $account['acc_id'],
                $account['acc_fname'],
                $account['acc_initial'],
                $account['acc_lname'],
                $account['acc_email'],
                $account['acc_phone_num'],
                $account['acc_role'],
                $account['acc_username'],
                $account['acc_status']
            ]);
        }
        
        fclose($output);
        exit;
    }
    
    private function generatePDF($accounts) {
        require_once('tcpdf/tcpdf.php');
        
        $pdf = new TCPDF();
        $pdf->AddPage();
        $pdf->SetFont('helvetica', '', 8);
        
        // Header
        $pdf->Cell(0, 10, 'Account Report - ' . date('Y-m-d'), 0, 1, 'C');
        
        // Table header
        $header = ['ID', 'Name', 'Email', 'Role', 'Username', 'Status'];
        $pdf->SetFillColor(200, 220, 255);
        
        foreach ($header as $col) {
            $pdf->Cell(32, 7, $col, 1, 0, 'C', 1);
        }
        $pdf->Ln();
        
        // Table data
        foreach ($accounts as $account) {
            $name = $account['acc_fname'] . ' ' . 
                   ($account['acc_initial'] ? $account['acc_initial'] . '. ' : '') . 
                   $account['acc_lname'];
            
            $pdf->Cell(32, 6, $account['acc_id'], 1);
            $pdf->Cell(32, 6, substr($name, 0, 20), 1);
            $pdf->Cell(32, 6, substr($account['acc_email'], 0, 20), 1);
            $pdf->Cell(32, 6, $account['acc_role'], 1);
            $pdf->Cell(32, 6, $account['acc_username'], 1);
            $pdf->Cell(32, 6, $account['acc_status'], 1);
            $pdf->Ln();
        }
        
        $pdf->Output('accounts_export_' . date('Y-m-d') . '.pdf', 'D');
        exit;
    }
}
?>