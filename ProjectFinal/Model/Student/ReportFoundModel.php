<?php

class ReportFoundModel {
    private $user = [
        "userName" => "Tonmoy",
        "userRole" => "Student",
        "notificationCount" => 0
    ];

    public function getUserInfo() {
        return $this->user;
    }

    public function cleanInput($data) {
        return stripslashes(trim($data));
    }

    public function validateFoundReport($postData) {
        $itemName = isset($postData['item_name']) ? $this->cleanInput($postData['item_name']) : "";
        $category = isset($postData['catagory']) ? $this->cleanInput($postData['catagory']) : "";
        $desc = isset($postData['description']) ? $this->cleanInput($postData['description']) : "";
        $location = isset($postData['found_location']) ? $this->cleanInput($postData['found_location']) : "";
        $custody = isset($postData['custody_status']) ? $this->cleanInput($postData['custody_status']) : "";
        $date = isset($postData['date']) ? $this->cleanInput($postData['date']) : "";
        $time = isset($postData['Time']) ? $this->cleanInput($postData['Time']) : "";

        if (strlen($itemName) < 3) {
            return ["status" => false, "message" => "Item name must be at least 3 characters long."];
        }
        if ($category === "") {
            return ["status" => false, "message" => "Please select an item category."];
        }
        if (strlen($desc) < 3) {
            return ["status" => false, "message" => "Please provide a brief description of distinct features."];
        }
        if ($location === "") {
            return ["status" => false, "message" => "Please select where you found the item."];
        }
        if ($custody === "") {
            return ["status" => false, "message" => "Please select the current custody location."];
        }
        if ($date === "" || $time === "") {
            return ["status" => false, "message" => "Please enter both the found date and approximate time."];
        }

        return [
            "status" => true,
            "message" => "Found property report logged successfully! Reference ID: FND-2026-021."
        ];
    }
}

?>