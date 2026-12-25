<?php
require_once __DIR__ . '/includes/functions.php';

$page_title = "सारण जिले के सभी रेलवे स्टेशन (NER और ECR) – स्टेशन कोड व रेल लाइन | सारण इंडेक्स";
$meta_description = "सारण जिला (छपरा, बिहार) के दोनों रेलवे ज़ोन — पूर्व मध्य रेल (ECR सोनपुर मंडल) और पूर्वोत्तर रेल (NER वाराणसी मंडल) के सभी 30+ रेलवे स्टेशनों व हॉल्ट की पूरी सूची, कोड और प्रखंड जानकारी।";
$meta_keywords = "सारण रेलवे स्टेशन सूची, छपरा जंक्शन CPR, सोनपुर जंक्शन SEE, पूर्व मध्य रेल सारण, पूर्वोत्तर रेल सारण";
$canonical_url = BASE_URL . "hindi/railway-stations";

$stations = [
    // East Central Railway (ECR) - Sonpur Division
    ['name' => 'Sonpur Junction', 'name_hi' => 'सोनपुर जंक्शन', 'code' => 'SEE', 'zone' => 'ECR', 'division' => 'सोनपुर मंडल (मुख्यालय)', 'line' => 'सोनपुर–छपरा / हाजीपुर / पाटलिपुत्र', 'block' => 'सोनपुर', 'type' => 'जंक्शन (NSG-3)'],
    ['name' => 'Bharpura Pahlejaghat Jn', 'name_hi' => 'भरपुरा पहलेजाघाट जं.', 'code' => 'PHLG', 'zone' => 'ECR', 'division' => 'सोनपुर मंडल', 'line' => 'सोनपुर–पाटलिपुत्र (जेपी सेतु)', 'block' => 'सोनपुर', 'type' => 'जंक्शन'],
    ['name' => 'Parmanandpur', 'name_hi' => 'परमानंदपुर', 'code' => 'PMU', 'zone' => 'ECR', 'division' => 'सोनपुर मंडल', 'line' => 'सोनपुर–छपरा मुख्य लाइन', 'block' => 'सोनपुर', 'type' => 'स्टेशन'],
    ['name' => 'Nayagaon', 'name_hi' => 'नयागांव', 'code' => 'NYO', 'zone' => 'ECR', 'division' => 'सोनपुर मंडल', 'line' => 'सोनपुर–छपरा मुख्य लाइन', 'block' => 'सोनपुर', 'type' => 'स्टेशन'],
    ['name' => 'Sitalpur', 'name_hi' => 'सीतलपुर', 'code' => 'STLR', 'zone' => 'ECR', 'division' => 'सोनपुर मंडल', 'line' => 'सोनपुर–छपरा मुख्य लाइन', 'block' => 'दिघवारा', 'type' => 'स्टेशन'],
    ['name' => 'Maa Ambika Bhawani Halt (Ami)', 'name_hi' => 'माँ अंबिका भवानी हॉल्ट (आमी)', 'code' => 'AABH', 'zone' => 'ECR', 'division' => 'सोनपुर मंडल', 'line' => 'सोनपुर–छपरा मुख्य लाइन', 'block' => 'दिघवारा', 'type' => 'हॉल्ट'],
    ['name' => 'Dighwara', 'name_hi' => 'दिघवारा', 'code' => 'DGA', 'zone' => 'ECR', 'division' => 'सोनपुर मंडल', 'line' => 'सोनपुर–छपरा मुख्य लाइन', 'block' => 'दिघवारा', 'type' => 'स्टेशन'],
    ['name' => 'Awatarnagar', 'name_hi' => 'अवतारनगर', 'code' => 'ATNR', 'zone' => 'ECR', 'division' => 'सोनपुर मंडल', 'line' => 'सोनपुर–छपरा मुख्य लाइन', 'block' => 'दरियापुर / दिघवारा', 'type' => 'स्टेशन'],
    ['name' => 'Panchpatia Deoria Halt', 'name_hi' => 'पंचपटिया देवरिया हॉल्ट', 'code' => 'PPDA', 'zone' => 'ECR', 'division' => 'सोनपुर मंडल', 'line' => 'सोनपुर–छपरा मुख्य लाइन', 'block' => 'दरियापुर', 'type' => 'हॉल्ट'],
    ['name' => 'Baragopal', 'name_hi' => 'बड़ागोपाल', 'code' => 'BAGL', 'zone' => 'ECR', 'division' => 'सोनपुर मंडल', 'line' => 'सोनपुर–छपरा मुख्य लाइन', 'block' => 'छपरा सदर', 'type' => 'स्टेशन'],
    ['name' => 'Goldinganj', 'name_hi' => 'गोल्डिनगंज', 'code' => 'GJH', 'zone' => 'ECR', 'division' => 'सोनपुर मंडल', 'line' => 'सोनपुर–छपरा मुख्य लाइन', 'block' => 'छपरा सदर', 'type' => 'स्टेशन'],

    // North Eastern Railway (NER) - Varanasi Division
    ['name' => 'Chhapra Junction', 'name_hi' => 'छपरा जंक्शन', 'code' => 'CPR', 'zone' => 'NER', 'division' => 'वाराणसी मंडल', 'line' => 'छपरा–सिवान / बलिया / सोनपुर / थावे', 'block' => 'छपरा सदर', 'type' => 'प्रमुख जंक्शन (NSG-2)'],
    ['name' => 'Chhapra Kacheri', 'name_hi' => 'छपरा कचहरी', 'code' => 'CI', 'zone' => 'NER', 'division' => 'वाराणसी मंडल', 'line' => 'छपरा–थावे व छपरा–सिवान', 'block' => 'छपरा सदर', 'type' => 'स्टेशन'],
    ['name' => 'Jaiprakash University Halt', 'name_hi' => 'जयप्रकाश विश्वविद्यालय हॉल्ट', 'code' => 'JPUH', 'zone' => 'NER', 'division' => 'वाराणसी मंडल', 'line' => 'छपरा–गोल्डिनगंज खंड', 'block' => 'छपरा सदर', 'type' => 'हॉल्ट'],
    ['name' => 'Revelganj', 'name_hi' => 'रिविलगंज', 'code' => 'RVL', 'zone' => 'NER', 'division' => 'वाराणसी मंडल', 'line' => 'छपरा–बलिया रेल लाइन', 'block' => 'रिविलगंज', 'type' => 'स्टेशन'],
    ['name' => 'Gautamsthan', 'name_hi' => 'गौतमस्थान', 'code' => 'GTST', 'zone' => 'NER', 'division' => 'वाराणसी मंडल', 'line' => 'छपरा–बलिया रेल लाइन', 'block' => 'रिविलगंज', 'type' => 'स्टेशन'],
    ['name' => 'Manjhi', 'name_hi' => 'मांझी', 'code' => 'MHT', 'zone' => 'NER', 'division' => 'वाराणसी मंडल', 'line' => 'छपरा–बलिया रेल लाइन', 'block' => 'मांझी', 'type' => 'स्टेशन'],
    ['name' => 'Kopa Samhota', 'name_hi' => 'कोपा सम्होता', 'code' => 'KPS', 'zone' => 'NER', 'division' => 'वाराणसी मंडल', 'line' => 'छपरा–सिवान रेल लाइन', 'block' => 'जलालपुर / छपरा', 'type' => 'स्टेशन'],
    ['name' => 'Daudpur', 'name_hi' => 'दाउदपुर', 'code' => 'DDP', 'zone' => 'NER', 'division' => 'वाराणसी मंडल', 'line' => 'छपरा–सिवान रेल लाइन', 'block' => 'मांझी', 'type' => 'स्टेशन'],
    ['name' => 'Ekma', 'name_hi' => 'एकमा', 'code' => 'EKMA', 'zone' => 'NER', 'division' => 'वाराणसी मंडल', 'line' => 'छपरा–सिवान रेल लाइन', 'block' => 'एकमा', 'type' => 'स्टेशन'],
    ['name' => 'Chainwa', 'name_hi' => 'चैनवा', 'code' => 'CW', 'zone' => 'NER', 'division' => 'वाराणसी मंडल', 'line' => 'छपरा–सिवान रेल लाइन', 'block' => 'एकमा', 'type' => 'स्टेशन'],
    ['name' => 'Khairah', 'name_hi' => 'खैरा', 'code' => 'KYH', 'zone' => 'NER', 'division' => 'वाराणसी मंडल', 'line' => 'छपरा–थावे रेल लाइन', 'block' => 'नगरा', 'type' => 'स्टेशन'],
    ['name' => 'Banni Mahammanpatti Halt', 'name_hi' => 'बन्नी महम्मनपट्टी हॉल्ट', 'code' => 'BMPT', 'zone' => 'NER', 'division' => 'वाराणसी मंडल', 'line' => 'छपरा–थावे रेल लाइन', 'block' => 'नगरा', 'type' => 'हॉल्ट'],
    ['name' => 'Paterhi', 'name_hi' => 'पटेढ़ी', 'code' => 'PEE', 'zone' => 'NER', 'division' => 'वाराणसी मंडल', 'line' => 'छपरा–थावे रेल लाइन', 'block' => 'मढ़ौरा', 'type' => 'स्टेशन'],
    ['name' => 'Shilhauri Halt', 'name_hi' => 'सिल्हौरी हॉल्ट', 'code' => 'SLHI', 'zone' => 'NER', 'division' => 'वाराणसी मंडल', 'line' => 'छपरा–थावे रेल लाइन', 'block' => 'मढ़ौरा', 'type' => 'हॉल्ट'],
    ['name' => 'Marhaura', 'name_hi' => 'मढ़ौरा', 'code' => 'MEW', 'zone' => 'NER', 'division' => 'वाराणसी मंडल', 'line' => 'छपरा–थावे रेल लाइन', 'block' => 'मढ़ौरा', 'type' => 'स्टेशन'],
    ['name' => 'Agauthar Halt', 'name_hi' => 'अगोथर हॉल्ट', 'code' => 'AGTR', 'zone' => 'NER', 'division' => 'वाराणसी मंडल', 'line' => 'छपरा–थावे रेल लाइन', 'block' => 'मढ़ौरा / इसुआपुर', 'type' => 'हॉल्ट'],
    ['name' => 'Shamkauria', 'name_hi' => 'शामकौरिया', 'code' => 'SMKR', 'zone' => 'NER', 'division' => 'वाराणसी मंडल', 'line' => 'छपरा–थावे रेल लाइन', 'block' => 'मशरख', 'type' => 'स्टेशन'],
    ['name' => 'Mashrakh Junction', 'name_hi' => 'मशरख जंक्शन', 'code' => 'MHC', 'zone' => 'NER', 'division' => 'वाराणसी मंडल', 'line' => 'छपरा–थावे / महाराजगंज', 'block' => 'मशरख', 'type' => 'जंक्शन'],
    ['name' => 'Rajapatti', 'name_hi' => 'राजापट्टी', 'code' => 'RPV', 'zone' => 'NER', 'division' => 'वाराणसी मंडल', 'line' => 'छपरा–थावे रेल लाइन', 'block' => 'मशरख / बैकुंठपुर', 'type' => 'स्टेशन'],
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
                    </tr>
                </thead>
                <tbody class="small">
                    <?php foreach ($stations as $idx => $st):
                        $searchStr = strtolower($st['name'] . ' ' . $st['name_hi'] . ' ' . $st['code'] . ' ' . $st['zone'] . ' ' . $st['division'] . ' ' . $st['line'] . ' ' . $st['block']);
                    ?>
                        <tr class="station-row" data-zone="<?php echo $st['zone']; ?>" data-search="<?php echo htmlspecialchars($searchStr); ?>">
                            <td class="text-muted fw-semibold"><?php echo $idx + 1; ?></td>
                            <td>
                                <div class="fw-bold text-dark"><?php echo htmlspecialchars($st['name_hi']); ?></div>
                                <div class="text-muted extra-small"><?php echo htmlspecialchars($st['name']); ?> • <?php echo htmlspecialchars($st['type']); ?></div>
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
