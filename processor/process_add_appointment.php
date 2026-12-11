<?php
session_start();
include '../DBmodel/connection.php';
require_once '../controller/AppointmentController.php';

date_default_timezone_set('Asia/Manila');

$redirectPath = '';
if (isset($_SESSION['role'])) {
    $role = $_SESSION['role'];
    if ($role === 'Admin') {
        $redirectPath = '../view/admin/patients.php';
    } elseif ($role === 'Staff') {
        $redirectPath = '../view/staff/patients.php';
    }
}

if (empty($redirectPath)) {
    $redirectPath = '../index.php';
}

// Then when processing the form
$appointment_datetime = date('Y-m-d H:i'); 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $appointment = new Appointment();

    $success = $appointment->updatePatientAndAddAppointment(
        $_POST['pat_id'],
        $_POST['pat_phone'],
        $_POST['pat_email'],
        $_POST['pat_address'],
        $_POST['pat_occupation']
    );

    if ($success) {
        echo "<script>
                sessionStorage.setItem('alert', JSON.stringify({
                    status: 'success',
                    title: 'Success',
                    message: 'Appointment Added successfully!'
                }));
                window.location.href = '$redirectPath';
               </script>";
        exit();
    } else {
        echo "<script>
                sessionStorage.setItem('alert', JSON.stringify({
                    status: 'error',
                    title: 'Error',
                    message: '". addslashes($e->getMessage()) ."'
                }));
                window.location.href = '$redirectPath';
            </script>";
        exit();
    }
}
?>