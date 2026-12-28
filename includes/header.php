<?php
require_once __DIR__ . '/functions.php';

$page_title = $page_title ?? (APP_NAME . ' – ' . APP_TAGLINE);
$meta_description = $meta_description ?? 'Saran Index is the digital directory of Saran District (Chapra, Bihar). Find verified local businesses, advocates, doctors, schools, government offices, and emergency services across all 20 blocks.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-JXF2R5T3F0"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'G-JXF2R5T3F0');
    </script>
    <!-- Google AdSense -->
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-1272970612043134"
         crossorigin="anonymous"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <base href="<?php echo BASE_URL; ?>">
    <title><?php echo sanitizeInput($page_title); ?></title>
    <meta name="description" content="<?php echo sanitizeInput($meta_description); ?>">
    <meta name="keywords" content="<?php echo sanitizeInput($meta_keywords ?? 'Saran Index, Chapra Directory, Saran Bihar Directory, Chapra Advocates, Chapra Doctors, Chapra Hospitals, Saran Blocks, Chapra News'); ?>">

    
    <!-- DNS Prefetch & Resource Preconnects -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="dns-prefetch" href="https://fonts.googleapis.com">
    <link rel="dns-prefetch" href="https://cdn.jsdelivr.net">

    <!-- Google Fonts with display=swap for instantaneous FCP -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Favicon & App Icons -->
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/img/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/img/favicon-16x16.png">
    <link rel="apple-touch-icon" sizes="180x180" href="assets/img/apple-touch-icon.png">
    <link rel="manifest" href="manifest.json">

    <!-- Canonical Tag & Multilingual Hreflang SEO -->
    <?php 
    $currentCanonical = getSiteCanonicalUrl($canonical_url ?? null, false); 
    ?>
    <link rel="canonical" href="<?php echo htmlspecialchars($currentCanonical); ?>">
<?php echo getSiteHreflangTags($currentCanonical); ?>

    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="<?php echo sanitizeInput($page_title); ?>">
    <meta property="og:description" content="<?php echo sanitizeInput($meta_description); ?>">
    <meta property="og:type" content="<?php echo !empty($og_type) ? htmlspecialchars($og_type) : 'website'; ?>">
    <meta property="og:url" content="<?php echo htmlspecialchars($currentCanonical); ?>">
    <meta property="og:image" content="<?php echo !empty($og_image) ? htmlspecialchars($og_image) : (BASE_URL . 'assets/logo.png'); ?>">
    <meta property="og:site_name" content="Saran Index">

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo sanitizeInput($page_title); ?>">
    <meta name="twitter:description" content="<?php echo sanitizeInput($meta_description); ?>">
    <meta name="twitter:image" content="<?php echo !empty($og_image) ? htmlspecialchars($og_image) : (BASE_URL . 'assets/logo.png'); ?>">

    <!-- Bootstrap 5 CSS & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    
    <!-- Custom Design System CSS (Leveraging Browser Cache with versioning) -->
    <link href="<?php echo BASE_URL; ?>assets/css/style.css?v=<?php echo @filemtime(__DIR__ . '/../assets/css/style.css') ?: '1.2.0'; ?>" rel="stylesheet">

    <!-- Preload Largest Contentful Paint Hero for Instant Render on Homepage -->
    <?php 
    $isHome = in_array(basename($_SERVER['PHP_SELF'] ?? ''), ['index.php', '']) && empty($_SERVER['QUERY_STRING']);
    if ($isHome): ?>
        <link rel="preload" as="image" href="<?php echo BASE_URL; ?>assets/img/slider1.webp" type="image/webp" fetchpriority="high">
    <?php endif; ?>
    
    <!-- Razorpay Checkout SDK (Deferred to prevent render blocking) -->
    <script src="https://checkout.razorpay.com/v1/checkout.js" defer></script>
    <script>const BASE_URL = "<?php echo BASE_URL; ?>";</script>
</head>


<body>

