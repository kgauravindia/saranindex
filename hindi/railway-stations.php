<?php
require_once __DIR__ . '/includes/functions.php';

$page_title = "सारण जिले के सभी रेलवे स्टेशन (NER और ECR) – स्टेशन कोड व रेल लाइन | सारण इंडेक्स";
$meta_description = "सारण जिला (छपरा, बिहार) के दोनों रेलवे ज़ोन — पूर्व मध्य रेल (ECR सोनपुर मंडल) और पूर्वोत्तर रेल (NER वाराणसी मंडल) के सभी 30+ रेलवे स्टेशनों व हॉल्ट की पूरी सूची, कोड और प्रखंड जानकारी।";
$meta_keywords = "सारण रेलवे स्टेशन सूची, छपरा जंक्शन CPR, सोनपुर जंक्शन SEE, पूर्व मध्य रेल सारण, पूर्वोत्तर रेल सारण";
$canonical_url = BASE_URL . "hindi/railway-stations";

$stations = getRailwayStations();
$cprTrains = getCprTrains();
$ciTrains = getStationTrains('CI');

$ecrCount = count(array_filter($stations, fn($s) => $s['zone'] === 'ECR'));
$nerCount = count(array_filter($stations, fn($s) => $s['zone'] === 'NER'));

require_once __DIR__ . '/includes/header.php';
?>

