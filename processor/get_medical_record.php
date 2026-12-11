<?php
require_once __DIR__ . '/../DBmodel/connection.php';
require_once '../controller/PatientsController.php';

if (isset($_POST['pat_id']) && isset($_POST['app_id'])) {
    $database = new Database();
    $db = $database->connect();

    $record = new Patients();
    $data = $record->getMedicalRecordWithRelatedData($_POST['pat_id'], $_POST['app_id']);

    echo json_encode($data);
} else {
    echo json_encode(['error' => 'Missing parameters']);
}
?>
