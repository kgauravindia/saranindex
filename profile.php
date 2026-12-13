<?php
require_once __DIR__ . '/includes/functions.php';

$slug = isset($_GET['slug']) ? sanitizeInput($_GET['slug']) : 'sadar-hospital-chapra';
$listing = getListingBySlug($slug);

if (!$listing) {
    // Check if $slug matches a Category (e.g. /classifieds, /doctors-healthcare)
    $categories = getCategories();
    if (!empty($categories)) {
        foreach ($categories as $cat) {
            if (strcasecmp($cat['slug'], $slug) === 0) {
                $_GET['slug'] = $cat['slug'];
                require __DIR__ . '/category.php';
                exit;
            }
        }
    }

    // Check if $slug matches a Subcategory (e.g. /pharmacies, /marriage-hall)
    $subcat = getSubcategoryBySlug($slug);
    if ($subcat && !empty($subcat['category_slug'])) {
        $_GET['slug'] = $subcat['category_slug'];
        $_GET['sub'] = $subcat['slug'];
        require __DIR__ . '/category.php';
        exit;
    }

    // Show 404 Page if invalid slug / non-existent URL
    require __DIR__ . '/404.php';
    exit;
}

$review_success = false;
$review_updated = false;
$review_error = '';
$claim_success = false;
$claim_error = '';
$existing_user_review = null;

if (isUserLoggedIn()) {
    $loggedInUser = getLoggedInUser();
    $existing_user_review = hasUserReviewedListing($loggedInUser['id'], $listing['id'], $loggedInUser['mobile'], $loggedInUser['full_name']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add_review') {
        if (!isUserLoggedIn()) {
            $review_error = "Only registered and logged-in users can write a review. Please log in first.";
        } elseif (($loggedInUser['mobile_status'] ?? 'UNVERIFIED') !== 'VERIFIED') {
            $review_error = "Your mobile number is unverified. Please verify your mobile number via OTP before submitting a review.";
        } elseif ($existing_user_review) {
            $review_error = "You have already submitted a review for this listing. You can edit your existing review below.";
        } else {
            $reviewer_name = !empty($loggedInUser['full_name']) ? $loggedInUser['full_name'] : (isset($_POST['reviewer_name']) ? sanitizeInput($_POST['reviewer_name']) : 'User');
            $rating = isset($_POST['rating']) ? intval($_POST['rating']) : 5;
            $comment = isset($_POST['comment']) ? sanitizeInput($_POST['comment']) : '';

            if (!empty($comment)) {
                addReview($listing['id'], $reviewer_name, $rating, $comment, $loggedInUser['id'] ?? null, $loggedInUser['mobile'] ?? null);
                $review_success = true;
                $existing_user_review = hasUserReviewedListing($loggedInUser['id'], $listing['id'], $loggedInUser['mobile'], $loggedInUser['full_name']);
            } else {
                $review_error = "Please enter your review experience or comment.";
            }
        }
    } elseif ($_POST['action'] === 'update_review') {
        if (!isUserLoggedIn()) {
            $review_error = "Only registered and logged-in users can update reviews.";
        } elseif (($loggedInUser['mobile_status'] ?? 'UNVERIFIED') !== 'VERIFIED') {
            $review_error = "Your mobile number is unverified. Please verify your mobile number via OTP before updating your review.";
        } elseif (!$existing_user_review) {
            $review_error = "No existing review found to update.";
        } else {
            $rating = isset($_POST['rating']) ? intval($_POST['rating']) : 5;
            $comment = isset($_POST['comment']) ? sanitizeInput($_POST['comment']) : '';

            if (!empty($comment)) {
                updateReview($existing_user_review['id'], $rating, $comment);
                $review_updated = true;
                $existing_user_review = hasUserReviewedListing($loggedInUser['id'], $listing['id'], $loggedInUser['mobile'], $loggedInUser['full_name']);
            } else {
                $review_error = "Please enter your updated review comment.";
            }
        }
    } elseif ($_POST['action'] === 'claim_business') {
        $c_name = sanitizeInput($_POST['claimant_name'] ?? '');
        $c_mobile = sanitizeInput($_POST['claimant_mobile'] ?? '');
        $c_role = sanitizeInput($_POST['role_title'] ?? 'Owner / Manager');
        $c_proof = sanitizeInput($_POST['verification_proof'] ?? '');

        if (empty($c_name) || empty($c_mobile)) {
            $claim_error = "Please fill in your Name and Mobile Number to submit a business claim.";
        } else {
            $c_uid = isUserLoggedIn() ? getLoggedInUser()['id'] : null;
            if (submitBusinessClaim($listing['id'], $c_uid, $c_name, $c_mobile, $c_role, $c_proof)) {
                $claim_success = true;
            } else {
                $claim_error = "Failed to submit business claim. Please try again.";
            }
        }
    }
}

// Increment listing view count
incrementViewCount($listing['id']);
// Re-fetch to get updated view_count
$listing['view_count'] = ($listing['view_count'] ?? 0) + 1;

$user_claim = hasUserClaimedListing($listing['id'], isUserLoggedIn() ? getLoggedInUser()['id'] : null, isUserLoggedIn() ? getLoggedInUser()['mobile'] : null);

$reviews = getReviewsByListingId($listing['id']);

$page_title = $listing['title'] . " – Saran Index Directory";
$meta_description = "Contact details, phone number, address, services, and map for " . $listing['title'] . " in " . ($listing['block_name'] ?? 'Saran') . ", Saran District.";

$displayPhotos = getListingPhotos($listing);
$allPhotos = getAllListingPhotos($listing);
$currentPlan = strtoupper($listing['plan_type'] ?? 'FREE');
$planInfo = getPlanDetails($currentPlan);

$rawBase = defined('BASE_URL') ? BASE_URL : 'https://saranindex.com/';
$baseUrl = preg_replace('~/\./~', '/', rtrim($rawBase, '/') . '/');
$canonical_url = $baseUrl . rawurlencode($listing['slug']);
$og_type = 'place';
if (!empty($displayPhotos)) {
    $meta_image = $baseUrl . $displayPhotos[0];
}

require_once __DIR__ . '/includes/header.php';
?>

