<?php
require_once __DIR__ . '/includes/functions.php';

$q = isset($_GET['q']) ? sanitizeInput($_GET['q']) : '';
$category_slug = isset($_GET['category']) ? sanitizeInput($_GET['category']) : '';
$sub_slug = isset($_GET['sub']) ? sanitizeInput($_GET['sub']) : '';
$block_slug = isset($_GET['block']) ? sanitizeInput($_GET['block']) : '';

$page_title = "Search Directory – Saran Index";
if (!empty($q)) {
    $page_title = "Search results for '$q' – Saran Index";
}

require_once __DIR__ . '/includes/header.php';

$blocks = getBlocks();
$categories = getCategories();
$allSubcategories = getAllSubcategories();
$listings = getListings($q, $category_slug, $block_slug, 50, 0, $sub_slug);
$censusVillages = !empty($q) ? getCensusVillages($block_slug, $q, 6, 0) : [];
$userResults = !empty($q) ? searchUsersByHandleOrName($q, 6) : [];
$stationResults = !empty($q) ? searchRailwayStations($q, 6) : [];
$trainResults = !empty($q) ? searchTrains($q, 12) : [];

if (!empty($q)) {
    $totalResultsFound = count($listings) + count($censusVillages) + count($userResults) + count($stationResults) + count($trainResults);
    logSearchQuery($q, $totalResultsFound, 'web', $block_slug, $category_slug);
}
?>

<div class="bg-dark text-white py-4">
    <div class="container">
        <h1 class="fw-bold font-heading mb-2 fs-3">Directory Search</h1>
        <p class="text-white-50 small mb-0">Search local businesses, advocates, doctors, schools, and government offices in Saran District.</p>
    </div>
</div>

