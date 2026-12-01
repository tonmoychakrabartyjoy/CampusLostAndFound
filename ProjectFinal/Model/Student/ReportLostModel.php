<?php

class ReportLostModel {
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

    public function validateLostReport($postData) {
        $itemName = isset($postData['item_name']) ? $this->cleanInput($postData['item_name']) : "";
        $category = isset($postData['catagory']) ? $this->cleanInput($postData['catagory']) : "";
        $desc = isset($postData['description']) ? $this->cleanInput($postData['description']) : "";
        $location = isset($postData['lost_location']) ? $this->cleanInput($postData['lost_location']) : "";
        $date = isset($postData['date']) ? $this->cleanInput($postData['date']) : "";
        $time = isset($postData['Time']) ? $this->cleanInput($postData['Time']) : "";

        if (strlen($itemName) < 3) {
            return ["status" => false, "message" => "Item name must be at least 3 characters long."];
        }
        if ($category === "") {
            return ["status" => false, "message" => "Please select an item category."];
        }
        if (strlen($desc) < 3) {
            return ["status" => false, "message" => "Please write distinct identifying marks for your item."];
        }
        if ($location === "") {
            return ["status" => false, "message" => "Please select the last seen campus location."];
        }
        if ($date === "" || $time === "") {
            return ["status" => false, "message" => "Please enter both the loss date and approximate time."];
        }

        return [
            "status" => true,
            "message" => "Lost property report submitted! Reference ID: RPT-2026-019."
        ];
    }
}

?>