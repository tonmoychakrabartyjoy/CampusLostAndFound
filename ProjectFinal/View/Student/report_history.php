<?php
if (!isset($reports)) {
    require_once __DIR__ . '/../../model/student/ReportHistoryModel.php';
    $user = getHistoryPageUser();
    $reports = getStudentReportsHistory();
    $claims = getStudentClaimsHistory();
    $activeTab = "reports";
    $selectedStatus = "";
    $reportCount = count($reports);
    $claimCount = count($claims);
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
                    <li><a href="../../controller/student/dashboardController.php">Notifications(<?php echo $user['notificationCount']; ?>)</a></li>
                    <li><a href="../../controller/student/profileController.php"><?php echo $user['userName']; ?> (<?php echo $user['userRole']; ?>)</a></li>
                    <li><a href="../login.php">Logout</a></li>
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

                <div id="tab_controls">
                    <button type="button" id="tab_reports" class="tab_btn <?php if ($activeTab === 'reports') echo 'active_tab'; ?>" onclick="switchHistoryTab('reports')">My Reported Items (<span id="report_count"><?php echo $reportCount; ?></span>)</button>
                    <button type="button" id="tab_claims" class="tab_btn <?php if ($activeTab === 'claims') echo 'active_tab'; ?>" onclick="switchHistoryTab('claims')">My Ownership Claims (<span id="claim_count"><?php echo $claimCount; ?></span>)</button>
                </div>

                <div class="filter_bar">
                    <div class="form_group">
                        <label for="filter_status">Filter by Status:</label>
                        <select id="filter_status" onchange="renderActiveTab()">
                            <option value="" <?php if ($selectedStatus === "") echo "selected"; ?>>All Statuses</option>
                            <option value="Active" <?php if ($selectedStatus === "Active") echo "selected"; ?>>Active / Searching</option>
                            <option value="In Custody" <?php if ($selectedStatus === "In Custody") echo "selected"; ?>>In Security Custody</option>
                            <option value="Pending Verification" <?php if ($selectedStatus === "Pending Verification") echo "selected"; ?>>Pending Verification</option>
                            <option value="Approved" <?php if ($selectedStatus === "Approved") echo "selected"; ?>>Approved for Collection</option>
                            <option value="Resolved" <?php if ($selectedStatus === "Resolved") echo "selected"; ?>>Resolved / Handed Over</option>
                        </select>
                    </div>
                    <p id="action_msg"></p>
                </div>

                <div id="history_table_wrapper">
                    <h3 id="table_section_title">Submitted Property Reports</h3>
                    <div id="dynamic_table_container">
                        <table>
                            <tr>
                                <th>Report ID</th>
                                <th>Type</th>
                                <th>Item Name</th>
                                <th>Category</th>
                                <th>Location</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                            <?php for ($i = 0; $i < $reportCount; $i++) { ?>
                                <tr>
                                    <td><?php echo $reports[$i]['reportId']; ?></td>
                                    <td><span class="badge <?php echo ($reports[$i]['type'] === 'Lost') ? 'badge_lost' : 'badge_found'; ?>"><?php echo $reports[$i]['type']; ?></span></td>
                                    <td><?php echo $reports[$i]['itemName']; ?></td>
                                    <td><?php echo $reports[$i]['category']; ?></td>
                                    <td><?php echo $reports[$i]['location']; ?></td>
                                    <td><?php echo $reports[$i]['date']; ?></td>
                                    <td><span class="badge <?php echo ($reports[$i]['status'] === 'Resolved') ? 'badge_resolved' : 'badge_pending'; ?>"><?php echo $reports[$i]['status']; ?></span></td>
                                </tr>
                            <?php } ?>
                        </table>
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