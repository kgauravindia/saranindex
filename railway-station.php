<?php
require_once __DIR__ . '/includes/functions.php';

$stationParam = trim($_GET['station'] ?? '');
$station = getRailwayStationBySlugOrCode($stationParam);

if (!$station) {
    header("HTTP/1.1 404 Not Found");
    header("Location: " . BASE_URL . "railway-stations");
    exit;
}

$trains = getTrainsByStationCode($station['code']);
$allStations = getRailwayStations($station['zone']);
$stationSlug = getRailwayStationSlug($station);

$page_title = "{$station['name']} ({$station['code']}) Railway Station – Trains, Timetable & Route | Saran Index";
$meta_description = "Complete details for {$station['name']} ({$station['code']}) Railway Station in Saran District: {$station['zone']} ({$station['division']}), {$station['line_name']}, {$station['block_name']} block, and " . count($trains) . " scheduled trains with arrival/departure timings.";
$meta_keywords = "{$station['name']} Railway Station, {$station['code']} Train Time Table, {$station['name']} ({$station['code']}) Saran, {$station['zone']} {$station['division']}, Trains at {$station['code']}";
$canonical_url = BASE_URL . "railway-stations/" . rawurlencode($stationSlug);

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
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="./" class="text-white-50 text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="railway-stations" class="text-white-50 text-decoration-none">Railway Stations</a></li>
                <li class="breadcrumb-item active text-white fw-semibold" aria-current="page"><?php echo htmlspecialchars($station['name'] . ' (' . $station['code'] . ')'); ?></li>
            </ol>
        </nav>

        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <div class="d-inline-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-warning text-dark font-monospace fw-bold px-3 py-1 rounded-pill small">
                        <?php echo htmlspecialchars($station['code']); ?>
                    </span>
                    <span class="badge <?php echo $station['zone'] === 'ECR' ? 'bg-info text-dark' : 'bg-success text-white'; ?> fw-bold px-3 py-1 rounded-pill small">
                        <?php echo htmlspecialchars($station['zone'] . ' – ' . $station['division']); ?>
                    </span>
                    <a href="hindi/railway-stations/<?php echo rawurlencode($stationSlug); ?>" class="badge bg-white bg-opacity-10 text-white text-decoration-none px-3 py-1 rounded-pill small border border-white border-opacity-25">
                        <i class="bi bi-translate me-1"></i> हिंदी में देखें
                    </a>
                </div>
                <h1 class="fw-bolder font-heading text-white display-6 mb-1">
                    <?php echo htmlspecialchars($station['name']); ?> (<?php echo htmlspecialchars($station['code']); ?>)
                </h1>
                <p class="text-white-50 mb-0">
                    <?php echo htmlspecialchars($station['name_hi']); ?> • <?php echo htmlspecialchars($station['station_type']); ?> • <?php echo htmlspecialchars($station['line_name']); ?>
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="railway-stations" class="btn btn-outline-light rounded-pill px-4 py-2 fw-bold">
                    <i class="bi bi-arrow-left me-1"></i> All Stations
                </a>
                <a href="trains" class="btn btn-warning text-dark rounded-pill px-4 py-2 fw-bold shadow-sm">
                    <i class="bi bi-train-front-fill me-1"></i> All Trains
                </a>
            </div>
        </div>
    </div>
</section>

