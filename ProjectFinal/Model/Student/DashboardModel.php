<?php

class DashboardModel {
    private $dashboardData = [
        "userName" => "Tonmoy",
        "userRole" => "Student",
        "notificationCount" => 1,
        "stats" => [
            "activeLost" => "05",
            "foundItems" => "04",
            "pendingClaims" => "01",
            "itemsRecovered" => "00"
        ],
        "announcement" => [
            "title" => "Security Office Central Locker Handover Routine",
            "meta" => "Published: 28 October 2026 | Source: Security Office Administration",
            "body" => "All items recovered from Building D and the University Cafeteria during the midterm examination week will be archived at the Central Security Vault by 5:00 PM every Thursday. Please ensure your claims are submitted online with matching ID verification before visiting the desk."
        ],
        "notification" => [
            "id" => 101,
            "title" => "System Match Alert: Scientific Calculator (Casio fx-991EX)",
            "date" => "Logged: 2 Nov 2026",
            "note" => "Note: \"A found item reported in Room D-204 matches your lost listing criteria.\""
        ]
    ];

    private $foundCatalog = [
        [
            "id" => 101,
            "title" => "Casio FX-991EX ClassWiz",
            "category" => "Electronics",
            "location" => "Building D, Room 204",
            "date" => "27 Oct 2026",
            "description" => "Black scientific calculator with solar panel and silver buttons. Left on study bench."
        ],
        [
            "id" => 103,
            "title" => "AIUB Student ID Card",
            "category" => "Documents & IDs",
            "location" => "Library 3rd Floor",
            "date" => "28 Oct 2026",
            "description" => "Deposited at the central reception desk. Verified student photo on badge."
        ],
        [
            "id" => 104,
            "title" => "HP 65W Blue-Pin Charger",
            "category" => "Electronics",
            "location" => "Annex 2 Lab Room",
            "date" => "25 Oct 2026",
            "description" => "Genuine HP laptop adapter with standard 3-pin power cord attached."
        ],
        [
            "id" => 106,
            "title" => "Algorithms Study Notebook",
            "category" => "Books & Stationery",
            "location" => "Building D, Room 101",
            "date" => "29 Oct 2026",
            "description" => "Hardcover spiral notepad with handwriting notes on Trees & Graphs."
        ]
    ];

    public function getDashboardData($lastSearchQuery = "") {
        $data = $this->dashboardData;
        $data['lastSearchQuery'] = $lastSearchQuery;
        $data['searchMatchAlert'] = $this->findFoundMatchForQuery($lastSearchQuery);

        if ($data['searchMatchAlert'] !== null) {
            $data['notificationCount'] = 2;
        }

        return $data;
    }

    public function findFoundMatchForQuery($lastSearchQuery) {
        $q = strtolower(trim($lastSearchQuery));
        if ($q === "") {
            return null;
        }

        $keywords = array_filter(explode(" ", $q));
        foreach ($this->foundCatalog as $item) {
            $haystack = strtolower($item['title'] . " " . $item['description'] . " " . $item['category']);
            foreach ($keywords as $word) {
                if (strlen($word) >= 2 && strpos($haystack, $word) !== false) {
                    return $item;
                }
            }
        }

        return null;
    }

    public function validateSearchQuery($rawQuery) {
        return trim($rawQuery);
    }
}

?>