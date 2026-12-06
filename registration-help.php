<?php
require_once __DIR__ . '/includes/functions.php';

$langSwitchUrl = 'hindi/registration-help';
$page_title = "Registration Help (Online & Offline Guide) – Saran Index";
$meta_description = "Complete step-by-step guide for Online & Offline registration on Saran Index (saranindex.com). Submit your business, clinic, school, advocate practice, or service online or download the printable A4 PDF Registration Form.";
$meta_keywords = "Saran Index registration help, online registration Saran Index, offline registration form PDF, A4 registration form Chapra, add business listing Saran";

require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<section class="py-5 text-white position-relative" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 55%, #2563eb 100%);">
    <div class="container position-relative z-1 py-3">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0 small text-white-50">
                <li class="breadcrumb-item"><a href="./" class="text-white-50 text-decoration-none"><i class="bi bi-house-door me-1"></i>Home</a></li>
                <li class="breadcrumb-item active text-warning fw-semibold" aria-current="page">Registration Help</li>
            </ol>
        </nav>

        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="d-inline-flex align-items-center gap-1.5 px-3 py-1.5 rounded-pill bg-warning text-dark fw-bold small shadow-sm mb-3">
                    <i class="bi bi-journal-check fs-6"></i>
                    <span>Online &amp; Offline Registration Guide</span>
                </span>
                <h1 class="fw-bolder font-heading text-white display-5 mb-2">
                    How to Register on <span class="text-warning">Saran Index</span>
                </h1>
                <p class="text-white-50 lead mb-4" style="max-width: 700px;">
                    Register your shop, clinic, hospital, school, advocate practice, or local service across all 20 blocks of Saran District — either directly <strong>Online</strong> or using our printable <strong>A4 Offline Registration Form (PDF)</strong>.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="add-contact" class="btn btn-warning text-dark fw-bold rounded-pill px-4 py-2.5 shadow-sm">
                        <i class="bi bi-plus-circle-fill me-1.5"></i> Register Online Now
                    </a>
                    <a href="registration-form.pdf" target="_blank" rel="noopener" class="btn btn-light text-primary fw-bold rounded-pill px-4 py-2.5 shadow-sm">
                        <i class="bi bi-file-earmark-pdf-fill text-danger me-1.5"></i> Download A4 Form (PDF)
                    </a>
                    <a href="hindi/registration-help" class="btn btn-outline-light fw-semibold rounded-pill px-3.5 py-2.5">
                        <i class="bi bi-translate me-1"></i> हिंदी में पढ़ें
                    </a>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 bg-white bg-opacity-10 backdrop-blur rounded-4 p-4 text-white shadow-lg">
                    <h6 class="fw-bold text-warning text-uppercase small mb-3">
                        <i class="bi bi-lightning-charge-fill me-1"></i> Quick Summary
                    </h6>
                    <ul class="list-unstyled mb-0 d-flex flex-column gap-2.5 small">
                        <li class="d-flex justify-content-between border-bottom border-white-10 pb-2">
                            <span class="text-white-50">Basic Listing Fee:</span>
                            <strong class="text-warning">100% Free</strong>
                        </li>
                        <li class="d-flex justify-content-between border-bottom border-white-10 pb-2">
                            <span class="text-white-50">Online Approval:</span>
                            <strong class="text-white">24–48 Hours</strong>
                        </li>
                        <li class="d-flex justify-content-between border-bottom border-white-10 pb-2">
                            <span class="text-white-50">Offline Form Size:</span>
                            <strong class="text-white">A4 Printable PDF</strong>
                        </li>
                        <li class="d-flex justify-content-between">
                            <span class="text-white-50">Support Email:</span>
                            <strong class="text-white">info@saranindex.com</strong>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Main Content -->
