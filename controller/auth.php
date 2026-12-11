<?php
require_once __DIR__ . '/../DBmodel/connection.php';

class Auth {
    private $conn;

    public function __construct() {
        $this->conn = (new Database())->connect();
    }

    public function login($username, $password) {
        $sql = "SELECT * FROM account 
                WHERE (acc_username = :username OR acc_email = :username)
                AND acc_password = crypt(:password, acc_password)";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':username' => $username,
            ':password' => $password
        ]);
    
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
        if ($user) {
            if ($user['acc_status'] === 'Inactive') {
                return 'Inactive';
            }
            return $user;
        }
    
        return false;
    }
}
?>


