<?php
require_once __DIR__ . '/../../controller/student/student_auth.php';
if (!isset($reports) || !isset($claims)) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    require_once __DIR__ . '/../../model/student/ReportHistoryModel.php';
    $historyModel  = new ReportHistoryModel();
    $sessionUserId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
    $sessionEmail  = isset($_SESSION['user_email']) ? (string)$_SESSION['user_email'] : null;

    $user           = $historyModel->getUserInfo($sessionUserId, $sessionEmail);
    $reports        = $historyModel->getReportsHistory((int)$user['id']);
    $claims         = $historyModel->getClaimsHistory((int)$user['id']);
    $activeTab      = (isset($_GET['tab']) && $_GET['tab'] === 'claims') ? 'claims' : 'reports';
    $selectedStatus = isset($_GET['status']) ? $historyModel->cleanParam((string)$_GET['status']) : '';
    $reportCount    = count($reports);
    $claimCount     = count($claims);
    $actionMsg      = '';
    $actionMsgColor = '#137333';
}

if (!function_exists('e')) {
    function e($value): string {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('getStatusBadgeClass')) {
    function getStatusBadgeClass(string $status): string {
        switch ($status) {
            case 'Resolved':
                return 'badge_resolved';
            case 'Approved':
                return 'badge_found';
            case 'Rejected':
            case 'Disposed':
                return 'badge_lost';
            default:
                return 'badge_pending';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>My Reports and Claims - Campus Lost and Found</title>
        <link rel="stylesheet" href="../../view/student/assets/report_history.css">
    </head>
    <body>
        <header>
            <div id="header_text">
                <h1>Campus Lost &amp; Found</h1>
                <p>AIUB</p>
            </div>

            <form action="../../controller/student/itemsBrowseController.php" method="get" onsubmit="return validateSearch(event)">
                <label for="search">Search</label>
                <input type="text" id="search" name="q" placeholder="Search lost item, bag, pen .....">
                <button id="submit" type="submit">Submit</button>
            </form>

            <nav id="header_navigation">
                <ul>
                    <li><a href="../../controller/student/dashboardController.php#PCN">Notifications(<?php echo e($user['notificationCount']); ?>)</a></li>
                    <li><a href="../../controller/student/profileController.php"><?php echo e($user['userName']); ?> (<?php echo e($user['userRole']); ?>)</a></li>
                    <li><a href="../../Controller/Login/logoutController.php">Logout</a></li>
                </ul>
            </nav>
        </header>

        <div>
            <aside>
                <nav id="aside_navigation">
                    <h1>Portal Navigation</h1>
                    <ul>
                        <li><a href="../../controller/student/dashboardController.php">Dashboard</a></li>
                        <li><a href="../../controller/student/itemsBrowseController.php">Browse Listing</a></li>
                        <li><a href="../../controller/student/reportLostController.php">Report Lost Property</a></li>
                        <li><a href="../../controller/student/reportFoundController.php">Report Found Property</a></li>
                        <li><a href="../../controller/student/reportHistoryController.php">My Reports and Claims</a></li>
                        <li><a href="../../controller/student/profileController.php">Profile &amp; Settings</a></li>
                    </ul>
                </nav>
                <div id="aside_ex_text">
                    <h4>Campus Security Desk</h4>
                    <p>Location: Ground Floor, Building D <br> Helpline: +880 155******8 </p>
                </div>
            </aside>

            <main id="main_body">
                <div id="main_head">
                    <h1>My Reports &amp; Ownership Claims</h1>
                    <p>Track the verification status of your lost property reports, found item notices, and submitted ownership claims.</p>
                </div>

                <div id="tab_controls" data-initial-tab="<?php echo e($activeTab); ?>">
                    <button type="button" id="tab_reports" class="tab_btn <?php if ($activeTab === 'reports') echo 'active_tab'; ?>" onclick="switchHistoryTab('reports')">My Reported Items (<span id="report_count"><?php echo e($reportCount); ?></span>)</button>
                    <button type="button" id="tab_claims" class="tab_btn <?php if ($activeTab === 'claims') echo 'active_tab'; ?>" onclick="switchHistoryTab('claims')">My Ownership Claims (<span id="claim_count"><?php echo e($claimCount); ?></span>)</button>
                </div>

                <div class="filter_bar">
                    <div class="form_group">
                        <label for="filter_status">Filter by Status:</label>
                        <select id="filter_status" onchange="renderActiveTab()">
                            <option value="" <?php if ($selectedStatus === '') echo 'selected'; ?>>All Statuses</option>
                            <option value="Active" <?php if ($selectedStatus === 'Active') echo 'selected'; ?>>Active / Searching</option>
                            <option value="In Custody" <?php if ($selectedStatus === 'In Custody') echo 'selected'; ?>>In Security Custody</option>
                            <option value="Pending Verification" <?php if ($selectedStatus === 'Pending Verification') echo 'selected'; ?>>Pending Verification</option>
                            <option value="Need Proof" <?php if ($selectedStatus === 'Need Proof') echo 'selected'; ?>>Additional Proof Needed</option>
                            <option value="Approved" <?php if ($selectedStatus === 'Approved') echo 'selected'; ?>>Approved for Collection</option>
                            <option value="Rejected" <?php if ($selectedStatus === 'Rejected') echo 'selected'; ?>>Rejected</option>
                            <option value="Resolved" <?php if ($selectedStatus === 'Resolved') echo 'selected'; ?>>Resolved / Handed Over</option>
                        </select>
                    </div>
                    <p id="action_msg" style="color: <?php echo e($actionMsgColor); ?>; font-weight: bold;"><?php echo e($actionMsg); ?></p>
                </div>

                <div id="history_table_wrapper">
                    <h3 id="table_section_title">
                        <?php echo ($activeTab === 'claims') ? 'Submitted Ownership Verification Claims' : 'Submitted Lost &amp; Found Property Reports'; ?>
                    </h3>

                    <div id="dynamic_table_container">
                        <!-- REPORTS TABLE (Database Driven) -->
                        <div id="reports_panel" style="<?php echo ($activeTab === 'reports') ? '' : 'display: none;'; ?>">
                            <?php if ($reportCount === 0): ?>
                                <p class="empty_history_msg" style="color: #64748b; padding: 12px 0;">You have not submitted any lost or found property reports yet.</p>
                            <?php else: ?>
                                <table id="reports_table">
                                    <tr>
                                        <th>Report ID</th>
                                        <th>Type</th>
                                        <th>Item Name</th>
                                        <th>Category</th>
                                        <th>Location</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                    <?php foreach ($reports as $r): ?>
                                        <tr class="history_row" data-status="<?php echo e($r['status']); ?>">
                                            <td><?php echo e($r['reportId']); ?></td>
                                            <td><span class="badge <?php echo ($r['type'] === 'Lost') ? 'badge_lost' : 'badge_found'; ?>"><?php echo e($r['type']); ?></span></td>
                                            <td><?php echo e($r['itemName']); ?></td>
                                            <td><?php echo e($r['category']); ?></td>
                                            <td><?php echo e($r['location']); ?></td>
                                            <td><?php echo e($r['date']); ?></td>
                                            <td><span class="badge <?php echo e(getStatusBadgeClass($r['status'])); ?>"><?php echo e($r['status']); ?></span></td>
                                            <td>
                                                <?php if (!in_array($r['status'], ['Resolved', 'Disposed', 'Approved'], true)): ?>
                                                    <?php
                                                        $editController = ($r['type'] === 'Found')
                                                            ? 'reportFoundController.php'
                                                            : 'reportLostController.php';
                                                    ?>
                                                    <a href="../../controller/student/<?php echo $editController; ?>?edit=<?php echo e($r['id']); ?>" class="btn_action btn_resolve" style="text-decoration: none; display: inline-block;">Edit</a>
                                                <?php endif; ?>

                                                <?php if ($r['status'] !== 'Resolved' && $r['status'] !== 'Disposed'): ?>
                                                    <form method="post" action="../../controller/student/reportHistoryController.php" style="display: inline;">
                                                        <input type="hidden" name="action" value="resolve_report">
                                                        <input type="hidden" name="active_tab" value="reports">
                                                        <input type="hidden" name="item_id" value="<?php echo e($r['id']); ?>">
                                                        <button type="submit" class="btn_action btn_resolve">Mark Resolved</button>
                                                    </form>
                                                <?php endif; ?>

                                                <form method="post" action="../../controller/student/reportHistoryController.php" style="display: inline;" onsubmit="return confirmReportRemoval('<?php echo e($r['reportId']); ?>')">
                                                    <input type="hidden" name="action" value="remove_report">
                                                    <input type="hidden" name="active_tab" value="reports">
                                                    <input type="hidden" name="item_id" value="<?php echo e($r['id']); ?>">
                                                    <button type="submit" class="btn_action btn_delete">Remove</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </table>
                                <p id="reports_empty_filter" style="display: none; color: #64748b; padding: 12px 0;">No property reports match the selected filter.</p>
                            <?php endif; ?>
                        </div>

                        <!-- CLAIMS TABLE (Database Driven) -->
                        <div id="claims_panel" style="<?php echo ($activeTab === 'claims') ? '' : 'display: none;'; ?>">
                            <?php if ($claimCount === 0): ?>
                                <p class="empty_history_msg" style="color: #64748b; padding: 12px 0;">You have not submitted any ownership verification claims yet.</p>
                            <?php else: ?>
                                <table id="claims_table">
                                    <tr>
                                        <th>Claim ID</th>
                                        <th>Item ID</th>
                                        <th>Item Name</th>
                                        <th>Verification Slot</th>
                                        <th>Submitted Date</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                    <?php foreach ($claims as $c): ?>
                                        <tr class="history_row" data-status="<?php echo e($c['status']); ?>">
                                            <td><?php echo e($c['claimId']); ?></td>
                                            <td><?php echo e($c['itemId']); ?></td>
                                            <td><?php echo e($c['itemName']); ?></td>
                                            <td><?php echo e($c['visitSlot']); ?></td>
                                            <td><?php echo e($c['submittedDate']); ?></td>
                                            <td><span class="badge <?php echo e(getStatusBadgeClass($c['status'])); ?>"><?php echo e($c['status']); ?></span></td>
                                            <td>
                                                <?php if ($c['rawStatus'] === 'Pending' || $c['rawStatus'] === 'Need Proof'): ?>
                                                    <form method="post" action="../../controller/student/reportHistoryController.php?tab=claims" style="display: inline;" onsubmit="return confirmClaimWithdraw('<?php echo e($c['claimId']); ?>')">
                                                        <input type="hidden" name="action" value="withdraw_claim">
                                                        <input type="hidden" name="active_tab" value="claims">
                                                        <input type="hidden" name="claim_id" value="<?php echo e($c['id']); ?>">
                                                        <button type="submit" class="btn_action btn_delete">Withdraw Claim</button>
                                                    </form>
                                                <?php elseif ($c['rawStatus'] === 'Approved'): ?>
                                                    <span>Ready at Building D Desk</span>
                                                <?php else: ?>
                                                    <span><?php echo !empty($c['officerNote']) ? e($c['officerNote']) : 'Closed'; ?></span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </table>
                                <p id="claims_empty_filter" style="display: none; color: #64748b; padding: 12px 0;">No ownership claims match the selected filter.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </main>
        </div>

        <footer>
            <p>&copy; 2026 Campus Lost and Found Platform | American International University-Bangladesh (AIUB)</p>
            <p>CSC 3215 Web Technologies Project | Team <code>HTTP/1.1 200 OK</code></p>
        </footer>

        <script src="../../view/student/assets/report_history.js"></script>
    </body>
</html>