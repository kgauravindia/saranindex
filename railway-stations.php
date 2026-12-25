<?php
require_once __DIR__ . '/includes/functions.php';

$page_title = "All Railway Stations in Saran District (NER & ECR) – Station Codes & Lines | Saran Index";
$meta_description = "Complete list of all 30+ Railway Stations and Halts in Saran District (Chapra, Bihar) across both North Eastern Railway (NER Varanasi Division) and East Central Railway (ECR Sonpur Division) with station codes, lines, and blocks.";
$meta_keywords = "Railway Stations in Saran District, Chhapra Junction CPR, Sonpur Junction SEE, NER Stations Saran, ECR Stations Saran, Dighwara, Marhaura, Ekma, Mashrakh Station Code";
$canonical_url = BASE_URL . "railway-stations";

$stations = [
    // East Central Railway (ECR) - Sonpur Division
    ['name' => 'Sonpur Junction', 'name_hi' => 'सोनपुर जंक्शन', 'code' => 'SEE', 'zone' => 'ECR', 'division' => 'Sonpur Division (HQ)', 'line' => 'Sonpur–Chhapra / Hajipur / Patliputra', 'block' => 'Sonepur', 'type' => 'Junction (NSG-3)'],
    ['name' => 'Bharpura Pahlejaghat Jn', 'name_hi' => 'भरपुरा पहलेजाघाट जं.', 'code' => 'PHLG', 'zone' => 'ECR', 'division' => 'Sonpur Division', 'line' => 'Sonpur–Patliputra (JP Setu)', 'block' => 'Sonepur', 'type' => 'Junction'],
    ['name' => 'Parmanandpur', 'name_hi' => 'परमानंदपुर', 'code' => 'PMU', 'zone' => 'ECR', 'division' => 'Sonpur Division', 'line' => 'Sonpur–Chhapra Mainline', 'block' => 'Sonepur', 'type' => 'Station'],
    ['name' => 'Nayagaon', 'name_hi' => 'नयागांव', 'code' => 'NYO', 'zone' => 'ECR', 'division' => 'Sonpur Division', 'line' => 'Sonpur–Chhapra Mainline', 'block' => 'Sonepur', 'type' => 'Station'],
    ['name' => 'Sitalpur', 'name_hi' => 'सीतलपुर', 'code' => 'STLR', 'zone' => 'ECR', 'division' => 'Sonpur Division', 'line' => 'Sonpur–Chhapra Mainline', 'block' => 'Dighwara', 'type' => 'Station'],
    ['name' => 'Maa Ambika Bhawani Halt (Ami)', 'name_hi' => 'माँ अंबिका भवानी हॉल्ट (आमी)', 'code' => 'AABH', 'zone' => 'ECR', 'division' => 'Sonpur Division', 'line' => 'Sonpur–Chhapra Mainline', 'block' => 'Dighwara', 'type' => 'Halt'],
    ['name' => 'Dighwara', 'name_hi' => 'दिघवारा', 'code' => 'DGA', 'zone' => 'ECR', 'division' => 'Sonpur Division', 'line' => 'Sonpur–Chhapra Mainline', 'block' => 'Dighwara', 'type' => 'Station'],
    ['name' => 'Awatarnagar', 'name_hi' => 'अवतारनगर', 'code' => 'ATNR', 'zone' => 'ECR', 'division' => 'Sonpur Division', 'line' => 'Sonpur–Chhapra Mainline', 'block' => 'Dariapur / Dighwara', 'type' => 'Station'],
    ['name' => 'Panchpatia Deoria Halt', 'name_hi' => 'पंचपटिया देवरिया हॉल्ट', 'code' => 'PPDA', 'zone' => 'ECR', 'division' => 'Sonpur Division', 'line' => 'Sonpur–Chhapra Mainline', 'block' => 'Dariapur', 'type' => 'Halt'],
    ['name' => 'Baragopal', 'name_hi' => 'बड़ागोपाल', 'code' => 'BAGL', 'zone' => 'ECR', 'division' => 'Sonpur Division', 'line' => 'Sonpur–Chhapra Mainline', 'block' => 'Chapra Sadar', 'type' => 'Station'],
    ['name' => 'Goldinganj', 'name_hi' => 'गोल्डिनगंज', 'code' => 'GJH', 'zone' => 'ECR', 'division' => 'Sonpur Division', 'line' => 'Sonpur–Chhapra Mainline', 'block' => 'Chapra Sadar', 'type' => 'Station'],

    // North Eastern Railway (NER) - Varanasi Division
    ['name' => 'Chhapra Junction', 'name_hi' => 'छपरा जंक्शन', 'code' => 'CPR', 'zone' => 'NER', 'division' => 'Varanasi Division', 'line' => 'Chhapra–Siwan / Ballia / Sonpur / Thawe', 'block' => 'Chapra Sadar', 'type' => 'Major Junction (NSG-2)'],
    ['name' => 'Chhapra Kacheri', 'name_hi' => 'छपरा कचहरी', 'code' => 'CI', 'zone' => 'NER', 'division' => 'Varanasi Division', 'line' => 'Chhapra–Thawe & Chhapra–Siwan', 'block' => 'Chapra Sadar', 'type' => 'Station'],
    ['name' => 'Jaiprakash University Halt', 'name_hi' => 'जयप्रकाश विश्वविद्यालय हॉल्ट', 'code' => 'JPUH', 'zone' => 'NER', 'division' => 'Varanasi Division', 'line' => 'Chhapra–Goldinganj Section', 'block' => 'Chapra Sadar', 'type' => 'Halt'],
    ['name' => 'Revelganj', 'name_hi' => 'रिविलगंज', 'code' => 'RVL', 'zone' => 'NER', 'division' => 'Varanasi Division', 'line' => 'Chhapra–Ballia Line', 'block' => 'Revelganj', 'type' => 'Station'],
    ['name' => 'Gautamsthan', 'name_hi' => 'गौतमस्थान', 'code' => 'GTST', 'zone' => 'NER', 'division' => 'Varanasi Division', 'line' => 'Chhapra–Ballia Line', 'block' => 'Revelganj', 'type' => 'Station'],
    ['name' => 'Manjhi', 'name_hi' => 'मांझी', 'code' => 'MHT', 'zone' => 'NER', 'division' => 'Varanasi Division', 'line' => 'Chhapra–Ballia Line', 'block' => 'Manjhi', 'type' => 'Station'],
    ['name' => 'Kopa Samhota', 'name_hi' => 'कोपा सम्होता', 'code' => 'KPS', 'zone' => 'NER', 'division' => 'Varanasi Division', 'line' => 'Chhapra–Siwan Line', 'block' => 'Jalalpur / Chapra', 'type' => 'Station'],
    ['name' => 'Daudpur', 'name_hi' => 'दाउदपुर', 'code' => 'DDP', 'zone' => 'NER', 'division' => 'Varanasi Division', 'line' => 'Chhapra–Siwan Line', 'block' => 'Manjhi', 'type' => 'Station'],
    ['name' => 'Ekma', 'name_hi' => 'एकमा', 'code' => 'EKMA', 'zone' => 'NER', 'division' => 'Varanasi Division', 'line' => 'Chhapra–Siwan Line', 'block' => 'Ekma', 'type' => 'Station'],
    ['name' => 'Chainwa', 'name_hi' => 'चैनवा', 'code' => 'CW', 'zone' => 'NER', 'division' => 'Varanasi Division', 'line' => 'Chhapra–Siwan Line', 'block' => 'Ekma', 'type' => 'Station'],
    ['name' => 'Khairah', 'name_hi' => 'खैरा', 'code' => 'KYH', 'zone' => 'NER', 'division' => 'Varanasi Division', 'line' => 'Chhapra–Thawe Line', 'block' => 'Nagra', 'type' => 'Station'],
    ['name' => 'Banni Mahammanpatti Halt', 'name_hi' => 'बन्नी महम्मनपट्टी हॉल्ट', 'code' => 'BMPT', 'zone' => 'NER', 'division' => 'Varanasi Division', 'line' => 'Chhapra–Thawe Line', 'block' => 'Nagra', 'type' => 'Halt'],
    ['name' => 'Paterhi', 'name_hi' => 'पटेढ़ी', 'code' => 'PEE', 'zone' => 'NER', 'division' => 'Varanasi Division', 'line' => 'Chhapra–Thawe Line', 'block' => 'Marhaura', 'type' => 'Station'],
    ['name' => 'Shilhauri Halt', 'name_hi' => 'सिल्हौरी हॉल्ट', 'code' => 'SLHI', 'zone' => 'NER', 'division' => 'Varanasi Division', 'line' => 'Chhapra–Thawe Line', 'block' => 'Marhaura', 'type' => 'Halt'],
    ['name' => 'Marhaura', 'name_hi' => 'मढ़ौरा', 'code' => 'MEW', 'zone' => 'NER', 'division' => 'Varanasi Division', 'line' => 'Chhapra–Thawe Line', 'block' => 'Marhaura', 'type' => 'Station'],
    ['name' => 'Agauthar Halt', 'name_hi' => 'अगोथर हॉल्ट', 'code' => 'AGTR', 'zone' => 'NER', 'division' => 'Varanasi Division', 'line' => 'Chhapra–Thawe Line', 'block' => 'Marhaura / Ishuapur', 'type' => 'Halt'],
    ['name' => 'Shamkauria', 'name_hi' => 'शामकौरिया', 'code' => 'SMKR', 'zone' => 'NER', 'division' => 'Varanasi Division', 'line' => 'Chhapra–Thawe Line', 'block' => 'Mashrakh', 'type' => 'Station'],
    ['name' => 'Mashrakh Junction', 'name_hi' => 'मशरख जंक्शन', 'code' => 'MHC', 'zone' => 'NER', 'division' => 'Varanasi Division', 'line' => 'Chhapra–Thawe / Maharajganj', 'block' => 'Mashrakh', 'type' => 'Junction'],
    ['name' => 'Rajapatti', 'name_hi' => 'राजापट्टी', 'code' => 'RPV', 'zone' => 'NER', 'division' => 'Varanasi Division', 'line' => 'Chhapra–Thawe Line', 'block' => 'Mashrakh / Baikunthpur', 'type' => 'Station'],
];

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
                <div class="extra-small text-muted">Covers Sonpur–Chhapra Mainline & Sonpur–Patliputra (JP Setu) route.</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border shadow-2xs rounded-4 p-3.5 bg-white h-100 border-start border-4 border-success">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="badge bg-success-subtle text-success rounded-pill px-2.5 py-1 extra-small fw-bold">North Eastern Railway (NER)</span>
                    <strong class="fs-4 text-success font-heading"><?php echo $nerCount; ?></strong>
                </div>
                <div class="fw-bold text-dark small">Varanasi Division (Hub: Chhapra Jn)</div>
                <div class="extra-small text-muted">Covers Chhapra–Siwan, Chhapra–Ballia & Chhapra–Thawe routes.</div>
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
                    </tr>
                </thead>
                <tbody class="small">
                    <?php foreach ($stations as $idx => $st):
                        $searchStr = strtolower($st['name'] . ' ' . $st['name_hi'] . ' ' . $st['code'] . ' ' . $st['zone'] . ' ' . $st['division'] . ' ' . $st['line'] . ' ' . $st['block']);
                    ?>
                        <tr class="station-row" data-zone="<?php echo $st['zone']; ?>" data-search="<?php echo htmlspecialchars($searchStr); ?>">
                            <td class="text-muted fw-semibold"><?php echo $idx + 1; ?></td>
                            <td>
                                <div class="fw-bold text-dark"><?php echo htmlspecialchars($st['name']); ?></div>
                                <div class="text-muted extra-small"><?php echo htmlspecialchars($st['name_hi']); ?> • <?php echo htmlspecialchars($st['type']); ?></div>
                            </td>
                            <td><span class="badge bg-dark text-white font-monospace px-2.5 py-1"><?php echo htmlspecialchars($st['code']); ?></span></td>
                            <td>
                                <span class="badge <?php echo $st['zone'] === 'ECR' ? 'bg-primary-subtle text-primary' : 'bg-success-subtle text-success'; ?> rounded-pill px-2.5 py-1 fw-bold">
                                    <?php echo $st['zone']; ?>
                                </span>
                            </td>
                            <td class="text-secondary extra-small"><?php echo htmlspecialchars($st['division']); ?></td>
                            <td class="text-secondary extra-small"><?php echo htmlspecialchars($st['line']); ?></td>
                            <td class="fw-semibold text-dark extra-small"><?php echo htmlspecialchars($st['block']); ?></td>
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
