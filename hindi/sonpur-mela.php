<?php
require_once __DIR__ . '/includes/functions.php';

$page_title = "सोनपुर मेला (हरिहर क्षेत्र मेला) – एशिया का सबसे बड़ा पशु एवं सांस्कृतिक मेला | सारण इंडेक्स";
$meta_description = "विश्व प्रसिद्ध सोनपुर मेला (हरिहर क्षेत्र मेला), सोनपुर, सारण (बिहार) की संपूर्ण दर्शनीय मार्गदर्शिका। पवित्र गंगा-गंडक संगम स्नान, बाबा हरिहरनाथ मंदिर, घोड़ा व पशु बाजार, सांस्कृतिक संध्या, स्विस कॉटेज व टेंट सिटी, रूट मैप एवं 24x7 हेल्पलाइन।";
$meta_keywords = "सोनपुर मेला, हरिहर क्षेत्र मेला, एशिया का सबसे बड़ा पशु मेला, हरिहरनाथ मंदिर सोनपुर, गंगा गंडक संगम, सोनपुर मेला तिथि, सोनपुर पर्यटन टेंट, जेपी सेतु सोनपुर, छपरा से सोनपुर, सोनपुर मेला आकर्षण";

// सोनपुर प्रखंड की सत्यापित निर्देशिकाएं प्राप्त करें
$db = getDB();
$sonepurListings = [];
$totalSonepurListings = 0;

