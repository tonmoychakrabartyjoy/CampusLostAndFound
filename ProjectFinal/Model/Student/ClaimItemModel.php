<?php

class ClaimItemModel {
    private $claimant = [
        "headerName" => "Tonmoy",
        "headerRole" => "Student",
        "notificationCount" => 0,
        "fullName" => "Tonmoy Chakrabarty Joy",
        "studentId" => "24-57838-2"
    ];

    private $items = [
        [
            "id" => 101,
            "code" => "#ITM-2026-101",
            "title" => "Casio FX-991EX ClassWiz",
            "category" => "Electronics",
            "location" => "Building D, Room 204",
            "date" => "27 Oct 2026",
            "custody" => "Central Security Desk (Ground Floor)"
        ],
        [
            "id" => 103,
            "code" => "#ITM-2026-103",
            "title" => "AIUB Student ID Card",
            "category" => "Documents & IDs",
            "location" => "Library 3rd Floor",
            "date" => "28 Oct 2026",
            "custody" => "Central Security Desk (Ground Floor)"
        ],
        [
            "id" => 104,
            "code" => "#ITM-2026-104",
            "title" => "HP 65W Blue-Pin Charger",
            "category" => "Electronics",
            "location" => "Annex 2 Lab Room",
            "date" => "25 Oct 2026",
            "custody" => "Central Security Desk (Ground Floor)"
        ],
        [
            "id" => 106,
            "code" => "#ITM-2026-106",
            "title" => "Algorithms Study Notebook",
            "category" => "Books & Stationery",
            "location" => "Building D, Room 101",
            "date" => "29 Oct 2026",
            "custody" => "Central Security Desk (Ground Floor)"
        ]
    ];

    public function getClaimantInfo() {
        return $this->claimant;
    }

    public function getItemById($itemId) {
        for ($i = 0; $i < count($this->items); $i++) {
            if ($this->items[$i]['id'] == $itemId) {
                return $this->items[$i];
            }
        }
        return $this->items[0];
    }

    public function cleanInput($data) {
        return stripslashes(trim($data));
    }

    public function validateClaimSubmission($postData) {
        $phone = isset($postData['contact_phone']) ? $this->cleanInput($postData['contact_phone']) : "";
        $desc = isset($postData['ownership_proof_desc']) ? $this->cleanInput($postData['ownership_proof_desc']) : "";
        $slot = isset($postData['collection_time']) ? $this->cleanInput($postData['collection_time']) : "";
        $agreed = isset($postData['verify_declaration']);

        $cleanPhone = str_replace([" ", "-"], "", $phone);

        if ($cleanPhone === "" || !preg_match("/^(?:\+8801|01)[3-9]\d{8}$/", $cleanPhone)) {
            return ["status" => false, "message" => "Enter a valid Bangladesh phone number (e.g., +880 17XXXXXXXX or 017XXXXXXXX)."];
        }

        if (strlen($desc) < 10) {
            return ["status" => false, "message" => "Please provide at least 10 characters of specific identifying details."];
        }

        if ($slot === "") {
            return ["status" => false, "message" => "Please select a preferred verification visit time slot."];
        }

        if (!$agreed) {
            return ["status" => false, "message" => "You must tick the ownership declaration checkbox before submitting."];
        }

        return [
            "status" => true,
            "message" => "Claim submitted successfully! Reference ID: CLM-1001. Bring your AIUB ID card during your selected slot."
        ];
    }
}

?>