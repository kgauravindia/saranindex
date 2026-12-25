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
                    <ul class="nav nav-pills gap-2 mb-2" id="trainViewTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link <?php echo $requestedStation ? '' : 'active'; ?> rounded-pill px-3.5 py-1.5 fw-bold small" id="tab-all-trains" data-bs-toggle="pill" data-bs-target="#pane-all-trains" type="button" role="tab">
                                <i class="bi bi-train-front-fill me-1"></i> All Unique Trains (<?php echo count($allTrains); ?>)
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link <?php echo $requestedStation ? 'active' : ''; ?> rounded-pill px-3.5 py-1.5 fw-bold small" id="tab-station-timetable" data-bs-toggle="pill" data-bs-target="#pane-station-timetable" type="button" role="tab">
                                <i class="bi bi-clock-fill me-1"></i> Station-Wise Time Table (<?php echo count($allTimeTable); ?> Stops)
                            </button>
                        </li>
                    </ul>
                    <div class="extra-small text-muted">View all <?php echo count($allTrains); ?> unique trains in one table or search station-wise In/Out timings.</div>
                </div>
            </div>

            <div class="tab-content">
                <!-- TAB 1: All Unique Trains Master Table -->
                <div class="tab-pane fade <?php echo $requestedStation ? '' : 'show active'; ?>" id="pane-all-trains" role="tabpanel">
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
                                    <th>Saran Stops</th>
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
                                        <td class="text-nowrap">
                                            <?php foreach (array_filter(array_map('trim', explode(',', $tr['saran_stations'] ?? ''))) as $sc): ?>
                                                <span class="badge bg-secondary-subtle text-dark font-monospace me-1"><?php echo htmlspecialchars($sc); ?></span>
                                            <?php endforeach; ?>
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

                <!-- TAB 2: Station-Wise Time Table (In Time / Out Time) -->
                <div class="tab-pane fade <?php echo $requestedStation ? 'show active' : ''; ?>" id="pane-station-timetable" role="tabpanel">
                    <div class="p-3 bg-white border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="small fw-bold text-dark">
                            Showing <span id="visibleTrainCount"><?php echo count($allTimeTable); ?></span> Station Timings
                        </div>
                        <div class="d-flex flex-wrap gap-2 align-items-center">
                            <select id="trainStationFilter" class="form-select form-select-sm rounded-pill px-3 fw-semibold" style="width: auto;">
                                <option value="ALL">All Stations (<?php echo count($allTimeTable); ?>)</option>
                                <?php foreach ($stations as $st):
                                    if (empty($stationTrainCounts[$st['code']])) continue;
                                ?>
                                    <option value="<?php echo htmlspecialchars($st['code']); ?>" <?php echo ($requestedStation === $st['code']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($st['name'] . ' (' . $st['code'] . ') – ' . $stationTrainCounts[$st['code']]); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <select id="trainTypeFilter" class="form-select form-select-sm rounded-pill px-3" style="width: auto;">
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
                            <input type="text" id="trainSearchInput" class="form-control form-control-sm rounded-pill px-3" style="width: 220px;" placeholder="Train no, name, station, city...">
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="cprTrainsTable">
                            <thead class="table-light small">
                                <tr>
                                    <th>#</th>
                                    <th>Station Code</th>
                                    <th>Train No. & Name</th>
                                    <th>Route (From → To)</th>
                                    <th>PF</th>
                                    <th>In Time (Arr.)</th>
                                    <th>Out Time (Dep.)</th>
                                    <th>Runs On</th>
                                </tr>
                            </thead>
                            <tbody class="small">
                                <?php foreach ($allTimeTable as $i => $tr):
                                    $trSearch = strtolower($tr['station_code'] . ' ' . $tr['station_name'] . ' ' . $tr['train_no'] . ' ' . $tr['train_name'] . ' ' . $tr['origin_station'] . ' ' . $tr['dest_station'] . ' ' . $tr['train_type'] . ' ' . $tr['run_days']);
                                ?>
                                    <tr class="cpr-train-row" data-station="<?php echo htmlspecialchars($tr['station_code']); ?>" data-type="<?php echo htmlspecialchars($tr['train_type']); ?>" data-search="<?php echo htmlspecialchars($trSearch); ?>">
                                        <td class="text-muted fw-semibold"><?php echo $i + 1; ?></td>
                                        <td class="text-nowrap">
                                            <span class="badge bg-secondary-subtle text-dark font-monospace fw-bold px-2 py-1"><?php echo htmlspecialchars($tr['station_code']); ?></span>
                                        </td>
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
                                        <td class="extra-small text-secondary text-nowrap"><?php echo htmlspecialchars($tr['run_days']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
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

    const trainSearch = document.getElementById('trainSearchInput');
    const trainType = document.getElementById('trainTypeFilter');
    const trainStation = document.getElementById('trainStationFilter');
    const trainRows = document.querySelectorAll('.cpr-train-row');
    const countEl = document.getElementById('visibleTrainCount');

    function filterTrains() {
        const q = (trainSearch.value || '').toLowerCase().trim();
        const t = trainType.value;
        const s = trainStation.value;
        let visible = 0;
        trainRows.forEach(row => {
            const rs = row.getAttribute('data-station');
            const rt = row.getAttribute('data-type');
            const txt = row.getAttribute('data-search') || '';
            const stOk = (s === 'ALL') || (rs === s);
            const typeOk = (t === 'ALL') || (rt === t);
            const searchOk = !q || txt.includes(q);
            const show = stOk && typeOk && searchOk;
            row.style.display = show ? '' : 'none';
            if (show) {
                visible++;
                if (row.cells[0]) row.cells[0].textContent = visible;
            }
        });
        if (countEl) countEl.textContent = visible;
    }

    if (trainSearch && trainType && trainStation) {
        trainSearch.addEventListener('input', filterTrains);
        trainType.addEventListener('change', filterTrains);
        trainStation.addEventListener('change', filterTrains);
        filterTrains();
    }
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
