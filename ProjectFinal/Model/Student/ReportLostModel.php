<?php

function getLostReporterUser() {
    return [
        "userName" => "Tonmoy",
        "userRole" => "Student",
        "notificationCount" => 0
    ];
}

function cleanLostInput($data) {
    return stripslashes(trim($data));
}

function validateLostPropertyReport($postData) {
    $itemName = isset($postData['item_name']) ? cleanLostInput($postData['item_name']) : "";
    $category = isset($postData['catagory']) ? cleanLostInput($postData['catagory']) : "";
    $desc = isset($postData['description']) ? cleanLostInput($postData['description']) : "";
    $location = isset($postData['lost_location']) ? cleanLostInput($postData['lost_location']) : "";
    $date = isset($postData['date']) ? cleanLostInput($postData['date']) : "";
    $time = isset($postData['Time']) ? cleanLostInput($postData['Time']) : "";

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

?>