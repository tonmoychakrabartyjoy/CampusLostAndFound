<?php
if (!isset($user)) {
    require_once __DIR__ . '/../../model/student/ReportFoundModel.php';
    $model = new ReportFoundModel();
    $user = $model->getUserInfo();
    $serverMsg = "";
    $serverMsgColor = "#d93025";
    $oldItemName = "";
    $oldCategory = "";
    $oldDesc = "";
    $oldLocation = "";
    $oldCustody = "";
    $oldDate = "";
    $oldTime = "";
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Report Found Property - Campus Lost and Found</title>
        <link rel="stylesheet" href="/CampusLostAndFound/ProjectFinal/View/Student/assets/report_found.css">
    </head>
    <body>
        <header>
            <div id="header_text">
                <h1>Campus Lost &amp; Found</h1>
                <p>AIUB</p>
            </div>

            <form action="/CampusLostAndFound/ProjectFinal/controller/student/itemsBrowseController.php" method="get" onsubmit="return validateSearch(event)">
                <label for="search">Search</label>
                <input type="text" id="search" name="q" placeholder="Search lost item, bag, pen .....">
                <button id="submit" type="submit">Submit</button>
            </form>

            <nav id="header_navigation">
                <ul>
                    <li><a href="/CampusLostAndFound/ProjectFinal/controller/student/dashboardController.php">Notifications(<?php echo $user['notificationCount']; ?>)</a></li>
                    <li><a href="/CampusLostAndFound/ProjectFinal/controller/student/profileController.php"><?php echo $user['userName']; ?> (<?php echo $user['userRole']; ?>)</a></li>
                    <li><a href="/CampusLostAndFound/ProjectFinal/view/login.php">Logout</a></li>
                </ul>
            </nav>
        </header>
        <div>
            <aside>
                <nav id="aside_nevigation">
                    <h1>Portal Nevigation</h1>
                    <ul>
                        <li><a href="/CampusLostAndFound/ProjectFinal/controller/student/dashboardController.php">Dashboard</a></li>
                        <li><a href="/CampusLostAndFound/ProjectFinal/controller/student/itemsBrowseController.php">Browse Listing</a></li>
                        <li><a href="/CampusLostAndFound/ProjectFinal/controller/student/reportLostController.php">Report Lost Property</a></li>
                        <li><a href="/CampusLostAndFound/ProjectFinal/controller/student/reportFoundController.php">Report Found Property</a></li>
                        <li><a href="/CampusLostAndFound/ProjectFinal/controller/student/reportHistoryController.php">My Reports and Claims</a></li>
                        <li><a href="/CampusLostAndFound/ProjectFinal/controller/student/profileController.php">Profile &amp; Settings</a></li>
                    </ul>
                </nav>
                <div id="aside_ex_text">
                    <h4>Campus Security Desk</h4>
                    <p>Location: Ground Floor, Building D <br> Helpline: +880 155******8 </p>
                </div>
            </aside>
            <main id="main_body">
                <div id="main_head">
                    <h1>File a Found Property Notice</h1>
                    <p>Log details of an item you recovered on campus so the verified owner or campus security can retrieve it.</p>
                </div>

                <div id="lost_form">
                    <a href="/CampusLostAndFound/ProjectFinal/controller/student/reportLostController.php"><button id="btnRL" type="button">Report Lost</button></a>
                    <a href="/CampusLostAndFound/ProjectFinal/controller/student/reportFoundController.php"><button id="btnFI" type="button">Found Item</button></a>
                    <form id="found_form" action="/CampusLostAndFound/ProjectFinal/controller/student/reportFoundController.php" method="post" enctype="multipart/form-data" onsubmit="return validateFoundForm(event)" novalidate>
                        <legend>Found Property &amp; Custody Details</legend>
                        <div id="lostProperty">
                            <label for="item_name">Item Name: </label>
                            <br>
                            <input type="text" id="item_name" name="item_name" value="<?php echo $oldItemName; ?>" placeholder="e.g., Casio FX-991EX Calculator, Navy Blue Backpack" required>
                            <br><br>
                            <label for="catagory">Catagory</label>
                            <br>
                            <select name="catagory" id="catagory" required>
                                <option value="" <?php if ($oldCategory === "") echo "selected"; ?>>-- Select a Category --</option>
                                <option value="Electronics" <?php if ($oldCategory === "Electronics") echo "selected"; ?>>Electronics (Laptops, Phones, Chargers, Calculators)</option>
                                <option value="Bags & Wallets" <?php if ($oldCategory === "Bags & Wallets") echo "selected"; ?>>Bags &amp; Wallets (Backpacks, Purses)</option>
                                <option value="Documents & IDs" <?php if ($oldCategory === "Documents & IDs") echo "selected"; ?>>Documents &amp; Student/Faculty IDs</option>
                                <option value="Books & Stationery" <?php if ($oldCategory === "Books & Stationery") echo "selected"; ?>>Books, Notebooks &amp; Stationery</option>
                                <option value="Clothing & Accessories" <?php if ($oldCategory === "Clothing & Accessories") echo "selected"; ?>>Clothing &amp; Accessories (Watches, Glasses)</option>
                                <option value="Keys" <?php if ($oldCategory === "Keys") echo "selected"; ?>>Keys &amp; Locker Access Tokens</option>
                                <option value="Other" <?php if ($oldCategory === "Other") echo "selected"; ?>>Other Personal Possessions</option>
                            </select>
                            <br><br>
                            <label for="description">Description (Distinct Features): </label>
                            <br>
                            <textarea id="description" name="description" required minlength="3" maxlength="200" placeholder="Mention color, brand, exterior physical condition (keep unique stickers or passwords confidential to test claimant ownership)..."><?php echo $oldDesc; ?></textarea>
                            <br>
                            <h6>Do not disclose private serial numbers or lock screen contents in the public description.</h6>
                            <br> <br>
                            <label for="location">Where Did You Find It?</label>
                            <br>
                            <select id="location" name="found_location" required>
                                <option value="" <?php if ($oldLocation === "") echo "selected"; ?>>-- Select Campus Location --</option>
                                <option value="Annex 1" <?php if ($oldLocation === "Annex 1") echo "selected"; ?>>Annex 1</option>
                                <option value="Annex 2" <?php if ($oldLocation === "Annex 2") echo "selected"; ?>>Annex 2</option>
                                <option value="Annex 3" <?php if ($oldLocation === "Annex 3") echo "selected"; ?>>Annex 3</option>
                                <option value="Annex 4" <?php if ($oldLocation === "Annex 4") echo "selected"; ?>>Annex 4</option>
                                <option value="Annex 5" <?php if ($oldLocation === "Annex 5") echo "selected"; ?>>Annex 5</option>
                                <option value="Annex 6" <?php if ($oldLocation === "Annex 6") echo "selected"; ?>>Annex 6</option>
                                <option value="Annex 7" <?php if ($oldLocation === "Annex 7") echo "selected"; ?>>Annex 7</option>
                                <option value="Annex 8" <?php if ($oldLocation === "Annex 8") echo "selected"; ?>>Annex 8</option>
                                <option value="Annex 9" <?php if ($oldLocation === "Annex 9") echo "selected"; ?>>Annex 9</option>
                                <option value="Library" <?php if ($oldLocation === "Library") echo "selected"; ?>>Central Library </option>
                                <option value="Cafeteria" <?php if ($oldLocation === "Cafeteria") echo "selected"; ?>>Campus Main Cafeteria</option>
                                <option value="Sports Field" <?php if ($oldLocation === "Sports Field") echo "selected"; ?>>Football Field</option>
                                <option value="Basement Parking" <?php if ($oldLocation === "Basement Parking") echo "selected"; ?>>Basement Parking Area</option>
                                <option value="Building C" <?php if ($oldLocation === "Building C") echo "selected"; ?>>Building C </option>
                                <option value="Building D" <?php if ($oldLocation === "Building D") echo "selected"; ?>>Building D (Classrooms &amp; Security Desk)</option>
                            </select>
                            <br><br>
                            <label for="custody">Current Item Custody:</label>
                            <br>
                            <select id="custody" name="custody_status" required>
                                <option value="" <?php if ($oldCustody === "") echo "selected"; ?>>-- Select Custody Location --</option>
                                <option value="Security Desk" <?php if ($oldCustody === "Security Desk") echo "selected"; ?>>Handed over to Security Desk (Building D)</option>
                                <option value="Department Office" <?php if ($oldCustody === "Department Office") echo "selected"; ?>>Handed over to Faculty/Department Office</option>
                                <option value="With Finder" <?php if ($oldCustody === "With Finder") echo "selected"; ?>>With me (Temporary custody until owner contacts)</option>
                            </select>
                        </div>
                        <br><br>
                        <div id="lostTimeDate">
                            <div>
                                <label for="date">Found date:</label>
                                <br>
                                <input type="date" name="date" id="date" value="<?php echo $oldDate; ?>" required>
                            </div>
                            <div>
                                <label for="Time">Found Time:</label>
                                <br>
                                <input type="time" name="Time" id="Time" value="<?php echo $oldTime; ?>" required>
                            </div>
                        </div>
                        <br><br>
                        <div class="form-group">
                            <label for="item_image">Upload Item Reference Image:</label>
                            <div class="file-upload-box">
                                <input type="file" id="item_image" name="item_image" accept="image/png, image/jpeg, image/jpg">
                                <p class="file-instructions">Supported formats: JPG, PNG (Max file size: 5MB). Uploading a photo greatly accelerates owner verification.</p>
                            </div>
                        </div>

                        <p id="msg" style="font-weight: bold; margin-top: 14px; color: <?php echo $serverMsgColor; ?>;"><?php echo $serverMsg; ?></p>

                        <div id="fbutton">
                            <button type="submit">Submit</button>
                            <button type="reset">Reset</button>
                        </div>
                    </form>
                </div>
            </main>
        </div>
        <footer>
            <p>&copy; 2026 Campus Lost and Found Platform | American International University-Bangladesh (AIUB)</p>
            <p>CSC 3215 Web Technologies Project | Team <code>HTTP/1.1 200 OK</code></p>
        </footer>

        <script src="/CampusLostAndFound/ProjectFinal/View/Student/assets/report_found.js"></script>
    </body>
</html>