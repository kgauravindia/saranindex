<?php
require_once __DIR__ . '/includes/functions.php';

$langSwitchUrl = 'registration-help';
$page_title = "पंजीकरण सहायता (ऑनलाइन एवं ऑफ़लाइन मार्गदर्शन) – सारण इंडेक्स";
$meta_description = "सारण इंडेक्स (saranindex.com) पर ऑनलाइन और ऑफ़लाइन पंजीकरण की संपूर्ण मार्गदर्शिका। अपनी दुकान, क्लिनिक, स्कूल, वकालत या सेवा को ऑनलाइन जोड़ें या प्रिंट करने योग्य A4 पंजीकरण फॉर्म (PDF) डाउनलोड करें।";
$meta_keywords = "सारण इंडेक्स पंजीकरण, ऑनलाइन लिस्टिंग सारण, ऑफ़लाइन पंजीकरण फॉर्म PDF, A4 रजिस्ट्रेशन फॉर्म छपरा, व्यापार पंजीकरण सारण";

require_once __DIR__ . '/includes/header.php';
?>

<!-- हीरो सेक्शन -->
<section class="py-5 text-white position-relative" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 55%, #2563eb 100%);">
    <div class="container position-relative z-1 py-3">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0 small text-white-50">
                <li class="breadcrumb-item"><a href="./" class="text-white-50 text-decoration-none"><i class="bi bi-house-door me-1"></i>होम</a></li>
                <li class="breadcrumb-item active text-warning fw-semibold" aria-current="page">पंजीकरण सहायता</li>
            </ol>
        </nav>

        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="d-inline-flex align-items-center gap-1.5 px-3 py-1.5 rounded-pill bg-warning text-dark fw-bold small shadow-sm mb-3">
                    <i class="bi bi-journal-check fs-6"></i>
                    <span>ऑनलाइन एवं ऑफ़लाइन पंजीकरण मार्गदर्शिका</span>
                </span>
                <h1 class="fw-bolder font-heading text-white display-5 mb-2">
                    <span class="text-warning">सारण इंडेक्स</span> पर पंजीकरण कैसे करें?
                </h1>
                <p class="text-white-50 lead mb-4" style="max-width: 700px;">
                    सारण जिले के सभी 20 प्रखंडों में अपनी दुकान, क्लिनिक, अस्पताल, स्कूल, वकालत या स्थानीय सेवा को पंजीकृत करें — सीधे <strong>ऑनलाइन</strong> या हमारे प्रिंट करने योग्य <strong>A4 ऑफ़लाइन पंजीकरण प्रपत्र (PDF)</strong> के माध्यम से।
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="add-contact" class="btn btn-warning text-dark fw-bold rounded-pill px-4 py-2.5 shadow-sm">
                        <i class="bi bi-plus-circle-fill me-1.5"></i> अभी ऑनलाइन पंजीकरण करें
                    </a>
                    <a href="../registration-form.pdf" target="_blank" rel="noopener" class="btn btn-light text-primary fw-bold rounded-pill px-4 py-2.5 shadow-sm">
                        <i class="bi bi-file-earmark-pdf-fill text-danger me-1.5"></i> A4 फॉर्म डाउनलोड करें (PDF)
                    </a>
                    <a href="../registration-help" class="btn btn-outline-light fw-semibold rounded-pill px-3.5 py-2.5">
                        <i class="bi bi-translate me-1"></i> English Guide
                    </a>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 bg-white bg-opacity-10 backdrop-blur rounded-4 p-4 text-white shadow-lg">
                    <h6 class="fw-bold text-warning text-uppercase small mb-3">
                        <i class="bi bi-lightning-charge-fill me-1"></i> संक्षिप्त जानकारी
                    </h6>
                    <ul class="list-unstyled mb-0 d-flex flex-column gap-2.5 small">
                        <li class="d-flex justify-content-between border-bottom border-white-10 pb-2">
                            <span class="text-white-50">सामान्य लिस्टिंग शुल्क:</span>
                            <strong class="text-warning">100% निःशुल्क</strong>
                        </li>
                        <li class="d-flex justify-content-between border-bottom border-white-10 pb-2">
                            <span class="text-white-50">ऑनलाइन सत्यापन समय:</span>
                            <strong class="text-white">24–48 घंटे</strong>
                        </li>
                        <li class="d-flex justify-content-between border-bottom border-white-10 pb-2">
                            <span class="text-white-50">ऑफ़लाइन फॉर्म आकार:</span>
                            <strong class="text-white">A4 प्रिंट PDF</strong>
                        </li>
                        <li class="d-flex justify-content-between">
                            <span class="text-white-50">सहायता ईमेल:</span>
                            <strong class="text-white">info@saranindex.com</strong>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- मुख्य विवरण -->
