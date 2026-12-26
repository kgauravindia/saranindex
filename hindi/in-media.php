<?php
require_once __DIR__ . '/../includes/functions.php';

$page_title = "मीडिया में सारण इंडेक्स – प्रिंट मीडिया, समाचार व प्रेस कवरेज | सारण इंडेक्स";
$meta_description = "सारण इंडेक्स (SaranIndex.com) से जुड़े प्रिंट मीडिया, अखबारों की कटिंग, डिजिटल समाचार लिंक और ग्रैंड लॉन्च की झलकियां देखें।";
$meta_keywords = "सारण इंडेक्स मीडिया, सारण इंडेक्स समाचार, छपरा न्यूज़ सारण इंडेक्स, ग्रैंड लॉन्च 2026";
$canonical_url = BASE_URL . "hindi/in-media";

// यहां प्रिंट मीडिया कटिंग, डिजिटल न्यूज़ लिंक और लॉन्च इवेंट की तस्वीरें जोड़ें
$mediaItems = [
    [
        'type' => 'launch',
        'badge' => 'लॉन्च इवेंट',
        'source' => 'OfferPlant Technologies Pvt. Ltd.',
        'date' => '25 दिसम्बर 2026',
        'title' => 'सारण की अपनी डिजिटल डायरेक्टरी "सारण इंडेक्स" का भव्य शुभारंभ',
        'summary' => 'सारण जिले के सभी 20 प्रखंडों के 15,000+ सत्यापित व्यवसायों, डॉक्टरों, स्कूलों, पंचायतों और नागरिक सेवाओं को जोड़ने वाले पोर्टल SaranIndex.com का आधिकारिक शुभारंभ।',
        'image' => 'assets/img/grand-launch-2026.jpg',
        'link' => 'about',
        'link_label' => 'हमारे बारे में',
    ],
    [
        'type' => 'launch',
        'badge' => 'लॉन्च इवेंट',
        'source' => 'सारण इंडेक्स टीम',
        'date' => '25 दिसम्बर 2026',
        'title' => 'सारण इंडेक्स एवं ऑफरप्लांट लॉन्च टीम की झलकियां',
        'summary' => 'छपरा में सारण इंडेक्स डिजिटल डायरेक्टरी ब्रोशर एवं 2027 कैलेंडर पहल को प्रस्तुत करती हुई टीम।',
        'image' => 'assets/img/hero-team-launch.jpg',
        'link' => 'categories',
        'link_label' => 'निर्देशिका देखें',
    ],
];

require_once __DIR__ . '/includes/header.php';
?>

