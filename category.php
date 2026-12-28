<?php
require_once __DIR__ . '/includes/functions.php';

$slug = isset($_GET['slug']) ? sanitizeInput($_GET['slug']) : 'business-services';
$sub_slug = isset($_GET['sub']) ? sanitizeInput($_GET['sub']) : '';

$categories = getCategories();
$selected_category = null;

foreach ($categories as $cat) {
    if ($cat['slug'] === $slug) {
        $selected_category = $cat;
        break;
    }
}

if (!$selected_category) {
    $selected_category = $categories[0];
}

$subcategories = getSubcategoriesByCategoryId($selected_category['id']);
$selected_subcategory = null;
if (!empty($sub_slug)) {
    foreach ($subcategories as $sc) {
        if ($sc['slug'] === $sub_slug) {
            $selected_subcategory = $sc;
            break;
        }
    }
}

// Split subcategories into Professionals and Business groups
$prof_subcategories = [];
$biz_subcategories = [];

foreach ($subcategories as $sc) {
    if (isset($sc['type']) && $sc['type'] === 'BUSINESS') {
        $biz_subcategories[] = $sc;
    } else {
        $prof_subcategories[] = $sc;
    }
}

$title_suffix = $selected_subcategory ? " - " . $selected_subcategory['name'] : "";
$page_title = $selected_category['name'] . $title_suffix . " in Saran District – Saran Index";
$meta_description = "Find verified " . $selected_category['name'] . " across Chapra and all 20 blocks of Saran District. Explore top professionals, businesses, contact numbers, addresses, and WhatsApp details.";
$meta_keywords = getCategoryMetaKeywords($selected_category, $subcategories);

require_once __DIR__ . '/includes/header.php';

$listings = getListings('', $selected_category['slug'], '', 50, 0, $sub_slug);
$blocks = getBlocks();
?>

<?php
$schemaItems = [];
$pos = 1;
foreach ($listings as $lItem) {
    if ($pos > 30) break;
    $schemaItems[] = [
        '@type' => 'ListItem',
        'position' => $pos++,
        'name' => $lItem['title'],
        'url' => getSiteCanonicalUrl('listing/' . $lItem['slug'], false)
    ];
}
$itemListSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'ItemList',
    'name' => $selected_category['name'] . ' in Saran District',
    'description' => $meta_description,
    'numberOfItems' => count($listings),
    'itemListElement' => $schemaItems
];
?>
<!-- SEO Schema.org Structured Data -->
<script type="application/ld+json">
<?php echo json_encode($itemListSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); ?>
</script>

<!-- Category Hero Banner -->
<div class="bg-primary text-white py-4 py-md-5 text-center position-relative shadow-sm" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #1d4ed8 100%) !important;">
    <div class="container px-3">
        <div class="d-inline-flex align-items-center bg-white text-primary fw-bold px-3 py-1 rounded-pill mb-2 shadow-sm fs-7">
            <i class="bi <?php echo sanitizeInput($selected_category['icon']); ?> me-1.5"></i><?php echo sanitizeInput($selected_category['section']); ?> VERTICAL
        </div>
        <h1 class="fw-bolder font-heading text-white display-6 mb-1 text-wrap"><?php echo sanitizeInput($selected_subcategory ? $selected_subcategory['name'] : $selected_category['name']); ?></h1>
        <div class="lead text-white-50 fs-6 mb-0">Browse verified <?php echo sanitizeInput($selected_subcategory ? ($selected_subcategory['name'] . ' (' . $selected_category['name'] . ')') : $selected_category['name']); ?> listings in Saran District</div>
    </div>
</div>

