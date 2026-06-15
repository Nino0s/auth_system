<?php

class User {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Create a new user account alongside a profile record atomically
     */
    public function create($username, $password) {
        if (!$this->pdo instanceof PDO) {
            throw new Exception("Database connection layer initialization mismatch.");
        }

        $this->pdo->beginTransaction();

        try {
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

            $stmt = $this->pdo->prepare("INSERT INTO users (username, password) VALUES (:username, :password)");
            $stmt->execute([
                'username' => $username,
                'password' => $hashedPassword
            ]);

            $userId = $this->pdo->lastInsertId();

            $stmtProfile = $this->pdo->prepare("INSERT INTO user_profiles (user_id, full_name, bio) VALUES (:user_id, '', '')");
            $stmtProfile->execute([
                'user_id' => $userId
            ]);

            $this->pdo->commit();
            return true;

        } catch (Exception $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Authenticate credential records
     */
    public function authenticate($username, $password) {
        // Updated to explicitly select is_2fa_enabled for the AuthController gatekeeper
        $stmt = $this->pdo->prepare("SELECT id, username, password, role, is_2fa_enabled FROM users WHERE username = :username");
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    /**
     * Fetch a user record by ID
     */
    public function getById($userId) {
        $stmt = $this->pdo->prepare("SELECT id, username, role, is_2fa_enabled FROM users WHERE id = :id");
        $stmt->execute(['id' => $userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Retrieve profile records for a specific account layer
     */
    public function getProfile($userId) {
        $stmt = $this->pdo->prepare("SELECT full_name, bio FROM user_profiles WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $userId]);
        $profile = $stmt->fetch(PDO::FETCH_ASSOC);

        return $profile ? $profile : ['full_name' => '', 'bio' => ''];
    }

    /**
     * Update or initialize profile information structures safely
     */
    public function updateProfile($userId, $fullName, $bio) {
        $stmtCheck = $this->pdo->prepare("SELECT 1 FROM user_profiles WHERE user_id = :user_id");
        $stmtCheck->execute(['user_id' => $userId]);

        if ($stmtCheck->fetch()) {
            $stmt = $this->pdo->prepare("UPDATE user_profiles SET full_name = :full_name, bio = :bio WHERE user_id = :user_id");
        } else {
            $stmt = $this->pdo->prepare("INSERT INTO user_profiles (user_id, full_name, bio) VALUES (:user_id, :full_name, :bio)");
        }

        return $stmt->execute([
            'user_id'   => $userId,
            'full_name' => $fullName,
            'bio'       => $bio
        ]);
    }

    /**
     * Enable 2FA for a specific user after successful secret verification
     */
    public function enable2FA($userId, $secret) {
        $stmt = $this->pdo->prepare("UPDATE users SET totp_secret = :secret, is_2fa_enabled = 1 WHERE id = :id");
        return $stmt->execute([
            'secret' => $secret,
            'id'     => $userId
        ]);
    }

    /**
     * Disable 2FA for a user
     */
    public function disable2FA($userId) {
        $stmt = $this->pdo->prepare("UPDATE users SET totp_secret = NULL, is_2fa_enabled = 0 WHERE id = :id");
        return $stmt->execute(['id' => $userId]);
    }

    /**
     * Retrieve the secret key for a specific user to validate TOTP codes
     */
    public function getTOTPSecret($userId) {
        $stmt = $this->pdo->prepare("SELECT totp_secret FROM users WHERE id = :id");
        $stmt->execute(['id' => $userId]);
        return $stmt->fetchColumn();
    }

    /**
     * Retrieve all registered platform users for administration overview
     */
    public function getAllUsers() {
        $stmt = $this->pdo->prepare("SELECT id, username, role, created_at FROM users ORDER BY id DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Dynamically change an ecosystem account's access privileges 
     */
    public function updateRole($userId, $newRole) {
        if (!in_array($newRole, ['user', 'admin'])) {
            return false;
        }
        $stmt = $this->pdo->prepare("UPDATE users SET role = :role WHERE id = :id");
        return $stmt->execute([
            'role' => $newRole,
            'id'   => $userId
        ]);
    }

    /**
     * Atomically purge a user credentials record and their profile space completely
     */
    public function deleteUser($userId) {
        if (!$this->pdo instanceof PDO) {
            throw new Exception("Database connection layer initialization mismatch.");
        }

        $this->pdo->beginTransaction();

        try {
            $stmtProfile = $this->pdo->prepare("DELETE FROM user_profiles WHERE user_id = :user_id");
            $stmtProfile->execute(['user_id' => $userId]);

            $stmtUser = $this->pdo->prepare("DELETE FROM users WHERE id = :id");
            $stmtUser->execute(['id' => $userId]);

            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            return false;
        }
    }

    /**
     * Pull database analytics counters for administrative visualization spaces
     */
    public function getSystemStats() {
        $stats = [
            'total_users'  => 0,
            'total_admins' => 0,
            'total_logs'   => 0
        ];

        try {
            $stats['total_users'] = $this->pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
            $stats['total_admins'] = $this->pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();
            $stats['total_logs'] = $this->pdo->query("SELECT COUNT(*) FROM login_logs")->fetchColumn();
        } catch (Exception $e) {}

        return $stats;
    }
}