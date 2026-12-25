<?php
require_once __DIR__ . '/includes/functions.php';

$page_title = "à¤¸à¤¾à¤°à¤£ à¤œà¤¿à¤²à¥‡ à¤•à¥‡ à¤¸à¤­à¥€ à¤°à¥‡à¤²à¤µà¥‡ à¤¸à¥à¤Ÿà¥‡à¤¶à¤¨ (NER à¤”à¤° ECR) â€“ à¤¸à¥à¤Ÿà¥‡à¤¶à¤¨ à¤•à¥‹à¤¡ à¤µ à¤°à¥‡à¤² à¤²à¤¾à¤‡à¤¨ | à¤¸à¤¾à¤°à¤£ à¤‡à¤‚à¤¡à¥‡à¤•à¥à¤¸";
$meta_description = "à¤¸à¤¾à¤°à¤£ à¤œà¤¿à¤²à¤¾ (à¤›à¤ªà¤°à¤¾, à¤¬à¤¿à¤¹à¤¾à¤°) à¤•à¥‡ à¤¦à¥‹à¤¨à¥‹à¤‚ à¤°à¥‡à¤²à¤µà¥‡ à¤œà¤¼à¥‹à¤¨ â€” à¤ªà¥‚à¤°à¥à¤µ à¤®à¤§à¥à¤¯ à¤°à¥‡à¤² (ECR à¤¸à¥‹à¤¨à¤ªà¥à¤° à¤®à¤‚à¤¡à¤²) à¤”à¤° à¤ªà¥‚à¤°à¥à¤µà¥‹à¤¤à¥à¤¤à¤° à¤°à¥‡à¤² (NER à¤µà¤¾à¤°à¤¾à¤£à¤¸à¥€ à¤®à¤‚à¤¡à¤²) à¤•à¥‡ à¤¸à¤­à¥€ 30+ à¤°à¥‡à¤²à¤µà¥‡ à¤¸à¥à¤Ÿà¥‡à¤¶à¤¨à¥‹à¤‚ à¤µ à¤¹à¥‰à¤²à¥à¤Ÿ à¤•à¥€ à¤ªà¥‚à¤°à¥€ à¤¸à¥‚à¤šà¥€, à¤•à¥‹à¤¡ à¤”à¤° à¤ªà¥à¤°à¤–à¤‚à¤¡ à¤œà¤¾à¤¨à¤•à¤¾à¤°à¥€à¥¤";
$meta_keywords = "à¤¸à¤¾à¤°à¤£ à¤°à¥‡à¤²à¤µà¥‡ à¤¸à¥à¤Ÿà¥‡à¤¶à¤¨ à¤¸à¥‚à¤šà¥€, à¤›à¤ªà¤°à¤¾ à¤œà¤‚à¤•à¥à¤¶à¤¨ CPR, à¤¸à¥‹à¤¨à¤ªà¥à¤° à¤œà¤‚à¤•à¥à¤¶à¤¨ SEE, à¤ªà¥‚à¤°à¥à¤µ à¤®à¤§à¥à¤¯ à¤°à¥‡à¤² à¤¸à¤¾à¤°à¤£, à¤ªà¥‚à¤°à¥à¤µà¥‹à¤¤à¥à¤¤à¤° à¤°à¥‡à¤² à¤¸à¤¾à¤°à¤£";
$canonical_url = BASE_URL . "hindi/railway-stations";

