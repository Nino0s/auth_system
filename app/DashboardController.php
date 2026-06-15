<?php

class DashboardController {
    
    public function checkAccess() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // If no user session exists, boot them out to the login page
        if (!isset($_SESSION['user_id'])) {
            header("Location: login.php");
            exit;
        }
    }
}