<div class="container py-5">

    <!-- ऑनलाइन बनाम ऑफ़लाइन -->
    <div class="row g-4 mb-5">
        <!-- ऑनलाइन पंजीकरण -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 p-4 bg-white border-top border-4 border-primary">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom">
                    <div class="d-flex align-items-center gap-2.5">
                        <div class="rounded-3 bg-primary-subtle text-primary p-2.5 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                            <i class="bi bi-laptop fs-4"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold font-heading text-dark mb-0">तरीका 1: ऑनलाइन पंजीकरण</h4>
                            <small class="text-muted">वेबसाइट या मोबाइल से सबसे तेज़ प्रक्रिया</small>
                        </div>
                    </div>
                    <span class="badge bg-primary text-white rounded-pill px-3 py-1">त्वरित सबमिशन</span>
                </div>

                <ol class="ps-3 d-flex flex-column gap-3 text-secondary small mb-4" style="line-height: 1.6;">
                    <li>
                        <strong class="text-dark">लिस्टिंग पेज खोलें:</strong> होमपेज या मेन्यू से <a href="add-contact" class="fw-semibold text-primary">निःशुल्क लिस्टिंग जोड़ें</a> पर क्लिक करें।
                    </li>
                    <li>
                        <strong class="text-dark">श्रेणी एवं उप-श्रेणी चुनें:</strong> अपनी मुख्य श्रेणी (जैसे स्वास्थ्य, शिक्षा, कानूनी, व्यापार, कृषि) और विशेषज्ञता चुनें।
                    </li>
                    <li>
                        <strong class="text-dark">व्यवसाय / व्यक्ति का विवरण भरें:</strong> नाम (अंग्रेज़ी और वैकल्पिक रूप से हिन्दी में), संपर्क व्यक्ति, मोबाइल और व्हाट्सऐप नंबर दर्ज करें।
                    </li>
                    <li>
                        <strong class="text-dark">प्रखंड, गांव और पिन कोड चुनें:</strong> सारण के 20 प्रखंडों में से अपना प्रखंड, पंचायत/मौजा, पूरा पता और 6 अंकों का पिन कोड चुनें।
                    </li>
                    <li>
                        <strong class="text-dark">सेवाएं और फ़ोटो जोड़ें:</strong> मुख्य सेवाएं/उत्पाद, खुलने का समय और कवर फ़ोटो (वैकल्पिक) अपलोड करें।
                    </li>
                    <li>
                        <strong class="text-dark">सबमिट और सत्यापन:</strong> प्लान (<strong>Free</strong>, <strong>Gold</strong> या <strong>Platinum</strong>) चुनें और सबमिट करें। जांच के बाद 24–48 घंटे में आपकी प्रोफ़ाइल लाइव हो जाएगी।
                    </li>
                </ol>

                <div class="mt-auto d-flex flex-wrap gap-2">
                    <a href="add-contact" class="btn btn-primary rounded-pill px-4 fw-bold">
                        <i class="bi bi-plus-circle me-1"></i> ऑनलाइन पंजीकरण शुरू करें
                    </a>
                    <a href="dashboard" class="btn btn-outline-secondary rounded-pill px-3.5 fw-semibold">
                        <i class="bi bi-shield-check me-1"></i> प्रोफ़ाइल क्लेम करें
                    </a>
                </div>
            </div>
        </div>

        <!-- ऑफ़लाइन पंजीकरण -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 p-4 bg-white border-top border-4 border-success">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom">
                    <div class="d-flex align-items-center gap-2.5">
                        <div class="rounded-3 bg-success-subtle text-success p-2.5 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                            <i class="bi bi-file-earmark-text fs-4"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold font-heading text-dark mb-0">तरीका 2: ऑफ़लाइन पंजीकरण (A4 फॉर्म)</h4>
                            <small class="text-muted">प्रिंट करें और हाथ से भरें या फील्ड प्रतिनिधि को दें</small>
                        </div>
                    </div>
                    <span class="badge bg-success text-white rounded-pill px-3 py-1">1-पेज A4 PDF</span>
                </div>

                <ol class="ps-3 d-flex flex-column gap-3 text-secondary small mb-4" style="line-height: 1.6;">
                    <li>
                        <strong class="text-dark">A4 फॉर्म डाउनलोड व प्रिंट करें:</strong> <a href="../registration-form.pdf" target="_blank" rel="noopener" class="fw-semibold text-success">registration-form.pdf</a> डाउनलोड करें (1-इंच मार्जिन के साथ A4 प्रिंट के लिए तैयार)।
                    </li>
                    <li>
                        <strong class="text-dark">श्रेणी और प्लान पर ✓ लगाएं:</strong> अपनी श्रेणी (वकील, कृषि/पशु, बैंक, व्यापार, डॉक्टर, सरकारी, अस्पताल, होटल, स्कूल, सेवा, परिवहन या अन्य) चुनें।
                    </li>
                    <li>
                        <strong class="text-dark">संपर्क व प्रखंड विवरण भरें:</strong> व्यवसाय/व्यक्ति का नाम, 10 अंकों का मोबाइल व व्हाट्सऐप नंबर बॉक्स में साफ लिखें, अपना प्रखंड चुनें और पूरा पता व पिन कोड लिखें।
                    </li>
                    <li>
                        <strong class="text-dark">दस्तावेज़ संलग्न करें (वैकल्पिक):</strong> फ़ोटो, विज़िटिंग कार्ड या पंजीकरण/GST प्रमाणपत्र की प्रति संलग्न करें और बॉक्स में ✓ लगाएं।
                    </li>
                    <li>
                        <strong class="text-dark">हस्ताक्षर व मुहर:</strong> घोषणा खंड में हस्ताक्षर (और दुकान/संस्था की मुहर, यदि हो) करें।
                    </li>
                    <li>
                        <strong class="text-dark">फॉर्म जमा करें:</strong> भरा हुआ फॉर्म सारण इंडेक्स के अधिकृत प्रतिनिधि को दें या इसकी स्पष्ट फ़ोटो/स्कैन <a href="mailto:info@saranindex.com" class="fw-semibold">info@saranindex.com</a> पर भेजें।
                    </li>
                </ol>

                <div class="mt-auto d-flex flex-wrap gap-2">
                    <a href="../registration-form.pdf" target="_blank" rel="noopener" class="btn btn-success rounded-pill px-4 fw-bold">
                        <i class="bi bi-download me-1"></i> A4 पंजीकरण फॉर्म डाउनलोड करें (PDF)
                    </a>
                    <a href="contact" class="btn btn-outline-secondary rounded-pill px-3.5 fw-semibold">
                        <i class="bi bi-envelope me-1"></i> सहायता संपर्क
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- आवश्यक जानकारी चेकलिस्ट -->
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-5 bg-white">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3 pb-3 border-bottom">
            <div>
                <h4 class="fw-bold font-heading text-dark mb-0"><i class="bi bi-list-check text-primary me-2"></i>पंजीकरण के लिए आवश्यक जानकारी</h4>
                <small class="text-muted">ऑनलाइन और ऑफ़लाइन दोनों तरीकों के लिए यह विवरण तैयार रखें</small>
            </div>
            <a href="pricing" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">
                प्लान देखें (Free / Gold / Platinum) <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-3 small">
            <div class="col-md-4">
                <div class="p-3 rounded-3 bg-light border h-100">
                    <h6 class="fw-bold text-dark mb-2"><i class="bi bi-asterisk text-danger me-1"></i> अनिवार्य विवरण</h6>
                    <ul class="list-unstyled mb-0 text-secondary d-flex flex-column gap-1.5">
                        <li><i class="bi bi-check-circle-fill text-success me-1.5"></i> श्रेणी एवं उप-श्रेणी</li>
                        <li><i class="bi bi-check-circle-fill text-success me-1.5"></i> व्यवसाय / क्लिनिक / व्यक्ति का नाम</li>
                        <li><i class="bi bi-check-circle-fill text-success me-1.5"></i> सक्रिय 10 अंकों का मोबाइल नंबर</li>
                        <li><i class="bi bi-check-circle-fill text-success me-1.5"></i> प्रखंड का नाम और पूरा पता</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3 rounded-3 bg-light border h-100">
                    <h6 class="fw-bold text-dark mb-2"><i class="bi bi-stars text-warning me-1"></i> उपयोगी अतिरिक्त विवरण</h6>
                    <ul class="list-unstyled mb-0 text-secondary d-flex flex-column gap-1.5">
                        <li><i class="bi bi-check2 text-primary me-1.5"></i> हिन्दी में नाम (हिन्दी खोज के लिए)</li>
                        <li><i class="bi bi-check2 text-primary me-1.5"></i> व्हाट्सऐप नंबर एवं ईमेल आईडी</li>
                        <li><i class="bi bi-check2 text-primary me-1.5"></i> मुख्य सेवाएं / उत्पाद और खुलने का समय</li>
                        <li><i class="bi bi-check2 text-primary me-1.5"></i> पंचायत, गांव और 6 अंकों का पिन कोड</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3 rounded-3 bg-light border h-100">
                    <h6 class="fw-bold text-dark mb-2"><i class="bi bi-paperclip text-info me-1"></i> वैकल्पिक दस्तावेज़</h6>
                    <ul class="list-unstyled mb-0 text-secondary d-flex flex-column gap-1.5">
                        <li><i class="bi bi-check2 text-info me-1.5"></i> दुकान / क्लिनिक / पासपोर्ट फ़ोटो</li>
                        <li><i class="bi bi-check2 text-info me-1.5"></i> GST / उद्यम / लाइसेंस / पंजीकरण संख्या</li>
                        <li><i class="bi bi-check2 text-info me-1.5"></i> व्यवसाय का विज़िटिंग कार्ड</li>
                        <li><i class="bi bi-check2 text-info me-1.5"></i> गूगल मैप्स लिंक / वेबसाइट</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- निचला CTA -->
    <div class="p-4 rounded-4 text-white d-flex flex-column flex-md-row align-items-center justify-content-between gap-3" style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);">
        <div>
            <h5 class="fw-bold font-heading text-white mb-1">संस्थागत या बल्क पंजीकरण के लिए सहायता चाहिए?</h5>
            <p class="text-white-50 small mb-0">स्कूल, अस्पताल, पंचायत और संगठन सीधे <strong>info@saranindex.com</strong> पर संपर्क कर सकते हैं।</p>
        </div>
        <div class="d-flex gap-2 flex-shrink-0">
            <a href="../registration-form.pdf" target="_blank" rel="noopener" class="btn btn-warning text-dark fw-bold rounded-pill px-4">
                <i class="bi bi-file-earmark-pdf me-1"></i> A4 फॉर्म प्रिंट करें
            </a>
            <a href="contact" class="btn btn-outline-light fw-semibold rounded-pill px-4">
                संपर्क करें
            </a>
        </div>
    </div>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
