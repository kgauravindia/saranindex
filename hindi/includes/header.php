<?php
require_once __DIR__ . '/functions.php';

$page_title = $page_title ?? (APP_NAME . ' – सारण जिला डिजिटल निर्देशिका');
$meta_description = $meta_description ?? 'सारण इंडेक्स सारण जिले (छपरा, बिहार) की विश्वसनीय डिजिटल निर्देशिका है। सभी 20 प्रखंडों में सत्यापित स्थानीय व्यवसायों, वकीलों, डॉक्टरों, स्कूलों, सरकारी कार्यालयों और आपातकालीन सेवाओं की जानकारी प्राप्त करें।';
?>
<!DOCTYPE html>
<html lang="hi">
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
    <base href="<?php echo HINDI_BASE_URL; ?>">
    <title><?php echo sanitizeInput($page_title); ?></title>
    <meta name="description" content="<?php echo sanitizeInput($meta_description); ?>">
    <meta name="keywords" content="सारण इंडेक्स, छपरा निर्देशिका, सारण बिहार, छपरा डॉक्टर, छपरा वकील, सारण प्रखंड, आपातकालीन नंबर">
    
    <!-- DNS Prefetch & Resource Preconnects -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="dns-prefetch" href="https://fonts.googleapis.com">
    <link rel="dns-prefetch" href="https://cdn.jsdelivr.net">

    <!-- Google Fonts with display=swap for instantaneous FCP -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@600;700;800&display=swap" rel="stylesheet">
    
    <!-- Favicon & App Icons -->
    <link rel="icon" type="image/x-icon" href="<?php echo BASE_URL; ?>favicon.ico">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo BASE_URL; ?>assets/img/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo BASE_URL; ?>assets/img/favicon-16x16.png">
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo BASE_URL; ?>assets/img/apple-touch-icon.png">
    <link rel="manifest" href="<?php echo BASE_URL; ?>manifest.json">

    <!-- Canonical Tag & Multilingual Hreflang SEO -->
    <?php 
    $currentCanonical = getSiteCanonicalUrl($canonical_url ?? null, true); 
    ?>
    <link rel="canonical" href="<?php echo htmlspecialchars($currentCanonical); ?>">
<?php echo getSiteHreflangTags($currentCanonical); ?>

    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="<?php echo sanitizeInput($page_title); ?>">
    <meta property="og:description" content="<?php echo sanitizeInput($meta_description); ?>">
    <meta property="og:type" content="<?php echo !empty($og_type) ? htmlspecialchars($og_type) : 'website'; ?>">
    <meta property="og:url" content="<?php echo htmlspecialchars($currentCanonical); ?>">
    <meta property="og:image" content="<?php echo !empty($og_image) ? htmlspecialchars($og_image) : (BASE_URL . 'assets/logo.png'); ?>">
    <meta property="og:site_name" content="सारण इंडेक्स (Saran Index)">

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo sanitizeInput($page_title); ?>">
    <meta name="twitter:description" content="<?php echo sanitizeInput($meta_description); ?>">
    <meta name="twitter:image" content="<?php echo !empty($og_image) ? htmlspecialchars($og_image) : (BASE_URL . 'assets/logo.png'); ?>">

    <!-- Bootstrap 5 CSS & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    
    <!-- Custom Design System CSS (Leveraging Browser Cache with versioning) -->
    <link href="<?php echo BASE_URL; ?>assets/css/style.css?v=<?php echo @filemtime(__DIR__ . '/../../assets/css/style.css') ?: '1.2.0'; ?>" rel="stylesheet">

    <!-- Preload Largest Contentful Paint Hero for Instant Render on Homepage -->
    <?php 
    $isHome = in_array(basename($_SERVER['PHP_SELF'] ?? ''), ['index.php', '']) && empty($_SERVER['QUERY_STRING']);
    if ($isHome): ?>
        <link rel="preload" as="image" href="<?php echo BASE_URL; ?>assets/img/slider1.webp" type="image/webp" fetchpriority="high">
    <?php endif; ?>
    
    <!-- Razorpay Online Payment Checkout SDK (Deferred to prevent render blocking) -->
    <script src="https://checkout.razorpay.com/v1/checkout.js" defer></script>
    
    <script>
        const BASE_URL = "<?php echo BASE_URL; ?>";
        const HINDI_BASE_URL = "<?php echo HINDI_BASE_URL; ?>";
    </script>
</head>

<body>

