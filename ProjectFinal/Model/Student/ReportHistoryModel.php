<?php

class ReportHistoryModel {
    private $user = [
        "userName" => "Tonmoy",
        "userRole" => "Student",
        "notificationCount" => 1
    ];

    private $reports = [
        [
            "reportId" => "RPT-2026-014",
            "type" => "Lost",
            "itemName" => "Casio FX-991EX ClassWiz",
            "category" => "Electronics",
            "location" => "Building D, Room 204",
            "date" => "27 Oct 2026",
            "status" => "Active"
        ],
        [
            "reportId" => "RPT-2026-011",
            "type" => "Lost",
            "itemName" => "Navy Blue Backpack",
            "category" => "Bags & Wallets",
            "location" => "Main Cafeteria",
            "date" => "26 Oct 2026",
            "status" => "Active"
        ],
        [
            "reportId" => "RPT-2026-008",
            "type" => "Found",
            "itemName" => "AIUB Student ID Card",
            "category" => "Documents & IDs",
            "location" => "Library 3rd Floor",
            "date" => "24 Oct 2026",
            "status" => "In Custody"
        ],
        [
            "reportId" => "RPT-2026-003",
            "type" => "Lost",
            "itemName" => "Algorithms Study Notebook",
            "category" => "Books & Stationery",
            "location" => "Building D, Room 101",
            "date" => "18 Oct 2026",
            "status" => "Resolved"
        ]
    ];

    private $claims = [
        [
            "claimId" => "CLM-1001",
            "itemId" => "#ITM-2026-101",
            "itemName" => "Casio FX-991EX ClassWiz",
            "visitSlot" => "Morning (09:00 AM - 12:00 PM)",
            "submittedDate" => "28 Oct 2026",
            "status" => "Pending Verification"
        ],
        [
            "claimId" => "CLM-0987",
            "itemId" => "#ITM-2026-074",
            "itemName" => "Black Steel Water Flask",
            "visitSlot" => "Afternoon (01:00 PM - 03:30 PM)",
            "submittedDate" => "15 Oct 2026",
            "status" => "Approved"
        ]
    ];

    public function getUserInfo() {
        return $this->user;
    }

    public function getReportsHistory() {
        return $this->reports;
    }

    public function getClaimsHistory() {
        return $this->claims;
    }

    public function cleanParam($value) {
        return stripslashes(trim($value));
    }
}

?>