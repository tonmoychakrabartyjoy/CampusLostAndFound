<?php
require_once __DIR__ . '/../../controller/student/student_auth.php';
if (!isset($user) || !isset($categories) || !isset($locations)) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    require_once __DIR__ . '/../../model/student/ReportFoundModel.php';
    $model         = new ReportFoundModel();
    $sessionUserId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
    $sessionEmail  = isset($_SESSION['user_email']) ? (string)$_SESSION['user_email'] : null;

    $user           = $model->getUserInfo($sessionUserId, $sessionEmail);
    $categories     = $model->getActiveCategories();
    $locations      = $model->getActiveLocations();
    $editItemId     = 0;
    $editItemCode   = '';
    $existingPhoto  = '';
    $serverMsg      = '';
    $serverMsgColor = '#d93025';
    $oldItemName    = '';
    $oldCategory    = '';
    $oldDesc        = '';
    $oldLocation    = '';
    $oldCustody     = '';
    $oldDate        = '';
    $oldTime        = '';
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
        <title><?php echo ($editItemId > 0) ? 'Edit Found Property' : 'Report Found Property'; ?> - Campus Lost and Found</title>
        <link rel="stylesheet" href="../../view/student/assets/report_found.css">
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
                <nav id="aside_nevigation">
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
                    <h1><?php echo ($editItemId > 0) ? 'Edit Found Property Notice (' . e($editItemCode) . ')' : 'File a Found Property Notice'; ?></h1>
                    <p><?php echo ($editItemId > 0) ? 'Update item description, campus location, handover custody status, or replace the reference image.' : 'Log details of an item you recovered on campus so the verified owner or campus security can retrieve it.'; ?></p>
                </div>

                <div id="lost_form">
                    <a href="../../controller/student/reportLostController.php"><button id="btnRL" type="button">Report Lost</button></a>
                    <a href="../../controller/student/reportFoundController.php"><button id="btnFI" type="button">Found Item</button></a>
                    <form id="found_form" action="../../controller/student/reportFoundController.php<?php echo ($editItemId > 0) ? '?edit=' . e($editItemId) : ''; ?>" method="post" enctype="multipart/form-data" onsubmit="return validateFoundForm(event)" novalidate>
                        <input type="hidden" name="edit_item_id" value="<?php echo e($editItemId); ?>">
                        <legend>Found Property &amp; Custody Details</legend>
                        <div id="lostProperty">
                            <label for="item_name">Item Name: </label>
                            <br>
                            <input type="text" id="item_name" name="item_name" value="<?php echo e($oldItemName); ?>" placeholder="e.g., Casio FX-991EX Calculator, Navy Blue Backpack" required>
                            <br><br>
                            <label for="catagory">Category</label>
                            <br>
                            <select name="catagory" id="catagory" required>
                                <option value="" <?php if ($oldCategory === '') echo 'selected'; ?>>-- Select a Category --</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo e($cat['category_id']); ?>" <?php if ((string)$oldCategory === (string)$cat['category_id']) echo 'selected'; ?>>
                                        <?php echo e($cat['category_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <br><br>
                            <label for="description">Description (Distinct Features): </label>
                            <br>
                            <textarea id="description" name="description" required minlength="3" maxlength="200" placeholder="Mention color, brand, exterior physical condition (keep unique stickers or passwords confidential to test claimant ownership)..."><?php echo e($oldDesc); ?></textarea>
                            <br>
                            <h6>Do not disclose private serial numbers or lock screen contents in the public description.</h6>
                            <br> <br>
                            <label for="location">Where Did You Find It?</label>
                            <br>
                            <select id="location" name="found_location" required>
                                <option value="" <?php if ($oldLocation === '') echo 'selected'; ?>>-- Select Campus Location --</option>
                                <?php foreach ($locations as $loc): ?>
                                    <option value="<?php echo e($loc['location_id']); ?>" <?php if ((string)$oldLocation === (string)$loc['location_id']) echo 'selected'; ?>>
                                        <?php echo e($loc['location_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <br><br>
                            <label for="custody">Current Item Custody:</label>
                            <br>
                            <select id="custody" name="custody_status" required>
                                <option value="" <?php if ($oldCustody === '') echo 'selected'; ?>>-- Select Custody Location --</option>
                                <option value="Security Desk" <?php if ($oldCustody === 'Security Desk') echo 'selected'; ?>>Handed over to Security Desk (Building D)</option>
                                <option value="Department Office" <?php if ($oldCustody === 'Department Office') echo 'selected'; ?>>Handed over to Faculty/Department Office</option>
                                <option value="With Finder" <?php if ($oldCustody === 'With Finder') echo 'selected'; ?>>With me (Temporary custody until owner contacts)</option>
                            </select>
                        </div>
                        <br><br>
                        <div id="lostTimeDate">
                            <div>
                                <label for="date">Found date:</label>
                                <br>
                                <input type="date" name="date" id="date" value="<?php echo e($oldDate); ?>" max="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            <div>
                                <label for="Time">Found Time:</label>
                                <br>
                                <input type="time" name="Time" id="Time" value="<?php echo e($oldTime); ?>" required>
                            </div>
                        </div>
                        <br><br>
                        <div class="form-group">
                            <label for="item_image">Upload Item Reference Image:</label>
                            <div class="file-upload-box">
                                <input type="file" id="item_image" name="item_image" accept="image/png, image/jpeg, image/jpg">
                                <p class="file-instructions">Supported formats: JPG, PNG (Max file size: 5MB). Uploading a photo greatly accelerates owner verification.</p>
                            </div>
                            <?php if ($editItemId > 0 && $existingPhoto !== ''): ?>
                                <p style="font-size: 12px; color: #475569; margin-top: 8px;">
                                    Current image:
                                    <a href="../../<?php echo e($existingPhoto); ?>" target="_blank">View uploaded photo</a>
                                    (leave file input blank to keep it).
                                </p>
                            <?php endif; ?>
                        </div>

                        <p id="msg" style="font-weight: bold; margin-top: 14px; color: <?php echo e($serverMsgColor); ?>;"><?php echo e($serverMsg); ?></p>

                        <div id="fbutton">
                            <button type="submit" id="btn_submit_found"><?php echo ($editItemId > 0) ? 'Save Changes' : 'Submit'; ?></button>
                            <?php if ($editItemId > 0): ?>
                                <a href="../../controller/student/reportHistoryController.php"><button type="button">Back to History</button></a>
                            <?php else: ?>
                                <button type="reset">Reset</button>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </main>
        </div>
        <footer>
            <p>&copy; 2026 Campus Lost and Found Platform | American International University-Bangladesh (AIUB)</p>
            <p>CSC 3215 Web Technologies Project | Team <code>HTTP/1.1 200 OK</code></p>
        </footer>

        <script src="../../view/student/assets/report_found.js"></script>
    </body>
</html>