<?php
require_once __DIR__ . '/../../controller/student/student_auth.php';
if (!isset($data)) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    require_once __DIR__ . '/../../model/student/DashboardModel.php';
    $model = new DashboardModel();
    $sessionUserId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
    $sessionEmail  = isset($_SESSION['user_email']) ? (string)$_SESSION['user_email'] : null;
    $cookieSearch  = isset($_COOKIE['clf_last_search']) ? $model->validateSearchQuery((string)$_COOKIE['clf_last_search']) : '';
    $data = $model->getDashboardData($sessionUserId, $sessionEmail, $cookieSearch);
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
        <title>User Dashboard - Campus Lost and Found</title>
        <link rel="stylesheet" href="../../view/student/assets/dashboard.css">
    </head>
    <body>
        <header>
            <div id="header_text">
                <h1>Campus Lost &amp; Found</h1>
                <p>AIUB</p>
            </div>

            <form action="../../controller/student/dashboardController.php" method="get" onsubmit="return handleDashboardSearch(event)">
                <label for="search">Search</label>
                <input type="text" id="search" name="q" placeholder="Search lost item, bag, pen .....">
                <button id="submit" type="submit">Submit</button>
            </form>

            <nav id="header_navigation">
                <ul>
                    <li><a href="#PCN">Notifications(<?php echo e($data['notificationCount']); ?>)</a></li>
                    <li><a href="../../controller/student/profileController.php"><?php echo e($data['userName']); ?> (<?php echo e($data['userRole']); ?>)</a></li>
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
                <div id="welcome_text">
                    <h1>Welcome Back, <?php echo e($data['userName']); ?></h1>
                    <p>Manage your reported lost properties, track submitted claims, and read campus recovery alerts.</p>
                </div>
                <div id="Activity_Overview">
                    <div id="active_lost_reports">
                        <h2>Active Lost Reports</h2>
                        <h1><?php echo e($data['stats']['activeLost']); ?></h1>
                        <p>Items Waiting for identification</p>
                        <a href="../../controller/student/reportHistoryController.php">View Active Reports.....</a>
                    </div>

                    <div id="found_items_reports">
                        <h2>Found Items Reported</h2>
                        <h1><?php echo e($data['stats']['foundItems']); ?></h1>
                        <p>Reported by you for safekeeping</p>
                        <a href="../../controller/student/reportHistoryController.php">View Found Posts.....</a>
                    </div>

                    <div id="pending_claims">
                        <h2>Pending Claims</h2>
                        <h1><?php echo e($data['stats']['pendingClaims']); ?></h1>
                        <p>Under Security Officer review</p>
                        <a href="../../controller/student/reportHistoryController.php?tab=claims">Track Claims processes.....</a>
                    </div>

                    <div id="items_recovered">
                        <h2>Items Recovered</h2>
                        <h1><?php echo e($data['stats']['itemsRecovered']); ?></h1>
                        <p>Handed over and resolved</p>
                        <a href="../../controller/student/reportHistoryController.php">View Resolved.....</a>
                    </div>
                </div>

                <div id="SCA">
                    <h1>System &amp; Campus Announcements</h1>
                    <div id="Anousement">
                        <h2><?php echo e($data['announcement']['title']); ?></h2>
                        <h6><?php echo e($data['announcement']['meta']); ?></h6>
                        <p><?php echo e($data['announcement']['body']); ?></p>
                    </div>
                </div>

                <div id="PCN">
                    <h1>Pending Claim Notifications</h1>

                    <?php if (!empty($data['dbUnreadCount']) && (int)$data['dbUnreadCount'] > 0): ?>
                        <p style="margin-bottom: 12px;">
                            <a href="../../controller/student/dashboardController.php?action=mark_read" style="font-size: 13px; color: #1a73e8; font-weight: 600;">Mark all notifications as read</a>
                        </p>
                    <?php endif; ?>

                    <!-- 1. Real-Time Matches for Your Active Lost Reports -->
                    <?php if (!empty($data['lostItemMatches'])): ?>
                        <?php foreach ($data['lostItemMatches'] as $match): ?>
                            <div id="notification" style="margin-bottom: 14px;">
                                <h1>Real-Time Match Alert: <?php echo e($match['foundTitle']); ?> (<?php echo e($match['foundItemCode']); ?>)</h1>
                                <h6><?php echo e($match['foundDate']); ?> | Matches Your Lost Report: "<?php echo e($match['lostItemTitle']); ?>"</h6>
                                <p>Note: "A found item reported at <?php echo e($match['foundLocation']); ?> matches your lost <?php echo e($match['lostItemTitle']); ?> report."</p>
                                <a href="../../controller/student/claimItemController.php?id=<?php echo e($match['foundItemId']); ?>">
                                    <button type="button" class="btn-inspect-match" id="btnItemBrowse">Inspect Match</button>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <!-- 2. Saved Search Cookie Alert Match -->
                    <?php if (!empty($data['searchMatchAlert'])): ?>
                        <div id="search_alert_notification" style="background-color: #ecfdf5; border-left: 4px solid #10b981; padding: 16px; border-radius: 4px; margin-bottom: 14px;">
                            <h1 style="font-size: 14px; color: #065f46; margin-bottom: 4px;">
                                Saved Search Alert Match: <?php echo e($data['searchMatchAlert']['title']); ?>
                            </h1>
                            <h6 style="font-size: 11px; color: #047857; font-weight: normal; margin-bottom: 6px;">
                                Matched Last Search Query: "<?php echo e($data['lastSearchQuery']); ?>" | Found Date: <?php echo e($data['searchMatchAlert']['date']); ?>
                            </h6>
                            <p style="font-size: 13px; color: #065f46; font-style: italic; margin-bottom: 12px;">
                                Note: "A found item reported at <?php echo e($data['searchMatchAlert']['location']); ?> relates to your last search query."
                            </p>
                            <a href="../../controller/student/claimItemController.php?id=<?php echo e($data['searchMatchAlert']['id']); ?>">
                                <button type="button" id="btnSavedSearchMatch" data-item-id="<?php echo e($data['searchMatchAlert']['id']); ?>" style="background-color: #10b981; color: #ffffff; border: none; padding: 8px 16px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer;">Inspect Match</button>
                            </a>
                        </div>
                    <?php endif; ?>

                    <!-- 3. Officer Claim Updates / Other DB Notifications -->
                    <?php if (!empty($data['notifications'])): ?>
                        <?php foreach ($data['notifications'] as $notif): ?>
                            <div id="notification" style="margin-bottom: 14px;">
                                <h1><?php echo e($notif['title']); ?></h1>
                                <h6><?php echo e($notif['date']); ?></h6>
                                <p><?php echo e($notif['note']); ?></p>
                                <?php if (!empty($notif['id'])): ?>
                                    <a href="../../controller/student/claimItemController.php?id=<?php echo e($notif['id']); ?>">
                                        <button type="button" class="btn-inspect-match" id="btnItemBrowse">Inspect Match</button>
                                    </a>
                                <?php else: ?>
                                    <a href="../../controller/student/reportHistoryController.php?tab=claims">
                                        <button type="button" class="btn-inspect-match" id="btnItemBrowse">View Claims</button>
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <!-- 4. Empty State when Nothing Matches Yet -->
                    <?php if (empty($data['lostItemMatches']) && empty($data['searchMatchAlert']) && empty($data['notifications'])): ?>
                        <div id="notification">
                            <h1>No Match Alerts Yet</h1>
                            <h6>Real-time monitoring active</h6>
                            <p>No found items currently match your active lost reports. An alert will appear here automatically as soon as someone posts a matching found item.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </main>
        </div>
        <footer>
            <p>&copy; 2026 Campus Lost and Found Platform | American International University-Bangladesh (AIUB)</p>
            <p>CSC 3215 Web Technologies Project | Team <code>HTTP/1.1 200 OK</code></p>
        </footer>
        <script src="../../view/student/assets/dashboard.js"></script>
    </body>
</html>