<!-- Top Notification Bar -->
<div class="bg-dark text-white py-1 px-3 text-center small border-bottom border-secondary">
    <div class="container d-flex flex-column flex-md-row align-items-center justify-content-between">
        <div class="mb-1 mb-md-0">
            <span class="text-white-50 fw-medium"><i class="bi bi-geo-alt-fill text-warning me-1"></i>सारण जिला डिजिटल निर्देशिका • बिहार</span>
        </div>
        <div>
            <a href="add-listing" class="text-warning fw-bold text-decoration-none"><i class="bi bi-plus-circle me-1"></i>निःशुल्क लिस्टिंग जोड़ें</a>
        </div>
    </div>
</div>

<!-- Main Navigation Bar -->
<nav class="navbar navbar-expand-lg sticky-top bg-white border-bottom shadow-sm py-2">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center me-4" href="./">
            <img src="<?php echo BASE_URL; ?>assets/logo.png" alt="Saran Index Logo" height="46" class="me-2 rounded-2 shadow-sm" style="object-fit: contain;">
            <div class="d-none d-sm-block">
                <div class="fw-bold text-dark lh-1" style="font-size: 0.9rem;">सारण इंडेक्स</div>
                <div class="text-muted" style="font-size: 0.7rem; font-weight: 500;">सारण को डिजिटली जोड़ते हुए</div>
            </div>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileOffcanvasMenu" aria-controls="mobileOffcanvasMenu" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse d-none d-lg-flex" id="mainNavbar">
            <?php $headerMegaCategories = function_exists('getHeaderCategoriesWithSubcategories') ? getHeaderCategoriesWithSubcategories() : []; ?>
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 fw-semibold">
                <li class="nav-item">
                    <a class="nav-link text-dark px-3" href="./"><i class="bi bi-house-door me-1"></i>होम</a>
                </li>
                <?php if (!empty($headerMegaCategories)): ?>
                <li class="nav-item dropdown position-static">
                    <a class="nav-link dropdown-toggle text-dark px-3" href="categories" id="headerCatMegaToggle" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                        <i class="bi bi-grid me-1"></i>श्रेणियां
                    </a>
                    <div class="dropdown-menu mega-dropdown-menu p-0" aria-labelledby="headerCatMegaToggle">
                        <div class="p-3 border-bottom bg-light d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <div class="input-group input-group-sm" style="max-width: 340px;">
                                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                                <input type="text" class="form-control border-start-0" id="megaMenuSearchInput" placeholder="सभी श्रेणियां और उप-श्रेणियां खोजें...">
                            </div>
                            <a href="categories" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold">
                                सभी <?php echo count($headerMegaCategories); ?> श्रेणियां देखें <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                        <div class="row g-0">
                            <div class="col-4 mega-cat-list py-2" id="megaCatList">
                                <?php foreach ($headerMegaCategories as $idx => $mc):
                                    $mcLabel = !empty($mc['hindi_name']) ? $mc['hindi_name'] : $mc['name'];
                                ?>
                                    <button type="button"
                                            class="mega-cat-btn <?php echo $idx === 0 ? 'active' : ''; ?>"
                                            data-cat-pane="megaPane-<?php echo (int)$mc['id']; ?>">
                                        <span class="text-truncate"><i class="bi <?php echo sanitizeInput($mc['icon'] ?: 'bi-folder2'); ?> text-primary me-2"></i><?php echo sanitizeInput($mcLabel); ?></span>
                                        <span class="badge bg-light text-secondary border rounded-pill"><?php echo count($mc['subcategories']); ?></span>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                            <div class="col-8 mega-sub-grid p-3 bg-white">
                                <div id="megaSearchResultsPane" class="d-none">
                                    <div class="fw-bold text-dark small mb-2 pb-2 border-bottom">खोजी गई उप-श्रेणियां</div>
                                    <div class="row g-1" id="megaSearchResultsGrid"></div>
                                </div>
                                <?php foreach ($headerMegaCategories as $idx => $mc):
                                    $mcLabel = !empty($mc['hindi_name']) ? $mc['hindi_name'] : $mc['name'];
                                ?>
                                    <div class="mega-cat-pane <?php echo $idx === 0 ? '' : 'd-none'; ?>" id="megaPane-<?php echo (int)$mc['id']; ?>">
                                        <div class="d-flex align-items-center justify-content-between mb-2 pb-2 border-bottom">
                                            <a href="<?php echo getCategoryUrl($mc['slug']); ?>" class="fw-bold text-dark text-decoration-none">
                                                <i class="bi <?php echo sanitizeInput($mc['icon'] ?: 'bi-folder2'); ?> text-primary me-1"></i><?php echo sanitizeInput($mcLabel); ?>
                                            </a>
                                            <a href="<?php echo getCategoryUrl($mc['slug']); ?>" class="small text-primary fw-semibold text-decoration-none">
                                                सभी देखें <i class="bi bi-chevron-right"></i>
                                            </a>
                                        </div>
                                        <div class="row g-1">
                                            <?php foreach ($mc['subcategories'] as $msub):
                                                $msubLabel = !empty($msub['hindi_name']) ? $msub['hindi_name'] : $msub['name'];
                                            ?>
                                                <div class="col-md-4">
                                                    <a href="<?php echo getCategoryUrl($mc['slug'], $msub['slug']); ?>"
                                                       class="mega-sub-link text-truncate"
                                                       data-sub-label="<?php echo htmlspecialchars(strtolower($msub['name'] . ' ' . ($msub['hindi_name'] ?? '') . ' ' . $mc['name'] . ' ' . ($mc['hindi_name'] ?? '')), ENT_QUOTES); ?>">
                                                        <?php echo sanitizeInput($msubLabel); ?>
                                                    </a>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </li>
                <?php endif; ?>
                <li class="nav-item">
                    <a class="nav-link text-dark px-3" href="blocks"><i class="bi bi-geo-alt me-1"></i>प्रखंड</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark px-3" href="village"><i class="bi bi-houses me-1"></i>गाँव</a>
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
                            <span><?php echo htmlspecialchars($headerUser['full_name'] ?? 'खाता'); ?></span>
                            <span class="badge <?php echo $headerCompletion['badge_class']; ?> rounded-pill" style="font-size: 0.68rem; padding: 2px 6px;"><?php echo $headerCompletion['percentage']; ?>%</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border rounded-3 mt-1 py-1" style="min-width: 210px;">
                            <li class="px-3 py-2 border-bottom bg-light">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <span class="extra-small fw-bold text-muted text-uppercase letter-spacing-1">प्रोफ़ाइल मजबूती</span>
                                    <span class="extra-small fw-bold text-<?php echo $headerCompletion['color']; ?>"><?php echo $headerCompletion['percentage']; ?>% (<?php echo $headerCompletion['level_hi']; ?>)</span>
                                </div>
                                <div class="progress rounded-pill" style="height: 5px; background-color: #e2e8f0;">
                                    <div class="progress-bar <?php echo $headerCompletion['progress_class']; ?>" role="progressbar" style="width: <?php echo $headerCompletion['percentage']; ?>%"></div>
                                </div>
                            </li>
                            <li><a class="dropdown-item small py-2 d-flex align-items-center gap-2" href="dashboard"><i class="bi bi-speedometer2 text-primary"></i> डैशबोर्ड</a></li>
                            <li><a class="dropdown-item small py-2 d-flex align-items-center gap-2" href="my-listings"><i class="bi bi-list-stars text-warning"></i> मेरी लिस्टिंग्स</a></li>
                            <li><a class="dropdown-item small py-2 d-flex align-items-center gap-2" href="add-contact"><i class="bi bi-plus-circle text-primary"></i> नई लिस्टिंग जोड़ें</a></li>
                            <li><a class="dropdown-item small py-2 d-flex align-items-center gap-2" href="edit-profile"><i class="bi bi-person-gear text-secondary"></i> प्रोफ़ाइल बदलें (<?php echo $headerCompletion['percentage']; ?>%)</a></li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li><a class="dropdown-item small py-2 d-flex align-items-center gap-2 text-dark" href="logout"><i class="bi bi-box-arrow-right"></i> लॉगआउट</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="login" class="btn btn-outline-primary rounded-pill px-3 py-1.5 btn-sm fw-bold" title="उपयोगकर्ता लॉगिन">
                        <i class="bi bi-box-arrow-in-right me-1"></i>लॉगिन
                    </a>
                <?php endif; ?>
                <?php
                if (!isset($langSwitchUrl)) {
                    $currentScript = basename($_SERVER['PHP_SELF'] ?? 'index.php');
                    $queryString = !empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '';
                    $targetEnglishFile = __DIR__ . '/../../' . $currentScript;

                    if (file_exists($targetEnglishFile) && is_file($targetEnglishFile)) {
                        $langSwitchUrl = '../' . $currentScript . $queryString;
                    } else {
                        $langSwitchUrl = '../';
                    }
                }
                ?>
                <a href="<?php echo htmlspecialchars($langSwitchUrl); ?>" class="btn btn-outline-primary rounded-pill px-3 py-1.5 btn-sm fw-bold" title="Switch to English Website">
                    <i class="bi bi-globe me-1"></i>English
                </a>
                <a href="search" class="btn btn-outline-secondary rounded-pill px-3 py-2 btn-sm fw-semibold">
                    <i class="bi bi-search me-1"></i>निर्देशिका खोजें
                </a>
                <a href="add-listing" class="btn btn-primary rounded-pill px-4 py-2 btn-sm fw-bold shadow-sm">
                    <i class="bi bi-plus-lg me-1"></i>लिस्टिंग जोड़ें
                </a>
            </div>
        </div>
    </div>
