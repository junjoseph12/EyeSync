<?php
 if (session_status() === PHP_SESSION_NONE) {
      session_start();
  }
require_once '../controller/AppointmentController.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $appointmentController = new Appointment();
    $role = $_SESSION['role'];
    try {
        if (isset($_POST['complete'])) {
            $appointmentId = $_POST['appointment_id'];
            $result = $appointmentController->updateAppointmentStatus($appointmentId, 'Approved');

            if ($result) {
                if ($role === 'Admin') {
                    echo "<script>
                        sessionStorage.setItem('alert', JSON.stringify({
                            status: 'success',
                            title: 'Success',
                            message: 'Appointment approved successfully!'
                        }));
                        window.location.href = '../view/admin/appointments.php';
                    </script>";
                } else {
                    echo "<script>
                        sessionStorage.setItem('alert', JSON.stringify({
                            status: 'success',
                            title: 'Success',
                            message: 'Appointment approved successfully!'
                        }));
                        window.location.href = '../view/staff/appointments.php';
                    </script>";
                }
                exit();
            } else {
                throw new Exception("Failed to approve appointment.");
            }
        } elseif (isset($_POST['cancel'])) {
            $appointmentId = $_POST['appointment_id'];
            $result = $appointmentController->updateAppointmentStatus($appointmentId, 'Cancelled');

            if ($result) {
                if ($role === 'Admin') {
                    echo "<script>
                        sessionStorage.setItem('alert', JSON.stringify({
                            status: 'success',
                            title: 'Success',
                            message: 'Appointment cancelled successfully!'
                        }));
                        window.location.href = '../view/admin/appointments.php';
                    </script>";
                } else {
                    echo "<script>
                        sessionStorage.setItem('alert', JSON.stringify({
                            status: 'success',
                            title: 'Success',
                            message: 'Appointment cancelled successfully!'
                        }));
                        window.location.href = '../view/staff/appointments.php';
                    </script>";
                }
                exit();
            } else {
                throw new Exception("Failed to cancel appointment.");
            }
        }
    } catch (Exception $e) {
        if ($role === 'Admin') {
            echo "<script>
                sessionStorage.setItem('alert', JSON.stringify({
                    status: 'error',
                    title: 'Error',
                    message: '". addslashes($e->getMessage()) ."'
                }));
                window.location.href = '../view/admin/appointments.php';
            </script>";
        } else {
            echo "<script>
                sessionStorage.setItem('alert', JSON.stringify({
                    status: 'error',
                    title: 'Error',
                    message: '". addslashes($e->getMessage()) ."'
                }));
                window.location.href = '../view/staff/appointments.php';
            </script>";
        }
        exit();
    }
} else {
    echo "<script>
        sessionStorage.setItem('alert', JSON.stringify({
            status: 'error',
            title: 'Error',
            message: 'Invalid request method.'
        }));
        window.location.href = '../view/admin/approval.php';
    </script>";
    exit();
}
