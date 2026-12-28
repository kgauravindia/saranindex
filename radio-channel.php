<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/radio_stations_data.php';

$slug = trim($_GET['slug'] ?? '');
$station = getRadioStationBySlug($slug);
if (!$station) {
    header("HTTP/1.1 404 Not Found");
    header("Location: " . BASE_URL . "radio");
    exit;
}

$allStations = getRadioStationsCatalog();
$page_title = "{$station['name_en']} – Live Stream & Channel Details | Saran Index";
$meta_description = "{$station['name_en']} ({$station['freq']}, {$station['city_en']}): {$station['desc_en']}";
$meta_keywords = "{$station['name_en']}, {$station['freq']}, Live Radio Bihar, Saran Radio, {$station['slug']}";
$canonical_url = BASE_URL . "radio/" . $station['slug'];

require_once __DIR__ . '/includes/header.php';
?>

<style>
.radio-hero {
    background: linear-gradient(135deg, #091e3a 0%, #1e3a8a 55%, #2563eb 100%);
    color: #fff;
}
.player-bar {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    color: #fff;
}
</style>

<section class="radio-hero py-4 py-lg-5">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="./" class="text-white-50 text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="radio" class="text-white-50 text-decoration-none">Live Radio</a></li>
                <li class="breadcrumb-item active text-white fw-semibold" aria-current="page"><?php echo htmlspecialchars($station['name_en']); ?></li>
            </ol>
        </nav>

        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <div class="d-inline-flex align-items-center gap-2 mb-2 flex-wrap">
                    <span class="badge bg-warning text-dark fw-bold px-3 py-1 rounded-pill small">
                        <?php echo htmlspecialchars($station['badge_en']); ?>
                    </span>
                    <span class="badge bg-dark text-white font-monospace px-3 py-1 rounded-pill small">
                        <?php echo htmlspecialchars($station['freq']); ?>
                    </span>
                    <a href="hindi/radio/<?php echo htmlspecialchars($station['slug']); ?>" class="badge bg-white bg-opacity-10 text-white text-decoration-none px-3 py-1 rounded-pill small border border-white border-opacity-25">
                        <i class="bi bi-translate me-1"></i> हिंदी में सुनें
                    </a>
                </div>
                <h1 class="fw-bolder font-heading text-white display-6 mb-1">
                    <?php echo htmlspecialchars($station['name_en']); ?>
                </h1>
                <p class="text-white-50 mb-0">
                    <i class="bi bi-geo-alt-fill text-warning me-1"></i><?php echo htmlspecialchars($station['city_en']); ?>
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="radio" class="btn btn-outline-light rounded-pill px-4 py-2 fw-bold">
                    <i class="bi bi-arrow-left me-1"></i> All Radio Channels
                </a>
            </div>
        </div>
    </div>
</section>

<div class="container py-4 py-lg-5">
    <!-- Live Player Card -->
    <div class="card border-0 shadow rounded-4 p-4 mb-4 player-bar">
        <div class="row align-items-center g-3">
            <div class="col-md-5">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 52px; height: 52px;">
                        <i class="bi bi-broadcast-pin fs-3"></i>
                    </div>
                    <div class="overflow-hidden">
                        <div class="small text-warning fw-bold text-uppercase">Now Playing</div>
                        <div class="fw-bold text-white text-truncate"><?php echo htmlspecialchars($station['name_en']); ?></div>
                        <div class="small text-white-50" id="channelStreamStatus">
                            <?php echo !empty($station['stream_url']) ? 'Press Play to start live stream' : 'Use OnlineRadioFM / App below to listen live'; ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <?php if (!empty($station['stream_url'])): ?>
                    <audio id="channelLiveAudio" controls class="w-100" preload="none"></audio>
                <?php else: ?>
                    <div class="d-flex flex-wrap gap-2 justify-content-md-end">
                        <a href="<?php echo htmlspecialchars($station['web_url']); ?>" target="_blank" rel="noopener nofollow" class="btn btn-warning text-dark rounded-pill px-4 py-2 fw-bold">
                            <i class="bi bi-play-circle-fill me-1"></i> Listen Live on OnlineRadioFM
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Station Details & Official Links -->
    <div class="card border shadow-sm rounded-4 p-4 bg-white mb-4">
        <h2 class="h5 fw-bold font-heading text-dark mb-2">About <?php echo htmlspecialchars($station['name_en']); ?></h2>
        <p class="text-secondary mb-3"><?php echo htmlspecialchars($station['desc_en']); ?></p>
        <div class="d-flex flex-wrap gap-2">
            <?php if (!empty($station['web_url'])): ?>
                <a href="<?php echo htmlspecialchars($station['web_url']); ?>" target="_blank" rel="noopener nofollow" class="btn btn-primary rounded-pill px-3.5 py-2 fw-bold btn-sm">
                    <i class="bi bi-play-fill me-1"></i> Listen Live Web
                </a>
            <?php endif; ?>
            <?php if (!empty($station['play_store_url'])): ?>
                <a href="<?php echo htmlspecialchars($station['play_store_url']); ?>" target="_blank" rel="noopener nofollow" class="btn btn-success rounded-pill px-3.5 py-2 fw-bold btn-sm">
                    <i class="bi bi-google-play me-1"></i> Google Play App
                </a>
            <?php endif; ?>
            <?php if (!empty($station['youtube_url'])): ?>
                <a href="<?php echo htmlspecialchars($station['youtube_url']); ?>" target="_blank" rel="noopener nofollow" class="btn btn-danger rounded-pill px-3.5 py-2 fw-bold btn-sm">
                    <i class="bi bi-youtube me-1"></i> YouTube
                </a>
            <?php endif; ?>
            <?php if (!empty($station['facebook_url'])): ?>
                <a href="<?php echo htmlspecialchars($station['facebook_url']); ?>" target="_blank" rel="noopener nofollow" class="btn btn-outline-primary rounded-pill px-3.5 py-2 fw-bold btn-sm">
                    <i class="bi bi-facebook me-1"></i> Facebook
                </a>
            <?php endif; ?>
            <?php if (!empty($station['official_url']) && $station['official_url'] !== ($station['web_url'] ?? '')): ?>
                <a href="<?php echo htmlspecialchars($station['official_url']); ?>" target="_blank" rel="noopener nofollow" class="btn btn-outline-secondary rounded-pill px-3.5 py-2 fw-bold btn-sm">
                    Official Website <i class="bi bi-box-arrow-up-right ms-1"></i>
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Other Radio Channels -->
    <div class="card border shadow-2xs rounded-4 p-4 bg-white">
        <h3 class="h6 fw-bold font-heading text-dark mb-3">Other Saran &amp; Bihar Radio Channels</h3>
        <div class="d-flex flex-wrap gap-2">
            <?php foreach ($allStations as $other): ?>
                <a href="radio/<?php echo htmlspecialchars($other['slug']); ?>"
                   class="btn btn-sm <?php echo ($other['slug'] === $station['slug']) ? 'btn-primary' : 'btn-outline-secondary'; ?> rounded-pill px-3 py-1 fw-semibold">
                    <?php echo htmlspecialchars($other['name_en']); ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php if (!empty($station['stream_url'])): ?>
<script src="https://cdn.jsdelivr.net/npm/hls.js@1.5.17/dist/hls.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const audio = document.getElementById('channelLiveAudio');
    const statusEl = document.getElementById('channelStreamStatus');
    const src = <?php echo json_encode($station['stream_url']); ?>;
    if (!audio || !src) return;

    if (window.Hls && Hls.isSupported() && src.endsWith('.m3u8')) {
        const hls = new Hls();
        hls.loadSource(src);
        hls.attachMedia(audio);
        hls.on(Hls.Events.MANIFEST_PARSED, function() {
            statusEl.textContent = 'Stream ready — press Play';
        });
        hls.on(Hls.Events.ERROR, function() {
            statusEl.textContent = 'Stream unavailable in browser — use Listen Live Web below.';
        });
    } else {
        audio.src = src;
    }
});
</script>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
