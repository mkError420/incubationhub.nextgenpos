<?php
/**
 * NextGen Farming Incubation Hub - Track Record Videos Manager
 */

require_once __DIR__ . '/auth.php';
requireAdminAuth();

$successMsg = '';
$errorMsg = '';
$editingVideo = null;

// Handle Delete
if (isset($_GET['delete_id'])) {
    $delId = (int)$_GET['delete_id'];
    if (deleteTrackRecordVideo($delId)) {
        header("Location: videos.php?deleted=1");
        exit;
    } else {
        $errorMsg = 'Failed to delete video.';
    }
}

// Handle Quick Status Toggle
if (isset($_GET['toggle_id'])) {
    $toggleId = (int)$_GET['toggle_id'];
    $existing = getTrackRecordVideoById($toggleId);
    if ($existing) {
        $existing['status'] = (($existing['status'] ?? 'Active') === 'Active') ? 'Draft' : 'Active';
        if (saveTrackRecordVideo($existing)) {
            header("Location: videos.php?saved=1");
            exit;
        }
    }
    $errorMsg = 'Could not update video status.';
}

// Handle Form Submission (Upload New or Edit Existing)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST) && empty($_FILES)) {
        $errorMsg = 'The uploaded video exceeds the server maximum POST size limit (' . ini_get('post_max_size') . ').';
    } elseif (isset($_POST['action']) && $_POST['action'] === 'save_video') {
        $editId = !empty($_POST['id']) ? (int)$_POST['id'] : null;
        $status = in_array($_POST['status'] ?? '', ['Active', 'Draft'], true) ? $_POST['status'] : 'Active';
        $sortOrder = (int)($_POST['sort_order'] ?? 0);

        if ($editId) {
            $existing = getTrackRecordVideoById($editId);
            if (!$existing) {
                $errorMsg = 'Video record not found.';
            } else {
                $videoData = [
                    'id'                => $editId,
                    'video_path'        => $existing['video_path'] ?? '',
                    'original_filename' => $existing['original_filename'] ?? '',
                    'mime_type'         => $existing['mime_type'] ?? 'video/mp4',
                    'file_size'         => (int)($existing['file_size'] ?? 0),
                    'status'            => $status,
                    'sort_order'        => $sortOrder,
                ];

                $hasNewFile = isset($_FILES['video_file']) && ($_FILES['video_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
                if ($hasNewFile) {
                    $uploadResult = processTrackRecordVideoUpload('video_file');
                    if (!$uploadResult['success']) {
                        $errorMsg = $uploadResult['error'];
                    } else {
                        $oldPath = $existing['video_path'] ?? '';
                        $videoData['video_path'] = $uploadResult['path'];
                        $videoData['original_filename'] = $uploadResult['original_filename'];
                        $videoData['mime_type'] = $uploadResult['mime_type'];
                        $videoData['file_size'] = $uploadResult['file_size'];
                        if (saveTrackRecordVideo($videoData)) {
                            if ($oldPath && $oldPath !== $videoData['video_path']) {
                                deleteTrackRecordVideoFile($oldPath);
                            }
                            header("Location: videos.php?saved=1");
                            exit;
                        } else {
                            deleteTrackRecordVideoFile($uploadResult['path']);
                            $errorMsg = 'Could not save updated video. Verify database or fallback-file permissions.';
                        }
                    }
                } else {
                    if (saveTrackRecordVideo($videoData)) {
                        header("Location: videos.php?saved=1");
                        exit;
                    } else {
                        $errorMsg = 'Could not update video settings.';
                    }
                }
            }
        } else {
            $uploadResult = processTrackRecordVideoUpload('video_file');
            if (!$uploadResult['success']) {
                $errorMsg = $uploadResult['error'];
            } else {
                $videoData = [
                    'id'                => null,
                    'video_path'        => $uploadResult['path'],
                    'original_filename' => $uploadResult['original_filename'],
                    'mime_type'         => $uploadResult['mime_type'],
                    'file_size'         => $uploadResult['file_size'],
                    'status'            => $status,
                    'sort_order'        => $sortOrder,
                ];
                if (saveTrackRecordVideo($videoData)) {
                    header("Location: videos.php?saved=1");
                    exit;
                } else {
                    deleteTrackRecordVideoFile($uploadResult['path']);
                    $errorMsg = 'Could not save uploaded video. Verify database or fallback-file permissions.';
                }
            }
        }
    }
}

if (isset($_GET['edit_id'])) {
    $editingVideo = getTrackRecordVideoById((int)$_GET['edit_id']);
}

$videos = getTrackRecordVideos(false);

if (!function_exists('formatVideoBytes')) {
    function formatVideoBytes($bytes) {
        $bytes = (int)$bytes;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1) . ' KB';
        }
        return $bytes . ' B';
    }
}

