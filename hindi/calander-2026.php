<?php
require_once __DIR__ . '/includes/functions.php';

date_default_timezone_set('Asia/Kolkata');

$page_title = "बिहार व पूर्व मध्य रेल कैलेंडर 2026 – अवकाश, त्योहार व शक संवत् 1947–1948 | सारण इंडेक्स";
$meta_description = "सारण जिला एवं बिहार का संपूर्ण 2026 कैलेंडर: बिहार सरकार अवकाश, व्यवहार न्यायालय छपरा, बैंक अवकाश, पूर्व मध्य रेल (ECR) 2026 कैलेंडर PDF एवं प्रमुख पर्व-त्योहार।";
$meta_keywords = "बिहार कैलेंडर 2026, पूर्व मध्य रेल कैलेंडर 2026, सारण अवकाश सूची 2026, पटना हाई कोर्ट कैलेंडर 2026";
$canonical_url = BASE_URL . "hindi/calander-2026";

$holidays2026 = getBiharHolidays2026();

$holidayMap = [];
foreach ($holidays2026 as $h) {
    $holidayMap[$h['date']][] = $h;
}

$monthNamesHi = [
    1 => 'जनवरी', 2 => 'फ़रवरी', 3 => 'मार्च', 4 => 'अप्रैल',
    5 => 'मई', 6 => 'जून', 7 => 'जुलाई', 8 => 'अगस्त',
    9 => 'सितंबर', 10 => 'अक्टूबर', 11 => 'नवंबर', 12 => 'दिसंबर'
];
$sakaMonthHeadersHi = [
    1 => 'पौष–माघ (1947)', 2 => 'माघ–फाल्गुन (1947)', 3 => 'फाल्गुन–चैत्र (1947–48)',
    4 => 'चैत्र–वैशाख (1948)', 5 => 'वैशाख–ज्येष्ठ (1948)', 6 => 'ज्येष्ठ–आषाढ़ (1948)',
    7 => 'आषाढ़–श्रावण (1948)', 8 => 'श्रावण–भाद्रपद (1948)', 9 => 'भाद्रपद–आश्विन (1948)',
    10 => 'आश्विन–कार्तिक (1948)', 11 => 'कार्तिक–अग्रहायण (1948)', 12 => 'अग्रहायण–पौष (1948)'
];
$dayNamesHi = [
    'Monday' => 'सोमवार', 'Tuesday' => 'मंगलवार', 'Wednesday' => 'बुधवार',
    'Thursday' => 'गुरुवार', 'Friday' => 'शुक्रवार', 'Saturday' => 'शनिवार', 'Sunday' => 'रविवार'
];

require_once __DIR__ . '/includes/header.php';
?>

