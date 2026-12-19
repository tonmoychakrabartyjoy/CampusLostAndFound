<?php
require_once(__DIR__ . "/../../Middleware/securityAuth.php");
require_once(__DIR__ . "/../../Model/Security/SecurityModel.php");
$securityModelObj = new SecurityModel();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];

    if ($action === "save_review") {
        $reportId = trim($_POST['report_id']);
        $note = $_POST['review_note'];

        if ($reportId === "") {
            $_SESSION['security_message'] = "Please enter a report ID.";
        } else {
            $securityModelObj->saveReportReview($reportId, $note);
            $_SESSION['security_message'] = "Review note saved for this demonstration.";
        }
    } else if ($action === "accept_report") {
        $reportId = $_POST['report_id'];
        $securityModelObj->updateReportStatus($reportId, "Accepted");
        $_SESSION['security_message'] = "Report accepted for further processing.";
    } else if ($action === "dismiss_report") {
        $reportId = $_POST['report_id'];
        $securityModelObj->updateReportStatus($reportId, "Dismissed");
        $_SESSION['security_message'] = "Report dismissed.";
    } else if ($action === "update_claim_row") {
        $claimId = $_POST['claim_id'];
        $decision = $_POST['decision'];

        if ($decision === "") {
            $_SESSION['security_message'] = "Please select a claim decision.";
        } else {
            $securityModelObj->updateClaimStatus($claimId, $decision);
            $_SESSION['security_message'] = "Claim status updated to " . $decision . ".";
        }
    } else if ($action === "dismiss_claim") {
        $claimId = $_POST['claim_id'];
        $securityModelObj->updateClaimStatus($claimId, "Rejected");
        $_SESSION['security_message'] = "Claim dismissed.";
    } else if ($action === "claim_review") {
        $claimId = trim($_POST['claim_id']);
        $status = $_POST['claim_status'];
        $note = $_POST['claim_note'];

        if ($claimId === "" || $status === "" || trim($note) === "") {
            $_SESSION['security_message'] = "Please enter a claim ID, select a status and write an officer note.";
        } else {
            $securityModelObj->updateClaimStatus($claimId, $status, $note);
            $_SESSION['security_message'] = "Claim status updated to " . $status . " for " . $claimId . ".";
        }
    }

    //header("Location: ../controller/securityDashboardController.php");
    header("Location: securityDashboardController.php");
    exit();
}

$reports = $securityModelObj->getReports();
$claims = $securityModelObj->getClaims();

$message = "";
if (isset($_SESSION['security_message'])) {
    $message = $_SESSION['security_message'];
    $_SESSION['security_message'] = "";
}

require_once(__DIR__ . "/../../View/Security/security_dashboard.php");
