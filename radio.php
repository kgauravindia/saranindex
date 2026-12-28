<?php
require_once __DIR__ . '/includes/functions.php';

$page_title = "Live Radio Stations – Radio Mayur 90.8 FM Chapra, Vividh Bharati Patna & Bihar FM | Saran Index";
$meta_description = "Listen to Radio Mayur 90.8 FM Chapra (Saran), Vividh Bharati Patna, Akashvani Patna, and Bihar local FM radio channels with live streaming links and official apps.";
$meta_keywords = "Radio Mayur 90.8 FM Chapra, Vividh Bharati Patna Live, Akashvani Patna Live Radio, Bihar FM Radio Online, Saran Radio Station";
$canonical_url = BASE_URL . "radio";

$biharStations = [
    [
        'name' => 'Vividh Bharati Patna (Akashvani)',
        'freq' => '102.5 FM / National VBS',
        'city' => 'Patna, Bihar',
        'badge' => 'Live Stream',
        'desc' => 'Classic Hindi film songs, cultural programs, and Prasar Bharati entertainment broadcasts for Patna & Saran.',
        'stream_url' => 'https://air.pc.cdn.bitgravity.com/air/live/pbaudio001/playlist.m3u8',
        'web_url' => 'https://onlineradiofm.in/bihar/patna/vividh-bharati',
        'official_url' => 'https://prasarbharati.gov.in/',
    ],
    [
        'name' => 'Akashvani Patna (AIR Patna)',
        'freq' => '621 kHz MW / 102.5 FM',
        'city' => 'Patna, Bihar',
        'badge' => 'Live Stream',
        'desc' => 'Regional Bihar news bulletins, Bhojpuri/Magahi/Maithili folk programs, and Krishi Darshan.',
        'stream_url' => 'https://air.pc.cdn.bitgravity.com/air/live/pbaudio087/playlist.m3u8',
        'web_url' => 'https://onlineradiofm.in/bihar/patna/air-patna',
        'official_url' => 'https://akashvani.gov.in/',
    ],
    [
        'name' => 'Radio Mirchi 98.3 FM Patna',
        'freq' => '98.3 MHz FM',
        'city' => 'Patna / Saran Belt',
        'badge' => 'FM Radio',
        'desc' => 'Popular Bollywood hits, RJ shows, and Bihar youth entertainment.',
        'stream_url' => '',
        'web_url' => 'https://onlineradiofm.in/bihar/patna/mirchi',
        'official_url' => 'https://mirchi.in/',
    ],
    [
        'name' => 'Red FM 93.5 Patna',
        'freq' => '93.5 MHz FM',
        'city' => 'Patna, Bihar',
        'badge' => 'FM Radio',
        'desc' => 'Bajaate Raho! Superhit Bollywood & Bhojpuri-flavoured entertainment.',
        'stream_url' => '',
        'web_url' => 'https://onlineradiofm.in/bihar/patna/red-fm',
        'official_url' => 'https://www.redfmindia.in/',
    ],
    [
        'name' => 'Big FM 92.7 Patna',
        'freq' => '92.7 MHz FM',
        'city' => 'Patna, Bihar',
        'badge' => 'FM Radio',
        'desc' => 'Retro & contemporary Bollywood music and regional shows across Bihar.',
        'stream_url' => '',
        'web_url' => 'https://onlineradiofm.in/bihar/patna/big-fm',
        'official_url' => '',
    ],
    [
        'name' => 'Akashvani Muzaffarpur / Darbhanga',
        'freq' => 'Regional AIR',
        'city' => 'North Bihar',
        'badge' => 'AIR Bihar',
        'desc' => 'North Bihar regional broadcasts, local news, and cultural folk programming.',
        'stream_url' => '',
        'web_url' => 'https://onlineradiofm.in/bihar',
        'official_url' => 'https://prasarbharati.gov.in/',
    ],
];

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

