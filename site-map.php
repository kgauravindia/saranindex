<?php
require_once __DIR__ . '/includes/functions.php';

$page_title = "Site Map – Complete Directory of Pages, Blocks, Railways & Categories | Saran Index";
$meta_description = "Public HTML Site Map of Saran Index (Chapra, Bihar): Browse all pages, maps, railway stations, 2026-2027 calendars, all 20 blocks, panchayats, and business/service categories.";
$meta_keywords = "Saran Index Sitemap, Saran Directory Links, Chapra Sitemap, All Pages Saran Index";
$canonical_url = BASE_URL . "site-map";

$blocks = getBlocks();
$categories = getCategories();

$db = getDB();
$subcatsByCat = [];
if ($db) {
    try {
        $stmt = $db->query("
            SELECT s.id, s.category_id, s.name, s.slug, COUNT(l.id) AS cnt
            FROM subcategories s
            JOIN listings l ON l.subcategory_id = s.id AND l.status = 'ACTIVE'
            GROUP BY s.id
            HAVING cnt > 0
            ORDER BY s.name ASC
        ");
        while ($row = $stmt->fetch()) {
            $subcatsByCat[$row['category_id']][] = $row;
        }
    } catch (PDOException $e) {}
}

require_once __DIR__ . '/includes/header.php';
?>

<style>
.sitemap-hero {
    background: linear-gradient(135deg, #091e3a 0%, #1e3a8a 55%, #2563eb 100%);
    color: #fff;
}
.sitemap-link-list a {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 10px;
    border-radius: 8px;
    text-decoration: none;
    color: #1e293b;
    font-size: 0.875rem;
    transition: background-color 0.15s ease, color 0.15s ease;
}
.sitemap-link-list a:hover {
    background-color: #eff6ff;
    color: #1d4ed8;
}
.extra-small { font-size: 0.78rem; }
</style>

<section class="sitemap-hero py-4 py-lg-5">
    <div class="container">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <div class="d-inline-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-warning text-dark fw-bold px-3 py-1 rounded-pill small">
                        <i class="bi bi-diagram-3-fill me-1"></i> Public Directory Index
                    </span>
                    <a href="hindi/site-map" class="badge bg-white bg-opacity-10 text-white text-decoration-none px-3 py-1 rounded-pill small border border-white border-opacity-25">
                        <i class="bi bi-translate me-1"></i> हिंदी में देखें
                    </a>
                </div>
                <h1 class="fw-bolder font-heading text-white display-6 mb-2">Saran Index Site Map</h1>
                <p class="text-white-50 mb-0" style="max-width: 720px;">
                    Quick access to every public section, district utility, railway timetable, 2026–2027 holiday calendar, 20 blocks, and active categories across Saran District.
                </p>
            </div>
            <div>
                <a href="sitemap.xml" target="_blank" class="btn btn-outline-light rounded-pill px-4 py-2 fw-bold">
                    <i class="bi bi-filetype-xml me-1"></i> XML Sitemap
                </a>
            </div>
        </div>
    </div>
</section>

<div class="container py-4 py-lg-5">
    <div class="row g-4 mb-4">
        <!-- Core & Daily Utilities -->
        <div class="col-md-6 col-lg-4">
            <div class="card border shadow-2xs rounded-4 p-4 bg-white h-100">
                <h2 class="h5 fw-bold font-heading text-dark mb-3 pb-2 border-bottom">
                    <i class="bi bi-compass-fill text-primary me-1"></i> Core & Daily Utilities
                </h2>
                <div class="sitemap-link-list d-flex flex-column gap-1">
                    <a href="./"><i class="bi bi-house-door text-primary"></i> Home Page</a>
                    <a href="today"><i class="bi bi-sun text-warning"></i> Today in Saran (Weather, Panchang, Rates)</a>
                    <a href="map"><i class="bi bi-map text-success"></i> Map of Saran District (Physical & Block)</a>
                    <a href="railway-stations"><i class="bi bi-signpost-split text-danger"></i> All Railway Stations in Saran (NER &amp; ECR)</a>
                    <a href="trains"><i class="bi bi-train-front text-primary"></i> All Trains &amp; Station Timetable (CPR / SEE / CI)</a>
                    <a href="in-media"><i class="bi bi-newspaper text-info"></i> Saran Index in Media &amp; Press</a>
                    <a href="radio"><i class="bi bi-broadcast text-danger"></i> Radio Mayur 90.8 FM &amp; Bihar Live Radio</a>
                    <a href="calander-2027"><i class="bi bi-calendar2-week text-primary"></i> Bihar Calendar 2027 & Holidays</a>
                    <a href="calander-2026"><i class="bi bi-calendar3 text-secondary"></i> Bihar & ECR Calendar 2026</a>
                    <a href="bus"><i class="bi bi-bus-front text-info"></i> Bus Routes & Timetable</a>
                    <a href="ifsc"><i class="bi bi-bank text-success"></i> Bank IFSC & Branches in Saran</a>
                    <a href="pincodes"><i class="bi bi-mailbox text-warning"></i> Post Offices & PIN Codes</a>
                    <a href="electricity"><i class="bi bi-lightning-charge text-warning"></i> Electricity (NBPDCL) Guide</a>
                    <a href="university"><i class="bi bi-mortarboard text-primary"></i> Jai Prakash University (JPU)</a>
                    <a href="sonpur-mela"><i class="bi bi-stars text-danger"></i> Harihar Kshetra Sonpur Mela</a>
                    <a href="emergency"><i class="bi bi-telephone-plus text-danger"></i> 24x7 Emergency Helplines</a>
                    <a href="whos-who"><i class="bi bi-person-badge text-dark"></i> District Who's Who</a>
                </div>
            </div>
        </div>

        <!-- Geography & Heritage -->
        <div class="col-md-6 col-lg-4">
            <div class="card border shadow-2xs rounded-4 p-4 bg-white h-100">
                <h2 class="h5 fw-bold font-heading text-dark mb-3 pb-2 border-bottom">
                    <i class="bi bi-geo-alt-fill text-success me-1"></i> Blocks, Villages & Heritage
                </h2>
                <div class="sitemap-link-list d-flex flex-column gap-1 mb-3">
                    <a href="blocks"><i class="bi bi-grid-3x3-gap text-primary"></i> All 20 Blocks of Saran</a>
                    <a href="panchayats"><i class="bi bi-diagram-2 text-success"></i> Gram Panchayats Directory</a>
                    <a href="villages"><i class="bi bi-houses text-info"></i> Villages Directory</a>
                    <a href="history"><i class="bi bi-hourglass-split text-warning"></i> History & Heritage of Saran</a>
                    <a href="river"><i class="bi bi-water text-info"></i> Rivers of Saran (Ganga, Sarayu, Gandak)</a>
                    <a href="nahar"><i class="bi bi-bezier2 text-success"></i> Canals & Irrigation (Gandak Project)</a>
                </div>
                <h3 class="h6 fw-bold text-dark mb-2">All 20 Blocks</h3>
                <div class="d-flex flex-wrap gap-1.5">
                    <?php foreach ($blocks as $b): ?>
                        <a href="<?php echo getBlockUrl($b['slug']); ?>" class="badge bg-light text-dark border text-decoration-none px-2.5 py-1.5 fw-semibold">
                            <?php echo sanitizeInput($b['block_name']); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Platform & Legal -->
        <div class="col-md-12 col-lg-4">
            <div class="card border shadow-2xs rounded-4 p-4 bg-white h-100">
                <h2 class="h5 fw-bold font-heading text-dark mb-3 pb-2 border-bottom">
                    <i class="bi bi-info-circle-fill text-info me-1"></i> Directory, Registration & Info
                </h2>
                <div class="sitemap-link-list d-flex flex-column gap-1">
                    <a href="categories"><i class="bi bi-grid text-primary"></i> All Directory Categories</a>
                    <a href="search"><i class="bi bi-search text-primary"></i> Search Listings</a>
                    <a href="search-names"><i class="bi bi-people text-success"></i> Search People & Representatives</a>
                    <a href="sources"><i class="bi bi-database-check text-info"></i> Official Reference Data Sources</a>
                    <a href="add-contact"><i class="bi bi-plus-circle text-success"></i> Add Your Business / Contact</a>
                    <a href="registration-help"><i class="bi bi-question-circle text-warning"></i> Registration Help (Online & Offline)</a>
                    <a href="blog"><i class="bi bi-journal-text text-primary"></i> Saran Blog & Guides</a>
                    <a href="about"><i class="bi bi-building text-secondary"></i> About Saran Index</a>
                    <a href="contact"><i class="bi bi-envelope text-secondary"></i> Contact Us</a>
                    <a href="privacy-policy"><i class="bi bi-shield-check text-secondary"></i> Privacy Policy</a>
                    <a href="terms"><i class="bi bi-file-text text-secondary"></i> Terms of Service</a>
                    <a href="refund-policy"><i class="bi bi-receipt text-secondary"></i> Refund Policy</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Categories & Active Subcategories -->
    <div class="card border shadow-2xs rounded-4 p-4 bg-white">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 pb-2 border-bottom">
            <h2 class="h5 fw-bold font-heading text-dark mb-0">
                <i class="bi bi-collection-fill text-primary me-1"></i> Directory Categories & Active Subcategories
            </h2>
            <span class="extra-small text-muted">Showing subcategories with active listings</span>
        </div>
        <div class="row g-4">
            <?php foreach ($categories as $cat):
                $subs = $subcatsByCat[$cat['id']] ?? [];
            ?>
                <div class="col-md-6 col-lg-4">
                    <div class="p-3 rounded-3 bg-light h-100 border">
                        <a href="<?php echo getCategoryUrl($cat['slug']); ?>" class="fw-bold text-primary text-decoration-none d-flex align-items-center gap-2 mb-2">
                            <i class="bi <?php echo sanitizeInput($cat['icon'] ?? 'bi-folder'); ?>"></i>
                            <span><?php echo sanitizeInput($cat['name']); ?></span>
                        </a>
                        <?php if (!empty($subs)): ?>
                            <div class="d-flex flex-wrap gap-1.5">
                                <?php foreach ($subs as $sc): ?>
                                    <a href="<?php echo rawurlencode($sc['slug']); ?>" class="badge bg-white text-dark border text-decoration-none px-2 py-1 fw-normal">
                                        <?php echo sanitizeInput($sc['name']); ?> <span class="text-muted">(<?php echo (int)$sc['cnt']; ?>)</span>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
