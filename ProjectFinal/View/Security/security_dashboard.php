<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Security Verification Hub | Campus Lost &amp; Found</title>
    <link rel="stylesheet" href="../view/style.css">
    <script src="../view/script.js" defer></script>
</head>
<body>
    <header>
        <h1>Campus Lost &amp; Found</h1>
        <p>Security Officer Portal</p>
    </header>

    <div class="layout">
        <aside>
            <h2>Navigation</h2>
            <nav aria-label="Security officer navigation">
                <ul>
                    <li><a href="../controller/securityDashboardController.php" aria-current="page">Security Verification Hub</a></li>
                    <li><a href="../controller/itemStorageController.php">Storage &amp; Handover Log</a></li>
                    <li><a href="../controller/profileController.php">Profile Settings</a></li>
                    <li><a href="login.html">Logout</a></li>
                </ul>
            </nav>
        </aside>

        <main>
            <h2>Security Verification Hub</h2>
            <p>Review incoming reports and ownership claims, verify evidence, and update claim decisions.</p>

            <section aria-labelledby="queue-heading">
                <h3 id="queue-heading">Incoming Reports</h3>
                <div class="table-container">
                    <table id="security-reports-table">
                        <caption>Reports waiting for security review</caption>
                        <thead>
                            <tr>
                                <th scope="col">Report ID</th>
                                <th scope="col">Item</th>
                                <th scope="col">Report Type</th>
                                <th scope="col">Submitted By</th>
                                <th scope="col">Location</th>
                                <th scope="col">Date</th>
                                <th scope="col">Status</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            for ($i = 0; $i < count($reports); $i++) {
                            ?>
                            <tr>
                                <td><?php echo $reports[$i]['report_id']; ?></td>
                                <td><?php echo $reports[$i]['item_name']; ?></td>
                                <td><?php echo $reports[$i]['report_type']; ?></td>
                                <td><?php echo $reports[$i]['submitted_by']; ?></td>
                                <td><?php echo $reports[$i]['location']; ?></td>
                                <td><?php echo $reports[$i]['report_date']; ?></td>
                                <td class="security-report-status"><?php echo $reports[$i]['status']; ?></td>
                                <td class="action-cell">
                                    <form action="../controller/securityDashboardController.php" method="post">
                                        <input type="hidden" name="action" value="accept_report">
                                        <input type="hidden" name="report_id" value="<?php echo $reports[$i]['report_id']; ?>">
                                        <button type="submit" class="accept-report">Accept</button>
                                    </form>
                                    <form action="../controller/securityDashboardController.php" method="post" class="dismiss-report-form">
                                        <input type="hidden" name="action" value="dismiss_report">
                                        <input type="hidden" name="report_id" value="<?php echo $reports[$i]['report_id']; ?>">
                                        <button type="submit" class="dismiss-report">Dismiss</button>
                                    </form>
                                </td>
                            </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <section aria-labelledby="claims-queue-heading">
                <h3 id="claims-queue-heading">Ownership Claim Review Queue</h3>
                <div class="table-container">
                    <table id="security-claims-table">
                        <caption>Claims requiring verification</caption>
                        <thead>
                            <tr>
                                <th scope="col">Claim ID</th>
                                <th scope="col">Related Item</th>
                                <th scope="col">Claimant</th>
                                <th scope="col">Submitted</th>
                                <th scope="col">Current Status</th>
                                <th scope="col">Decision</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            for ($i = 0; $i < count($claims); $i++) {
                            ?>
                            <tr>
                                <td><?php echo $claims[$i]['claim_id']; ?></td>
                                <td><?php echo $claims[$i]['related_item']; ?></td>
                                <td><?php echo $claims[$i]['claimant']; ?></td>
                                <td><?php echo $claims[$i]['submitted']; ?></td>
                                <td class="security-claim-status"><?php echo $claims[$i]['status']; ?></td>
                                <td>
                                    <form action="../controller/securityDashboardController.php" method="post">
                                        <input type="hidden" name="action" value="update_claim_row">
                                        <input type="hidden" name="claim_id" value="<?php echo $claims[$i]['claim_id']; ?>">
                                        <select name="decision" class="claim-decision">
                                            <option value="">Select a decision</option>
                                            <option value="Approved">Approved</option>
                                            <option value="Rejected">Rejected</option>
                                            <option value="Need Proof">Need Proof</option>
                                        </select>
                                        <button type="submit" class="update-claim">Update</button>
                                    </form>
                                    <form action="../controller/securityDashboardController.php" method="post" class="dismiss-claim-form">
                                        <input type="hidden" name="action" value="dismiss_claim">
                                        <input type="hidden" name="claim_id" value="<?php echo $claims[$i]['claim_id']; ?>">
                                        <button type="submit" class="dismiss-claim">Dismiss</button>
                                    </form>
                                </td>
                            </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <section aria-labelledby="report-review-heading">
                <h3 id="report-review-heading">Report Review</h3>
                <div class="detail-card">
                    <form id="report-review-form" action="../controller/securityDashboardController.php" method="post" novalidate>
                        <input type="hidden" name="action" value="save_review">
                        <p>
                            <label for="review-report-id">Report ID</label>
                            <input type="text" id="review-report-id" name="report_id" placeholder="Enter report ID" required>
                        </p>
                        <p>
                            <label for="report-review-note">Review note</label>
                            <textarea id="report-review-note" name="review_note" rows="4" placeholder="Enter review notes"></textarea>
                        </p>
                        <button type="submit">Save review note</button>
                    </form>
                </div>
            </section>

            <section aria-labelledby="claim-review-heading">
                <h3 id="claim-review-heading">Claim Review</h3>
                <div class="detail-card">
                    <form id="claim-review-form" action="../controller/securityDashboardController.php" method="post" novalidate>
                        <input type="hidden" name="action" value="claim_review">
                        <p>
                            <label for="review-claim-id">Claim ID</label>
                            <input type="text" id="review-claim-id" name="claim_id" placeholder="Enter claim ID" required>
                        </p>
                        <p>
                            <label for="claim-status">Update claim status</label>
                            <select id="claim-status" name="claim_status" required>
                                <option value="">Select a decision</option>
                                <option value="Approved">Approved</option>
                                <option value="Rejected">Rejected</option>
                                <option value="Need Proof">Need Proof</option>
                            </select>
                        </p>
                        <p>
                            <label for="claim-note">Officer note / reason</label>
                            <textarea id="claim-note" name="claim_note" rows="4" placeholder="Enter officer note" required></textarea>
                        </p>
                        <button type="submit">Update claim status</button>
                    </form>
                </div>
            </section>
        </main>
    </div>

    <footer>
        <p>&copy; 2026 Campus Lost and Found Platform | AIUB</p>
    </footer>

    <?php
    if ($message !== "") {
        echo "<script>alert('" . $message . "');</script>";
    }
    ?>
</body>
</html>