<style>
.cal-hero {
    background: linear-gradient(135deg, #091e3a 0%, #1e3a8a 55%, #2563eb 100%);
    color: #fff;
}
.cal-month-card {
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    background: #fff;
    overflow: hidden;
    transition: transform .2s ease, box-shadow .2s ease;
}
.cal-month-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 24px -8px rgba(30, 64, 175, .12);
}
.cal-grid {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.82rem;
}
.cal-grid th {
    text-align: center;
    padding: 6px 2px;
    font-weight: 700;
    color: #64748b;
    font-size: 0.72rem;
    border-bottom: 1px solid #f1f5f9;
}
.cal-grid td {
    text-align: center;
    padding: 5px 2px;
    height: 36px;
    vertical-align: middle;
}
.cal-day-pill {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    font-weight: 600;
}
.cal-sun { color: #dc2626; }
.cal-sat24 { background: #fef3c7; color: #92400e; }
.cal-holiday { background: #fee2e2; color: #b91c1c; font-weight: 700; cursor: pointer; border: 1px solid #fca5a5; }
.cal-festival { background: #ede9fe; color: #6d28d9; font-weight: 700; cursor: pointer; border: 1px solid #c4b5fd; }
.cal-today { background: #2563eb !important; color: #fff !important; font-weight: 800; box-shadow: 0 0 0 3px rgba(37, 99, 235, .25); }
.extra-small { font-size: 0.75rem; }
</style>

<!-- Hero Banner -->
<section class="cal-hero py-4 py-lg-5">
    <div class="container">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <div class="d-inline-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-warning text-dark fw-bold px-3 py-1 rounded-pill small">
                        <i class="bi bi-calendar2-week-fill me-1"></i> आधिकारिक कैलेंडर 2026 एवं पूर्व मध्य रेल
                    </span>
                    <a href="../calander-2026" class="badge bg-white bg-opacity-10 text-white text-decoration-none px-3 py-1 rounded-pill small border border-white border-opacity-25">
                        <i class="bi bi-translate me-1"></i> View in English
                    </a>
                </div>
                <h1 class="fw-bolder font-heading text-white display-6 mb-2">
                    बिहार व पूर्व मध्य रेल कैलेंडर 2026 – अवकाश सूची
                </h1>
                <p class="text-white-50 mb-0" style="max-width: 720px;">
                    सारण जिला एवं बिहार का 2026 का संपूर्ण कैलेंडर: बिहार सरकार के कार्यालय, व्यवहार न्यायालय सारण, बैंक अवकाश (NI Act 1881) तथा पूर्व मध्य रेल (ECR) का आधिकारिक 2026 कैलेंडर।
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="calander-2027" class="btn btn-warning text-dark rounded-pill px-4 py-2 fw-bold shadow-sm">
                    <i class="bi bi-calendar2-plus me-1"></i> 2027 कैलेंडर
                </a>
                <a href="today" class="btn btn-light rounded-pill px-4 py-2 fw-bold shadow-sm">
                    <i class="bi bi-sun-fill text-warning me-1"></i> आज सारण में
                </a>
            </div>
        </div>
    </div>
</section>

<div class="container py-4 py-lg-5">

    <!-- Official ECR 2026 Railway Calendar PDF Card -->
    <?php
    $ecrLocalPath = dirname(__DIR__) . '/assets/calendars/ecr-calendar-2026.pdf';
    $ecrPdfUrl = file_exists($ecrLocalPath)
        ? '../assets/calendars/ecr-calendar-2026.pdf'
        : 'https://ecr.indianrailways.gov.in/ecr-view/HQ/Head%20Quarter/1767262416408-Calendar%202026%20.pdf';
    ?>
    <section class="mb-5">
        <div class="card border shadow-sm rounded-4 overflow-hidden bg-white">
            <div class="p-3 p-md-4 bg-light border-bottom d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <span class="badge bg-primary-subtle text-primary fw-bold px-2.5 py-1 rounded-pill extra-small mb-1">
                        <i class="bi bi-train-front-fill me-1"></i> पूर्व मध्य रेल (ECR) मुख्यालय
                    </span>
                    <h2 class="h5 fw-bold font-heading text-dark mb-0">आधिकारिक पूर्व मध्य रेल कैलेंडर 2026 (PDF)</h2>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?php echo htmlspecialchars($ecrPdfUrl); ?>" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">
                        <i class="bi bi-arrows-fullscreen me-1"></i> फुलस्क्रीन में खोलें
                    </a>
                    <a href="<?php echo htmlspecialchars($ecrPdfUrl); ?>" download="ECR-Calendar-2026.pdf" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold">
                        <i class="bi bi-download me-1"></i> ECR 2026 PDF डाउनलोड करें
                    </a>
                </div>
            </div>
            <div class="bg-light">
                <iframe src="<?php echo htmlspecialchars($ecrPdfUrl); ?>#view=FitH" width="100%" height="580" style="border:0; display:block;" title="पूर्व मध्य रेल कैलेंडर 2026 PDF"></iframe>
            </div>
        </div>
    </section>

    <!-- 12-Month 2026 Calendar Grid -->
    <section id="full-calendar-2026" class="mb-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <div>
                <h2 class="fw-bold font-heading text-dark h4 mb-1">
                    <i class="bi bi-calendar3 text-primary me-1"></i> संपूर्ण कैलेंडर 2026 (जनवरी – दिसंबर)
                </h2>
                <p class="text-muted small mb-0">शक संवत् 1947–1948 एवं सरकारी, न्यायालय व बैंक अवकाश तिथियां।</p>
            </div>
            <div class="d-flex flex-wrap gap-2 extra-small fw-semibold">
                <span class="badge bg-danger-subtle text-danger border px-2.5 py-1 rounded-pill">राजपत्रित / न्यायालय अवकाश</span>
                <span class="badge px-2.5 py-1 rounded-pill border" style="background:#ede9fe;color:#6d28d9;">प्रमुख त्योहार</span>
                <span class="badge px-2.5 py-1 rounded-pill border" style="background:#fef3c7;color:#92400e;">दूसरा / चौथा शनिवार (बैंक बंद)</span>
            </div>
        </div>

        <div class="row g-3">
            <?php for ($m = 1; $m <= 12; $m++):
                $firstDayTs = mktime(0, 0, 0, $m, 1, 2026);
                $daysInMonth = (int)date('t', $firstDayTs);
                $startWeekday = (int)date('w', $firstDayTs);
                $monthHolidays = [];
            ?>
                <div class="col-md-6 col-lg-4">
                    <div class="cal-month-card h-100 d-flex flex-column">
                        <div class="px-3 py-2.5 bg-light border-bottom d-flex justify-content-between align-items-center">
                            <div>
                                <strong class="font-heading text-dark d-block"><?php echo $monthNamesHi[$m]; ?> 2026</strong>
                                <span class="text-muted" style="font-size:0.68rem;"><?php echo $sakaMonthHeadersHi[$m]; ?></span>
                            </div>
                            <span class="extra-small text-muted fw-semibold"><?php echo $daysInMonth; ?> दिन</span>
                        </div>
                        <div class="p-2.5">
                            <table class="cal-grid">
                                <thead>
                                    <tr>
                                        <th class="text-danger">रवि</th>
                                        <th>सोम</th>
                                        <th>मंगल</th>
                                        <th>बुध</th>
                                        <th>गुरु</th>
                                        <th>शुक्र</th>
                                        <th>शनि</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                    <?php
                                    for ($blank = 0; $blank < $startWeekday; $blank++) {
                                        echo '<td></td>';
                                    }
                                    $col = $startWeekday;
                                    for ($d = 1; $d <= $daysInMonth; $d++) {
                                        if ($col === 7) {
                                            echo '</tr><tr>';
                                            $col = 0;
                                        }
                                        $dateStr = sprintf('2026-%02d-%02d', $m, $d);
                                        $isToday = ($dateStr === date('Y-m-d'));
                                        $isSun = ($col === 0);
                                        $isSat24 = isSecondOrFourthSaturday($dateStr);
                                        $dayEvents = $holidayMap[$dateStr] ?? [];

                                        $classes = ['cal-day-pill'];
                                        $titleAttr = '';
                                        if (!empty($dayEvents)) {
                                            $names = array_map(fn($e) => $e['name_hi'], $dayEvents);
                                            $titleAttr = implode(' / ', $names);
                                            $isOnlyFestival = true;
                                            foreach ($dayEvents as $ev) {
                                                if (in_array('GOVT', $ev['type']) || in_array('COURT', $ev['type']) || in_array('BANK', $ev['type'])) {
                                                    $isOnlyFestival = false;
                                                    break;
                                                }
                                            }
                                            $classes[] = $isOnlyFestival ? 'cal-festival' : 'cal-holiday';
                                            $monthHolidays[] = ['day' => $d, 'events' => $dayEvents];
                                        } elseif ($isSat24) {
                                            $classes[] = 'cal-sat24';
                                            $titleAttr = 'दूसरा / चौथा शनिवार बैंक अवकाश';
                                        } elseif ($isSun) {
                                            $classes[] = 'cal-sun';
                                        }
                                        if ($isToday) {
                                            $classes[] = 'cal-today';
                                        }

                                        $panchangDay = getTodayHinduPanchang($dateStr);
                                        $sakaNote = $panchangDay['saka_day'] . ' ' . $panchangDay['saka_month_hi'] . ' ' . $panchangDay['saka_year'];
                                        $fullTitle = $titleAttr ? ($titleAttr . ' | शक: ' . $sakaNote) : ('शक: ' . $sakaNote);
                                        echo '<td><span class="' . implode(' ', $classes) . '" title="' . htmlspecialchars($fullTitle) . '">' . $d . '</span><div class="text-muted" style="font-size:0.62rem;line-height:1;">' . $panchangDay['saka_day'] . '</div></td>';
                                        $col++;
                                    }
                                    while ($col > 0 && $col < 7) {
                                        echo '<td></td>';
                                        $col++;
                                    }
                                    ?>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <?php if (!empty($monthHolidays)): ?>
                            <div class="mt-auto px-3 py-2 bg-light bg-opacity-50 border-top extra-small">
                                <?php foreach ($monthHolidays as $mh):
                                    $label = implode(', ', array_map(fn($e) => $e['name_hi'], $mh['events']));
                                ?>
                                    <div class="text-truncate text-secondary">
                                        <strong class="text-danger"><?php echo $mh['day']; ?>:</strong> <?php echo htmlspecialchars($label); ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endfor; ?>
        </div>
    </section>

    <!-- Complete Filterable 2026 Holiday & Festival Table -->
    <section class="mb-4">
        <div class="card border shadow-2xs rounded-4 overflow-hidden bg-white">
            <div class="p-4 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <h2 class="fw-bold font-heading text-dark h5 mb-1">2026 बिहार अवकाश एवं त्योहार की संपूर्ण सूची</h2>
                    <p class="text-muted extra-small mb-0">श्रेणी के अनुसार फ़िल्टर करें या त्योहार/अवकाश के नाम से खोजें।</p>
                </div>
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <input type="text" id="holidaySearchInput" class="form-control form-control-sm rounded-pill px-3" style="width: 210px;" placeholder="त्योहार या तिथि खोजें...">
                    <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-primary holiday-filter-btn active" data-type="ALL">सभी</button>
                        <button type="button" class="btn btn-outline-primary holiday-filter-btn" data-type="FESTIVAL">त्योहार</button>
                        <button type="button" class="btn btn-outline-primary holiday-filter-btn" data-type="GOVT">सरकारी</button>
                        <button type="button" class="btn btn-outline-primary holiday-filter-btn" data-type="COURT">न्यायालय</button>
                        <button type="button" class="btn btn-outline-primary holiday-filter-btn" data-type="BANK">बैंक</button>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="holidays2026Table">
                    <thead class="table-light small">
                        <tr>
                            <th>तिथि</th>
                            <th>दिन</th>
                            <th>पर्व / अवकाश</th>
                            <th>विवरण</th>
                            <th>लागू क्षेत्र</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        <?php foreach ($holidays2026 as $h):
                            $ts = strtotime($h['date']);
                            $mNum = (int)date('n', $ts);
                            $dayEn = date('l', $ts);
                            $typesStr = implode(',', $h['type']);
                            $searchStr = strtolower($h['name'] . ' ' . $h['name_hi'] . ' ' . ($h['desc_hi'] ?? '') . ' ' . date('d M Y F', $ts));
                        ?>
                            <tr class="holiday-row" data-types="<?php echo htmlspecialchars($typesStr); ?>" data-search="<?php echo htmlspecialchars($searchStr); ?>">
                                <td class="fw-bold text-nowrap"><?php echo date('d', $ts) . ' ' . $monthNamesHi[$mNum] . ' ' . date('Y', $ts); ?></td>
                                <td class="text-muted text-nowrap"><?php echo $dayNamesHi[$dayEn] ?? $dayEn; ?></td>
                                <td>
                                    <div class="fw-bold text-dark"><?php echo htmlspecialchars($h['name_hi']); ?></div>
                                    <div class="text-muted extra-small"><?php echo htmlspecialchars($h['name']); ?></div>
                                </td>
                                <td class="text-secondary extra-small"><?php echo htmlspecialchars($h['desc_hi'] ?? $h['desc']); ?></td>
                                <td class="text-nowrap">
                                    <?php if (in_array('FESTIVAL', $h['type'])): ?><span class="badge extra-small me-1" style="background:#f3e8ff;color:#6b21a8;">त्योहार</span><?php endif; ?>
                                    <?php if (in_array('GOVT', $h['type'])): ?><span class="badge bg-success-subtle text-success extra-small me-1">सरकारी</span><?php endif; ?>
                                    <?php if (in_array('COURT', $h['type'])): ?><span class="badge bg-dark-subtle text-dark extra-small me-1">न्यायालय</span><?php endif; ?>
                                    <?php if (in_array('BANK', $h['type'])): ?><span class="badge bg-info-subtle text-info-emphasis extra-small">बैंक</span><?php endif; ?>
                                </td>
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
    const searchInput = document.getElementById('holidaySearchInput');
    const btns = document.querySelectorAll('.holiday-filter-btn');
    const rows = document.querySelectorAll('.holiday-row');
    let activeType = 'ALL';

    function applyFilter() {
        const q = (searchInput.value || '').toLowerCase().trim();
        rows.forEach(row => {
            const types = (row.getAttribute('data-types') || '').split(',');
            const text = row.getAttribute('data-search') || '';
            const typeOk = (activeType === 'ALL') || types.includes(activeType);
            const searchOk = !q || text.includes(q);
            row.style.display = (typeOk && searchOk) ? '' : 'none';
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
            activeType = this.getAttribute('data-type');
            applyFilter();
        });
    });

    searchInput.addEventListener('input', applyFilter);
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
