<?php
require_once __DIR__ . '/../../controller/student/student_auth.php';
if (!isset($claimant) || !array_key_exists('item', get_defined_vars())) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    require_once __DIR__ . '/../../model/student/ClaimItemModel.php';
    $claimModel    = new ClaimItemModel();
    $sessionUserId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
    $sessionEmail  = isset($_SESSION['user_email']) ? (string)$_SESSION['user_email'] : null;
    $itemId        = isset($_GET['id']) ? (int)$_GET['id'] : 1;

    $claimant       = $claimModel->getClaimantInfo($sessionUserId, $sessionEmail);
    $item           = $claimModel->getItemById($itemId);
    $serverMsg      = '';
    $serverMsgColor = '#d93025';
    $oldPhone       = $claimant['phone'] ?? '';
    $oldDesc        = '';
    $oldSlot        = '';
}

if (!function_exists('e')) {
    function e($value): string {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Submit Ownership Claim - Campus Lost and Found</title>
        <link rel="stylesheet" href="../../view/student/assets/claim_item.css">
    </head>
    <body>
        <header>
            <div id="header_text">
                <h1>Campus Lost &amp; Found</h1>
                <p>AIUB</p>
            </div>

            <form action="../../controller/student/itemsBrowseController.php" method="get">
                <label for="search">Search</label>
                <input type="text" id="search" name="q" placeholder="Search lost item, bag, pen .....">
                <button id="submit" type="submit">Submit</button>
            </form>

            <nav id="header_navigation">
                <ul>
                    <li><a href="../../controller/student/dashboardController.php#PCN">Notifications(<?php echo e($claimant['notificationCount']); ?>)</a></li>
                    <li><a href="../../controller/student/profileController.php"><?php echo e($claimant['headerName']); ?> (<?php echo e($claimant['headerRole']); ?>)</a></li>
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
                    <h1>Submit Ownership Claim</h1>
                    <p>Provide private identifying details and supporting verification to prove ownership to Campus Security.</p>
                </div>

                <?php if ($item === null): ?>
                    <div id="claim_container">
                        <div id="item_summary_card">
                            <h3>No Claimable Item Found</h3>
                            <p>There are currently no published found items available to claim in the database.</p>
                            <div id="fbutton">
                                <a href="../../controller/student/itemsBrowseController.php" class="btn_cancel">Back to Browse Listings</a>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div id="claim_container">
                        <div id="item_summary_card">
                            <h3>Item Selected for Claim</h3>
                            <div class="summary_badge">Status: Found (<?php echo e($item['status']); ?>)</div>
                            <div class="summary_image"><h1><?php echo e($item['title']); ?></h1></div>

                            <div class="summary_details">
                                <p><strong>Item Name:</strong> <?php echo e($item['title']); ?></p>
                                <p><strong>Item ID:</strong> <?php echo e($item['code']); ?></p>
                                <p><strong>Category:</strong> <?php echo e($item['category']); ?></p>
                                <p><strong>Found Location:</strong> <?php echo e($item['location']); ?></p>
                                <p><strong>Date Logged:</strong> <?php echo e($item['date']); ?></p>
                                <p><strong>Current Custody:</strong> <?php echo e($item['custody']); ?></p>
                            </div>

                            <div class="verification_alert">
                                <strong>Notice:</strong> Submitting a false claim is a violation of the AIUB Student Code of Conduct and will result in disciplinary review.
                            </div>
                        </div>

                        <div id="claim_form_wrapper">
                            <form action="../../controller/student/claimItemController.php?id=<?php echo e($item['id']); ?>" method="post" enctype="multipart/form-data" id="claim_form" onsubmit="return validateClaimForm(event)" novalidate>
                                <legend>Verification &amp; Proof of Ownership</legend>

                                <div class="form_group">
                                    <label for="claimant_name">Claimant Name:</label>
                                    <input type="text" id="claimant_name" name="claimant_name" value="<?php echo e($claimant['fullName']); ?>" readonly>
                                </div>

                                <div class="form_group">
                                    <label for="student_id">Student / Employee ID:</label>
                                    <input type="text" id="student_id" name="student_id" value="<?php echo e($claimant['studentId']); ?>" readonly>
                                </div>

                                <div class="form_group">
                                    <label for="contact_phone">Contact Phone Number: <span class="required">*</span></label>
                                    <input type="tel" id="contact_phone" name="contact_phone" value="<?php echo e($oldPhone); ?>" placeholder="+880 1XXXXXXXXX" required>
                                </div>

                                <div class="form_group">
                                    <label for="ownership_proof_desc">Confidential Identifying Details: <span class="required">*</span></label>
                                    <textarea id="ownership_proof_desc" name="ownership_proof_desc" rows="4" placeholder="Describe unique features not shown publicly (e.g., specific stickers, scratches, password hint, serial number, engraved name, or exact contents inside)..." required><?php echo e($oldDesc); ?></textarea>
                                    <h6>Provide exact details that only the true owner would know to speed up physical validation.</h6>
                                </div>

                                <div class="form_group">
                                    <label for="proof_file">Upload Proof / Receipt / Reference Photo: <span class="required">*</span></label>
                                    <div class="file-upload-box">
                                        <input type="file" id="proof_file" name="proof_file" accept="image/png, image/jpeg, image/jpg, application/pdf" required>
                                        <p class="file-instructions">Accepted formats: JPG, PNG, PDF (Max 5MB). Upload a purchase memo, warranty card, older photo showing the item, or previous ownership record.</p>
                                    </div>
                                </div>

                                <div class="form_group">
                                    <label for="collection_time">Preferred Verification Visit Time:</label>
                                    <select id="collection_time" name="collection_time" required>
                                        <option value="" <?php if ($oldSlot === '') echo 'selected'; ?>>-- Select Verification Slot --</option>
                                        <option value="morning" <?php if ($oldSlot === 'morning') echo 'selected'; ?>>Morning (09:00 AM - 12:00 PM)</option>
                                        <option value="afternoon" <?php if ($oldSlot === 'afternoon') echo 'selected'; ?>>Afternoon (01:00 PM - 03:30 PM)</option>
                                        <option value="evening" <?php if ($oldSlot === 'evening') echo 'selected'; ?>>Late Afternoon (03:30 PM - 05:00 PM)</option>
                                    </select>
                                </div>

                                <div class="form_group checkbox_group">
                                    <input type="checkbox" id="verify_declaration" name="verify_declaration" required>
                                    <label for="verify_declaration">I hereby declare that this property belongs to me. I agree to present my valid AIUB Student ID Card during in-person physical collection at the Security Desk.</label>
                                </div>

                                <p id="msg" style="font-weight: bold; margin-top: 12px; color: <?php echo e($serverMsgColor); ?>;"><?php echo e($serverMsg); ?></p>

                                <div id="fbutton">
                                    <button type="submit" id="btn_submit_claim">Submit Claim</button>
                                    <a href="../../controller/student/itemsBrowseController.php" class="btn_cancel">Cancel</a>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php endif; ?>
            </main>
        </div>

        <footer>
            <p>&copy; 2026 Campus Lost and Found Platform | American International University-Bangladesh (AIUB)</p>
            <p>CSC 3215 Web Technologies Project | Team <code>HTTP/1.1 200 OK</code></p>
        </footer>

        <script src="../../view/student/assets/claim_item.js"></script>
    </body>
</html>