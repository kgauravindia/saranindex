<?php
require_once __DIR__ . '/includes/auth.php';
checkAdminAuth();
require_once __DIR__ . '/../includes/functions.php';

$msg = '';
$msg_type = 'success';

if (isset($_GET['delete'])) {
    $delId = intval($_GET['delete']);
    if ($delId > 0 && deleteInMediaItem($delId)) {
        $msg = "Media item #{$delId} deleted.";
        $msg_type = 'warning';
    }
}

$editing = null;
if (isset($_GET['edit'])) {
    $editing = getInMediaById(intval($_GET['edit']));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $editId = !empty($_POST['id']) ? intval($_POST['id']) : null;
    $imagePath = trim($_POST['image_path'] ?? '');

    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'])) {
            $uploadDir = __DIR__ . '/../uploads/media/';
            if (!is_dir($uploadDir)) {
                @mkdir($uploadDir, 0755, true);
            }
            $fileName = 'media_' . time() . '_' . rand(100, 999) . '.' . $ext;
            if (move_uploaded_file($_FILES['image_file']['tmp_name'], $uploadDir . $fileName)) {
                $imagePath = 'uploads/media/' . $fileName;
            }
        }
    }

    $data = [
        'media_type' => $_POST['media_type'] ?? 'digital',
        'badge_en' => trim($_POST['badge_en'] ?? ''),
        'badge_hi' => trim($_POST['badge_hi'] ?? ''),
        'source_name' => trim($_POST['source_name'] ?? ''),
        'published_date' => trim($_POST['published_date'] ?? ''),
        'title_en' => trim($_POST['title_en'] ?? ''),
        'title_hi' => trim($_POST['title_hi'] ?? ''),
        'summary_en' => trim($_POST['summary_en'] ?? ''),
        'summary_hi' => trim($_POST['summary_hi'] ?? ''),
        'image_path' => $imagePath,
        'external_url' => trim($_POST['external_url'] ?? ''),
        'sort_order' => intval($_POST['sort_order'] ?? 0),
        'status' => $_POST['status'] ?? 'ACTIVE',
    ];

    if (empty($data['title_en']) && empty($data['title_hi'])) {
        $msg = "Please enter at least an English or Hindi title.";
        $msg_type = 'danger';
    } else {
        if (empty($data['title_en'])) $data['title_en'] = $data['title_hi'];
        if (saveInMediaItem($data, $editId)) {
            $msg = $editId ? "Media item #{$editId} updated successfully!" : "New media item added successfully!";
            $msg_type = 'success';
            $editing = null;
        } else {
            $msg = "Failed to save media item.";
            $msg_type = 'danger';
        }
    }
}

$items = getInMediaItems(false);
$header_title = "In Media & Press Coverage";
require_once __DIR__ . '/includes/header.php';
?>

<?php if (!empty($msg)): ?>
    <div class="alert alert-<?php echo $msg_type; ?> alert-dismissible fade show mb-4 shadow-sm border-0 rounded-3" role="alert">
        <i class="bi bi-info-circle-fill me-2"></i><?php echo htmlspecialchars($msg); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1">In Media &amp; Press Coverage</h4>
        <p class="text-muted small mb-0">Manage print media clippings, digital news links, social posts, and launch event photos shown on <code>/in-media</code>.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="../in-media" target="_blank" class="btn btn-outline-primary fw-bold px-3 py-2 rounded-3">
            <i class="bi bi-box-arrow-up-right me-1"></i> View /in-media
        </a>
        <?php if ($editing): ?>
            <a href="in_media.php" class="btn btn-outline-secondary fw-bold px-3 py-2 rounded-3">+ Add New Item</a>
        <?php endif; ?>
    </div>
</div>