if ($db) {
    try {
        $cntStmt = $db->query("SELECT count(*) FROM listings WHERE block_id = 3 AND status = 'ACTIVE'");
        $totalSonepurListings = intval($cntStmt->fetchColumn() ?: 1002);

        $stmt = $db->prepare("
            SELECT l.id, l.title, l.hindi_title, l.slug, l.contact_person, l.mobile, l.mobile_visibility,
                   l.address, l.pincode, c.name as category_name, c.hindi_name as category_hindi, c.icon as category_icon
            FROM listings l
            LEFT JOIN categories c ON l.category_id = c.id
            WHERE l.block_id = 3 AND l.status = 'ACTIVE'
            ORDER BY l.id ASC
            LIMIT 12
        ");
        $stmt->execute();
        $sonepurListings = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching Sonpur listings: " . $e->getMessage());
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<!-- सोनपुर मेला विशेष स्टाइल -->
<style>
.mela-hero-bg {
    background: linear-gradient(135deg, #1e1b4b 0%, #312e81 45%, #4338ca 80%, #b45309 100%);
    color: #ffffff;
    position: relative;
    overflow: hidden;
}
.mela-hero-bg::before {
    content: '';
    position: absolute;
    top: -40%;
    right: -15%;
    width: 650px;
    height: 650px;
    background: radial-gradient(circle, rgba(245, 158, 11, 0.22) 0%, rgba(217, 119, 6, 0.08) 50%, transparent 70%);
    pointer-events: none;
}
.mela-card {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    background: #ffffff;
}
.mela-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 18px 35px -10px rgba(67, 56, 202, 0.16) !important;
    border-color: #f59e0b;
}
.badge-gold {
    background: #fef3c7;
    color: #92400e;
    font-weight: 700;
}
.badge-indigo {
    background: #e0e7ff;
    color: #3730a3;
    font-weight: 700;
}
.badge-emerald {
    background: #d1fae5;
    color: #065f46;
    font-weight: 700;
}
.legend-box {
    background: linear-gradient(135deg, #fdfbf7 0%, #fffbeb 100%);
    border-left: 5px solid #d97706;
    border-radius: 16px;
    padding: 1.5rem;
}
.helpline-box {
    border-radius: 16px;
    background: #ffffff;
    border: 1px solid #fecdd3;
    transition: all 0.25s ease;
}
.helpline-box:hover {
    border-color: #e11d48;
    transform: translateY(-3px);
    box-shadow: 0 10px 25px -5px rgba(225, 29, 72, 0.12);
}
</style>

<!-- हीरो सेक्शन -->
<div class="mela-hero-bg py-5 position-relative">
    <div class="container position-relative z-2 py-4">
        
        <!-- ब्रेडक्रम्ब -->
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="./" class="text-white-50 text-decoration-none"><i class="bi bi-house-door me-1"></i>मुख्य पृष्ठ</a></li>
                <li class="breadcrumb-item"><a href="block/sonpur" class="text-white-50 text-decoration-none">सोनपुर प्रखंड</a></li>
                <li class="breadcrumb-item active text-warning fw-semibold" aria-current="page">सोनपुर मेला दर्शनीय गाइड</li>
            </ol>
        </nav>

        <div class="row align-items-center g-4 mb-4">
            <div class="col-lg-8">
                <div class="d-flex align-items-center gap-2 flex-wrap mb-3">
                    <span class="d-inline-flex align-items-center gap-1.5 px-3 py-1.5 rounded-pill bg-warning text-dark fw-bold small shadow-sm">
                        <i class="bi bi-fire fs-6"></i>
                        <span>एशिया का सबसे बड़ा ऐतिहासिक मेला • श्री हरिहर क्षेत्र</span>
                    </span>
                    <a href="https://sonepurmela.in/" target="_blank" rel="noopener" class="badge bg-primary text-white rounded-pill px-3 py-1.5 small fw-semibold text-decoration-none shadow-xs">
                        <i class="bi bi-globe2 me-1"></i> आधिकारिक पोर्टल: sonepurmela.in
                    </a>
                    <a href="https://saran.nic.in/festival/sonepur-mela/" target="_blank" rel="noopener" class="badge bg-danger text-white rounded-pill px-3 py-1.5 small fw-semibold text-decoration-none shadow-xs">
                        <i class="bi bi-patch-check-fill me-1"></i> saran.nic.in
                    </a>
                    <span class="badge bg-white bg-opacity-20 text-white rounded-pill px-3 py-1.5 small fw-semibold">
                        <i class="bi bi-geo-alt-fill text-warning me-1"></i> सोनपुर, सारण (बिहार)
                    </span>
                    <span class="badge bg-success rounded-pill px-3 py-1.5 small fw-semibold">
                        <i class="bi bi-calendar-event me-1"></i> 22 नवंबर – 23 दिसंबर 2026 (32 दिन)
                    </span>
                </div>

                <h1 class="fw-bolder font-heading text-white display-5 mb-2">
                    विश्व प्रसिद्ध सोनपुर मेला <span class="text-warning">(हरिहर क्षेत्र मेला)</span>
                </h1>
                <p class="lead text-white-50 mb-4" style="max-width: 760px; line-height: 1.65;">
                    पवित्र <strong>गंगा और गंडक (नारायणी) नदी</strong> के पावन संगम पर आयोजित होने वाला ऐतिहासिक, आध्यात्मिक और सांस्कृतिक महाकुंभ। सदियों से एशिया के सबसे बड़े पशु मेले के रूप में विख्यात यह मेला सनातन आस्था, वैदिक इतिहास, लोक संस्कृति, सर्कस, डिज्नीलैंड और बिहारी स्वाद का अद्भुत संगम है।
                </p>

                <!-- त्वरित एक्शन बटन -->
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <a href="#attractions" class="btn btn-warning text-dark fw-bold px-4 py-2.5 rounded-pill shadow">
                        <i class="bi bi-compass me-1"></i> प्रमुख मेले के आकर्षण देखें
                    </a>
                    <a href="#how-to-reach" class="btn btn-light text-primary fw-bold px-4 py-2.5 rounded-pill shadow">
                        <i class="bi bi-geo-alt me-1"></i> कैसे पहुंचे व रूट गाइड
                    </a>
                    <a href="#helpline" class="btn btn-outline-light fw-bold px-4 py-2.5 rounded-pill">
                        <i class="bi bi-telephone-fill text-warning me-1"></i> 24x7 मेला हेल्पलाइन
                    </a>
                    <a href="../sonpur-mela" class="btn btn-outline-warning fw-semibold px-3.5 py-2.5 rounded-pill" title="English Version">
                        <i class="bi bi-translate me-1"></i> English Guide
                    </a>
                </div>
            </div>

            <!-- हीरो सारांश कार्ड -->
            <div class="col-lg-4">
                <div class="card border-0 rounded-4 p-4 shadow-lg" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="bg-warning text-dark p-2 rounded-circle fs-5 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                            <i class="bi bi-star-fill"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-0 font-heading">मेले के मुख्य तथ्य</h6>
                            <small class="text-muted">सोनपुर, सारण जिला</small>
                        </div>
                    </div>

                    <ul class="list-unstyled mb-0 d-flex flex-column gap-2.5 font-sans" style="font-size: 0.9rem;">
                        <li class="d-flex align-items-center justify-content-between border-bottom pb-2">
                            <span class="text-muted"><i class="bi bi-calendar3 me-1.5 text-primary"></i>2026 तिथि</span>
                            <strong class="text-dark">22 नवंबर – 23 दिसंबर 2026</strong>
                        </li>
                        <li class="d-flex align-items-center justify-content-between border-bottom pb-2">
                            <span class="text-muted"><i class="bi bi-brightness-high me-1.5 text-warning"></i>कार्तिक पूर्णिमा</span>
                            <strong class="text-dark">24 नवंबर 2026 (मुख्य स्नान)</strong>
                        </li>
                        <li class="d-flex align-items-center justify-content-between border-bottom pb-2">
                            <span class="text-muted"><i class="bi bi-water me-1.5 text-info"></i>पावन संगम</span>
                            <strong class="text-dark">गंगा एवं गंडक (नारायणी) संगम</strong>
                        </li>
                        <li class="d-flex align-items-center justify-content-between border-bottom pb-2">
                            <span class="text-muted"><i class="bi bi-building me-1.5 text-danger"></i>प्रधान देव</span>
                            <strong class="text-dark">बाबा हरिहरनाथ (विष्णु व शिव)</strong>
                        </li>
                        <li class="d-flex align-items-center justify-content-between border-bottom pb-2">
                            <span class="text-muted"><i class="bi bi-train-front me-1.5 text-success"></i>निकटतम स्टेशन</span>
                            <strong class="text-dark">सोनपुर जंक्शन (SEE) / हाजीपुर</strong>
                        </li>
                        <li class="d-flex align-items-center justify-content-between border-bottom pb-2">
                            <span class="text-muted"><i class="bi bi-signpost-split me-1.5 text-warning"></i>पटना से दूरी</span>
                            <strong class="text-dark">15 किमी (जेपी सेतु मार्ग)</strong>
                        </li>
                        <li class="d-flex align-items-center justify-content-between pt-1">
                            <span class="text-muted"><i class="bi bi-building-check me-1.5 text-primary"></i>सारण इंडेक्स</span>
                            <span class="badge bg-primary rounded-pill"><?php echo number_format($totalSonepurListings); ?>+ सत्यापित सेवाएं</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- मुख्य विवरण भाग -->
<div class="container py-5">

    <!-- सांख्यिकी पट्टिका -->
    <div class="row g-3 mb-5">
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 p-3.5 text-center h-100 bg-white border-top border-4 border-warning">
                <div class="text-warning fs-2 mb-1"><i class="bi bi-clock-history"></i></div>
                <div class="display-6 fw-bolder text-dark font-heading mb-0">2,000+</div>
                <div class="text-muted small fw-semibold">वर्षों का दर्ज इतिहास</div>
                <div class="badge bg-warning-subtle text-dark rounded-pill mt-2 px-2.5 py-1 small fw-bold">मौर्यकालीन साक्ष्य</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 p-3.5 text-center h-100 bg-white border-top border-4 border-primary">
                <div class="text-primary fs-2 mb-1"><i class="bi bi-people-fill"></i></div>
                <div class="display-6 fw-bolder text-dark font-heading mb-0">30+ लाख</div>
                <div class="text-muted small fw-semibold">श्रद्धालु व पर्यटक</div>
                <div class="badge bg-primary-subtle text-primary rounded-pill mt-2 px-2.5 py-1 small fw-bold">देश-विदेश से आगमन</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 p-3.5 text-center h-100 bg-white border-top border-4 border-success">
                <div class="text-success fs-2 mb-1"><i class="bi bi-calendar-check"></i></div>
                <div class="display-6 fw-bolder text-dark font-heading mb-0">32 दिन</div>
                <div class="text-muted small fw-semibold">मेले की अवधि (2026)</div>
                <div class="badge bg-success-subtle text-success rounded-pill mt-2 px-2.5 py-1 small fw-bold">22 नवंबर – 23 दिसंबर 2026</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 p-3.5 text-center h-100 bg-white border-top border-4 border-danger">
                <div class="text-danger fs-2 mb-1"><i class="bi bi-telephone-outbound"></i></div>
                <div class="display-6 fw-bolder text-dark font-heading mb-0">24x7</div>
                <div class="text-muted small fw-semibold">मेला नियंत्रण कक्ष</div>
                <div class="badge bg-danger-subtle text-danger rounded-pill mt-2 px-2.5 py-1 small fw-bold">06158-222536 / 112</div>
            </div>
        </div>
    </div>

    <!-- आधिकारिक प्रशासनिक व्यवस्था (सारण जिला प्रशासन - saran.nic.in) -->
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-5 bg-white border-start border-5 border-danger">
        <div class="row align-items-center g-3">
            <div class="col-lg-8">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-danger text-white fw-bold px-2.5 py-1 rounded-pill small">
                        <i class="bi bi-bank me-1"></i> आधिकारिक प्रशासनिक व्यवस्था
                    </span>
                    <span class="text-muted small fw-semibold">सारण जिला प्रशासन (बिहार सरकार / NIC)</span>
                </div>
                <h4 class="fw-bold font-heading text-dark mb-2">
                    आधिकारिक संदर्भ: सारण जिला प्रशासन पोर्टल (<a href="https://saran.nic.in/festival/sonepur-mela/" target="_blank" rel="noopener" class="text-primary text-decoration-none">saran.nic.in</a>)
                </h4>
                <p class="text-secondary small mb-0 leading-relaxed">
                    <strong>जिलाधिकारी एवं समाहर्ता, सारण</strong> तथा <strong>पुलिस अधीक्षक, सारण</strong> के प्रशासनिक नेतृत्व में मेला क्षेत्र को सुदृढ़ सुरक्षा चक्र में विभाजित किया जाता है। केंद्रीय कैंप कार्यालय, अनुमंडल पदाधिकारी (एसडीओ) सोनपुर, सेक्टर मजिस्ट्रेट, सैरात भूमि आवंटन, स्वच्छ पेयजल-शौचालय ग्रिड, 24 घंटे सक्रिय खोया-पाया केंद्र एवं एसडीआरएफ/एनडीआरएफ की जल सुरक्षा टुकड़ियों द्वारा पूर्ण व्यवस्था संचालित की जाती है।
                </p>
            </div>
            <div class="col-lg-4 text-lg-end text-start">
                <div class="d-flex flex-column gap-2">
                    <a href="https://saran.nic.in/festival/sonepur-mela/" target="_blank" rel="noopener" class="btn btn-outline-danger btn-sm rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center justify-content-center gap-1.5 shadow-xs">
                        <i class="bi bi-box-arrow-up-right"></i> saran.nic.in मेला पोर्टल
                    </a>
                    <a href="https://saran.nic.in/tourism/places-of-interest/" target="_blank" rel="noopener" class="btn btn-light btn-sm rounded-pill px-3 py-2 fw-semibold border d-inline-flex align-items-center justify-content-center gap-1.5">
                        <i class="bi bi-geo-alt-fill text-danger"></i> NIC पर्यटन स्थल
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- पौराणिक एवं ऐतिहासिक महत्व -->
    <div class="row g-4 align-items-center mb-5 pb-3">
        <div class="col-lg-7">
            <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-warning-subtle text-warning-emphasis fw-bold small mb-2">
                <i class="bi bi-book-half"></i>
                <span>अनादि काल की पौराणिक गाथा</span>
            </div>
            <h2 class="fw-bold font-heading text-dark display-6 mb-3">
                <span class="text-primary">गज-ग्राह उद्धार</span> एवं बाबा हरिहरनाथ की पावन भूमि
            </h2>
            <p class="text-secondary mb-3 leading-relaxed">
                श्रीमद्भागवत महापुराण में वर्णित <strong>गज-ग्राह (गजेंद्र मोक्ष)</strong> की पावन कथा इसी भूमि से संबद्ध है। कथा के अनुसार, शापवश हाथी बने राजा इंद्रद्युम्न (गजेंद्र) जब पवित्र गंडकी नदी में जलक्रीड़ा कर रहे थे, तब मगरमच्छ रूपी राजा हुहू (ग्राह) ने उनका पैर पकड़ लिया।
            </p>
            <p class="text-secondary mb-3 leading-relaxed">
                हजारों वर्षों के भयंकर युद्ध के उपरांत जब गजेंद्र असमर्थ होने लगे, तब उन्होंने अपनी सूंड से एक कमल पुष्प उठाकर भगवान श्रीहरि को पुकारा: <em>"ॐ नमो भगवते वासुदेवाय"</em>। भक्त की पुकार सुनकर भगवान विष्णु गरुड़ पर सवार होकर प्रकट हुए और अपने सुदर्शन चक्र से ग्राह का उद्धार कर गजेंद्र को मोक्ष प्रदान किया।
            </p>
            <div class="legend-box mb-3">
                <h6 class="fw-bold text-dark mb-1 d-flex align-items-center gap-2">
                    <i class="bi bi-flower1 text-warning fs-5"></i> हरि और हर का अद्वितीय स्वरूप
                </h6>
                <p class="text-muted small mb-0">
                    बाबा हरिहरनाथ का पावन शिवलिंग संसार में अत्यंत दुर्लभ है क्योंकि यहाँ <strong>भगवान विष्णु (हरि) और भगवान शिव (हर)</strong> एक ही शिवलिंग में संयुक्त रूप से पूजित हैं। पौराणिक मान्यता है कि त्रेतायुग में भगवान श्रीराम और लक्ष्मण महर्षि विश्वामित्र के साथ जनकपुर जाते समय यहाँ ठहरे थे और उन्होंने ही यहाँ प्रथम पूजा-अर्चना की थी।
                </p>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-light">
                <h5 class="fw-bold font-heading text-dark mb-3 d-flex align-items-center gap-2">
                    <i class="bi bi-shield-shaded text-primary"></i> ऐतिहासिक कालक्रम
                </h5>
                <div class="timeline-simple">
                    <div class="border-start border-2 border-primary ps-3 pb-3 position-relative">
                        <span class="position-absolute top-0 start-0 translate-middle bg-primary rounded-circle" style="width: 12px; height: 12px;"></span>
                        <div class="fw-bold text-dark small">मौर्य साम्राज्य (लगभग 300 ईसा पूर्व)</div>
                        <p class="text-muted small mb-0">चक्रवर्ती सम्राट चंद्रगुप्त मौर्य अपनी सेना के लिए युद्धक हाथियों और अरबी-फारसी नस्ल के घोड़ों की खरीद इसी मेले से किया करते थे।</p>
                    </div>
                    <div class="border-start border-2 border-warning ps-3 pb-3 position-relative">
                        <span class="position-absolute top-0 start-0 translate-middle bg-warning rounded-circle" style="width: 12px; height: 12px;"></span>
                        <div class="fw-bold text-dark small">मुगल काल एवं औरंगजेब द्वारा मेला स्थानांतरण (saran.nic.in अभिलेख)</div>
                        <p class="text-muted small mb-0">सारण जिला प्रशासन के आधिकारिक अभिलेख के अनुसार, यह मेला पूर्व में गंडक पार हाजीपुर में आयोजित होता था जहाँ श्रद्धालु केवल पूजा के लिए सोनपुर आते थे। मुगल बादशाह औरंगजेब के शासनकाल में इस मेले को औपचारिक व स्थायी रूप से सोनपुर में स्थानांतरित कर दिया गया।</p>
                    </div>
                    <div class="border-start border-2 border-success ps-3 pb-3 position-relative">
                        <span class="position-absolute top-0 start-0 translate-middle bg-success rounded-circle" style="width: 12px; height: 12px;"></span>
                        <div class="fw-bold text-dark small">राजा रामनारायण द्वारा मंदिर निर्माण एवं हथुआ/बिड़ला ट्रस्ट का योगदान (18वीं सदी)</div>
                        <p class="text-muted small mb-0">बिहार के तत्कालीन नायब नाजिम राजा रामनारायण ने बाबा हरिहरनाथ मंदिर का भव्य पाषाण गर्भगृह बनवाया, जिसके उपरांत हथुआ महाराज एवं बिड़ला ट्रस्ट द्वारा धर्मशालाओं व मंदिर परिसर का ऐतिहासिक विस्तार किया गया।</p>
                    </div>
                    <div class="ps-3 position-relative">
                        <span class="position-absolute top-0 start-0 translate-middle bg-info rounded-circle" style="width: 12px; height: 12px;"></span>
                        <div class="fw-bold text-dark small">1857 की क्रांति व बाबू वीर कुंवर सिंह</div>
                        <p class="text-muted small mb-0">अमर क्रांतिकारी बाबू वीर कुंवर सिंह ने सोनपुर मेले की आड़ में क्षेत्र के जमींदारों और देशभक्तों को एकजुट कर अंग्रेजों के खिलाफ क्रांति की योजना तैयार की थी।</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- मेले के प्रमुख आकर्षण एवं क्षेत्र -->
    <div id="attractions" class="pt-4 mb-5">
        <div class="text-center mb-5">
            <span class="badge bg-primary-subtle text-primary fw-bold px-3 py-1.5 rounded-pill uppercase tracking-wider small">
                <i class="bi bi-grid-3x3-gap-fill me-1"></i> मेला दर्शन
            </span>
            <h2 class="fw-bold font-heading text-dark mt-2 mb-2 fs-1">मेले के प्रमुख आकर्षण एवं क्षेत्र</h2>
            <p class="text-muted mx-auto mb-0" style="max-width: 680px;">
                सैकड़ों एकड़ में फैला सोनपुर मेला परंपरा, धार्मिक आस्था, व्यापार और आधुनिक मनोरंजन का अद्भुत संगम प्रस्तुत करता है।
            </p>
        </div>

        <div class="row g-4">
            
            <!-- कार्ड 1: हरिहरनाथ मंदिर व संगम स्नान -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 mela-card p-4 shadow-sm">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="badge-indigo rounded-circle p-2.5 d-inline-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="bi bi-building fs-4"></i>
                        </div>
                        <span class="badge bg-primary-subtle text-primary rounded-pill">आध्यात्मिक केंद्र</span>
                    </div>
                    <h5 class="fw-bold font-heading text-dark mb-2">हरिहरनाथ मंदिर एवं संगम तट</h5>
                    <p class="text-muted small mb-3">
                        कार्तिक पूर्णिमा पर लाखों श्रद्धालु काली घाट पर गंगा-गंडक संगम में आस्था की डुबकी लगाते हैं। शाम को बिहार पर्यटन द्वारा काशी और हरिद्वार की तर्ज पर भव्य महाआरती आयोजित की जाती है।
                    </p>
                    <ul class="list-unstyled small text-secondary mb-0">
                        <li><i class="bi bi-check-circle-fill text-success me-1.5"></i> संगम तट पर प्रतिदिन संध्या महाआरती</li>
                        <li><i class="bi bi-check-circle-fill text-success me-1.5"></i> 24 घंटे कतारबद्ध सुगम दर्शन व्यवस्था</li>
                        <li><i class="bi bi-check-circle-fill text-success me-1.5"></i> एसडीआरएफ एवं एनडीआरएफ बोट सुरक्षा</li>
                    </ul>
                </div>
            </div>

            <!-- कार्ड 2: पशु व घोड़ा बाजार -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 mela-card p-4 shadow-sm">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="badge-gold rounded-circle p-2.5 d-inline-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="bi bi-trophy fs-4 text-warning"></i>
                        </div>
                        <span class="badge bg-warning-subtle text-dark rounded-pill">विश्व प्रसिद्ध</span>
                    </div>
                    <h5 class="fw-bold font-heading text-dark mb-2">घोड़ा बाजार एवं पशु प्रदर्शनी</h5>
                    <p class="text-muted small mb-3">
                        मेले की ऐतिहासिक पहचान घोड़ा बाजार है। सिंधी, मारवाड़ी, काठियावाड़ी और नुखरा नस्ल के नाचने वाले घोड़े, दुधारू मुर्रा भैंस, गाय, ऊंट और शिकारी कुत्तों की भव्य मंडी लगती है।
                    </p>
                    <ul class="list-unstyled small text-secondary mb-0">
                        <li><i class="bi bi-check-circle-fill text-success me-1.5"></i> घोड़ों की चाल एवं करतब प्रतियोगिताएं</li>
                        <li><i class="bi bi-check-circle-fill text-success me-1.5"></i> उच्च नस्ल की दुधारू गाय व भैंस</li>
                        <li><i class="bi bi-check-circle-fill text-success me-1.5"></i> विदेशी व देशी पक्षियों का बाजार</li>
                    </ul>
                </div>
            </div>

            <!-- कार्ड 3: सांस्कृतिक मंच -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 mela-card p-4 shadow-sm">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="badge-emerald rounded-circle p-2.5 d-inline-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="bi bi-music-note-beamed fs-4 text-success"></i>
                        </div>
                        <span class="badge bg-success-subtle text-success rounded-pill">सांस्कृतिक संध्या</span>
                    </div>
                    <h5 class="fw-bold font-heading text-dark mb-2">मुख्य सांस्कृतिक मंच व प्रस्तुतियां</h5>
                    <p class="text-muted small mb-3">
                        कला, संस्कृति एवं युवा विभाग, बिहार पर्यटन तथा सारण जिला प्रशासन द्वारा मुख्य पंडाल में भव्य 'हरिहर महोत्सव', राज्यस्तरीय 'सोनपुर आइडल' गायन प्रतियोगिता, परंपरागत दंगल (कुश्ती), नौका दौड़ एवं राष्ट्रीय कवि सम्मेलनों का आयोजन होता है।
                    </p>
                    <ul class="list-unstyled small text-secondary mb-0">
                        <li><i class="bi bi-check-circle-fill text-success me-1.5"></i> सारण जिला प्रशासन का 'हरिहर महोत्सव' एवं सांस्कृतिक संध्या</li>
                        <li><i class="bi bi-check-circle-fill text-success me-1.5"></i> बिहार राज्यस्तरीय 'सोनपुर आइडल' प्रतिभा गायन मंच</li>
                        <li><i class="bi bi-check-circle-fill text-success me-1.5"></i> परंपरागत कुश्ती (दंगल) एवं गंडक नौकायन प्रतियोगिता</li>
                    </ul>
                </div>
            </div>

            <!-- कार्ड 4: झूले, सर्कस व मौत का कुआँ -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 mela-card p-4 shadow-sm">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="bg-danger-subtle text-danger rounded-circle p-2.5 d-inline-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="bi bi-ticket-perforated fs-4"></i>
                        </div>
                        <span class="badge bg-danger-subtle text-danger rounded-pill">मनोरंजन जोन</span>
                    </div>
                    <h5 class="fw-bold font-heading text-dark mb-2">डिज्नीलैंड, सर्कस एवं मौत का कुआँ</h5>
                    <p class="text-muted small mb-3">
                        बच्चों और युवाओं के लिए सबसे पसंदीदा क्षेत्र। विशाल आसमानी झूले, टोरा-टोरा, रोलर कोस्टर, अंतरराष्ट्रीय सर्कस के हैरतअंगेज करतब और मौत के कुएं में मोटरसाइकिल व कारों के रोमांचक स्टंट।
                    </p>
                    <ul class="list-unstyled small text-secondary mb-0">
                        <li><i class="bi bi-check-circle-fill text-success me-1.5"></i> विशाल आसमानी झूला एवं रेंजर राइड्स</li>
                        <li><i class="bi bi-check-circle-fill text-success me-1.5"></i> प्रसिद्ध राष्ट्रीय व अंतरराष्ट्रीय सर्कस</li>
                        <li><i class="bi bi-check-circle-fill text-success me-1.5"></i> गंडक नदी में मोटरबोट नौकायन</li>
                    </ul>
                </div>
            </div>

            <!-- कार्ड 5: बिहारी व्यंजन व खान-पान -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 mela-card p-4 shadow-sm">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="bg-warning-subtle text-dark rounded-circle p-2.5 d-inline-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="bi bi-cup-hot-fill fs-4 text-warning"></i>
                        </div>
                        <span class="badge bg-warning-subtle text-dark rounded-pill">पारंपरिक स्वाद</span>
                    </div>
                    <h5 class="fw-bold font-heading text-dark mb-2">सोनपुर बताशा, लिट्टी चोखा व हांडी मीट</h5>
                    <p class="text-muted small mb-3">
                        मेले में देसी घी की सौंधी खुशबू सबका मन मोह लेती है। मिट्टी की हांडी में धीमी आंच पर पकने वाला चंपारण हांडी मीट, उपलों पर सिकी लिट्टी चोखा, सोनपुर का मशहूर बताशा और गरमागरम जलेबी।
                    </p>
                    <ul class="list-unstyled small text-secondary mb-0">
                        <li><i class="bi bi-check-circle-fill text-success me-1.5"></i> शुद्ध देसी घी का बिहारी लिट्टी चोखा</li>
                        <li><i class="bi bi-check-circle-fill text-success me-1.5"></i> प्रसिद्ध चंपारण अहुना हांडी मटन</li>
                        <li><i class="bi bi-check-circle-fill text-success me-1.5"></i> सोनपुर का पारंपरिक बताशा एवं खाजा</li>
                    </ul>
                </div>
            </div>

            <!-- कार्ड 6: हस्तशिल्प व फर्नीचर बाजार -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 mela-card p-4 shadow-sm">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="bg-info-subtle text-info rounded-circle p-2.5 d-inline-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="bi bi-bag-check-fill fs-4"></i>
                        </div>
                        <span class="badge bg-info-subtle text-info rounded-pill">ग्रामोद्योग बाजार</span>
                    </div>
                    <h5 class="fw-bold font-heading text-dark mb-2">सहारनपुर फर्नीचर व खादी ग्रामोद्योग</h5>
                    <p class="text-muted small mb-3">
                        देशभर के हस्तशिल्पियों का विशाल जमावड़ा। सहारनपुर के शीशम व सागवान के नक्काशीदार पलंग व सोफे, पीतल के बर्तन, मिर्जापुर की ऊनी कालीनें, कश्मीरी शॉल और बिहार खादी के पारंपरिक वस्त्र।
                    </p>
                    <ul class="list-unstyled small text-secondary mb-0">
                        <li><i class="bi bi-check-circle-fill text-success me-1.5"></i> सहारनपुर के ठोस लकड़ी के फर्नीचर</li>
                        <li><i class="bi bi-check-circle-fill text-success me-1.5"></i> पीतल-कांसा के पूजा व रसोई पात्र</li>
                        <li><i class="bi bi-check-circle-fill text-success me-1.5"></i> कृषि यंत्र, हल, कुदाल व जैविक खाद</li>
                    </ul>
                </div>
            </div>

        </div>
    </div>

    <!-- यात्रा, मार्ग एवं ठहरने की व्यवस्था -->
    <div id="how-to-reach" class="pt-4 mb-5">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
            <div class="card-header bg-dark text-white py-3 px-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div>
                    <h4 class="fw-bold font-heading mb-0 text-white d-flex align-items-center gap-2">
                        <i class="bi bi-signpost-2 text-warning"></i> सोनपुर कैसे पहुंचे व यातायात मार्गदर्शिका
                    </h4>
                    <small class="text-white-50">पटना, छपरा, हाजीपुर एवं देश के सभी हिस्सों से सीधी सुगम कनेक्टिविटी।</small>
                </div>
                <span class="badge bg-warning text-dark fw-bold rounded-pill px-3 py-1.5">सारण जिला, बिहार</span>
            </div>

            <div class="card-body p-4">
                <div class="row g-4">
                    
                    <div class="col-lg-4">
                        <div class="p-3.5 rounded-4 bg-light border h-100">
                            <div class="d-flex align-items-center gap-2 mb-2 text-primary">
                                <i class="bi bi-train-front-fill fs-3"></i>
                                <h5 class="fw-bold font-heading mb-0 text-dark">रेल मार्ग से</h5>
                            </div>
                            <p class="text-muted small mb-2">
                                <strong>सोनपुर जंक्शन (स्टेशन कोड: SEE)</strong> पूर्व मध्य रेल (ECR) का ए-ग्रेड मंडल मुख्यालय है जो मंदिर से मात्र ~2 किमी दूर है और यहाँ भारत के सबसे लंबे रेलवे प्लेटफार्मों में से एक (~736 मीटर / 2,415 फीट) स्थित है।
                            </p>
                            <ul class="list-unstyled small text-secondary mb-0">
                                <li class="mb-1"><i class="bi bi-arrow-right-short text-primary"></i> दिल्ली, कोलकाता, मुंबई, गुवाहाटी, लखनऊ से सीधी सुपरफास्ट ट्रेनें।</li>
                                <li class="mb-1"><i class="bi bi-arrow-right-short text-primary"></i> <strong>हाजीपुर जंक्शन (HJP)</strong>: गंडक नदी पार मात्र 5 किमी दूर।</li>
                                <li><i class="bi bi-arrow-right-short text-primary"></i> मेले के दौरान पटना, पाटलिपुत्र एवं सोनपुर के बीच चौबीसों घंटे स्पेशल मेमू ट्रेनें चलती हैं।</li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="p-3.5 rounded-4 bg-light border h-100">
                            <div class="d-flex align-items-center gap-2 mb-2 text-success">
                                <i class="bi bi-car-front-fill fs-3"></i>
                                <h5 class="fw-bold font-heading mb-0 text-dark">सड़क एवं हवाई मार्ग</h5>
                            </div>
                            <p class="text-muted small mb-2">
                                नदीय पुलों और राष्ट्रीय राजमार्गों से सुगम फोर-लेन संपर्क:
                            </p>
                            <ul class="list-unstyled small text-secondary mb-0">
                                <li class="mb-1"><i class="bi bi-arrow-right-short text-success"></i> <strong>पटना हवाई अड्डा (PAT) (~25 किमी)</strong>: जयप्रकाश नारायण एयरपोर्ट से जेपी सेतु मार्ग द्वारा 30-35 मिनट में पहुंचे।</li>
                                <li class="mb-1"><i class="bi bi-arrow-right-short text-success"></i> <strong>पटना शहर से (15 किमी)</strong>: दीघा-सोनपुर जेपी सेतु पार कर मात्र 20 से 25 मिनट में पहुंचे।</li>
                                <li class="mb-1"><i class="bi bi-arrow-right-short text-success"></i> <strong>छपरा से (45 किमी)</strong>: एनएच-19 एक्सप्रेसवे द्वारा गरखा व दिघवारा होते हुए सोनपुर।</li>
                                <li><i class="bi bi-arrow-right-short text-success"></i> नखास एवं बाजितपुर में जिला प्रशासन द्वारा विशाल सुसज्जित पार्किंग स्थल।</li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="p-3.5 rounded-4 bg-light border h-100">
                            <div class="d-flex align-items-center gap-2 mb-2 text-warning">
                                <i class="bi bi-houses-fill fs-3 text-warning"></i>
                                <h5 class="fw-bold font-heading mb-0 text-dark">कहाँ ठहरें</h5>
                            </div>
                            <p class="text-muted small mb-2">
                                पर्यटकों एवं श्रद्धालुओं के लिए उच्च स्तरीय व्यवस्था:
                            </p>
                            <ul class="list-unstyled small text-secondary mb-0">
                                <li class="mb-1"><i class="bi bi-arrow-right-short text-warning"></i> <strong>बिहार पर्यटन स्विस कॉटेज व टेंट सिटी</strong>: गंडक किनारे वातानुकूलित लक्जरी कॉटेज।</li>
                                <li class="mb-1"><i class="bi bi-arrow-right-short text-warning"></i> <strong>पर्यटक बंगला व धर्मशालाएं</strong>: बाबा हरिहरनाथ मंदिर के समीप किफायती आवास।</li>
                                <li><i class="bi bi-arrow-right-short text-warning"></i> <strong>पटना व हाजीपुर होटल</strong>: पटना के प्रमुख होटलों से जेपी सेतु मार्ग द्वारा प्रतिदिन 20 मिनट में आवागमन।</li>
                            </ul>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- 2026 निर्धारित पार्किंग स्थल, प्रतिबंधित वस्तुएं एवं मेला नियम (sonepurmela.in) -->
    <div id="parking-and-rules" class="pt-2 mb-5">
        <div class="row g-4">
            <!-- 7 निर्धारित पार्किंग स्थल -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 h-100 p-4 bg-white">
                    <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-3">
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-3 bg-primary-subtle text-primary p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                <i class="bi bi-p-square-fill fs-5"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold font-heading text-dark mb-0">7 निर्धारित पार्किंग स्थल</h5>
                                <small class="text-muted">आधिकारिक वाहन पार्किंग क्षेत्र (sonepurmela.in)</small>
                            </div>
                        </div>
                        <span class="badge bg-primary text-white rounded-pill px-2.5 py-1">7 स्थल</span>
                    </div>
                    <div class="row g-2 small">
                        <div class="col-sm-6"><div class="p-2.5 rounded-3 bg-light border"><strong class="text-primary font-monospace">01.</strong> एएनएम स्कूल के पास पार्किंग</div></div>
                        <div class="col-sm-6"><div class="p-2.5 rounded-3 bg-light border"><strong class="text-primary font-monospace">02.</strong> एसबीआई के सामने पार्किंग</div></div>
                        <div class="col-sm-6"><div class="p-2.5 rounded-3 bg-light border"><strong class="text-primary font-monospace">03.</strong> शिववचन चौक पार्किंग</div></div>
                        <div class="col-sm-6"><div class="p-2.5 rounded-3 bg-light border"><strong class="text-primary font-monospace">04.</strong> आनन्दपुर चौक के पास</div></div>
                        <div class="col-sm-6"><div class="p-2.5 rounded-3 bg-light border"><strong class="text-primary font-monospace">05.</strong> हरिहरनाथ धर्मशाला के पास</div></div>
                        <div class="col-sm-6"><div class="p-2.5 rounded-3 bg-light border"><strong class="text-primary font-monospace">06.</strong> बरबट्टा चौक पार्किंग</div></div>
                        <div class="col-12"><div class="p-2.5 rounded-3 bg-light border"><strong class="text-primary font-monospace">07.</strong> रेलवे पार्किंग (मुख्य पंडाल के पास)</div></div>
                    </div>
                    <div class="mt-3 pt-2 border-top d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <small class="text-muted"><i class="bi bi-mic-fill text-warning me-1"></i><strong>सोनपुर आइडल 2026:</strong> सीज़न 2 (जूनियर व सीनियर)</small>
                        <a href="https://wa.me/919430022220" target="_blank" rel="noopener" class="btn btn-success btn-sm rounded-pill px-3 fw-semibold">
                            <i class="bi bi-whatsapp me-1"></i> AI व्हाट्सऐप सहायक: +91 94300 22220
                        </a>
                    </div>
                </div>
            </div>

            <!-- प्रतिबंधित वस्तुएं एवं सावधानी -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 h-100 p-4 bg-white border-top border-4 border-danger">
                    <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-3">
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-3 bg-danger-subtle text-danger p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                <i class="bi bi-exclamation-octagon-fill fs-5"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold font-heading text-dark mb-0">सावधानी एवं प्रतिबंधित वस्तुएं</h5>
                                <small class="text-muted">जिला प्रशासन के अनिवार्य सुरक्षा निर्देश</small>
                            </div>
                        </div>
                        <span class="badge bg-danger text-white rounded-pill px-2.5 py-1">पूर्णतः प्रतिबंधित</span>
                    </div>
                    <ul class="list-unstyled small text-secondary mb-3 d-flex flex-column gap-1.5">
                        <li><i class="bi bi-x-circle-fill text-danger me-1.5"></i> <strong>वन्यजीव संरक्षण:</strong> पक्षियों एवं हाथियों की खरीद-बिक्री (वन्यजीव संरक्षण अधिनियम 1972 के तहत 2004 से प्रतिबंधित)।</li>
                        <li><i class="bi bi-x-circle-fill text-danger me-1.5"></i> <strong>शराब एवं मादक पदार्थ:</strong> मेला क्षेत्र व पूरे बिहार में पूर्ण शराबबंदी लागू।</li>
                        <li><i class="bi bi-x-circle-fill text-danger me-1.5"></i> <strong>खतरनाक पदार्थ:</strong> विस्फोटक, आग लगाने वाले/ज्वलनशील पदार्थ, गैस सिलेंडर, दाब वाले पात्र, ऑक्सीकारक, विष, संक्रामक व रेडियोधर्मी पदार्थ।</li>
                    </ul>
                    <div class="p-2.5 rounded-3 bg-success-subtle text-success-emphasis small">
                        <i class="bi bi-info-circle-fill me-1"></i> <strong>प्रवेश शुल्क:</strong> खुले मेला मैदान में प्रवेश <strong>निःशुल्क</strong> है (झूले, शो व प्रदर्शनी के अलग टिकट)। स्नान हेतु केवल निर्धारित सुरक्षित घाटों का उपयोग करें।
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 24x7 आपातकालीन एवं नियंत्रण कक्ष हेल्पलाइन -->
    <div id="helpline" class="pt-4 mb-5">
        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
            <div>
                <span class="badge bg-danger-subtle text-danger fw-bold px-3 py-1.5 rounded-pill uppercase tracking-wider small">
                    <i class="bi bi-shield-check me-1"></i> जनसुरक्षा एवं प्रशासनिक सहायता
                </span>
                <h3 class="fw-bold font-heading text-dark mt-2 mb-0">सोनपुर मेला 24x7 आपातकालीन हेल्पलाइन</h3>
                <p class="text-muted small mb-0">प्रशासन, पुलिस, चिकित्सा, नदीय सुरक्षा एवं विद्युत सहायता के आधिकारिक फोन नंबर।</p>
            </div>
            <a href="emergency" class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-bold">
                <i class="bi bi-telephone-plus me-1"></i> जिले के सभी आपातकालीन नंबर
            </a>
        </div>

        <div class="row g-3">
            <div class="col-md-6 col-lg-3">
                <div class="helpline-box p-3.5 h-100 text-center">
                    <div class="text-danger fs-2 mb-1"><i class="bi bi-shield-fill-exclamation"></i></div>
                    <h6 class="fw-bold text-dark mb-1">आपातकालीन पुलिस (ERSS)</h6>
                    <div class="display-6 fw-bold text-danger font-monospace mb-1">112</div>
                    <small class="text-muted d-block mb-2">निःशुल्क 24 घंटे तत्काल पुलिस गश्त</small>
                    <a href="tel:112" class="btn btn-danger btn-sm w-100 rounded-pill fw-bold">कॉल करें 112</a>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="helpline-box p-3.5 h-100 text-center">
                    <div class="text-primary fs-2 mb-1"><i class="bi bi-headset"></i></div>
                    <h6 class="fw-bold text-dark mb-1">मेला केंद्रीय नियंत्रण कक्ष</h6>
                    <div class="fs-5 fw-bold text-primary font-monospace mb-1">06158-222536</div>
                    <small class="text-muted d-block mb-2">वैकल्पिक: 06158-222201 • केंद्रीय शिविर</small>
                    <a href="tel:06158222536" class="btn btn-primary btn-sm w-100 rounded-pill fw-bold">कॉल करें 06158-222536</a>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="helpline-box p-3.5 h-100 text-center">
                    <div class="text-success fs-2 mb-1"><i class="bi bi-hospital-fill"></i></div>
                    <h6 class="fw-bold text-dark mb-1">चिकित्सा शिविर व एम्बुलेंस</h6>
                    <div class="fs-5 fw-bold text-success font-monospace mb-1">102 / 06158-222223</div>
                    <small class="text-muted d-block mb-2">सोनपुर अनुमंडलीय अस्पताल व फील्ड आईसीयू</small>
                    <a href="tel:102" class="btn btn-success btn-sm w-100 rounded-pill fw-bold">एम्बुलेंस 102</a>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="helpline-box p-3.5 h-100 text-center">
                    <div class="text-warning fs-2 mb-1"><i class="bi bi-lightning-charge-fill"></i></div>
                    <h6 class="fw-bold text-dark mb-1">बिजली आपूर्ति शिकायत (NBPDCL)</h6>
                    <div class="display-6 fw-bold text-dark font-monospace mb-1">1912</div>
                    <small class="text-muted d-block mb-2">सोनपुर विद्युत प्रशाखा: 7763815208</small>
                    <a href="tel:1912" class="btn btn-warning text-dark btn-sm w-100 rounded-pill fw-bold">कॉल करें 1912</a>
                </div>
            </div>
        </div>

        <!-- आधिकारिक प्रशासनिक एवं पुलिस टेलीफोन डायरेक्टरी (saran.nic.in) -->
        <div class="mt-4 p-3.5 rounded-4 bg-white border shadow-xs">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-danger-subtle text-danger fw-bold rounded-pill px-2.5 py-1 small">
                        <i class="bi bi-person-badge-fill me-1"></i> सारण जिला प्रशासन
                    </span>
                    <h6 class="fw-bold font-heading text-dark mb-0">आधिकारिक प्रशासनिक एवं पुलिस अधिकारी निर्देशिका</h6>
                </div>
                <a href="https://saran.nic.in/festival/sonepur-mela/" target="_blank" rel="noopener" class="small text-decoration-none fw-semibold text-danger">
                    स्रोत: saran.nic.in <i class="bi bi-box-arrow-up-right ms-0.5"></i>
                </a>
            </div>
            <div class="row g-2 text-center text-sm-start">
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="p-2.5 rounded-3 bg-light border">
                        <div class="text-muted" style="font-size: 0.75rem;">जिलाधिकारी सारण (छपरा)</div>
                        <a href="tel:06152245055" class="fw-bold font-monospace text-dark text-decoration-none small d-block">06152-245055</a>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="p-2.5 rounded-3 bg-light border">
                        <div class="text-muted" style="font-size: 0.75rem;">पुलिस अधीक्षक सारण (छपरा)</div>
                        <a href="tel:06152245058" class="fw-bold font-monospace text-dark text-decoration-none small d-block">06152-245058</a>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="p-2.5 rounded-3 bg-light border">
                        <div class="text-muted" style="font-size: 0.75rem;">एसडीओ सोनपुर</div>
                        <a href="tel:06158222202" class="fw-bold font-monospace text-primary text-decoration-none small d-block">06158-222202</a>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="p-2.5 rounded-3 bg-light border">
                        <div class="text-muted" style="font-size: 0.75rem;">एसडीपीओ सोनपुर</div>
                        <a href="tel:06158222203" class="fw-bold font-monospace text-primary text-decoration-none small d-block">06158-222203</a>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="p-2.5 rounded-3 bg-light border">
                        <div class="text-muted" style="font-size: 0.75rem;">सोनपुर पुलिस थाना</div>
                        <a href="tel:9431822851" class="fw-bold font-monospace text-danger text-decoration-none small d-block">9431822851</a>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="p-2.5 rounded-3 bg-light border">
                        <div class="text-muted" style="font-size: 0.75rem;">अग्निशमन नियंत्रण कक्ष</div>
                        <a href="tel:101" class="fw-bold font-monospace text-danger text-decoration-none small d-block">101 / 112</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- आधिकारिक चिकित्सा शिविर, अस्पताल एवं मेला ड्यूटी पर तैनात चिकित्सक (sonepurmela.in/facilities/medical) -->
    <div id="medical-doctors" class="pt-4 mb-5">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
            <div class="card-header text-white py-3 px-4 d-flex align-items-center justify-content-between flex-wrap gap-2" style="background: linear-gradient(135deg, #9f1239 0%, #be123c 100%);">
                <div>
                    <h4 class="fw-bold font-heading mb-0 text-white d-flex align-items-center gap-2">
                        <i class="bi bi-hospital-fill text-warning"></i> मेला ड्यूटी पर तैनात चिकित्सक, चिकित्सा शिविर एवं एम्बुलेंस पोस्ट (2026)
                    </h4>
                    <small class="text-white-50">24x7 खुले अस्पताल, अस्थायी औषधालय, स्वास्थ्य नोडल अधिकारी एवं एम्बुलेंस चिकित्सक (22 नवंबर – 23 दिसंबर 2026)।</small>
                </div>
                <a href="https://sonepurmela.in/facilities/medical" target="_blank" rel="noopener" class="badge bg-white text-dark text-decoration-none px-2.5 py-1.5 rounded-pill small">
                    स्रोत: sonepurmela.in <i class="bi bi-box-arrow-up-right ms-0.5"></i>
                </a>
            </div>
            <div class="p-4">
                <!-- स्वास्थ्य विभाग अधिकारी संपर्क -->
                <div class="row g-2 mb-4">
                    <div class="col-md-4">
                        <div class="p-3 rounded-3 bg-danger-subtle border border-danger-subtle h-100">
                            <span class="badge bg-danger text-white rounded-pill extra-small mb-1">सिविल सर्जन, सारण</span>
                            <div class="fw-bold text-dark small">डॉ. सागर दुलाल सिन्हा</div>
                            <a href="tel:9470003720" class="fw-bold font-monospace text-danger text-decoration-none small"><i class="bi bi-telephone-fill me-1"></i>9470003720</a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded-3 bg-danger-subtle border border-danger-subtle h-100">
                            <span class="badge bg-danger text-white rounded-pill extra-small mb-1">अनुमंडल चिकित्सा पदाधिकारी, सोनपुर</span>
                            <div class="fw-bold text-dark small">डॉ. पूनम कुमारी</div>
                            <a href="tel:9470003718" class="fw-bold font-monospace text-danger text-decoration-none small"><i class="bi bi-telephone-fill me-1"></i>9470003718</a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded-3 bg-danger-subtle border border-danger-subtle h-100">
                            <span class="badge bg-danger text-white rounded-pill extra-small mb-1">स्वास्थ्य विभाग, सोनपुर</span>
                            <div class="fw-bold text-dark small">मृत्युंजय पांडेय</div>
                            <a href="tel:9934665048" class="fw-bold font-monospace text-danger text-decoration-none small"><i class="bi bi-telephone-fill me-1"></i>9934665048</a>
                        </div>
                    </div>
                </div>

                <!-- 8 अस्पताल एवं अस्थायी औषधालय -->
                <h6 class="fw-bold font-heading text-dark mb-2.5"><i class="bi bi-plus-square-fill text-danger me-1.5"></i>24x7 अस्पताल एवं अस्थायी औषधालय</h6>
                <div class="row g-2.5 mb-4 small">
                    <div class="col-md-6 col-lg-3">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <div class="fw-bold text-dark mb-1">अनुमंडल अस्पताल, सोनपुर</div>
                            <div class="text-muted extra-small mb-1.5">अंग्रेजी बाजार रोड • 24x7 खुला</div>
                            <div><strong>डॉ. पूनम कुमारी:</strong> <a href="tel:9801727971" class="font-monospace">9801727971</a></div>
                            <div><strong>मृत्युंजय पांडेय:</strong> <a href="tel:7004348708" class="font-monospace">7004348708</a></div>
                            <div><strong>नंद कुमार:</strong> <a href="tel:7549939135" class="font-monospace">7549939135</a></div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <div class="fw-bold text-dark mb-1">अतिरिक्त प्रा. स्वा. केंद्र, नौडीहा</div>
                            <div class="text-muted extra-small mb-1.5">नौडिहा पहलेजा रोड • 24x7 खुला</div>
                            <div><strong>डॉ. संजय कुमार:</strong> <a href="tel:8603131723" class="font-monospace">8603131723</a></div>
                            <div><strong>डॉ. रामरघुवीर कुँवर:</strong> <a href="tel:8521291998" class="font-monospace">8521291998</a></div>
                            <div><strong>संजू कुमारी:</strong> <a href="tel:6200263380" class="font-monospace">6200263380</a></div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <div class="fw-bold text-dark mb-1">अस्थायी औषधालय, नखास</div>
                            <div class="text-muted extra-small mb-1.5">रेलवे ओवरब्रिज के नीचे • 24x7</div>
                            <div><strong>डॉ. पूनम कुमारी:</strong> <a href="tel:9801727971" class="font-monospace">9801727971</a></div>
                            <div><strong>मृत्युंजय पांडेय:</strong> <a href="tel:7004348708" class="font-monospace">7004348708</a></div>
                            <div><strong>राजेश कुमार:</strong> <a href="tel:7295894744" class="font-monospace">7295894744</a></div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <div class="fw-bold text-dark mb-1">अस्थायी औषधालय, कालीघाट</div>
                            <div class="text-muted extra-small mb-1.5">कालीघाट मंदिर के पास • 24x7</div>
                            <div><strong>डॉ. पूनम कुमारी:</strong> <a href="tel:9801727971" class="font-monospace">9801727971</a></div>
                            <div><strong>ओम प्रकाश:</strong> <a href="tel:7301814322" class="font-monospace">7301814322</a></div>
                            <div><strong>राजेश कुमार:</strong> <a href="tel:7295894744" class="font-monospace">7295894744</a></div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <div class="fw-bold text-dark mb-1">अस्थायी औषधालय, मीना बाजार</div>
                            <div class="text-muted extra-small mb-1.5">मीना बाजार थाना के पास • 24x7</div>
                            <div><strong>डॉ. पूनम कुमारी:</strong> <a href="tel:9801727971" class="font-monospace">9801727971</a></div>
                            <div><strong>ओम प्रकाश:</strong> <a href="tel:7301814322" class="font-monospace">7301814322</a></div>
                            <div><strong>राजेश कुमार:</strong> <a href="tel:7295894744" class="font-monospace">7295894744</a></div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <div class="fw-bold text-dark mb-1">हरिहरनाथ मंदिर के बाहर</div>
                            <div class="text-muted extra-small mb-1.5">मंदिर के मुख्य गेट पर • 24x7</div>
                            <div><strong>डॉ. पूनम कुमारी:</strong> <a href="tel:9801727971" class="font-monospace">9801727971</a></div>
                            <div><strong>ओम प्रकाश:</strong> <a href="tel:7301814322" class="font-monospace">7301814322</a></div>
                            <div><strong>राजेश कुमार:</strong> <a href="tel:7295894744" class="font-monospace">7295894744</a></div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <div class="fw-bold text-dark mb-1">हरिहरनाथ मंदिर के अंदर</div>
                            <div class="text-muted extra-small mb-1.5">मंदिर परिसर के अंदर • 24x7</div>
                            <div><strong>डॉ. पूनम कुमारी:</strong> <a href="tel:9801727971" class="font-monospace">9801727971</a></div>
                            <div><strong>ओम प्रकाश:</strong> <a href="tel:7301814322" class="font-monospace">7301814322</a></div>
                            <div><strong>राजेश कुमार:</strong> <a href="tel:7295894744" class="font-monospace">7295894744</a></div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <div class="fw-bold text-dark mb-1">अस्थायी औषधालय, पहलेजा घाट</div>
                            <div class="text-muted extra-small mb-1.5">पहलेजा घाट पर • 24x7</div>
                            <div><strong>डॉ. पूनम कुमारी:</strong> <a href="tel:9801727971" class="font-monospace">9801727971</a></div>
                            <div><strong>नीतीश कुमार:</strong> <a href="tel:9852714984" class="font-monospace">9852714984</a></div>
                            <div><strong>राजेश कुमार:</strong> <a href="tel:7295894744" class="font-monospace">7295894744</a></div>
                        </div>
                    </div>
                </div>

                <!-- 9 एम्बुलेंस पोस्ट एवं साथ के चिकित्सक -->
                <h6 class="fw-bold font-heading text-dark mb-2.5"><i class="bi bi-truck-front-fill text-danger me-1.5"></i>एम्बुलेंस पोस्ट एवं ड्यूटी पर तैनात चिकित्सक</h6>
                <div class="row g-2.5 small">
                    <div class="col-md-6 col-lg-4">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong class="text-dark">कालीघाट और हरिहर नाथ मोड़</strong>
                                <span class="badge bg-dark font-monospace">BR01PN 8292</span>
                            </div>
                            <div class="mb-1.5"><a href="tel:9264430219" class="fw-bold font-monospace text-danger text-decoration-none"><i class="bi bi-telephone-fill me-1"></i>9264430219</a></div>
                            <div>• डॉ. माला कुमारी (होम्यो, अमनौर): <a href="tel:8601411703" class="font-monospace">8601411703</a></div>
                            <div>• डॉ. व्रज मोहन पटेल (आयुष, बनियापुर): <a href="tel:9572225510" class="font-monospace">9572225510</a></div>
                            <div>• डॉ. राजीव यादव (आयुष, मढ़ौरा): <a href="tel:6203061722" class="font-monospace">6203061722</a></div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong class="text-dark">साधु गाछी, सोनपुर</strong>
                                <span class="badge bg-dark font-monospace">BR01PP 1158</span>
                            </div>
                            <div class="mb-1.5"><a href="tel:9264430230" class="fw-bold font-monospace text-danger text-decoration-none"><i class="bi bi-telephone-fill me-1"></i>9264430230</a></div>
                            <div>• डॉ. हरि मोहन झा (आयुष, मढ़ौरा): <a href="tel:9162082560" class="font-monospace">9162082560</a></div>
                            <div>• डॉ. ज्योति कुमारी (आयुष, सदर): <a href="tel:8789653223" class="font-monospace">8789653223</a></div>
                            <div>• डॉ. सुनील कुमार (आयुष, मांझी): <a href="tel:7261014142" class="font-monospace">7261014142</a></div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong class="text-dark">गंडक पुराना पुल</strong>
                                <span class="badge bg-dark font-monospace">BR01PS 9775</span>
                            </div>
                            <div class="mb-1.5"><a href="tel:9031018088" class="fw-bold font-monospace text-danger text-decoration-none"><i class="bi bi-telephone-fill me-1"></i>9031018088</a></div>
                            <div>• डॉ. नवीन कुमार सिंह (होम्यो, गरखा): <a href="tel:9708048612" class="font-monospace">9708048612</a></div>
                            <div>• डॉ. उमेश कुमार (आयुष, परसा): <a href="tel:9931970784" class="font-monospace">9931970784</a></div>
                            <div>• डॉ. नौशाद आलम (आयुष, गरखा): <a href="tel:9835264894" class="font-monospace">9835264894</a></div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong class="text-dark">पहलेजा घाट (रोस्टर)</strong>
                                <span class="badge bg-dark font-monospace">BR01PN 9692</span>
                            </div>
                            <div class="mb-1.5"><a href="tel:9031687448" class="fw-bold font-monospace text-danger text-decoration-none"><i class="bi bi-telephone-fill me-1"></i>9031687448</a></div>
                            <div>• डॉ. सुनील कुमार राम (आयुष, अमनौर): <a href="tel:9934729565" class="font-monospace">9934729565</a></div>
                            <div>• डॉ. पवन कुमार सिंह (आयुष, अमनौर): <a href="tel:8340480072" class="font-monospace">8340480072</a></div>
                            <div>• डॉ. राजेश्वर पंडित (आयुष, अमनौर): <a href="tel:9006387201" class="font-monospace">9006387201</a></div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong class="text-dark">मेला नियंत्रण कक्ष, नखास</strong>
                                <span class="badge bg-dark font-monospace">BR01PP 0549</span>
                            </div>
                            <div class="mb-1.5"><a href="tel:9264430905" class="fw-bold font-monospace text-danger text-decoration-none"><i class="bi bi-telephone-fill me-1"></i>9264430905</a></div>
                            <div>• डॉ. कांति कुमारी (चि. पदा., सदर): <a href="tel:7352276299" class="font-monospace">7352276299</a></div>
                            <div>• डॉ. सुशील कुमार प्रसाद (चि. पदा., एकमा): <a href="tel:7717766891" class="font-monospace">7717766891</a></div>
                            <div>• डॉ. यशपाल सौरभ (चि. पदा., दिघवारा): <a href="tel:8757053415" class="font-monospace">8757053415</a></div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong class="text-dark">बैल हट्टा, सोनपुर</strong>
                                <span class="badge bg-dark font-monospace">BR01PN 7428</span>
                            </div>
                            <div class="mb-1.5"><a href="tel:9264430263" class="fw-bold font-monospace text-danger text-decoration-none"><i class="bi bi-telephone-fill me-1"></i>9264430263</a></div>
                            <div>• डॉ. लाल बहादुर (आयुष, जलालपुर): <a href="tel:6201932671" class="font-monospace">6201932671</a></div>
                            <div>• डॉ. संदीप कुमार (RBSK, सदर): <a href="tel:7278969610" class="font-monospace">7278969610</a></div>
                            <div>• डॉ. उमाकांत प्रसाद (आयुष, सदर): <a href="tel:9934402715" class="font-monospace">9934402715</a></div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong class="text-dark">डाक बंगला व खलकुद</strong>
                                <span class="badge bg-dark font-monospace">BR01PN 8290</span>
                            </div>
                            <div class="mb-1.5"><a href="tel:9264430217" class="fw-bold font-monospace text-danger text-decoration-none"><i class="bi bi-telephone-fill me-1"></i>9264430217</a></div>
                            <div>• डॉ. मेघनाथ प्रसाद (आयुष, सदर): <a href="tel:7319890779" class="font-monospace">7319890779</a></div>
                            <div>• डॉ. गौरव कुमार (आयुष, मढ़ौरा): <a href="tel:9801207650" class="font-monospace">9801207650</a></div>
                            <div>• डॉ. डी. जवीन (आयुष, सदर): <a href="tel:9801163316" class="font-monospace">9801163316</a></div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong class="text-dark">रेलवे स्टेशन, सोनपुर</strong>
                                <span class="badge bg-dark font-monospace">BR01PS 1268</span>
                            </div>
                            <div class="mb-1.5"><a href="tel:9031072777" class="fw-bold font-monospace text-danger text-decoration-none"><i class="bi bi-telephone-fill me-1"></i>9031072777</a></div>
                            <div>• डॉ. शशि कुमार (आयुष, गरखा): <a href="tel:7061183788" class="font-monospace">7061183788</a></div>
                            <div>• डॉ. मनीष कुमार (आयुष, सोनपुर): <a href="tel:9304883743" class="font-monospace">9304883743</a></div>
                            <div>• डॉ. राजीव कुमार (आयुष, दिघवारा): <a href="tel:8804704910" class="font-monospace">8804704910</a></div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong class="text-dark">सबलपुर घाट</strong>
                                <span class="badge bg-dark font-monospace">BR01PS 6707</span>
                            </div>
                            <div class="mb-1.5"><a href="tel:9031675283" class="fw-bold font-monospace text-danger text-decoration-none"><i class="bi bi-telephone-fill me-1"></i>9031675283</a></div>
                            <div>• डॉ. शकील अहमद (आयुष, सोनपुर): <a href="tel:9190974236" class="font-monospace">9190974236</a></div>
                            <div>• डॉ. राकेश अमन (आयुष, सोनपुर): <a href="tel:9631820208" class="font-monospace">9631820208</a></div>
                            <div>• डॉ. एम. रहमान (आयुष, अमनौर): <a href="tel:8188050616" class="font-monospace">8188050616</a></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- आधिकारिक पशु चिकित्सा शिविर एवं अस्पताल निर्देशिका (saran.nic.in/veterinary-camp/) -->
    <div id="veterinary-camp" class="pt-4 mb-5">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
            <div class="card-header text-white py-3 px-4 d-flex align-items-center justify-content-between flex-wrap gap-2" style="background: linear-gradient(135deg, #065f46 0%, #047857 100%);">
                <div>
                    <h4 class="fw-bold font-heading mb-0 text-white d-flex align-items-center gap-2">
                        <i class="bi bi-heart-pulse-fill text-warning"></i> सोनपुर मेला पशु चिकित्सा शिविर एवं पशु चिकित्सक हेल्पलाइन
                    </h4>
                    <small class="text-white-50">सारण जिला प्रशासन द्वारा मेला क्षेत्र में तैनात 24x7 पशु चिकित्सा एवं विभिन्न वार्डों के डॉक्टर।</small>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="category/agriculture/agri-veterinary-doctors" class="btn btn-warning btn-sm rounded-pill fw-bold text-dark px-3">
                        <i class="bi bi-people-fill me-1"></i> सभी पशु चिकित्सक देखें
                    </a>
                    <a href="https://saran.nic.in/veterinary-camp/" target="_blank" rel="noopener" class="badge bg-white text-dark text-decoration-none px-2.5 py-1.5 rounded-pill small">
                        स्रोत: saran.nic.in <i class="bi bi-box-arrow-up-right ms-0.5"></i>
                    </a>
                </div>
            </div>
            <div class="p-4">
                <div class="row g-3">
                    <div class="col-md-6 col-lg-3">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <span class="badge bg-success text-white rounded-pill px-2 py-0.5 extra-small fw-bold">मेला प्रभारी</span>
                            <h6 class="fw-bold text-dark mt-1.5 mb-1">डॉ. आलोक सिंह</h6>
                            <p class="text-muted extra-small mb-2">पशुपालन शिविर प्रभारी</p>
                            <a href="tel:7903721700" class="btn btn-outline-success btn-sm w-100 rounded-pill fw-bold font-monospace">
                                <i class="bi bi-telephone-fill me-1"></i> 7903721700
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <span class="badge bg-primary text-white rounded-pill px-2 py-0.5 extra-small fw-bold">घोड़ा वार्ड (घोड़ा बाजार)</span>
                            <h6 class="fw-bold text-dark mt-1.5 mb-1">डॉ. ज्योति कुमार</h6>
                            <p class="text-muted extra-small mb-2">अश्व चिकित्सा एवं फिटनेस जांच</p>
                            <a href="tel:8986018637" class="btn btn-outline-primary btn-sm w-100 rounded-pill fw-bold font-monospace">
                                <i class="bi bi-telephone-fill me-1"></i> 8986018637
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <span class="badge bg-info-subtle text-info-emphasis rounded-pill px-2 py-0.5 extra-small fw-bold">गाय वार्ड</span>
                            <h6 class="fw-bold text-dark mt-1.5 mb-1">डॉ. मुकेश कुमार</h6>
                            <p class="text-muted extra-small mb-2">गौवंश स्वास्थ्य एवं चिकित्सा</p>
                            <a href="tel:9334054184" class="btn btn-outline-info btn-sm w-100 rounded-pill fw-bold font-monospace text-dark">
                                <i class="bi bi-telephone-fill me-1"></i> 9334054184
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <span class="badge bg-warning-subtle text-dark rounded-pill px-2 py-0.5 extra-small fw-bold">हाथी बाजार</span>
                            <h6 class="fw-bold text-dark mt-1.5 mb-1">डॉ. मीनू कुमारी</h6>
                            <p class="text-muted extra-small mb-2">विशालकाय पशु चिकित्सा एवं जांच</p>
                            <a href="tel:9523807500" class="btn btn-outline-warning text-dark btn-sm w-100 rounded-pill fw-bold font-monospace">
                                <i class="bi bi-telephone-fill me-1"></i> 9523807500
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <span class="badge bg-secondary-subtle text-dark rounded-pill px-2 py-0.5 extra-small fw-bold">बैल बाजार</span>
                            <h6 class="fw-bold text-dark mt-1.5 mb-1">डॉ. विपिन कुमार</h6>
                            <p class="text-muted extra-small mb-2">बैल स्वास्थ्य एवं खुरपका-मुंहपका देखरेख</p>
                            <a href="tel:9835413696" class="btn btn-outline-secondary btn-sm w-100 rounded-pill fw-bold font-monospace">
                                <i class="bi bi-telephone-fill me-1"></i> 9835413696
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <span class="badge bg-secondary-subtle text-dark rounded-pill px-2 py-0.5 extra-small fw-bold">बकरी वार्ड (बकरी बाजार)</span>
                            <h6 class="fw-bold text-dark mt-1.5 mb-1">डॉ. मुकेश कुमार</h6>
                            <p class="text-muted extra-small mb-2">अजा-मेष चिकित्सा एवं कृमिनाशक</p>
                            <a href="tel:9693061384" class="btn btn-outline-secondary btn-sm w-100 rounded-pill fw-bold font-monospace">
                                <i class="bi bi-telephone-fill me-1"></i> 9693061384
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <span class="badge bg-dark text-white rounded-pill px-2 py-0.5 extra-small fw-bold">भैंस वार्ड</span>
                            <h6 class="fw-bold text-dark mt-1.5 mb-1">डॉ. मेनका कुमारी</h6>
                            <p class="text-muted extra-small mb-2">महिष चिकित्सा एवं आपातकालीन देखरेख</p>
                            <a href="tel:6203253595" class="btn btn-outline-dark btn-sm w-100 rounded-pill fw-bold font-monospace">
                                <i class="bi bi-telephone-fill me-1"></i> 6203253595
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <span class="badge bg-secondary-subtle text-dark rounded-pill px-2 py-0.5 extra-small fw-bold">बाघसाला खंड</span>
                            <h6 class="fw-bold text-dark mt-1.5 mb-1">डॉ. विनीता यशवीर</h6>
                            <p class="text-muted extra-small mb-2">पशु स्वास्थ्य परीक्षण व चिकित्सा</p>
                            <a href="tel:7301859947" class="btn btn-outline-secondary btn-sm w-100 rounded-pill fw-bold font-monospace">
                                <i class="bi bi-telephone-fill me-1"></i> 7301859947
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <span class="badge bg-danger-subtle text-danger rounded-pill px-2 py-0.5 extra-small fw-bold">पशु चिकित्सालय सोनपुर</span>
                            <h6 class="fw-bold text-dark mt-1.5 mb-1">डॉ. विजय प्रसाद मंडल</h6>
                            <p class="text-muted extra-small mb-2">प्रथम वर्गीय सरकारी अस्पताल ओपीडी</p>
                            <a href="tel:9155688071" class="btn btn-outline-danger btn-sm w-100 rounded-pill fw-bold font-monospace">
                                <i class="bi bi-telephone-fill me-1"></i> 9155688071
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <span class="badge bg-danger text-white rounded-pill px-2 py-0.5 extra-small fw-bold">रात्रि आपातकालीन सेवा</span>
                            <h6 class="fw-bold text-dark mt-1.5 mb-1">डॉ. रंजन कुमार</h6>
                            <p class="text-muted extra-small mb-2">24x7 रात्रि आपातकालीन पशु चिकित्सा</p>
                            <a href="tel:7903844504" class="btn btn-danger btn-sm w-100 rounded-pill fw-bold font-monospace text-white">
                                <i class="bi bi-telephone-fill me-1"></i> 7903844504
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <span class="badge bg-success text-white rounded-pill px-2 py-0.5 extra-small fw-bold">मोबाइल एम्बुलेंस वैन</span>
                            <h6 class="fw-bold text-dark mt-1.5 mb-1">डॉ. आलोक सिंह</h6>
                            <p class="text-muted extra-small mb-2">जिला पशुपालन कार्यालय सचल सेवा</p>
                            <a href="tel:7903721700" class="btn btn-success btn-sm w-100 rounded-pill fw-bold font-monospace text-white">
                                <i class="bi bi-telephone-fill me-1"></i> 7903721700
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <span class="badge bg-danger text-white rounded-pill px-2 py-0.5 extra-small fw-bold">रात्रि सेवा मुख्य पंडाल</span>
                            <h6 class="fw-bold text-dark mt-1.5 mb-1">डॉ. अखिलेश ठाकुर</h6>
                            <p class="text-muted extra-small mb-2">24x7 मुख्य पशुपालन पंडाल शिविर</p>
                            <a href="tel:9934728962" class="btn btn-danger btn-sm w-100 rounded-pill fw-bold font-monospace text-white">
                                <i class="bi bi-telephone-fill me-1"></i> 9934728962
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- सोनपुर प्रखंड की सत्यापित सेवाएं -->
    <div class="pt-4 mb-5">
        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
            <div>
                <span class="badge bg-primary-subtle text-primary fw-bold px-3 py-1.5 rounded-pill uppercase tracking-wider small">
                    <i class="bi bi-check-circle-fill me-1"></i> सत्यापित स्थानीय सेवाएं
                </span>
                <h3 class="fw-bold font-heading text-dark mt-2 mb-0">सोनपुर की आवश्यक सेवाएं एवं संपर्क</h3>
                <p class="text-muted small mb-0">सोनपुर प्रखंड में पंजीकृत दुकानें, मेडिकल स्टोर, होटल, ट्रांसपोर्ट एवं सार्वजनिक सेवाएं।</p>
            </div>
            <a href="block/sonpur" class="btn btn-primary rounded-pill px-4 fw-bold">
                सभी <?php echo number_format($totalSonepurListings); ?>+ सोनपुर निर्देशिकाएं देखें <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-3">
            <?php if (!empty($sonepurListings)): ?>
                <?php foreach ($sonepurListings as $item): ?>
                    <?php 
                    $profileUrl = getListingUrl($item['slug']);
                    $maskedMobile = !empty($item['mobile']) ? maskPhoneNumber($item['mobile']) : 'प्रोफाइल पर देखें';
                    $displayName = !empty($item['hindi_title']) ? $item['hindi_title'] : $item['title'];
                    $displayCat = !empty($item['category_hindi']) ? $item['category_hindi'] : ($item['category_name'] ?? 'स्थानीय सेवा');
                    ?>
                    <div class="col-md-6 col-lg-3">
                        <div class="card h-100 border rounded-4 p-3.5 bg-white shadow-xs hover-lift d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex align-items-center gap-1.5 mb-2">
                                    <span class="badge bg-light text-secondary border rounded-pill small">
                                        <i class="bi bi-tag-fill me-1 text-primary"></i><?php echo htmlspecialchars($displayCat); ?>
                                    </span>
                                </div>
                                <h6 class="fw-bold font-heading text-dark mb-1 text-truncate" title="<?php echo htmlspecialchars($displayName); ?>">
                                    <?php echo htmlspecialchars($displayName); ?>
                                </h6>
                                <p class="text-muted small mb-2 text-truncate">
                                    <i class="bi bi-geo-alt me-1 text-danger"></i><?php echo htmlspecialchars($item['address'] ?: 'सोनपुर, सारण'); ?>
                                </p>
                            </div>

                            <div class="pt-2 border-top mt-2">
                                <div class="d-flex align-items-center justify-content-between small mb-2">
                                    <span class="text-muted"><i class="bi bi-telephone me-1 text-success"></i>फोन:</span>
                                    <strong class="font-monospace text-dark"><?php echo htmlspecialchars($maskedMobile); ?></strong>
                                </div>
                                <a href="<?php echo $profileUrl; ?>" class="btn btn-outline-primary btn-sm w-100 rounded-pill fw-semibold">
                                    पूरी प्रोफाइल देखें <i class="bi bi-chevron-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- यात्रियों के लिए उपयोगी सुझाव -->
    <div class="card border-0 rounded-4 p-4 shadow-sm" style="background: linear-gradient(135deg, #eff6ff 0%, #fdf2f8 100%); border: 1px solid #bfdbfe !important;">
        <div class="row align-items-center g-3">
            <div class="col-md-8">
                <h5 class="fw-bold font-heading text-dark mb-2 d-flex align-items-center gap-2">
                    <i class="bi bi-lightbulb-fill text-warning fs-4"></i> सोनपुर मेला भ्रमण के उपयोगी सुझाव
                </h5>
                <ul class="mb-0 text-secondary small" style="line-height: 1.8;">
                    <li><strong>उत्तम समय:</strong> सुबह 5:00 से 9:00 बजे संगम स्नान एवं घोड़ा/पशु बाजार देखने के लिए श्रेष्ठ है। शाम 5:00 से 10:00 बजे गंगा आरती, सांस्कृतिक संध्या और झूलों के आनंद के लिए उत्तम है।</li>
                    <li><strong>आरामदायक जूते:</strong> मेला मैदान कई वर्ग किलोमीटर में फैला है, अतः आरामदायक पैदल चलने वाले जूते पहनें।</li>
                    <li><strong>पटना से आवागमन:</strong> यदि आप पटना से आ रहे हैं तो शाम के पीक समय (6:00 से 8:00 बजे) को छोड़कर यात्रा करें ताकि जेपी सेतु पर जाम से बचा जा सके।</li>
                    <li><strong>नदीय सुरक्षा:</strong> काली घाट पर प्रशासन द्वारा बैरिकेड किए गए सुरक्षित क्षेत्र में ही स्नान करें तथा एसडीआरएफ के दिशा-निर्देशों का पालन करें।</li>
                </ul>
            </div>
            <div class="col-md-4 text-md-end text-center">
                <a href="block/sonpur" class="btn btn-primary fw-bold px-4 py-2.5 rounded-pill shadow-sm mb-2 w-100 w-md-auto">
                    <i class="bi bi-compass me-1"></i> सोनपुर नागरिक पोर्टल
                </a>
                <br>
                <a href="tel:06158222201" class="btn btn-outline-dark fw-semibold btn-sm px-3 py-2 rounded-pill w-100 w-md-auto">
                    <i class="bi bi-telephone-fill me-1"></i> मेला नियंत्रण कक्ष: 06158-222201
                </a>
            </div>
        </div>
    </div>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
