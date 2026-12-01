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

    public function getDashboardData() {
        return $this->dashboardData;
    }

    public function validateSearchQuery($rawQuery) {
        return trim($rawQuery);
    }
}

?>