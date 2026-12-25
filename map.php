<?php
require_once __DIR__ . '/includes/functions.php';

$page_title = "Map of Saran District (Chapra, Bihar) – Physical, Administrative & Block Map | Saran Index";
$meta_description = "Explore the official Administrative Map and High-Resolution Physical Map of Saran District (Chapra, Bihar). View all 3 Subdivisions (Sadar, Marhaura, Sonepur), 20 Blocks, Highways, Railway Lines, Rivers (Ganga, Ghaghara, Gandak), and interactive Google Map.";
$meta_keywords = "Map of Saran District, Saran Physical Map PDF, Chapra District Map, Saran Block Map, Saran Subdivision Map, Saran Rivers Map, Saran NIC Map";
$canonical_url = BASE_URL . "map";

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
    transition: transform 0.25s ease;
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
                        <i class="bi bi-map-fill me-1"></i> Saran District Geography & Maps
                    </span>
                    <a href="hindi/map" class="badge bg-white bg-opacity-10 text-white text-decoration-none px-3 py-1 rounded-pill small border border-white border-opacity-25">
                        <i class="bi bi-translate me-1"></i> हिंदी में देखें
                    </a>
                </div>
                <h1 class="fw-bolder font-heading text-white display-6 mb-2">
                    Map of Saran District (Chapra, Bihar)
                </h1>
                <p class="text-white-50 mb-0" style="max-width: 740px;">
                    Official Administrative District Map & High-Resolution Physical Map of Saran showing 3 Subdivisions (Chapra Sadar, Marhaura, Sonepur), 20 Blocks, National & State Highways, Railway Stations, Embankments, and Ganga–Ghaghara–Gandak river systems.
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="assets/maps/saran-district-physical-map.pdf" download="Saran-District-Physical-Map.pdf" class="btn btn-warning text-dark rounded-pill px-4 py-2 fw-bold shadow-sm">
                    <i class="bi bi-file-earmark-pdf-fill me-1"></i> Download Physical Map PDF
                </a>
                <a href="blocks" class="btn btn-outline-light rounded-pill px-4 py-2 fw-bold">
                    <i class="bi bi-geo-alt-fill me-1"></i> All 20 Blocks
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
                <div class="small fw-semibold text-dark">Subdivisions</div>
                <div class="extra-small text-muted">Sadar, Marhaura, Sonepur</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-4 bg-white border shadow-2xs h-100 text-center">
                <div class="text-success fw-bold fs-4 font-heading">20</div>
                <div class="small fw-semibold text-dark">CD Blocks</div>
                <div class="extra-small text-muted">318+ Gram Panchayats</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-4 bg-white border shadow-2xs h-100 text-center">
                <div class="text-info fw-bold fs-4 font-heading">2,641 km²</div>
                <div class="small fw-semibold text-dark">Total Area</div>
                <div class="extra-small text-muted">25°36'N – 26°13'N</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-4 bg-white border shadow-2xs h-100 text-center">
                <div class="text-danger fw-bold fs-4 font-heading">3 Rivers</div>
                <div class="small fw-semibold text-dark">Ganga, Ghaghara, Gandak</div>
                <div class="extra-small text-muted">Tri-River Confluence</div>
            </div>
        </div>
    </div>

    <!-- Map Tabs -->
    <div class="card border shadow-sm rounded-4 overflow-hidden bg-white mb-5">
        <div class="card-header bg-light border-bottom p-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <ul class="nav nav-pills gap-2" id="saranMapTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active rounded-pill px-3.5 py-2 fw-bold small" id="tab-physical-map" data-bs-toggle="pill" data-bs-target="#pane-physical-map" type="button" role="tab">
                        <i class="bi bi-file-earmark-pdf-fill me-1"></i> Physical Map (High-Res PDF)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3.5 py-2 fw-bold small" id="tab-admin-map" data-bs-toggle="pill" data-bs-target="#pane-admin-map" type="button" role="tab">
                        <i class="bi bi-image-fill me-1"></i> District Block Map (JPG)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3.5 py-2 fw-bold small" id="tab-live-map" data-bs-toggle="pill" data-bs-target="#pane-live-map" type="button" role="tab">
                        <i class="bi bi-geo-alt-fill me-1"></i> Interactive Google Map
                    </button>
                </li>
            </ul>
            <div class="extra-small text-muted">
                Source: District Administration Saran (<a href="https://saran.nic.in/map-of-district/" target="_blank" rel="noopener nofollow" class="text-decoration-none">saran.nic.in</a>)
            </div>
        </div>

        <div class="tab-content p-3 p-md-4" id="saranMapTabsContent">
            <!-- Physical Map PDF -->
            <div class="tab-pane fade show active" id="pane-physical-map" role="tabpanel">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h2 class="h5 fw-bold font-heading text-dark mb-0">Physical Map of Saran District</h2>
                        <div class="extra-small text-muted">Detailed map with BHQ, Railway Stations & Lines, NH/SH/District Roads, Embankments, Streams, Rivers, and Sub-Division Boundaries.</div>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="assets/maps/saran-district-physical-map.pdf" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">
                            <i class="bi bi-arrows-fullscreen me-1"></i> Open Fullscreen
                        </a>
                        <a href="assets/maps/saran-district-physical-map.pdf" download="Saran-District-Physical-Map.pdf" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold">
                            <i class="bi bi-download me-1"></i> Download PDF
                        </a>
                    </div>
                </div>
                <div class="map-frame-box">
                    <iframe src="assets/maps/saran-district-physical-map.pdf#view=FitH" width="100%" height="720" style="border:0; display:block;" title="Physical Map of Saran District PDF"></iframe>
                </div>
            </div>

            <!-- Administrative District Map JPG -->
            <div class="tab-pane fade" id="pane-admin-map" role="tabpanel">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h2 class="h5 fw-bold font-heading text-dark mb-0">Saran District Administrative & Block Map</h2>
                        <div class="extra-small text-muted">Click the map image to view in full resolution.</div>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="assets/maps/saran-district-map.jpg" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">
                            <i class="bi bi-zoom-in me-1"></i> Full Resolution
                        </a>
                        <a href="assets/maps/saran-district-map.jpg" download="Saran-District-Map.jpg" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold">
                            <i class="bi bi-download me-1"></i> Download Image
                        </a>
                    </div>
                </div>
                <div class="map-frame-box text-center p-2">
                    <a href="assets/maps/saran-district-map.jpg" target="_blank" title="Click to open full resolution Saran District Map">
                        <img src="assets/maps/saran-district-map.jpg" alt="Administrative Map of Saran District, Bihar" class="map-img-preview rounded-3">
                    </a>
                </div>
            </div>

            <!-- Live Google Map -->
            <div class="tab-pane fade" id="pane-live-map" role="tabpanel">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h2 class="h5 fw-bold font-heading text-dark mb-0">Interactive Map – Saran District (Chapra, Bihar)</h2>
                        <div class="extra-small text-muted">Pan and zoom to explore Chapra town, blocks, highways, and landmarks.</div>
                    </div>
                    <a href="https://www.google.com/maps/search/?api=1&query=Saran+District+Chapra+Bihar" target="_blank" rel="noopener nofollow" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Open in Google Maps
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
                <h3 class="h5 fw-bold font-heading text-dark mb-3"><i class="bi bi-compass-fill text-primary me-1"></i> District Boundaries</h3>
                <ul class="list-unstyled small mb-0 d-flex flex-column gap-2.5">
                    <li class="p-2.5 rounded-3 bg-light"><strong>North:</strong> Gopalganj & Siwan Districts</li>
                    <li class="p-2.5 rounded-3 bg-light"><strong>East:</strong> Muzaffarpur & Vaishali Districts (across Gandak River)</li>
                    <li class="p-2.5 rounded-3 bg-light"><strong>South:</strong> Patna & Bhojpur Districts (across Ganga River)</li>
                    <li class="p-2.5 rounded-3 bg-light"><strong>West:</strong> Siwan District & Ballia District of Uttar Pradesh (across Ghaghara River)</li>
                </ul>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card border shadow-2xs rounded-4 p-4 bg-white h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="h5 fw-bold font-heading text-dark mb-0"><i class="bi bi-grid-3x3-gap-fill text-success me-1"></i> Explore All 20 Blocks of Saran</h3>
                    <a href="blocks" class="small fw-semibold text-decoration-none">Block Directory <i class="bi bi-arrow-right"></i></a>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($blocks as $b): ?>
                        <a href="<?php echo getBlockUrl($b['slug']); ?>" class="badge bg-light text-dark border rounded-pill px-3 py-2 text-decoration-none fw-semibold">
                            <?php echo sanitizeInput($b['block_name']); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
