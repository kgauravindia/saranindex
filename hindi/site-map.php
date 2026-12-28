<?php
require_once __DIR__ . '/includes/functions.php';

$page_title = "साइट मैप – सारण इंडेक्स के सभी पेज, प्रखंड, रेलवे एवं श्रेणियां | सारण इंडेक्स";
$meta_description = "सारण इंडेक्स (छपरा, बिहार) का पब्लिक साइट मैप: सभी मुख्य पेज, जिला मानचित्र, रेलवे स्टेशन, 2026-2027 कैलेंडर, सभी 20 प्रखंड, पंचायतें और श्रेणियां देखें।";
$meta_keywords = "सारण इंडेक्स साइट मैप, छपरा डायरेक्टरी लिंक, सभी पेज सारण इंडेक्स";
$canonical_url = BASE_URL . "hindi/site-map";

$blocks = getBlocks();
$categories = getCategories();

$db = getDB();
$subcatsByCat = [];
if ($db) {
    try {
        $stmt = $db->query("
            SELECT s.id, s.category_id, s.name, s.hindi_name, s.slug, COUNT(l.id) AS cnt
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
                        <i class="bi bi-diagram-3-fill me-1"></i> पब्लिक डायरेक्टरी इंडेक्स
                    </span>
                    <a href="../site-map" class="badge bg-white bg-opacity-10 text-white text-decoration-none px-3 py-1 rounded-pill small border border-white border-opacity-25">
                        <i class="bi bi-translate me-1"></i> View in English
                    </a>
                </div>
                <h1 class="fw-bolder font-heading text-white display-6 mb-2">सारण इंडेक्स साइट मैप</h1>
                <p class="text-white-50 mb-0" style="max-width: 720px;">
                    सारण जिले के सभी मुख्य पेज, मानचित्र, रेलवे स्टेशन व ट्रेन समय-सारणी, 2026–2027 कैलेंडर, सभी 20 प्रखंड और सक्रिय श्रेणियों की संपूर्ण सूची।
                </p>
            </div>
            <div>
                <a href="../sitemap.xml" target="_blank" class="btn btn-outline-light rounded-pill px-4 py-2 fw-bold">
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
                    <i class="bi bi-compass-fill text-primary me-1"></i> मुख्य एवं दैनिक सेवाएं
                </h2>
                <div class="sitemap-link-list d-flex flex-column gap-1">
                    <a href="./"><i class="bi bi-house-door text-primary"></i> होम पेज</a>
                    <a href="today"><i class="bi bi-sun text-warning"></i> आज सारण में (मौसम, पंचांग, दरें)</a>
                    <a href="map"><i class="bi bi-map text-success"></i> सारण जिला मानचित्र (भौतिक व प्रखंड)</a>
                    <a href="railway-stations"><i class="bi bi-signpost-split text-danger"></i> सारण के सभी रेलवे स्टेशन (NER और ECR)</a>
                    <a href="trains"><i class="bi bi-train-front text-primary"></i> सभी ट्रेनें व समय-सारणी (CPR / SEE / CI)</a>
                    <a href="in-media"><i class="bi bi-newspaper text-info"></i> मीडिया एवं समाचारों में सारण इंडेक्स</a>
                    <a href="radio"><i class="bi bi-broadcast text-danger"></i> रेडियो मयूर 90.8 FM एवं बिहार लाइव रेडियो</a>
                    <a href="calander-2027"><i class="bi bi-calendar2-week text-primary"></i> बिहार कैलेंडर 2027 एवं अवकाश</a>
                    <a href="calander-2026"><i class="bi bi-calendar3 text-secondary"></i> बिहार व पूर्व मध्य रेल कैलेंडर 2026</a>
                    <a href="bus"><i class="bi bi-bus-front text-info"></i> बस समय-सारणी</a>
                    <a href="ifsc"><i class="bi bi-bank text-success"></i> बैंक IFSC एवं शाखाएं</a>
                    <a href="pincodes"><i class="bi bi-mailbox text-warning"></i> डाकघर एवं पिन कोड</a>
                    <a href="electricity"><i class="bi bi-lightning-charge text-warning"></i> बिजली (NBPDCL) सेवाएं</a>
                    <a href="university"><i class="bi bi-mortarboard text-primary"></i> जयप्रकाश विश्वविद्यालय (JPU)</a>
                    <a href="sonpur-mela"><i class="bi bi-stars text-danger"></i> हरिहर क्षेत्र सोनपुर मेला</a>
                    <a href="emergency"><i class="bi bi-telephone-plus text-danger"></i> 24x7 आपातकालीन हेल्पलाइन</a>
                    <a href="whos-who"><i class="bi bi-person-badge text-dark"></i> जिला प्रशासन (Who's Who)</a>
                </div>
            </div>
        </div>

        <!-- Geography & Heritage -->
        <div class="col-md-6 col-lg-4">
            <div class="card border shadow-2xs rounded-4 p-4 bg-white h-100">
                <h2 class="h5 fw-bold font-heading text-dark mb-3 pb-2 border-bottom">
                    <i class="bi bi-geo-alt-fill text-success me-1"></i> प्रखंड, गांव एवं इतिहास
                </h2>
                <div class="sitemap-link-list d-flex flex-column gap-1 mb-3">
                    <a href="blocks"><i class="bi bi-grid-3x3-gap text-primary"></i> सारण के सभी 20 प्रखंड</a>
                    <a href="panchayats"><i class="bi bi-diagram-2 text-success"></i> ग्राम पंचायत डायरेक्टरी</a>
                    <a href="villages"><i class="bi bi-houses text-info"></i> ग्राम (गांव) डायरेक्टरी</a>
                    <a href="history"><i class="bi bi-hourglass-split text-warning"></i> सारण का गौरवशाली इतिहास</a>
                    <a href="river"><i class="bi bi-water text-info"></i> सारण की प्रमुख नदियां</a>
                    <a href="nahar"><i class="bi bi-bezier2 text-success"></i> सारण की नहरें (गंडक परियोजना)</a>
                </div>
                <h3 class="h6 fw-bold text-dark mb-2">सभी 20 प्रखंड</h3>
                <div class="d-flex flex-wrap gap-1.5">
                    <?php foreach ($blocks as $b): ?>
                        <a href="<?php echo getBlockUrl($b['slug']); ?>" class="badge bg-light text-dark border text-decoration-none px-2.5 py-1.5 fw-semibold">
                            <?php echo sanitizeInput(!empty($b['hindi_name']) ? $b['hindi_name'] : $b['block_name']); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Platform & Legal -->
        <div class="col-md-12 col-lg-4">
            <div class="card border shadow-2xs rounded-4 p-4 bg-white h-100">
                <h2 class="h5 fw-bold font-heading text-dark mb-3 pb-2 border-bottom">
                    <i class="bi bi-info-circle-fill text-info me-1"></i> डायरेक्टरी, पंजीकरण एवं जानकारी
                </h2>
                <div class="sitemap-link-list d-flex flex-column gap-1">
                    <a href="categories"><i class="bi bi-grid text-primary"></i> सभी डायरेक्टरी श्रेणियां</a>
                    <a href="search"><i class="bi bi-search text-primary"></i> खोजें (Search)</a>
                    <a href="search-names"><i class="bi bi-people text-success"></i> जनप्रतिनिधि एवं नाम खोजें</a>
                    <a href="sources"><i class="bi bi-database-check text-info"></i> आधिकारिक डेटा स्रोत</a>
                    <a href="add-contact"><i class="bi bi-plus-circle text-success"></i> अपना व्यवसाय / संपर्क जोड़ें</a>
                    <a href="registration-help"><i class="bi bi-question-circle text-warning"></i> पंजीकरण सहायता</a>
                    <a href="blog"><i class="bi bi-journal-text text-primary"></i> सारण ब्लॉग एवं लेख</a>
                    <a href="about"><i class="bi bi-building text-secondary"></i> हमारे बारे में</a>
                    <a href="contact"><i class="bi bi-envelope text-secondary"></i> संपर्क करें</a>
                    <a href="privacy-policy"><i class="bi bi-shield-check text-secondary"></i> गोपनीयता नीति</a>
                    <a href="terms"><i class="bi bi-file-text text-secondary"></i> नियम एवं शर्तें</a>
                    <a href="refund-policy"><i class="bi bi-receipt text-secondary"></i> रिफंड नीति</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Categories & Active Subcategories -->
    <div class="card border shadow-2xs rounded-4 p-4 bg-white">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 pb-2 border-bottom">
            <h2 class="h5 fw-bold font-heading text-dark mb-0">
                <i class="bi bi-collection-fill text-primary me-1"></i> डायरेक्टरी श्रेणियां एवं सक्रिय उप-श्रेणियां
            </h2>
            <span class="extra-small text-muted">सक्रिय सूचियों वाली उप-श्रेणियां</span>
        </div>
        <div class="row g-4">
            <?php foreach ($categories as $cat):
                $subs = $subcatsByCat[$cat['id']] ?? [];
                $catName = !empty($cat['hindi_name']) ? $cat['hindi_name'] : $cat['name'];
            ?>
                <div class="col-md-6 col-lg-4">
                    <div class="p-3 rounded-3 bg-light h-100 border">
                        <a href="<?php echo getCategoryUrl($cat['slug']); ?>" class="fw-bold text-primary text-decoration-none d-flex align-items-center gap-2 mb-2">
                            <i class="bi <?php echo sanitizeInput($cat['icon'] ?? 'bi-folder'); ?>"></i>
                            <span><?php echo sanitizeInput($catName); ?></span>
                        </a>
                        <?php if (!empty($subs)): ?>
                            <div class="d-flex flex-wrap gap-1.5">
                                <?php foreach ($subs as $sc):
                                    $scName = !empty($sc['hindi_name']) ? $sc['hindi_name'] : $sc['name'];
                                ?>
                                    <a href="<?php echo rawurlencode($sc['slug']); ?>" class="badge bg-white text-dark border text-decoration-none px-2 py-1 fw-normal">
                                        <?php echo sanitizeInput($scName); ?> <span class="text-muted">(<?php echo (int)$sc['cnt']; ?>)</span>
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
