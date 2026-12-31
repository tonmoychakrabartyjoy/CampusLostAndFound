<?php
if (!isset($reports) || !isset($claims) || !isset($csrfToken)) {
    header('Location: /CampusLostAndFound/ProjectFinal/Controller/Security/securityDashboardController.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Security Verification Hub | Campus Lost &amp; Found</title>
<link rel="stylesheet" href="/CampusLostAndFound/ProjectFinal/View/Security/style.css">

<script src="/CampusLostAndFound/ProjectFinal/View/Security/script.js" defer></script>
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
        <li><a href="securityDashboardController.php">Security Verification Hub</a></li>
        <li><a href="itemStorageController.php">Storage &amp; Handover Log</a></li>
        <li><a href="profileController.php">Profile Settings</a></li>
        <li><a href="logoutController.php">Logout</a></li>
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
                                <td><?php echo htmlspecialchars((string)$reports[$i]['report_id'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                    <?php echo htmlspecialchars((string)$reports[$i]['item_name'], ENT_QUOTES, 'UTF-8'); ?>
                                    <?php if (!empty($reports[$i]['description'])) { ?>
                                        <p><?php echo htmlspecialchars((string)$reports[$i]['description'], ENT_QUOTES, 'UTF-8'); ?></p>
                                    <?php } ?>
                                    <?php if (!empty($reports[$i]['photo_url'])) { ?>
                                        <p><a href="/CampusLostAndFound/ProjectFinal/<?php echo htmlspecialchars((string)$reports[$i]['photo_url'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">View item photo</a></p>
                                    <?php } ?>
                                </td>
                                <td><?php echo htmlspecialchars((string)$reports[$i]['report_type'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars((string)$reports[$i]['submitted_by'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars((string)$reports[$i]['location'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars((string)$reports[$i]['report_date'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td class="security-report-status"><?php echo htmlspecialchars((string)$reports[$i]['status'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td class="action-cell">
                                    <form action="securityDashboardController.php" method="post">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                                        <input type="hidden" name="report_id" value="<?php echo htmlspecialchars((string)$reports[$i]['report_id'], ENT_QUOTES, 'UTF-8'); ?>">
                                        <button type="submit" name="action" value="accept_report" class="accept-report">Accept</button>
                                    </form>

                                    <form action="securityDashboardController.php" method="post" class="dismiss-report-form">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                                        <input type="hidden" name="action" value="dismiss_report">
                                        <input type="hidden" name="report_id" value="<?php echo htmlspecialchars((string)$reports[$i]['report_id'], ENT_QUOTES, 'UTF-8'); ?>">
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
                                <td><?php echo htmlspecialchars((string)$claims[$i]['claim_id'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                    <?php echo htmlspecialchars((string)$claims[$i]['related_item'], ENT_QUOTES, 'UTF-8'); ?>
                                    <?php if (!empty($claims[$i]['ownership_proof_desc'])) { ?>
                                        <p><?php echo htmlspecialchars((string)$claims[$i]['ownership_proof_desc'], ENT_QUOTES, 'UTF-8'); ?></p>
                                    <?php } ?>
                                    <?php if (!empty($claims[$i]['proof_file_url'])) { ?>
                                        <p><a href="/CampusLostAndFound/ProjectFinal/<?php echo htmlspecialchars((string)$claims[$i]['proof_file_url'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">View ownership proof</a></p>
                                    <?php } ?>
                                </td>
                                <td><?php echo htmlspecialchars((string)$claims[$i]['claimant'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars((string)$claims[$i]['submitted'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td class="security-claim-status"><?php echo htmlspecialchars((string)$claims[$i]['status'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                    <form action="securityDashboardController.php" method="post">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
    <input type="hidden" name="action" value="update_claim_row">
    <input type="hidden" name="claim_id" value="<?php echo htmlspecialchars((string)$claims[$i]['claim_id'], ENT_QUOTES, 'UTF-8'); ?>">
                                        <select name="decision" class="claim-decision">
                                            <option value="">Select a decision</option>
                                            <option value="Approved">Approved</option>
                                            <option value="Rejected">Rejected</option>
                                            <option value="Need Proof">Need Proof</option>
                                        </select>
                                        <button type="submit" class="update-claim">Update</button>
                                    </form>

                                    <form action="securityDashboardController.php" method="post" class="dismiss-claim-form">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                                        <input type="hidden" name="action" value="dismiss_claim">
                                        <input type="hidden" name="claim_id" value="<?php echo htmlspecialchars((string)$claims[$i]['claim_id'], ENT_QUOTES, 'UTF-8'); ?>">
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
                    <form id="report-review-form" action="securityDashboardController.php" method="post" novalidate>
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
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
                    <form id="claim-review-form" action="securityDashboardController.php" method="post" novalidate>
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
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
        echo "<script>alert(" . json_encode($message, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) . ");</script>";
    }
    ?>
</body>
</html>