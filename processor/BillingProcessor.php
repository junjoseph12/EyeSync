<?php
session_start();
require_once __DIR__ . '/../DBmodel/connection.php';
require_once(__DIR__ . '/../controller/BillingController.php');

class BillingProcessor {
    private $billingController;

    public function __construct() {
        $this->billingController = new BillingController();  
    }

    public function handleRequest() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['add_payment'])) {
                $this->addPayment();
            } elseif (isset($_POST['update_payment'])) {
                $this->editPayment();
            } elseif (isset($_POST['delete_payment'])) {
                $this->deletePayment();
            }
        }
    }

    private function addPayment() {
        try {
            $data = [
                'payment_frame_price' => $_POST['payment_frame_price'],
                'payment_lens_price' => $_POST['payment_lens_price'],
                'payment_jobbing_fee' => $_POST['payment_jobbing_fee'] ?? 0,
                'payment_pf' => $_POST['payment_pf'],
                'payment_total_amount' => $_POST['payment_total_amount'],
                'payment_deposit' => $_POST['payment_deposit'],
                'payment_balance' => $_POST['payment_balance'],
                'payment_status' => $_POST['payment_status'],
                'payment_type' => $_POST['payment_type'],
                'pat_id' => $_POST['pat_id'],
                'app_id' => $_POST['app_id'],
                'item_id' => $_POST['item_id'],
                'acc_id' => $_SESSION['user_id']
            ];
            
            if ($this->billingController->addPayment($data)) {
                $_SESSION['message'] = 'Payment added successfully';
                $_SESSION['message_type'] = 'success';
            } else {
                throw new Exception('Failed to add payment');
            }
        } catch (Exception $e) {
            $_SESSION['message'] = 'Error adding payment: ' . $e->getMessage();
            $_SESSION['message_type'] = 'error';
        }
        header("Location: sales.php");
        exit;
    }

    private function editPayment() {
        try {
            $data = [
                'payment_id' => $_POST['payment_id'],
                'payment_status' => $_POST['payment_status'],
                'payment_type' => $_POST['payment_type'],
                'payment_balance' => $_POST['payment_balance']
            ];
            
            if ($this->billingController->updatePayment($data)) {
                $_SESSION['message'] = 'Payment updated successfully';
                $_SESSION['message_type'] = 'success';
            } else {
                throw new Exception('Failed to update payment');
            }
        } catch (Exception $e) {
            $_SESSION['message'] = 'Error updating payment: ' . $e->getMessage();
            $_SESSION['message_type'] = 'error';
        }
        
        header("Location: sales.php");
        exit;
    }

    private function deletePayment() {
        try {
            $paymentId = $_POST['payment_id'];
            if ($this->billingController->deletePayment($paymentId)) {
                $_SESSION['message'] = 'Payment deleted successfully';
                $_SESSION['message_type'] = 'success';
            } else {
                throw new Exception('Failed to delete payment');
            }
        } catch (Exception $e) {
            $_SESSION['message'] = 'Error deleting payment: ' . $e->getMessage();
            $_SESSION['message_type'] = 'error';
        }
        header("Location: sales.php");
        exit;
    }

    public function getPayments($filter = 'all', $startDate = null, $endDate = null, $sort = 'date_desc') {
        return $this->billingController->getPayments($filter, $startDate, $endDate, $sort);
    }
    
    public function getPatients() {
        return $this->billingController->getPatients();
    }
    
    public function getAppointments() {
        return $this->billingController->getAppointments();
    }
    
    public function getItems() {
        return $this->billingController->getAvailableItems();
    }
}
?>