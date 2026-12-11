<?php
session_start(); 
if (!isset($_SESSION['user_id'])) {
    die('User is not logged in.');
}

$user_id = $_SESSION['user_id'];

include('../DBmodel/connection.php');
require_once '../controller/paymentController.php';
require_once '../controller/ItemController.php';

$database = new Database();
$payment = new Payment();
$itemController = new Item();

$conn = $database->connect();

if ($conn === null) {
    die("Connection failed.");
}
    
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['action']) && $_POST['action'] === 'update_order_status') {
        if (!isset($_POST['order_id']) || !is_numeric($_POST['order_id'])) {
            echo json_encode(['success' => false, 'message' => 'Invalid or missing order_id.']);
            exit;
        }
    
        $orderId = (int) $_POST['order_id'];
    
        try {
            $result = $payment->updateOrderStatus($orderId);
            
            if ($result) {
                echo "<script>
                        sessionStorage.setItem('alert', JSON.stringify({
                            status: 'success',
                            title: 'Success',
                            message: 'Order Status successfully Updated!'
                        }));
                        window.location.href = '../view/admin/sales.php';
                    </script>";
                    exit();
            } else {
                $_SESSION['message'] = 'Order Status Failed to Updated';
                $_SESSION['message_type'] = 'Failed';
            }
            header('Location: ../view/admin/sales.php');
            exit();
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    } elseif (isset($_POST['action']) && $_POST['action'] === 'submit_payment') {
        function nullIfEmpty($value) {
            return isset($value) && trim($value) !== '' ? $value : null;
        }
    
        try {
            if ($_POST['frame_type'] !== 'other') {
                $item_id = $itemController->getItemID($_POST['frame_type']);
                if ($item_id !== null) {
                    $itemController->decrementItemQuantity($item_id);
                }
            }
            
            $payment_id = $payment->createPayment([
                'frame_price' => nullIfEmpty($_POST['framePrice']),
                'lens_price' => nullIfEmpty($_POST['lensPrice']),
                'jobbing_price' => nullIfEmpty($_POST['jobbingPrice']),
                'pf_price' => nullIfEmpty($_POST['pfPrice']),
                'total_amount' => nullIfEmpty($_POST['totalPrice']),
                'deposit' => nullIfEmpty($_POST['depositPrice']),
                'balance' => nullIfEmpty($_POST['totalBalance']),
                'payment_method' => nullIfEmpty($_POST['payment_method']),
                'payment_status' => ($_POST['totalBalance'] == 0) ? 'Fully' : 'Partially',
                'pat_id' => nullIfEmpty($_POST['patient_id']),
                'app_id' => nullIfEmpty($_POST['appointment_id']),
                'item_id' => $item_id,
                'acc_id' => $user_id
            ]);
    
            $payment->createOrderItem([
                'od' => nullIfEmpty($_POST['modalOD']),
                'od_sph' => nullIfEmpty($_POST['modalSphereOD']),
                'od_cyl' => nullIfEmpty($_POST['modalCylinderOD']),
                'od_axis' => nullIfEmpty($_POST['modalAxisOD']),
                'od_prism' => nullIfEmpty($_POST['modalPrismOD']),
                'od_add' => nullIfEmpty($_POST['modalAddOD']),
                'os' => nullIfEmpty($_POST['modalOS']),
                'os_sph' => nullIfEmpty($_POST['modalSphereOS']),
                'os_cyl' => nullIfEmpty($_POST['modalCylinderOS']),
                'os_axis' => nullIfEmpty($_POST['modalAxisOS']),
                'os_prism' => nullIfEmpty($_POST['modalPrismOS']),
                'os_add' => nullIfEmpty($_POST['modalAddOS']),
                'pd' => nullIfEmpty($_POST['pd']),
                'mono_od' => nullIfEmpty($_POST['mono_od']),
                'mono_os' => nullIfEmpty($_POST['mono_os']),
                'pupil_seg_ht' => nullIfEmpty($_POST['pupil_seg_ht']),
                'frame_type' => nullIfEmpty($_POST['frame_type']),
                'lens_type' => nullIfEmpty($_POST['lensType']),
                'special_instructions' => nullIfEmpty($_POST['special_instructions']),
                'due_date' => nullIfEmpty($_POST['due_date']),
                'payment_id' => $payment_id
            ]);
    
            if (isset($_POST['complete'])) {
                $payment->updateAppointmentStatus($_POST['appointment_id'], 'Completed');
            }
            
            echo "<script>
                sessionStorage.setItem('alert', JSON.stringify({
                    status: 'success',
                    title: 'Success',
                    message: 'Payment successfull!'
                }));
                window.location.href = '../view/admin/ready_to_pay.php';
            </script>";
            exit();
    
        } catch (Exception $e) {
            http_response_code(500);
            $_SESSION['error'] = "Error saving payment data: " . $e->getMessage();
            header('Location: ../view/admin/ready_to_pay.php');
            exit();
        }
    } elseif (isset($_POST['action']) && $_POST['action'] === 'update_bill') {

        $payment_id = $_POST['payment_id'];
        $order_id = $_POST['order_id'];
        $amount_received = floatval($_POST['amount_received']);
    
        $payment_info  = $payment->getPaymentInfo($payment_id);
        
        if ($payment_info) {
            $current_balance = floatval($payment_info['payment_balance']);
            $current_deposit = floatval($payment_info['payment_deposit']);

            // Step 2: Compute new values
            $new_deposit = $current_deposit + $amount_received;
            $new_balance = max(0, $current_balance - $amount_received);
            $new_status = ($new_balance <= 0) ? 'Fully' : 'Partially';
            $new_order_status = 'Claimed';

            // Step 3: Update payment record
            $success = $payment->updatePaymentRecord($payment_id, $new_deposit, $new_balance, $new_status, $order_id, $new_order_status);

            if ($success) {
                echo "<script>
                    sessionStorage.setItem('alert', JSON.stringify({
                        status: 'success',
                        title: 'Success',
                        message: 'Payment Update successfully!'
                    }));
                    window.location.href = '../view/admin/sales.php';
                </script>";
                exit();
            } else {
                $_SESSION['message'] = 'Payment Failed to Update';
                $_SESSION['message_type'] = 'Failed';
            }
        } else {
            echo "❌ Payment record not found.";
        }

        header('Location: ../view/admin/sales.php');
        exit();
    }
}
?>