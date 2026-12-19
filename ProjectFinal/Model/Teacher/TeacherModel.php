<?php
class TeacherModel
{
    function getPriorityReports()
    {
        return [
            ["id" => "PR-101", "item" => "Laptop (Lab 3)", "department" => "CS", "priority" => "High", "status" => "Open", "flagged" => true],
            ["id" => "PR-102", "item" => "Oscilloscope Probe Set", "department" => "EEE", "priority" => "Medium", "status" => "Open", "flagged" => false],
            ["id" => "PR-103", "item" => "Faculty ID Card", "department" => "BBA", "priority" => "Low", "status" => "Resolved", "flagged" => false]
        ];
    }

    function getFastTrackClaims()
    {
        return [
            ["id" => "FC-201", "asset" => "Projector Remote (Room 204)", "claimant" => "Dr. Rahman", "status" => "Pending"],
            ["id" => "FC-202", "asset" => "Lab Laptop (Tag AIUB-4471)", "claimant" => "Ms. Sultana", "status" => "Approved"]
        ];
    }

    function getDepartmentalNotices()
    {
        return [
            ["id" => "N-1", "title" => "Unclaimed items cleanup", "text" => "Items unclaimed for 30 days will be sent to the Security Desk.", "date" => "2026-11-10"]
        ];
    }

    function getActivityLogs()
    {
        return [
            ["id" => "LOG-1", "date" => "2026-11-12", "department" => "CS", "item" => "Laptop (Lab 3)", "resolution" => "Returned to owner", "remark" => "Verified with faculty ID and serial number.", "status" => "Final"],
            ["id" => "LOG-2", "date" => "2026-11-15", "department" => "EEE", "item" => "Oscilloscope Probe Set", "resolution" => "Transferred to security", "remark" => "Owner not found. Moved to Building D desk.", "status" => "Final"],
            ["id" => "LOG-3", "date" => "2026-11-17", "department" => "BBA", "item" => "Faculty ID Card", "resolution" => "Unclaimed - held", "remark" => "Draft: waiting for owner reply.", "status" => "Draft"],
            ["id" => "LOG-4", "date" => "2026-11-18", "department" => "CS", "item" => "Projector Remote", "resolution" => "Claim rejected", "remark" => "Draft: claimant could not describe the item.", "status" => "Draft"]
        ];
    }

    function getItems()
    {
        return [
            [
                "type" => "found",
                "category" => "electronics",
                "location" => "building-d",
                "badge" => "Found",
                "title" => "Casio FX-991EX ClassWiz",
                "category_text" => "Electronics",
                "location_text" => "Building D, Room 204",
                "date" => "27 Oct 2026",
                "description" => "Black scientific calculator with solar panel and silver buttons. Left on study bench.",
                "link_class" => "",
                "link" => "claim_item.html?id=101",
                "link_text" => "Claim Item"
            ],
            [
                "type" => "lost",
                "category" => "bags",
                "location" => "cafeteria",
                "badge" => "Lost",
                "title" => "Navy Blue Backpack",
                "category_text" => "Bags & Wallets",
                "location_text" => "Main Cafeteria",
                "date" => "26 Oct 2026",
                "description" => "Contains midterm lecture notes, water bottle, and student notebooks.",
                "link_class" => "secondary-link",
                "link" => "../../Controller/Teacher/teacherReportFoundController.php",
                "link_text" => "I Found This"
            ],
            [
                "type" => "found",
                "category" => "documents",
                "location" => "library",
                "badge" => "Found",
                "title" => "AIUB Student ID Card",
                "category_text" => "Documents & IDs",
                "location_text" => "Library 3rd Floor",
                "date" => "28 Oct 2026",
                "description" => "Deposited at the central reception desk. Verified student photo on badge.",
                "link_class" => "",
                "link" => "claim_item.html?id=103",
                "link_text" => "Claim Item"
            ],
            [
                "type" => "found",
                "category" => "electronics",
                "location" => "annex",
                "badge" => "Found",
                "title" => "HP 65W Blue-Pin Charger",
                "category_text" => "Electronics",
                "location_text" => "Annex 2 Lab Room",
                "date" => "25 Oct 2026",
                "description" => "Genuine HP laptop adapter with standard 3-pin power cord attached.",
                "link_class" => "",
                "link" => "claim_item.html?id=104",
                "link_text" => "Claim Item"
            ],
            [
                "type" => "lost",
                "category" => "keys",
                "location" => "basement",
                "badge" => "Lost",
                "title" => "Motorbike Key with Red Tag",
                "category_text" => "Keys & Small Items",
                "location_text" => "Basement Parking",
                "date" => "28 Oct 2026",
                "description" => "Single bike ignition key with red nylon strap and silver tag.",
                "link_class" => "secondary-link",
                "link" => "../../Controller/Teacher/teacherReportFoundController.php",
                "link_text" => "I Found This"
            ],
            [
                "type" => "found",
                "category" => "stationery",
                "location" => "building-d",
                "badge" => "Found",
                "title" => "Algorithms Study Notebook",
                "category_text" => "Books & Stationery",
                "location_text" => "Building D, Room 101",
                "date" => "29 Oct 2026",
                "description" => "Hardcover spiral notepad with handwriting notes on Trees & Graphs.",
                "link_class" => "",
                "link" => "claim_item.html?id=106",
                "link_text" => "Claim Item"
            ]
        ];
    }

    function getProfile()
    {
        return [
            "full_name" => "",
            "student_id" => "",
            "email" => "",
            "role" => "",
            "department" => "",
            "phone" => ""
        ];
    }
}