<div class="container py-5">

    <!-- Two Modes: Online vs Offline -->
    <div class="row g-4 mb-5">
        <!-- Online Registration -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 p-4 bg-white border-top border-4 border-primary">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom">
                    <div class="d-flex align-items-center gap-2.5">
                        <div class="rounded-3 bg-primary-subtle text-primary p-2.5 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                            <i class="bi bi-laptop fs-4"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold font-heading text-dark mb-0">Method 1: Online Registration</h4>
                            <small class="text-muted">Fastest way via website or mobile browser</small>
                        </div>
                    </div>
                    <span class="badge bg-primary text-white rounded-pill px-3 py-1">Instant Submit</span>
                </div>

                <ol class="ps-3 d-flex flex-column gap-3 text-secondary small mb-4" style="line-height: 1.6;">
                    <li>
                        <strong class="text-dark">Open the Add Listing Page:</strong> Click on <a href="add-contact" class="fw-semibold text-primary">Add Free Listing</a> from the homepage or menu.
                    </li>
                    <li>
                        <strong class="text-dark">Select Category &amp; Sub-Category:</strong> Choose your main category (e.g., Health, Education, Legal, Business, Agriculture) and specialty.
                    </li>
                    <li>
                        <strong class="text-dark">Enter Business / Professional Details:</strong> Fill in your Business or Person Name (English &amp; optional Hindi), Contact Person, Mobile, and WhatsApp number.
                    </li>
                    <li>
                        <strong class="text-dark">Choose Block, Village &amp; PIN Code:</strong> Select your Block (out of 20 blocks of Saran), Panchayat/Mauja, full address, and 6-digit PIN code.
                    </li>
                    <li>
                        <strong class="text-dark">Add Services &amp; Photo:</strong> Mention your key services/products, opening hours, and upload a cover image (optional).
                    </li>
                    <li>
                        <strong class="text-dark">Submit &amp; Verify:</strong> Select a plan (<strong>Free</strong>, <strong>Gold</strong>, or <strong>Platinum</strong>) and submit. Our verification team activates approved listings within 24–48 hours.
                    </li>
                </ol>

                <div class="mt-auto d-flex flex-wrap gap-2">
                    <a href="add-contact" class="btn btn-primary rounded-pill px-4 fw-bold">
                        <i class="bi bi-plus-circle me-1"></i> Start Online Registration
                    </a>
                    <a href="dashboard" class="btn btn-outline-secondary rounded-pill px-3.5 fw-semibold">
                        <i class="bi bi-shield-check me-1"></i> Claim Existing Listing
                    </a>
                </div>
            </div>
        </div>

        <!-- Offline Registration -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 p-4 bg-white border-top border-4 border-success">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom">
                    <div class="d-flex align-items-center gap-2.5">
                        <div class="rounded-3 bg-success-subtle text-success p-2.5 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                            <i class="bi bi-file-earmark-text fs-4"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold font-heading text-dark mb-0">Method 2: Offline Registration (A4 Form)</h4>
                            <small class="text-muted">Print &amp; fill by hand or via field collector</small>
                        </div>
                    </div>
                    <span class="badge bg-success text-white rounded-pill px-3 py-1">1-Page A4 PDF</span>
                </div>

                <ol class="ps-3 d-flex flex-column gap-3 text-secondary small mb-4" style="line-height: 1.6;">
                    <li>
                        <strong class="text-dark">Download &amp; Print the A4 Form:</strong> Download <a href="registration-form.pdf" target="_blank" rel="noopener" class="fw-semibold text-success">registration-form.pdf</a> (formatted with 1-inch margins for clean A4 printing).
                    </li>
                    <li>
                        <strong class="text-dark">Tick Category &amp; Plan:</strong> Mark (✓) your category (Advocate, Agriculture/Vet, Bank, Business, Doctor, Govt, Hospital, Hotel, School, Service, Transport, or Other) and Plan.
                    </li>
                    <li>
                        <strong class="text-dark">Fill Contact &amp; Block Details:</strong> Write your Business/Person Name, fill the 10-digit Mobile &amp; WhatsApp boxes clearly, tick your Saran Block, and enter your full address &amp; PIN code.
                    </li>
                    <li>
                        <strong class="text-dark">Attach Supporting Documents (Optional):</strong> Attach a passport photo, visiting card, or registration/GST certificate copy and tick the attachment box.
                    </li>
                    <li>
                        <strong class="text-dark">Sign &amp; Seal:</strong> Sign in the Declaration section (with shop/office seal if available).
                    </li>
                    <li>
                        <strong class="text-dark">Submit the Filled Form:</strong> Hand it over to an authorized Saran Index field collector, or email a clear photo/scan to <a href="mailto:info@saranindex.com" class="fw-semibold">info@saranindex.com</a>.
                    </li>
                </ol>

                <div class="mt-auto d-flex flex-wrap gap-2">
                    <a href="registration-form.pdf" target="_blank" rel="noopener" class="btn btn-success rounded-pill px-4 fw-bold">
                        <i class="bi bi-download me-1"></i> Download A4 Registration Form (PDF)
                    </a>
                    <a href="contact" class="btn btn-outline-secondary rounded-pill px-3.5 fw-semibold">
                        <i class="bi bi-envelope me-1"></i> Contact Support
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Required Information Checklist -->
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-5 bg-white">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3 pb-3 border-bottom">
            <div>
                <h4 class="fw-bold font-heading text-dark mb-0"><i class="bi bi-list-check text-primary me-2"></i>Information Checklist for Registration</h4>
                <small class="text-muted">Keep these details handy for both online and offline submission</small>
            </div>
            <a href="pricing" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">
                View Plans (Free / Gold / Platinum) <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-3 small">
            <div class="col-md-4">
                <div class="p-3 rounded-3 bg-light border h-100">
                    <h6 class="fw-bold text-dark mb-2"><i class="bi bi-asterisk text-danger me-1"></i> Mandatory Fields</h6>
                    <ul class="list-unstyled mb-0 text-secondary d-flex flex-column gap-1.5">
                        <li><i class="bi bi-check-circle-fill text-success me-1.5"></i> Listing Category &amp; Sub-Category</li>
                        <li><i class="bi bi-check-circle-fill text-success me-1.5"></i> Business / Clinic / Person Name</li>
                        <li><i class="bi bi-check-circle-fill text-success me-1.5"></i> Active 10-digit Mobile Number</li>
                        <li><i class="bi bi-check-circle-fill text-success me-1.5"></i> Block Name &amp; Local Address</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3 rounded-3 bg-light border h-100">
                    <h6 class="fw-bold text-dark mb-2"><i class="bi bi-stars text-warning me-1"></i> Recommended Details</h6>
                    <ul class="list-unstyled mb-0 text-secondary d-flex flex-column gap-1.5">
                        <li><i class="bi bi-check2 text-primary me-1.5"></i> Hindi Name (for Hindi directory search)</li>
                        <li><i class="bi bi-check2 text-primary me-1.5"></i> WhatsApp Number &amp; Email ID</li>
                        <li><i class="bi bi-check2 text-primary me-1.5"></i> Key Services / Products &amp; Timings</li>
                        <li><i class="bi bi-check2 text-primary me-1.5"></i> Panchayat, Village &amp; 6-digit PIN Code</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3 rounded-3 bg-light border h-100">
                    <h6 class="fw-bold text-dark mb-2"><i class="bi bi-paperclip text-info me-1"></i> Optional Documents</h6>
                    <ul class="list-unstyled mb-0 text-secondary d-flex flex-column gap-1.5">
                        <li><i class="bi bi-check2 text-info me-1.5"></i> Shop / Clinic / Passport Photo</li>
                        <li><i class="bi bi-check2 text-info me-1.5"></i> GST / Udyam / License / Reg. No.</li>
                        <li><i class="bi bi-check2 text-info me-1.5"></i> Business Visiting Card</li>
                        <li><i class="bi bi-check2 text-info me-1.5"></i> Google Maps Link / Website</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom CTA -->
    <div class="p-4 rounded-4 text-white d-flex flex-column flex-md-row align-items-center justify-content-between gap-3" style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);">
        <div>
            <h5 class="fw-bold font-heading text-white mb-1">Need Assistance with Bulk or Institutional Registration?</h5>
            <p class="text-white-50 small mb-0">Schools, hospitals, panchayats, and associations can contact us directly at <strong>info@saranindex.com</strong>.</p>
        </div>
        <div class="d-flex gap-2 flex-shrink-0">
            <a href="registration-form.pdf" target="_blank" rel="noopener" class="btn btn-warning text-dark fw-bold rounded-pill px-4">
                <i class="bi bi-file-earmark-pdf me-1"></i> Print A4 Form
            </a>
            <a href="contact" class="btn btn-outline-light fw-semibold rounded-pill px-4">
                Contact Us
            </a>
        </div>
    </div>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
