<?php
require_once __DIR__ . '/includes/functions.php';

$page_title = "All Trains & Station-Wise Timetable in Saran District (CPR, SEE, CI) | Saran Index";
$meta_description = "Complete searchable directory of all 240+ trains passing through Saran District (Chhapra Jn CPR, Sonpur Jn SEE, Chhapra Kacheri CI, Dighwara DGA, Ekma, Marhaura, Mashrakh) with arrival/departure timings.";
$meta_keywords = "Trains in Saran District, Chhapra Junction Trains CPR, Sonpur Trains SEE, Chhapra Kacheri Trains CI, Saran Train Time Table, Indian Railways Saran";
$canonical_url = BASE_URL . "trains";

$stations = getRailwayStations();
$allTrains = getAllTrains();
$allTimeTable = getAllTrainTimeTable();
$stationTrainCounts = [];
foreach ($allTimeTable as $row) {
    $sc = $row['station_code'];
    $stationTrainCounts[$sc] = ($stationTrainCounts[$sc] ?? 0) + 1;
}

$requestedStation = strtoupper(trim($_GET['station'] ?? ''));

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
                        <i class="bi bi-train-front-fill me-1"></i> Saran District Train Directory
                    </span>
                    <a href="hindi/trains<?php echo $requestedStation ? '?station=' . urlencode($requestedStation) : ''; ?>" class="badge bg-white bg-opacity-10 text-white text-decoration-none px-3 py-1 rounded-pill small border border-white border-opacity-25">
                        <i class="bi bi-translate me-1"></i> हिंदी में देखें
                    </a>
                </div>
                <h1 class="fw-bolder font-heading text-white display-6 mb-2">
                    All Trains & Station-Wise Timetable (Saran District)
                </h1>
                <p class="text-white-50 mb-0" style="max-width: 740px;">
                    Search <?php echo count($allTrains); ?> unique trains and <?php echo count($allTimeTable); ?> scheduled station stops across Saran District (NER Varanasi Division &amp; ECR Sonpur Division).
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="railway-stations" class="btn btn-warning text-dark rounded-pill px-4 py-2 fw-bold shadow-sm">
                    <i class="bi bi-signpost-split-fill me-1"></i> All <?php echo count($stations); ?> Railway Stations
                </a>
                <a href="https://enquiry.indianrail.gov.in/mntes/" target="_blank" rel="noopener nofollow" class="btn btn-success rounded-pill px-4 py-2 fw-bold shadow-sm">
                    <i class="bi bi-broadcast me-1"></i> Live Train Enquiry (NTES) <i class="bi bi-box-arrow-up-right ms-1 small"></i>
                </a>
                <a href="https://indianrail.gov.in/enquiry/PNR/PnrEnquiry.jsp" target="_blank" rel="noopener nofollow" class="btn btn-info text-dark rounded-pill px-4 py-2 fw-bold shadow-sm">
                    <i class="bi bi-ticket-perforated-fill me-1"></i> PNR Status <i class="bi bi-box-arrow-up-right ms-1 small"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<div class="container py-4 py-lg-5">
    <!-- Trains Master List & Station-Wise Timetable Tabs -->
    <section id="train-timetable-section">
        <div class="card border shadow-sm rounded-4 overflow-hidden bg-white">
            <div class="p-3 p-md-4 bg-light border-bottom d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <h2 class="h5 fw-bold font-heading text-dark mb-0">
                        <i class="bi bi-train-front-fill text-primary me-1"></i> All Unique Trains (<?php echo count($allTrains); ?>)
                    </h2>
                    <div class="extra-small text-muted">Search by train number, train name, origin, destination, or Saran station code.</div>
                </div>
            </div>
                    <div class="p-3 bg-white border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="small fw-bold text-dark">
                            Showing <span id="visibleMasterCount"><?php echo count($allTrains); ?></span> of <?php echo count($allTrains); ?> Unique Trains
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <select id="masterTypeFilter" class="form-select form-select-sm rounded-pill px-3" style="width: auto;">
                                <option value="ALL">All Types</option>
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
                            <input type="text" id="masterSearchInput" class="form-control form-control-sm rounded-pill px-3" style="width: 240px;" placeholder="Search train no, name, from/to...">
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small">
                                <tr>
                                    <th>#</th>
                                    <th>Train No. & Name</th>
                                    <th>From (Start Station)</th>
                                    <th>To (DSTN Station)</th>
                                    <th>Start / DSTN Time</th>
                                    <th>Type & Classes</th>
                                    <th>Day of Running</th>
                                </tr>
                            </thead>
                            <tbody class="small">
                                <?php foreach ($allTrains as $i => $tr):
                                    $mSearch = strtolower($tr['train_no'] . ' ' . $tr['train_name'] . ' ' . $tr['origin_station'] . ' ' . $tr['dest_station'] . ' ' . ($tr['saran_stations'] ?? '') . ' ' . $tr['run_days']);
                                ?>
                                    <tr class="master-train-row" data-type="<?php echo htmlspecialchars($tr['train_type']); ?>" data-search="<?php echo htmlspecialchars($mSearch); ?>">
                                        <td class="text-muted fw-semibold"><?php echo $i + 1; ?></td>
                                        <td>
                                            <a href="<?php echo htmlspecialchars(getTrainUrl($tr)); ?>" class="text-decoration-none">
                                                <span class="badge bg-dark text-white font-monospace me-1"><?php echo htmlspecialchars($tr['train_no']); ?></span>
                                                <strong class="text-primary"><?php echo htmlspecialchars($tr['train_name']); ?></strong>
                                            </a>
                                        </td>
                                        <td class="extra-small fw-semibold text-dark"><?php echo htmlspecialchars($tr['origin_station']); ?></td>
                                        <td class="extra-small fw-semibold text-dark"><?php echo htmlspecialchars($tr['dest_station']); ?></td>
                                        <td class="extra-small text-nowrap">
                                            <?php if (!empty($tr['start_time'])): ?>
                                                <span class="badge bg-success-subtle text-success">Start: <?php echo htmlspecialchars($tr['start_time']); ?></span>
                                            <?php endif; ?>
                                            <?php if (!empty($tr['dstn_time'])): ?>
                                                <span class="badge bg-danger-subtle text-danger">End: <?php echo htmlspecialchars($tr['dstn_time']); ?></span>
                                            <?php endif; ?>
                                            <?php if (empty($tr['start_time']) && empty($tr['dstn_time'])): ?>
                                                <span class="text-muted">Pass-through</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="extra-small">
                                            <span class="badge bg-primary-subtle text-primary rounded-pill px-2 py-0.5 fw-semibold"><?php echo htmlspecialchars($tr['train_type']); ?></span>
                                            <?php if (!empty($tr['zone'])): ?>
                                                <span class="badge bg-dark-subtle text-dark rounded-pill px-2 py-0.5 fw-semibold ms-1"><?php echo htmlspecialchars($tr['zone']); ?></span>
                                            <?php endif; ?>
                                            <?php if (!empty($tr['classes'])): ?>
                                                <div class="text-muted mt-0.5" style="font-size:0.7rem;"><?php echo htmlspecialchars($tr['classes']); ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="extra-small text-secondary text-nowrap"><?php echo htmlspecialchars($tr['run_days']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

        </div>
    </section>

    <!-- Disclaimer -->
    <div class="alert alert-warning border-warning-subtle rounded-4 shadow-2xs d-flex align-items-start gap-3 mt-4 mb-0" role="alert">
        <i class="bi bi-exclamation-triangle-fill fs-5 text-warning-emphasis mt-0.5 flex-shrink-0"></i>
        <div class="small text-dark">
            <strong>Disclaimer:</strong> Train schedules, arrival/departure timings, cancellations, and route changes are subject to Indian Railways updates. Please confirm live running status on the official <strong>NTES</strong> (<a href="https://enquiry.indianrail.gov.in/mntes/" target="_blank" rel="noopener nofollow" class="fw-semibold text-decoration-underline">enquiry.indianrail.gov.in</a>) or official Indian Railways website/apps before your journey.
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const mSearch = document.getElementById('masterSearchInput');
    const mType = document.getElementById('masterTypeFilter');
    const mRows = document.querySelectorAll('.master-train-row');
    const mCount = document.getElementById('visibleMasterCount');
    function filterMaster() {
        const q = (mSearch.value || '').toLowerCase().trim();
        const t = mType.value;
        let vis = 0;
        mRows.forEach(r => {
            const ok = ((t === 'ALL') || (r.getAttribute('data-type') === t)) && (!q || (r.getAttribute('data-search') || '').includes(q));
            r.style.display = ok ? '' : 'none';
            if (ok) {
                vis++;
                if (r.cells[0]) r.cells[0].textContent = vis;
            }
        });
        if (mCount) mCount.textContent = vis;
    }
    if (mSearch && mType) {
        mSearch.addEventListener('input', filterMaster);
        mType.addEventListener('change', filterMaster);
    }

});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