<?php if (!empty($_SESSION['impersonated_by_admin'])): ?>
    <div class="bg-warning text-dark py-2 px-3 fw-bold text-center border-bottom shadow-sm sticky-top" style="z-index: 9999;">
        <i class="bi bi-shield-exclamation me-1"></i> Admin Impersonation Mode: You are currently logged in as user <u><?php echo sanitizeInput($_SESSION['user_name'] ?? 'User'); ?></u> (#<?php echo intval($_SESSION['user_id'] ?? 0); ?>).
        <a href="admin/users.php?action=exit_impersonation" class="btn btn-dark btn-sm rounded-pill ms-2 px-3 fw-bold"><i class="bi bi-box-arrow-right me-1"></i> Return to Admin Panel</a>
    </div>
<?php endif; ?>

<!-- Top Notification Bar -->
<div class="bg-dark text-white py-1 px-3 text-center small border-bottom border-secondary">
    <div class="container d-flex flex-column flex-md-row align-items-center justify-content-between">
        <div class="mb-1 mb-md-0">
            <span class="text-white-50 fw-medium"><i class="bi bi-geo-alt-fill text-warning me-1"></i>Saran District's Digital Directory • Bihar</span>
        </div>
        <div>
            <a href="add-listing" class="text-warning fw-bold text-decoration-none"><i class="bi bi-plus-circle me-1"></i>List Your Business Free</a>
        </div>
    </div>
</div>

<!-- Main Navigation Bar -->
<nav class="navbar navbar-expand-lg sticky-top bg-white border-bottom shadow-sm py-2">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center me-4" href="./">
            <img src="assets/logo.png" alt="Saran Index Logo" width="46" height="46" class="me-2 rounded-2 shadow-sm" style="object-fit: contain;">
            <div class="d-none d-sm-block">
                <div class="fw-bold text-dark lh-1" style="font-size: 0.9rem;">Saran Index</div>
                <div class="text-muted" style="font-size: 0.7rem; font-weight: 500;">Connecting Saran Digitally</div>
            </div>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileOffcanvasMenu" aria-controls="mobileOffcanvasMenu" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse d-none d-lg-flex" id="mainNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 fw-semibold">
                <li class="nav-item">
                    <a class="nav-link text-dark px-3" href="./"><i class="bi bi-house-door me-1"></i>Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark px-3" href="blocks"><i class="bi bi-geo-alt me-1"></i>Blocks</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark px-3" href="village"><i class="bi bi-houses me-1"></i>Villages</a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-2">
                <?php if (isUserLoggedIn()): 
                    $headerUser = getLoggedInUser();
                    $headerCompletion = getUserProfileCompletionDetails($headerUser);
                ?>
                    <div class="dropdown">
                        <button class="btn btn-outline-primary dropdown-toggle rounded-pill px-3 py-1.5 btn-sm fw-bold d-flex align-items-center gap-1.5" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle"></i>
                            <span><?php echo htmlspecialchars($headerUser['full_name'] ?? 'Account'); ?></span>
                            <span class="badge <?php echo $headerCompletion['badge_class']; ?> rounded-pill" style="font-size: 0.68rem; padding: 2px 6px;"><?php echo $headerCompletion['percentage']; ?>%</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border rounded-3 mt-1 py-1" style="min-width: 210px;">
                            <li class="px-3 py-2 border-bottom bg-light">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <span class="extra-small fw-bold text-muted text-uppercase letter-spacing-1">Profile Strength</span>
                                    <span class="extra-small fw-bold text-<?php echo $headerCompletion['color']; ?>"><?php echo $headerCompletion['percentage']; ?>% (<?php echo $headerCompletion['level']; ?>)</span>
                                </div>
                                <div class="progress rounded-pill" style="height: 5px; background-color: #e2e8f0;">
                                    <div class="progress-bar <?php echo $headerCompletion['progress_class']; ?>" role="progressbar" style="width: <?php echo $headerCompletion['percentage']; ?>%"></div>
                                </div>
                            </li>
                            <li><a class="dropdown-item small py-2 d-flex align-items-center gap-2" href="dashboard"><i class="bi bi-speedometer2 text-primary"></i> Dashboard</a></li>
                            <li><a class="dropdown-item small py-2 d-flex align-items-center gap-2" href="my-listings"><i class="bi bi-list-stars text-warning"></i> My Listings</a></li>
                            <li><a class="dropdown-item small py-2 d-flex align-items-center gap-2" href="add-contact"><i class="bi bi-plus-circle text-primary"></i> Add New Listing</a></li>
                            <li><a class="dropdown-item small py-2 d-flex align-items-center gap-2" href="edit-profile"><i class="bi bi-person-gear text-secondary"></i> Edit Profile (<?php echo $headerCompletion['percentage']; ?>%)</a></li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li><a class="dropdown-item small py-2 d-flex align-items-center gap-2 text-dark" href="logout"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="login" class="btn btn-outline-primary rounded-pill px-3 py-1.5 btn-sm fw-bold" title="User Login">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Login
                    </a>
                <?php endif; ?>
                <?php
                if (!isset($langSwitchUrl)) {
                    $currentScript = basename($_SERVER['PHP_SELF'] ?? 'index.php');
                    $queryString = !empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '';
                    $targetHindiFile = __DIR__ . '/../hindi/' . $currentScript;

                    if (file_exists($targetHindiFile) && is_file($targetHindiFile)) {
                        $langSwitchUrl = 'hindi/' . $currentScript . $queryString;
                    } else {
                        $langSwitchUrl = 'hindi/';
                    }
                }
                ?>
                <a href="<?php echo htmlspecialchars($langSwitchUrl); ?>" class="btn btn-outline-warning text-dark border-warning rounded-pill px-3 py-1.5 btn-sm fw-bold">
                    <i class="bi bi-translate me-1"></i>हिन्दी
                </a>
                <a href="search" class="btn btn-outline-secondary rounded-pill px-3 py-2 btn-sm fw-semibold">
                    <i class="bi bi-search me-1"></i>Search Directory
                </a>
                <a href="add-listing" class="btn btn-primary rounded-pill px-4 py-2 btn-sm fw-bold shadow-sm">
                    <i class="bi bi-plus-lg me-1"></i>Add Listing
                </a>
            </div>
        </div>
    </div>
</nav>

<!-- Mobile Left-Side Offcanvas Drawer (outside sticky-top nav) -->
<div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="mobileOffcanvasMenu" aria-labelledby="mobileOffcanvasMenuLabel" style="width: 290px; max-width: 85vw;">
    <div class="offcanvas-header border-bottom bg-light">
        <div class="d-flex align-items-center" id="mobileOffcanvasMenuLabel">
            <img src="assets/logo.png" alt="Saran Index Logo" width="36" height="36" class="me-2 rounded-2">
            <div>
                <div class="fw-bold text-dark lh-1" style="font-size: 0.95rem;">Saran Index</div>
                <small class="text-muted" style="font-size: 0.7rem;">Saran Digital Directory</small>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column gap-2 p-3">
        <a class="btn btn-light text-start fw-semibold rounded-3 py-2 px-3" href="./"><i class="bi bi-house-door text-primary me-2"></i>Home</a>
        <a class="btn btn-light text-start fw-semibold rounded-3 py-2 px-3" href="blocks"><i class="bi bi-geo-alt text-primary me-2"></i>Blocks</a>
        <a class="btn btn-light text-start fw-semibold rounded-3 py-2 px-3" href="village"><i class="bi bi-houses text-primary me-2"></i>Villages</a>
        <a class="btn btn-light text-start fw-semibold rounded-3 py-2 px-3" href="railway-stations"><i class="bi bi-signpost-split text-primary me-2"></i>Railway Stations</a>
        <a class="btn btn-light text-start fw-semibold rounded-3 py-2 px-3" href="trains"><i class="bi bi-train-front text-primary me-2"></i>Trains</a>
        <a class="btn btn-light text-start fw-semibold rounded-3 py-2 px-3" href="radio"><i class="bi bi-broadcast text-warning me-2"></i>Local Radio</a>
        <a class="btn btn-light text-start fw-semibold rounded-3 py-2 px-3" href="in-media"><i class="bi bi-newspaper text-info me-2"></i>In Media</a>
        <hr class="my-2">
        <?php if (isUserLoggedIn()): ?>
            <a class="btn btn-outline-primary rounded-pill fw-bold" href="dashboard"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a>
            <a class="btn btn-outline-secondary rounded-pill fw-bold" href="my-listings"><i class="bi bi-list-stars me-1"></i>My Listings</a>
            <a class="btn btn-outline-secondary rounded-pill fw-bold" href="logout"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
        <?php else: ?>
            <a class="btn btn-outline-primary rounded-pill fw-bold" href="login"><i class="bi bi-box-arrow-in-right me-1"></i>Login</a>
        <?php endif; ?>
        <a href="<?php echo htmlspecialchars($langSwitchUrl); ?>" class="btn btn-outline-warning text-dark border-warning rounded-pill fw-bold">
            <i class="bi bi-translate me-1"></i>हिन्दी
        </a>
        <a href="search" class="btn btn-outline-secondary rounded-pill fw-semibold">
            <i class="bi bi-search me-1"></i>Search Directory
        </a>
        <a href="add-listing" class="btn btn-primary rounded-pill fw-bold shadow-sm">
            <i class="bi bi-plus-lg me-1"></i>Add Listing
        </a>
    </div>
</div>