<div class="container py-3 py-md-4">
    <!-- Subcategories Section - Minimized by default -->
    <?php if (!empty($subcategories)): ?>
        <div class="card border shadow-sm rounded-4 p-3 p-md-4 mb-3 bg-white">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="fw-bold text-dark fs-6">
                        <i class="bi bi-grid-3x3-gap-fill me-1 text-primary"></i>Subcategories in <?php echo sanitizeInput($selected_category['name']); ?>
                    </span>
                    <span class="badge bg-primary-subtle text-primary rounded-pill fw-semibold"><?php echo count($subcategories); ?> Total</span>
                </div>
                
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <button class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1 fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#catSubcategoriesCollapse" aria-expanded="false" aria-controls="catSubcategoriesCollapse">
                        <i class="bi bi-chevron-down me-1"></i>Show Subcategories
                    </button>
                    <a href="<?php echo 'hindi/' . getCategoryUrl($selected_category['slug'], $sub_slug); ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-1 fw-semibold">
                        <i class="bi bi-translate me-1"></i>हिंदी
                    </a>
                    <?php if ($selected_subcategory): ?>
                        <a href="<?php echo getCategoryUrl($selected_category['slug']); ?>" class="btn btn-sm btn-primary rounded-pill px-3 py-1 fw-semibold"><i class="bi bi-x-circle me-1"></i>Clear Filter</a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="collapse mt-3 pt-3 border-top" id="catSubcategoriesCollapse">
                <!-- All Category Listings Reset Button -->
                <div class="mb-3">
                    <a href="<?php echo getCategoryUrl($selected_category['slug']); ?>" class="btn btn-sm rounded-pill <?php echo empty($sub_slug) ? 'btn-primary' : 'btn-light border'; ?> px-3 py-1 fw-semibold me-2 mb-2">
                        <i class="bi bi-collection me-1"></i>All <?php echo sanitizeInput($selected_category['name']); ?> Listings
                    </a>
                </div>

                <!-- SECTION 1: Professionals & Skilled Personnel -->
                <?php if (!empty($prof_subcategories)): ?>
                    <div class="subcat-group mb-3">
                        <div class="fw-bold text-primary small mb-2 d-flex align-items-center gap-2">
                            <i class="bi bi-person-workspace text-primary"></i>
                            <span>1. Professionals & Skilled Personnel</span>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach ($prof_subcategories as $sub): ?>
                                <a href="<?php echo getCategoryUrl($selected_category['slug'], $sub['slug']); ?>" 
                                   class="badge rounded-pill <?php echo ($sub_slug === $sub['slug']) ? 'bg-primary text-white shadow-sm' : 'bg-light text-dark border hover-border-primary'; ?> px-3 py-2 text-decoration-none fw-semibold transition-all">
                                    <?php echo sanitizeInput($sub['name']); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- SECTION 2: Businesses & Establishments -->
                <?php if (!empty($biz_subcategories)): ?>
                    <div class="subcat-group">
                        <div class="fw-bold text-dark small mb-2 d-flex align-items-center gap-2">
                            <i class="bi bi-building-gear text-secondary"></i>
                            <span>2. Businesses & Establishments</span>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach ($biz_subcategories as $sub): ?>
                                <a href="<?php echo getCategoryUrl($selected_category['slug'], $sub['slug']); ?>" 
                                   class="badge rounded-pill <?php echo ($sub_slug === $sub['slug']) ? 'bg-primary text-white shadow-sm' : 'bg-light text-dark border hover-border-primary'; ?> px-3 py-2 text-decoration-none fw-semibold transition-all">
                                    <?php echo sanitizeInput($sub['name']); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Category Description Paragraph Card - Minimized by default -->
    <?php $catParagraph = generateCategoryParagraph($selected_category, $subcategories, false); ?>
    <?php if (!empty($catParagraph)): ?>
        <div class="card border shadow-sm rounded-4 p-3 p-md-4 mb-4 bg-light border-start border-primary border-4">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-info-circle-fill text-primary fs-5"></i>
                    <h3 class="fw-bold text-dark fs-6 mb-0 font-heading">
                        About <?php echo sanitizeInput($selected_category['name']); ?> in Saran District
                    </h3>
                </div>
                <button class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1 fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#catAboutCollapse" aria-expanded="false" aria-controls="catAboutCollapse">
                    <i class="bi bi-chevron-down me-1"></i>Read Info
                </button>
            </div>
            <div class="collapse mt-3 pt-2 border-top" id="catAboutCollapse">
                <div class="text-secondary small mb-0" style="line-height: 1.6;">
                    <?php echo $catParagraph; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php
    $isRailSubcat = ($slug === 'transport' && $sub_slug === 'railway-stations');
    $railStations = ($isRailSubcat && function_exists('getRailwayStations')) ? getRailwayStations() : [];
    $totalEntriesCount = count($listings) + count($railStations);
    ?>

    <!-- Selected Filter Title Bar -->
    <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
        <h2 class="fw-bold text-dark fs-5 mb-0">
            <?php if ($selected_subcategory): ?>
                <?php echo sanitizeInput($selected_subcategory['name']); ?>
            <?php else: ?>
                All <?php echo sanitizeInput($selected_category['name']); ?> Listings
            <?php endif; ?>
        </h2>
        <div class="d-flex align-items-center gap-2">
            <?php if ($isRailSubcat): ?>
                <a href="railway-stations" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold">
                    <i class="bi bi-table me-1"></i>Full Station Table
                </a>
            <?php endif; ?>
            <span class="text-muted small fw-medium"><?php echo $totalEntriesCount; ?> verified entries</span>
        </div>
    </div>

    <!-- Listings Grid -->
    <div class="row g-3 g-md-4">
        <?php if (!empty($railStations)): ?>
            <?php foreach ($railStations as $st): ?>
                <div class="col-12 col-md-6">
                    <div class="card border shadow-sm rounded-4 p-3 p-md-4 bg-white h-100 hover-lift d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                <span class="badge bg-dark text-white font-monospace px-2 py-1"><?php echo htmlspecialchars($st['code']); ?></span>
                                <span class="badge bg-primary-subtle text-primary rounded-pill px-2 py-1 fw-semibold small"><?php echo htmlspecialchars($st['zone']); ?> • <?php echo htmlspecialchars($st['division']); ?></span>
                            </div>
                            <h3 class="h5 fw-bold font-heading text-dark mb-1">
                                <a href="<?php echo htmlspecialchars(getRailwayStationUrl($st)); ?>" class="text-dark text-decoration-none">
                                    <?php echo htmlspecialchars($st['name']); ?>
                                </a>
                            </h3>
                            <?php if (!empty($st['name_hi'])): ?>
                                <div class="text-muted small mb-2"><?php echo htmlspecialchars($st['name_hi']); ?> • <?php echo htmlspecialchars($st['station_type']); ?></div>
                            <?php endif; ?>
                            <div class="small text-secondary mb-3">
                                <div><i class="bi bi-signpost-split text-primary me-1"></i><?php echo htmlspecialchars($st['line_name']); ?></div>
                                <?php if (!empty($st['block_name'])): ?>
                                    <div><i class="bi bi-geo-alt text-primary me-1"></i>Block / Area: <?php echo htmlspecialchars($st['block_name']); ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="pt-2 border-top">
                            <a href="<?php echo htmlspecialchars(getRailwayStationUrl($st)); ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold w-100">
                                View Station &amp; Trains <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
        <?php if (!empty($listings)): ?>
            <?php foreach ($listings as $item): ?>
                <div class="col-12 col-md-6">
                    <?php echo renderListingCard($item); ?>
                </div>
            <?php endforeach; ?>
        <?php elseif (empty($railStations)): ?>
            <div class="col-12">
                <div class="text-center py-5 bg-white rounded-4 border">
                    <i class="bi bi-search text-muted display-4 mb-3 d-block"></i>
                    <h4 class="fw-bold text-dark">No Listings Found</h4>
                    <p class="text-muted mb-4">Be the first to list your entity in <?php echo sanitizeInput($selected_category['name']); ?><?php echo $selected_subcategory ? ' (' . sanitizeInput($selected_subcategory['name']) . ')' : ''; ?>.</p>
                    <a href="add-contact.php" class="btn btn-warning rounded-pill px-4 py-2 fw-bold text-dark">
                        <i class="bi bi-plus-circle me-1"></i>Add Listing Free
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
.text-truncate-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
@media (max-width: 576px) {
    .w-100-mobile {
        width: 100%;
    }
}
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