<!-- Hero Banner -->
<section class="radio-hero py-4 py-lg-5">
    <div class="container">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <div class="d-inline-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-warning text-dark fw-bold px-3 py-1 rounded-pill small">
                        <i class="bi bi-broadcast me-1"></i> Saran &amp; Bihar Live Radio
                    </span>
                    <a href="hindi/radio" class="badge bg-white bg-opacity-10 text-white text-decoration-none px-3 py-1 rounded-pill small border border-white border-opacity-25">
                        <i class="bi bi-translate me-1"></i> हिंदी में सुनें
                    </a>
                </div>
                <h1 class="fw-bolder font-heading text-white display-6 mb-2">
                    Radio Mayur 90.8 FM &amp; Bihar Live Radio
                </h1>
                <p class="text-white-50 mb-0" style="max-width: 720px;">
                    Tune in to Saran's own <strong>Radio Mayur 90.8 FM (Chapra)</strong>, <strong>Vividh Bharati Patna</strong>, <strong>Akashvani Patna</strong>, and popular Bihar FM channels.
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="https://onlineradiofm.in/stations/mayur" target="_blank" rel="noopener nofollow" class="btn btn-warning text-dark rounded-pill px-4 py-2 fw-bold shadow-sm">
                    <i class="bi bi-play-circle-fill me-1"></i> Listen Radio Mayur Live
                </a>
            </div>
        </div>
    </div>
</section>