<div class="container py-4 py-lg-5">
    <!-- Station Info Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card border shadow-2xs rounded-4 p-3 bg-white h-100">
                <div class="extra-small text-muted fw-semibold">Station Code</div>
                <div class="fs-4 fw-bolder text-dark font-monospace mt-1"><?php echo htmlspecialchars($station['code']); ?></div>
                <div class="extra-small text-secondary"><?php echo htmlspecialchars($station['station_type']); ?></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border shadow-2xs rounded-4 p-3 bg-white h-100">
                <div class="extra-small text-muted fw-semibold">Zone &amp; Division</div>
                <div class="fs-5 fw-bold text-primary mt-1"><?php echo htmlspecialchars($station['zone']); ?></div>
                <div class="extra-small text-secondary"><?php echo htmlspecialchars($station['division']); ?></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border shadow-2xs rounded-4 p-3 bg-white h-100">
                <div class="extra-small text-muted fw-semibold">Rail Line &amp; Block</div>
                <div class="fw-bold text-dark small mt-1"><?php echo htmlspecialchars($station['line_name']); ?></div>
                <div class="extra-small text-secondary">Block: <?php echo htmlspecialchars($station['block_name']); ?></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border shadow-2xs rounded-4 p-3 bg-white h-100">
                <div class="extra-small text-muted fw-semibold">Scheduled Trains</div>
                <div class="fs-4 fw-bolder text-success mt-1"><?php echo count($trains); ?></div>
                <div class="extra-small text-secondary">Stopping at <?php echo htmlspecialchars($station['code']); ?></div>
            </div>
        </div>
    </div>

    <!-- Trains Stopping at This Station -->
    <div class="card border shadow-sm rounded-4 overflow-hidden bg-white mb-4">
        <div class="p-3 p-md-4 bg-light border-bottom d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h2 class="h5 fw-bold font-heading text-dark mb-0">
                    Trains Scheduled at <?php echo htmlspecialchars($station['name'] . ' (' . $station['code'] . ')'); ?>
                </h2>
                <div class="extra-small text-muted">
                    Showing <span id="visibleStationTrains"><?php echo count($trains); ?></span> of <?php echo count($trains); ?> trains with arrival and departure timings.
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <input type="text" id="stTrainSearch" class="form-control form-control-sm rounded-pill px-3" style="width: 240px;" placeholder="Search train no, name, route...">
            </div>
        </div>

        <?php if (!empty($trains)): ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="stationTrainsTable">
                    <thead class="table-light small">
                        <tr>
                            <th>#</th>
                            <th>Train No. &amp; Name</th>
                            <th>Route (From → To)</th>
                            <th>PF</th>
                            <th>Arr. Time</th>
                            <th>Dep. Time</th>
                            <th>Type &amp; Classes</th>
                            <th>Runs On</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        <?php foreach ($trains as $i => $tr):
                            $searchStr = strtolower($tr['train_no'] . ' ' . $tr['train_name'] . ' ' . $tr['origin_station'] . ' ' . $tr['dest_station'] . ' ' . $tr['train_type'] . ' ' . $tr['run_days']);
                        ?>
                            <tr class="st-train-row" data-search="<?php echo htmlspecialchars($searchStr); ?>">
                                <td class="text-muted fw-semibold"><?php echo $i + 1; ?></td>
                                <td>
                                    <a href="<?php echo htmlspecialchars(getTrainUrl($tr)); ?>" class="text-decoration-none">
                                        <span class="badge bg-dark text-white font-monospace me-1"><?php echo htmlspecialchars($tr['train_no']); ?></span>
                                        <strong class="text-primary"><?php echo htmlspecialchars($tr['train_name']); ?></strong>
                                    </a>
                                </td>
                                <td class="extra-small text-secondary">
                                    <span class="fw-semibold text-dark"><?php echo htmlspecialchars($tr['origin_station']); ?></span>
                                    <i class="bi bi-arrow-right mx-1 text-primary"></i>
                                    <span class="fw-semibold text-dark"><?php echo htmlspecialchars($tr['dest_station']); ?></span>
                                </td>
                                <td class="extra-small text-nowrap">
                                    <?php if (!empty($tr['platform'])): ?>
                                        <span class="badge bg-warning-subtle text-dark border border-warning-subtle font-monospace">PF <?php echo htmlspecialchars($tr['platform']); ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-bold text-success text-nowrap"><?php echo htmlspecialchars($tr['arr_time']); ?></td>
                                <td class="fw-bold text-danger text-nowrap"><?php echo htmlspecialchars($tr['dep_time']); ?></td>
                                <td class="extra-small">
                                    <span class="badge bg-primary-subtle text-primary rounded-pill px-2 py-0.5 fw-semibold"><?php echo htmlspecialchars($tr['train_type']); ?></span>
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
        <?php else: ?>
            <div class="p-4 text-center text-muted">
                No scheduled train timetable records found yet for <?php echo htmlspecialchars($station['name'] . ' (' . $station['code'] . ')'); ?>.
                <a href="trains">Browse all trains</a>.
            </div>
        <?php endif; ?>
    </div>

    <!-- Disclaimer -->
    <div class="alert alert-warning border-warning-subtle rounded-4 shadow-2xs d-flex align-items-start gap-3 mb-4" role="alert">
        <i class="bi bi-exclamation-triangle-fill fs-5 text-warning-emphasis mt-0.5 flex-shrink-0"></i>
        <div class="small text-dark">
            <strong>Disclaimer:</strong> Train schedules, arrival/departure timings, platform numbers, cancellations, and diversions are subject to change by Indian Railways without prior notice. Please confirm live running status and latest timings on the official <strong>NTES</strong> (<a href="https://enquiry.indianrail.gov.in/mntes/" target="_blank" rel="noopener nofollow" class="fw-semibold text-decoration-underline">enquiry.indianrail.gov.in</a>) or official Indian Railways website/apps before your journey.
        </div>
    </div>

    <!-- Other Stations in Same Zone -->
    <div class="card border shadow-2xs rounded-4 p-3 p-md-4 bg-white">
        <h3 class="h6 fw-bold font-heading text-dark mb-3">Other <?php echo htmlspecialchars($station['zone']); ?> Railway Stations in Saran District</h3>
        <div class="d-flex flex-wrap gap-2">
            <?php foreach ($allStations as $other): ?>
                <a href="<?php echo htmlspecialchars(getRailwayStationUrl($other)); ?>"
                   class="btn btn-sm <?php echo ($other['code'] === $station['code']) ? 'btn-primary' : 'btn-outline-secondary'; ?> rounded-pill px-3 py-1 extra-small fw-semibold">
                    <?php echo htmlspecialchars($other['name'] . ' (' . $other['code'] . ')'); ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('stTrainSearch');
    const rows = document.querySelectorAll('.st-train-row');
    const countEl = document.getElementById('visibleStationTrains');
    if (input) {
        input.addEventListener('input', function() {
            const q = (this.value || '').toLowerCase().trim();
            let vis = 0;
            rows.forEach(r => {
                const ok = !q || (r.getAttribute('data-search') || '').includes(q);
                r.style.display = ok ? '' : 'none';
                if (ok) {
                    vis++;
                    if (r.cells[0]) r.cells[0].textContent = vis;
                }
            });
            if (countEl) countEl.textContent = vis;
        });
    }
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
