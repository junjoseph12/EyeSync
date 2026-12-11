<?php
require_once __DIR__ . '/../DBmodel/connection.php';
require_once(__DIR__ . '/../controller/BillingController.php');

header('Content-Type: application/json');

if (!isset($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'Payment ID not provided']);
    exit;
}

$paymentId = $_GET['id'];
$billingController = new BillingController();

try {
    $payment = $billingController->getPaymentById($paymentId);
    if ($payment) {
        echo json_encode(['success' => true, 'payment' => $payment]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Payment not found']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}