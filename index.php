<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

$flash = get_flash();
$ratingFilter = isset($_GET['rating']) ? (int)$_GET['rating'] : 0;
if ($ratingFilter < 1 || $ratingFilter > 5) {
    $ratingFilter = 0;
}

$feedbacks = [];
$stats = ['total' => 0, 'avg_rating' => 0.0, 'five_star' => 0];
$dbError = null;

try {
    $pdo = get_db();

    $statsStmt = $pdo->query(
        'SELECT COUNT(*) AS total,
                COALESCE(AVG(rating), 0) AS avg_rating,
                SUM(CASE WHEN rating = 5 THEN 1 ELSE 0 END) AS five_star
         FROM feedbacks'
    );
    $row = $statsStmt->fetch();
    if ($row) {
        $stats['total'] = (int)$row['total'];
        $stats['avg_rating'] = round((float)$row['avg_rating'], 1);
        $stats['five_star'] = (int)($row['five_star'] ?? 0);
    }

    if ($ratingFilter > 0) {
        $stmt = $pdo->prepare(
            'SELECT id, customer_name, service_type, rating, message, created_at
             FROM feedbacks
             WHERE rating = ?
             ORDER BY created_at DESC, id DESC'
        );
        $stmt->execute([$ratingFilter]);
    } else {
        $stmt = $pdo->query(
            'SELECT id, customer_name, service_type, rating, message, created_at
             FROM feedbacks
             ORDER BY created_at DESC, id DESC'
        );
    }
    $feedbacks = $stmt->fetchAll();
} catch (Throwable $e) {
    $dbError = 'Database not ready yet. Please import database.sql in phpMyAdmin and ensure MySQL is running in XAMPP.';
}

$services = [
    'Custom Website',
    'E-Commerce Store',
    'Web Application',
    'UI/UX Redesign',
    'Landing Page',
    'Website Maintenance',
];

function render_stars(int $rating): string
{
    $out = '';
    for ($i = 1; $i <= 5; $i++) {
        $class = $i <= $rating ? 'star filled' : 'star';
        $out .= '<span class="' . $class . '" aria-hidden="true">&#9733;</span>';
    }
    return $out;
}

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
$siteUrl = $scheme . '://' . $host . ($basePath === '' ? '' : $basePath);
$canonicalPath = '/index.php' . ($ratingFilter > 0 ? '?rating=' . $ratingFilter : '');
$canonicalUrl = $siteUrl . $canonicalPath;
$ogImage = $siteUrl . '/assets/images/icon-512.png';

$pageTitle = $ratingFilter > 0
    ? $ratingFilter . '-Star Client Reviews | Chandila Web Development'
    : 'Client Reviews & Feedback | Chandila Web Development';

$pageDescription = $stats['total'] > 0
    ? sprintf(
        'Read %d verified client reviews for Chandila Web Development. Average rating %s/5 with %d five-star reviews on websites, apps, and redesigns.',
        $stats['total'],
        number_format($stats['avg_rating'], 1),
        $stats['five_star']
    )
    : 'Share and read client feedback for Chandila Web Development — modern websites, web apps, and redesigns built for growth.';

$pageKeywords = 'Chandila, Chandila Web Development, client reviews, customer feedback, web development reviews, website testimonials, UI UX redesign, e-commerce development';

$jsonLdReviews = [];
foreach (array_slice($feedbacks, 0, 8) as $item) {
    $jsonLdReviews[] = [
        '@type' => 'Review',
        'author' => [
            '@type' => 'Person',
            'name' => $item['customer_name'],
        ],
        'datePublished' => date('Y-m-d', strtotime((string) $item['created_at'])),
        'reviewBody' => $item['message'],
        'name' => $item['service_type'] . ' review',
        'reviewRating' => [
            '@type' => 'Rating',
            'ratingValue' => (int) $item['rating'],
            'bestRating' => 5,
            'worstRating' => 1,
        ],
    ];
}

