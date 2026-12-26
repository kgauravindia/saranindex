<?php
require_once __DIR__ . '/includes/functions.php';

$page_title = "Saran Index in Media – Print Media, Press Coverage & News | Saran Index";
$meta_description = "Explore print media clippings, newspaper coverage, digital news links, and Grand Launch highlights of Saran Index – Saran District's digital directory.";
$meta_keywords = "Saran Index in Media, Saran Index News, Saran Index Press Coverage, Saran Index Grand Launch, Chapra News Saran Index";
$canonical_url = BASE_URL . "in-media";

$mediaItems = getInMediaItems(true);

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
                        <i class="bi bi-newspaper me-1"></i> Press &amp; Media Room
                    </span>
                    <a href="hindi/in-media" class="badge bg-white bg-opacity-10 text-white text-decoration-none px-3 py-1 rounded-pill small border border-white border-opacity-25">
                        <i class="bi bi-translate me-1"></i> हिंदी में देखें
                    </a>
                </div>
                <h1 class="fw-bolder font-heading text-white display-6 mb-2">
                    Saran Index in Media
                </h1>
                <p class="text-white-50 mb-0" style="max-width: 720px;">
                    Print media clippings, newspaper reports, digital news links, and official launch highlights featuring <strong>SaranIndex.com</strong>.
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="about" class="btn btn-outline-light rounded-pill px-4 py-2 fw-bold">
                    <i class="bi bi-info-circle me-1"></i> About Us
                </a>
                <a href="contact" class="btn btn-warning text-dark rounded-pill px-4 py-2 fw-bold shadow-sm">
                    <i class="bi bi-envelope-fill me-1"></i> Media Contact
                </a>
            </div>
        </div>
    </div>
</section>

<div class="container py-4 py-lg-5">
    <!-- Filter Pills -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div class="btn-group btn-group-sm" role="group" aria-label="Media type filter">
            <button type="button" class="btn btn-primary rounded-pill px-3 me-1 media-filter-btn active" data-filter="all">All Coverage</button>
            <button type="button" class="btn btn-outline-primary rounded-pill px-3 me-1 media-filter-btn" data-filter="print">Print Media</button>
            <button type="button" class="btn btn-outline-primary rounded-pill px-3 me-1 media-filter-btn" data-filter="digital">Digital News</button>
            <button type="button" class="btn btn-outline-primary rounded-pill px-3 me-1 media-filter-btn" data-filter="social">Social Media</button>
            <button type="button" class="btn btn-outline-primary rounded-pill px-3 media-filter-btn" data-filter="launch">Launch &amp; Events</button>
        </div>
        <div class="small text-muted fw-semibold">
            Showing <span id="visibleMediaCount"><?php echo count($mediaItems); ?></span> media items
        </div>
    </div>

    <!-- Media Grid -->
    <div class="row g-4 mb-5" id="mediaGrid">
        <?php foreach ($mediaItems as $idx => $item):
            $imgSrc = '';
            if (!empty($item['image_path'])) {
                $imgSrc = (strpos($item['image_path'], 'http') === 0) ? $item['image_path'] : (BASE_URL . ltrim($item['image_path'], '/'));
            }
            $mTitle = $item['title_en'] ?? '';
            $mBadge = $item['badge_en'] ?? 'News';
            $mSource = $item['source_name'] ?? '';
            $mDate = $item['published_date'] ?? '';
            $mSummary = $item['summary_en'] ?? '';
            $mLink = $item['external_url'] ?? '';
        ?>
            <div class="col-md-6 col-lg-4 media-item-col" data-type="<?php echo htmlspecialchars($item['media_type']); ?>">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white h-100 media-card">
                    <?php if (!empty($imgSrc)): ?>
                        <div class="overflow-hidden bg-light position-relative">
                            <img src="<?php echo htmlspecialchars($imgSrc); ?>"
                                 alt="<?php echo htmlspecialchars($mTitle); ?>"
                                 class="w-100 media-card-img"
                                 data-bs-toggle="modal"
                                 data-bs-target="#mediaLightboxModal"
                                 data-img="<?php echo htmlspecialchars($imgSrc); ?>"
                                 data-title="<?php echo htmlspecialchars($mTitle); ?>"
                                 data-meta="<?php echo htmlspecialchars($mSource . ' • ' . $mDate); ?>">
                            <span class="badge bg-dark bg-opacity-75 text-white position-absolute top-0 end-0 m-2 rounded-pill px-2.5 py-1 small">
                                <i class="bi bi-zoom-in me-1"></i>View
                            </span>
                        </div>
                    <?php else: ?>
                        <div class="bg-primary-subtle bg-gradient d-flex align-items-center justify-content-center" style="height: 140px;">
                            <i class="bi <?php echo ($item['media_type'] === 'social') ? 'bi-facebook' : 'bi-newspaper'; ?> text-primary" style="font-size: 3rem;"></i>
                        </div>
                    <?php endif; ?>
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                            <span class="badge bg-primary-subtle text-primary rounded-pill px-2.5 py-1 small fw-semibold">
                                <?php echo htmlspecialchars($mBadge); ?>
                            </span>
                            <span class="small text-muted">
                                <i class="bi bi-calendar3 me-1"></i><?php echo htmlspecialchars($mDate); ?>
                            </span>
                        </div>
                        <h2 class="h6 fw-bold font-heading text-dark mb-1">
                            <?php echo htmlspecialchars($mTitle); ?>
                        </h2>
                        <div class="small text-primary fw-semibold mb-2">
                            <i class="bi bi-broadcast-pin me-1"></i><?php echo htmlspecialchars($mSource); ?>
                        </div>
                        <p class="small text-secondary mb-3 flex-grow-1">
                            <?php echo htmlspecialchars($mSummary); ?>
                        </p>
                        <?php if (!empty($mLink)): ?>
                            <?php $isExt = (strpos($mLink, 'http') === 0); ?>
                            <a href="<?php echo htmlspecialchars($mLink); ?>"
                               <?php echo $isExt ? 'target="_blank" rel="noopener nofollow"' : ''; ?>
                               class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold align-self-start">
                                <?php echo $isExt ? 'Read Coverage' : 'View Details'; ?>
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
                    <i class="bi bi-megaphone-fill text-primary me-2"></i>Press, Print Media &amp; Coverage Inquiries
                </h3>
                <p class="text-muted small mb-0">
                    For newspaper features, press releases, official launch photographs, or interviews regarding Saran Index and OfferPlant Technologies Pvt. Ltd., please reach out to our media desk.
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
                    <h5 class="modal-title fw-bold mb-0" id="lightboxTitle">Media Preview</h5>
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
