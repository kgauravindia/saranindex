<?php
require_once __DIR__ . '/includes/functions.php';

$page_title = "All Railway Stations in Saran District (NER & ECR) – Station Codes & Lines | Saran Index";
$meta_description = "Complete list of all 30+ Railway Stations and Halts in Saran District (Chapra, Bihar) across both North Eastern Railway (NER Varanasi Division) and East Central Railway (ECR Sonpur Division) with station codes, lines, and blocks.";
$meta_keywords = "Railway Stations in Saran District, Chhapra Junction CPR, Sonpur Junction SEE, NER Stations Saran, ECR Stations Saran, Dighwara, Marhaura, Ekma, Mashrakh Station Code";
$canonical_url = BASE_URL . "railway-stations";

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
                        <i class="bi bi-train-front-fill me-1"></i> Indian Railways – Saran District
                    </span>
                    <a href="hindi/railway-stations" class="badge bg-white bg-opacity-10 text-white text-decoration-none px-3 py-1 rounded-pill small border border-white border-opacity-25">
                        <i class="bi bi-translate me-1"></i> हिंदी में देखें
                    </a>
                </div>
                <h1 class="fw-bolder font-heading text-white display-6 mb-2">
                    All Railway Stations in Saran District (NER & ECR)
                </h1>
                <p class="text-white-50 mb-0" style="max-width: 740px;">
                    Complete directory of all <?php echo count($stations); ?> railway stations and halts across Saran District under both <strong>East Central Railway (ECR – Sonpur Division)</strong> and <strong>North Eastern Railway (NER – Varanasi Division)</strong>.
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="trains" class="btn btn-warning text-dark rounded-pill px-4 py-2 fw-bold shadow-sm">
                    <i class="bi bi-train-front-fill me-1"></i> All <?php echo count($allTrains); ?> Trains &amp; Timetable
                </a>
                <a href="https://enquiry.indianrail.gov.in/mntes/" target="_blank" rel="noopener nofollow" class="btn btn-success rounded-pill px-4 py-2 fw-bold shadow-sm">
                    <i class="bi bi-broadcast me-1"></i> Live Train Enquiry (NTES) <i class="bi bi-box-arrow-up-right ms-1 small"></i>
                </a>
                <a href="https://indianrail.gov.in/enquiry/PNR/PnrEnquiry.jsp" target="_blank" rel="noopener nofollow" class="btn btn-info text-dark rounded-pill px-4 py-2 fw-bold shadow-sm">
                    <i class="bi bi-ticket-perforated-fill me-1"></i> PNR Status <i class="bi bi-box-arrow-up-right ms-1 small"></i>
                </a>
                <a href="map" class="btn btn-warning text-dark rounded-pill px-4 py-2 fw-bold shadow-sm">
                    <i class="bi bi-map-fill me-1"></i> Saran Rail & Physical Map
                </a>
                <a href="blocks" class="btn btn-outline-light rounded-pill px-4 py-2 fw-bold">
                    <i class="bi bi-geo-alt-fill me-1"></i> All 20 Blocks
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
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-2.5 py-1 extra-small fw-bold">East Central Railway (ECR)</span>
                    <strong class="fs-4 text-primary font-heading"><?php echo $ecrCount; ?></strong>
                </div>
                <div class="fw-bold text-dark small">Sonpur Division (HQ: Sonpur Jn)</div>
                <div class="extra-small text-muted mb-2">Covers Sonpur–Chhapra Mainline & Sonpur–Patliputra (JP Setu) route.</div>
                <a href="https://ecr.indianrailways.gov.in/" target="_blank" rel="noopener nofollow" class="extra-small fw-semibold text-primary text-decoration-none">
                    ecr.indianrailways.gov.in <i class="bi bi-box-arrow-up-right ms-1"></i>
                </a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border shadow-2xs rounded-4 p-3.5 bg-white h-100 border-start border-4 border-success">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="badge bg-success-subtle text-success rounded-pill px-2.5 py-1 extra-small fw-bold">North Eastern Railway (NER)</span>
                    <strong class="fs-4 text-success font-heading"><?php echo $nerCount; ?></strong>
                </div>
                <div class="fw-bold text-dark small">Varanasi Division (Hub: Chhapra Jn)</div>
                <div class="extra-small text-muted mb-2">Covers Chhapra–Siwan, Chhapra–Ballia & Chhapra–Thawe routes.</div>
                <a href="https://ner.indianrailways.gov.in/" target="_blank" rel="noopener nofollow" class="extra-small fw-semibold text-success text-decoration-none">
                    ner.indianrailways.gov.in <i class="bi bi-box-arrow-up-right ms-1"></i>
                </a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border shadow-2xs rounded-4 p-3.5 bg-white h-100 border-start border-4 border-warning">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-2.5 py-1 extra-small fw-bold">Total in Saran District</span>
                    <strong class="fs-4 text-dark font-heading"><?php echo count($stations); ?></strong>
                </div>
                <div class="fw-bold text-dark small">Junctions, Stations & Halts</div>
                <div class="extra-small text-muted">Major Hubs: Chhapra Jn (CPR) & Sonpur Jn (SEE).</div>
            </div>
        </div>
    </div>

    <!-- Filter & Table -->
    <div class="card border shadow-sm rounded-4 overflow-hidden bg-white">
        <div class="p-3 p-md-4 bg-light border-bottom d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h2 class="h5 fw-bold font-heading text-dark mb-0">Saran District Railway Stations Directory</h2>
                <div class="extra-small text-muted">Search by station name, code (e.g. CPR, SEE, DGA, MEW), line, or block.</div>
            </div>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <input type="text" id="stationSearchInput" class="form-control form-control-sm rounded-pill px-3" style="width: 220px;" placeholder="Search station or code...">
                <div class="btn-group btn-group-sm" role="group">
                    <button type="button" class="btn btn-primary zone-filter-btn active" data-zone="ALL">All (<?php echo count($stations); ?>)</button>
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
                        <th>Station Name</th>
                        <th>Code</th>
                        <th>Railway Zone</th>
                        <th>Division</th>
                        <th>Rail Line / Route</th>
                        <th>Block / Area</th>
                        <th>Live Status</th>
                    </tr>
                </thead>
                <tbody class="small">
                    <?php foreach ($stations as $idx => $st):
                        $searchStr = strtolower($st['name'] . ' ' . $st['name_hi'] . ' ' . $st['code'] . ' ' . $st['zone'] . ' ' . $st['division'] . ' ' . $st['line_name'] . ' ' . $st['block_name']);
                    ?>
                        <tr class="station-row" data-zone="<?php echo $st['zone']; ?>" data-search="<?php echo htmlspecialchars($searchStr); ?>">
                            <td class="text-muted fw-semibold"><?php echo $idx + 1; ?></td>
                            <td>
                                <a href="<?php echo htmlspecialchars(getRailwayStationUrl($st)); ?>" class="fw-bold text-primary text-decoration-none"><?php echo htmlspecialchars($st['name']); ?></a>
                                <div class="text-muted extra-small"><?php echo htmlspecialchars($st['name_hi']); ?> • <?php echo htmlspecialchars($st['station_type']); ?></div>
                            </td>
                            <td><span class="badge bg-dark text-white font-monospace px-2.5 py-1"><?php echo htmlspecialchars($st['code']); ?></span></td>
                            <td>
                                <span class="badge <?php echo $st['zone'] === 'ECR' ? 'bg-primary-subtle text-primary' : 'bg-success-subtle text-success'; ?> rounded-pill px-2.5 py-1 fw-bold">
                                    <?php echo $st['zone']; ?>
                                </span>
                            </td>
                            <td class="text-secondary extra-small"><?php echo htmlspecialchars($st['division']); ?></td>
                            <td class="text-secondary extra-small"><?php echo htmlspecialchars($st['line_name']); ?></td>
                            <td class="fw-semibold text-dark extra-small"><?php echo htmlspecialchars($st['block_name']); ?></td>
                            <td class="text-nowrap">
                                <?php if (!empty($stationTrainCounts[$st['code']])): ?>
                                    <a href="<?php echo htmlspecialchars(getRailwayStationUrl($st)); ?>" class="btn btn-primary btn-sm rounded-pill px-2.5 py-0.5 extra-small fw-semibold me-1">
                                        <?php echo $stationTrainCounts[$st['code']]; ?> Trains
                                    </a>
                                <?php endif; ?>
                                <a href="<?php echo htmlspecialchars(getRailwayStationUrl($st)); ?>" class="btn btn-outline-primary btn-sm rounded-pill px-2.5 py-0.5 extra-small fw-semibold">
                                    Details <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Disclaimer -->
    <div class="alert alert-warning border-warning-subtle rounded-4 shadow-2xs d-flex align-items-start gap-3 mt-4" role="alert">
        <i class="bi bi-exclamation-triangle-fill fs-5 text-warning-emphasis mt-0.5 flex-shrink-0"></i>
        <div class="small text-dark">
            <strong>Disclaimer:</strong> Train schedules, arrival/departure timings, cancellations, and route changes are subject to Indian Railways updates. Please confirm live running status on the official <strong>NTES</strong> (<a href="https://enquiry.indianrail.gov.in/mntes/" target="_blank" rel="noopener nofollow" class="fw-semibold text-decoration-underline">enquiry.indianrail.gov.in</a>) or official Indian Railways website/apps before your journey.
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
