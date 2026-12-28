<?php
$social_fb = defined('SOCIAL_FACEBOOK') ? SOCIAL_FACEBOOK : 'https://facebook.com/saranindex';
$social_insta = defined('SOCIAL_INSTAGRAM') ? SOCIAL_INSTAGRAM : 'https://instagram.com/saranindex';
$social_twitter = defined('SOCIAL_TWITTER') ? SOCIAL_TWITTER : 'https://x.com/saranindex';
$social_threads = defined('SOCIAL_THREADS') ? SOCIAL_THREADS : 'https://threads.net/@saranindex';
$social_yt = defined('SOCIAL_YOUTUBE') ? SOCIAL_YOUTUBE : 'https://youtube.com/@saranindex';
$social_tele = defined('SOCIAL_TELEGRAM') ? SOCIAL_TELEGRAM : 'https://t.me/saranindex';
$social_wa = defined('SOCIAL_WHATSAPP') ? SOCIAL_WHATSAPP : 'https://whatsapp.com/channel/0029VbDJKIS4CrfaodCTmw1c';
?>
<!-- OfferPlant 9th Anniversary Footer Banner & Redesigned Footer -->
<footer class="anniversary-badge text-white mt-5">
    <div class="container relative-z">
        <!-- Pre-Footer CTA Banner -->
        <div class="footer-cta-card mb-5">
            <div class="row g-4 align-items-center">
                <div class="col-lg-7">
                    <div class="d-flex align-items-center flex-wrap gap-2 mb-3">
                        <span class="badge bg-warning text-dark fw-bold px-3 py-2 fs-6 rounded-pill shadow-sm"><i class="bi bi-award-fill me-1"></i> 9th Anniversary</span>
                        <span class="text-white-50 font-heading fw-semibold small">26 July 2017 – 26 July 2026</span>
                        <span class="badge bg-info-subtle text-info border border-info rounded-pill px-3 py-1.5 ms-auto ms-sm-0 small">100% Free Public Directory</span>
                    </div>
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <img src="assets/logo.png" alt="Saran Index Logo" width="48" height="48" loading="lazy" decoding="async" class="bg-white p-1 rounded-3 shadow-sm flex-shrink-0" style="object-fit: contain;">
                        <h3 class="fw-bold mb-0 font-heading text-white fs-4">Saran Index – Connecting Saran Digitally</h3>
                    </div>
                    <p class="text-white-50 mb-0" style="max-width: 600px; font-size: 0.95rem; line-height: 1.6;">
                        Launched on the 9th Incorporation Day of <strong>OfferPlant Technologies Private Limited</strong>. Dedicated to digitally connecting every block, panchayat, village, business, hospital, advocate, and citizen of Saran District, Bihar.
                    </p>
                </div>
                <div class="col-lg-5 text-lg-end">
                    <div class="d-inline-flex flex-wrap gap-2 justify-content-lg-end">
                        <a href="add-contact" class="btn btn-warning rounded-pill px-4 py-2.5 fw-bold text-dark shadow d-inline-flex align-items-center gap-2">
                            <i class="bi bi-rocket-takeoff-fill fs-5"></i>List Business Free
                        </a>
                        <a href="emergency" class="btn btn-outline-light rounded-pill px-4 py-2.5 fw-semibold d-inline-flex align-items-center gap-2">
                            <i class="bi bi-telephone-outbound-fill text-warning"></i>Emergency 24x7
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main 5-Column Footer Grid -->
        <div class="row g-4 pt-2">
            <!-- Column 1: Brand & Social Hub -->
            <div class="col-lg-3 col-md-6">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <img src="assets/logo.png" alt="Saran Index" width="36" height="36" loading="lazy" decoding="async" class="bg-white p-1 rounded-2">
                    <h5 class="fw-bold text-white font-heading mb-0">Saran Index</h5>
                </div>
                <p class="text-white-50 small mb-3" style="line-height: 1.6;">
                    The ultimate trusted digital directory for Saran District (Bihar), bringing together citizens, businesses, doctors, advocates, schools & local administration under one portal.
                </p>
                <div class="small text-white-50 mb-4 p-2.5 rounded-3 bg-dark border border-secondary d-inline-flex align-items-center gap-2 w-100">
                    <i class="bi bi-building text-warning fs-5 flex-shrink-0"></i>
                    <div>
                        <span class="d-block text-white-50" style="font-size: 0.75rem;">AN INITIATIVE BY</span>
                        <strong class="text-white" style="font-size: 0.85rem;">OfferPlant Technologies Pvt. Ltd.</strong>
                    </div>
                </div>

                <div>
                    <h6 class="footer-heading">Follow Us <span class="badge bg-warning text-dark me-1" style="text-transform: none;">@saranindex</span></h6>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="<?php echo $social_fb; ?>" target="_blank" class="footer-social-btn social-btn-facebook" title="Facebook @saranindex" aria-label="Facebook">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="<?php echo $social_insta; ?>" target="_blank" class="footer-social-btn social-btn-instagram" title="Instagram @saranindex" aria-label="Instagram">
                            <i class="bi bi-instagram"></i>
                        </a>
                        <a href="<?php echo $social_twitter; ?>" target="_blank" class="footer-social-btn social-btn-x" title="X (Twitter) @saranindex" aria-label="X Twitter">
                            <i class="bi bi-twitter-x"></i>
                        </a>
                        <a href="<?php echo $social_threads; ?>" target="_blank" class="footer-social-btn social-btn-threads" title="Threads @saranindex" aria-label="Threads">
                            <i class="bi bi-threads"></i>
                        </a>
                        <a href="<?php echo $social_yt; ?>" target="_blank" class="footer-social-btn social-btn-youtube" title="YouTube @saranindex" aria-label="YouTube">
                            <i class="bi bi-youtube"></i>
                        </a>
                        <a href="<?php echo $social_tele; ?>" target="_blank" class="footer-social-btn social-btn-telegram" title="Telegram @saranindex" aria-label="Telegram">
                            <i class="bi bi-telegram"></i>
                        </a>
                        <a href="<?php echo $social_wa; ?>" target="_blank" class="footer-social-btn social-btn-whatsapp" title="WhatsApp Channel @saranindex" aria-label="WhatsApp">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Column 2: Key Verticals -->
            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="footer-heading">Key Verticals</h6>
                <div class="d-flex flex-column gap-2">
                    <a href="category/businesses-retail-stores" class="footer-link">
                        <i class="bi bi-shop text-warning me-1"></i> Businesses
                    </a>
                    <a href="category/advocates-legal" class="footer-link">
                        <i class="bi bi-briefcase-fill text-warning me-1"></i> Advocates
                    </a>
                    <a href="category/doctors-healthcare" class="footer-link">
                        <i class="bi bi-hospital-fill text-warning me-1"></i> Doctors
                    </a>
                    <a href="category/schools-education" class="footer-link">
                        <i class="bi bi-book-half text-warning me-1"></i> Education
                    </a>
                    <a href="category/government-offices" class="footer-link">
                        <i class="bi bi-building-gear text-warning me-1"></i> Govt Offices
                    </a>
                    <a href="category/hotels-restaurants" class="footer-link">
                        <i class="bi bi-cup-hot-fill text-warning me-1"></i> Hotels & Food
                    </a>
                    <a href="emergency" class="footer-link">
                        <i class="bi bi-telephone-fill text-warning me-1"></i> Helplines
                    </a>
                    <a href="whos-who" class="footer-link">
                        <i class="bi bi-people-fill text-warning me-1"></i> Who's Who (Officers)
                    </a>
                    <a href="electricity" class="footer-link">
                        <i class="bi bi-lightning-charge-fill text-warning me-1"></i> Electricity (NBPDCL)
                    </a>
                    <a href="sonpur-mela" class="footer-link">
                        <i class="bi bi-fire text-warning me-1"></i> Sonpur Mela
                    </a>
                    <a href="pricing" class="footer-link">
                        <i class="bi bi-star-fill text-warning me-1"></i> Verified Plans
                    </a>
                </div>
            </div>

            <!-- Column 3: Quick Links -->
            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="footer-heading">Quick Links</h6>
                <ul class="list-unstyled mb-0 d-flex flex-column gap-2">
                    <li><a href="./" class="footer-link"><i class="bi bi-chevron-right text-warning"></i> Home Page</a></li>
                    <li><a href="sonpur-mela" class="footer-link"><i class="bi bi-fire text-warning"></i> Sonpur Mela</a></li>
                    <li><a href="today" class="footer-link"><i class="bi bi-calendar2-day-fill text-warning"></i> Today in Saran</a></li>
                    <li><a href="search-names" class="footer-link"><i class="bi bi-chevron-right text-warning"></i> People Directory</a></li>
                    <li><a href="blocks" class="footer-link"><i class="bi bi-chevron-right text-warning"></i> All 20 Blocks</a></li>
                    <li><a href="pincode.php" class="footer-link"><i class="bi bi-mailbox2 text-warning"></i> PIN Codes</a></li>
                    <li><a href="ifsc.php" class="footer-link"><i class="bi bi-bank2 text-warning"></i> Bank IFSC Search</a></li>
                    <li><a href="categories" class="footer-link"><i class="bi bi-chevron-right text-warning"></i> All Categories</a></li>
                    <li><a href="business/" class="footer-link"><i class="bi bi-lightbulb-fill text-warning"></i> 90 Business Tips</a></li>
                    <li><a href="blog/" class="footer-link"><i class="bi bi-chevron-right text-warning"></i> Blog & Guides</a></li>
                    <li><a href="about" class="footer-link"><i class="bi bi-chevron-right text-warning"></i> About Saran Index</a></li>
                </ul>
            </div>

            <!-- Column 4: Legal & Policies -->
            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="footer-heading">Legal & Policies</h6>
                <ul class="list-unstyled mb-0 d-flex flex-column gap-2">
                    <li><a href="privacy-policy" class="footer-link"><i class="bi bi-shield-check text-warning"></i> Privacy Policy</a></li>
                    <li><a href="terms" class="footer-link"><i class="bi bi-file-earmark-text text-warning"></i> Terms & Conditions</a></li>
                    <li><a href="refund-policy" class="footer-link"><i class="bi bi-arrow-counterclockwise text-warning"></i> Refund Policy</a></li>
                    <li><a href="sources" class="footer-link"><i class="bi bi-database-check text-warning"></i> Data Sources</a></li>
                    <li><a href="in-media" class="footer-link"><i class="bi bi-newspaper text-warning"></i> In Media</a></li>
                    <li><a href="radio" class="footer-link"><i class="bi bi-broadcast text-warning"></i> Local Radio Channels</a></li>
                    <li><a href="#" class="footer-link" data-bs-toggle="modal" data-bs-target="#disclaimerModal"><i class="bi bi-exclamation-octagon text-warning"></i> Disclaimer</a></li>
                    <li><a href="contact" class="footer-link"><i class="bi bi-headset text-warning"></i> Contact & Help</a></li>
                    <li><a href="site-map" class="footer-link"><i class="bi bi-diagram-3-fill text-warning"></i> Site Map</a></li>
                    <li><a href="admin/login.php" class="footer-link"><i class="bi bi-shield-lock-fill text-warning"></i> Admin Portal</a></li>
                </ul>
            </div>

            <!-- Column 5: Contact & Support Box -->
            <div class="col-lg-3 col-md-6">
                <h6 class="footer-heading">Contact & District Support</h6>
                <div class="contact-info-card">
                    <div class="d-flex align-items-start gap-2.5 text-white-50 small mb-3">
                        <i class="bi bi-geo-alt-fill text-warning fs-5 flex-shrink-0 mt-0.5"></i>
                        <div>
                            <strong class="d-block text-white">Headquarters</strong>
                            <span>Chapra, Saran, Bihar, India - 841301</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2.5 text-white-50 small mb-3">
                        <i class="bi bi-envelope-check-fill text-warning fs-5 flex-shrink-0"></i>
                        <div>
                            <strong class="d-block text-white">Email Support</strong>
                            <a href="mailto:info@saranindex.com" class="text-white-50 text-decoration-none hover-white">info@saranindex.com</a>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2.5 text-white-50 small mb-3">
                        <i class="bi bi-clock-fill text-warning fs-5 flex-shrink-0"></i>
                        <div>
                            <strong class="d-block text-white">Support Hours</strong>
                            <span>Mon – Sat: 9:00 AM – 7:00 PM</span>
                        </div>
                    </div>
                    <a href="<?php echo $social_wa; ?>" target="_blank" class="btn btn-sm btn-success rounded-pill px-3 py-2 w-100 fw-bold shadow-sm d-inline-flex align-items-center justify-content-center gap-2 mt-1">
                        <i class="bi bi-whatsapp fs-6"></i> Official WhatsApp Channel
                    </a>
                    <div class="mt-3 text-center">
                        <span class="badge bg-warning-subtle text-warning border border-warning border-opacity-50 rounded-pill fw-semibold px-3 py-1.5" style="font-size: 0.78rem;">
                            <i class="bi bi-shield-check me-1"></i> Private Directory Portal
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Business by Block Tag Cloud Section -->
        <div class="row pt-4 mt-4 border-top border-secondary">
            <div class="col-12">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                    <h6 class="footer-heading mb-0">
                        <i class="bi bi-geo-alt-fill me-1"></i>Business Directories by Block (All 20 Saran Blocks)
                    </h6>
                    <a href="blocks" class="small text-warning text-decoration-none hover-white"><i class="bi bi-grid-fill me-1"></i>View Block Directory</a>
                </div>
                <div class="d-flex flex-wrap gap-1.5 text-white-50 small">
                    <?php 
                    if (!function_exists('getBlocks')) {
                        @include_once __DIR__ . '/functions.php';
                    }
                    $footer_blocks = function_exists('getBlocks') ? getBlocks() : [];
                    if (!empty($footer_blocks)):
                        foreach ($footer_blocks as $fblk):
                            $bName = preg_replace('/\s+Sadar$/i', '', $fblk['block_name'] ?? $fblk['name'] ?? '');
                    ?>
                        <a href="search.php?q=&category=&block=<?php echo urlencode($fblk['slug']); ?>" class="block-pill-chip">
                            <i class="bi bi-pin-map-fill text-warning"></i> Business in <?php echo sanitizeInput($bName); ?>
                        </a>
                    <?php 
                        endforeach;
                    else:
                        $default_blocks = [
                            'chapra-sadar' => 'Chapra', 'ekma' => 'Ekma', 'marhaura' => 'Marhaura',
                            'sonpur' => 'Sonepur', 'garkha' => 'Garkha', 'parsa' => 'Parsa',
                            'dighwara' => 'Dighwara', 'amanour' => 'Amanour', 'baniapur' => 'Baniapur',
                            'taraiya' => 'Taraiya', 'isuapur' => 'Isuapur', 'lahladpur' => 'Lahladpur',
                            'manjhi' => 'Manjhi', 'maker' => 'Maker', 'nagra' => 'Nagra',
                            'mashrakh' => 'Mashrakh', 'panapur' => 'Panapur', 'rivilganj' => 'Revelganj'
                        ];
                        foreach ($default_blocks as $bslug => $bname):
                    ?>
                        <a href="search.php?q=&category=&block=<?php echo $bslug; ?>" class="block-pill-chip">
                            <i class="bi bi-pin-map-fill text-warning"></i> Business in <?php echo $bname; ?>
                        </a>
                    <?php 
                        endforeach;
                    endif; 
                    ?>
                </div>
            </div>
        </div>

        <!-- District Heritage, Rivers & Canal Knowledge Guides -->
        <div class="row pt-3 mt-3 border-top border-secondary border-opacity-50">
            <div class="col-12">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2.5">
                    <h6 class="footer-heading mb-0 text-white-50" style="font-size: 0.82rem; letter-spacing: 0.04em;">
                        <i class="bi bi-compass-fill text-warning me-1"></i>Saran District Heritage, Geography & Canal Irrigation Guides
                    </h6>
                </div>
                <div class="d-flex flex-wrap gap-2 text-white-50 small">
                    <a href="history" class="block-pill-chip" title="History & Heritage of Saran District">
                        <i class="bi bi-hourglass-split text-warning"></i> History & Heritage of Saran
                    </a>
                    <a href="river" class="block-pill-chip" title="Rivers of Saran (Ganga, Sarayu, Gandak)">
                        <i class="bi bi-water text-info"></i> Rivers of Saran (Ganga, Sarayu, Gandak)
                    </a>
                    <a href="nahar" class="block-pill-chip" title="Canals & Irrigation Network (Gandak Project)">
                        <i class="bi bi-bezier2 text-success"></i> Canals & Irrigation (Gandak Project)
                    </a>
                </div>
            </div>
        </div>

        <!-- Bottom Copyright Bar -->
        <div class="d-flex flex-column flex-md-row align-items-center justify-content-between pt-4 mt-4 border-top border-secondary text-white-50 small gap-3">
            <p class="mb-0 text-center text-md-start">
                &copy; <?php echo date('Y'); ?> <strong>Saran Index</strong>. All Rights Reserved. Designed & Maintained by 
                <a href="http://offerplant.com" target="_blank" class="text-warning text-decoration-none fw-bold">OfferPlant Technologies Pvt. Ltd.</a>
            </p>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-dark border border-secondary text-white-50 rounded-pill px-3 py-1.5">
                    <i class="bi bi-heart-fill text-danger me-1"></i> Made for Saran District, Bihar
                </span>
            </div>
            <div class="d-flex gap-3">
                <a href="privacy-policy" class="text-white-50 text-decoration-none footer-link">Privacy Policy</a>
                <span>•</span>
                <a href="terms" class="text-white-50 text-decoration-none footer-link">Terms</a>
                <span>•</span>
                <a href="refund-policy" class="text-white-50 text-decoration-none footer-link">Refund Policy</a>
            </div>
        </div>
    </div>
