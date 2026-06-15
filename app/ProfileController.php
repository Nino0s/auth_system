<?php

class ProfileController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Fetch the current user's profile details
    public function getProfile($userId) {
        $stmt = $this->pdo->prepare("SELECT * FROM user_profiles WHERE user_id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Update the profile records in the database
    public function updateProfile($userId) {
        $message = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fullName = trim($_POST['full_name']);
            $bio      = trim($_POST['bio']);

            // Simple validation: Full name shouldn't be empty if submitted
            if (!empty($fullName)) {
                $stmt = $this->pdo->prepare("UPDATE user_profiles SET full_name = ?, bio = ? WHERE user_id = ?");
                $stmt->execute([$fullName, $bio, $userId]);
                $message = "Profile updated successfully!";
            } else {
                $message = "Full Name is required.";
            }
        }
        return $message;
    }
}