<?php
require_once __DIR__ . '/includes/functions.php';

// Check if user is logged in
$currentUser = null;
if (function_exists('isUserLoggedIn') && isUserLoggedIn()) {
    $currentUser = getLoggedInUser();
}

$categories = getCategories();
$blocks = getBlocks();
$all_subcategories = getAllSubcategories();

$success_msg = false;
$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitizeInput($_POST['title'] ?? '');
    $hindi_title = sanitizeInput($_POST['hindi_title'] ?? '');
    $category_id = intval($_POST['category_id'] ?? 0);
    $subcategory_id = !empty($_POST['subcategory_id']) ? intval($_POST['subcategory_id']) : null;
    $block_id = !empty($_POST['block_id']) ? intval($_POST['block_id']) : null;
    $mauja_code = sanitizeInput($_POST['mauja_code'] ?? '');
    $contact_person = sanitizeInput($_POST['contact_person'] ?? '');
    $mobile = sanitizeInput($_POST['mobile'] ?? '');
    $whatsapp = sanitizeInput($_POST['whatsapp'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $address = sanitizeInput($_POST['address'] ?? '');
    $pincode = sanitizeInput($_POST['pincode'] ?? '');
    $services = sanitizeInput($_POST['services'] ?? '');
    $description = sanitizeInput($_POST['description'] ?? '');
    $plan_type = isset($_POST['plan_type']) && in_array($_POST['plan_type'], ['FREE', 'GOLD', 'PLATINUM']) ? $_POST['plan_type'] : 'FREE';

    $cleanMob = preg_replace('/[^0-9]/', '', $mobile);
    if (strlen($cleanMob) === 12 && strpos($cleanMob, '91') === 0) $cleanMob = substr($cleanMob, 2);
    elseif (strlen($cleanMob) === 11 && strpos($cleanMob, '0') === 0) $cleanMob = substr($cleanMob, 1);

    $cleanWa = preg_replace('/[^0-9]/', '', $whatsapp);
    if (strlen($cleanWa) === 12 && strpos($cleanWa, '91') === 0) $cleanWa = substr($cleanWa, 2);
    elseif (strlen($cleanWa) === 11 && strpos($cleanWa, '0') === 0) $cleanWa = substr($cleanWa, 1);

    if (empty($title) || empty($category_id) || empty($mobile)) {
        $error_msg = "Please fill in all mandatory fields (Title, Category, and Mobile Number).";
    } elseif (!preg_match('/^[6-9][0-9]{9}$/', $cleanMob)) {
        $error_msg = "Please enter a valid 10-digit Indian mobile number (starting with 6, 7, 8, or 9).";
    } elseif (!empty($cleanWa) && !preg_match('/^[6-9][0-9]{9}$/', $cleanWa)) {
        $error_msg = "Please enter a valid 10-digit WhatsApp number (starting with 6, 7, 8, or 9).";
    } else {
        $mobile = $cleanMob;
        $whatsapp = $cleanWa;
        $db = getDB();
        if ($db) {
            try {
                $base_slug = slugify($title);
                // Duplicate Entry Validation (Title + Mobile)
                $duplicate = checkDuplicateListing($title, $mobile);
                if ($duplicate) {
                    $error_msg = "Duplicate Listing Detected: A listing with the title '" . htmlspecialchars($title) . "' and mobile number '" . htmlspecialchars($mobile) . "' already exists in the directory (Listing ID #" . $duplicate['id'] . ").";
                } else {
                    $slug = $base_slug;
                    $stmtCheck = $db->prepare("SELECT id FROM listings WHERE slug = :slug LIMIT 1");
                    $stmtCheck->execute(['slug' => $slug]);
                    if ($stmtCheck->fetch()) {
                        $slug = $base_slug . '-' . rand(100, 999);
                    }
                
                // Fetch Mauja details if selected
                $village_id_val = 0;
                if (!empty($mauja_code)) {
                    $stmtM = $db->prepare("SELECT * FROM halka WHERE mauja_code = :mcode LIMIT 1");
                    $stmtM->execute(['mcode' => $mauja_code]);
                    $maujaInfo = $stmtM->fetch(PDO::FETCH_ASSOC);
                    if ($maujaInfo) {
                        $village_id_val = intval($maujaInfo['id']);
                        $mEngTitle = !empty($maujaInfo['mauja_english']) ? $maujaInfo['mauja_english'] : $maujaInfo['mauja_name'];
                        if (empty($address)) {
                            $address = "Mauja: " . $mEngTitle . " (" . $maujaInfo['mauja_name'] . ", Code: " . $maujaInfo['mauja_code'] . ")";
                        }
                    } else {
                        $vInfo = getCensusVillageByCodeOrId($mauja_code);
                        if ($vInfo) {
                            $village_id_val = intval($vInfo['id']);
                            if (empty($address)) {
                                $address = "Village: " . $vInfo['name'] . " (Code: " . $vInfo['town_village_code'] . ")";
                            }
                        }
                    }
                }

                $is_featured_val = ($plan_type === 'PLATINUM') ? 'YES' : 'NO';
                $is_verified_val = ($plan_type === 'PLATINUM' || $plan_type === 'GOLD') ? 'YES' : 'NO';
                $plan_expires_val = ($plan_type !== 'FREE') ? date('Y-m-d H:i:s', strtotime('+1 year')) : null;

                $is_unregistered_submission = empty($currentUser);
                // All new public & user submissions require admin review and approval before going live
                $initial_status = 'PENDING';

                $cover_image_val = null;
                $gallery_images_val = null;

                // Handle Cover Image Upload
                if (isset($_FILES['cover_image_file']) && $_FILES['cover_image_file']['error'] === UPLOAD_ERR_OK) {
                    $uploaded = uploadListingImage($_FILES['cover_image_file'], 0);
                    if ($uploaded) {
                        $cover_image_val = $uploaded;
                    }
                }

                // Handle Gallery Files (For Gold and Platinum plans)
                $gallery_list = [];
                if (isset($_FILES['gallery_files']) && is_array($_FILES['gallery_files']['name'])) {
                    $maxG = ($plan_type === 'PLATINUM') ? 5 : (($plan_type === 'GOLD') ? 2 : 0);
                    $fileCount = count($_FILES['gallery_files']['name']);
                    for ($i = 0; $i < $fileCount && count($gallery_list) < $maxG; $i++) {
                        if ($_FILES['gallery_files']['error'][$i] === UPLOAD_ERR_OK) {
                            $singleFile = [
                                'name' => $_FILES['gallery_files']['name'][$i],
                                'type' => $_FILES['gallery_files']['type'][$i],
                                'tmp_name' => $_FILES['gallery_files']['tmp_name'][$i],
                                'error' => $_FILES['gallery_files']['error'][$i],
                                'size' => $_FILES['gallery_files']['size'][$i],
                            ];
                            $upG = uploadListingImage($singleFile, 0);
                            if ($upG) $gallery_list[] = $upG;
                        }
                    }
                }
                if (!empty($gallery_list)) {
                    $gallery_images_val = json_encode(array_values($gallery_list));
                }

                $insertData = [
                    'user_id' => $currentUser['id'] ?? null,
                    'category_id' => $category_id,
                    'subcategory_id' => $subcategory_id,
                    'block_id' => $block_id,
                    'village_id' => $village_id_val,
                    'title' => $title,
                    'hindi_title' => $hindi_title,
                    'slug' => $slug,
                    'contact_person' => $contact_person,
                    'mobile' => $mobile,
                    'whatsapp' => $whatsapp,
                    'email' => $email,
                    'address' => $address,
                    'pincode' => $pincode,
                    'services' => $services,
                    'description' => $description,
                    'cover_image' => $cover_image_val,
                    'gallery_images' => $gallery_images_val,
                    'plan_type' => $plan_type,
                    'plan_expires_at' => $plan_expires_val,
                    'is_featured' => $is_featured_val,
                    'is_verified' => $is_verified_val,
                    'status' => $initial_status
                ];
                $existingCols = getListingsTableColumns($db, true);
                if (!empty($existingCols)) {
                    $insertData = array_intersect_key($insertData, $existingCols);
                }
                $colNames = array_keys($insertData);
                $stmt = $db->prepare("INSERT INTO listings (`" . implode('`, `', $colNames) . "`) VALUES (:" . implode(', :', $colNames) . ")");
                $stmt->execute($insertData);
                $newListingId = $db->lastInsertId();
                $submitted_title = $title;

                if (in_array($plan_type, ['GOLD', 'PLATINUM'])) {
                    header("Location: pay.php?listing_id=" . $newListingId . "&plan=" . urlencode($plan_type));
                    exit;
                }

                $success_msg = true;
                } // End if (!$duplicate)
            } catch (PDOException $e) {
                error_log("Listing insert failed: " . $e->getMessage());
                $error_msg = "Database error while creating listing: " . $e->getMessage();
            }
        } else {
            $error_msg = "Database connection failed. Please try again.";
        }
    }
}

$page_title = "Add Listing Free – Submit Business in Saran District | Saran Index";
$meta_description = "List your business, clinic, shop, school, or service on Saran Index. Connect with citizens across Chapra and all 20 blocks of Saran District.";

require_once __DIR__ . '/includes/header.php';
?>

<!-- Header Hero Banner -->
<div class="bg-primary text-white py-4 py-md-5 position-relative overflow-hidden" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #1d4ed8 100%) !important;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: radial-gradient(circle at top left, rgba(255,255,255,0.12) 0%, transparent 60%); pointer-events: none;"></div>
    <div class="container position-relative z-1 text-center">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb justify-content-center mb-0 small text-white-50">
                <li class="breadcrumb-item"><a href="index.php" class="text-white-50 text-decoration-none"><i class="bi bi-house-door-fill me-1"></i>Home</a></li>
                <li class="breadcrumb-item text-white-50">Directory</li>
                <li class="breadcrumb-item active text-white fw-semibold" aria-current="page">Add Listing</li>
            </ol>
        </nav>

        <div class="d-flex justify-content-center gap-2 mb-3 flex-wrap">
            <span class="badge bg-warning text-dark fw-bold px-3 py-1.5 rounded-pill fs-7 shadow-sm">
                <i class="bi bi-star-fill me-1"></i> Free Business Directory
            </span>
            <span class="badge px-3 py-1.5 rounded-pill fs-7 text-white" style="background: rgba(255,255,255,0.2); backdrop-filter: blur(4px); border: 1px solid rgba(255,255,255,0.3);">
                <i class="bi bi-geo-alt-fill me-1"></i> 20 Blocks & 1,764 Villages
            </span>
        </div>

        <h1 class="h2 fw-bold font-heading text-white mb-2">
            List Your Business on Saran Index
        </h1>
        <p class="text-white-50 fs-6 mx-auto mb-0" style="max-width: 680px;">
            Grow your business visibility across Chapra and all 20 blocks of Saran. Free listing submission with zero hidden charges.
        </p>

    </div>
</div>

<!-- Main Form Section -->
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">

            <?php if ($success_msg): ?>
                <div class="alert alert-success alert-dismissible fade show rounded-4 p-4 shadow-sm mb-4 border-0" role="alert">
                    <div class="d-flex align-items-start gap-3">
                        <i class="bi bi-check-circle-fill text-success fs-2 flex-shrink-0 mt-1"></i>
                        <div class="flex-grow-1">
                            <h5 class="fw-bold text-success mb-1">Listing Submitted Successfully!</h5>
                            <p class="text-secondary small mb-2">
                                <strong><?php echo sanitizeInput($submitted_title); ?></strong> has been successfully submitted.
                            </p>
                            <div class="p-3 bg-white rounded-3 border mb-3">
                                <span class="badge bg-warning text-dark px-3 py-1.5 rounded-pill fs-7 fw-bold mb-2 d-inline-block shadow-xs">
                                    <i class="bi bi-hourglass-split me-1"></i> Pending Admin Review & Approval
                                </span>
                                <p class="text-secondary small mb-0" style="line-height: 1.6;">
                                    To maintain directory quality and verify authenticity, all new submissions require administrator approval before going live. Your listing is in the review queue and will be published once approved.
                                </p>
                            </div>
                            <div class="d-flex gap-2 flex-wrap">
                                <?php if (!empty($currentUser)): ?>
                                    <a href="dashboard.php" class="btn btn-sm btn-success rounded-pill px-3 fw-bold"><i class="bi bi-speedometer2 me-1"></i> Go to Dashboard</a>
                                <?php else: ?>
                                    <a href="register.php" class="btn btn-sm btn-primary rounded-pill px-3 fw-bold"><i class="bi bi-person-plus me-1"></i> Register Free Account</a>
                                    <a href="login.php" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold"><i class="bi bi-box-arrow-in-right me-1"></i> Login</a>
                                <?php endif; ?>
                                <a href="add-listing" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold"><i class="bi bi-plus-lg me-1"></i> Add Another Listing</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($error_msg): ?>
                <div class="alert alert-danger alert-dismissible fade show rounded-3 p-3 shadow-sm mb-4 small border-0" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2 fs-6"></i><?php echo sanitizeInput($error_msg); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                
                <!-- Card Header Banner -->
                <div class="bg-white p-4 p-md-4.5 border-bottom">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-3 bg-primary-subtle text-primary p-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                            <i class="bi bi-journal-plus fs-3"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold font-heading text-dark mb-0">Business Directory Registration</h4>
                            <p class="text-muted small mb-0">Fill in the official details of your business or service in Saran District.</p>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4 p-md-4.5 bg-white">
                    <form action="" method="POST" id="addListingForm" enctype="multipart/form-data">

                        <!-- SECTION 1: BASIC INFORMATION -->
                        <div class="mb-4 pb-2">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <span class="badge bg-primary text-white rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">1</span>
                                <h5 class="fw-bold font-heading text-dark mb-0">Basic Details</h5>
                            </div>

                            <div class="row g-3">
                                <!-- Title / Entity Name -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold fs-7 text-dark mb-1">
                                        Entity / Business Name <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-secondary-subtle text-muted"><i class="bi bi-building"></i></span>
                                        <input type="text" name="title" class="form-control border-secondary-subtle rounded-end-3 py-2.5" required>
                                    </div>
                                </div>

                                <!-- Hindi Title -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold fs-7 text-dark mb-1">
                                        Entity Name in Hindi <span class="text-muted fw-normal">(Optional)</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-secondary-subtle text-muted"><i class="bi bi-translate"></i></span>
                                        <input type="text" name="hindi_title" class="form-control border-secondary-subtle rounded-end-3 py-2.5">
                                    </div>
                                </div>

                                <!-- Quick Profession / Subcategory Search & Auto-Fill Box -->
                                <div class="col-12">
                                    <div class="p-3 rounded-3 bg-light border border-primary-subtle shadow-xs position-relative">
                                        <div class="d-flex align-items-center justify-content-between mb-1">
                                            <label for="quickSubSearch" class="form-label fw-bold fs-7 text-primary mb-0 d-flex align-items-center gap-1.5">
                                                <i class="bi bi-search-heart-fill text-warning fs-6"></i>
                                                Search Profession / Business / Service (Auto-fills Category & Subcategory)
                                            </label>
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill small">Auto-Detection</span>
                                        </div>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white border-secondary-subtle text-primary"><i class="bi bi-search"></i></span>
                                            <input type="text" id="quickSubSearch" class="form-control border-secondary-subtle py-2.5" placeholder="Type your profession or business (e.g. Dentist, Advocate, School, Plumber, Sweet Shop, Salon...)" autocomplete="off">
                                            <button class="btn btn-outline-secondary px-3" type="button" id="clearSubSearch" style="display: none;" title="Clear search">
                                                <i class="bi bi-x-lg"></i>
                                            </button>
                                        </div>
                                        
                                        <!-- Autocomplete Results Dropdown -->
                                        <div id="quickSubResults" class="dropdown-menu-suggest w-100 shadow-lg border rounded-3 mt-1 position-absolute start-0 end-0 bg-white" style="display: none; z-index: 1050; max-height: 280px; overflow-y: auto;"></div>

                                        <!-- Selected Feedback Pill -->
                                        <div id="subSelectedBadge" class="mt-2 text-success small fw-semibold d-flex align-items-center gap-1.5" style="display: none;">
                                            <i class="bi bi-check-circle-fill fs-6 text-success"></i> 
                                            <span>Auto-filled: <strong id="subSelectedCategoryText" class="text-dark"></strong> &bull; <span id="subSelectedText" class="text-primary fw-bold"></span></span>
                                        </div>
                                        <small class="text-muted d-block mt-1" style="font-size: 0.78rem;">
                                            💡 <em>Don't know which category your business belongs to? Type above to auto-select the right Category & Subcategory instantly.</em>
                                        </small>
                                    </div>
                                </div>

                                <!-- Category -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold fs-7 text-dark mb-1">
                                        Category Vertical <span class="text-danger">*</span>
                                    </label>
                                    <select name="category_id" id="category_select" class="form-select border-secondary-subtle rounded-3 py-2.5" required>
                                        <option value="">-- Choose Category --</option>
                                        <?php foreach ($categories as $cat): ?>
                                            <option value="<?php echo sanitizeInput($cat['id']); ?>">
                                                <?php echo sanitizeInput($cat['name']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <!-- Subcategory -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold fs-7 text-dark mb-1">
                                        Subcategory <span class="text-muted fw-normal">(Optional)</span>
                                    </label>
                                    <select name="subcategory_id" id="subcategory_select" class="form-select border-secondary-subtle rounded-3 py-2.5">
                                        <option value="">Select Category First</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4 text-secondary-subtle opacity-25">

                        <!-- SECTION 2: LOCATION & CENSUS VILLAGE -->
                        <div class="mb-4 pb-2">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <span class="badge bg-primary text-white rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">2</span>
                                <h5 class="fw-bold font-heading text-dark mb-0">Location & Village Address</h5>
                            </div>

                            <div class="row g-3">
                                <!-- Block -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold fs-7 text-dark mb-1">
                                        CD Block <span class="text-muted fw-normal">(Saran District)</span>
                                    </label>
                                    <select name="block_id" id="block_select" class="form-select border-secondary-subtle rounded-3 py-2.5">
                                        <option value="">-- Select Block --</option>
                                        <?php foreach ($blocks as $blk): ?>
                                            <option value="<?php echo sanitizeInput($blk['id']); ?>">
                                                <?php echo sanitizeInput($blk['block_name']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <!-- Mauja / Census Village -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold fs-7 text-dark mb-1">
                                        Mauja / Census Village <span class="text-muted fw-normal">(Optional)</span>
                                    </label>
                                    <select name="mauja_code" id="village_select" class="form-select border-secondary-subtle rounded-3 py-2.5">
                                        <option value="">Select Block First</option>
                                    </select>
                                </div>

                                <!-- Full Address -->
                                <div class="col-md-8">
                                    <label class="form-label fw-semibold fs-7 text-dark mb-1">
                                        Street Address / Landmark
                                    </label>
                                    <input type="text" name="address" class="form-control border-secondary-subtle rounded-3 py-2.5">
                                </div>

                                <!-- Pincode -->
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold fs-7 text-dark mb-1 d-flex align-items-center justify-content-between">
                                        <span>Postal PIN Code</span>
                                        <span id="pinLookupStatus" class="text-muted small" style="font-size: 0.72rem;"></span>
                                    </label>
                                    <div class="input-group">
                                        <input type="text" name="pincode" id="pincode_input" class="form-control border-secondary-subtle font-monospace fw-bold py-2.5" placeholder="841301" maxlength="6" value="<?php echo htmlspecialchars($_POST['pincode'] ?? ''); ?>">
                                        <button class="btn btn-outline-secondary border-secondary-subtle" type="button" id="btnPincodeLookup" title="Lookup PIN Code Details">
                                            <i class="bi bi-geo-alt-fill text-primary" id="pinIcon"></i>
                                            <span class="spinner-border spinner-border-sm text-primary d-none" id="pinSpinner"></span>
                                        </button>
                                    </div>
                                    <div id="pincodeFeedback" class="mt-1.5" style="display: none;"></div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4 text-secondary-subtle opacity-25">

                        <!-- SECTION 3: CONTACT & COMMUNICATION -->
                        <div class="mb-4 pb-2">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <span class="badge bg-primary text-white rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">3</span>
                                <h5 class="fw-bold font-heading text-dark mb-0">Contact & Communication</h5>
                            </div>

                            <div class="row g-3">
                                <!-- Contact Person -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold fs-7 text-dark mb-1">
                                        Contact Person / Owner Name
                                    </label>
                                    <input type="text" name="contact_person" class="form-control border-secondary-subtle rounded-3 py-2.5" value="<?php echo htmlspecialchars($_POST['contact_person'] ?? ($currentUser['full_name'] ?? ($currentUser['name'] ?? ''))); ?>">
                                </div>

                                <!-- Mobile Number -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold fs-7 text-dark mb-1">
                                        Calling Mobile Number <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-secondary-subtle text-muted">+91</span>
                                        <input type="tel" name="mobile" class="form-control border-secondary-subtle rounded-end-3 py-2.5" required maxlength="10" pattern="[6-9][0-9]{9}" inputmode="numeric" title="Enter a valid 10-digit mobile number starting with 6-9" oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10)" value="<?php echo htmlspecialchars($_POST['mobile'] ?? ($currentUser['mobile'] ?? '')); ?>">
                                    </div>
                                </div>

                                <!-- WhatsApp Number -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold fs-7 text-dark mb-1">
                                        WhatsApp Business Number <span class="text-muted fw-normal">(Optional)</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-secondary-subtle text-success"><i class="bi bi-whatsapp"></i></span>
                                        <input type="tel" name="whatsapp" class="form-control border-secondary-subtle rounded-end-3 py-2.5" maxlength="10" pattern="[6-9][0-9]{9}" inputmode="numeric" title="Enter a valid 10-digit WhatsApp number starting with 6-9" oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10)" value="<?php echo htmlspecialchars($_POST['whatsapp'] ?? ($currentUser['whatsapp'] ?? ($currentUser['mobile'] ?? ''))); ?>">
                                    </div>
                                </div>

                                <!-- Email -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold fs-7 text-dark mb-1">
                                        Official Email Address <span class="text-muted fw-normal">(Optional)</span>
                                    </label>
                                    <input type="email" name="email" class="form-control border-secondary-subtle rounded-3 py-2.5" value="<?php echo htmlspecialchars($_POST['email'] ?? ($currentUser['email'] ?? '')); ?>">
                                </div>
                            </div>
                        </div>

                        <hr class="my-4 text-secondary-subtle opacity-25">

                        <!-- SECTION 4: SERVICES & DESCRIPTION -->
                        <div class="mb-4 pb-2">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <span class="badge bg-primary text-white rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">4</span>
                                <h5 class="fw-bold font-heading text-dark mb-0">Services & Overview</h5>
                            </div>

                            <div class="row g-3">
                                <!-- Services -->
                                <div class="col-md-12">
                                    <label class="form-label fw-semibold fs-7 text-dark mb-1">
                                        Key Services / Facilities Offered
                                    </label>
                                    <input type="text" name="services" class="form-control border-secondary-subtle rounded-3 py-2.5">
                                </div>

                                <!-- Description -->
                                <div class="col-md-12">
                                    <label class="form-label fw-semibold fs-7 text-dark mb-1">
                                        About & Working Hours
                                    </label>
                                    <textarea name="description" class="form-control border-secondary-subtle rounded-3" rows="3"></textarea>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4 text-secondary-subtle opacity-25">

                        <!-- SECTION 5: MEMBERSHIP TIER SELECTION -->
                        <div class="mb-4 pb-2">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <span class="badge bg-warning text-dark rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">5</span>
                                <h5 class="fw-bold font-heading text-dark mb-0">Select Membership Plan</h5>
                            </div>

                            <div class="row g-3">
                                <!-- FREE PLAN -->
                                <div class="col-md-4">
                                    <label class="card h-100 border rounded-4 p-3 cursor-pointer shadow-xs position-relative hover-border-primary" onclick="onPlanChanged('FREE')">
                                        <input type="radio" name="plan_type" value="FREE" class="form-check-input position-absolute top-0 end-0 m-3" checked onchange="onPlanChanged('FREE')">
                                        <div class="fw-bold text-dark fs-6 mb-1">🟢 Basic Free</div>
                                        <div class="display-7 fw-bolder text-primary mb-2">₹0 <small class="fs-7 text-muted fw-normal">/ forever</small></div>
                                        <ul class="list-unstyled small text-secondary mb-0" style="line-height: 1.6;">
                                            <li><i class="bi bi-check2 text-success me-1"></i> Standard Search Rank</li>
                                            <li><i class="bi bi-check2 text-success me-1"></i> Phone Call Button</li>
                                            <li><i class="bi bi-check2 text-success me-1"></i> Basic Address Info</li>
                                            <li class="text-muted"><i class="bi bi-x-circle me-1"></i> 0 Photos (Text only)</li>
                                        </ul>
                                    </label>
                                </div>

                                <!-- GOLD BUSINESS PLAN -->
                                <div class="col-md-4">
                                    <label class="card h-100 border border-primary rounded-4 p-3 cursor-pointer shadow-sm position-relative bg-primary-subtle border-2" onclick="onPlanChanged('GOLD')">
                                        <input type="radio" name="plan_type" value="GOLD" class="form-check-input position-absolute top-0 end-0 m-3" onchange="onPlanChanged('GOLD')">
                                        <div class="badge bg-primary text-white fw-bold w-auto me-auto mb-1">Recommended</div>
                                        <div class="fw-bold text-primary fs-6 mb-1">🔵 Gold Business</div>
                                        <div class="display-7 fw-bolder text-primary mb-2">₹499 <small class="fs-7 text-muted fw-normal">/ year</small></div>
                                        <ul class="list-unstyled small text-dark mb-0" style="line-height: 1.6;">
                                            <li><i class="bi bi-check-circle-fill text-primary me-1"></i> <strong>Top Priority Search Rank</strong></li>
                                            <li><i class="bi bi-check-circle-fill text-primary me-1"></i> <strong>Green Verified Badge</strong></li>
                                            <li><i class="bi bi-check-circle-fill text-primary me-1"></i> Direct WhatsApp Button</li>
                                            <li><i class="bi bi-camera-fill text-primary me-1"></i> <strong>Up to 3 Photos</strong></li>
                                        </ul>
                                    </label>
                                </div>

                                <!-- PLATINUM VIP PLAN -->
                                <div class="col-md-4">
                                    <label class="card h-100 border border-warning rounded-4 p-3 cursor-pointer shadow-sm position-relative bg-warning-subtle border-2" onclick="onPlanChanged('PLATINUM')">
                                        <input type="radio" name="plan_type" value="PLATINUM" class="form-check-input position-absolute top-0 end-0 m-3" onchange="onPlanChanged('PLATINUM')">
                                        <div class="badge bg-warning text-dark fw-bold w-auto me-auto mb-1">Best Visibility</div>
                                        <div class="fw-bold text-dark fs-6 mb-1">👑 VIP Platinum</div>
                                        <div class="display-7 fw-bolder text-dark mb-2">₹1,499 <small class="fs-7 text-muted fw-normal">/ year</small></div>
                                        <ul class="list-unstyled small text-dark mb-0" style="line-height: 1.6;">
                                            <li><i class="bi bi-crown-fill text-warning me-1"></i> <strong>Top Featured Spot</strong></li>
                                            <li><i class="bi bi-crown-fill text-warning me-1"></i> <strong>Gold VIP Verified Badge</strong></li>
                                            <li><i class="bi bi-crown-fill text-warning me-1"></i> Call + WhatsApp + Booking</li>
                                            <li><i class="bi bi-camera-fill text-warning me-1"></i> <strong>Up to 6 Photos (VIP Gallery)</strong></li>
                                        </ul>
                                    </label>
                                </div>

                            </div>
                        </div>

                        <!-- SECTION 6: BUSINESS PHOTOS & MEDIA (DYNAMIC ACCORDING TO PLAN) -->
                        <div class="mb-4 pb-2" id="photoUploadSection">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-primary text-white rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">6</span>
                                    <h5 class="fw-bold font-heading text-dark mb-0">Business Photos & Showcase</h5>
                                </div>
                                <span class="badge bg-secondary rounded-pill" id="photoPlanBadge">Free Plan: 0 Photos</span>
                            </div>

                            <!-- Free Plan Helper / Upgrade Prompt -->
                            <div id="freePlanPhotoNotice" class="card border border-secondary-subtle bg-light rounded-4 p-3.5 mb-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-secondary bg-opacity-10 text-secondary rounded-circle p-2.5 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px;">
                                        <i class="bi bi-camera fs-4"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="fw-bold text-dark mb-1">Photos are exclusive to Gold Business & VIP Platinum</h6>
                                        <p class="text-muted small mb-0">
                                            The <strong>Basic Free Plan</strong> includes contact & address information. To upload photos of your store, clinic, hospital, products, or service facilities, select <strong>Gold Business</strong> (up to 3 photos) or <strong>VIP Platinum</strong> (up to 6 photos) above.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Paid Plan Photo Upload Box (Hidden when Free) -->
                            <div id="paidPlanPhotoInputs" class="d-none">
                                <div class="alert alert-info border border-info-subtle rounded-3 p-3 mb-3 small">
                                    <div class="fw-bold text-dark mb-1"><i class="bi bi-info-circle-fill text-info me-1"></i>Recommended Photo Specifications:</div>
                                    <ul class="mb-0 ps-3 text-secondary" style="line-height: 1.5;">
                                        <li><strong>Recommended Dimensions:</strong> 1200 × 800 px (3:2 Landscape) or 800 × 600 px (4:3). Minimum 600 × 400 px.</li>
                                        <li><strong>File Size & Compression:</strong> Under 2 MB per image (Max 5 MB). High resolution photos are auto-optimized.</li>
                                        <li><strong>Supported Formats:</strong> JPG, JPEG, PNG, WEBP.</li>
                                        <li id="photoCountNotice"><strong>Allowed Photos:</strong> Up to 3 photos for Gold Business.</li>
                                    </ul>
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold text-dark"><i class="bi bi-card-image me-1 text-primary"></i>Main Cover Photo</label>
                                        <input type="file" name="cover_image_file" class="form-control rounded-3" accept="image/jpeg,image/png,image/webp">
                                        <small class="text-muted" style="font-size: 0.72rem;">Primary image displayed at the top of your listing profile.</small>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold text-dark"><i class="bi bi-images me-1 text-primary"></i>Additional Gallery Photos</label>
                                        <input type="file" name="gallery_files[]" class="form-control rounded-3" multiple accept="image/jpeg,image/png,image/webp">
                                        <small class="text-muted" id="galleryCountHelp" style="font-size: 0.72rem;">Select up to 2 additional photos for Gold Plan.</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <script>
                        function onPlanChanged(plan) {
                            const freeNotice = document.getElementById('freePlanPhotoNotice');
                            const paidInputs = document.getElementById('paidPlanPhotoInputs');
                            const badge = document.getElementById('photoPlanBadge');
                            const countNotice = document.getElementById('photoCountNotice');
                            const galleryHelp = document.getElementById('galleryCountHelp');

                            if (plan === 'FREE') {
                                if (freeNotice) freeNotice.classList.remove('d-none');
                                if (paidInputs) paidInputs.classList.add('d-none');
                                if (badge) {
                                    badge.className = 'badge bg-secondary rounded-pill';
                                    badge.innerText = 'Free Plan: 0 Photos';
                                }
                            } else if (plan === 'GOLD') {
                                if (freeNotice) freeNotice.classList.add('d-none');
                                if (paidInputs) paidInputs.classList.remove('d-none');
                                if (badge) {
                                    badge.className = 'badge bg-primary text-white rounded-pill';
                                    badge.innerText = 'Gold Plan: Up to 3 Photos';
                                }
                                if (countNotice) countNotice.innerHTML = '<strong>Allowed Photos:</strong> Up to 3 photos (1 Cover + 2 Gallery).';
                                if (galleryHelp) galleryHelp.innerText = 'Select up to 2 additional photos for Gold Plan (1200x800 recommended).';
                            } else if (plan === 'PLATINUM') {
                                if (freeNotice) freeNotice.classList.add('d-none');
                                if (paidInputs) paidInputs.classList.remove('d-none');
                                if (badge) {
                                    badge.className = 'badge bg-warning text-dark rounded-pill';
                                    badge.innerText = 'VIP Platinum: Up to 6 Photos';
                                }
                                if (countNotice) countNotice.innerHTML = '<strong>Allowed Photos:</strong> Up to 6 photos (1 Cover + 5 Gallery Showcase).';
                                if (galleryHelp) galleryHelp.innerText = 'Select up to 5 additional high-resolution photos for VIP Platinum.';
                            }
                        }
                        document.addEventListener('DOMContentLoaded', function() {
                            const checkedPlan = document.querySelector('input[name="plan_type"]:checked');
                            if (checkedPlan) onPlanChanged(checkedPlan.value);
                        });
                        </script>
                        </div>

                        <!-- Info Banner & Submit Button -->
                        <div class="p-3 bg-light rounded-3 mb-4 border border-secondary-subtle text-center">
                            <div class="d-flex align-items-center justify-content-center gap-2 text-muted small">
                                <i class="bi bi-shield-lock-fill text-primary"></i>
                                <span>Your contact information is kept secure and published on Saran Index directory.</span>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 fw-bold shadow-sm fs-6 d-flex align-items-center justify-content-center gap-2 transition-all">
                            <span>Register Directory Listing</span>
                            <i class="bi bi-rocket-takeoff-fill"></i>
                        </button>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
.form-control:focus, .form-select:focus {
    border-color: var(--primary-light, #3b82f6) !important;
    box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.15) !important;
}
.cursor-pointer {
    cursor: pointer;
}
</style>

<script>
const ALL_SUBCATEGORIES = <?php echo json_encode($all_subcategories ?: [], JSON_UNESCAPED_UNICODE); ?>;
var APP_BASE_URL = (typeof window.BASE_URL !== 'undefined') ? window.BASE_URL : '<?php echo BASE_URL; ?>';

document.addEventListener('DOMContentLoaded', function() {
    const catSelect = document.getElementById('category_select');
    const subSelect = document.getElementById('subcategory_select');
    const blockSelect = document.getElementById('block_select');
    const villageSelect = document.getElementById('village_select');
    
    const quickSubSearch = document.getElementById('quickSubSearch');
    const quickSubResults = document.getElementById('quickSubResults');
    const clearSubSearch = document.getElementById('clearSubSearch');
    const subSelectedBadge = document.getElementById('subSelectedBadge');
    const subSelectedText = document.getElementById('subSelectedText');
    const subSelectedCategoryText = document.getElementById('subSelectedCategoryText');

    let activeSuggestionIndex = -1;

    // Helper: Populate Subcategories dropdown for a given Category ID
    function populateSubcategories(catId, selectedSubId = null) {
        if (!subSelect) return;
        if (!catId) {
            subSelect.innerHTML = '<option value="">Select Category First</option>';
            return;
        }

        const subList = ALL_SUBCATEGORIES.filter(s => parseInt(s.category_id) === parseInt(catId));
        if (subList.length > 0) {
            const profList = subList.filter(s => s.type === 'PROFESSIONAL' || !s.type || s.type !== 'BUSINESS');
            const bizList = subList.filter(s => s.type === 'BUSINESS');

            let html = '<option value="">-- Choose Subcategory --</option>';
            if (profList.length > 0 && bizList.length > 0) {
                html += '<optgroup label="👨‍💼 Professional Services & Skilled Personnel">';
                profList.forEach(sub => {
                    let isSel = (selectedSubId && parseInt(sub.id) === parseInt(selectedSubId)) ? 'selected' : '';
                    let displayName = sub.name + (sub.hindi_name ? ' (' + sub.hindi_name + ')' : '');
                    html += `<option value="${sub.id}" ${isSel}>${displayName}</option>`;
                });
                html += '</optgroup>';
                html += '<optgroup label="🏪 Businesses & Establishments">';
                bizList.forEach(sub => {
                    let isSel = (selectedSubId && parseInt(sub.id) === parseInt(selectedSubId)) ? 'selected' : '';
                    let displayName = sub.name + (sub.hindi_name ? ' (' + sub.hindi_name + ')' : '');
                    html += `<option value="${sub.id}" ${isSel}>${displayName}</option>`;
                });
                html += '</optgroup>';
            } else {
                subList.forEach(sub => {
                    let isSel = (selectedSubId && parseInt(sub.id) === parseInt(selectedSubId)) ? 'selected' : '';
                    let displayName = sub.name + (sub.hindi_name ? ' (' + sub.hindi_name + ')' : '');
                    html += `<option value="${sub.id}" ${isSel}>${displayName}</option>`;
                });
            }
            subSelect.innerHTML = html;
            if (selectedSubId) {
                subSelect.value = selectedSubId;
            }
        } else {
            // Fallback via API if not in local cache
            subSelect.innerHTML = '<option value="">Loading Subcategories...</option>';
            fetch(APP_BASE_URL + 'api/subcategories_api.php?category_id=' + encodeURIComponent(catId))
                .then(res => res.json())
                .then(data => {
                    const fetchedSubs = Array.isArray(data) ? data : (data.subcategories || []);
                    if (fetchedSubs.length > 0) {
                        let html = '<option value="">-- Choose Subcategory --</option>';
                        fetchedSubs.forEach(sub => {
                            let isSel = (selectedSubId && parseInt(sub.id) === parseInt(selectedSubId)) ? 'selected' : '';
                            let displayName = sub.name + (sub.hindi_name ? ' (' + sub.hindi_name + ')' : '');
                            html += `<option value="${sub.id}" ${isSel}>${displayName}</option>`;
                        });
                        subSelect.innerHTML = html;
                        if (selectedSubId) subSelect.value = selectedSubId;
                    } else {
                        subSelect.innerHTML = '<option value="">No Subcategories Available</option>';
                    }
                })
                .catch(() => {
                    subSelect.innerHTML = '<option value="">Error Loading Subcategories</option>';
                });
        }
    }

    // Function: Select and auto-fill Category + Subcategory
    window.selectProfessionSubcategory = function(subId) {
        const sub = ALL_SUBCATEGORIES.find(s => parseInt(s.id) === parseInt(subId));
        if (!sub) return;

        // 1. Set Category
        if (catSelect) {
            catSelect.value = sub.category_id;
        }

        // 2. Populate and set Subcategory
        populateSubcategories(sub.category_id, sub.id);

        // 3. Update Search Box and Feedback Badge
        if (quickSubSearch) {
            quickSubSearch.value = sub.name + (sub.hindi_name ? ' (' + sub.hindi_name + ')' : '');
        }
        if (clearSubSearch) {
            clearSubSearch.style.display = 'block';
        }
        if (subSelectedBadge && subSelectedText && subSelectedCategoryText) {
            subSelectedCategoryText.textContent = sub.category_name || ('Category #' + sub.category_id);
            subSelectedText.textContent = sub.name + (sub.hindi_name ? ' (' + sub.hindi_name + ')' : '');
            subSelectedBadge.style.display = 'flex';
        }

        // 4. Hide Dropdown
        if (quickSubResults) {
            quickSubResults.style.display = 'none';
            quickSubResults.innerHTML = '';
        }
    };

    // Live Search Autocomplete Filtering
    if (quickSubSearch && quickSubResults) {
        quickSubSearch.addEventListener('input', function() {
            const query = this.value.trim().toLowerCase();
            activeSuggestionIndex = -1;

            if (clearSubSearch) {
                clearSubSearch.style.display = query.length > 0 ? 'block' : 'none';
            }

            if (query.length < 1) {
                quickSubResults.style.display = 'none';
                quickSubResults.innerHTML = '';
                return;
            }

            const matches = ALL_SUBCATEGORIES.filter(s => {
                const name = (s.name || '').toLowerCase();
                const hname = (s.hindi_name || '').toLowerCase();
                const kw = (s.keywords || '').toLowerCase();
                const cat = (s.category_name || '').toLowerCase();
                return name.includes(query) || hname.includes(query) || kw.includes(query) || cat.includes(query);
            }).slice(0, 15); // Show top 15 matches

            if (matches.length === 0) {
                quickSubResults.innerHTML = `
                    <div class="p-3 text-center text-muted small">
                        <i class="bi bi-emoji-neutral me-1"></i> No matching profession or subcategory found for "<strong>${query}</strong>".<br>
                        <span class="text-secondary">You can select your main Category from the dropdown below directly.</span>
                    </div>
                `;
                quickSubResults.style.display = 'block';
                return;
            }

            let html = '<div class="list-group list-group-flush rounded-3">';
            matches.forEach((sub, idx) => {
                const catName = sub.category_name || ('Category #' + sub.category_id);
                const isBiz = (sub.type === 'BUSINESS');
                const typeIcon = isBiz ? '<i class="bi bi-shop text-secondary me-1"></i>' : '<i class="bi bi-person-badge text-primary me-1"></i>';
                
                html += `
                    <button type="button" class="list-group-item list-group-item-action p-2.5 d-flex align-items-center justify-content-between sub-suggestion-item" data-index="${idx}" onclick="selectProfessionSubcategory(${sub.id})">
                        <div class="d-flex align-items-center gap-2">
                            ${typeIcon}
                            <div>
                                <strong class="text-dark d-block" style="font-size: 0.92rem;">${sub.name}</strong>
                                ${sub.hindi_name ? `<small class="text-muted">${sub.hindi_name}</small>` : ''}
                            </div>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle fw-semibold rounded-pill" style="font-size: 0.73rem;">
                                <i class="bi bi-folder2-open me-1"></i>${catName}
                            </span>
                        </div>
                    </button>
                `;
            });
            html += '</div>';

            quickSubResults.innerHTML = html;
            quickSubResults.style.display = 'block';
        });

        // Keyboard Navigation in suggestions
        quickSubSearch.addEventListener('keydown', function(e) {
            const items = quickSubResults.querySelectorAll('.sub-suggestion-item');
            if (quickSubResults.style.display !== 'block' || items.length === 0) return;

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                activeSuggestionIndex = (activeSuggestionIndex + 1) % items.length;
                updateActiveSuggestion(items);
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                activeSuggestionIndex = (activeSuggestionIndex - 1 + items.length) % items.length;
                updateActiveSuggestion(items);
            } else if (e.key === 'Enter') {
                if (activeSuggestionIndex >= 0 && items[activeSuggestionIndex]) {
                    e.preventDefault();
                    items[activeSuggestionIndex].click();
                }
            } else if (e.key === 'Escape') {
                quickSubResults.style.display = 'none';
            }
        });

        function updateActiveSuggestion(items) {
            items.forEach((item, i) => {
                if (i === activeSuggestionIndex) {
                    item.classList.add('active', 'bg-primary', 'text-white');
                    item.scrollIntoView({ block: 'nearest' });
                } else {
                    item.classList.remove('active', 'bg-primary', 'text-white');
                }
            });
        }

        // Hide results on clicking outside
        document.addEventListener('click', function(e) {
            if (!quickSubSearch.contains(e.target) && !quickSubResults.contains(e.target)) {
                quickSubResults.style.display = 'none';
            }
        });
    }

    // Clear search button
    if (clearSubSearch) {
        clearSubSearch.addEventListener('click', function() {
            if (quickSubSearch) quickSubSearch.value = '';
            if (quickSubResults) {
                quickSubResults.innerHTML = '';
                quickSubResults.style.display = 'none';
            }
            if (subSelectedBadge) subSelectedBadge.style.display = 'none';
            clearSubSearch.style.display = 'none';
            if (catSelect) catSelect.value = '';
            if (subSelect) subSelect.innerHTML = '<option value="">Select Category First</option>';
        });
    }

    // Direct Category dropdown change
    if (catSelect) {
        catSelect.addEventListener('change', function() {
            const catId = this.value;
            populateSubcategories(catId);
            if (subSelectedBadge) {
                subSelectedBadge.style.display = 'none';
            }
        });
    }

    // Direct Subcategory dropdown change
    if (subSelect) {
        subSelect.addEventListener('change', function() {
            const subId = this.value;
            if (subId) {
                const sub = ALL_SUBCATEGORIES.find(s => parseInt(s.id) === parseInt(subId));
                if (sub && quickSubSearch) {
                    quickSubSearch.value = sub.name + (sub.hindi_name ? ' (' + sub.hindi_name + ')' : '');
                    if (clearSubSearch) clearSubSearch.style.display = 'block';
                    if (subSelectedBadge && subSelectedText && subSelectedCategoryText) {
                        subSelectedCategoryText.textContent = sub.category_name || ('Category #' + sub.category_id);
                        subSelectedText.textContent = sub.name + (sub.hindi_name ? ' (' + sub.hindi_name + ')' : '');
                        subSelectedBadge.style.display = 'flex';
                    }
                }
            }
        });
    }

    // Location: CD Block -> Mauja / Village loader & live searchable filter
    // Location: CD Block -> Mauja / Village loader
    if (blockSelect && villageSelect) {
        blockSelect.addEventListener('change', function() {
            const blockId = this.value;
            if (!blockId) {
                villageSelect.innerHTML = '<option value="">Select Block First</option>';
                return;
            }

            villageSelect.innerHTML = '<option value="">Loading Villages / Mauja...</option>';

            fetch(APP_BASE_URL + 'api/villages_api.php?block_id=' + encodeURIComponent(blockId))
                .then(res => res.json())
                .then(data => {
                    const villageList = Array.isArray(data) ? data : (data.villages || []);
                    if (villageList.length > 0) {
                        let html = '<option value="">-- Choose Mauja / Village --</option>';
                        villageList.forEach(v => {
                            let code = v.mauja_code || v.code || '';
                            let displayName = v.display_name || v.name || ('Village ' + code);
                            if (v.mauja_name && v.mauja_english && v.mauja_english !== v.mauja_name) {
                                displayName = `${v.mauja_english} / ${v.mauja_name}` + (code ? ` (Code: ${code})` : '');
                            }
                            html += `<option value="${code}">${displayName}</option>`;
                        });
                        villageSelect.innerHTML = html;
                    } else {
                        villageSelect.innerHTML = '<option value="">No Villages Found</option>';
                    }
                })
                .catch(() => {
                    villageSelect.innerHTML = '<option value="">Error Loading Villages</option>';
                });
        });
    }

    // Pincode API Auto-lookup & Saran Block matching
    const pinInput = document.getElementById('pincode_input');
    const btnPin = document.getElementById('btnPincodeLookup');
    const pinFeedback = document.getElementById('pincodeFeedback');
    const pinStatus = document.getElementById('pinLookupStatus');
    const pinIcon = document.getElementById('pinIcon');
    const pinSpinner = document.getElementById('pinSpinner');

    async function checkPincode(pin) {
        const clean = pin.replace(/[^0-9]/g, '');
        if (clean.length !== 6) {
            if (pinFeedback) pinFeedback.style.display = 'none';
            if (pinStatus) pinStatus.textContent = '';
            return;
        }

        if (pinIcon) pinIcon.classList.add('d-none');
        if (pinSpinner) pinSpinner.classList.remove('d-none');
        if (pinStatus) pinStatus.textContent = 'Verifying...';

        try {
            const res = await fetch(`${APP_BASE_URL}api/pincode_lookup.php?pincode=${clean}`);
            const data = await res.json();

            if (data.success) {
                let district = data.district || '';
                let state = data.state || '';
                let offices = (data.offices && data.offices.length) ? data.offices.slice(0, 3).join(', ') : '';
                if (data.offices && data.offices.length > 3) offices += ` +${data.offices.length - 3} more`;

                let blockSuggestion = '';
                if (data.matched_blocks && data.matched_blocks.length > 0) {
                    const matched = data.matched_blocks[0];
                    if (blockSelect && (!blockSelect.value || blockSelect.value == '')) {
                        blockSelect.value = matched.id;
                        blockSelect.dispatchEvent(new Event('change'));
                        blockSuggestion = `<div class="mt-1 text-primary fw-bold small"><i class="bi bi-magic me-1"></i> Auto-selected Block: ${matched.block_name}</div>`;
                    }
                }

                if (pinFeedback) {
                    pinFeedback.innerHTML = `
                        <div class="p-2 rounded-2 bg-success-subtle border border-success-subtle text-success-emphasis small">
                            <div class="d-flex align-items-center justify-content-between mb-0.5">
                                <span class="fw-bold"><i class="bi bi-check-circle-fill text-success me-1"></i> ${district}, ${state}</span>
                                <span class="badge bg-success text-white">Verified PIN</span>
                            </div>
                            ${offices ? `<div class="text-muted extra-small" style="font-size: 0.72rem;"><strong>Offices:</strong> ${offices}</div>` : ''}
                            ${blockSuggestion}
                        </div>
                    `;
                    pinFeedback.style.display = 'block';
                }
                if (pinStatus) pinStatus.innerHTML = `<span class="text-success font-monospace">✓ ${district}</span>`;
            } else {
                if (pinFeedback) {
                    pinFeedback.innerHTML = `
                        <div class="p-2 rounded-2 bg-warning-subtle border border-warning-subtle text-dark small">
                            <i class="bi bi-info-circle text-warning me-1"></i> ${data.message || 'No postal records found.'}
                        </div>
                    `;
                    pinFeedback.style.display = 'block';
                }
                if (pinStatus) pinStatus.textContent = '';
            }
        } catch (e) {
            if (pinFeedback) pinFeedback.style.display = 'none';
            if (pinStatus) pinStatus.textContent = '';
        } finally {
            if (pinIcon) pinIcon.classList.remove('d-none');
            if (pinSpinner) pinSpinner.classList.add('d-none');
        }
    }

    if (pinInput) {
        let pinTimer = null;
        pinInput.addEventListener('input', function() {
            clearTimeout(pinTimer);
            pinTimer = setTimeout(() => checkPincode(this.value), 400);
        });
        if (pinInput.value && pinInput.value.length === 6) {
            checkPincode(pinInput.value);
        }
    }

    if (btnPin && pinInput) {
        btnPin.addEventListener('click', function() {
            checkPincode(pinInput.value);
        });
    }
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

