<?php
require_once __DIR__ . '/../includes/functions.php';

$page_title = "लाइव रेडियो – रेडियो मयूर 90.8 FM छपरा, विविध भारती पटना व बिहार FM | सारण इंडेक्स";
$meta_description = "सारण के रेडियो मयूर 90.8 FM (छपरा), विविध भारती पटना, आकाशवाणी पटना और बिहार के स्थानीय लाइव रेडियो चैनल सुनें।";
$meta_keywords = "रेडियो मयूर 90.8 FM छपरा, विविध भारती पटना लाइव, आकाशवाणी पटना, बिहार लाइव रेडियो";
$canonical_url = BASE_URL . "hindi/radio";

$biharStations = [
    [
        'name' => 'विविध भारती पटना (आकाशवाणी)',
        'freq' => '102.5 FM / National VBS',
        'city' => 'पटना, बिहार',
        'badge' => 'लाइव स्ट्रीम',
        'desc' => 'सदाबहार हिंदी फिल्म संगीत, सांस्कृतिक कार्यक्रम एवं प्रसार भारती के लोकप्रिय प्रसारण।',
        'stream_url' => 'https://air.pc.cdn.bitgravity.com/air/live/pbaudio001/playlist.m3u8',
        'web_url' => 'https://onlineradiofm.in/bihar/patna/vividh-bharati',
        'official_url' => 'https://prasarbharati.gov.in/',
    ],
    [
        'name' => 'आकाशवाणी पटना (AIR Patna)',
        'freq' => '621 kHz MW / 102.5 FM',
        'city' => 'पटना, बिहार',
        'badge' => 'लाइव स्ट्रीम',
        'desc' => 'बिहार के क्षेत्रीय समाचार, भोजपुरी-मगही-मैथिली लोक कार्यक्रम और कृषि दर्शन।',
        'stream_url' => 'https://air.pc.cdn.bitgravity.com/air/live/pbaudio087/playlist.m3u8',
        'web_url' => 'https://onlineradiofm.in/bihar/patna/air-patna',
        'official_url' => 'https://akashvani.gov.in/',
    ],
    [
        'name' => 'रेडियो मिर्ची 98.3 FM पटना',
        'freq' => '98.3 MHz FM',
        'city' => 'पटना / सारण क्षेत्र',
        'badge' => 'FM रेडियो',
        'desc' => 'सुपरहिट बॉलीवुड गाने, आरजे शो और बिहार युवा मनोरंजन।',
        'stream_url' => '',
        'web_url' => 'https://onlineradiofm.in/bihar/patna/mirchi',
        'official_url' => 'https://mirchi.in/',
    ],
    [
        'name' => 'रेड FM 93.5 पटना',
        'freq' => '93.5 MHz FM',
        'city' => 'पटना, बिहार',
        'badge' => 'FM रेडियो',
        'desc' => 'बजाते रहो! बॉलीवुड और भोजपुरी अंदाज़ में मनोरंजन।',
        'stream_url' => '',
        'web_url' => 'https://onlineradiofm.in/bihar/patna/red-fm',
        'official_url' => 'https://www.redfmindia.in/',
    ],
    [
        'name' => 'बिग FM 92.7 पटना',
        'freq' => '92.7 MHz FM',
        'city' => 'पटना, बिहार',
        'badge' => 'FM रेडियो',
        'desc' => 'पुराने व नए हिंदी संगीत और बिहार के क्षेत्रीय शो।',
        'stream_url' => '',
        'web_url' => 'https://onlineradiofm.in/bihar/patna/big-fm',
        'official_url' => '',
    ],
    [
        'name' => 'आकाशवाणी मुजफ्फरपुर / दरभंगा',
        'freq' => 'क्षेत्रीय AIR',
        'city' => 'उत्तर बिहार',
        'badge' => 'AIR बिहार',
        'desc' => 'उत्तर बिहार के क्षेत्रीय समाचार और लोक सांस्कृतिक प्रसारण।',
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
                        <i class="bi bi-broadcast me-1"></i> सारण एवं बिहार लाइव रेडियो
                    </span>
                    <a href="../radio" class="badge bg-white bg-opacity-10 text-white text-decoration-none px-3 py-1 rounded-pill small border border-white border-opacity-25">
                        <i class="bi bi-translate me-1"></i> View in English
                    </a>
                </div>
                <h1 class="fw-bolder font-heading text-white display-6 mb-2">
                    रेडियो मयूर 90.8 FM एवं बिहार लाइव रेडियो
                </h1>
                <p class="text-white-50 mb-0" style="max-width: 720px;">
                    सारण का अपना <strong>रेडियो मयूर 90.8 FM (छपरा)</strong>, <strong>विविध भारती पटना</strong>, <strong>आकाशवाणी पटना</strong> और बिहार के प्रमुख लाइव FM चैनल सुनें।
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="https://onlineradiofm.in/stations/mayur" target="_blank" rel="noopener nofollow" class="btn btn-warning text-dark rounded-pill px-4 py-2 fw-bold shadow-sm">
                    <i class="bi bi-play-circle-fill me-1"></i> रेडियो मयूर लाइव सुनें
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
                        <div class="small text-warning fw-bold text-uppercase">लाइव रेडियो प्लेयर</div>
                        <div class="fw-bold text-white text-truncate" id="nowPlayingTitle">नीचे से लाइव चैनल चुनें (जैसे विविध भारती)</div>
                        <div class="small text-white-50" id="nowPlayingStatus">सुनने के लिए तैयार</div>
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
                <span class="badge bg-danger text-white rounded-pill px-3 py-1 fw-bold">#1 सारण का पहला रेडियो स्टेशन</span>
                <span class="badge bg-dark text-white font-monospace px-2.5 py-1">90.8 MHz FM</span>
            </div>
            <span class="small fw-semibold text-muted"><i class="bi bi-geo-alt-fill text-danger me-1"></i>छपरा, सारण जिला, बिहार</span>
        </div>
        <div class="card-body p-4">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <h2 class="h4 fw-bold font-heading text-dark mb-2">
                        <i class="bi bi-mic-fill text-warning me-2"></i>रेडियो मयूर 90.8 FM – छपरा (सारण)
                    </h2>
                    <p class="text-secondary small mb-3">
                        छपरा से प्रसारित सारण जिले का लोकप्रिय सामुदायिक FM रेडियो स्टेशन — स्थानीय समाचार, भोजपुरी संस्कृति, शिक्षा, स्वास्थ्य जागरूकता और जन-भागीदारी कार्यक्रम।
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="https://onlineradiofm.in/stations/mayur" target="_blank" rel="noopener nofollow" class="btn btn-primary rounded-pill px-3.5 py-2 fw-bold btn-sm">
                            <i class="bi bi-play-fill me-1"></i> ऑनलाइन सुनें (OnlineRadioFM)
                        </a>
                        <a href="https://play.google.com/store/apps/details?id=com.sandhyatech.radiomayur&hl=en_IN" target="_blank" rel="noopener nofollow" class="btn btn-success rounded-pill px-3.5 py-2 fw-bold btn-sm">
                            <i class="bi bi-google-play me-1"></i> एंड्रॉइड ऐप (Play Store)
                        </a>
                        <a href="https://www.youtube.com/c/RadioMayur908FMChapraBihar" target="_blank" rel="noopener nofollow" class="btn btn-danger rounded-pill px-3.5 py-2 fw-bold btn-sm">
                            <i class="bi bi-youtube me-1"></i> यूट्यूब चैनल
                        </a>
                        <a href="https://www.facebook.com/radiomayur/" target="_blank" rel="noopener nofollow" class="btn btn-outline-primary rounded-pill px-3.5 py-2 fw-bold btn-sm">
                            <i class="bi bi-facebook me-1"></i> फेसबुक पेज
                        </a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="p-3 bg-light rounded-4 border small">
                        <div class="fw-bold text-dark mb-2"><i class="bi bi-info-circle-fill text-primary me-1"></i> स्टेशन विवरण</div>
                        <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">फ़्रीक्वेंसी</span><strong class="text-dark">90.8 FM</strong></div>
                        <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">स्थान</span><strong class="text-dark">छपरा, सारण</strong></div>
                        <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">भाषा</span><strong class="text-dark">हिंदी व भोजपुरी</strong></div>
                        <div class="d-flex justify-content-between pt-1"><span class="text-muted">श्रेणी</span><strong class="text-dark">सामुदायिक रेडियो</strong></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- #2 Vividh Bharati Patna & Bihar Radio Stations -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
            <h2 class="h4 fw-bold font-heading text-dark mb-0">विविध भारती पटना व बिहार के अन्य रेडियो चैनल</h2>
            <p class="text-muted small mb-0">सीधे प्लेयर में सुनने के लिए <strong>लाइव चलाएं</strong> पर क्लिक करें या वेब लिंक खोलें।</p>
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
                                <i class="bi bi-play-fill me-1"></i> लाइव चलाएं
                            </button>
                        <?php endif; ?>
                        <?php if (!empty($st['web_url'])): ?>
                            <a href="<?php echo htmlspecialchars($st['web_url']); ?>" target="_blank" rel="noopener nofollow" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">
                                वेब पर सुनें <i class="bi bi-box-arrow-up-right ms-1"></i>
                            </a>
                        <?php endif; ?>
                        <?php if (!empty($st['official_url'])): ?>
                            <a href="<?php echo htmlspecialchars($st['official_url']); ?>" target="_blank" rel="noopener nofollow" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold">
                                आधिकारिक <i class="bi bi-box-arrow-up-right ms-1"></i>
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
            statusEl.textContent = 'लाइव स्ट्रीम से जुड़ रहा है...';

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
                        statusEl.textContent = 'लाइव चल रहा है';
                    }).catch(() => {
                        statusEl.textContent = 'ऊपर प्लेयर में Play दबाएं (या वेब पर सुनें)';
                    });
                });
                hls.on(Hls.Events.ERROR, function() {
                    statusEl.textContent = 'ब्राउज़र में स्ट्रीम उपलब्ध नहीं — "वेब पर सुनें" दबाएं।';
                });
            } else {
                audio.src = src;
                audio.play().then(() => {
                    statusEl.textContent = 'लाइव चल रहा है';
                }).catch(() => {
                    statusEl.textContent = 'ब्राउज़र में स्ट्रीम उपलब्ध नहीं — "वेब पर सुनें" दबाएं।';
                });
            }

            audio.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