<style>
.media-hero {
    background: linear-gradient(135deg, #091e3a 0%, #1e3a8a 55%, #2563eb 100%);
    color: #fff;
}
.media-card-img {
    height: 230px;
    object-fit: cover;
    cursor: pointer;
    transition: transform 0.25s ease;
}
.media-card:hover .media-card-img {
    transform: scale(1.03);
}
</style>

<!-- Hero Banner -->
<section class="media-hero py-4 py-lg-5">
    <div class="container">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <div class="d-inline-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-warning text-dark fw-bold px-3 py-1 rounded-pill small">
                        <i class="bi bi-newspaper me-1"></i> प्रेस एवं मीडिया गैलरी
                    </span>
                    <a href="../in-media" class="badge bg-white bg-opacity-10 text-white text-decoration-none px-3 py-1 rounded-pill small border border-white border-opacity-25">
                        <i class="bi bi-translate me-1"></i> View in English
                    </a>
                </div>
                <h1 class="fw-bolder font-heading text-white display-6 mb-2">
                    मीडिया एवं समाचारों में सारण इंडेक्स
                </h1>
                <p class="text-white-50 mb-0" style="max-width: 720px;">
                    <strong>SaranIndex.com</strong> से जुड़े प्रिंट मीडिया, अखबारों की कटिंग, डिजिटल न्यूज़ लिंक और आधिकारिक लॉन्च की तस्वीरें।
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="about" class="btn btn-outline-light rounded-pill px-4 py-2 fw-bold">
                    <i class="bi bi-info-circle me-1"></i> हमारे बारे में
                </a>
                <a href="contact" class="btn btn-warning text-dark rounded-pill px-4 py-2 fw-bold shadow-sm">
                    <i class="bi bi-envelope-fill me-1"></i> मीडिया संपर्क
                </a>
            </div>
        </div>
    </div>
</section>

<div class="container py-4 py-lg-5">
    <!-- Filter Pills -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div class="btn-group btn-group-sm" role="group" aria-label="मीडिया फ़िल्टर">
            <button type="button" class="btn btn-primary rounded-pill px-3 me-1 media-filter-btn active" data-filter="all">सभी</button>
            <button type="button" class="btn btn-outline-primary rounded-pill px-3 me-1 media-filter-btn" data-filter="print">प्रिंट मीडिया</button>
            <button type="button" class="btn btn-outline-primary rounded-pill px-3 me-1 media-filter-btn" data-filter="digital">डिजिटल न्यूज़</button>
            <button type="button" class="btn btn-outline-primary rounded-pill px-3 media-filter-btn" data-filter="launch">लॉन्च व कार्यक्रम</button>
        </div>
        <div class="small text-muted fw-semibold">
            कुल <span id="visibleMediaCount"><?php echo count($mediaItems); ?></span> मीडिया आइटम
        </div>
    </div>

    <!-- Media Grid -->
    <div class="row g-4 mb-5" id="mediaGrid">
        <?php foreach ($mediaItems as $idx => $item): ?>
            <div class="col-md-6 col-lg-4 media-item-col" data-type="<?php echo htmlspecialchars($item['type']); ?>">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white h-100 media-card">
                    <?php if (!empty($item['image'])): ?>
                        <div class="overflow-hidden bg-light position-relative">
                            <img src="<?php echo htmlspecialchars(BASE_URL . $item['image']); ?>"
                                 alt="<?php echo htmlspecialchars($item['title']); ?>"
                                 class="w-100 media-card-img"
                                 data-bs-toggle="modal"
                                 data-bs-target="#mediaLightboxModal"
                                 data-img="<?php echo htmlspecialchars(BASE_URL . $item['image']); ?>"
                                 data-title="<?php echo htmlspecialchars($item['title']); ?>"
                                 data-meta="<?php echo htmlspecialchars($item['source'] . ' • ' . $item['date']); ?>">
                            <span class="badge bg-dark bg-opacity-75 text-white position-absolute top-0 end-0 m-2 rounded-pill px-2.5 py-1 small">
                                <i class="bi bi-zoom-in me-1"></i>देखें
                            </span>
                        </div>
                    <?php endif; ?>
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                            <span class="badge bg-primary-subtle text-primary rounded-pill px-2.5 py-1 small fw-semibold">
                                <?php echo htmlspecialchars($item['badge']); ?>
                            </span>
                            <span class="small text-muted">
                                <i class="bi bi-calendar3 me-1"></i><?php echo htmlspecialchars($item['date']); ?>
                            </span>
                        </div>
                        <h2 class="h6 fw-bold font-heading text-dark mb-1">
                            <?php echo htmlspecialchars($item['title']); ?>
                        </h2>
                        <div class="small text-primary fw-semibold mb-2">
                            <i class="bi bi-broadcast-pin me-1"></i><?php echo htmlspecialchars($item['source']); ?>
                        </div>
                        <p class="small text-secondary mb-3 flex-grow-1">
                            <?php echo htmlspecialchars($item['summary']); ?>
                        </p>
                        <?php if (!empty($item['link'])): ?>
                            <?php $isExt = (strpos($item['link'], 'http') === 0); ?>
                            <a href="<?php echo htmlspecialchars($item['link']); ?>"
                               <?php echo $isExt ? 'target="_blank" rel="noopener nofollow"' : ''; ?>
                               class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold align-self-start">
                                <?php echo htmlspecialchars($item['link_label'] ?? 'विवरण देखें'); ?>
                                <i class="bi <?php echo $isExt ? 'bi-box-arrow-up-right' : 'bi-arrow-right'; ?> ms-1"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Press & Media Contact Card -->
    <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <h3 class="h5 fw-bold font-heading text-dark mb-2">
                    <i class="bi bi-megaphone-fill text-primary me-2"></i>प्रेस, प्रिंट मीडिया एवं समाचार संपर्क
                </h3>
                <p class="text-muted small mb-0">
                    सारण इंडेक्स एवं ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. से संबंधित समाचार, प्रेस विज्ञप्ति, लॉन्च फ़ोटो या साक्षात्कार के लिए हमारे मीडिया डेस्क से संपर्क करें।
                </p>
            </div>
            <div class="col-lg-4 d-flex flex-wrap gap-2 justify-content-lg-end">
                <a href="mailto:info@saranindex.com" class="btn btn-primary rounded-pill px-4 py-2 fw-bold">
                    <i class="bi bi-envelope-fill me-1"></i> info@saranindex.com
                </a>
                <a href="https://wa.me/919430022220" target="_blank" rel="noopener nofollow" class="btn btn-success rounded-pill px-4 py-2 fw-bold">
                    <i class="bi bi-whatsapp me-1"></i> +91 94300 22220
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Lightbox Modal -->
<div class="modal fade" id="mediaLightboxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-4 overflow-hidden">
            <div class="modal-header bg-dark text-white border-0">
                <div>
                    <h5 class="modal-title fw-bold mb-0" id="lightboxTitle">मीडिया प्रीव्यू</h5>
                    <small class="text-white-50" id="lightboxMeta"></small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 bg-black text-center">
                <img src="" id="lightboxImg" alt="Media Preview" class="img-fluid" style="max-height: 80vh;">
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const btns = document.querySelectorAll('.media-filter-btn');
    const items = document.querySelectorAll('.media-item-col');
    const countEl = document.getElementById('visibleMediaCount');

    btns.forEach(btn => {
        btn.addEventListener('click', function() {
            btns.forEach(b => {
                b.classList.remove('btn-primary', 'active');
                b.classList.add('btn-outline-primary');
            });
            this.classList.remove('btn-outline-primary');
            this.classList.add('btn-primary', 'active');

            const filter = this.getAttribute('data-filter');
            let vis = 0;
            items.forEach(it => {
                const ok = (filter === 'all') || (it.getAttribute('data-type') === filter);
                it.style.display = ok ? '' : 'none';
                if (ok) vis++;
            });
            if (countEl) countEl.textContent = vis;
        });
    });

    const lbModal = document.getElementById('mediaLightboxModal');
    if (lbModal) {
        lbModal.addEventListener('show.bs.modal', function(e) {
            const trigger = e.relatedTarget;
            if (!trigger) return;
            document.getElementById('lightboxImg').src = trigger.getAttribute('data-img') || '';
            document.getElementById('lightboxTitle').textContent = trigger.getAttribute('data-title') || '';
            document.getElementById('lightboxMeta').textContent = trigger.getAttribute('data-meta') || '';
        });
    }
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
