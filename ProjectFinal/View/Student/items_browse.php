<?php
if (!isset($items)) {
    require_once __DIR__ . '/../../model/student/ItemsBrowseModel.php';
    $user = getBrowsePageUser();
    $items = getAllCatalogItems();
    $totalItems = count($items);
    $searchQuery = "";
    $selectedCategory = "";
    $selectedLocation = "";
    $selectedType = "";
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Browse Listings - Campus Lost and Found</title>
        <link rel="stylesheet" href="../../view/student/assets/items_browse.css">
    </head>
    <body>
        <header>
            <div id="header_text">
                <h1>Campus Lost &amp; Found</h1>
                <p>AIUB</p>
            </div>

            <form action="../../controller/student/itemsBrowseController.php" method="get" onsubmit="return filterListings(event)">
                <label for="search">Search</label>
                <input type="text" id="search" name="q" value="<?php echo $searchQuery; ?>" placeholder="Search lost item, bag, pen .....">
                <button id="submit" type="submit">Submit</button>
            </form>

            <nav id="header_navigation">
                <ul>
                    <li><a href="#">Notifications(<?php echo $user['notificationCount']; ?>)</a></li>
                    <li><a href="profile.php"><?php echo $user['userName']; ?> (<?php echo $user['userRole']; ?>)</a></li>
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
                <div class="page-header">
                    <h2>Browse Active Listings</h2>
                    <p>Filter or search through all verified items reported lost or found across campus.</p>
                </div>

                <div>
                    <form class="filter_form" action="../../controller/student/itemsBrowseController.php" method="get" onsubmit="return filterListings(event)">
                        <div class="form_group">
                            <label for="filter_category">Category</label>
                            <select id="filter_category" name="category">
                                <option value="" <?php if ($selectedCategory === "") echo "selected"; ?>>All Categories</option>
                                <option value="electronics" <?php if ($selectedCategory === "electronics") echo "selected"; ?>>Electronics</option>
                                <option value="accessories" <?php if ($selectedCategory === "accessories") echo "selected"; ?>>Bags &amp; Wallets</option>
                                <option value="documents" <?php if ($selectedCategory === "documents") echo "selected"; ?>>Documents &amp; Student IDs</option>
                                <option value="stationery" <?php if ($selectedCategory === "stationery") echo "selected"; ?>>Books &amp; Stationery</option>
                                <option value="keys" <?php if ($selectedCategory === "keys") echo "selected"; ?>>Keys &amp; Small Items</option>
                            </select>
                        </div>

                        <div class="form_group">
                            <label for="filter_location">Campus Location</label>
                            <select id="filter_location" name="location">
                                <option value="" <?php if ($selectedLocation === "") echo "selected"; ?>>All Campus Locations</option>
                                <option value="building-d" <?php if ($selectedLocation === "building-d") echo "selected"; ?>>Building D</option>
                                <option value="central-library" <?php if ($selectedLocation === "central-library") echo "selected"; ?>>Central Library</option>
                                <option value="cafeteria" <?php if ($selectedLocation === "cafeteria") echo "selected"; ?>>Main Cafeteria</option>
                                <option value="annex" <?php if ($selectedLocation === "annex") echo "selected"; ?>>Annex 1 - 3</option>
                                <option value="basement" <?php if ($selectedLocation === "basement") echo "selected"; ?>>Basement Parking Area</option>
                            </select>
                        </div>

                        <div class="form_group">
                            <label for="filter-type">Status Type</label>
                            <select id="filter-type" name="type">
                                <option value="" <?php if ($selectedType === "") echo "selected"; ?>>All Statuses</option>
                                <option value="found" <?php if ($selectedType === "found") echo "selected"; ?>>Found Items (Claimable)</option>
                                <option value="lost" <?php if ($selectedType === "lost") echo "selected"; ?>>Lost Reports</option>
                            </select>
                        </div>

                        <div class="filter_actions">
                            <button type="submit" class="btn_submit">Apply</button>
                            <a href="../../controller/student/itemsBrowseController.php" class="btn_reset" onclick="return resetFilters(event)">Reset</a>
                        </div>
                    </form>
                </div>

                <div class="catalog-stats">
                    <span>Showing <strong><?php echo $totalItems; ?></strong> active items</span>
                    <span>Sorted by: <strong>Most Recent</strong></span>
                </div>

                <div>
                    <?php for ($i = 0; $i < $totalItems; $i++) { ?>
                        <div class="item-card">
                            <span class="status-badge <?php echo $items[$i]['badgeClass']; ?>"><?php echo $items[$i]['status']; ?></span>
                            <div class="card-img-wrapper"><h1><?php echo $items[$i]['cardLabel']; ?></h1></div>
                            <div class="card-body">
                                <h3 class="item-title"><?php echo $items[$i]['title']; ?></h3>
                                <div class="item-meta">
                                    <div>Category: <span><?php echo $items[$i]['category']; ?></span></div>
                                    <div>Location: <span><?php echo $items[$i]['location']; ?></span></div>
                                    <div>Date: <span><?php echo $items[$i]['date']; ?></span></div>
                                </div>
                                <p class="item-description"><?php echo $items[$i]['description']; ?></p>
                                <div class="card-actions">
                                    <?php if ($items[$i]['status'] === "Found") { ?>
                                        <a href="../../controller/student/claimItemController.php?id=<?php echo $items[$i]['id']; ?>" class="btn btn-primary">Claim Item</a>
                                    <?php } else { ?>
                                        <a href="report_found.php" class="btn btn-secondary" style="width: 100%;">I Found This</a>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </main>
        </div>
        <footer>
            <p>&copy; 2026 Campus Lost and Found Platform | American International University-Bangladesh (AIUB)</p>
            <p>CSC 3215 Web Technologies Project | Team <code>HTTP/1.1 200 OK</code></p>
        </footer>
        <script src="../../view/student/assets/items_browse.js"></script>
    </body>
</html>