renderAdminHeader('videos', 'Track Record Videos Manager', 'Track Record Videos');
?>

<div class="max-w-6xl">

    <!-- Page Header Bar -->
    <div class="mb-6 bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Track Record Videos</h1>
            <p class="text-xs text-slate-500 mt-0.5">Upload videos from your device to display directly under "The Track Record" section on the Home page (no tagline or headline shown).</p>
        </div>
        <div class="flex items-center space-x-2">
            <button type="button" id="toggle-form-btn" class="inline-flex items-center px-3.5 py-2 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold shadow-sm transition">
                <i class="fa-solid fa-cloud-arrow-up mr-1.5"></i> Upload Video
            </button>
            <a href="../index.php#track-record" target="_blank" class="inline-flex items-center px-3.5 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold border border-slate-300 transition">
                <i class="fa-solid fa-arrow-up-right-from-square mr-1.5 text-slate-500"></i> View on Home Page
            </a>
        </div>
    </div>

    <!-- Alert Notifications -->
    <?php if (isset($_GET['saved'])): ?>
        <div class="alert-box mb-6 p-4 rounded-lg bg-emerald-50 border border-emerald-300 text-emerald-900 text-xs flex items-center justify-between shadow-sm">
            <div class="flex items-center space-x-2">
                <i class="fa-solid fa-circle-check text-emerald-600 text-base"></i>
                <span class="font-bold">Video saved successfully and synced with the Home page.</span>
            </div>
            <button type="button" class="alert-close-btn text-emerald-700 hover:text-emerald-950"><i class="fa-solid fa-xmark"></i></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['deleted'])): ?>
        <div class="alert-box mb-6 p-4 rounded-lg bg-red-50 border border-red-300 text-red-900 text-xs flex items-center justify-between shadow-sm">
            <div class="flex items-center space-x-2">
                <i class="fa-solid fa-trash text-red-600 text-base"></i>
                <span class="font-bold">Video has been deleted from the website and server storage.</span>
            </div>
            <button type="button" class="alert-close-btn text-red-700 hover:text-red-950"><i class="fa-solid fa-xmark"></i></button>
        </div>
    <?php endif; ?>

    <?php if ($errorMsg): ?>
        <div class="alert-box mb-6 p-4 rounded-lg bg-red-50 border border-red-300 text-red-900 text-xs flex items-center justify-between shadow-sm">
            <div class="flex items-center space-x-2">
                <i class="fa-solid fa-circle-exclamation text-red-600 text-base"></i>
                <span class="font-bold"><?= htmlspecialchars($errorMsg) ?></span>
            </div>
            <button type="button" class="alert-close-btn text-red-700 hover:text-red-950"><i class="fa-solid fa-xmark"></i></button>
        </div>
    <?php endif; ?>

    <!-- Upload / Edit Form Card -->
    <div id="video-form-container" class="<?= ($editingVideo || $errorMsg) ? '' : 'hidden' ?> mb-8 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
            <h2 class="text-sm font-bold text-slate-800 flex items-center">
                <i class="fa-solid fa-video mr-2 text-emerald-700"></i>
                <?= $editingVideo ? 'Edit Video Settings' : 'Upload New Video from Device' ?>
            </h2>
            <button type="button" id="close-form-btn" class="text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form method="POST" action="videos.php" enctype="multipart/form-data" class="p-6 space-y-5">
            <input type="hidden" name="action" value="save_video">
            <?php if ($editingVideo): ?>
                <input type="hidden" name="id" value="<?= (int)$editingVideo['id'] ?>">
            <?php endif; ?>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">
                        <?= $editingVideo ? 'Replace Video File (Optional)' : 'Select Video File from Device *' ?>
                    </label>
                    <input type="file" name="video_file" accept="video/mp4,video/webm,video/ogg,video/quicktime,.mp4,.webm,.ogg,.ogv,.mov,.m4v" <?= $editingVideo ? '' : 'required' ?>
                           class="w-full text-xs text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 border border-slate-300 rounded-lg p-1.5 bg-slate-50">
                    <p class="text-[11px] text-slate-500 mt-1.5">Supported formats: MP4, WEBM, OGG, MOV, M4V (max 100MB). No tagline or headline will be displayed on the Home page.</p>
                    <?php if ($editingVideo && !empty($editingVideo['original_filename'])): ?>
                        <p class="text-[11px] text-slate-600 mt-1">Current file: <span class="font-semibold"><?= htmlspecialchars($editingVideo['original_filename']) ?></span> (<?= formatVideoBytes($editingVideo['file_size'] ?? 0) ?>)</p>
                    <?php endif; ?>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-1 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Visibility Status</label>
                        <select name="status" class="w-full px-3 py-2 text-xs bg-white border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-600">
                            <option value="Active" <?= ($editingVideo['status'] ?? 'Active') === 'Active' ? 'selected' : '' ?>>Active (Visible on Home)</option>
                            <option value="Draft" <?= ($editingVideo['status'] ?? '') === 'Draft' ? 'selected' : '' ?>>Draft (Hidden)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Display Order</label>
                        <input type="number" name="sort_order" value="<?= (int)($editingVideo['sort_order'] ?? (count($videos) + 1)) ?>" min="0"
                               class="w-full px-3 py-2 text-xs bg-white border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-600">
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-100">
                <?php if ($editingVideo): ?>
                    <a href="videos.php" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:text-slate-900">Cancel Edit</a>
                <?php endif; ?>
                <button type="submit" class="px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-lg shadow-sm transition">
                    <i class="fa-solid fa-save mr-1.5"></i> <?= $editingVideo ? 'Update Video' : 'Upload & Publish Video' ?>
                </button>
            </div>
        </form>
    </div>

    <!-- Uploaded Videos List -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
            <h2 class="text-sm font-bold text-slate-800">
                Uploaded Videos (<?= count($videos) ?>)
            </h2>
            <span class="text-[11px] text-slate-500">Displayed in ascending order under "The Track Record"</span>
        </div>

        <?php if (empty($videos)): ?>
            <div class="p-12 text-center">
                <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3 text-xl">
                    <i class="fa-solid fa-film"></i>
                </div>
                <p class="text-sm font-bold text-slate-700">No videos uploaded yet</p>
                <p class="text-xs text-slate-500 mt-1">Click "Upload Video" above to add videos from your device.</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 p-6">
                <?php foreach ($videos as $vid): ?>
                    <?php
                    $vidUrl = '../' . ltrim($vid['video_path'] ?? '', '/');
                    $isActive = ($vid['status'] ?? 'Active') === 'Active';
                    ?>
                    <div class="rounded-xl border border-slate-200 bg-slate-50/60 overflow-hidden flex flex-col justify-between shadow-sm">
                        <div class="aspect-video bg-slate-950 relative">
                            <video class="w-full h-full object-cover" controls preload="metadata" playsinline>
                                <source src="<?= htmlspecialchars($vidUrl) ?>" type="<?= htmlspecialchars($vid['mime_type'] ?? 'video/mp4') ?>">
                            </video>
                        </div>

                        <div class="p-4 space-y-3">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-bold text-slate-800 truncate pr-2" title="<?= htmlspecialchars($vid['original_filename'] ?? '') ?>">
                                    <?= htmlspecialchars($vid['original_filename'] ?: basename($vid['video_path'] ?? 'video.mp4')) ?>
                                </span>
                                <span class="shrink-0 inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold <?= $isActive ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' ?>">
                                    <?= htmlspecialchars($vid['status'] ?? 'Active') ?>
                                </span>
                            </div>

                            <div class="flex items-center justify-between text-[11px] text-slate-500">
                                <span>Order: <strong class="text-slate-700">#<?= (int)($vid['sort_order'] ?? 0) ?></strong></span>
                                <span>Size: <strong class="text-slate-700"><?= formatVideoBytes($vid['file_size'] ?? 0) ?></strong></span>
                            </div>

                            <div class="pt-3 border-t border-slate-200 flex items-center justify-between gap-2">
                                <a href="videos.php?toggle_id=<?= (int)$vid['id'] ?>" class="px-2.5 py-1.5 bg-white hover:bg-slate-100 text-slate-700 font-semibold text-[11px] rounded border border-slate-300 transition">
                                    <?= $isActive ? 'Set Draft' : 'Set Active' ?>
                                </a>
                                <div class="flex items-center space-x-1.5">
                                    <a href="videos.php?edit_id=<?= (int)$vid['id'] ?>" class="px-2.5 py-1.5 bg-white hover:bg-slate-100 text-slate-700 font-semibold text-[11px] rounded border border-slate-300 transition">
                                        <i class="fa-solid fa-pen text-[10px] mr-1"></i> Edit
                                    </a>
                                    <a href="videos.php?delete_id=<?= (int)$vid['id'] ?>" onclick="return confirm('Delete this video permanently?');" class="px-2.5 py-1.5 bg-red-50 hover:bg-red-100 text-red-700 font-semibold text-[11px] rounded border border-red-200 transition">
                                        <i class="fa-solid fa-trash text-[10px]"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggleBtn = document.getElementById('toggle-form-btn');
    const closeBtn = document.getElementById('close-form-btn');
    const container = document.getElementById('video-form-container');

    if (toggleBtn && container) {
        toggleBtn.addEventListener('click', function() {
            container.classList.remove('hidden');
            container.scrollIntoView({ behavior: 'smooth' });
        });
    }

    if (closeBtn && container) {
        closeBtn.addEventListener('click', function() {
            container.classList.add('hidden');
        });
    }
});
</script>

<?php renderAdminFooter(); ?>
