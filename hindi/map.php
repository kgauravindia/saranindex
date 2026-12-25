<?php
require_once __DIR__ . '/includes/functions.php';

$page_title = "सारण जिला का मानचित्र (छपरा, बिहार) – भौतिक, प्रशासनिक एवं प्रखंड नक्शा | सारण इंडेक्स";
$meta_description = "सारण जिला (छपरा, बिहार) का आधिकारिक प्रशासनिक मानचित्र एवं उच्च-रिज़ॉल्यूशन भौतिक मानचित्र (PDF): सभी 3 अनुमंडल (सदर, मढ़ौरा, सोनपुर), 20 प्रखंड, राष्ट्रीय/राज्य राजमार्ग, रेलवे लाइन और गंगा-घाघरा-गंडक नदियां देखें।";
$meta_keywords = "सारण जिला मानचित्र, छपरा नक्शा, सारण प्रखंड मानचित्र, सारण भौतिक मानचित्र PDF";
$canonical_url = BASE_URL . "hindi/map";

$blocks = getBlocks();

require_once __DIR__ . '/includes/header.php';
?>

<style>
.map-hero {
    background: linear-gradient(135deg, #091e3a 0%, #1e3a8a 55%, #2563eb 100%);
    color: #fff;
}
.map-frame-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    overflow: hidden;
}
.map-img-preview {
    width: 100%;
    height: auto;
    display: block;
    cursor: zoom-in;
}
.extra-small { font-size: 0.78rem; }
</style>

<!-- Hero Banner -->
<section class="map-hero py-4 py-lg-5">
    <div class="container">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <div class="d-inline-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-warning text-dark fw-bold px-3 py-1 rounded-pill small">
                        <i class="bi bi-map-fill me-1"></i> सारण जिला भूगोल एवं मानचित्र
                    </span>
                    <a href="../map" class="badge bg-white bg-opacity-10 text-white text-decoration-none px-3 py-1 rounded-pill small border border-white border-opacity-25">
                        <i class="bi bi-translate me-1"></i> View in English
                    </a>
                </div>
                <h1 class="fw-bolder font-heading text-white display-6 mb-2">
                    सारण जिला का मानचित्र (छपरा, बिहार)
                </h1>
                <p class="text-white-50 mb-0" style="max-width: 740px;">
                    सारण जिले के 3 अनुमंडल (छपरा सदर, मढ़ौरा, सोनपुर), सभी 20 प्रखंड, प्रमुख सड़कें, रेलवे स्टेशन, तटबंध तथा गंगा–घाघरा–गंडक नदियों का संपूर्ण प्रशासनिक एवं भौतिक मानचित्र।
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="../assets/maps/saran-district-physical-map.pdf" download="Saran-District-Physical-Map.pdf" class="btn btn-warning text-dark rounded-pill px-4 py-2 fw-bold shadow-sm">
                    <i class="bi bi-file-earmark-pdf-fill me-1"></i> भौतिक मानचित्र PDF डाउनलोड करें
                </a>
                <a href="blocks" class="btn btn-outline-light rounded-pill px-4 py-2 fw-bold">
                    <i class="bi bi-geo-alt-fill me-1"></i> सभी 20 प्रखंड
                </a>
            </div>
        </div>
    </div>
</section>

