<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Listings | Campus Lost &amp; Found</title>
    <link rel="stylesheet" href="../../View/Teacher/style.css">
    <link rel="stylesheet" href="../../View/Teacher/pages.css">
    <script src="../../View/Teacher/pages.js" defer></script>
</head>
<body>
    <header>
        <h1>Campus Lost &amp; Found</h1>
        <p>Browse Listings</p>
    </header>

    <div class="layout">
        <aside>
            <h2>Navigation</h2>
            <nav aria-label="Main navigation">
                <ul>
                    <li><a href="../../Controller/Teacher/teacherDashboardController.php">Dashboard</a></li>
                    <li><a href="../../Controller/Teacher/teacherActivityLogController.php">Activity Log</a></li>
                    <li><a href="../../Controller/Teacher/teacherItemsBrowseController.php" aria-current="page">Items Browse</a></li>
                    <li><a href="../../Controller/Teacher/teacherReportFoundController.php">Report Found</a></li>
                    <li><a href="../../Controller/Teacher/teacherReportLostController.php">Report Lost</a></li>
                    <li><a href="../../Controller/Teacher/teacherReportHistoryController.php">My Reports &amp; Claims</a></li>
                    <li><a href="../../Controller/Teacher/teacherProfileController.php">Profile</a></li>
                    <li><a href="login.html">Logout</a></li>
                </ul>
            </nav>
        </aside>

        <main>
            <h2>Browse Active Listings</h2>
            <p>Filter or search through all verified items reported lost or found across campus.</p>

            <section aria-labelledby="filter-heading">
                <h3 id="filter-heading">Search &amp; Filter</h3>
                <form id="filter-form" action="#" method="get">
                    <p>
                        <label for="search">Keyword</label>
                        <input type="text" id="search" name="q" placeholder="Search lost item, bag, pen ...">
                    </p>
                    <p>
                        <label for="filter-category">Category</label>
                        <select id="filter-category" name="category">
                            <option value="">All Categories</option>
                            <option value="electronics">Electronics</option>
                            <option value="bags">Bags &amp; Wallets</option>
                            <option value="documents">Documents &amp; Student IDs</option>
                            <option value="stationery">Books &amp; Stationery</option>
                            <option value="keys">Keys &amp; Small Items</option>
                        </select>
                    </p>
                    <p>
                        <label for="filter-location">Campus Location</label>
                        <select id="filter-location" name="location">
                            <option value="">All Campus Locations</option>
                            <option value="building-d">Building D</option>
                            <option value="library">Central Library</option>
                            <option value="cafeteria">Main Cafeteria</option>
                            <option value="annex">Annex Buildings</option>
                            <option value="basement">Basement Parking Area</option>
                        </select>
                    </p>
                    <p>
                        <label for="filter-type">Status Type</label>
                        <select id="filter-type" name="type">
                            <option value="">All Statuses</option>
                            <option value="found">Found Items (Claimable)</option>
                            <option value="lost">Lost Reports</option>
                        </select>
                    </p>
                    <button type="submit">Apply</button>
                    <button type="reset" class="secondary-button" id="filter-reset">Reset</button>
                </form>
            </section>

            <section aria-labelledby="listing-heading">
                <h3 id="listing-heading">Listings</h3>
                <p id="result-count">Showing 6 active items. Sorted by: Most Recent</p>

                <div id="card-grid" class="card-grid">
                    <?php foreach ($items as $item) { ?>
                        <div class="detail-card item-card" data-type="<?php echo htmlspecialchars($item["type"], ENT_QUOTES, "UTF-8"); ?>" data-category="<?php echo htmlspecialchars($item["category"], ENT_QUOTES, "UTF-8"); ?>" data-location="<?php echo htmlspecialchars($item["location"], ENT_QUOTES, "UTF-8"); ?>">
                            <span class="badge badge-<?php echo htmlspecialchars($item["type"], ENT_QUOTES, "UTF-8"); ?>"><?php echo htmlspecialchars($item["badge"], ENT_QUOTES, "UTF-8"); ?></span>
                            <h4 class="item-title"><?php echo htmlspecialchars($item["title"], ENT_QUOTES, "UTF-8"); ?></h4>
                            <ul class="item-meta">
                                <li>Category: <strong><?php echo htmlspecialchars($item["category_text"], ENT_QUOTES, "UTF-8"); ?></strong></li>
                                <li>Location: <strong><?php echo htmlspecialchars($item["location_text"], ENT_QUOTES, "UTF-8"); ?></strong></li>
                                <li>Date: <strong><?php echo htmlspecialchars($item["date"], ENT_QUOTES, "UTF-8"); ?></strong></li>
                            </ul>
                            <p class="item-description"><?php echo htmlspecialchars($item["description"], ENT_QUOTES, "UTF-8"); ?></p>
                            <a class="card-link<?php echo $item["link_class"] !== "" ? " " . htmlspecialchars($item["link_class"], ENT_QUOTES, "UTF-8") : ""; ?>" href="<?php echo htmlspecialchars($item["link"], ENT_QUOTES, "UTF-8"); ?>"><?php echo htmlspecialchars($item["link_text"], ENT_QUOTES, "UTF-8"); ?></a>
                        </div>
                    <?php } ?>
                </div>

                <p id="no-results" class="page-msg error" hidden>No matching items found. Try adjusting your search or filter selections.</p>
            </section>
        </main>
    </div>

    <footer>
        <p>&copy; 2026 Campus Lost and Found Platform | AIUB</p>
    </footer>
</body>
</html>
