<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../../DBmodel/connection.php';

class DashboardController {
    private $db;
    private $conn;
    private $filter;

    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->connect();
        $this->filter = $_GET['filter'] ?? 'weekly';
        $this->filter = $_GET['sales_filter'] ?? 'weekly';
    }

    public function getTotalIncome() {
        $stmt = $this->conn->query("SELECT SUM(PAYMENT_TOTAL_AMOUNT) AS total_income FROM PAYMENT WHERE PAYMENT_STATUS = 'Fully'");
        return $stmt->fetch(PDO::FETCH_ASSOC)['total_income'] ?? 0;
    }

    public function getTotalExpense() {
        $stmt = $this->conn->query("SELECT SUM(ITEM_ORIG_PRICE * ITEM_QUANTITY) AS total_expense FROM ITEM");
        return $stmt->fetch(PDO::FETCH_ASSOC)['total_expense'] ?? 0;
    }    

    public function getSalesData() {
        $labels = [];
        $sales = [];
        
        if ($this->filter === 'monthly') {
            $stmt = $this->conn->query("SELECT TO_CHAR(PAYMENT_TIMESTAMP, 'YYYY-MM') AS month, SUM(PAYMENT_TOTAL_AMOUNT) AS monthly_sales FROM PAYMENT WHERE PAYMENT_STATUS = 'Fully' GROUP BY month ORDER BY month DESC LIMIT 6");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $labels[] = $row['month'];
                $sales[] = (float)$row['monthly_sales'];
            }
        } elseif ($this->filter === 'yearly') {
            $stmt = $this->conn->query("SELECT TO_CHAR(PAYMENT_TIMESTAMP, 'YYYY') AS year, SUM(PAYMENT_TOTAL_AMOUNT) AS yearly_sales FROM PAYMENT WHERE PAYMENT_STATUS = 'Fully' GROUP BY year ORDER BY year DESC LIMIT 5");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $labels[] = $row['year'];
                $sales[] = (float)$row['yearly_sales'];
            }
        } else {
            $startOfWeek = new DateTime();
            $startOfWeek->modify('monday this week');
            $startDate = $startOfWeek->format('Y-m-d');
            $endDate = $startOfWeek->modify('+6 days')->format('Y-m-d');

            $stmt = $this->conn->prepare("SELECT TO_CHAR(PAYMENT_TIMESTAMP, 'Day') AS day_name, TRIM(TO_CHAR(PAYMENT_TIMESTAMP, 'Day')) AS trimmed_day, TO_CHAR(PAYMENT_TIMESTAMP, 'D')::INT AS weekday_num, SUM(PAYMENT_TOTAL_AMOUNT) AS daily_sales FROM PAYMENT WHERE PAYMENT_STATUS = 'Fully' AND DATE(PAYMENT_TIMESTAMP) BETWEEN :start AND :end GROUP BY day_name, trimmed_day, weekday_num ORDER BY weekday_num");
            $stmt->execute(['start' => $startDate, 'end' => $endDate]);
            $daySales = array_fill_keys(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'], 0);

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $day = ucfirst(strtolower(trim($row['trimmed_day'])));
                $daySales[$day] = (float)$row['daily_sales'];
            }

            $labels = array_keys($daySales);
            $sales = array_values($daySales);
        }

        return ['labels' => $labels, 'sales' => $sales];
    }

    public function getMostSoldItems($limit = 5) {
        $sql = "
            SELECT i.item_name, COUNT(p.item_id) AS sold_count
            FROM payment p
            JOIN item i ON p.item_id = i.item_id
            GROUP BY i.item_name
            ORDER BY sold_count DESC
            LIMIT :limit
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAwaitingOrders() {
        $stmt = $this->conn->prepare("SELECT * FROM ORDER_ITEM WHERE ORDER_STATUS = 'Awaiting' ORDER BY ORDER_DUE_DATE ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getUpcomingAppointments() {
        $stmt = $this->conn->prepare("SELECT * FROM APPOINTMENT WHERE APP_STATUS IN ('Pending', 'Approved') ORDER BY APP_DATE_TIME ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getLowStockItems() {
        $stmt = $this->conn->prepare("SELECT ITEM_ID, ITEM_NAME, ITEM_QUANTITY FROM ITEM WHERE ITEM_QUANTITY < 10");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTotalAppointments($filter = 'weekly') {
        $query = "SELECT COUNT(*) AS total FROM APPOINTMENT";
        
        if ($filter === 'today') {
            $today = date('Y-m-d');
            $query .= " WHERE DATE(app_date_time) = '$today'";
        } elseif ($filter === 'weekly') {
            $startOfWeek = date('Y-m-d', strtotime('monday this week'));
            $endOfWeek = date('Y-m-d', strtotime('sunday this week'));
            $query .= " WHERE DATE(app_date_time) BETWEEN '$startOfWeek' AND '$endOfWeek'";
        } elseif ($filter === 'monthly') {
            $query .= " WHERE TO_CHAR(app_date_time, 'YYYY-MM') = TO_CHAR(CURRENT_DATE, 'YYYY-MM')";
        } elseif ($filter === 'yearly') {
            $query .= " WHERE TO_CHAR(app_date_time, 'YYYY') = TO_CHAR(CURRENT_DATE, 'YYYY')";
        }
        
        $stmt = $this->conn->query($query);
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    }
    
    public function getCompletedAppointments($filter = 'weekly') {
        $query = "SELECT COUNT(*) AS completed FROM APPOINTMENT WHERE APP_STATUS = 'Completed'";
        
        if ($filter === 'today') {
            $today = date('Y-m-d');
            $query .= " AND DATE(app_date_time) = '$today'";
        } elseif ($filter === 'weekly') {
            $startOfWeek = date('Y-m-d', strtotime('monday this week'));
            $endOfWeek = date('Y-m-d', strtotime('sunday this week'));
            $query .= " AND DATE(app_date_time) BETWEEN '$startOfWeek' AND '$endOfWeek'";
        } elseif ($filter === 'monthly') {
            $query .= " AND TO_CHAR(app_date_time, 'YYYY-MM') = TO_CHAR(CURRENT_DATE, 'YYYY-MM')";
        } elseif ($filter === 'yearly') {
            $query .= " AND TO_CHAR(app_date_time, 'YYYY') = TO_CHAR(CURRENT_DATE, 'YYYY')";
        }
        
        $stmt = $this->conn->query($query);
        return $stmt->fetch(PDO::FETCH_ASSOC)['completed'] ?? 0;
    }
    
    public function getCanceledAppointments($filter = 'weekly') {
        $query = "SELECT COUNT(*) AS canceled FROM APPOINTMENT WHERE APP_STATUS = 'Cancelled'";
        
        if ($filter === 'today') {
            $today = date('Y-m-d');
            $query .= " AND DATE(app_date_time) = '$today'";
        } elseif ($filter === 'weekly') {
            $startOfWeek = date('Y-m-d', strtotime('monday this week'));
            $endOfWeek = date('Y-m-d', strtotime('sunday this week'));
            $query .= " AND DATE(app_date_time) BETWEEN '$startOfWeek' AND '$endOfWeek'";
        } elseif ($filter === 'monthly') {
            $query .= " AND TO_CHAR(app_date_time, 'YYYY-MM') = TO_CHAR(CURRENT_DATE, 'YYYY-MM')";
        } elseif ($filter === 'yearly') {
            $query .= " AND TO_CHAR(app_date_time, 'YYYY') = TO_CHAR(CURRENT_DATE, 'YYYY')";
        }
        
        $stmt = $this->conn->query($query);
        return $stmt->fetch(PDO::FETCH_ASSOC)['canceled'] ?? 0;
    }
    
}
?>
