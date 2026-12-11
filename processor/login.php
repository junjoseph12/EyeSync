<?php
require_once __DIR__ . '/../controller/Auth.php';
require_once __DIR__ . '/../processor/AccountProcessor.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $auth = new Auth();
    $accountProcessor = new AccountProcessor();
    
    $username = $_POST['username'];
    $password = $_POST['password'];

    $user = $auth->login($username, $password);
    
    if ($user === 'Inactive') {
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            echo json_encode(['success' => false, 'error' => 'Account is inactive. Please contact administrator.']);
            exit;
        } else {
            header("Location: ../LandingPage.php?error=Account is inactive. Please contact administrator.");
            exit;
        }
    } elseif ($user) {
        $_SESSION['user'] = $user;
        $_SESSION['user_id'] = $user['acc_id'];
        $_SESSION['username'] = $user['acc_username'];
        $_SESSION['firstname'] = $user['acc_fname'];
        $_SESSION['role'] = $user['acc_role'];
        
        // Record login
        $logId = $accountProcessor->recordLogin($user['acc_id']);
        $_SESSION['log_id'] = $logId;
        
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            echo json_encode(['success' => true, 'redirect' => ($user['acc_role'] === 'Admin' ? 'view/admin/dashboard.php' : 'view/staff/dashboard.php')]);
            exit;
        } else {
            // Redirect based on role
            if ($user['acc_role'] === 'Admin') {
                header('Location: view/admin/dashboard.php');
            } else {
                header('Location: view/staff/dashboard.php');
            }
            exit;
        }
    } else {
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            echo json_encode(['success' => false, 'error' => 'Invalid username or password']);
            exit;
        } else {
            header("Location: ../LandingPage.php?error=Invalid username or password");
            exit;
        }
    }
}
?>