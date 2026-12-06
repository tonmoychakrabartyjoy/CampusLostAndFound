<?php

class PasswordResetModel {
    private $users = [
        [
            "email" => "24-57838-2@student.aiub.edu",
            "name" => "Tonmoy Chakrabarty Joy",
            "role" => "student"
        ],
        [
            "email" => "nazmul@aiub.edu",
            "name" => "Dr. Nazmul Amin",
            "role" => "staff"
        ],
        [
            "email" => "tariqul.security@aiub.edu",
            "name" => "Md. Tariqul Islam",
            "role" => "security"
        ],
        [
            "email" => "rahman.admin@aiub.edu",
            "name" => "Dr. Rahman",
            "role" => "admin"
        ]
    ];

    private $demoToken = "AIUB-2026";

    public function cleanInput($data) {
        return stripslashes(trim($data));
    }

    public function emailExists($email) {
        $cleanEmail = strtolower($this->cleanInput($email));
        for ($i = 0; $i < count($this->users); $i++) {
            if (strtolower($this->users[$i]['email']) === $cleanEmail) {
                return true;
            }
        }
        return false;
    }

    public function validateTokenRequest($postData) {
        $email = isset($postData['email']) ? $this->cleanInput($postData['email']) : "";

        if ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [
                "status" => false,
                "message" => "Please enter a valid institutional email address."
            ];
        }

        if (!$this->emailExists($email)) {
            return [
                "status" => false,
                "message" => "No account found with that institutional email address."
            ];
        }

        return [
            "status" => true,
            "message" => "If an institutional account exists for " . $email . ", a security reset token has been sent to that email."
        ];
    }

    public function validatePasswordReset($postData) {
        $email       = isset($postData['email']) ? $this->cleanInput($postData['email']) : "";
        $token       = isset($postData['security_token']) ? $this->cleanInput($postData['security_token']) : "";
        $newPass     = isset($postData['new_password']) ? $postData['new_password'] : "";
        $confirmPass = isset($postData['confirm_new_password']) ? $postData['confirm_new_password'] : "";

        if ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [
                "status" => false,
                "message" => "Please enter a valid institutional email address."
            ];
        }

        if (!$this->emailExists($email)) {
            return [
                "status" => false,
                "message" => "Institutional email is not registered in the system."
            ];
        }

        if ($token === "") {
            return [
                "status" => false,
                "message" => "Security token is required."
            ];
        }

        if ($token !== $this->demoToken) {
            return [
                "status" => false,
                "message" => "Invalid or expired security token. (Use demo token: " . $this->demoToken . ")"
            ];
        }

        if (strlen($newPass) < 6) {
            return [
                "status" => false,
                "message" => "New password must be at least 6 characters long."
            ];
        }

        if ($newPass !== $confirmPass) {
            return [
                "status" => false,
                "message" => "New password and confirm password do not match."
            ];
        }

        return [
            "status" => true,
            "message" => "Password reset successfully! You can now log in with your new password."
        ];
    }
}

?>