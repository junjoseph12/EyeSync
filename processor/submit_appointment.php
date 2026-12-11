<?php
session_start();
require_once '../controller/AppointmentController.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $appointment = new Appointment();

    try {
        if ($appointment->hasExistingAppointmentByName(
            $_POST['first_name'],
            $_POST['middle_initial'],
            $_POST['last_name'],
            $_POST['dob']
        )) {
            $_SESSION['swal'] = [
                'icon' => 'error',
                'title' => 'Appointment Exists',
                'text' => 'You already have an existing appointment.',
                'footer' => 'Please wait for your current appointment to be processed.'
            ];
            
            header("Location: ../appointment.php");
            exit();
        }

        // If no duplicate, proceed with creating a new appointment
        $pat_id = $appointment->addPatient($_POST);
        $appointment->addAppointment($pat_id, $_POST['app_date_time'], $_POST['remarks'] ?? 'Eye Exam');
        
        $_SESSION['swal'] = [
            'icon' => 'success',
            'title' => 'Appointment Submitted!',
            'text' => 'Your appointment has been successfully scheduled.',
            'footer' => 'We will contact you soon to confirm your appointment.'
        ];

        header("Location: ../appointment.php");
        exit();
    } catch (Exception $e) {
        $_SESSION['swal'] = [
            'icon' => 'error',
            'title' => 'Submission Failed',
            'text' => 'Something went wrong: ' . $e->getMessage(),
            'footer' => 'Please try again or contact our clinic directly.'
        ];
        
        header("Location: ../appointment.php");
        exit();
    }
}
?>