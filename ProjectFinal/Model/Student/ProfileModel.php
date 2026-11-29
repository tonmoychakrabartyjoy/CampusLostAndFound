<?php

function getStudentProfileData() {
    return [
        "headerName" => "Tonmoy",
        "headerRole" => "Student",
        "notificationCount" => 1,
        "initials" => "TC",
        "fullName" => "Tonmoy Chakrabarty Joy",
        "studentId" => "24-57838-2",
        "department" => "Computer Science & Engineering (CSE)",
        "email" => "24-57838-2@student.aiub.edu",
        "phone" => "+880 1712345678",
        "status" => "Active (Good Standing)",
        "emailAlerts" => true
    ];
}

function cleanProfileInput($data) {
    return stripslashes(trim($data));
}

function validateProfileUpdate($postData) {$fullName = isset($postData['full_name']) ? cleanProfileInput($postData['full_name']) : "";
    $dept = isset($postData['department']) ? cleanProfileInput($postData['department']) : "";
    $phone = isset($postData['phone_number']) ? cleanProfileInput($postData['phone_number']) : "";
    $cleanPhone = str_replace([" ", "-"], "", $phone);

    if (strlen($fullName) < 3) {
        return ["status" => false, "message" => "Full name must be at least 3 characters long."];
    }
    if ($dept === "") {
        return ["status" => false, "message" => "Please select a department."];
    }
    if (!preg_match("/^(?:\+8801|01)[3-9]\d{8}$/", $cleanPhone)) {
        return ["status" => false, "message" => "Enter a valid Bangladesh phone number (e.g., +880 17XXXXXXXX)."];
    }

    return ["status" => true, "message" => "Profile information updated successfully."];
}

function validatePasswordUpdate($postData) {$current = isset($postData['current_password']) ?$postData['current_password'] : "";
    $newPass = isset($postData['new_password']) ?$postData['new_password'] : "";
    $confirm = isset($postData['confirm_password']) ?$postData['confirm_password'] : "";

    if ($current === "") {
        return ["status" => false, "message" => "Please enter your current password."];
    }
    if (strlen($newPass) < 6) {
        return ["status" => false, "message" => "New password must be at least 6 characters long."];
    }
    if ($newPass !==$confirm) {
        return ["status" => false, "message" => "New password and confirm password do not match."];
    }

    return ["status" => true, "message" => "Password updated successfully."];
}

?>