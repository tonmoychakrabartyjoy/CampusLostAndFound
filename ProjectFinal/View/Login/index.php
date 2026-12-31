<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Lost &amp; Found | Home</title>
    <link rel="stylesheet" href="/CampusLostAndFound/ProjectFinal/View/Login/style.css">
    <script src="/CampusLostAndFound/ProjectFinal/View/Login/script.js" defer></script>
</head>
<body>
    <header>
        <h1>Campus Lost &amp; Found</h1>
        <p>Find what is lost. Return what is found.</p>
        <nav>
            <a href="/CampusLostAndFound/ProjectFinal/Controller/Login/indexController.php">Home</a>
            <a href="/CampusLostAndFound/ProjectFinal/Controller/Login/loginController.php">Login</a>
            <a href="/CampusLostAndFound/ProjectFinal/Controller/Login/registerController.php">Register</a>
        </nav>
    </header>

    <main>
        <section class="welcome-section">
            <h2>Welcome to Campus Lost &amp; Found</h2>
            <p>A place for students and staff to report, search and recover lost items on campus.</p>
            <p>
                <a class="button-link" href="/CampusLostAndFound/ProjectFinal/Controller/Login/loginController.php">Login</a>
                <a class="button-link secondary-link" href="/CampusLostAndFound/ProjectFinal/Controller/Login/registerController.php">Create an Account</a>
            </p>
        </section>
        <section>
            <h2>Search Lost &amp; Found Items</h2>
            <form id="search-form" action="#" method="get">
                <label for="keyword">Search by keyword</label>
                <input type="text" id="keyword" name="keyword" placeholder="Enter item name or keyword">
                <button type="submit">Search</button>
            </form>
        </section>
        <section>
            <h2>Browse by Category</h2>
            <div class="category-list">
                <button type="button" class="category-button" data-category="Electronics">Electronics</button>
                <button type="button" class="category-button" data-category="Bags">Bags</button>
                <button type="button" class="category-button" data-category="ID Cards">ID Cards</button>
                <button type="button" class="category-button" data-category="Books">Books</button>
                <button type="button" class="category-button" data-category="Other">Other</button>
            </div>
        </section>
        <section>
            <h2>Recent Lost &amp; Found Items</h2>
            <div id="item-list">
                <?php if (count($items) === 0) { ?>
                    <p id="empty-message">No recent listings are available right now.</p>
                <?php } else { ?>
                    <?php for ($i = 0; $i < count($items); $i++) { ?>
                        <div class="item-card" data-category="<?php echo htmlspecialchars($items[$i]['display_category'], ENT_QUOTES, 'UTF-8'); ?>">
                            <h3><?php echo htmlspecialchars($items[$i]['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                            <p><strong>Report type:</strong> <?php echo htmlspecialchars(ucfirst($items[$i]['report_type']), ENT_QUOTES, 'UTF-8'); ?></p>
                            <p><strong>Category:</strong> <?php echo htmlspecialchars($items[$i]['category_name'] ?? 'Other', ENT_QUOTES, 'UTF-8'); ?></p>
                            <p><strong>Location:</strong> <?php echo htmlspecialchars($items[$i]['location_name'] ?? 'Not specified', ENT_QUOTES, 'UTF-8'); ?></p>
                            <p><?php echo htmlspecialchars($items[$i]['description'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                            <p><strong>Reported:</strong> <?php echo htmlspecialchars($items[$i]['created_date'], ENT_QUOTES, 'UTF-8'); ?></p>
                        </div>
                    <?php } ?>
                <?php } ?>
            </div>
        </section>
        <section class="quick-links">
            <h2>Quick Links</h2>
            <p><a href="/CampusLostAndFound/ProjectFinal/Controller/Student/reportLostController.php">Report a Lost Item</a></p>
            <p><a href="/CampusLostAndFound/ProjectFinal/Controller/Student/reportFoundController.php">Report a Found Item</a></p>
            <p><a href="/CampusLostAndFound/ProjectFinal/Controller/Student/itemsBrowseController.php">Browse All Listings</a></p>
        </section>
    </main>
    <footer>
        <p>&copy; 2026 Campus Lost &amp; Found</p>
    </footer>
</body>
</html>
