<?php
require_once __DIR__ . '/../DBmodel/connection.php';

class BillingController {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect(); 
    }

    public function addPayment($data) {
        $query = "INSERT INTO payment (
            payment_frame_price, payment_lens_price, payment_jobbing_fee, 
            payment_pf, payment_total_amount, payment_deposit, payment_balance,
            payment_status, payment_type, pat_id, app_id, item_id, acc_id
        ) VALUES (
            :payment_frame_price, :payment_lens_price, :payment_jobbing_fee,
            :payment_pf, :payment_total_amount, :payment_deposit, :payment_balance,
            :payment_status, :payment_type, :pat_id, :app_id, :item_id, :acc_id
        )";
    
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':payment_frame_price', $data['payment_frame_price']);
        $stmt->bindParam(':payment_lens_price', $data['payment_lens_price']);
        $stmt->bindParam(':payment_jobbing_fee', $data['payment_jobbing_fee']);
        $stmt->bindParam(':payment_pf', $data['payment_pf']);
        $stmt->bindParam(':payment_total_amount', $data['payment_total_amount']);
        $stmt->bindParam(':payment_deposit', $data['payment_deposit']);
        $stmt->bindParam(':payment_balance', $data['payment_balance']);
        $stmt->bindParam(':payment_status', $data['payment_status']);
        $stmt->bindParam(':payment_type', $data['payment_type']);
        $stmt->bindParam(':pat_id', $data['pat_id']);
        $stmt->bindParam(':app_id', $data['app_id']);
        $stmt->bindParam(':item_id', $data['item_id']);
        $stmt->bindParam(':acc_id', $data['acc_id']);
    
        return $stmt->execute();
    }
    
    public function updatePayment($data) {
        $query = "UPDATE payment SET
            payment_status = :payment_status,
            payment_type = :payment_type,
            payment_balance = :payment_balance
            WHERE payment_id = :payment_id";
    
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':payment_id', $data['payment_id']);
        $stmt->bindParam(':payment_status', $data['payment_status']);
        $stmt->bindParam(':payment_type', $data['payment_type']);
        $stmt->bindParam(':payment_balance', $data['payment_balance']);
    
        return $stmt->execute();
    }
    
    public function deletePayment($paymentId) {
        $query = "DELETE FROM payment WHERE payment_id = :payment_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':payment_id', $paymentId);
        return $stmt->execute();
    }
    
    public function getPayments($filter = 'all', $startDate = null, $endDate = null, $sort = 'date_desc') {
        $sql = "SELECT p.*, 
                pt.pat_fname, pt.pat_lname, 
                i.item_name, i.item_price,
                a.app_date,
                acc.acc_fname, acc.acc_lname
                FROM payment p
                JOIN patient pt ON p.pat_id = pt.pat_id
                JOIN item i ON p.item_id = i.item_id
                JOIN appointment a ON p.app_id = a.app_id
                JOIN account acc ON p.acc_id = acc.acc_id
                WHERE 1=1";
        
        // Apply date filter
        if ($filter === 'week') {
            $sql .= " AND p.payment_timestamp >= CURRENT_DATE - INTERVAL '7 days'";
        } elseif ($filter === 'month') {
            $sql .= " AND p.payment_timestamp >= CURRENT_DATE - INTERVAL '1 month'";
        } elseif ($filter === 'year') {
            $sql .= " AND p.payment_timestamp >= CURRENT_DATE - INTERVAL '1 year'";
        }
        
        // Apply custom date range
        if ($startDate && $endDate) {
            $sql .= " AND DATE(p.payment_timestamp) BETWEEN :start_date AND :end_date";
        }
        
        // Apply sorting
        switch ($sort) {
            case 'date_asc': $sql .= " ORDER BY p.payment_timestamp ASC"; break;
            case 'amount_asc': $sql .= " ORDER BY p.payment_total_amount ASC"; break;
            case 'amount_desc': $sql .= " ORDER BY p.payment_total_amount DESC"; break;
            case 'patient_asc': $sql .= " ORDER BY pt.pat_lname ASC"; break;
            case 'patient_desc': $sql .= " ORDER BY pt.pat_lname DESC"; break;
            default: $sql .= " ORDER BY p.payment_timestamp DESC"; break;
        }
    
        try {
            $stmt = $this->conn->prepare($sql);
            
            if ($startDate && $endDate) {
                $stmt->bindParam(':start_date', $startDate);
                $stmt->bindParam(':end_date', $endDate);
            }
            
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return [];
        }
    }
    
    public function getPatients() {
        $stmt = $this->conn->query("SELECT pat_id, pat_fname, pat_lname FROM patient ORDER BY pat_lname ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getAppointments() {
        $stmt = $this->conn->query("
            SELECT a.app_id, p.pat_fname, p.pat_lname, a.app_date 
            FROM appointment a
            JOIN patient p ON a.pat_id = p.pat_id
            WHERE a.app_status = 'Completed'
            ORDER BY a.app_date DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getAvailableItems() {
        $stmt = $this->conn->query("
            SELECT item_id, item_name, item_price 
            FROM item 
            ORDER BY item_name ASC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function exportPayments($format, $filter, $startDate, $endDate, $sort) {
        $payments = $this->getPayments($filter, $startDate, $endDate, $sort);
        
        if ($format === 'csv') {
            return $this->generateCSV($payments);
        } elseif ($format === 'pdf') {
            return $this->generatePDF($payments);
        }
    }

    public function getPaymentById($paymentId) {
        $sql = "SELECT * FROM payment WHERE payment_id = :payment_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':payment_id', $paymentId);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    private function generateCSV($payments) {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="payments_export_' . date('Y-m-d') . '.csv"');
        
        $output = fopen('php://output', 'w');
        
        // Header row
        fputcsv($output, [
            'Payment ID', 'Date', 'Patient', 'Item', 'Frame Price', 'Lens Price',
            'Jobbing Fee', 'PF', 'Total Amount', 'Deposit', 'Balance', 'Status',
            'Payment Type', 'Processed By', 'Appointment Date'
        ]);
        
        // Data rows
        foreach ($payments as $payment) {
            fputcsv($output, [
                $payment['payment_id'],
                $payment['payment_timestamp'],
                $payment['pat_fname'] . ' ' . $payment['pat_lname'],
                $payment['item_name'],
                $payment['payment_frame_price'],
                $payment['payment_lens_price'],
                $payment['payment_jobbing_fee'],
                $payment['payment_pf'],
                $payment['payment_total_amount'],
                $payment['payment_deposit'],
                $payment['payment_balance'],
                $payment['payment_status'],
                $payment['payment_type'],
                $payment['acc_fname'] . ' ' . $payment['acc_lname'],
                $payment['app_date']
            ]);
        }
        
        fclose($output);
        exit;
    }
    
    private function generatePDF($payments) {
        require_once('tcpdf/tcpdf.php');
        
        $pdf = new TCPDF();
        $pdf->AddPage();
        $pdf->SetFont('helvetica', '', 8);
        
        // Header
        $pdf->Cell(0, 10, 'Payment Report - ' . date('Y-m-d'), 0, 1, 'C');
        
        // Table header
        $header = ['ID', 'Patient', 'Item', 'Total', 'Deposit', 'Balance', 'Status', 'Type'];
        $pdf->SetFillColor(200, 220, 255);
        
        foreach ($header as $col) {
            $pdf->Cell(24, 7, $col, 1, 0, 'C', 1);
        }
        $pdf->Ln();
        
        // Table data
        foreach ($payments as $payment) {
            $pdf->Cell(24, 6, $payment['payment_id'], 1);
            $pdf->Cell(24, 6, substr($payment['pat_fname'] . ' ' . $payment['pat_lname'], 0, 15), 1);
            $pdf->Cell(24, 6, substr($payment['item_name'], 0, 10), 1);
            $pdf->Cell(24, 6, $payment['payment_total_amount'], 1);
            $pdf->Cell(24, 6, $payment['payment_deposit'], 1);
            $pdf->Cell(24, 6, $payment['payment_balance'], 1);
            $pdf->Cell(24, 6, $payment['payment_status'], 1);
            $pdf->Cell(24, 6, $payment['payment_type'], 1);
            $pdf->Ln();
        }
        
        $pdf->Output('payments_export_' . date('Y-m-d') . '.pdf', 'D');
        exit;
    }
}
?>