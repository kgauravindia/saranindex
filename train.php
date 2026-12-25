<?php
require_once __DIR__ . '/includes/functions.php';

$trainNo = isset($_GET['no']) ? sanitizeInput($_GET['no']) : '';
$train = getTrainByNo($trainNo);

if (!$train) {
    require __DIR__ . '/404.php';
    exit;
}

$schedule = getTrainScheduleByNo($train['train_no']);
$trainSlugUrl = getTrainUrl($train);

$page_title = $train['train_no'] . " " . $train['train_name'] . " (" . $train['origin_station'] . " to " . $train['dest_station'] . ") – Schedule & Saran Timings | Saran Index";
$meta_description = "Check " . $train['train_no'] . " " . $train['train_name'] . " train schedule, Saran District halts (Chhapra, Sonpur, Chhapra Kacheri), platform numbers, In/Out timings, running days (" . $train['run_days'] . "), and coach classes.";
$meta_keywords = $train['train_no'] . ", " . $train['train_name'] . ", " . $train['origin_station'] . ", " . $train['dest_station'] . ", Saran Train Schedule, Chhapra Train Time Table";
$canonical_url = BASE_URL . $trainSlugUrl;

require_once __DIR__ . '/includes/header.php';
?>

<style>
.train-hero {
    background: linear-gradient(135deg, #091e3a 0%, #1e3a8a 55%, #2563eb 100%);
    color: #fff;
}
.extra-small { font-size: 0.78rem; }
</style>

<!-- Hero Banner -->
<section class="train-hero py-4 py-lg-5">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="./" class="text-white-50 text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="railway-stations" class="text-white-50 text-decoration-none">Railway Stations & Trains</a></li>
                <li class="breadcrumb-item active text-warning fw-semibold" aria-current="page"><?php echo htmlspecialchars($train['train_no']); ?></li>
            </ol>
        </nav>

        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <div class="d-inline-flex align-items-center gap-2 mb-2 flex-wrap">
                    <span class="badge bg-warning text-dark font-monospace fw-bold px-3 py-1 rounded-pill small">
                        Train #<?php echo htmlspecialchars($train['train_no']); ?>
                    </span>
                    <span class="badge bg-white bg-opacity-15 text-white px-3 py-1 rounded-pill small">
                        <?php echo htmlspecialchars($train['train_type']); ?>
                    </span>
                    <?php if (!empty($train['zone'])): ?>
                        <span class="badge bg-success text-white px-3 py-1 rounded-pill small">
                            Zone: <?php echo htmlspecialchars($train['zone']); ?>
                        </span>
                    <?php endif; ?>
                    <a href="hindi/<?php echo htmlspecialchars($trainSlugUrl); ?>" class="badge bg-white bg-opacity-10 text-white text-decoration-none px-3 py-1 rounded-pill small border border-white border-opacity-25">
                        <i class="bi bi-translate me-1"></i> हिंदी में देखें
                    </a>
                </div>
                <h1 class="fw-bolder font-heading text-white display-6 mb-2">
                    <?php echo htmlspecialchars($train['train_no'] . ' – ' . $train['train_name']); ?>
                </h1>
                <p class="text-white-50 mb-0 fs-6">
                    <i class="bi bi-geo-alt-fill text-warning me-1"></i>
                    <strong><?php echo htmlspecialchars($train['origin_station']); ?></strong>
                    <i class="bi bi-arrow-right mx-2 text-warning"></i>
                    <strong><?php echo htmlspecialchars($train['dest_station']); ?></strong>
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="https://enquiry.indianrail.gov.in/mntes/" target="_blank" rel="noopener nofollow" class="btn btn-success rounded-pill px-4 py-2 fw-bold shadow-sm">
                    <i class="bi bi-broadcast me-1"></i> Live Running Status (NTES)
                </a>
                <a href="https://indianrail.gov.in/enquiry/PNR/PnrEnquiry.jsp" target="_blank" rel="noopener nofollow" class="btn btn-info text-dark rounded-pill px-4 py-2 fw-bold shadow-sm">
                    <i class="bi bi-ticket-perforated-fill me-1"></i> PNR Status
                </a>
            </div>
        </div>
    </div>
</section>

<div class="container py-4 py-lg-5">

    <!-- Overview Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="card border shadow-2xs rounded-4 p-3.5 bg-white h-100">
                <div class="extra-small text-muted fw-semibold mb-1"><i class="bi bi-play-circle-fill text-success me-1"></i> Start Station</div>
                <div class="fw-bold text-dark"><?php echo htmlspecialchars($train['origin_station']); ?></div>
                <?php if (!empty($train['start_time'])): ?>
                    <div class="extra-small text-success fw-semibold mt-1">Dep: <?php echo htmlspecialchars($train['start_time']); ?></div>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border shadow-2xs rounded-4 p-3.5 bg-white h-100">
                <div class="extra-small text-muted fw-semibold mb-1"><i class="bi bi-stop-circle-fill text-danger me-1"></i> Destination (DSTN)</div>
                <div class="fw-bold text-dark"><?php echo htmlspecialchars($train['dest_station']); ?></div>
                <?php if (!empty($train['dstn_time'])): ?>
                    <div class="extra-small text-danger fw-semibold mt-1">Arr: <?php echo htmlspecialchars($train['dstn_time']); ?></div>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border shadow-2xs rounded-4 p-3.5 bg-white h-100">
                <div class="extra-small text-muted fw-semibold mb-1"><i class="bi bi-calendar-week-fill text-primary me-1"></i> Days of Running</div>
                <div class="fw-bold text-dark"><?php echo htmlspecialchars($train['run_days']); ?></div>
                <div class="extra-small text-muted mt-1"><?php echo htmlspecialchars($train['train_type']); ?></div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border shadow-2xs rounded-4 p-3.5 bg-white h-100">
                <div class="extra-small text-muted fw-semibold mb-1"><i class="bi bi-grid-fill text-warning me-1"></i> Coach Classes</div>
                <div class="fw-bold text-dark"><?php echo !empty($train['classes']) ? htmlspecialchars($train['classes']) : 'General / Standard'; ?></div>
                <?php if (!empty($train['zone'])): ?>
                    <div class="extra-small text-muted mt-1">Operated by <?php echo htmlspecialchars($train['zone']); ?></div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Saran District Station-Wise Schedule -->
    <div class="card border shadow-sm rounded-4 overflow-hidden bg-white mb-4">
        <div class="p-3 p-md-4 bg-light border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h2 class="h5 fw-bold font-heading text-dark mb-0">
                    <i class="bi bi-clock-fill text-primary me-1"></i> Scheduled Halts (<?php echo count($schedule); ?>)
                </h2>
                <div class="extra-small text-muted">Arrival (In Time), Departure (Out Time), and Platform (PF) details.</div>
            </div>
            <a href="trains" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">
                <i class="bi bi-arrow-left me-1"></i> All Trains
            </a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small">
                    <tr>
                        <th>#</th>
                        <th>Station Code</th>
                        <th>Station Name</th>
                        <th>Railway Zone / Block</th>
                        <th>Platform (PF)</th>
                        <th>In Time (Arr.)</th>
                        <th>Out Time (Dep.)</th>
                    </tr>
                </thead>
                <tbody class="small">
                    <?php if (!empty($schedule)): foreach ($schedule as $i => $row): ?>
                        <tr>
                            <td class="text-muted fw-semibold"><?php echo $i + 1; ?></td>
                            <td><span class="badge bg-dark text-white font-monospace px-2.5 py-1"><?php echo htmlspecialchars($row['station_code']); ?></span></td>
                            <td>
                                <a href="<?php echo htmlspecialchars(getRailwayStationUrl(['name' => $row['station_name'], 'code' => $row['station_code']])); ?>" class="fw-bold text-primary text-decoration-none"><?php echo htmlspecialchars($row['station_name']); ?></a>
                                <div class="text-muted extra-small"><?php echo htmlspecialchars($row['station_name_hi']); ?></div>
                            </td>
                            <td class="extra-small text-secondary">
                                <?php echo htmlspecialchars($row['zone'] ?? ''); ?>
                                <?php echo !empty($row['block_name']) ? '• ' . htmlspecialchars($row['block_name']) : ''; ?>
                            </td>
                            <td>
                                <?php if (!empty($row['platform'])): ?>
                                    <span class="badge bg-warning-subtle text-dark border border-warning-subtle font-monospace">PF <?php echo htmlspecialchars($row['platform']); ?></span>
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td class="fw-bold text-success text-nowrap"><?php echo htmlspecialchars($row['arr_time']); ?></td>
                            <td class="fw-bold text-danger text-nowrap"><?php echo htmlspecialchars($row['dep_time']); ?></td>
                        </tr>
                    <?php endforeach; else: ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">No Saran station stop details recorded for this train.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Disclaimer -->
    <div class="alert alert-warning border-warning-subtle rounded-4 shadow-2xs d-flex align-items-start gap-3 mb-0" role="alert">
        <i class="bi bi-exclamation-triangle-fill fs-5 text-warning-emphasis mt-0.5 flex-shrink-0"></i>
        <div class="small text-dark">
            <strong>Disclaimer:</strong> Train schedules, arrival/departure timings, cancellations, and route changes are subject to Indian Railways updates. Please confirm live running status on the official <strong>NTES</strong> (<a href="https://enquiry.indianrail.gov.in/mntes/" target="_blank" rel="noopener nofollow" class="fw-semibold text-decoration-underline">enquiry.indianrail.gov.in</a>) or official Indian Railways website/apps before your journey.
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
