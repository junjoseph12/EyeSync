<?php
require_once __DIR__ . '/../DBmodel/connection.php';
require_once __DIR__ . '/../controller/AccountController.php';

class AccountProcessor {
    private $accountController;

    public function __construct() {
        $this->accountController = new AccountController();  
    }

    public function handleRequest() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['fname'])) {
                $this->createAccount();
            } elseif (isset($_POST['update_account'])) {
                $this->updateAccount();
            } elseif (isset($_POST['delete_account'])) {
                $this->deactivateAccount();
            }
            elseif (isset($_POST['toggle_status'])) {
                $this->toggleAccountStatus();
            }
        }
    }

    private function createAccount() {
        try {
            $data = [
                'acc_fname' => $_POST['fname'],
                'acc_initial' => $_POST['initial'] ?? '',
                'acc_lname' => $_POST['lname'],
                'acc_email' => $_POST['email'],
                'acc_phone_num' => $_POST['phone_num'],
                'acc_role' => $_POST['role'],
                'acc_username' => $_POST['username'],
                'acc_password' => $_POST['password'],
                'confirm_password' => $_POST['confirm_password']
            ];
            
            if ($this->accountController->createAccount($data)) {
                $_SESSION['swal'] = [
                    'title' => 'Success!',
                    'text' => 'Account created successfully',
                    'icon' => 'success'
                ];
            } else {
                throw new Exception('Failed to create account');
            }
        } catch (Exception $e) {
            $_SESSION['swal'] = [
                'title' => 'Error!',
                'text' => 'Error creating account: ' . $e->getMessage(),
                'icon' => 'error'
            ];
        }
        header("Location: admin-accounts.php");
        exit;
    }

    private function updateAccount() {
        try {
            $data = [
                'acc_id' => $_POST['edit_id'],
                'acc_fname' => $_POST['edit_fname'],
                'acc_initial' => $_POST['edit_initial'] ?? '',
                'acc_lname' => $_POST['edit_lname'],
                'acc_email' => $_POST['edit_email'],
                'acc_phone_num' => $_POST['edit_phone_num'],
                'acc_role' => $_POST['edit_role'],
                'acc_username' => !empty($_POST['edit_username']) ? $_POST['edit_username'] : $_POST['current_username'],
                'acc_password' => $_POST['edit_password'] ?? null,
                'confirm_password' => $_POST['edit_confirm_password'] ?? null
            ];
            
            // Validate passwords if provided
            if (!empty($data['acc_password'])) {
                if ($data['acc_password'] !== $data['confirm_password']) {
                    throw new Exception('Passwords do not match');
                }
                if (strlen($data['acc_password']) < 5) {
                    throw new Exception('Password must be at least 5 characters');
                }
            }
            
            if ($this->accountController->updateAccount($data)) {
                $_SESSION['swal'] = [
                    'title' => 'Success!',
                    'text' => 'Account updated successfully',
                    'icon' => 'success'
                ];
            } else {
                throw new Exception('Failed to update account');
            }
        } catch (Exception $e) {
            $_SESSION['swal'] = [
                'title' => 'Error!',
                'text' => 'Error updating account: ' . $e->getMessage(),
                'icon' => 'error'
            ];
        }
        
        header("Location: admin-accounts.php");
        exit;
    }

    private function deactivateAccount() {
        try {
            $accId = $_POST['delete_id'];
            if ($this->accountController->deactivateAccount($accId)) {
                $_SESSION['swal'] = [
                    'title' => 'Success!',
                    'text' => 'Account deactivated successfully',
                    'icon' => 'success'
                ];
            } else {
                throw new Exception('Failed to deactivate account');
            }
        } catch (Exception $e) {
            $_SESSION['swal'] = [
                'title' => 'Error!',
                'text' => 'Error deactivating account: ' . $e->getMessage(),
                'icon' => 'error'
            ];
        }
        header("Location: admin-accounts.php");
        exit;
    }

    private function toggleAccountStatus() {
        try {
            $accountId = $_POST['account_id'];
            $currentStatus = $_POST['current_status'];
            
            if ($this->accountController->toggleAccountStatus($accountId, $currentStatus)) {
                $newStatus = ($currentStatus == 'Active') ? 'deactivated' : 'activated';
                $_SESSION['swal'] = [
                    'title' => 'Success!',
                    'text' => "Account $newStatus successfully",
                    'icon' => 'success'
                ];
            } else {
                throw new Exception('Failed to update account status');
            }
        } catch (Exception $e) {
            $_SESSION['swal'] = [
                'title' => 'Error!',
                'text' => 'Error updating account status: ' . $e->getMessage(),
                'icon' => 'error'
            ];
        }
        header("Location: admin-accounts.php");
        exit;
    }

    public function getAccounts($search = '', $sort = '') {
        return $this->accountController->getAccounts($search, $sort);
    }
    
    public function getAccountById($accId) {
        return $this->accountController->getAccountById($accId);
    }

    public function getLogHistory($accId = null) {
        return $this->accountController->getLogHistory($accId);
    }
    
    public function recordLogin($accId) {
        return $this->accountController->recordLogin($accId);
    }
    
    public function recordLogout($logId) {
        return $this->accountController->recordLogout($logId);
    }
}
?>