$stations = getRailwayStations();
$allTrains = getAllTrains();
$allTimeTable = getAllTrainTimeTable();
$stationTrainCounts = [];
foreach ($allTimeTable as $row) {
    $sc = $row['station_code'];
    $stationTrainCounts[$sc] = ($stationTrainCounts[$sc] ?? 0) + 1;
}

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
                        <i class="bi bi-train-front-fill me-1"></i> à¤­à¤¾à¤°à¤¤à¥€à¤¯ à¤°à¥‡à¤² â€“ à¤¸à¤¾à¤°à¤£ à¤œà¤¿à¤²à¤¾
                    </span>
                    <a href="../railway-stations" class="badge bg-white bg-opacity-10 text-white text-decoration-none px-3 py-1 rounded-pill small border border-white border-opacity-25">
                        <i class="bi bi-translate me-1"></i> View in English
                    </a>
                </div>
                <h1 class="fw-bolder font-heading text-white display-6 mb-2">
                    à¤¸à¤¾à¤°à¤£ à¤œà¤¿à¤²à¥‡ à¤•à¥‡ à¤¸à¤­à¥€ à¤°à¥‡à¤²à¤µà¥‡ à¤¸à¥à¤Ÿà¥‡à¤¶à¤¨ (NER à¤”à¤° ECR)
                </h1>
                <p class="text-white-50 mb-0" style="max-width: 740px;">
                    à¤¸à¤¾à¤°à¤£ à¤œà¤¿à¤²à¤¾ à¤…à¤‚à¤¤à¤°à¥à¤—à¤¤ à¤¦à¥‹à¤¨à¥‹à¤‚ à¤°à¥‡à¤²à¤µà¥‡ à¤œà¤¼à¥‹à¤¨ â€” <strong>à¤ªà¥‚à¤°à¥à¤µ à¤®à¤§à¥à¤¯ à¤°à¥‡à¤² (ECR â€“ à¤¸à¥‹à¤¨à¤ªà¥à¤° à¤®à¤‚à¤¡à¤²)</strong> à¤à¤µà¤‚ <strong>à¤ªà¥‚à¤°à¥à¤µà¥‹à¤¤à¥à¤¤à¤° à¤°à¥‡à¤² (NER â€“ à¤µà¤¾à¤°à¤¾à¤£à¤¸à¥€ à¤®à¤‚à¤¡à¤²)</strong> à¤•à¥‡ à¤¸à¤­à¥€ <?php echo count($stations); ?> à¤°à¥‡à¤²à¤µà¥‡ à¤¸à¥à¤Ÿà¥‡à¤¶à¤¨à¥‹à¤‚ à¤µ à¤¹à¥‰à¤²à¥à¤Ÿ à¤•à¥€ à¤¸à¤‚à¤ªà¥‚à¤°à¥à¤£ à¤¸à¥‚à¤šà¥€à¥¤
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="trains" class="btn btn-warning text-dark rounded-pill px-4 py-2 fw-bold shadow-sm">
                    <i class="bi bi-train-front-fill me-1"></i> à¤¸à¤­à¥€ <?php echo count($allTrains); ?> à¤Ÿà¥à¤°à¥‡à¤¨à¥‡à¤‚ à¤µ à¤¸à¤®à¤¯-à¤¸à¤¾à¤°à¤£à¥€
                </a>
                <a href="https://enquiry.indianrail.gov.in/mntes/" target="_blank" rel="noopener nofollow" class="btn btn-success rounded-pill px-4 py-2 fw-bold shadow-sm">
                    <i class="bi bi-broadcast me-1"></i> à¤²à¤¾à¤‡à¤µ à¤Ÿà¥à¤°à¥‡à¤¨ à¤ªà¥‚à¤›à¤¤à¤¾à¤› (NTES) <i class="bi bi-box-arrow-up-right ms-1 small"></i>
                </a>
                <a href="https://indianrail.gov.in/enquiry/PNR/PnrEnquiry.jsp" target="_blank" rel="noopener nofollow" class="btn btn-info text-dark rounded-pill px-4 py-2 fw-bold shadow-sm">
                    <i class="bi bi-ticket-perforated-fill me-1"></i> à¤ªà¥€à¤à¤¨à¤†à¤° à¤¸à¥à¤¥à¤¿à¤¤à¤¿ (PNR) <i class="bi bi-box-arrow-up-right ms-1 small"></i>
                </a>
                <a href="map" class="btn btn-warning text-dark rounded-pill px-4 py-2 fw-bold shadow-sm">
                    <i class="bi bi-map-fill me-1"></i> à¤¸à¤¾à¤°à¤£ à¤°à¥‡à¤² à¤à¤µà¤‚ à¤­à¥Œà¤¤à¤¿à¤• à¤®à¤¾à¤¨à¤šà¤¿à¤¤à¥à¤°
                </a>
                <a href="blocks" class="btn btn-outline-light rounded-pill px-4 py-2 fw-bold">
                    <i class="bi bi-geo-alt-fill me-1"></i> à¤¸à¤­à¥€ 20 à¤ªà¥à¤°à¤–à¤‚à¤¡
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
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-2.5 py-1 extra-small fw-bold">à¤ªà¥‚à¤°à¥à¤µ à¤®à¤§à¥à¤¯ à¤°à¥‡à¤² (ECR)</span>
                    <strong class="fs-4 text-primary font-heading"><?php echo $ecrCount; ?></strong>
                </div>
                <div class="fw-bold text-dark small">à¤¸à¥‹à¤¨à¤ªà¥à¤° à¤®à¤‚à¤¡à¤² (à¤®à¥à¤–à¥à¤¯à¤¾à¤²à¤¯: à¤¸à¥‹à¤¨à¤ªà¥à¤° à¤œà¤‚.)</div>
                <div class="extra-small text-muted mb-2">à¤¸à¥‹à¤¨à¤ªà¥à¤°â€“à¤›à¤ªà¤°à¤¾ à¤®à¥à¤–à¥à¤¯ à¤²à¤¾à¤‡à¤¨ à¤à¤µà¤‚ à¤¸à¥‹à¤¨à¤ªà¥à¤°â€“à¤ªà¤¾à¤Ÿà¤²à¤¿à¤ªà¥à¤¤à¥à¤° (à¤œà¥‡à¤ªà¥€ à¤¸à¥‡à¤¤à¥) à¤®à¤¾à¤°à¥à¤—à¥¤</div>
                <a href="https://ecr.indianrailways.gov.in/" target="_blank" rel="noopener nofollow" class="extra-small fw-semibold text-primary text-decoration-none">
                    ecr.indianrailways.gov.in <i class="bi bi-box-arrow-up-right ms-1"></i>
                </a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border shadow-2xs rounded-4 p-3.5 bg-white h-100 border-start border-4 border-success">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="badge bg-success-subtle text-success rounded-pill px-2.5 py-1 extra-small fw-bold">à¤ªà¥‚à¤°à¥à¤µà¥‹à¤¤à¥à¤¤à¤° à¤°à¥‡à¤² (NER)</span>
                    <strong class="fs-4 text-success font-heading"><?php echo $nerCount; ?></strong>
                </div>
                <div class="fw-bold text-dark small">à¤µà¤¾à¤°à¤¾à¤£à¤¸à¥€ à¤®à¤‚à¤¡à¤² (à¤®à¥à¤–à¥à¤¯ à¤¹à¤¬: à¤›à¤ªà¤°à¤¾ à¤œà¤‚.)</div>
                <div class="extra-small text-muted mb-2">à¤›à¤ªà¤°à¤¾â€“à¤¸à¤¿à¤µà¤¾à¤¨, à¤›à¤ªà¤°à¤¾â€“à¤¬à¤²à¤¿à¤¯à¤¾ à¤à¤µà¤‚ à¤›à¤ªà¤°à¤¾â€“à¤¥à¤¾à¤µà¥‡ à¤°à¥‡à¤² à¤®à¤¾à¤°à¥à¤—à¥¤</div>
                <a href="https://ner.indianrailways.gov.in/" target="_blank" rel="noopener nofollow" class="extra-small fw-semibold text-success text-decoration-none">
                    ner.indianrailways.gov.in <i class="bi bi-box-arrow-up-right ms-1"></i>
                </a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border shadow-2xs rounded-4 p-3.5 bg-white h-100 border-start border-4 border-warning">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-2.5 py-1 extra-small fw-bold">à¤¸à¤¾à¤°à¤£ à¤®à¥‡à¤‚ à¤•à¥à¤² à¤¸à¥à¤Ÿà¥‡à¤¶à¤¨</span>
                    <strong class="fs-4 text-dark font-heading"><?php echo count($stations); ?></strong>
                </div>
                <div class="fw-bold text-dark small">à¤œà¤‚à¤•à¥à¤¶à¤¨, à¤¸à¥à¤Ÿà¥‡à¤¶à¤¨ à¤à¤µà¤‚ à¤¹à¥‰à¤²à¥à¤Ÿ</div>
                <div class="extra-small text-muted">à¤ªà¥à¤°à¤®à¥à¤– à¤•à¥‡à¤‚à¤¦à¥à¤°: à¤›à¤ªà¤°à¤¾ à¤œà¤‚. (CPR) à¤à¤µà¤‚ à¤¸à¥‹à¤¨à¤ªà¥à¤° à¤œà¤‚. (SEE)à¥¤</div>
            </div>
        </div>
    </div>

    <!-- Filter & Table -->
    <div class="card border shadow-sm rounded-4 overflow-hidden bg-white">
        <div class="p-3 p-md-4 bg-light border-bottom d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h2 class="h5 fw-bold font-heading text-dark mb-0">à¤¸à¤¾à¤°à¤£ à¤œà¤¿à¤²à¤¾ à¤°à¥‡à¤²à¤µà¥‡ à¤¸à¥à¤Ÿà¥‡à¤¶à¤¨ à¤¡à¤¾à¤¯à¤°à¥‡à¤•à¥à¤Ÿà¤°à¥€</h2>
                <div class="extra-small text-muted">à¤¸à¥à¤Ÿà¥‡à¤¶à¤¨ à¤¨à¤¾à¤®, à¤•à¥‹à¤¡ (à¤œà¥ˆà¤¸à¥‡ CPR, SEE, DGA, MEW), à¤°à¥‡à¤² à¤²à¤¾à¤‡à¤¨ à¤¯à¤¾ à¤ªà¥à¤°à¤–à¤‚à¤¡ à¤¸à¥‡ à¤–à¥‹à¤œà¥‡à¤‚à¥¤</div>
            </div>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <input type="text" id="stationSearchInput" class="form-control form-control-sm rounded-pill px-3" style="width: 220px;" placeholder="à¤¸à¥à¤Ÿà¥‡à¤¶à¤¨ à¤¯à¤¾ à¤•à¥‹à¤¡ à¤–à¥‹à¤œà¥‡à¤‚...">
                <div class="btn-group btn-group-sm" role="group">
                    <button type="button" class="btn btn-primary zone-filter-btn active" data-zone="ALL">à¤¸à¤­à¥€ (<?php echo count($stations); ?>)</button>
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
                        <th>à¤¸à¥à¤Ÿà¥‡à¤¶à¤¨ à¤•à¤¾ à¤¨à¤¾à¤®</th>
                        <th>à¤•à¥‹à¤¡</th>
                        <th>à¤°à¥‡à¤²à¤µà¥‡ à¤œà¤¼à¥‹à¤¨</th>
                        <th>à¤®à¤‚à¤¡à¤² (Division)</th>
                        <th>à¤°à¥‡à¤² à¤²à¤¾à¤‡à¤¨ / à¤®à¤¾à¤°à¥à¤—</th>
                        <th>à¤ªà¥à¤°à¤–à¤‚à¤¡ / à¤•à¥à¤·à¥‡à¤¤à¥à¤°</th>
                        <th>à¤²à¤¾à¤‡à¤µ à¤¸à¥à¤¥à¤¿à¤¤à¤¿</th>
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
                                <div class="text-muted extra-small"><?php echo htmlspecialchars($st['name']); ?> â€¢ <?php echo htmlspecialchars($st['station_type_hi']); ?></div>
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
                                <?php if (!empty($stationTrainCounts[$st['code']])): ?>
                                    <a href="trains?station=<?php echo urlencode($st['code']); ?>" class="btn btn-primary btn-sm rounded-pill px-2.5 py-0.5 extra-small fw-semibold me-1">
                                        <?php echo $stationTrainCounts[$st['code']]; ?> à¤Ÿà¥à¤°à¥‡à¤¨à¥‡à¤‚
                                    </a>
                                <?php endif; ?>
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
</div>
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