</footer>

<!-- Floating Back to Top Button -->
<button id="backToTopBtn" title="Back to Top" aria-label="Back to Top">
    <i class="bi bi-arrow-up-short fs-3"></i>
</button>

<!-- Non-Government & Non-Political Disclaimer Modal -->
<div class="modal fade" id="disclaimerModal" tabindex="-1" aria-labelledby="disclaimerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-dark text-white border-0 py-3 px-4">
                <div class="d-flex align-items-center">
                    <div class="bg-warning text-dark rounded-circle me-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px;">
                        <i class="bi bi-shield-exclamation-fill fs-5"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold font-heading mb-0 text-white" id="disclaimerModalLabel">Notice & Disclaimer</h5>
                        <small class="text-white-50">Saran Index Digital Directory</small>
                    </div>
                </div>
            </div>
            <div class="modal-body p-4 text-dark" style="font-size: 0.95rem; line-height: 1.6;">
                <div class="alert bg-warning-subtle text-dark border-warning border-start border-4 rounded-3 mb-3 p-3">
                    <div class="d-flex align-items-start">
                        <i class="bi bi-exclamation-triangle-fill text-warning me-2 fs-5 flex-shrink-0 mt-1"></i>
                        <div>
                            <strong class="d-block text-dark">Non-Government & Non-Political Disclaimer</strong>
                            <span class="small text-secondary">Private initiative by OfferPlant Technologies Pvt. Ltd.</span>
                        </div>
                    </div>
                </div>
                <div class="p-3 bg-light rounded-3 border text-secondary small mb-3">
                    <i class="bi bi-shield-x text-danger me-1 fs-6"></i>
                    Please note: This website is <strong>NOT associated with, affiliated with, endorsed by, or representing any Government Department, Government Authority, or Political Organization</strong>.
                </div>

                <div class="p-3 bg-light rounded-3 border text-secondary small">
                    <i class="bi bi-robot text-primary me-1 fs-6"></i>
                    <strong>AI & Automated Content Disclaimer:</strong> Certain summaries, transliterations, translations, geographic categorizations, and data points on this directory are compiled with the assistance of <strong>Artificial Intelligence (AI) and automated algorithms</strong>. Users are advised to independently verify all contact numbers, services, and official credentials before making financial or legal commitments.
                </div>
            </div>
            <div class="modal-footer bg-light border-0 py-3 px-4">
                <button type="button" class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-sm w-100" id="acceptDisclaimerBtn" data-bs-dismiss="modal">
                    <i class="bi bi-check-circle-fill me-2"></i>I Understand & Continue
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Custom JS -->
<script src="assets/js/main.js"></script>
</body>
</html>

