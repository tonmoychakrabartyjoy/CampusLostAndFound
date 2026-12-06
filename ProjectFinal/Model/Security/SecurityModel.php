<?php
class SecurityModel
{
    public function __construct()
    {
        if (!isset($_SESSION['security_reports'])) {
            $_SESSION['security_reports'] = [];
        }

        if (!isset($_SESSION['security_claims'])) {
            $_SESSION['security_claims'] = [];
        }

        if (!isset($_SESSION['security_inventory'])) {
            $_SESSION['security_inventory'] = [];
        }

        if (!isset($_SESSION['security_activity'])) {
            $_SESSION['security_activity'] = [];
        }

        if (!isset($_SESSION['security_profile'])) {
            $_SESSION['security_profile'] = [
                "full_name" => "Md. Tariqul Islam",
                "officer_id" => "SEC-2026-04",
                "email" => "tariqul.security@aiub.edu",
                "department" => "Campus Security & Safety",
                "phone" => "+880 1711-000000",
                "picture_name" => "Choose a profile picture"
            ];
        }
    }

    function getReports()
    {
        return $_SESSION['security_reports'];
    }

    function getClaims()
    {
        return $_SESSION['security_claims'];
    }

    function getInventory()
    {
        return $_SESSION['security_inventory'];
    }

    function getActivityLog()
    {
        return $_SESSION['security_activity'];
    }

    function getProfile()
    {
        return $_SESSION['security_profile'];
    }

    function updateReportStatus($reportId, $status)
    {
        for ($i = 0; $i < count($_SESSION['security_reports']); $i++) {
            if ($_SESSION['security_reports'][$i]['report_id'] === $reportId) {
                $_SESSION['security_reports'][$i]['status'] = $status;
            }
        }
    }

    function saveReportReview($reportId, $note)
    {
        for ($i = 0; $i < count($_SESSION['security_reports']); $i++) {
            if ($_SESSION['security_reports'][$i]['report_id'] === $reportId) {
                $_SESSION['security_reports'][$i]['review_note'] = $note;
            }
        }
    }

    function updateClaimStatus($claimId, $status, $note = "")
    {
        for ($i = 0; $i < count($_SESSION['security_claims']); $i++) {
            if ($_SESSION['security_claims'][$i]['claim_id'] === $claimId) {
                $_SESSION['security_claims'][$i]['status'] = $status;
                $_SESSION['security_claims'][$i]['note'] = $note;
            }
        }
    }

    function findInventoryItem($itemId)
    {
        for ($i = 0; $i < count($_SESSION['security_inventory']); $i++) {
            if (strtolower($_SESSION['security_inventory'][$i]['item_id']) === strtolower($itemId)) {
                return $i;
            }
        }

        return -1;
    }

    function assignLocker($index, $lockerId, $note)
    {
        $_SESSION['security_inventory'][$index]['locker_id'] = $lockerId;
        $_SESSION['security_inventory'][$index]['storage_status'] = "In Storage";
        $_SESSION['security_inventory'][$index]['last_updated'] = date("Y-m-d");

        $this->addActivity(
            $_SESSION['security_inventory'][$index]['item_id'],
            "Locker assigned / relocated",
            "Locker: " . $lockerId . ". " . $note
        );
    }

    function recordHandover($index, $recipient, $recipientId, $handoverDate, $signatureName, $verificationReference, $note)
    {
        $_SESSION['security_inventory'][$index]['storage_status'] = "Handed Over";
        $_SESSION['security_inventory'][$index]['locker_id'] = "-";

        $this->addActivity(
            $_SESSION['security_inventory'][$index]['item_id'],
            "Item handed over",
            "Recipient: " . $recipient . " (" . $recipientId . "), date: " . $handoverDate . ", signature: " . $signatureName
        );
    }

    function disposeItem($index, $reason, $details)
    {
        $_SESSION['security_inventory'][$index]['storage_status'] = "Disposed";
        $_SESSION['security_inventory'][$index]['locker_id'] = "-";

        $this->addActivity(
            $_SESSION['security_inventory'][$index]['item_id'],
            "Item disposed",
            $reason . ". " . $details
        );
    }

    function addActivity($itemId, $activity, $details)
    {
        $recordId = "LOG-" . (count($_SESSION['security_activity']) + 1);
        $today = date("Y-m-d");

        $newActivity = [
            "record_id" => $recordId,
            "item_id" => $itemId,
            "activity" => $activity,
            "details" => $details,
            "date" => $today,
            "recorded_by" => "Security Officer"
        ];

        $_SESSION['security_activity'][] = $newActivity;
    }

    function updateProfile($fullName, $officerId, $email, $department, $phone, $pictureName)
    {
        $_SESSION['security_profile']['full_name'] = $fullName;
        $_SESSION['security_profile']['officer_id'] = $officerId;
        $_SESSION['security_profile']['email'] = $email;
        $_SESSION['security_profile']['department'] = $department;
        $_SESSION['security_profile']['phone'] = $phone;

        if ($pictureName !== "") {
            $_SESSION['security_profile']['picture_name'] = "Selected picture: " . $pictureName;
        }
    }
}