<div class="container py-4 py-lg-5">
    <!-- Live Audio Player Bar -->
    <div class="card border-0 shadow rounded-4 p-3 p-md-4 mb-4 player-bar">
        <div class="row align-items-center g-3">
            <div class="col-md-5">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
                        <i class="bi bi-broadcast-pin fs-4"></i>
                    </div>
                    <div class="overflow-hidden">
                        <div class="small text-warning fw-bold text-uppercase">Live Stream Player</div>
                        <div class="fw-bold text-white text-truncate" id="nowPlayingTitle">Select a Live Stream Below (e.g. Vividh Bharati)</div>
                        <div class="small text-white-50" id="nowPlayingStatus">Ready to play</div>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <audio id="liveRadioAudio" controls class="w-100" preload="none"></audio>
            </div>
        </div>
    </div>

    <!-- #1 Featured Station: Radio Mayur 90.8 FM -->
    <div class="card border-2 border-warning shadow-sm rounded-4 overflow-hidden bg-white mb-5">
        <div class="card-header bg-warning bg-opacity-10 border-bottom border-warning-subtle py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-danger text-white rounded-pill px-3 py-1 fw-bold">#1 Saran Local Radio</span>
                <span class="badge bg-dark text-white font-monospace px-2.5 py-1">90.8 MHz FM</span>
            </div>
            <span class="small fw-semibold text-muted"><i class="bi bi-geo-alt-fill text-danger me-1"></i>Chapra, Saran District, Bihar</span>
        </div>
        <div class="card-body p-4">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <h2 class="h4 fw-bold font-heading text-dark mb-2">
                        <i class="bi bi-mic-fill text-warning me-2"></i>Radio Mayur 90.8 FM – Chapra (Saran)
                    </h2>
                    <p class="text-secondary small mb-3">
                        Saran District's pioneering community FM radio station broadcasting local news, Bhojpuri culture, education, health awareness, youth shows, and community voices from Chapra.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="https://onlineradiofm.in/stations/mayur" target="_blank" rel="noopener nofollow" class="btn btn-primary rounded-pill px-3.5 py-2 fw-bold btn-sm">
                            <i class="bi bi-play-fill me-1"></i> Listen Online (OnlineRadioFM)
                        </a>
                        <a href="https://play.google.com/store/apps/details?id=com.sandhyatech.radiomayur&hl=en_IN" target="_blank" rel="noopener nofollow" class="btn btn-success rounded-pill px-3.5 py-2 fw-bold btn-sm">
                            <i class="bi bi-google-play me-1"></i> Android App (Play Store)
                        </a>
                        <a href="https://www.youtube.com/c/RadioMayur908FMChapraBihar" target="_blank" rel="noopener nofollow" class="btn btn-danger rounded-pill px-3.5 py-2 fw-bold btn-sm">
                            <i class="bi bi-youtube me-1"></i> YouTube Channel
                        </a>
                        <a href="https://www.facebook.com/radiomayur/" target="_blank" rel="noopener nofollow" class="btn btn-outline-primary rounded-pill px-3.5 py-2 fw-bold btn-sm">
                            <i class="bi bi-facebook me-1"></i> Facebook
                        </a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="p-3 bg-light rounded-4 border small">
                        <div class="fw-bold text-dark mb-2"><i class="bi bi-info-circle-fill text-primary me-1"></i> Quick Station Details</div>
                        <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Frequency</span><strong class="text-dark">90.8 FM</strong></div>
                        <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Location</span><strong class="text-dark">Chapra, Saran</strong></div>
                        <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Language</span><strong class="text-dark">Hindi &amp; Bhojpuri</strong></div>
                        <div class="d-flex justify-content-between pt-1"><span class="text-muted">Category</span><strong class="text-dark">Community Radio</strong></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- #2 Vividh Bharati Patna & Bihar Radio Stations -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
            <h2 class="h4 fw-bold font-heading text-dark mb-0">Vividh Bharati Patna &amp; Bihar Radio Channels</h2>
            <p class="text-muted small mb-0">Click <strong>Play Live</strong> to stream directly in the player or open the official web stream.</p>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <?php foreach ($biharStations as $idx => $st): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card border shadow-2xs rounded-4 p-4 bg-white h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                            <span class="badge bg-primary-subtle text-primary rounded-pill px-2.5 py-1 small fw-semibold"><?php echo htmlspecialchars($st['badge']); ?></span>
                            <span class="badge bg-light text-dark border font-monospace small"><?php echo htmlspecialchars($st['freq']); ?></span>
                        </div>
                        <h3 class="h6 fw-bold font-heading text-dark mb-1"><?php echo htmlspecialchars($st['name']); ?></h3>
                        <div class="small text-muted mb-2"><i class="bi bi-geo-alt me-1 text-danger"></i><?php echo htmlspecialchars($st['city']); ?></div>
                        <p class="small text-secondary mb-3"><?php echo htmlspecialchars($st['desc']); ?></p>
                    </div>
                    <div class="d-flex flex-wrap gap-2 pt-2 border-top">
                        <?php if (!empty($st['stream_url'])): ?>
                            <button type="button"
                                    class="btn btn-primary btn-sm rounded-pill px-3 fw-bold play-stream-btn"
                                    data-title="<?php echo htmlspecialchars($st['name']); ?>"
                                    data-stream="<?php echo htmlspecialchars($st['stream_url']); ?>">
                                <i class="bi bi-play-fill me-1"></i> Play Live
                            </button>
                        <?php endif; ?>
                        <?php if (!empty($st['web_url'])): ?>
                            <a href="<?php echo htmlspecialchars($st['web_url']); ?>" target="_blank" rel="noopener nofollow" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">
                                Listen Web <i class="bi bi-box-arrow-up-right ms-1"></i>
                            </a>
                        <?php endif; ?>
                        <?php if (!empty($st['official_url'])): ?>
                            <a href="<?php echo htmlspecialchars($st['official_url']); ?>" target="_blank" rel="noopener nofollow" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold">
                                Official <i class="bi bi-box-arrow-up-right ms-1"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/hls.js@1.5.17/dist/hls.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const audio = document.getElementById('liveRadioAudio');
    const titleEl = document.getElementById('nowPlayingTitle');
    const statusEl = document.getElementById('nowPlayingStatus');
    let hls = null;

    document.querySelectorAll('.play-stream-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const title = this.getAttribute('data-title');
            const src = this.getAttribute('data-stream');
            if (!src || !audio) return;

            titleEl.textContent = title;
            statusEl.textContent = 'Connecting to live stream...';

            if (hls) {
                hls.destroy();
                hls = null;
            }

            if (window.Hls && Hls.isSupported() && src.endsWith('.m3u8')) {
                hls = new Hls();
                hls.loadSource(src);
                hls.attachMedia(audio);
                hls.on(Hls.Events.MANIFEST_PARSED, function() {
                    audio.play().then(() => {
                        statusEl.textContent = 'Playing Live';
                    }).catch(() => {
                        statusEl.textContent = 'Press Play in player above (or use Listen Web)';
                    });
                });
                hls.on(Hls.Events.ERROR, function() {
                    statusEl.textContent = 'Stream unavailable in browser – click "Listen Web" button.';
                });
            } else {
                audio.src = src;
                audio.play().then(() => {
                    statusEl.textContent = 'Playing Live';
                }).catch(() => {
                    statusEl.textContent = 'Stream unavailable in browser – click "Listen Web" button.';
                });
            }

            audio.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
