<?php
declare(strict_types=1);
require_once __DIR__ . '/../config.php';
require_admin();

$flash = get_flash();
$search = trim((string)($_GET['q'] ?? ''));
$ratingFilter = isset($_GET['rating']) ? (int)$_GET['rating'] : 0;
if ($ratingFilter < 1 || $ratingFilter > 5) {
    $ratingFilter = 0;
}

$feedbacks = [];
$stats = ['total' => 0, 'avg_rating' => 0.0, 'five_star' => 0, 'low_star' => 0];
$dbError = null;

try {
    $pdo = get_db();

    $statsStmt = $pdo->query(
        'SELECT COUNT(*) AS total,
                COALESCE(AVG(rating), 0) AS avg_rating,
                SUM(CASE WHEN rating = 5 THEN 1 ELSE 0 END) AS five_star,
                SUM(CASE WHEN rating <= 2 THEN 1 ELSE 0 END) AS low_star
         FROM feedbacks'
    );
    $row = $statsStmt->fetch();
    if ($row) {
        $stats['total'] = (int)$row['total'];
        $stats['avg_rating'] = round((float)$row['avg_rating'], 1);
        $stats['five_star'] = (int)($row['five_star'] ?? 0);
        $stats['low_star'] = (int)($row['low_star'] ?? 0);
    }

    $where = [];
    $params = [];

    if ($ratingFilter > 0) {
        $where[] = 'rating = ?';
        $params[] = $ratingFilter;
    }

    if ($search !== '') {
        $where[] = '(customer_name LIKE ? OR service_type LIKE ? OR message LIKE ? OR customer_email LIKE ?)';
        $like = '%' . $search . '%';
        array_push($params, $like, $like, $like, $like);
    }

    $sql = 'SELECT id, customer_name, customer_email, service_type, rating, message, created_at FROM feedbacks';
    if (!empty($where)) {
        $sql .= ' WHERE ' . implode(' AND ', $where);
    }
    $sql .= ' ORDER BY created_at DESC, id DESC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $feedbacks = $stmt->fetchAll();
} catch (Throwable $e) {
    $dbError = 'Unable to load reviews from the database.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Chandila Web Development</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" href="../assets/images/favicon.svg" type="image/svg+xml">
    <link rel="icon" href="../assets/images/favicon-32.png" type="image/png" sizes="32x32">
    <link rel="apple-touch-icon" href="../assets/images/apple-touch-icon.png" sizes="180x180">
    <script>
        (function () {
            try {
                var t = localStorage.getItem('chandila-theme');
                if (t !== 'light' && t !== 'dark') {
                    t = (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) ? 'dark' : 'light';
                }
                document.documentElement.setAttribute('data-theme', t);
            } catch (e) {
                document.documentElement.setAttribute('data-theme', 'light');
            }
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Funnel+Display:wght@500;600;700;800&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="bg-grid" aria-hidden="true"></div>
    <div class="bg-glow" aria-hidden="true"></div>
    <header class="site-header">
        <div class="container header-inner">
            <a href="../index.php" class="brand">
                <img src="../assets/images/logo-light.png" alt="Chandila Logo" class="brand-logo" data-logo-light="../assets/images/logo-light.png" data-logo-dark="../assets/images/logo-dark.png">
            </a>
            <nav class="nav-shell">
                <span class="admin-greeting">Hi, <strong><?= esc($_SESSION['admin_username'] ?? 'admin') ?></strong></span>
                <a href="../index.php" class="nav-link">View site</a>
                <button type="button" class="theme-toggle" data-theme-toggle aria-label="Switch theme">
                    <svg class="icon-sun" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"></circle><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"></path></svg>
                    <svg class="icon-moon" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 14.3A8.5 8.5 0 0 1 9.7 3 7 7 0 1 0 21 14.3z"></path></svg>
                </button>
                <a href="logout.php" class="btn btn-ghost btn-sm">Logout</a>
            </nav>
        </div>
    </header>

    <main class="container main-content admin-main">
        <div class="admin-title-row">
            <div>
                <p class="section-kicker">Admin</p>
                <h1>Feedback desk</h1>
                <p>Scan submissions, filter by rating, and remove spam when needed.</p>
            </div>
        </div>

        <?php if ($flash): ?>
            <div class="alert alert-<?= esc($flash['type']) ?>" role="alert">
                <?= esc($flash['message']) ?>
            </div>
        <?php endif; ?>

        <?php if ($dbError): ?>
            <div class="alert alert-error" role="alert"><?= esc($dbError) ?></div>
        <?php endif; ?>

        <div class="stats-row admin-stats">
            <div class="stat-card">
                <div class="stat-value"><?= $stats['total'] ?></div>
                <div class="stat-label">Total Reviews</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= number_format($stats['avg_rating'], 1) ?> / 5</div>
                <div class="stat-label">Average Rating</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= $stats['five_star'] ?></div>
                <div class="stat-label">5-Star Reviews</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= $stats['low_star'] ?></div>
                <div class="stat-label">1–2 Star Reviews</div>
            </div>
        </div>

        <section class="card table-card">
            <form method="GET" action="dashboard.php" class="toolbar">
                <input type="text" name="q" value="<?= esc($search) ?>" placeholder="Search by name, email, service, or review..." class="search-input">
                <select name="rating" class="filter-select">
                    <option value="0">All Ratings</option>
                    <?php for ($r = 5; $r >= 1; $r--): ?>
                        <option value="<?= $r ?>" <?= $ratingFilter === $r ? 'selected' : '' ?>><?= $r ?> Star<?= $r > 1 ? 's' : '' ?></option>
                    <?php endfor; ?>
                </select>
                <button type="submit" class="btn btn-gold btn-sm">Filter</button>
                <?php if ($search !== '' || $ratingFilter > 0): ?>
                    <a href="dashboard.php" class="btn btn-outline btn-sm">Reset</a>
                <?php endif; ?>
            </form>

            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Service</th>
                            <th>Rating</th>
                            <th>Review</th>
                            <th>Date</th>
                            <th class="col-action">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($feedbacks)): ?>
                            <tr>
                                <td colspan="6" class="empty-cell">No reviews match your criteria.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($feedbacks as $item): ?>
                                <tr>
                                    <td>
                                        <div class="cell-name"><?= esc($item['customer_name']) ?></div>
                                        <?php if (!empty($item['customer_email'])): ?>
                                            <div class="cell-email"><?= esc($item['customer_email']) ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td><span class="service-badge"><?= esc($item['service_type']) ?></span></td>
                                    <td>
                                        <span class="rating-pill"><?= (int)$item['rating'] ?> &#9733;</span>
                                    </td>
                                    <td class="cell-message"><?= nl2br(esc($item['message'])) ?></td>
                                    <td class="cell-date"><?= esc(date('d M Y', strtotime($item['created_at']))) ?></td>
                                    <td class="col-action">
                                        <form method="POST" action="delete_feedback.php" onsubmit="return confirm('Delete this review permanently?');">
                                            <input type="hidden" name="csrf_token" value="<?= esc(csrf_token()) ?>">
                                            <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
    <script src="../assets/js/theme.js"></script>
</body>
</html>