<div class="container py-4 py-lg-5">

    <!-- Quick Geographic Highlights -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-4 bg-white border shadow-2xs h-100 text-center">
                <div class="text-primary fw-bold fs-4 font-heading">3</div>
                <div class="small fw-semibold text-dark">अनुमंडल</div>
                <div class="extra-small text-muted">सदर, मढ़ौरा, सोनपुर</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-4 bg-white border shadow-2xs h-100 text-center">
                <div class="text-success fw-bold fs-4 font-heading">20</div>
                <div class="small fw-semibold text-dark">प्रखंड (ब्लॉक)</div>
                <div class="extra-small text-muted">318+ ग्राम पंचायतें</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-4 bg-white border shadow-2xs h-100 text-center">
                <div class="text-info fw-bold fs-4 font-heading">2,641 वर्ग किमी</div>
                <div class="small fw-semibold text-dark">कुल क्षेत्रफल</div>
                <div class="extra-small text-muted">25°36'N – 26°13'N</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-4 bg-white border shadow-2xs h-100 text-center">
                <div class="text-danger fw-bold fs-4 font-heading">3 नदियां</div>
                <div class="small fw-semibold text-dark">गंगा, घाघरा, गंडक</div>
                <div class="extra-small text-muted">त्रि-नदी संगम</div>
            </div>
        </div>
    </div>

    <!-- Map Tabs -->
    <div class="card border shadow-sm rounded-4 overflow-hidden bg-white mb-5">
        <div class="card-header bg-light border-bottom p-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <ul class="nav nav-pills gap-2" id="saranMapTabsHi" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active rounded-pill px-3.5 py-2 fw-bold small" data-bs-toggle="pill" data-bs-target="#pane-physical-map-hi" type="button" role="tab">
                        <i class="bi bi-file-earmark-pdf-fill me-1"></i> भौतिक मानचित्र (PDF)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3.5 py-2 fw-bold small" data-bs-toggle="pill" data-bs-target="#pane-admin-map-hi" type="button" role="tab">
                        <i class="bi bi-image-fill me-1"></i> जिला व प्रखंड मानचित्र (JPG)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3.5 py-2 fw-bold small" data-bs-toggle="pill" data-bs-target="#pane-live-map-hi" type="button" role="tab">
                        <i class="bi bi-geo-alt-fill me-1"></i> लाइव गूगल मैप
                    </button>
                </li>
            </ul>
            <div class="extra-small text-muted">
                स्रोत: जिला प्रशासन सारण (<a href="https://saran.nic.in/map-of-district/" target="_blank" rel="noopener nofollow" class="text-decoration-none">saran.nic.in</a>)
            </div>
        </div>

        <div class="tab-content p-3 p-md-4">
            <!-- Physical Map PDF -->
            <div class="tab-pane fade show active" id="pane-physical-map-hi" role="tabpanel">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h2 class="h5 fw-bold font-heading text-dark mb-0">सारण जिला का भौतिक मानचित्र</h2>
                        <div class="extra-small text-muted">प्रखंड मुख्यालय, रेलवे स्टेशन, राष्ट्रीय/राज्य राजमार्ग, ग्रामीण सड़कें, तटबंध, नदियां एवं अनुमंडल सीमा।</div>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="../assets/maps/saran-district-physical-map.pdf" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">
                            <i class="bi bi-arrows-fullscreen me-1"></i> फुलस्क्रीन में खोलें
                        </a>
                        <a href="../assets/maps/saran-district-physical-map.pdf" download="Saran-District-Physical-Map.pdf" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold">
                            <i class="bi bi-download me-1"></i> PDF डाउनलोड करें
                        </a>
                    </div>
                </div>
                <div class="map-frame-box">
                    <iframe src="../assets/maps/saran-district-physical-map.pdf#view=FitH" width="100%" height="720" style="border:0; display:block;" title="सारण जिला भौतिक मानचित्र PDF"></iframe>
                </div>
            </div>

            <!-- Administrative District Map JPG -->
            <div class="tab-pane fade" id="pane-admin-map-hi" role="tabpanel">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h2 class="h5 fw-bold font-heading text-dark mb-0">सारण जिला प्रशासनिक एवं प्रखंड मानचित्र</h2>
                        <div class="extra-small text-muted">बड़े आकार में देखने के लिए मानचित्र पर क्लिक करें।</div>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="../assets/maps/saran-district-map.jpg" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">
                            <i class="bi bi-zoom-in me-1"></i> पूर्ण रिज़ॉल्यूशन
                        </a>
                        <a href="../assets/maps/saran-district-map.jpg" download="Saran-District-Map.jpg" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold">
                            <i class="bi bi-download me-1"></i> छवि डाउनलोड करें
                        </a>
                    </div>
                </div>
                <div class="map-frame-box text-center p-2">
                    <a href="../assets/maps/saran-district-map.jpg" target="_blank">
                        <img src="../assets/maps/saran-district-map.jpg" alt="सारण जिला प्रशासनिक मानचित्र, बिहार" class="map-img-preview rounded-3">
                    </a>
                </div>
            </div>

            <!-- Live Google Map -->
            <div class="tab-pane fade" id="pane-live-map-hi" role="tabpanel">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h2 class="h5 fw-bold font-heading text-dark mb-0">इंटरैक्टिव मानचित्र – सारण जिला (छपरा, बिहार)</h2>
                        <div class="extra-small text-muted">छपरा शहर, प्रखंडों, राजमार्गों और प्रमुख स्थानों को देखने के लिए ज़ूम करें।</div>
                    </div>
                    <a href="https://www.google.com/maps/search/?api=1&query=Saran+District+Chapra+Bihar" target="_blank" rel="noopener nofollow" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">
                        <i class="bi bi-box-arrow-up-right me-1"></i> गूगल मैप्स पर खोलें
                    </a>
                </div>
                <div class="map-frame-box">
                    <iframe src="https://maps.google.com/maps?q=Saran+District+Bihar&z=10&output=embed" width="100%" height="560" style="border:0; display:block;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </div>

    <!-- Boundaries & All 20 Blocks -->
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card border shadow-2xs rounded-4 p-4 bg-white h-100">
                <h3 class="h5 fw-bold font-heading text-dark mb-3"><i class="bi bi-compass-fill text-primary me-1"></i> जिले की भौगोलिक सीमाएं</h3>
                <ul class="list-unstyled small mb-0 d-flex flex-column gap-2.5">
                    <li class="p-2.5 rounded-3 bg-light"><strong>उत्तर:</strong> गोपालगंज एवं सिवान जिले</li>
                    <li class="p-2.5 rounded-3 bg-light"><strong>पूर्व:</strong> मुजफ्फरपुर एवं वैशाली जिले (गंडक नदी के पार)</li>
                    <li class="p-2.5 rounded-3 bg-light"><strong>दक्षिण:</strong> पटना एवं भोजपुर जिले (गंगा नदी के पार)</li>
                    <li class="p-2.5 rounded-3 bg-light"><strong>पश्चिम:</strong> सिवान एवं उत्तर प्रदेश का बलिया जिला (घाघरा नदी के पार)</li>
                </ul>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card border shadow-2xs rounded-4 p-4 bg-white h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="h5 fw-bold font-heading text-dark mb-0"><i class="bi bi-grid-3x3-gap-fill text-success me-1"></i> सारण के सभी 20 प्रखंड</h3>
                    <a href="blocks" class="small fw-semibold text-decoration-none">प्रखंड डायरेक्टरी <i class="bi bi-arrow-right"></i></a>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($blocks as $b): ?>
                        <a href="<?php echo getBlockUrl($b['slug']); ?>" class="badge bg-light text-dark border rounded-pill px-3 py-2 text-decoration-none fw-semibold">
                            <?php echo sanitizeInput(!empty($b['hindi_name']) ? $b['hindi_name'] : $b['block_name']); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