<!-- Schema.org JSON-LD Structured Data for Local SEO & BreadcrumbList -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "LocalBusiness",
      "name": <?php echo json_encode($listing['title']); ?>,
      "description": <?php echo json_encode($meta_description); ?>,
      "url": <?php echo json_encode($canonical_url); ?>,
      <?php if (!empty($displayPhotos)): ?>
      "image": <?php echo json_encode(array_values(array_map(function($p) use ($baseUrl) { return $baseUrl . $p; }, $displayPhotos))); ?>,
      <?php endif; ?>
      <?php if (isMobileNumberVisibleToVisitor($listing) && !empty($listing['mobile'])): ?>
      "telephone": <?php echo json_encode('+91' . preg_replace('/[^0-9]/', '', $listing['mobile'])); ?>,
      <?php endif; ?>
      "address": {
        "@type": "PostalAddress",
        "streetAddress": <?php echo json_encode($listing['address'] ?: $listing['block_name']); ?>,
        "addressLocality": <?php echo json_encode($listing['block_name'] ?: 'Chapra'); ?>,
        "addressRegion": "Bihar",
        "postalCode": <?php echo json_encode($listing['pincode'] ?: '841301'); ?>,
        "addressCountry": "IN"
      }
    },
    {
      "@type": "BreadcrumbList",
      "itemListElement": [
        {
          "@type": "ListItem",
          "position": 1,
          "name": "Home",
          "item": "https://saranindex.com/"
        },
        <?php if (!empty($listing['category_name'])): ?>
        {
          "@type": "ListItem",
          "position": 2,
          "name": <?php echo json_encode($listing['category_name']); ?>,
          "item": <?php echo json_encode(getSiteCanonicalUrl('category/' . ($listing['category_slug'] ?? ''))); ?>
        },
        {
          "@type": "ListItem",
          "position": 3,
          "name": <?php echo json_encode($listing['title']); ?>,
          "item": <?php echo json_encode($canonical_url); ?>
        }
        <?php else: ?>
        {
          "@type": "ListItem",
          "position": 2,
          "name": <?php echo json_encode($listing['title']); ?>,
          "item": <?php echo json_encode($canonical_url); ?>
        }
        <?php endif; ?>
      ]
    }
  ]
}
</script>