</nav>

<!-- Mobile Left-Side Offcanvas Drawer (outside sticky-top nav) -->
<div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="mobileOffcanvasMenu" aria-labelledby="mobileOffcanvasMenuLabel" style="width: 290px; max-width: 85vw;">
    <div class="offcanvas-header border-bottom bg-light">
        <div class="d-flex align-items-center" id="mobileOffcanvasMenuLabel">
            <img src="<?php echo BASE_URL; ?>assets/logo.png" alt="Saran Index Logo" width="36" height="36" class="me-2 rounded-2">
            <div>
                <div class="fw-bold text-dark lh-1" style="font-size: 0.95rem;">सारण इंडेक्स</div>
                <small class="text-muted" style="font-size: 0.7rem;">सारण डिजिटल निर्देशिका</small>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column gap-2 p-3">
        <a class="btn btn-light text-start fw-semibold rounded-3 py-2 px-3" href="./"><i class="bi bi-house-door text-primary me-2"></i>होम</a>
        <?php if (!empty($headerMegaCategories)): ?>
        <button class="btn btn-light text-start fw-semibold rounded-3 py-2 px-3 d-flex align-items-center justify-content-between" type="button" data-bs-toggle="collapse" data-bs-target="#mobileCatsCollapse" aria-expanded="false">
            <span><i class="bi bi-grid text-primary me-2"></i>श्रेणियां (<?php echo count($headerMegaCategories); ?>)</span>
            <i class="bi bi-chevron-down small"></i>
        </button>
        <div class="collapse" id="mobileCatsCollapse">
            <div class="border rounded-3 p-2 bg-light d-flex flex-column gap-1" style="max-height: 280px; overflow-y: auto;">
                <?php foreach ($headerMegaCategories as $mc):
                    $mcLabel = !empty($mc['hindi_name']) ? $mc['hindi_name'] : $mc['name'];
                ?>
                    <div class="border-bottom pb-1">
                        <div class="d-flex align-items-center justify-content-between">
                            <a href="<?php echo getCategoryUrl($mc['slug']); ?>" class="small fw-bold text-dark text-decoration-none py-1 px-1 text-truncate">
                                <i class="bi <?php echo sanitizeInput($mc['icon'] ?: 'bi-folder2'); ?> text-primary me-1"></i><?php echo sanitizeInput($mcLabel); ?>
                            </a>
                            <?php if (!empty($mc['subcategories'])): ?>
                            <button class="btn btn-sm btn-link text-secondary p-0 px-1" type="button" data-bs-toggle="collapse" data-bs-target="#mobSub-<?php echo (int)$mc['id']; ?>" aria-label="उप-श्रेणियां देखें">
                                <i class="bi bi-plus-lg small"></i>
                            </button>
                            <?php endif; ?>
                        </div>
                        <?php if (!empty($mc['subcategories'])): ?>
                        <div class="collapse ps-3" id="mobSub-<?php echo (int)$mc['id']; ?>">
                            <?php foreach ($mc['subcategories'] as $msub):
                                $msubLabel = !empty($msub['hindi_name']) ? $msub['hindi_name'] : $msub['name'];
                            ?>
                                <a href="<?php echo getCategoryUrl($mc['slug'], $msub['slug']); ?>" class="d-block small text-secondary text-decoration-none py-1 text-truncate">
                                    • <?php echo sanitizeInput($msubLabel); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
        <a class="btn btn-light text-start fw-semibold rounded-3 py-2 px-3" href="blocks"><i class="bi bi-geo-alt text-primary me-2"></i>प्रखंड</a>
        <a class="btn btn-light text-start fw-semibold rounded-3 py-2 px-3" href="village"><i class="bi bi-houses text-primary me-2"></i>गाँव</a>
        <a class="btn btn-light text-start fw-semibold rounded-3 py-2 px-3" href="railway-stations"><i class="bi bi-signpost-split text-primary me-2"></i>रेलवे स्टेशन</a>
        <a class="btn btn-light text-start fw-semibold rounded-3 py-2 px-3" href="radio"><i class="bi bi-broadcast text-warning me-2"></i>स्थानीय रेडियो</a>
        <a class="btn btn-light text-start fw-semibold rounded-3 py-2 px-3" href="in-media"><i class="bi bi-newspaper text-info me-2"></i>मीडिया में</a>
        <hr class="my-2">
        <?php if (isUserLoggedIn()): ?>
            <a class="btn btn-outline-primary rounded-pill fw-bold" href="dashboard"><i class="bi bi-speedometer2 me-1"></i>डैशबोर्ड</a>
            <a class="btn btn-outline-secondary rounded-pill fw-bold" href="my-listings"><i class="bi bi-list-stars me-1"></i>मेरी लिस्टिंग्स</a>
            <a class="btn btn-outline-secondary rounded-pill fw-bold" href="logout"><i class="bi bi-box-arrow-right me-1"></i>लॉगआउट</a>
        <?php else: ?>
            <a class="btn btn-outline-primary rounded-pill fw-bold" href="login"><i class="bi bi-box-arrow-in-right me-1"></i>लॉगिन</a>
        <?php endif; ?>
        <a href="<?php echo htmlspecialchars($langSwitchUrl); ?>" class="btn btn-outline-primary rounded-pill fw-bold">
            <i class="bi bi-globe me-1"></i>English
        </a>
        <a href="search" class="btn btn-outline-secondary rounded-pill fw-semibold">
            <i class="bi bi-search me-1"></i>निर्देशिका खोजें
        </a>
        <a href="add-listing" class="btn btn-primary rounded-pill fw-bold shadow-sm">
            <i class="bi bi-plus-lg me-1"></i>लिस्टिंग जोड़ें
        </a>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const btns = document.querySelectorAll('#megaCatList .mega-cat-btn');
    const panes = document.querySelectorAll('.mega-cat-pane');
    const searchInput = document.getElementById('megaMenuSearchInput');
    const searchPane = document.getElementById('megaSearchResultsPane');
    const searchGrid = document.getElementById('megaSearchResultsGrid');

    function activatePane(paneId, btn) {
        if (searchInput && searchInput.value.trim() !== '') return;
        btns.forEach(b => b.classList.remove('active'));
        panes.forEach(p => p.classList.add('d-none'));
        if (btn) btn.classList.add('active');
        const target = document.getElementById(paneId);
        if (target) target.classList.remove('d-none');
    }

    btns.forEach(btn => {
        btn.addEventListener('mouseenter', () => activatePane(btn.getAttribute('data-cat-pane'), btn));
        btn.addEventListener('click', () => {
            if (searchInput) {
                searchInput.value = '';
                if (searchPane) searchPane.classList.add('d-none');
            }
            activatePane(btn.getAttribute('data-cat-pane'), btn);
        });
    });

    if (searchInput && searchPane && searchGrid) {
        const allSubLinks = Array.from(document.querySelectorAll('.mega-cat-pane .mega-sub-link'));
        searchInput.addEventListener('input', function () {
            const q = this.value.trim().toLowerCase();
            if (!q) {
                searchPane.classList.add('d-none');
                searchGrid.innerHTML = '';
                const activeBtn = document.querySelector('#megaCatList .mega-cat-btn.active') || btns[0];
                if (activeBtn) activatePane(activeBtn.getAttribute('data-cat-pane'), activeBtn);
                return;
            }
            panes.forEach(p => p.classList.add('d-none'));
            searchPane.classList.remove('d-none');
            const matches = allSubLinks.filter(a => (a.getAttribute('data-sub-label') || '').includes(q)).slice(0, 60);
            searchGrid.innerHTML = matches.length
                ? matches.map(a => `<div class="col-md-4"><a href="${a.getAttribute('href')}" class="mega-sub-link text-truncate">${a.textContent}</a></div>`).join('')
                : '<div class="col-12 small text-muted py-2">कोई उप-श्रेणी नहीं मिली।</div>';
        });
    }
});
</script>
