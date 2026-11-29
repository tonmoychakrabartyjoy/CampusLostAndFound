<?php

function getFoundReporterUser() {
    return [
        "userName" => "Tonmoy",
        "userRole" => "Student",
        "notificationCount" => 0
    ];
}

function cleanFoundInput($data) {
    return stripslashes(trim($data));
}

function validateFoundPropertyReport($postData) {
    $itemName = isset($postData['item_name']) ? cleanFoundInput($postData['item_name']) : "";
    $category = isset($postData['catagory']) ? cleanFoundInput($postData['catagory']) : "";
    $desc = isset($postData['description']) ? cleanFoundInput($postData['description']) : "";
    $location = isset($postData['found_location']) ? cleanFoundInput($postData['found_location']) : "";
    $custody = isset($postData['custody_status']) ? cleanFoundInput($postData['custody_status']) : "";
    $date = isset($postData['date']) ? cleanFoundInput($postData['date']) : "";
    $time = isset($postData['Time']) ? cleanFoundInput($postData['Time']) : "";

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

?>