<!-- Profile Hero Header -->
<div class="text-white py-5 position-relative" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 55%, #2563eb 100%);">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0 align-items-center">
                <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>" class="text-white-50 text-decoration-none"><i class="bi bi-house-door-fill me-1"></i>Home</a></li>
                <?php if (!empty($listing['category_name'])): ?>
                    <li class="breadcrumb-item"><a href="<?php echo getCategoryUrl($listing['category_slug'] ?? ''); ?>" class="text-white-50 text-decoration-none"><?php echo sanitizeInput($listing['category_name']); ?></a></li>
                <?php endif; ?>
                <li class="breadcrumb-item text-warning active text-truncate" aria-current="page" style="max-width: 280px;"><?php echo sanitizeInput($listing['title']); ?></li>
            </ol>
        </nav>

        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                    <span class="badge bg-primary px-3 py-1.5 rounded-pill fw-semibold"><?php echo sanitizeInput($listing['category_name']); ?></span>
                    <?php if (isset($listing['plan_type']) && $listing['plan_type'] === 'PLATINUM'): ?>
                        <span class="vip-platinum-badge"><i class="bi bi-crown-fill me-1"></i> VIP Platinum</span>
                    <?php elseif (isset($listing['plan_type']) && $listing['plan_type'] === 'GOLD'): ?>
                        <span class="gold-business-badge"><i class="bi bi-patch-check-fill me-1"></i> Gold Business</span>
                    <?php elseif ($listing['is_verified'] === 'YES'): ?>
                        <span class="verified-badge"><i class="bi bi-patch-check-fill"></i> Verified Listing</span>
                    <?php endif; ?>
                </div>


                <h1 class="fw-bolder font-heading text-white display-5 mb-2">
                    <?php echo sanitizeInput($listing['title']); ?>
                </h1>
                <?php if (!empty($listing['hindi_title'])): ?>
                    <h4 class="text-white-50 fw-normal mb-3"><?php echo sanitizeInput($listing['hindi_title']); ?></h4>
                <?php endif; ?>

                <div class="d-flex align-items-center gap-3 text-white-50 flex-wrap">
                    <div><i class="bi bi-geo-alt text-warning me-1"></i><?php echo sanitizeInput($listing['block_name']); ?>, Saran District</div>
                    <div><i class="bi bi-star-fill text-warning me-1"></i><?php echo number_format($listing['star_rating'], 1); ?> Rating</div>
                    <div><i class="bi bi-eye-fill text-info me-1"></i><?php echo number_format($listing['view_count']); ?> Views</div>
                </div>
            </div>

            <div class="col-lg-4 text-lg-end">
                <div class="d-flex flex-column gap-2 justify-content-lg-end">
                    <?php if (isMobileNumberVisibleToVisitor($listing)): ?>
                        <a href="tel:<?php echo sanitizeInput($listing['mobile']); ?>" class="btn btn-primary btn-lg rounded-pill fw-bold shadow">
                            <i class="bi bi-telephone-fill me-2"></i>Call <?php echo sanitizeInput($listing['mobile']); ?>
                        </a>
                        <?php if (!empty($listing['whatsapp'])): ?>
                            <a href="https://wa.me/91<?php echo sanitizeInput($listing['whatsapp']); ?>" target="_blank" class="btn btn-success btn-lg rounded-pill fw-bold shadow-sm">
                                <i class="bi bi-whatsapp me-2"></i>WhatsApp Direct Message
                            </a>
                        <?php endif; ?>
                    <?php else: ?>
                        <a href="login.php?redirect=<?php echo urlencode(getListingUrl($listing['slug'])); ?>" class="btn btn-primary btn-lg rounded-pill fw-bold shadow" title="Log in to view full mobile number">
                            <i class="bi bi-lock-fill me-2"></i>Call <?php echo sanitizeInput(maskPhoneNumber($listing['mobile'])); ?>
                        </a>
                        <small class="text-white-50 small mt-1">
                            <i class="bi bi-info-circle me-1"></i>Mobile number is masked for guests. <a href="login.php" class="text-warning fw-bold text-decoration-underline">Log in</a> to view full number.
                        </small>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">
        <!-- Main Details Column -->
        <div class="col-lg-8">

            <?php 
            $isOwnerOrAdmin = (isUserLoggedIn() && (!empty($currentUser['id']) && $currentUser['id'] == ($listing['user_id'] ?? 0))) || isAdminLoggedIn();
            ?>

            <?php if (!empty($displayPhotos)): ?>
                <!-- Business Photo Showcase & Gallery (Gold & Platinum Plans) -->
                <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden bg-white">
                    <div class="position-relative">
                        <!-- Main Featured Photo -->
                        <div class="ratio ratio-16x9 bg-dark text-center overflow-hidden">
                            <img src="<?php echo BASE_URL . sanitizeInput($displayPhotos[0]); ?>" 
                                 id="mainFeaturedPhoto"
                                 alt="<?php echo sanitizeInput($listing['title']); ?>" 
                                 class="object-fit-cover w-100 h-100 transition-all cursor-pointer" 
                                 onclick="openListingPhotoModal(this.src, '<?php echo addslashes(sanitizeInput($listing['title'])); ?>')"
                                 onerror="this.src='<?php echo BASE_URL; ?>assets/img/logo.png';">
                        </div>

                        <!-- Top Floating Badges -->
                        <div class="position-absolute top-0 start-0 m-3 d-flex gap-2 align-items-center flex-wrap">
                            <?php if ($currentPlan === 'PLATINUM'): ?>
                                <span class="badge bg-warning text-dark fw-bold px-3 py-1.5 rounded-pill shadow-sm">
                                    <i class="bi bi-crown-fill me-1"></i>VIP Showcase Gallery
                                </span>
                            <?php elseif ($currentPlan === 'GOLD'): ?>
                                <span class="badge bg-primary text-white fw-bold px-3 py-1.5 rounded-pill shadow-sm">
                                    <i class="bi bi-patch-check-fill me-1"></i>Verified Business Photo
                                </span>
                            <?php endif; ?>
                            <span class="badge bg-dark bg-opacity-75 text-white fw-medium px-2.5 py-1.5 rounded-pill">
                                <i class="bi bi-camera-fill me-1"></i><?php echo count($displayPhotos); ?> Photo<?php echo count($displayPhotos) > 1 ? 's' : ''; ?>
                            </span>
                        </div>

                        <!-- Fullscreen Zoom Button -->
                        <button type="button" 
                                class="btn btn-dark bg-opacity-75 text-white btn-sm rounded-circle position-absolute bottom-0 end-0 m-3 shadow"
                                style="width: 38px; height: 38px;"
                                onclick="openListingPhotoModal(document.getElementById('mainFeaturedPhoto').src, '<?php echo addslashes(sanitizeInput($listing['title'])); ?>')"
                                title="View Fullscreen">
                            <i class="bi bi-arrows-fullscreen"></i>
                        </button>
                    </div>

                    <!-- Gallery Thumbnails Strip (if multiple photos) -->
                    <?php if (count($displayPhotos) > 1): ?>
                        <div class="p-3 bg-light border-top">
                            <div class="d-flex gap-2 overflow-auto pb-1" style="scrollbar-width: thin;">
                                <?php foreach ($displayPhotos as $pIdx => $photoPath): ?>
                                    <div class="flex-shrink-0 cursor-pointer" onclick="setMainPhoto('<?php echo BASE_URL . sanitizeInput($photoPath); ?>', this)">
                                        <img src="<?php echo BASE_URL . sanitizeInput($photoPath); ?>" 
                                             class="rounded-3 border border-2 <?php echo $pIdx === 0 ? 'border-primary' : 'border-white'; ?> shadow-xs object-fit-cover gallery-thumb" 
                                             style="width: 85px; height: 60px;" 
                                             alt="Gallery Photo #<?php echo $pIdx + 1; ?>">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php elseif (!empty($allPhotos) && $isOwnerOrAdmin && !$planInfo['photos_allowed']): ?>
                <!-- Notice for Listing Owner / Admin on FREE Plan -->
                <div class="card border border-warning-subtle bg-warning-subtle rounded-4 mb-4 p-3.5 shadow-xs">
                    <div class="d-flex align-items-start gap-3">
                        <div class="bg-warning text-dark rounded-circle p-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px;">
                            <i class="bi bi-lock-fill fs-5"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="fw-bold text-dark mb-1">
                                Photos Uploaded — Activate with Gold Business or VIP Platinum
                            </h6>
                            <p class="text-dark-emphasis small mb-2">
                                You have <strong><?php echo count($allPhotos); ?> photo(s)</strong> stored for this listing. Under the <strong>Basic Free Plan</strong>, photos are kept in your account records but are hidden from public visitors. Upgrade your plan to activate and showcase your photos across Saran!
                            </p>
                            <a href="<?php echo BASE_URL; ?>pay.php?listing_id=<?php echo $listing['id']; ?>&plan=GOLD" class="btn btn-warning btn-sm text-dark fw-bold rounded-pill px-3 shadow-xs">
                                <i class="bi bi-rocket-takeoff-fill me-1"></i>Upgrade to Gold Business (₹499)
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- About Section -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h4 class="fw-bold font-heading text-dark mb-3">Overview & Description</h4>
                    <p class="text-secondary" style="line-height: 1.8; font-size: 1.05rem;">
                        <?php echo nl2br(sanitizeInput($listing['description'])); ?>
                    </p>

                    <?php if (!empty($listing['services']) || !empty($listing['products'])): ?>
                        <div class="d-none d-md-block">
                            <h5 class="fw-bold font-heading text-dark mt-4 mb-3">
                                <i class="bi bi-box-seam-fill text-primary me-2"></i>Products, Services & Key Features
                            </h5>
                            <div class="d-flex flex-wrap gap-2">
                                <?php 
                                if (!empty($listing['products'])):
                                    $productsList = preg_split('/[,|]/', $listing['products']);
                                    foreach ($productsList as $prod): 
                                        if (empty(trim($prod))) continue;
                                ?>
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill font-body fw-medium text-wrap" style="font-size: 0.9rem; max-width: 100%; white-space: normal; text-align: left;">
                                        <i class="bi bi-box-seam me-1"></i><?php echo sanitizeInput(trim($prod)); ?>
                                    </span>
                                <?php 
                                    endforeach; 
                                endif; 
                                ?>

                                <?php 
                                if (!empty($listing['services'])):
                                    $servicesList = preg_split('/[,|]/', $listing['services']);
                                    foreach ($servicesList as $srv): 
                                        if (empty(trim($srv))) continue;
                                ?>
                                    <span class="badge bg-light text-dark border px-3 py-2 rounded-pill font-body fw-medium text-wrap" style="font-size: 0.9rem; max-width: 100%; white-space: normal; text-align: left;">
                                        <i class="bi bi-check-circle-fill text-success me-1"></i><?php echo sanitizeInput(trim($srv)); ?>
                                    </span>
                                <?php 
                                    endforeach; 
                                endif; 
                                ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($listing['gst_no']) || !empty($listing['udyam_no']) || !empty($listing['cin_no']) || !empty($listing['local_reg_no'])): ?>
                        <div class="card border-0 bg-light rounded-4 p-4 mt-4 border border-secondary-subtle">
                            <h5 class="fw-bold font-heading text-dark mb-3">
                                <i class="bi bi-shield-check text-success me-2"></i>Business Registration & Legal Details
                            </h5>
                            <div class="row g-3">
                                <?php if (!empty($listing['gst_no'])): ?>
                                    <div class="col-sm-6">
                                        <div class="small text-muted mb-1">GSTIN / GST Number</div>
                                        <div class="fw-bold text-dark font-monospace"><i class="bi bi-patch-check-fill text-success me-1"></i><?php echo sanitizeInput($listing['gst_no']); ?></div>
                                    </div>
                                <?php endif; ?>
                                <?php if (!empty($listing['udyam_no'])): ?>
                                    <div class="col-sm-6">
                                        <div class="small text-muted mb-1">Udyam / Udyog Aadhaar</div>
                                        <div class="fw-bold text-dark font-monospace"><i class="bi bi-patch-check-fill text-success me-1"></i><?php echo sanitizeInput($listing['udyam_no']); ?></div>
                                    </div>
                                <?php endif; ?>
                                <?php if (!empty($listing['cin_no'])): ?>
                                    <div class="col-sm-6">
                                        <div class="small text-muted mb-1">CIN / Corp. Registration</div>
                                        <div class="fw-bold text-dark font-monospace"><i class="bi bi-building-check text-primary me-1"></i><?php echo sanitizeInput($listing['cin_no']); ?></div>
                                    </div>
                                <?php endif; ?>
                                <?php if (!empty($listing['local_reg_no'])): ?>
                                    <div class="col-sm-6">
                                        <div class="small text-muted mb-1">Local License / Trade Reg.</div>
                                        <div class="fw-bold text-dark"><i class="bi bi-award-fill text-warning me-1"></i><?php echo sanitizeInput($listing['local_reg_no']); ?></div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Customer Reviews Section -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h4 class="fw-bold font-heading text-dark mb-0">Ratings & Reviews</h4>
                        <span class="badge bg-warning text-dark fw-bold px-3 py-1 rounded-pill">
                            <i class="bi bi-star-fill me-1"></i><?php echo number_format($listing['star_rating'], 1); ?> / 5.0
                        </span>
                    </div>

                    <?php if ($review_success): ?>
                        <div class="alert alert-success rounded-3 p-3 small mb-4">
                            <i class="bi bi-check-circle-fill me-1"></i>Thank you for submitting your review!
                        </div>
                    <?php endif; ?>

                    <?php if ($review_updated): ?>
                        <div class="alert alert-success rounded-3 p-3 small mb-4">
                            <i class="bi bi-check-circle-fill me-1"></i>Your customer review has been updated successfully!
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($review_error)): ?>
                        <div class="alert alert-danger rounded-3 p-3 small mb-4">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i><?php echo sanitizeInput($review_error); ?>
                        </div>
                    <?php endif; ?>

                    <!-- Add or Edit Review Form (Registered Users Only) -->
                    <?php if (isUserLoggedIn()): 
                        $current_user = getLoggedInUser();
                        $is_editing = !empty($existing_user_review);
                    ?>
                        <?php if (($current_user['mobile_status'] ?? 'UNVERIFIED') !== 'VERIFIED'): ?>
                            <div class="card border-0 bg-warning-subtle text-dark p-4 rounded-4 text-center border border-warning-subtle mb-4">
                                <i class="bi bi-shield-exclamation fs-2 text-warning mb-2"></i>
                                <h6 class="fw-bold mb-1 text-dark">Mobile Number Verification Required</h6>
                                <p class="small text-muted mb-3">Your registered mobile number (<strong><?php echo sanitizeInput($current_user['mobile']); ?></strong>) is not verified yet. Please verify your mobile number via OTP to post reviews on Saran Index.</p>
                                <a href="verify-mobile.php" class="btn btn-warning text-dark btn-sm fw-bold px-4 rounded-pill d-inline-flex align-items-center justify-content-center gap-1 mx-auto">
                                    <i class="bi bi-patch-check-fill me-1"></i> Verify Mobile Number Now
                                </a>
                            </div>
                        <?php else: ?>
                            <form action="<?php echo getListingUrl($listing['slug']); ?>" method="POST" class="bg-light p-4 rounded-4 border mb-4">
                                <input type="hidden" name="action" value="<?php echo $is_editing ? 'update_review' : 'add_review'; ?>">
                                <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                                    <h6 class="fw-bold text-dark mb-0">
                                        <i class="bi <?php echo $is_editing ? 'bi-pencil-square text-info' : 'bi-plus-circle text-primary'; ?> me-1"></i>
                                        <?php echo $is_editing ? 'Edit Your Submitted Review' : 'Write a Customer Review'; ?>
                                    </h6>
                                    <span class="badge <?php echo $is_editing ? 'bg-info-subtle text-info border-info-subtle' : 'bg-success-subtle text-success border-success-subtle'; ?> border rounded-pill px-2.5 py-1 small">
                                        <i class="bi <?php echo $is_editing ? 'bi-pencil-fill' : 'bi-shield-check'; ?> me-1"></i>
                                        <?php echo $is_editing ? 'Previously Reviewed' : 'Logged in as ' . sanitizeInput($current_user['full_name']); ?>
                                    </span>
                                </div>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold text-dark">Your Registered Name</label>
                                        <input type="text" name="reviewer_name" class="form-control bg-white" value="<?php echo sanitizeInput($current_user['full_name']); ?>" readonly required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold text-dark">Star Rating</label>
                                        <select name="rating" class="form-select bg-white">
                                            <?php 
                                            $currRating = $is_editing ? intval($existing_user_review['rating']) : 5;
                                            ?>
                                            <option value="5" <?php echo $currRating === 5 ? 'selected' : ''; ?>>⭐⭐⭐⭐⭐ 5 Stars - Excellent</option>
                                            <option value="4" <?php echo $currRating === 4 ? 'selected' : ''; ?>>⭐⭐⭐⭐ 4 Stars - Very Good</option>
                                            <option value="3" <?php echo $currRating === 3 ? 'selected' : ''; ?>>⭐⭐⭐ 3 Stars - Good</option>
                                            <option value="2" <?php echo $currRating === 2 ? 'selected' : ''; ?>>⭐⭐ 2 Stars - Average</option>
                                            <option value="1" <?php echo $currRating === 1 ? 'selected' : ''; ?>>⭐ 1 Star - Poor</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label small fw-semibold text-dark">Your Experience / Review Comment</label>
                                        <textarea name="comment" class="form-control bg-white" rows="3" required placeholder="Share your detailed feedback, service quality, pricing experience, or recommendations..."><?php echo $is_editing ? sanitizeInput($existing_user_review['comment']) : ''; ?></textarea>
                                    </div>
                                    <div class="col-12 text-end">
                                        <button type="submit" class="btn <?php echo $is_editing ? 'btn-info text-white' : 'btn-primary'; ?> rounded-pill btn-sm fw-bold px-4 py-2">
                                            <i class="bi <?php echo $is_editing ? 'bi-arrow-repeat' : 'bi-send-fill'; ?> me-1"></i>
                                            <?php echo $is_editing ? 'Update My Review' : 'Submit Customer Review'; ?>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        <?php endif; ?>
                    <?php else: ?>
                        <!-- Guest Login Prompt -->
                        <div class="card border-0 bg-primary-subtle text-dark p-4 rounded-4 text-center border-dashed mb-4">
                            <i class="bi bi-lock-fill fs-2 text-primary mb-2"></i>
                            <h6 class="fw-bold mb-1 text-dark">Only Registered Users Can Leave Reviews</h6>
                            <p class="small text-muted mb-3">Please log in to your Saran Index account to post a star rating and customer review for this business.</p>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="login.php?redirect=<?php echo urlencode('listing/' . $listing['slug']); ?>" class="btn btn-primary btn-sm fw-bold px-4 rounded-pill">
                                    <i class="bi bi-box-arrow-in-right me-1"></i> Log In to Review
                                </a>
                                <a href="register.php" class="btn btn-outline-primary btn-sm fw-bold px-4 rounded-pill">
                                    <i class="bi bi-person-plus me-1"></i> Register Account
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Render Customer Reviews -->
                    <?php if (!empty($reviews)): ?>
                        <div class="mt-4 pt-3 border-top">
                            <h6 class="fw-bold text-dark mb-3">Recent Customer Reviews</h6>
                            <div class="d-flex flex-column gap-3">
                                <?php foreach ($reviews as $rev): ?>
                                    <div class="p-3 bg-white border rounded-3">
                                        <div class="d-flex align-items-center justify-content-between mb-1">
                                            <strong class="text-dark small"><?php echo sanitizeInput($rev['reviewer_name']); ?></strong>
                                            <span class="text-warning small"><?php echo renderStarRating($rev['rating']); ?></span>
                                        </div>
                                        <p class="text-secondary small mb-1"><?php echo sanitizeInput($rev['comment']); ?></p>
                                        <div class="text-muted" style="font-size: 0.75rem;"><?php echo date('d M Y', strtotime($rev['created_at'])); ?></div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Sidebar Info Column -->
        <div class="col-lg-4">

            <!-- Listed By User / Professional Profile Card -->
            <?php if (!empty($listing['owner_name']) || !empty($listing['user_id'])): 
                $ownerHandle = !empty($listing['owner_handle']) ? $listing['owner_handle'] : '';
                $ownerProfileUrl = !empty($listing['owner_handle']) ? '@' . ltrim($listing['owner_handle'], '@') : 'user_profile.php?id=' . $listing['user_id'];
            ?>
                <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white overflow-hidden border">
                    <div class="card-body p-3.5 d-flex align-items-center gap-3">
                        <a href="<?php echo $ownerProfileUrl; ?>" class="text-decoration-none flex-shrink-0">
                            <?php if (!empty($listing['owner_image']) && file_exists(__DIR__ . '/' . $listing['owner_image'])): ?>
                                <img src="<?php echo sanitizeInput($listing['owner_image']); ?>" 
                                     alt="<?php echo sanitizeInput($listing['owner_name']); ?>" 
                                     class="rounded-circle img-thumbnail shadow-xs" 
                                     style="width: 55px; height: 55px; object-fit: cover;">
                            <?php else: ?>
                                <div class="rounded-circle text-white d-flex align-items-center justify-content-center fw-bold shadow-xs border" 
                                     style="width: 55px; height: 55px; font-size: 1.25rem; background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);">
                                    <?php echo strtoupper(substr(trim($listing['owner_name'] ?: 'U'), 0, 1)); ?>
                                </div>
                            <?php endif; ?>
                        </a>
                        <div class="flex-grow-1 min-w-0">
                            <small class="text-muted d-block fw-semibold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">Listed By</small>
                            <a href="<?php echo $ownerProfileUrl; ?>" class="text-decoration-none text-dark fw-bold fs-6 text-truncate d-block">
                                <?php echo sanitizeInput($listing['owner_name']); ?>
                                <i class="bi bi-patch-check-fill text-primary ms-1" title="Verified Member"></i>
                            </a>
                            <small class="text-secondary fw-medium" style="font-size: 0.8rem;">
                                <?php echo sanitizeInput($listing['owner_designation'] ?: 'Verified Directory Member'); ?>
                            </small>
                        </div>
                        <a href="<?php echo $ownerProfileUrl; ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-bold flex-shrink-0">
                            <i class="bi bi-person-lines-fill me-1"></i>Profile
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <?php 
            $dataSource = null;
            if (!empty($listing['source'])) {
                $dataSource = getSourceByName($listing['source']);
            }
            if (!$dataSource && !empty($listing['source_id'])) {
                $dataSource = getSourceById($listing['source_id']);
            }
            if ($dataSource || !empty($listing['source'])):
            ?>
                <!-- Official Data Source & Verification Card -->
                <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white p-4 border-start border-4 border-primary" style="background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge <?php echo !empty($dataSource['badge_color_class']) ? $dataSource['badge_color_class'] : 'bg-primary-subtle text-primary'; ?> fw-semibold px-2.5 py-1 rounded-pill small">
                                <i class="bi <?php echo !empty($dataSource['badge_icon']) ? $dataSource['badge_icon'] : 'bi-patch-check-fill'; ?> me-1"></i>
                                <?php echo sanitizeInput($dataSource['badge_text'] ?? 'Verified Data Source'); ?>
                            </span>
                        </div>
                        <span class="badge bg-secondary-subtle text-secondary small px-2 py-1 rounded-pill">
                            <?php echo sanitizeInput($dataSource['authority_badge'] ?? 'Government Data'); ?>
                        </span>
                    </div>

                    <h6 class="fw-bold text-dark font-heading mb-1">
                        <?php echo sanitizeInput($dataSource['title'] ?? $listing['source']); ?>
                    </h6>
                    <?php if (!empty($dataSource['subtitle'])): ?>
                        <p class="text-muted small mb-3">
                            <?php echo sanitizeInput($dataSource['subtitle']); ?>
                        </p>
                    <?php endif; ?>

                    <div class="d-flex align-items-center justify-content-between pt-2 border-top">
                        <?php if (!empty($dataSource['url']) && stripos($dataSource['url'], 'statedrugs.gov.in') === false): ?>
                            <a href="<?php echo sanitizeInput($dataSource['url']); ?>" target="_blank" rel="noopener" class="text-primary fw-semibold small text-decoration-none hover-underline">
                                <i class="bi bi-box-arrow-up-right me-1"></i><?php echo sanitizeInput($dataSource['domain'] ?? $dataSource['url']); ?>
                            </a>
                        <?php else: ?>
                            <span class="text-secondary fw-semibold small">
                                <i class="bi bi-database-check text-primary me-1"></i><?php echo sanitizeInput($dataSource['domain'] ?? $listing['source']); ?>
                            </span>
                        <?php endif; ?>
                        <a href="sources" class="text-muted small text-decoration-none hover-primary">
                            View All Sources <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Claim Business Widget -->
            <?php if (!isListingClaimed($listing['id'])): ?>
                <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white p-4 border border-warning-subtle" style="background: linear-gradient(135deg, #fffdf5 0%, #ffffff 100%); border-left: 4px solid #ffc107 !important;">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="badge bg-warning text-dark rounded-circle p-2.5 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                            <i class="bi bi-patch-question-fill fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-0">Is this your business or organization?</h6>
                            <small class="text-muted">Claim ownership to update details & manage reviews.</small>
                        </div>
                    </div>

                    <?php if ($user_claim && $user_claim['status'] === 'PENDING'): ?>
                        <div class="alert alert-warning rounded-3 p-3 small mb-0 border border-warning-subtle">
                            <i class="bi bi-clock-history me-1"></i><strong>Claim Pending Review:</strong> Your ownership claim was submitted on <?php echo date('d M Y', strtotime($user_claim['created_at'])); ?>. Our admin team will verify and contact you shortly.
                        </div>
                    <?php elseif ($user_claim && $user_claim['status'] === 'APPROVED'): ?>
                        <div class="alert alert-success rounded-3 p-3 small mb-0 border border-success-subtle">
                            <i class="bi bi-patch-check-fill me-1"></i><strong>Claim Approved:</strong> You are the verified owner of this listing.
                        </div>
                    <?php elseif ($claim_success): ?>
                        <div class="alert alert-success rounded-3 p-3 small mb-0">
                            <i class="bi bi-check-circle-fill me-1"></i>Your business claim has been submitted successfully! Our admin team will verify and contact you shortly.
                        </div>
                    <?php else: ?>
                        <?php if (!empty($claim_error)): ?>
                            <div class="alert alert-danger rounded-3 p-3 small mb-2">
                                <i class="bi bi-exclamation-triangle-fill me-1"></i><?php echo sanitizeInput($claim_error); ?>
                            </div>
                        <?php endif; ?>
                        <button class="btn btn-warning text-dark fw-bold rounded-pill w-100 py-2.5 shadow-xs d-flex align-items-center justify-content-center gap-2" data-bs-toggle="modal" data-bs-target="#claimBusinessModal">
                            <i class="bi bi-shield-check fs-6"></i>
                            <span>Claim This Business</span>
                        </button>
                    <?php endif; ?>
                </div>
            <?php elseif ($user_claim && $user_claim['status'] === 'PENDING'): ?>
                <div class="alert alert-warning rounded-4 p-3 small mb-4 border border-warning-subtle shadow-sm bg-white">
                    <i class="bi bi-clock-history me-1 text-warning"></i><strong>Claim Pending Review:</strong> Your ownership claim submitted on <?php echo date('d M Y', strtotime($user_claim['created_at'])); ?> is under admin verification.
                </div>
            <?php endif; ?>

            <!-- Claim Business Modal -->
            <div class="modal fade" id="claimBusinessModal" tabindex="-1" aria-labelledby="claimBusinessModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content rounded-4 border-0 shadow">
                        <div class="modal-header border-bottom bg-warning-subtle">
                            <h5 class="modal-title fw-bold text-dark" id="claimBusinessModalLabel">
                                <i class="bi bi-shield-lock-fill text-warning me-2"></i>Claim Listing: <?php echo sanitizeInput($listing['title']); ?>
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="<?php echo getListingUrl($listing['slug']); ?>" method="POST">
                            <input type="hidden" name="action" value="claim_business">
                            <div class="modal-body p-4">
                                <p class="small text-muted mb-3">Are you the authorized owner, manager, or representative of <strong><?php echo sanitizeInput($listing['title']); ?></strong>? Submit your details to claim ownership of this listing.</p>
                                
                                <?php 
                                $claimUser = isUserLoggedIn() ? getLoggedInUser() : null;
                                ?>
                                
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-dark">Your Name <span class="text-danger">*</span></label>
                                    <input type="text" name="claimant_name" class="form-control" value="<?php echo sanitizeInput($claimUser['full_name'] ?? ''); ?>" required placeholder="e.g. Ramesh Kumar">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-dark">Contact Mobile Number <span class="text-danger">*</span></label>
                                    <input type="tel" name="claimant_mobile" class="form-control" value="<?php echo sanitizeInput($claimUser['mobile'] ?? ''); ?>" required placeholder="10-digit mobile number" maxlength="10">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-dark">Your Relationship / Role</label>
                                    <select name="role_title" class="form-select">
                                        <option value="Owner / Proprietor">Owner / Proprietor</option>
                                        <option value="General Manager">General Manager</option>
                                        <option value="Authorized Representative">Authorized Representative</option>
                                        <option value="Employee">Employee</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-dark">Verification Proof / Note <span class="text-muted fw-normal">(Optional)</span></label>
                                    <textarea name="verification_proof" class="form-control" rows="3" placeholder="Provide GSTIN, Trade License No, Visiting Card details, or short explanation..."></textarea>
                                </div>
                            </div>
                            <div class="modal-footer border-top bg-light">
                                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-warning text-dark fw-bold rounded-pill px-4">
                                    <i class="bi bi-send-fill me-1"></i>Submit Business Claim
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold font-heading text-dark mb-3">Contact Details</h5>
                    
                    <ul class="list-unstyled mb-0">
                        <li class="d-flex mb-3">
                            <i class="bi bi-geo-alt-fill text-primary fs-5 me-3"></i>
                            <div>
                                <strong class="d-block text-dark small">Address</strong>
                                <span class="text-muted small d-block"><?php echo sanitizeInput($listing['address']); ?>, PIN: <?php echo sanitizeInput($listing['pincode']); ?></span>
                                <?php
                                $rawMapLink = !empty($listing['map_link']) ? html_entity_decode(trim($listing['map_link']), ENT_QUOTES, 'UTF-8') : '';
                                $mapQuery = '';
                                if (!empty($rawMapLink)) {
                                    if (preg_match('/[?&]query=([^&]+)/', $rawMapLink, $qm)) {
                                        $mapQuery = urldecode($qm[1]);
                                    } elseif (preg_match('/!3d(-?\d+\.\d+)!4d(-?\d+\.\d+)/', $rawMapLink, $cm)) {
                                        $mapQuery = $cm[1] . ',' . $cm[2];
                                    } elseif (preg_match('/@(-?\d+\.\d+),(-?\d+\.\d+)/', $rawMapLink, $am)) {
                                        $mapQuery = $am[1] . ',' . $am[2];
                                    }
                                }
                                if (empty($mapQuery) && !empty($listing['address'])) {
                                    $mapQuery = trim($listing['title'] . ', ' . $listing['address']);
                                }
                                $openMapUrl = !empty($rawMapLink) ? $rawMapLink : ('https://www.google.com/maps/search/?api=1&query=' . urlencode($mapQuery));
                                ?>
                                <?php if (!empty($mapQuery)): ?>
                                    <div class="mt-2 rounded-3 overflow-hidden border">
                                        <iframe
                                            src="https://maps.google.com/maps?q=<?php echo urlencode($mapQuery); ?>&z=15&output=embed"
                                            width="100%"
                                            height="180"
                                            style="border:0; display:block;"
                                            allowfullscreen=""
                                            loading="lazy"
                                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                                    </div>
                                    <a href="<?php echo htmlspecialchars($openMapUrl, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener nofollow" class="btn btn-outline-primary btn-sm rounded-pill mt-2 px-3 fw-semibold" style="font-size: 0.78rem;">
                                        <i class="bi bi-map-fill me-1"></i> Open in Google Maps <i class="bi bi-box-arrow-up-right ms-1" style="font-size:0.7rem;"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </li>

                        <li class="d-flex mb-3">
                            <i class="bi bi-telephone-fill text-primary fs-5 me-3"></i>
                            <div>
                                <strong class="d-block text-dark small">Phone Number</strong>
                                <?php if (isMobileNumberVisibleToVisitor($listing)): ?>
                                    <a href="tel:<?php echo sanitizeInput($listing['mobile']); ?>" class="text-primary fw-bold text-decoration-none small"><?php echo sanitizeInput($listing['mobile']); ?></a>
                                <?php else: ?>
                                    <span class="text-muted small fw-bold"><i class="bi bi-lock-fill me-1 text-warning"></i><?php echo sanitizeInput(maskPhoneNumber($listing['mobile'])); ?></span>
                                    <?php if (!isUserLoggedIn()): ?>
                                        <div class="mt-1"><a href="login.php?redirect=<?php echo urlencode(getListingUrl($listing['slug'])); ?>" class="text-primary small text-decoration-underline">Log in to view</a></div>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </li>

                        <?php if (!empty($listing['email'])): ?>
                            <li class="d-flex mb-3">
                                <i class="bi bi-envelope-fill text-primary fs-5 me-3"></i>
                                <div>
                                    <strong class="d-block text-dark small">Email Address</strong>
                                    <?php if (isEmailVisibleToVisitor($listing)): ?>
                                        <a href="mailto:<?php echo sanitizeInput($listing['email']); ?>" class="text-muted text-decoration-none small"><?php echo sanitizeInput($listing['email']); ?></a>
                                    <?php else: ?>
                                        <span class="text-muted small fw-bold"><i class="bi bi-lock-fill me-1 text-warning"></i><?php echo sanitizeInput(maskEmailAddress($listing['email'])); ?></span>
                                        <?php if (!isUserLoggedIn()): ?>
                                            <div class="mt-1"><a href="login.php?redirect=<?php echo urlencode(getListingUrl($listing['slug'])); ?>" class="text-primary small text-decoration-underline">Log in to view</a></div>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </li>
                        <?php endif; ?>

                        <?php if (!empty($listing['website']) && stripos($listing['website'], 'statedrugs.gov.in') === false): 
                            $webUrl = trim($listing['website']);
                            if (!preg_match('#^https?://#i', $webUrl)) {
                                $webUrl = 'https://' . $webUrl;
                            }
                        ?>
                            <li class="d-flex mb-3">
                                <i class="bi bi-globe text-primary fs-5 me-3"></i>
                                <div>
                                    <strong class="d-block text-dark small">Website</strong>
                                    <a href="<?php echo htmlspecialchars($webUrl, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener nofollow" class="text-primary text-decoration-none small">Visit Website <i class="bi bi-box-arrow-up-right ms-1"></i></a>
                                </div>
                            </li>
                        <?php endif; ?>

                        <li class="d-flex">
                            <i class="bi bi-clock-fill text-primary fs-5 me-3"></i>
                            <div>
                                <strong class="d-block text-dark small">Operating Hours</strong>
                                <span class="text-muted small"><?php echo sanitizeInput($listing['business_hours'] ?? '9:00 AM - 8:00 PM'); ?></span>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Public URL & Share Card -->
            <?php 
            $publicListingUrl = rtrim(BASE_URL, '/') . '/listing/' . htmlspecialchars($listing['slug']);
            $shareText = urlencode($listing['title'] . " - Verified on Saran Index: " . $publicListingUrl);
            ?>
            <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h5 class="fw-bold font-heading text-dark mb-0">
                        <i class="bi bi-share-fill text-primary me-2"></i>Share & Public URL
                    </h5>
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-2.5 py-1 small">Official Link</span>
                </div>

                <p class="text-muted small mb-2">Share this directory profile with customers, on social media, or WhatsApp:</p>

                <!-- URL Display & Copy Field -->
                <div class="input-group mb-3">
                    <input type="text" class="form-control form-control-sm bg-light text-secondary font-monospace" id="publicListingUrlInput" value="<?php echo $publicListingUrl; ?>" readonly style="font-size: 0.8rem;">
                    <button class="btn btn-sm btn-primary fw-semibold px-3" type="button" id="copyPublicUrlBtn" data-url="<?php echo $publicListingUrl; ?>">
                        <i class="bi bi-clipboard me-1" id="copyIcon"></i> <span id="copyBtnText">Copy</span>
                    </button>
                </div>

                <!-- Quick Share Buttons -->
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <a href="https://api.whatsapp.com/send?text=<?php echo $shareText; ?>" target="_blank" class="btn btn-sm btn-success rounded-pill px-3 py-1.5 fw-semibold d-inline-flex align-items-center gap-1.5 shadow-xs" title="Share on WhatsApp">
                        <i class="bi bi-whatsapp"></i> WhatsApp
                    </a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode($publicListingUrl); ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1.5 fw-semibold d-inline-flex align-items-center gap-1.5" title="Share on Facebook">
                        <i class="bi bi-facebook"></i> Facebook
                    </a>
                    <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode($publicListingUrl); ?>&text=<?php echo urlencode('Check out ' . $listing['title'] . ' on Saran Index!'); ?>" target="_blank" class="btn btn-sm btn-outline-dark rounded-pill px-3 py-1.5 fw-semibold d-inline-flex align-items-center gap-1.5" title="Share on X">
                        <i class="bi bi-twitter-x"></i> X
                    </a>
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-1.5 fw-semibold d-inline-flex align-items-center gap-1.5 d-none" id="nativeShareBtn" data-title="<?php echo htmlspecialchars($listing['title']); ?>" data-url="<?php echo $publicListingUrl; ?>" title="More Sharing Options">
                        <i class="bi bi-share"></i> More
                    </button>
                </div>
            </div>

            <?php if (!isListingClaimed($listing['id'])): ?>
                <!-- Share & Claim Box -->
                <div class="card border-0 shadow-sm rounded-4 bg-light text-center p-3">
                    <div class="small text-muted mb-2">Is this your business or organization?</div>
                    <a href="add-contact.php" class="btn btn-outline-primary rounded-pill btn-sm fw-bold">Claim Listing & Update Info</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const copyBtn = document.getElementById('copyPublicUrlBtn');
    const copyIcon = document.getElementById('copyIcon');
    const copyBtnText = document.getElementById('copyBtnText');
    const urlInput = document.getElementById('publicListingUrlInput');
    const nativeShareBtn = document.getElementById('nativeShareBtn');

    if (copyBtn && urlInput) {
        copyBtn.addEventListener('click', function() {
            const url = this.getAttribute('data-url');
            navigator.clipboard.writeText(url).then(function() {
                copyIcon.className = 'bi bi-clipboard-check text-white';
                copyBtnText.textContent = 'Copied!';
                copyBtn.classList.remove('btn-primary');
                copyBtn.classList.add('btn-success');
                setTimeout(function() {
                    copyIcon.className = 'bi bi-clipboard me-1';
                    copyBtnText.textContent = 'Copy';
                    copyBtn.classList.remove('btn-success');
                    copyBtn.classList.add('btn-primary');
                }, 2000);
            }).catch(function() {
                urlInput.select();
                document.execCommand('copy');
                copyBtnText.textContent = 'Copied!';
                setTimeout(function() {
                    copyBtnText.textContent = 'Copy';
                }, 2000);
            });
        });
    }

    if (navigator.share && nativeShareBtn) {
        nativeShareBtn.classList.remove('d-none');
        nativeShareBtn.addEventListener('click', function() {
            navigator.share({
                title: this.getAttribute('data-title'),
                text: 'Check out ' + this.getAttribute('data-title') + ' on Saran Index Directory',
                url: this.getAttribute('data-url')
            }).catch(function(e) {
                console.log('Share dismissed', e);
            });
        });
    }
});

