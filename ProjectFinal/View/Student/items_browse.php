<?php
require_once __DIR__ . '/../../controller/student/student_auth.php';
if (!isset($items)) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    require_once __DIR__ . '/../../model/student/ItemsBrowseModel.php';
    $browseModel   = new ItemsBrowseModel();
    $sessionUserId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
    $sessionEmail  = isset($_SESSION['user_email']) ? (string)$_SESSION['user_email'] : null;

    $categories       = $browseModel->getActiveCategories();
    $locations        = $browseModel->getActiveLocations();
    $user             = $browseModel->getUserInfo($sessionUserId, $sessionEmail, 0);
    $items            = $browseModel->getAllItems();
    $totalItems       = count($items);
    $searchQuery      = '';
    $selectedCategory = '';
    $selectedLocation = '';
    $selectedType     = '';
    $selectedDate     = '';
    $lastSearchQuery  = '';
    $matchedAlerts    = [];
    $alertCount       = 0;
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
        <title>Browse Listings - Campus Lost and Found</title>
        <link rel="stylesheet" href="../../view/student/assets/items_browse.css">
    </head>
    <body>
        <header>
            <div id="header_text">
                <h1>Campus Lost &amp; Found</h1>
                <p>AIUB</p>
            </div>

            <form action="../../controller/student/itemsBrowseController.php" method="get">
                <label for="search">Search</label>
                <input type="text" id="search" name="q" value="<?php echo e($searchQuery); ?>" placeholder="Search lost item, bag, pen .....">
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
                <div class="page-header">
                    <h2>Browse Active Listings</h2>
                    <p>Filter or search through all verified items reported lost or found across campus.</p>
                </div>

                <?php if ($alertCount > 0): ?>
                    <div id="alert_banner" style="background-color: #ecfdf5; border: 1px solid #10b981; border-radius: 10px; padding: 14px 18px; margin-bottom: 18px; color: #065f46;">
                        <strong>Item Alert Match (<?php echo e($alertCount); ?> Found):</strong>
                        A found item matches your last search query <strong>"<?php echo e($lastSearchQuery); ?>"</strong>:
                        <ul style="margin: 8px 0 8px 20px;">
                            <?php foreach ($matchedAlerts as $alertItem): ?>
                                <li>
                                    <strong><?php echo e($alertItem['title']); ?></strong> (<?php echo e($alertItem['location']); ?>, <?php echo e($alertItem['date']); ?>)
                                    - <a href="../../controller/student/claimItemController.php?id=<?php echo e($alertItem['id']); ?>">Claim Item</a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <a href="../../controller/student/itemsBrowseController.php?action=delete_alert" style="color: #b91c1c; font-size: 13px; font-weight: 600;">Dismiss &amp; Delete Saved Alert</a>
                    </div>
                <?php elseif ($lastSearchQuery !== ''): ?>
                    <div id="alert_banner" style="background-color: #eff6ff; border: 1px solid #93c5fd; border-radius: 10px; padding: 12px 18px; margin-bottom: 18px; color: #1e40af; display: flex; justify-content: space-between; align-items: center;">
                        <span>Active Item Alert Subscription: <strong>"<?php echo e($lastSearchQuery); ?>"</strong> — You will be notified when a matching Found post appears.</span>
                        <a href="../../controller/student/itemsBrowseController.php?action=delete_alert" style="color: #b91c1c; font-size: 13px; font-weight: 600;">Remove Alert</a>
                    </div>
                <?php endif; ?>

                <div>
                    <form class="filter_form" action="../../controller/student/itemsBrowseController.php" method="get">
                        <div class="form_group">
                            <label for="filter_keyword">Keyword / Alert</label>
                            <input type="text" id="filter_keyword" name="q" value="<?php echo e($searchQuery); ?>" placeholder="e.g. Blue Backpack">
                        </div>

                        <div class="form_group">
                            <label for="filter_category">Category</label>
                            <select id="filter_category" name="category">
                                <option value="" <?php if ($selectedCategory === '') echo 'selected'; ?>>All Categories</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo e($cat['category_id']); ?>" <?php if ((string)$selectedCategory === (string)$cat['category_id']) echo 'selected'; ?>>
                                        <?php echo e($cat['category_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form_group">
                            <label for="filter_location">Campus Location</label>
                            <select id="filter_location" name="location">
                                <option value="" <?php if ($selectedLocation === '') echo 'selected'; ?>>All Campus Locations</option>
                                <?php foreach ($locations as $loc): ?>
                                    <option value="<?php echo e($loc['location_id']); ?>" <?php if ((string)$selectedLocation === (string)$loc['location_id']) echo 'selected'; ?>>
                                        <?php echo e($loc['location_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form_group">
                            <label for="filter-type">Status Type</label>
                            <select id="filter-type" name="type">
                                <option value="" <?php if ($selectedType === '') echo 'selected'; ?>>All Statuses</option>
                                <option value="found" <?php if ($selectedType === 'found') echo 'selected'; ?>>Found Items (Claimable)</option>
                                <option value="lost" <?php if ($selectedType === 'lost') echo 'selected'; ?>>Lost Reports</option>
                            </select>
                        </div>

                        <div class="form_group">
                            <label for="filter_date">Date</label>
                            <input type="date" id="filter_date" name="date" value="<?php echo e($selectedDate); ?>">
                        </div>

                        <div class="filter_actions">
                            <button type="submit" class="btn_submit">Save &amp; Apply</button>
                            <a href="../../controller/student/itemsBrowseController.php?action=clear_all" class="btn_reset">Reset &amp; Clear Cookies</a>
                        </div>
                    </form>
                </div>

                <div class="catalog-stats">
                    <span>Showing <strong><?php echo e($totalItems); ?></strong> active items</span>
                    <span>Sorted by: <strong>Most Recent</strong></span>
                </div>

                <div>
                    <?php if ($totalItems === 0): ?>
                        <p style="grid-column: 1 / -1; text-align: center; padding: 24px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; color: #64748b; font-weight: 600;">
                            No matching items found. Try refining your search criteria or resetting saved filters.
                        </p>
                    <?php endif; ?>

                    <?php for ($i = 0; $i < $totalItems; $i++): ?>
                        <?php
                            $isOwnPost = ((int)($items[$i]['reporterId'] ?? 0) === (int)($user['id'] ?? -1));
                        ?>
                        <div class="item-card">
                            <span class="status-badge <?php echo e($items[$i]['badgeClass']); ?>"><?php echo e($items[$i]['status']); ?></span>
                            <div class="card-img-wrapper">
                                <?php if (!empty($items[$i]['photoUrl'])): ?>
                                    <img src="../../<?php echo e($items[$i]['photoUrl']); ?>" alt="<?php echo e($items[$i]['title']); ?>" style="max-height: 100%; max-width: 100%; object-fit: cover; border-radius: 6px;">
                                <?php else: ?>
                                    <h1><?php echo e($items[$i]['cardLabel']); ?></h1>
                                <?php endif; ?>
                            </div>
                            <div class="card-body">
                                <h3 class="item-title"><?php echo e($items[$i]['title']); ?></h3>
                                <div class="item-meta">
                                    <div>Category: <span><?php echo e($items[$i]['category']); ?></span></div>
                                    <div>Location: <span><?php echo e($items[$i]['location']); ?></span></div>
                                    <div>Date: <span><?php echo e($items[$i]['date']); ?></span></div>
                                </div>
                                <p class="item-description"><?php echo e($items[$i]['description']); ?></p>
                                <div class="card-actions">
                                    <?php if ($isOwnPost): ?>
                                        <?php if ($items[$i]['status'] === 'Found'): ?>
                                            <a href="../../controller/student/reportFoundController.php?edit=<?php echo e($items[$i]['id']); ?>" class="btn btn-secondary">Your Found Post (Edit)</a>
                                        <?php else: ?>
                                            <a href="../../controller/student/reportLostController.php?edit=<?php echo e($items[$i]['id']); ?>" class="btn btn-secondary">Your Lost Post (Edit)</a>
                                        <?php endif; ?>
                                    <?php elseif ($items[$i]['status'] === 'Found'): ?>
                                        <a href="../../controller/student/claimItemController.php?id=<?php echo e($items[$i]['id']); ?>" class="btn btn-primary">Claim Item</a>
                                    <?php else: ?>
                                        <a href="../../controller/student/reportFoundController.php" class="btn btn-secondary" style="width: 100%;">I Found This</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endfor; ?>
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