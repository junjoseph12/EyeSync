<?php
class Database {
    private $host = "localhost";
    private $db_name = "opticalDB";
    private $username = "postgres";
    private $password = "122604";
    public $conn;

    public function connect() {
        try {
            $this->conn = new PDO("pgsql:host=$this->host;dbname=$this->db_name",
                                  $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Set the timezone for this connection
            $this->conn->exec("SET TIME ZONE 'Asia/Manila'");
            
            return $this->conn;
        } catch(PDOException $e) {
            echo "Connection failed: " . $e->getMessage();
            return null;
        }
    }
}
?>