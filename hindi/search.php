<?php
require_once __DIR__ . '/includes/functions.php';

$q = isset($_GET['q']) ? sanitizeInput($_GET['q']) : '';
$category_slug = isset($_GET['category']) ? sanitizeInput($_GET['category']) : '';
$sub_slug = isset($_GET['sub']) ? sanitizeInput($_GET['sub']) : '';
$block_slug = isset($_GET['block']) ? sanitizeInput($_GET['block']) : '';

$page_title = "निर्देशिका खोजें – सारण इंडेक्स";
if (!empty($q)) {
    $page_title = "'$q' के लिए खोज परिणाम – सारण इंडेक्स";
}

require_once __DIR__ . '/includes/header.php';

$blocks = getBlocks();
$categories = getCategories();
$allSubcategories = getAllSubcategories();
$listings = getListings($q, $category_slug, $block_slug, 50, 0, $sub_slug);
$censusVillages = !empty($q) ? getCensusVillages($block_slug, $q, 6, 0) : [];
$stationResults = !empty($q) ? searchRailwayStations($q, 6) : [];
$trainResults = !empty($q) ? searchTrains($q, 12) : [];

if (!empty($q)) {
    $totalResultsFound = count($listings) + count($censusVillages) + count($stationResults) + count($trainResults);
    logSearchQuery($q, $totalResultsFound, 'hindi_web', $block_slug, $category_slug);
}
?>

<div class="bg-dark text-white py-4">
    <div class="container">
        <h1 class="fw-bold font-heading mb-2 fs-3">निर्देशिका खोजें</h1>
        <p class="text-white-50 small mb-0">सारण जिले (छपरा) में स्थानीय व्यवसायों, वकीलों, डॉक्टरों, स्कूलों और सरकारी कार्यालयों की खोज करें।</p>
    </div>
</div>