<style>
.rail-hero {
    background: linear-gradient(135deg, #091e3a 0%, #1e3a8a 55%, #2563eb 100%);
    color: #fff;
}
.extra-small { font-size: 0.78rem; }
</style>

<!-- Hero Banner -->
<section class="rail-hero py-4 py-lg-5">
    <div class="container">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <div class="d-inline-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-warning text-dark fw-bold px-3 py-1 rounded-pill small">
                        <i class="bi bi-train-front-fill me-1"></i> भारतीय रेल – सारण जिला
                    </span>
                    <a href="../railway-stations" class="badge bg-white bg-opacity-10 text-white text-decoration-none px-3 py-1 rounded-pill small border border-white border-opacity-25">
                        <i class="bi bi-translate me-1"></i> View in English
                    </a>
                </div>
                <h1 class="fw-bolder font-heading text-white display-6 mb-2">
                    सारण जिले के सभी रेलवे स्टेशन (NER और ECR)
                </h1>
                <p class="text-white-50 mb-0" style="max-width: 740px;">
                    सारण जिला अंतर्गत दोनों रेलवे ज़ोन — <strong>पूर्व मध्य रेल (ECR – सोनपुर मंडल)</strong> एवं <strong>पूर्वोत्तर रेल (NER – वाराणसी मंडल)</strong> के सभी <?php echo count($stations); ?> रेलवे स्टेशनों व हॉल्ट की संपूर्ण सूची।
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="https://enquiry.indianrail.gov.in/mntes/" target="_blank" rel="noopener nofollow" class="btn btn-success rounded-pill px-4 py-2 fw-bold shadow-sm">
                    <i class="bi bi-broadcast me-1"></i> लाइव ट्रेन पूछताछ (NTES) <i class="bi bi-box-arrow-up-right ms-1 small"></i>
                </a>
                <a href="https://indianrail.gov.in/enquiry/PNR/PnrEnquiry.jsp" target="_blank" rel="noopener nofollow" class="btn btn-info text-dark rounded-pill px-4 py-2 fw-bold shadow-sm">
                    <i class="bi bi-ticket-perforated-fill me-1"></i> पीएनआर स्थिति (PNR) <i class="bi bi-box-arrow-up-right ms-1 small"></i>
                </a>
                <a href="map" class="btn btn-warning text-dark rounded-pill px-4 py-2 fw-bold shadow-sm">
                    <i class="bi bi-map-fill me-1"></i> सारण रेल एवं भौतिक मानचित्र
                </a>
                <a href="blocks" class="btn btn-outline-light rounded-pill px-4 py-2 fw-bold">
                    <i class="bi bi-geo-alt-fill me-1"></i> सभी 20 प्रखंड
                </a>
            </div>
        </div>
    </div>
</section>

<div class="container py-4 py-lg-5">

    <!-- Zone Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border shadow-2xs rounded-4 p-3.5 bg-white h-100 border-start border-4 border-primary">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-2.5 py-1 extra-small fw-bold">पूर्व मध्य रेल (ECR)</span>
                    <strong class="fs-4 text-primary font-heading"><?php echo $ecrCount; ?></strong>
                </div>
                <div class="fw-bold text-dark small">सोनपुर मंडल (मुख्यालय: सोनपुर जं.)</div>
                <div class="extra-small text-muted">सोनपुर–छपरा मुख्य लाइन एवं सोनपुर–पाटलिपुत्र (जेपी सेतु) मार्ग।</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border shadow-2xs rounded-4 p-3.5 bg-white h-100 border-start border-4 border-success">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="badge bg-success-subtle text-success rounded-pill px-2.5 py-1 extra-small fw-bold">पूर्वोत्तर रेल (NER)</span>
                    <strong class="fs-4 text-success font-heading"><?php echo $nerCount; ?></strong>
                </div>
                <div class="fw-bold text-dark small">वाराणसी मंडल (मुख्य हब: छपरा जं.)</div>
                <div class="extra-small text-muted">छपरा–सिवान, छपरा–बलिया एवं छपरा–थावे रेल मार्ग।</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border shadow-2xs rounded-4 p-3.5 bg-white h-100 border-start border-4 border-warning">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-2.5 py-1 extra-small fw-bold">सारण में कुल स्टेशन</span>
                    <strong class="fs-4 text-dark font-heading"><?php echo count($stations); ?></strong>
                </div>
                <div class="fw-bold text-dark small">जंक्शन, स्टेशन एवं हॉल्ट</div>
                <div class="extra-small text-muted">प्रमुख केंद्र: छपरा जं. (CPR) एवं सोनपुर जं. (SEE)।</div>
            </div>
        </div>
    </div>

    <!-- Filter & Table -->
    <div class="card border shadow-sm rounded-4 overflow-hidden bg-white">
        <div class="p-3 p-md-4 bg-light border-bottom d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h2 class="h5 fw-bold font-heading text-dark mb-0">सारण जिला रेलवे स्टेशन डायरेक्टरी</h2>
                <div class="extra-small text-muted">स्टेशन नाम, कोड (जैसे CPR, SEE, DGA, MEW), रेल लाइन या प्रखंड से खोजें।</div>
            </div>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <input type="text" id="stationSearchInput" class="form-control form-control-sm rounded-pill px-3" style="width: 220px;" placeholder="स्टेशन या कोड खोजें...">
                <div class="btn-group btn-group-sm" role="group">
                    <button type="button" class="btn btn-primary zone-filter-btn active" data-zone="ALL">सभी (<?php echo count($stations); ?>)</button>
                    <button type="button" class="btn btn-outline-primary zone-filter-btn" data-zone="ECR">ECR (<?php echo $ecrCount; ?>)</button>
                    <button type="button" class="btn btn-outline-primary zone-filter-btn" data-zone="NER">NER (<?php echo $nerCount; ?>)</button>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="stationsTable">
                <thead class="table-light small">
                    <tr>
                        <th>#</th>
                        <th>स्टेशन का नाम</th>
                        <th>कोड</th>
                        <th>रेलवे ज़ोन</th>
                        <th>मंडल (Division)</th>
                        <th>रेल लाइन / मार्ग</th>
                        <th>प्रखंड / क्षेत्र</th>
                        <th>लाइव स्थिति</th>
                    </tr>
                </thead>
                <tbody class="small">
                    <?php foreach ($stations as $idx => $st):
                        $searchStr = strtolower($st['name'] . ' ' . $st['name_hi'] . ' ' . $st['code'] . ' ' . $st['zone'] . ' ' . $st['division_hi'] . ' ' . $st['line_name_hi'] . ' ' . $st['block_name_hi']);
                    ?>
                        <tr class="station-row" data-zone="<?php echo $st['zone']; ?>" data-search="<?php echo htmlspecialchars($searchStr); ?>">
                            <td class="text-muted fw-semibold"><?php echo $idx + 1; ?></td>
                            <td>
                                <div class="fw-bold text-dark"><?php echo htmlspecialchars($st['name_hi']); ?></div>
                                <div class="text-muted extra-small"><?php echo htmlspecialchars($st['name']); ?> • <?php echo htmlspecialchars($st['station_type_hi']); ?></div>
                            </td>
                            <td><span class="badge bg-dark text-white font-monospace px-2.5 py-1"><?php echo htmlspecialchars($st['code']); ?></span></td>
                            <td>
                                <span class="badge <?php echo $st['zone'] === 'ECR' ? 'bg-primary-subtle text-primary' : 'bg-success-subtle text-success'; ?> rounded-pill px-2.5 py-1 fw-bold">
                                    <?php echo $st['zone']; ?>
                                </span>
                            </td>
                            <td class="text-secondary extra-small"><?php echo htmlspecialchars($st['division_hi']); ?></td>
                            <td class="text-secondary extra-small"><?php echo htmlspecialchars($st['line_name_hi']); ?></td>
                            <td class="fw-semibold text-dark extra-small"><?php echo htmlspecialchars($st['block_name_hi']); ?></td>
                            <td class="text-nowrap">
                                <a href="https://enquiry.indianrail.gov.in/mntes/" target="_blank" rel="noopener nofollow" class="btn btn-outline-primary btn-sm rounded-pill px-2.5 py-0.5 extra-small fw-semibold">
                                    NTES <i class="bi bi-box-arrow-up-right ms-1"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Chhapra Junction (CPR) 182 Scheduled Trains Table (Hindi) -->
    <section id="cpr-trains-section" class="mt-5">
        <div class="card border shadow-sm rounded-4 overflow-hidden bg-white">
            <div class="p-3 p-md-4 bg-light border-bottom d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <span class="badge bg-danger-subtle text-danger fw-bold px-2.5 py-1 rounded-pill extra-small mb-1">
                        <i class="bi bi-clock-fill me-1"></i> सभी समय छपरा जंक्शन (CPR) के अनुसार
                    </span>
                    <h2 class="h5 fw-bold font-heading text-dark mb-0">
                        छपरा जंक्शन (CPR) की <?php echo count($cprTrains); ?> अनुसूचित ट्रेनों की समय-सारणी
                    </h2>
                    <div class="extra-small text-muted">ट्रेन नंबर, नाम, शहर या चलने के दिन से खोजें।</div>
                </div>
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <input type="text" id="trainSearchInput" class="form-control form-control-sm rounded-pill px-3" style="width: 230px;" placeholder="ट्रेन नंबर, नाम या शहर खोजें...">
                    <select id="trainTypeFilter" class="form-select form-select-sm rounded-pill px-3" style="width: auto;">
                        <option value="ALL">सभी प्रकार (<?php echo count($cprTrains); ?>)</option>
                        <option value="Rajdhani">Rajdhani</option>
                        <option value="Superfast">Superfast</option>
                        <option value="Amrit Bharat">Amrit Bharat</option>
                        <option value="Garib Rath">Garib Rath</option>
                        <option value="Mail Express">Mail Express</option>
                        <option value="Passenger">Passenger</option>
                        <option value="Dmu">DMU</option>
                        <option value="Memu">MEMU</option>
                        <option value="Train On Demand">Special / TOD</option>
                    </select>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="cprTrainsTable">
                    <thead class="table-light small">
                        <tr>
                            <th>#</th>
                            <th>ट्रेन नंबर व नाम</th>
                            <th>मार्ग (कहां से → कहां तक)</th>
                            <th>श्रेणी व प्रकार</th>
                            <th>आगमन (CPR)</th>
                            <th>प्रस्थान (CPR)</th>
                            <th>चलने के दिन</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        <?php foreach ($cprTrains as $i => $tr):
                            $trSearch = strtolower($tr['train_no'] . ' ' . $tr['train_name'] . ' ' . $tr['origin_station'] . ' ' . $tr['dest_station'] . ' ' . $tr['train_type'] . ' ' . $tr['run_days']);
                        ?>
                            <tr class="cpr-train-row" data-type="<?php echo htmlspecialchars($tr['train_type']); ?>" data-search="<?php echo htmlspecialchars($trSearch); ?>">
                                <td class="text-muted fw-semibold"><?php echo $i + 1; ?></td>
                                <td>
                                    <span class="badge bg-dark text-white font-monospace me-1"><?php echo htmlspecialchars($tr['train_no']); ?></span>
                                    <strong class="text-dark"><?php echo htmlspecialchars($tr['train_name']); ?></strong>
                                </td>
                                <td class="extra-small text-secondary">
                                    <span class="fw-semibold text-dark"><?php echo htmlspecialchars($tr['origin_station']); ?></span>
                                    <i class="bi bi-arrow-right mx-1 text-primary"></i>
                                    <span class="fw-semibold text-dark"><?php echo htmlspecialchars($tr['dest_station']); ?></span>
                                </td>
                                <td class="extra-small">
                                    <span class="badge bg-primary-subtle text-primary rounded-pill px-2 py-0.5 fw-semibold"><?php echo htmlspecialchars($tr['train_type']); ?></span>
                                    <?php if (!empty($tr['classes'])): ?>
                                        <div class="text-muted mt-0.5" style="font-size:0.7rem;"><?php echo htmlspecialchars($tr['classes']); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-bold text-success text-nowrap"><?php echo htmlspecialchars($tr['arr_time']); ?></td>
                                <td class="fw-bold text-danger text-nowrap"><?php echo htmlspecialchars($tr['dep_time']); ?></td>
                                <td class="extra-small text-secondary text-nowrap"><?php echo htmlspecialchars($tr['run_days']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- Chhapra Kacheri (CI) 20 Scheduled Trains Table (Hindi) -->
    <section id="ci-trains-section" class="mt-5">
        <div class="card border shadow-sm rounded-4 overflow-hidden bg-white">
            <div class="p-3 p-md-4 bg-light border-bottom d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <span class="badge bg-info-subtle text-info-emphasis fw-bold px-2.5 py-1 rounded-pill extra-small mb-1">
                        <i class="bi bi-clock-fill me-1"></i> सभी समय छपरा कचहरी (CI) के अनुसार
                    </span>
                    <h2 class="h5 fw-bold font-heading text-dark mb-0">
                        छपरा कचहरी (CI) की <?php echo count($ciTrains); ?> अनुसूचित ट्रेनों की समय-सारणी
                    </h2>
                    <div class="extra-small text-muted">छपरा कचहरी स्टेशन पर रुकने वाली पैसेंजर, डीएमयू, मेमू व एक्सप्रेस ट्रेनें।</div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small">
                        <tr>
                            <th>#</th>
                            <th>ट्रेन नंबर व नाम</th>
                            <th>मार्ग (कहां से → कहां तक)</th>
                            <th>श्रेणी व प्रकार</th>
                            <th>आगमन (CI)</th>
                            <th>प्रस्थान (CI)</th>
                            <th>चलने के दिन</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        <?php foreach ($ciTrains as $i => $tr): ?>
                            <tr>
                                <td class="text-muted fw-semibold"><?php echo $i + 1; ?></td>
                                <td>
                                    <span class="badge bg-dark text-white font-monospace me-1"><?php echo htmlspecialchars($tr['train_no']); ?></span>
                                    <strong class="text-dark"><?php echo htmlspecialchars($tr['train_name']); ?></strong>
                                </td>
                                <td class="extra-small text-secondary">
                                    <span class="fw-semibold text-dark"><?php echo htmlspecialchars($tr['origin_station']); ?></span>
                                    <i class="bi bi-arrow-right mx-1 text-primary"></i>
                                    <span class="fw-semibold text-dark"><?php echo htmlspecialchars($tr['dest_station']); ?></span>
                                </td>
                                <td class="extra-small">
                                    <span class="badge bg-primary-subtle text-primary rounded-pill px-2 py-0.5 fw-semibold"><?php echo htmlspecialchars($tr['train_type']); ?></span>
                                    <?php if (!empty($tr['classes'])): ?>
                                        <div class="text-muted mt-0.5" style="font-size:0.7rem;"><?php echo htmlspecialchars($tr['classes']); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-bold text-success text-nowrap"><?php echo htmlspecialchars($tr['arr_time']); ?></td>
                                <td class="fw-bold text-danger text-nowrap"><?php echo htmlspecialchars($tr['dep_time']); ?></td>
                                <td class="extra-small text-secondary text-nowrap"><?php echo htmlspecialchars($tr['run_days']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const trainSearch = document.getElementById('trainSearchInput');
    const trainType = document.getElementById('trainTypeFilter');
    const trainRows = document.querySelectorAll('.cpr-train-row');

    function filterTrains() {
        const q = (trainSearch.value || '').toLowerCase().trim();
        const t = trainType.value;
        trainRows.forEach(row => {
            const rt = row.getAttribute('data-type');
            const txt = row.getAttribute('data-search') || '';
            const typeOk = (t === 'ALL') || (rt === t);
            const searchOk = !q || txt.includes(q);
            row.style.display = (typeOk && searchOk) ? '' : 'none';
        });
    }
    if (trainSearch && trainType) {
        trainSearch.addEventListener('input', filterTrains);
        trainType.addEventListener('change', filterTrains);
    }
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('stationSearchInput');
    const btns = document.querySelectorAll('.zone-filter-btn');
    const rows = document.querySelectorAll('.station-row');
    let activeZone = 'ALL';

    function applyFilter() {
        const q = (searchInput.value || '').toLowerCase().trim();
        rows.forEach(row => {
            const z = row.getAttribute('data-zone');
            const text = row.getAttribute('data-search') || '';
            const zoneOk = (activeZone === 'ALL') || (z === activeZone);
            const searchOk = !q || text.includes(q);
            row.style.display = (zoneOk && searchOk) ? '' : 'none';
        });
    }

    btns.forEach(btn => {
        btn.addEventListener('click', function() {
            btns.forEach(b => {
                b.classList.remove('btn-primary', 'active');
                b.classList.add('btn-outline-primary');
            });
            this.classList.remove('btn-outline-primary');
            this.classList.add('btn-primary', 'active');
            activeZone = this.getAttribute('data-zone');
            applyFilter();
        });
    });

    searchInput.addEventListener('input', applyFilter);
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