<div class="container py-4">
    <!-- Filter Bar -->
    <div class="bg-white p-3.5 rounded-4 shadow-sm border mb-4">
        <form action="search.php" method="GET" class="row g-3 align-items-end">
            <div class="col-lg-3 col-md-6">
                <label class="form-label small fw-bold text-muted mb-1">Search Keywords</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="q" class="form-control border-start-0 bg-light" placeholder="e.g. Doctor, Advocate, Hospital, School..." value="<?php echo sanitizeInput($q); ?>">
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <label class="form-label small fw-bold text-muted mb-1">Category</label>
                <select name="category" id="categorySelect" class="form-select bg-light">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo sanitizeInput($cat['slug']); ?>" <?php echo ($category_slug === $cat['slug']) ? 'selected' : ''; ?>>
                            <?php echo sanitizeInput($cat['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-lg-3 col-md-6">
                <label class="form-label small fw-bold text-muted mb-1">Subcategory</label>
                <select name="sub" id="subCategorySelect" class="form-select bg-light">
                    <option value="">All Subcategories</option>
                    <?php foreach ($allSubcategories as $sc): ?>
                        <option value="<?php echo sanitizeInput($sc['slug']); ?>" data-category="<?php echo sanitizeInput($sc['category_slug']); ?>" <?php echo ($sub_slug === $sc['slug']) ? 'selected' : ''; ?>>
                            <?php echo sanitizeInput($sc['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-lg-3 col-md-6">
                <label class="form-label small fw-bold text-muted mb-1">Select Block</label>
                <select name="block" class="form-select bg-light">
                    <option value="">All 20 Saran Blocks</option>
                    <?php foreach ($blocks as $blk): ?>
                        <option value="<?php echo sanitizeInput($blk['slug']); ?>" <?php echo ($block_slug === $blk['slug']) ? 'selected' : ''; ?>>
                            <?php echo sanitizeInput($blk['block_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-12 d-flex justify-content-end gap-2 pt-1 border-top mt-3">
                <a href="search.php" class="btn btn-light border px-4 rounded-3 fw-bold small text-muted">Reset Filters</a>
                <button type="submit" class="btn btn-primary px-4 rounded-3 fw-bold small"><i class="bi bi-funnel-fill me-1"></i>Apply Filters</button>
            </div>
        </form>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const catSelect = document.getElementById('categorySelect');
        const subSelect = document.getElementById('subCategorySelect');
        
        function filterSubcategories() {
            const selectedCat = catSelect.value;
            const subOptions = subSelect.querySelectorAll('option');
            
            subOptions.forEach(opt => {
                if (opt.value === '') {
                    opt.style.display = 'block';
                    return;
                }
                const optCat = opt.getAttribute('data-category');
                if (!selectedCat || optCat === selectedCat) {
                    opt.style.display = 'block';
                } else {
                    opt.style.display = 'none';
                    if (opt.selected) {
                        subSelect.value = '';
                    }
                }
            });
        }
        
        if (catSelect && subSelect) {
            catSelect.addEventListener('change', filterSubcategories);
            filterSubcategories();
        }
    });
    </script>

    <!-- Search Results Header -->
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h5 class="fw-bold font-heading mb-0 text-dark">
            Found <?php echo count($listings); ?> verified listings
            <?php if (!empty($q)): ?> for "<span class="text-primary"><?php echo sanitizeInput($q); ?></span>"<?php endif; ?>
        </h5>
        <a href="search.php" class="btn btn-sm btn-link text-muted text-decoration-none">Clear Filters</a>
    </div>

    <!-- User Profile Matches (@username) -->
    <?php if (!empty($userResults)): ?>
        <div class="mb-4 p-4 bg-white rounded-4 border shadow-sm">
            <h5 class="fw-bold text-dark mb-3 font-heading">
                <i class="bi bi-person-badge-fill text-primary me-2"></i> User Profile Matches (<?php echo count($userResults); ?>)
            </h5>
            <div class="row g-3">
                <?php foreach ($userResults as $uRes): 
                    $uHandle = !empty($uRes['username_handle']) ? $uRes['username_handle'] : ('@user' . $uRes['id']);
                    $uProfileUrl = (strpos($uHandle, '@') === 0) ? strtolower($uHandle) : ('@' . strtolower($uHandle));
                ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="p-3 bg-light rounded-3 border d-flex align-items-center justify-content-between gap-3 h-100">
                            <div class="d-flex align-items-center gap-2.5 overflow-hidden">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold fs-5 flex-shrink-0" style="width: 44px; height: 44px;">
                                    <?php echo strtoupper(substr($uRes['full_name'], 0, 1)); ?>
                                </div>
                                <div class="overflow-hidden">
                                    <a href="<?php echo htmlspecialchars($uProfileUrl); ?>" class="fw-bold text-dark text-decoration-none d-block text-truncate">
                                        <?php echo htmlspecialchars($uRes['full_name']); ?>
                                    </a>
                                    <div class="badge bg-primary-subtle text-primary fw-semibold small px-2 py-0.5 rounded-pill mb-1">
                                        <?php echo htmlspecialchars($uHandle); ?>
                                    </div>
                                    <small class="text-muted d-block text-truncate">
                                        <?php echo htmlspecialchars($uRes['designation'] ?: ($uRes['business_name'] ?: 'Verified Professional')); ?>
                                    </small>
                                </div>
                            </div>
                            <a href="<?php echo htmlspecialchars($uProfileUrl); ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 flex-shrink-0 fw-semibold">
                                View Profile
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Matching Railway Stations -->
    <?php if (!empty($stationResults)): ?>
        <div class="mb-4 p-4 bg-white rounded-4 border shadow-sm">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="fw-bold text-dark mb-0 font-heading">
                    <i class="bi bi-signpost-split-fill text-danger me-2"></i> Matching Railway Stations (<?php echo count($stationResults); ?>)
                </h5>
                <a href="railway-stations" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                    All Railway Stations <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="row g-3">
                <?php foreach ($stationResults as $st): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="p-3 bg-light rounded-3 border d-flex align-items-center justify-content-between gap-2 h-100">
                            <div class="overflow-hidden">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <span class="badge bg-dark text-white font-monospace"><?php echo htmlspecialchars($st['code']); ?></span>
                                    <span class="badge <?php echo $st['zone'] === 'ECR' ? 'bg-primary-subtle text-primary' : 'bg-success-subtle text-success'; ?> rounded-pill small"><?php echo htmlspecialchars($st['zone']); ?></span>
                                </div>
                                <a href="<?php echo htmlspecialchars(getRailwayStationUrl($st)); ?>" class="fw-bold text-primary text-decoration-none d-block text-truncate"><?php echo htmlspecialchars($st['name']); ?></a>
                                <div class="text-muted small text-truncate"><?php echo htmlspecialchars($st['name_hi']); ?> • <?php echo htmlspecialchars($st['block_name']); ?></div>
                            </div>
                            <a href="trains?station=<?php echo urlencode($st['code']); ?>" class="btn btn-sm btn-primary rounded-pill px-3 flex-shrink-0 fw-semibold">
                                Trains
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Matching Trains -->
    <?php if (!empty($trainResults)): ?>
        <div class="mb-4 p-4 bg-white rounded-4 border shadow-sm">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="fw-bold text-dark mb-0 font-heading">
                    <i class="bi bi-train-front-fill text-primary me-2"></i> Matching Trains (<?php echo count($trainResults); ?>)
                </h5>
                <a href="trains" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                    All Trains &amp; Timetable <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="row g-3">
                <?php foreach ($trainResults as $tr): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="p-3 bg-light rounded-3 border h-100 d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                                    <a href="<?php echo htmlspecialchars(getTrainUrl($tr)); ?>" class="text-decoration-none fw-bold">
                                        <span class="badge bg-dark text-white font-monospace me-1"><?php echo htmlspecialchars($tr['train_no']); ?></span>
                                        <span class="text-primary"><?php echo htmlspecialchars($tr['train_name']); ?></span>
                                    </a>
                                    <span class="badge bg-primary-subtle text-primary rounded-pill small"><?php echo htmlspecialchars($tr['train_type']); ?></span>
                                </div>
                                <div class="small text-secondary mb-1">
                                    <?php echo htmlspecialchars($tr['origin_station']); ?> <i class="bi bi-arrow-right text-primary"></i> <?php echo htmlspecialchars($tr['dest_station']); ?>
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-between pt-2 border-top mt-2 small">
                                <span class="text-muted text-truncate">Stops: <strong><?php echo htmlspecialchars($tr['saran_stations'] ?: 'Saran'); ?></strong></span>
                                <a href="<?php echo htmlspecialchars(getTrainUrl($tr)); ?>" class="btn btn-sm btn-outline-primary rounded-pill px-2.5 py-0.5 fw-semibold flex-shrink-0">Details</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Census 2011 Villages Match Section -->
    <?php if (!empty($censusVillages)): ?>
        <div class="mb-5 p-4 bg-primary-subtle rounded-4 border border-primary-subtle">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="fw-bold text-primary mb-0 font-heading">
                    <i class="bi bi-geo-alt-fill me-2"></i> Matching Census 2011 Villages (<?php echo count($censusVillages); ?>)
                </h5>
                <a href="village.php?search=<?php echo urlencode($q); ?>" class="btn btn-sm btn-primary rounded-pill px-3">
                    View All Village Results <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="row g-3">
                <?php foreach ($censusVillages as $cv): 
                    $cvSlug = !empty($cv['unique_slug']) ? $cv['unique_slug'] : $cv['town_village_code'];
                ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white h-100">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <span class="badge bg-primary text-white rounded-pill fs-7"><?php echo sanitizeInput($cv['block_name']); ?> Block</span>
                                <span class="text-muted fs-7">Code: <?php echo sanitizeInput($cv['town_village_code']); ?></span>
                            </div>
                            <h6 class="fw-bold text-dark mb-1">
                                <a href="<?php echo getVillageUrl($cvSlug); ?>" class="text-dark text-decoration-none hover-primary">
                                    <?php echo sanitizeInput($cv['name']); ?>
                                </a>
                                <?php if (!empty($cv['name_hindi'])): ?>
                                    <span class="text-muted font-hindi fw-normal"> (<?php echo sanitizeInput($cv['name_hindi']); ?>)</span>
                                <?php endif; ?>
                            </h6>
                            <div class="d-flex justify-content-between text-muted fs-7 mt-2">
                                <span>Population: <strong><?php echo number_format($cv['pop_tot']); ?></strong></span>
                                <span>Households: <strong><?php echo number_format($cv['households']); ?></strong></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Listings Grid -->
    <div class="row g-4">
        <?php if (!empty($listings)): ?>
            <?php foreach ($listings as $item): ?>
                <div class="col-lg-6">
                    <?php echo renderListingCard($item); ?>
                </div>
            <?php endforeach; ?>
        <?php elseif (empty($stationResults) && empty($trainResults) && empty($censusVillages) && empty($userResults)): ?>
            <div class="col-12">
                <div class="text-center py-5 bg-white rounded-4 border">
                    <i class="bi bi-search text-muted display-3 mb-3 d-block"></i>
                    <h4 class="fw-bold text-dark mb-2">No Directory Listings Found</h4>
                    <p class="text-muted mb-4" style="max-width: 460px; margin: 0 auto;">We couldn't find any listings matching your search filters. Try searching for a broader term like 'Doctor' or 'Chapra'.</p>
                    <a href="add-contact.php" class="btn btn-warning rounded-pill px-4 py-2 fw-bold text-dark">
                        <i class="bi bi-plus-circle me-1"></i>Be the First to Add a Listing
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
