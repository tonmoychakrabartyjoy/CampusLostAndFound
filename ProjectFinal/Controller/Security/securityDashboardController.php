<?php

session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'security') {
    header('Location: /CampusLostAndFound/ProjectFinal/Controller/Login/loginController.php');
    exit();
}

if (!isset($_SESSION['security_csrf'])) {
    $_SESSION['security_csrf'] = bin2hex(random_bytes(32));
}

require_once __DIR__ . '/../../Model/Security/SecurityModel.php';

$securityModelObj = new SecurityModel();
$officerId = (int)$_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['security_csrf'], (string)$_POST['csrf_token'])) {
        $_SESSION['security_message'] = 'Invalid form request. Please try again.';
    } else {
        $action = isset($_POST['action']) ? (string)$_POST['action'] : '';

        try {
            if ($action === 'save_review') {
                $reportId = trim((string)($_POST['report_id'] ?? ''));
                $note = trim((string)($_POST['review_note'] ?? ''));

                if ($reportId === '') {
                    $_SESSION['security_message'] = 'Please enter a report ID.';
                } else if ($securityModelObj->saveReportReview($reportId, $note, $officerId)) {
                    $_SESSION['security_message'] = 'Review note saved successfully.';
                } else {
                    $_SESSION['security_message'] = 'Report ID was not found.';
                }
            } else if ($action === 'accept_report') {
                $reportId = trim((string)($_POST['report_id'] ?? ''));
                if ($securityModelObj->updateReportStatus($reportId, 'Approved', $officerId)) {
                    $_SESSION['security_message'] = 'Report approved successfully.';
                } else {
                    $_SESSION['security_message'] = 'Report could not be approved.';
                }
            } else if ($action === 'dismiss_report') {
                $reportId = trim((string)($_POST['report_id'] ?? ''));
                if ($securityModelObj->updateReportStatus($reportId, 'Rejected', $officerId)) {
                    $_SESSION['security_message'] = 'Report rejected successfully.';
                } else {
                    $_SESSION['security_message'] = 'Report could not be rejected.';
                }
            } else if ($action === 'update_claim_row' || $action === 'claim_review') {
                $claimId = trim((string)($_POST['claim_id'] ?? ''));
                $status = $action === 'update_claim_row'
                    ? (string)($_POST['decision'] ?? '')
                    : (string)($_POST['claim_status'] ?? '');
                $note = $action === 'update_claim_row'
                    ? ''
                    : trim((string)($_POST['claim_note'] ?? ''));

                if ($claimId === '' || !in_array($status, ['Approved', 'Rejected', 'Need Proof'], true)) {
                    $_SESSION['security_message'] = 'Please enter a claim ID and select a valid decision.';
                } else if ($securityModelObj->updateClaimStatus($claimId, $status, $note, $officerId)) {
                    $_SESSION['security_message'] = 'Claim status updated to ' . $status . '.';
                } else {
                    $_SESSION['security_message'] = 'Claim could not be updated. Check the claim ID.';
                }
            } else if ($action === 'dismiss_claim') {
                $claimId = trim((string)($_POST['claim_id'] ?? ''));
                if ($securityModelObj->updateClaimStatus($claimId, 'Rejected', 'Claim dismissed by Security Officer.', $officerId)) {
                    $_SESSION['security_message'] = 'Claim rejected successfully.';
                } else {
                    $_SESSION['security_message'] = 'Claim could not be rejected.';
                }
            }
        } catch (PDOException $e) {
            $_SESSION['security_message'] = 'A database error occurred while processing the request.';
        }
    }

    header('Location: securityDashboardController.php');
    exit();
}

$reports = $securityModelObj->getReports();
$claims = $securityModelObj->getClaims();
$csrfToken = $_SESSION['security_csrf'];

$message = '';
if (isset($_SESSION['security_message'])) {
    $message = $_SESSION['security_message'];
    unset($_SESSION['security_message']);
}

require_once __DIR__ . '/../../View/Security/security_dashboard.php';

?>
