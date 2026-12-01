<?php

class ItemsBrowseModel {
    private $user = [
        "userName" => "Tonmoy",
        "userRole" => "Student",
        "notificationCount" => 0
    ];

    private $items = [
        [
            "id" => 101,
            "status" => "Found",
            "badgeClass" => "badge-found",
            "cardLabel" => "Calculator",
            "title" => "Casio FX-991EX ClassWiz",
            "category" => "Electronics",
            "categoryKey" => "electronics",
            "location" => "Building D, Room 204",
            "locationKey" => "building-d",
            "date" => "27 Oct 2026",
            "description" => "Black scientific calculator with solar panel and silver buttons. Left on study bench."
        ],
        [
            "id" => 102,
            "status" => "Lost",
            "badgeClass" => "badge-lost",
            "cardLabel" => "Backpack",
            "title" => "Navy Blue Backpack",
            "category" => "Bags & Wallets",
            "categoryKey" => "accessories",
            "location" => "Main Cafeteria",
            "locationKey" => "cafeteria",
            "date" => "26 Oct 2026",
            "description" => "Contains midterm lecture notes, water bottle, and student notebooks."
        ],
        [
            "id" => 103,
            "status" => "Found",
            "badgeClass" => "badge-found",
            "cardLabel" => "Student ID Card",
            "title" => "AIUB Student ID Card",
            "category" => "Documents & IDs",
            "categoryKey" => "documents",
            "location" => "Library 3rd Floor",
            "locationKey" => "central-library",
            "date" => "28 Oct 2026",
            "description" => "Deposited at the central reception desk. Verified student photo on badge."
        ],
        [
            "id" => 104,
            "status" => "Found",
            "badgeClass" => "badge-found",
            "cardLabel" => "HP 65W Blue-Pin Charger",
            "title" => "HP 65W Blue-Pin Charger",
            "category" => "Electronics",
            "categoryKey" => "electronics",
            "location" => "Annex 2 Lab Room",
            "locationKey" => "annex",
            "date" => "25 Oct 2026",
            "description" => "Genuine HP laptop adapter with standard 3-pin power cord attached."
        ],
        [
            "id" => 105,
            "status" => "Lost",
            "badgeClass" => "badge-lost",
            "cardLabel" => "Motorbike Key with Red Tag",
            "title" => "Motorbike Key with Red Tag",
            "category" => "Keys & Small Items",
            "categoryKey" => "keys",
            "location" => "Basement Parking",
            "locationKey" => "basement",
            "date" => "28 Oct 2026",
            "description" => "Single bike ignition key with red nylon strap and silver tag."
        ],
        [
            "id" => 106,
            "status" => "Found",
            "badgeClass" => "badge-found",
            "cardLabel" => "Algorithms Study Notebook",
            "title" => "Algorithms Study Notebook",
            "category" => "Books & Stationery",
            "categoryKey" => "stationery",
            "location" => "Building D, Room 101",
            "locationKey" => "building-d",
            "date" => "29 Oct 2026",
            "description" => "Hardcover spiral notepad with handwriting notes on Trees & Graphs."
        ]
    ];

    public function getUserInfo() {
        return $this->user;
    }

    public function getAllItems() {
        return $this->items;
    }

    public function cleanFilterParam($value) {
        return stripslashes(trim($value));
    }
}

?>