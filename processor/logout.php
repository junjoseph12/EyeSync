<?php
require_once __DIR__ . '/../processor/AccountProcessor.php';

session_start();

if (isset($_SESSION['log_id'])) {
    $accountProcessor = new AccountProcessor();
    $accountProcessor->recordLogout($_SESSION['log_id']);
}

session_unset();
session_destroy();

header("Location: ../LandingPage.php");
exit;
?>