<?php
require_once __DIR__ . '/../DBmodel/connection.php';

class Payment {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function createPayment($data) {
        $sql = "INSERT INTO PAYMENT (
            PAYMENT_FRAME_PRICE, PAYMENT_LENS_PRICE, PAYMENT_JOBBING_FEE, PAYMENT_PF, 
            PAYMENT_TOTAL_AMOUNT, PAYMENT_DEPOSIT, PAYMENT_BALANCE, 
            PAYMENT_STATUS, PAYMENT_TYPE, PAT_ID, APP_ID, ITEM_ID, ACC_ID
        ) VALUES (:frame_price, :lens_price, :jobbing_price, :pf_price, 
                 :total_amount, :deposit, :balance, 
                 :payment_status, :payment_method, :pat_id, :app_id, :item_id, :acc_id)";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':frame_price' => $data['frame_price'],
            ':lens_price' => $data['lens_price'],
            ':jobbing_price' => $data['jobbing_price'],
            ':pf_price' => $data['pf_price'],
            ':total_amount' => $data['total_amount'],
            ':deposit' => $data['deposit'],
            ':balance' => $data['balance'],
            ':payment_status' => $data['payment_status'],
            ':payment_method' => $data['payment_method'],
            ':pat_id' => $data['pat_id'],
            ':app_id' => $data['app_id'],
            ':item_id' => $data['item_id'],
            ':acc_id' => $data['acc_id']
        ]);

        return $this->conn->lastInsertId();
    }

    public function createOrderItem($data) {
        $sql = "INSERT INTO ORDER_ITEM (
            ORDER_OD, ORDER_OD_SPH, ORDER_OD_CYL, ORDER_OD_AXIS, ORDER_OD_PRISM, ORDER_OD_ADD,
            ORDER_OS, ORDER_OS_SPH, ORDER_OS_CYL, ORDER_OS_AXIS, ORDER_OS_PRISM, ORDER_OS_ADD,
            ORDER_PD, ORDER_MONO_OD, ORDER_MONO_OS, ORDER_PUPIL_SEG_HT,
            ORDER_FRAME_TYPE, ORDER_LENS_TYPE, ORDER_SPECIAL_INSTRUC, ORDER_DUE_DATE, PAYMENT_ID
        ) VALUES (
            :od, :od_sph, :od_cyl, :od_axis, :od_prism, :od_add,
            :os, :os_sph, :os_cyl, :os_axis, :os_prism, :os_add,
            :pd, :mono_od, :mono_os, :pupil_seg_ht,
            :frame_type, :lens_type, :special_instructions, :due_date, :payment_id
        )";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':od' => $data['od'],
            ':od_sph' => $data['od_sph'],
            ':od_cyl' => $data['od_cyl'],
            ':od_axis' => $data['od_axis'],
            ':od_prism' => $data['od_prism'],
            ':od_add' => $data['od_add'],
            ':os' => $data['os'],
            ':os_sph' => $data['os_sph'],
            ':os_cyl' => $data['os_cyl'],
            ':os_axis' => $data['os_axis'],
            ':os_prism' => $data['os_prism'],
            ':os_add' => $data['os_add'],
            ':pd' => $data['pd'],
            ':mono_od' => $data['mono_od'],
            ':mono_os' => $data['mono_os'],
            ':pupil_seg_ht' => $data['pupil_seg_ht'],
            ':frame_type' => $data['frame_type'],
            ':lens_type' => $data['lens_type'],
            ':special_instructions' => $data['special_instructions'],
            ':due_date' => $data['due_date'],
            ':payment_id' => $data['payment_id']
        ]);

        return true;
    }

    public function updateAppointmentStatus($appointment_id, $status = 'Completed') {
        $sql = "UPDATE APPOINTMENT SET APP_STATUS = :status WHERE APP_ID = :appointment_id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':status' => $status,
            ':appointment_id' => $appointment_id
        ]);
    }

    public function getOrderAndPayment() {
        $sql = "SELECT 
                    PAYMENT.PAYMENT_ID,
                    PAYMENT.PAYMENT_TOTAL_AMOUNT,
                    PAYMENT.PAYMENT_DEPOSIT,
                    PAYMENT.PAYMENT_BALANCE,
                    PAYMENT.PAYMENT_STATUS,
                    PAYMENT.PAYMENT_TYPE,
                    PAYMENT.PAYMENT_TIMESTAMP,
                    PAYMENT.ITEM_ID,
                    PAYMENT.APP_ID,
                    ORDER_ITEM.*,
                    PATIENT.PAT_FNAME,
                    PATIENT.PAT_INITIAL,
                    PATIENT.PAT_LNAME,
                    PATIENT.PAT_PHONE_NUMBER,
                    PATIENT.PAT_EMAIL,
                    PATIENT.PAT_ID
                FROM PAYMENT
                JOIN PATIENT ON PAYMENT.PAT_ID = PATIENT.PAT_ID
                JOIN ORDER_ITEM ON PAYMENT.PAYMENT_ID = ORDER_ITEM.PAYMENT_ID
                WHERE ORDER_ITEM.ORDER_ITEM_STATUS = 'Unclaimed'
                ORDER BY PAYMENT.PAYMENT_TIMESTAMP DESC";
    
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function updateOrderStatus($order_id, $status = 'Received') {
        $sql = "UPDATE ORDER_ITEM SET ORDER_STATUS = :status WHERE ORDER_ID = :order_id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':status' => $status,
            ':order_id' => $order_id
        ]);
    }
    
    public function getPaymentInfo($payment_id) {
        $query = "SELECT payment_balance, payment_deposit FROM payment WHERE payment_id = :payment_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':payment_id', $payment_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updatePaymentRecord($payment_id, $new_deposit, $new_balance, $new_status, $order_id, $new_order_status) {
        try {
            // Start transaction
            $this->conn->beginTransaction();
            
            // Update payment record
            $update_payment = "UPDATE PAYMENT 
                             SET PAYMENT_DEPOSIT = :new_deposit, 
                                 PAYMENT_BALANCE = :new_balance, 
                                 PAYMENT_STATUS = :new_status 
                             WHERE PAYMENT_ID = :payment_id";
            
            $stmt_payment = $this->conn->prepare($update_payment);
            $stmt_payment->bindParam(':new_deposit', $new_deposit, PDO::PARAM_STR);
            $stmt_payment->bindParam(':new_balance', $new_balance, PDO::PARAM_STR);
            $stmt_payment->bindParam(':new_status', $new_status, PDO::PARAM_STR);
            $stmt_payment->bindParam(':payment_id', $payment_id, PDO::PARAM_INT);
            $stmt_payment->execute();
            
            // Update order status
            $update_order = "UPDATE ORDER_ITEM 
                            SET ORDER_ITEM_STATUS = :new_order_status
                            WHERE ORDER_ID = :order_id";
            
            $stmt_order = $this->conn->prepare($update_order);
            $stmt_order->bindParam(':order_id', $order_id, PDO::PARAM_INT);
            $stmt_order->bindParam(':new_order_status', $new_order_status, PDO::PARAM_STR);
            $stmt_order->execute();
            
            // Commit transaction
            $this->conn->commit();
            return true;
            
        } catch (PDOException $e) {
            // Rollback on error
            $this->conn->rollBack();
            error_log("Error updating payment record: " . $e->getMessage());
            return false;
        }
    }
    
}