<div class="container py-4">
    <!-- Filter Bar -->
    <div class="bg-white p-3.5 rounded-4 shadow-sm border mb-4">
        <form action="search.php" method="GET" class="row g-3 align-items-end">
            <div class="col-lg-3 col-md-6">
                <label class="form-label small fw-bold text-muted mb-1">खोज कीवर्ड</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="q" class="form-control border-start-0 bg-light" placeholder="उदा. डॉक्टर, वकील, अस्पताल, स्कूल..." value="<?php echo sanitizeInput($q); ?>">
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <label class="form-label small fw-bold text-muted mb-1">मुख्य श्रेणी</label>
                <select name="category" id="categorySelect" class="form-select bg-light">
                    <option value="">सभी श्रेणियां</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo sanitizeInput($cat['slug']); ?>" <?php echo ($category_slug === $cat['slug']) ? 'selected' : ''; ?>>
                            <?php echo sanitizeInput(!empty($cat['hindi_name']) ? $cat['hindi_name'] : $cat['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-lg-3 col-md-6">
                <label class="form-label small fw-bold text-muted mb-1">उपश्रेणी (Subcategory)</label>
                <select name="sub" id="subCategorySelect" class="form-select bg-light">
                    <option value="">सभी उपश्रेणियां</option>
                    <?php foreach ($allSubcategories as $sc): 
                        $scName = !empty($sc['hindi_name']) ? $sc['hindi_name'] : $sc['name'];
                    ?>
                        <option value="<?php echo sanitizeInput($sc['slug']); ?>" data-category="<?php echo sanitizeInput($sc['category_slug']); ?>" <?php echo ($sub_slug === $sc['slug']) ? 'selected' : ''; ?>>
                            <?php echo sanitizeInput($scName); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-lg-3 col-md-6">
                <label class="form-label small fw-bold text-muted mb-1">प्रखंड चुनें</label>
                <select name="block" class="form-select bg-light">
                    <option value="">सभी 20 सारण प्रखंड</option>
                    <?php foreach ($blocks as $blk): ?>
                        <option value="<?php echo sanitizeInput($blk['slug']); ?>" <?php echo ($block_slug === $blk['slug']) ? 'selected' : ''; ?>>
                            <?php echo sanitizeInput(!empty($blk['hindi_name']) ? $blk['hindi_name'] : $blk['block_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-12 d-flex justify-content-end gap-2 pt-1 border-top mt-3">
                <a href="search.php" class="btn btn-light border px-4 rounded-3 fw-bold small text-muted">रीसेट करें</a>
                <button type="submit" class="btn btn-primary px-4 rounded-3 fw-bold small"><i class="bi bi-funnel-fill me-1"></i>फिल्टर लागू करें</button>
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
        </form>
    </div>

    <!-- Matching Railway Stations (Hindi) -->
    <?php if (!empty($stationResults)): ?>
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white border">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="fw-bold text-dark font-heading mb-0">
                    <i class="bi bi-signpost-split-fill text-danger me-2"></i>मिलते-जुलते रेलवे स्टेशन (<?php echo count($stationResults); ?>)
                </h5>
                <a href="railway-stations" class="btn btn-sm btn-outline-danger rounded-pill">सभी रेलवे स्टेशन</a>
            </div>
            <div class="row g-3">
                <?php foreach ($stationResults as $st): ?>
                    <div class="col-md-4">
                        <div class="p-3 bg-light rounded-3 border h-100 d-flex align-items-center justify-content-between gap-2">
                            <div class="overflow-hidden">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <span class="badge bg-dark text-white font-monospace"><?php echo htmlspecialchars($st['code']); ?></span>
                                    <span class="badge <?php echo $st['zone'] === 'ECR' ? 'bg-primary-subtle text-primary' : 'bg-success-subtle text-success'; ?> rounded-pill small"><?php echo htmlspecialchars($st['zone']); ?></span>
                                </div>
                                <h6 class="fw-bold mb-0 font-heading text-truncate"><a href="<?php echo htmlspecialchars(getRailwayStationUrl($st)); ?>" class="text-primary text-decoration-none"><?php echo htmlspecialchars($st['name_hi']); ?></a></h6>
                                <span class="text-muted small d-block text-truncate"><?php echo htmlspecialchars($st['name']); ?> • <?php echo htmlspecialchars($st['block_name_hi']); ?></span>
                            </div>
                            <a href="trains?station=<?php echo urlencode($st['code']); ?>" class="btn btn-sm btn-primary rounded-pill px-3 flex-shrink-0 fw-semibold">ट्रेनें</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Matching Trains (Hindi) -->
    <?php if (!empty($trainResults)): ?>
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white border">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="fw-bold text-dark font-heading mb-0">
                    <i class="bi bi-train-front-fill text-primary me-2"></i>मिलती-जुलती ट्रेनें (<?php echo count($trainResults); ?>)
                </h5>
                <a href="trains" class="btn btn-sm btn-outline-primary rounded-pill">सभी ट्रेनें देखें</a>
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
                                <span class="text-muted text-truncate">ठहराव: <strong><?php echo htmlspecialchars($tr['saran_stations'] ?: 'सारण'); ?></strong></span>
                                <a href="<?php echo htmlspecialchars(getTrainUrl($tr)); ?>" class="btn btn-sm btn-outline-primary rounded-pill px-2.5 py-0.5 fw-semibold flex-shrink-0">विवरण</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Census Villages Matching Results Section -->
    <?php if (!empty($censusVillages)): ?>
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-light">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="fw-bold text-dark font-heading mb-0">
                    <i class="bi bi-houses-fill text-primary me-2"></i>मिलते-जुलते 2011 जनगणना गाँव (<?php echo count($censusVillages); ?>)
                </h5>
                <a href="village.php?search=<?php echo urlencode($q); ?>" class="btn btn-sm btn-outline-primary rounded-pill">सभी गाँव देखें</a>
            </div>

            <div class="row g-3">
                <?php foreach ($censusVillages as $cv): 
                    $cvTitle = !empty($cv['name_hindi']) ? $cv['name_hindi'] : $cv['name'];
                ?>
                    <div class="col-md-4">
                        <div class="p-3 bg-white rounded-3 border h-100 d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="fw-bold text-dark mb-0 font-heading">
                                    <a href="<?php echo '../' . getVillageUrl($cvSlug); ?>" class="text-dark text-decoration-none hover-primary">
                                        <?php echo sanitizeInput($cvTitle); ?>
                                    </a>
                                </h6>
                                <span class="text-muted fs-7"><?php echo sanitizeInput($cv['block_name']); ?> प्रखंड • कोड: <?php echo sanitizeInput($cv['town_village_code']); ?></span>
                            </div>
                            <a href="<?php echo '../' . getVillageUrl($cvSlug); ?>" class="btn btn-sm btn-light rounded-circle"><i class="bi bi-chevron-right"></i></a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Results Section -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h5 class="fw-bold font-heading text-dark mb-0">
            खोज परिणाम (<?php echo count($listings); ?> परिणाम मिले)
        </h5>
        <?php if (!empty($q) || !empty($category_slug) || !empty($block_slug)): ?>
            <a href="search.php" class="btn btn-sm btn-outline-secondary rounded-pill">
                <i class="bi bi-x-circle me-1"></i>फ़िल्टर हटाएं
            </a>
        <?php endif; ?>
    </div>

    <div class="row g-4">
        <?php if (!empty($listings)): ?>
            <?php foreach ($listings as $item): ?>
                <div class="col-lg-6">
                    <?php echo renderListingCard($item, ['lang' => 'hi']); ?>
                </div>
            <?php endforeach; ?>
        <?php elseif (empty($stationResults) && empty($trainResults) && empty($censusVillages)): ?>
            <div class="col-12">
                <div class="text-center py-5 bg-white rounded-4 border">
                    <i class="bi bi-search text-muted display-4 mb-3 d-block"></i>
                    <h4 class="fw-bold text-dark">कोई परिणाम नहीं मिला</h4>
                    <p class="text-muted mb-4">आपकी खोज के अनुसार कोई लिस्टिंग नहीं मिली। कृपया फ़िल्टर बदलें या दूसरा कीवर्ड खोजें।</p>
                    <a href="search.php" class="btn btn-primary rounded-pill px-4 me-2">सभी लिस्टिंग देखें</a>
                    <a href="add-contact.php" class="btn btn-warning rounded-pill px-4 fw-bold text-dark">निःशुल्क लिस्टिंग जोड़ें</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