function setMainPhoto(src, thumbEl) {
    const mainImg = document.getElementById('mainFeaturedPhoto');
    if (mainImg) {
        mainImg.src = src;
    }
    document.querySelectorAll('.gallery-thumb').forEach(el => {
        el.classList.remove('border-primary');
        el.classList.add('border-white');
    });
    const imgInside = thumbEl.querySelector('img');
    if (imgInside) {
        imgInside.classList.remove('border-white');
        imgInside.classList.add('border-primary');
    }
}

function openListingPhotoModal(src, title) {
    const modalImg = document.getElementById('listingModalImg');
    const modalTitle = document.getElementById('listingModalTitle');
    if (modalImg) modalImg.src = src;
    if (modalTitle) modalTitle.textContent = title;
    const modalEl = document.getElementById('listingPhotoModal');
    if (modalEl && typeof bootstrap !== 'undefined') {
        const bsModal = bootstrap.Modal.getOrCreateInstance(modalEl);
        bsModal.show();
    }
}
</script>

<!-- Listing Photo Lightbox Modal -->
<div class="modal fade" id="listingPhotoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark border-0 rounded-4 overflow-hidden shadow-lg">
            <div class="modal-header border-0 bg-dark text-white py-2 px-3">
                <h6 class="modal-title fw-bold text-truncate" id="listingModalTitle"><?php echo sanitizeInput($listing['title']); ?></h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 text-center bg-black">
                <img src="" id="listingModalImg" class="img-fluid object-fit-contain w-100" style="max-height: 80vh;" alt="Listing Photo">
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