<div class="row g-4">
    <!-- Add / Edit Form -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-3 p-4">
            <h5 class="fw-bold mb-3"><?php echo $editing ? "Edit Media Item #{$editing['id']}" : "Add New Media / News Item"; ?></h5>
            <form method="POST" enctype="multipart/form-data">
                <?php if ($editing): ?>
                    <input type="hidden" name="id" value="<?php echo intval($editing['id']); ?>">
                <?php endif; ?>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Media Type</label>
                        <select name="media_type" class="form-select form-select-sm">
                            <?php $curType = $editing['media_type'] ?? 'digital'; ?>
                            <option value="print" <?php echo $curType === 'print' ? 'selected' : ''; ?>>Print Media (Newspaper)</option>
                            <option value="digital" <?php echo $curType === 'digital' ? 'selected' : ''; ?>>Digital News / Article</option>
                            <option value="social" <?php echo $curType === 'social' ? 'selected' : ''; ?>>Social Media Post</option>
                            <option value="launch" <?php echo $curType === 'launch' ? 'selected' : ''; ?>>Launch &amp; Events</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Status</label>
                        <select name="status" class="form-select form-select-sm">
                            <?php $curSt = $editing['status'] ?? 'ACTIVE'; ?>
                            <option value="ACTIVE" <?php echo $curSt === 'ACTIVE' ? 'selected' : ''; ?>>ACTIVE</option>
                            <option value="INACTIVE" <?php echo $curSt === 'INACTIVE' ? 'selected' : ''; ?>>INACTIVE</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Media / Newspaper Name *</label>
                        <input type="text" name="source_name" class="form-control form-control-sm" placeholder="e.g. Dainik Jagran, Hulchal News 24" value="<?php echo htmlspecialchars($editing['source_name'] ?? ''); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Date</label>
                        <input type="text" name="published_date" class="form-control form-control-sm" placeholder="e.g. 25 Dec 2026" value="<?php echo htmlspecialchars($editing['published_date'] ?? date('d M Y')); ?>">
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-bold">Title (English) *</label>
                        <input type="text" name="title_en" class="form-control form-control-sm" placeholder="Headline in English" value="<?php echo htmlspecialchars($editing['title_en'] ?? ''); ?>" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold">Title (Hindi)</label>
                        <input type="text" name="title_hi" class="form-control form-control-sm" placeholder="हिंदी शीर्षक" value="<?php echo htmlspecialchars($editing['title_hi'] ?? ''); ?>">
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-bold">News / Media Link (URL)</label>
                        <input type="text" name="external_url" class="form-control form-control-sm" placeholder="https://..." value="<?php echo htmlspecialchars($editing['external_url'] ?? ''); ?>">
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-bold">Upload Print Clipping / Photo</label>
                        <input type="file" name="image_file" class="form-control form-control-sm" accept="image/*">
                        <div class="form-text small">Or paste image path/URL below:</div>
                        <input type="text" name="image_path" class="form-control form-control-sm mt-1" placeholder="assets/img/... or https://..." value="<?php echo htmlspecialchars($editing['image_path'] ?? ''); ?>">
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-bold">Summary (English)</label>
                        <textarea name="summary_en" rows="2" class="form-control form-control-sm"><?php echo htmlspecialchars($editing['summary_en'] ?? ''); ?></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold">Summary (Hindi)</label>
                        <textarea name="summary_hi" rows="2" class="form-control form-control-sm"><?php echo htmlspecialchars($editing['summary_hi'] ?? ''); ?></textarea>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control form-control-sm" value="<?php echo intval($editing['sort_order'] ?? (count($items) + 1)); ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Badge (EN)</label>
                        <input type="text" name="badge_en" class="form-control form-control-sm" placeholder="Auto" value="<?php echo htmlspecialchars($editing['badge_en'] ?? ''); ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Badge (HI)</label>
                        <input type="text" name="badge_hi" class="form-control form-control-sm" placeholder="Auto" value="<?php echo htmlspecialchars($editing['badge_hi'] ?? ''); ?>">
                    </div>

                    <div class="col-12 pt-2">
                        <button type="submit" class="btn btn-primary w-100 fw-bold rounded-3">
                            <i class="bi bi-save me-1"></i> <?php echo $editing ? 'Update Media Item' : 'Save Media Item'; ?>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Existing Items Table -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="bg-light">
                        <tr>
                            <th>#</th>
                            <th>Media / Title</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($items)): ?>
                            <tr><td colspan="5" class="text-center py-4 text-muted">No media items yet.</td></tr>
                        <?php else: foreach ($items as $it): ?>
                            <tr>
                                <td class="fw-bold text-muted"><?php echo intval($it['sort_order']); ?></td>
                                <td>
                                    <div class="fw-bold text-dark"><?php echo htmlspecialchars($it['title_en']); ?></div>
                                    <?php if (!empty($it['title_hi'])): ?>
                                        <div class="text-muted" style="font-size: 0.75rem;"><?php echo htmlspecialchars($it['title_hi']); ?></div>
                                    <?php endif; ?>
                                    <div class="text-primary" style="font-size: 0.75rem;">
                                        <?php echo htmlspecialchars($it['source_name']); ?> • <?php echo htmlspecialchars($it['published_date']); ?>
                                        <?php if (!empty($it['external_url'])): ?>
                                            • <a href="<?php echo htmlspecialchars($it['external_url']); ?>" target="_blank" class="text-decoration-underline">Link</a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td><span class="badge bg-primary-subtle text-primary"><?php echo htmlspecialchars($it['badge_en']); ?></span></td>
                                <td>
                                    <span class="badge <?php echo $it['status'] === 'ACTIVE' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary'; ?>">
                                        <?php echo $it['status']; ?>
                                    </span>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="in_media.php?edit=<?php echo intval($it['id']); ?>" class="btn btn-sm btn-outline-secondary" title="Edit"><i class="bi bi-pencil-square"></i></a>
                                    <a href="in_media.php?delete=<?php echo intval($it['id']); ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this media item?');" title="Delete"><i class="bi bi-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
