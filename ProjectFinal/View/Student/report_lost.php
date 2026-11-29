<?php
if (!isset($user)) {
    require_once __DIR__ . '/../../model/student/ReportLostModel.php';
    $user = getLostReporterUser();
    $serverMsg = "";
    $serverMsgColor = "#d93025";
    $oldItemName = "";
    $oldCategory = "";
    $oldDesc = "";
    $oldLocation = "";
    $oldDate = "";
    $oldTime = "";
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Report Lost Property - Campus Lost and Found</title>
        <link rel="stylesheet" href="../../view/student/assets/report_lost.css">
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
                    <li><a href="#">Notifications(<?php echo $user['notificationCount']; ?>)</a></li>
                    <li><a href="../../controller/student/profileController.php"><?php echo $user['userName']; ?> (<?php echo $user['userRole']; ?>)</a></li>
                    <li><a href="../login.php">Logout</a></li>
                </ul>
            </nav>
        </header>
        <div>
            <aside>
                <nav id="aside_nevigation">
                    <h1>Portal Nevigation</h1>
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
                    <h1>File a Lost Property Report</h1>
                    <p>Submit verified details to help campus security and fellow students locate your misplaced belongings.</p>
                </div>

                <div id="lost_form">
                    <a href="../../controller/student/reportLostController.php"><button id="btnRL" type="button">Report Lost</button></a>
                    <a href="../../controller/student/reportFoundController.php"><button id="btnFI" type="button">Found Item</button></a>
                    <form id="lost_property_form" action="../../controller/student/reportLostController.php" method="post" enctype="multipart/form-data" onsubmit="return validateLostForm(event)" novalidate>
                        <legend>Item Identification Details</legend>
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
                            <textarea id="description" name="description" required minlength="3" maxlength="200" placeholder="Write distinct marks, color shades, stickers, brand names, or scratches (within 200 words)..."><?php echo $oldDesc; ?></textarea>
                            <br>
                            <h6>Mention identifiable marks without giving away secret passwords/codes.</h6>
                            <br> <br>
                            <label for="location">Last Seen Campus Location:</label>
                            <br>
                            <select id="location" name="lost_location" required>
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
                        </div>
                        <br><br>
                        <div id="lostTimeDate">
                            <div>
                                <label for="date">Loss date:</label>
                                <br>
                                <input type="date" name="date" id="date" value="<?php echo $oldDate; ?>" required>
                            </div>
                            <div>
                                <label for="Time">Approximate Time:</label>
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

        <script src="../../view/student/assets/report_lost.js"></script>
    </body>
</html>