$jsonLd = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Organization',
            '@id' => $siteUrl . '/#organization',
            'name' => 'Chandila Web Development',
            'url' => $siteUrl . '/',
            'logo' => $siteUrl . '/assets/images/logo-light.png',
            'slogan' => 'Where Innovation Meets Growth',
            'description' => 'Chandila builds modern websites, web applications, and digital experiences for growing businesses.',
        ],
        [
            '@type' => 'WebSite',
            '@id' => $siteUrl . '/#website',
            'url' => $siteUrl . '/',
            'name' => 'Chandila Client Feedback',
            'description' => $pageDescription,
            'publisher' => ['@id' => $siteUrl . '/#organization'],
            'inLanguage' => 'en',
        ],
        [
            '@type' => 'WebPage',
            '@id' => $canonicalUrl . '#webpage',
            'url' => $canonicalUrl,
            'name' => $pageTitle,
            'description' => $pageDescription,
            'isPartOf' => ['@id' => $siteUrl . '/#website'],
            'about' => ['@id' => $siteUrl . '/#organization'],
            'inLanguage' => 'en',
        ],
        array_filter([
            '@type' => 'Product',
            '@id' => $siteUrl . '/#service',
            'name' => 'Chandila Web Development Services',
            'description' => 'Custom websites, e-commerce stores, web applications, UI/UX redesigns, landing pages, and website maintenance.',
            'brand' => [
                '@type' => 'Brand',
                'name' => 'Chandila',
            ],
            'aggregateRating' => $stats['total'] > 0 ? [
                '@type' => 'AggregateRating',
                'ratingValue' => number_format($stats['avg_rating'], 1, '.', ''),
                'reviewCount' => $stats['total'],
                'bestRating' => 5,
                'worstRating' => 1,
            ] : null,
            'review' => $jsonLdReviews ?: null,
        ]),
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle) ?></title>
    <meta name="description" content="<?= esc($pageDescription) ?>">
    <meta name="keywords" content="<?= esc($pageKeywords) ?>">
    <meta name="author" content="Chandila Web Development">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="googlebot" content="index, follow">
    <meta name="theme-color" content="#d4a017" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#0f1218" media="(prefers-color-scheme: dark)">
    <meta name="color-scheme" content="light dark">
    <link rel="canonical" href="<?= esc($canonicalUrl) ?>">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Chandila Web Development">
    <meta property="og:locale" content="en_US">
    <meta property="og:title" content="<?= esc($pageTitle) ?>">
    <meta property="og:description" content="<?= esc($pageDescription) ?>">
    <meta property="og:url" content="<?= esc($canonicalUrl) ?>">
    <meta property="og:image" content="<?= esc($ogImage) ?>">
    <meta property="og:image:width" content="512">
    <meta property="og:image:height" content="512">
    <meta property="og:image:alt" content="Chandila Web Development">

    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="<?= esc($pageTitle) ?>">
    <meta name="twitter:description" content="<?= esc($pageDescription) ?>">
    <meta name="twitter:image" content="<?= esc($ogImage) ?>">

    <link rel="icon" href="assets/images/favicon.svg" type="image/svg+xml">
    <link rel="icon" href="assets/images/favicon-32.png" type="image/png" sizes="32x32">
    <link rel="icon" href="assets/images/favicon-16.png" type="image/png" sizes="16x16">
    <link rel="apple-touch-icon" href="assets/images/apple-touch-icon.png" sizes="180x180">
    <link rel="manifest" href="site.webmanifest">

    <script type="application/ld+json"><?= json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS) ?></script>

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
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="bg-grid" aria-hidden="true"></div>
    <div class="bg-glow" aria-hidden="true"></div>

    <header class="site-header">
        <div class="container header-inner">
            <a href="index.php" class="brand" aria-label="Chandila home">
                <img src="assets/images/logo-light.png" alt="Chandila Web Development - Where Innovation Meets Growth" class="brand-logo" width="160" height="44" data-logo-light="assets/images/logo-light.png" data-logo-dark="assets/images/logo-dark.png">
            </a>
            <nav class="nav-shell">
                <a href="#reviews" class="nav-link">Reviews</a>
                <button type="button" class="theme-toggle" data-theme-toggle aria-label="Switch theme">
                    <svg class="icon-sun" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"></circle><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"></path></svg>
                    <svg class="icon-moon" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 14.3A8.5 8.5 0 0 1 9.7 3 7 7 0 1 0 21 14.3z"></path></svg>
                </button>
                <button type="button" class="btn btn-gold btn-sm open-review-modal">Add review</button>
            </nav>
        </div>
    </header>

    <section class="hero">
        <div class="hero-frame">
            <div class="hero-copy">
                <div class="hero-brand-mark">
                    <img src="assets/images/logo-light.png" alt="Chandila" data-logo-light="assets/images/logo-light.png" data-logo-dark="assets/images/logo-dark.png">
                </div>
                <h1>
                    <span class="hero-line">Client stories that</span>
                    <span class="hero-line">prove the <span class="gold-text">craft</span>.</span>
                </h1>
                <p class="hero-subtitle">
                    Real feedback from teams who shipped websites and products with Chandila.
                </p>
                <div class="hero-actions">
                    <button type="button" class="btn btn-gold open-review-modal">
                        <span>Write a review</span>
                        <span class="btn-arrow" aria-hidden="true">→</span>
                    </button>
                    <a href="#reviews" class="btn btn-ghost">See reviews</a>
                </div>
            </div>
        </div>
    </section>

    <section class="trust-strip" aria-label="Review highlights">
        <div class="container">
            <div class="stats-row">
                <div class="stat-card" data-reveal="scale" style="--reveal-delay: 0s">
                    <div class="stat-value"><?= number_format($stats['avg_rating'], 1) ?></div>
                    <div class="stat-label">Average rating</div>
                </div>
                <div class="stat-card" data-reveal="scale" style="--reveal-delay: 0.08s">
                    <div class="stat-value"><?= $stats['total'] ?></div>
                    <div class="stat-label">Total reviews</div>
                </div>
                <div class="stat-card" data-reveal="scale" style="--reveal-delay: 0.16s">
                    <div class="stat-value"><?= $stats['five_star'] ?></div>
                    <div class="stat-label">Five-star reviews</div>
                </div>
            </div>
        </div>
    </section>

    <main class="container main-content">
        <?php if ($flash): ?>
            <div class="alert alert-<?= esc($flash['type']) ?>" role="alert">
                <?= esc($flash['message']) ?>
            </div>
        <?php endif; ?>

        <?php if ($dbError): ?>
            <div class="alert alert-error" role="alert">
                <?= esc($dbError) ?>
            </div>
        <?php endif; ?>

        <section id="reviews" class="reviews-section">
            <div class="reviews-header" data-reveal>
                <div>
                    <p class="section-kicker">Wall of love</p>
                    <h2>What clients say</h2>
                    <p class="section-meta"><?= count($feedbacks) ?> review<?= count($feedbacks) === 1 ? '' : 's' ?><?= $ratingFilter ? ' · ' . $ratingFilter . '★ filter' : '' ?></p>
                </div>
                <div class="filter-pills" role="navigation" aria-label="Filter by rating">
                    <a href="index.php#reviews" class="pill <?= $ratingFilter === 0 ? 'active' : '' ?>">All</a>
                    <?php for ($r = 5; $r >= 1; $r--): ?>
                        <a href="index.php?rating=<?= $r ?>#reviews" class="pill <?= $ratingFilter === $r ? 'active' : '' ?>"><?= $r ?> ★</a>
                    <?php endfor; ?>
                </div>
            </div>

            <?php if (empty($feedbacks)): ?>
                <div class="empty-state" data-reveal="scale">
                    <div class="empty-icon" aria-hidden="true">★</div>
                    <h3>No reviews yet</h3>
                    <p><?= $ratingFilter ? 'Nothing matches this rating filter.' : 'Be the first to share how the project went.' ?></p>
                    <?php if (!$ratingFilter): ?>
                        <button type="button" class="btn btn-gold open-review-modal">Add the first review</button>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="reviews-bento">
                    <?php foreach ($feedbacks as $index => $item): ?>
                        <article class="review-card<?= $index === 0 && $ratingFilter === 0 ? ' review-card--featured' : '' ?>" data-reveal style="--reveal-delay: <?= number_format(min($index, 8) * 0.06, 2) ?>s">
                            <div class="review-top">
                                <div class="reviewer-avatar"><?= esc(strtoupper(substr($item['customer_name'], 0, 1))) ?></div>
                                <div class="reviewer-meta">
                                    <h3><?= esc($item['customer_name']) ?></h3>
                                    <span class="service-badge"><?= esc($item['service_type']) ?></span>
                                </div>
                                <time class="review-date" datetime="<?= esc($item['created_at']) ?>">
                                    <?= esc(date('M Y', strtotime($item['created_at']))) ?>
                                </time>
                            </div>
                            <div class="review-stars" aria-label="<?= (int)$item['rating'] ?> out of 5 stars">
                                <?= render_stars((int)$item['rating']) ?>
                            </div>
                            <p class="review-message"><?= nl2br(esc($item['message'])) ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <div id="reviewModal" class="modal-overlay" role="dialog" aria-modal="true" aria-labelledby="reviewModalTitle" hidden>
        <div class="modal-dialog">
            <button type="button" class="modal-close" id="closeReviewModal" aria-label="Close review form">&times;</button>
            <div class="section-head">
                <p class="section-kicker">New review</p>
                <h2 id="reviewModalTitle">Share your experience</h2>
                <p>Process, communication, and the final result — keep it honest.</p>
            </div>
            <form action="submit_feedback.php" method="POST" class="feedback-form" novalidate>
                <input type="hidden" name="csrf_token" value="<?= esc(csrf_token()) ?>">

                <div class="form-grid">
                    <div class="form-group">
                        <label for="customer_name">Your name <span class="required">*</span></label>
                        <input type="text" id="customer_name" name="customer_name" placeholder="e.g. Rohan Sharma" maxlength="100" required>
                    </div>
                    <div class="form-group">
                        <label for="customer_email">Email <span class="optional">optional · private</span></label>
                        <input type="email" id="customer_email" name="customer_email" placeholder="e.g. rohan@example.com" maxlength="150">
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="service_type">Project / service</label>
                        <select id="service_type" name="service_type">
                            <?php foreach ($services as $svc): ?>
                                <option value="<?= esc($svc) ?>"><?= esc($svc) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Rating <span class="required">*</span></label>
                        <div class="star-rating-input" role="radiogroup" aria-label="Rating out of 5 stars">
                            <?php for ($i = 5; $i >= 1; $i--): ?>
                                <input type="radio" id="star<?= $i ?>" name="rating" value="<?= $i ?>" <?= $i === 5 ? 'checked' : '' ?> required>
                                <label for="star<?= $i ?>" title="<?= $i ?> star<?= $i > 1 ? 's' : '' ?>">&#9733;</label>
                            <?php endfor; ?>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="message">Your review <span class="required">*</span></label>
                    <textarea id="message" name="message" rows="4" placeholder="What stood out — process, delivery, impact..." maxlength="1500" required></textarea>
                </div>

                <div class="modal-actions">
                    <button type="button" class="btn btn-ghost" id="cancelReviewModal">Cancel</button>
                    <button type="submit" class="btn btn-gold">Submit review</button>
                </div>
            </form>
        </div>
    </div>

    <button type="button" class="fab open-review-modal" aria-label="Add review">
        <span aria-hidden="true">+</span>
    </button>

    <footer class="site-footer" data-reveal="fade">
        <div class="container footer-inner">
            <img src="assets/images/logo-light.png" alt="Chandila Logo" class="footer-logo" data-logo-light="assets/images/logo-light.png" data-logo-dark="assets/images/logo-dark.png">
            <p>&copy; <?= date('Y') ?> Chandila Web Development — Where Innovation Meets Growth.</p>
        </div>
    </footer>

    <script src="assets/js/theme.js"></script>
    <script src="assets/js/animate.js"></script>
    <script>
        (function () {
            const modal = document.getElementById('reviewModal');
            const openBtns = document.querySelectorAll('.open-review-modal');
            const closeBtn = document.getElementById('closeReviewModal');
            const cancelBtn = document.getElementById('cancelReviewModal');
            const nameInput = document.getElementById('customer_name');
            const header = document.querySelector('.site-header');

            function openModal() {
                modal.hidden = false;
                document.body.style.overflow = 'hidden';
                if (nameInput) nameInput.focus();
            }

            function closeModal() {
                modal.hidden = true;
                document.body.style.overflow = '';
            }

            openBtns.forEach(function (btn) {
                btn.addEventListener('click', openModal);
            });

            if (closeBtn) closeBtn.addEventListener('click', closeModal);
            if (cancelBtn) cancelBtn.addEventListener('click', closeModal);

            modal.addEventListener('click', function (e) {
                if (e.target === modal) closeModal();
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && !modal.hidden) closeModal();
            });

            if (window.location.hash === '#leave-feedback') {
                openModal();
            }

            window.addEventListener('scroll', function () {
                if (!header) return;
                header.classList.toggle('is-scrolled', (window.scrollY || 0) > 12);
            }, { passive: true });
        })();
    </script>
</body>
</html>
