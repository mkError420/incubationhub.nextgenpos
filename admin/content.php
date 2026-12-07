<?php
/**
 * NextGen Farming Incubation Hub - Multi-Page Content CMS (Normal & Classic Style)
 */

require_once __DIR__ . '/auth.php';
requireAdminAuth();

$successMsg = '';
$errorMsg = '';

// Handle form submission to update settings
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'save_content') {
    $allowedFields = [
        // Brand & Identity
        'site_name', 'site_logo', 'login_logo',
        // Home & Announcement
        'hero_tagline', 'hero_title_main', 'hero_title_highlight', 'hero_subtitle', 'hero_description',
        'hero_banner_text', 'hero_banner_badge', 'hero_banner_link',
        'metric_members', 'metric_members_suffix', 'metric_members_desc',
        'metric_ventures', 'metric_ventures_suffix', 'metric_ventures_desc',
        'metric_capital', 'metric_organizers', 'metric_organizers_suffix', 'metric_organizers_desc',
        'contact_email', 'contact_phone', 'contact_address', 'admissions_email', 'investors_email',
        'contact_page_badge', 'contact_page_title', 'contact_page_desc',
        'contact_form_title', 'contact_form_step1', 'contact_form_step2', 'contact_form_step3',
        'contact_submit_label', 'contact_privacy_note',
        'contact_response_title', 'contact_response_time', 'contact_response_desc',
        'contact_office_title', 'contact_inboxes_title',

        // Programs Page Content
        'programs_badge', 'programs_title', 'programs_desc',
        'programs_tracks_badge', 'programs_tracks_title', 'programs_tracks_desc',
        'programs_curriculum_badge', 'programs_curriculum_title', 'programs_curriculum_desc',
        'programs_faq_badge', 'programs_faq_title',
        'curriculum_phase1_weeks', 'curriculum_phase1_title', 'curriculum_phase1_desc',
        'curriculum_phase2_weeks', 'curriculum_phase2_title', 'curriculum_phase2_desc',
        'curriculum_phase3_weeks', 'curriculum_phase3_title', 'curriculum_phase3_desc',
        'curriculum_phase4_weeks', 'curriculum_phase4_title', 'curriculum_phase4_desc',
        'faq1_q', 'faq1_a', 'faq2_q', 'faq2_a', 'faq3_q', 'faq3_a', 'faq4_q', 'faq4_a',

        // Core Offerings Page Content
        'offerings_badge', 'offerings_title_main', 'offerings_title_highlight', 'offerings_desc',
        'offerings_hero_primary_text', 'offerings_hero_primary_url',
        'offerings_hero_secondary_text', 'offerings_hero_secondary_url',
        'offerings_stats_label', 'offerings_stats_status',
        'offerings_directory_badge', 'offerings_directory_title', 'offerings_directory_desc',
        'offering_stat1_num', 'offering_stat1_desc',
        'offering_stat2_num', 'offering_stat2_desc',
        'offering_stat3_num', 'offering_stat3_desc',
        'offering_stat4_num', 'offering_stat4_desc',
        'offerings_matrix_badge', 'offerings_matrix_title', 'offerings_matrix_subtitle',
        'offerings_matrix_col0', 'offerings_matrix_col1', 'offerings_matrix_col2', 'offerings_matrix_col3', 'offerings_matrix_col4',
        'offering_faq1_q', 'offering_faq1_a',
        'offering_faq2_q', 'offering_faq2_a',
        'offering_faq3_q', 'offering_faq3_a',
        'offerings_faq_badge', 'offerings_faq_title',

        // Networking Page Content
        'networking_badge', 'networking_title_main', 'networking_title_highlight', 'networking_desc',
        'networking_hero_primary_text', 'networking_hero_primary_url',
        'networking_hero_secondary_text', 'networking_hero_secondary_url',
        'networking_directory_badge', 'networking_directory_title', 'networking_directory_desc',
        'networking_nodes_badge', 'networking_nodes_title', 'networking_nodes_desc',
        'networking_cta_badge', 'networking_cta_title', 'networking_cta_desc',
        'networking_cta1_text', 'networking_cta1_url',
        'networking_cta2_text', 'networking_cta2_url',
        'networking_cta3_text', 'networking_cta3_url',
        'network_nodes_json',
        'network_stat1_num', 'network_stat1_label', 'network_stat1_desc',
        'network_stat2_num', 'network_stat2_label', 'network_stat2_desc',
        'network_stat3_num', 'network_stat3_label', 'network_stat3_desc',
        'network_stat4_num', 'network_stat4_label', 'network_stat4_desc',

        // About Us Page Content
        'about_hero_badge', 'about_hero_title_main', 'about_hero_title_highlight', 'about_hero_desc',
        'about_collage_image1_alt', 'about_collage_image2_alt', 'about_collage_image3_alt',
        'about_context_badge', 'about_context_title', 'about_context_p1', 'about_context_p2',
        'about_bottle1_title', 'about_bottle1_desc', 'about_bottle1_icon',
        'about_bottle2_title', 'about_bottle2_desc', 'about_bottle2_icon',
        'about_bottle3_title', 'about_bottle3_desc', 'about_bottle3_icon',
        'about_bottle4_title', 'about_bottle4_desc', 'about_bottle4_icon',
        'about_flywheel_badge', 'about_flywheel_title',
        'about_flywheel1_title', 'about_flywheel1_desc',
        'about_flywheel2_title', 'about_flywheel2_desc',
        'about_flywheel3_title', 'about_flywheel3_desc',
        'about_flywheel4_title', 'about_flywheel4_desc',
        'about_pillars_badge', 'about_pillars_title', 'about_pillars_subtitle',
        'about_pillar1_title', 'about_pillar1_desc', 'about_pillar1_icon',
        'about_pillar2_title', 'about_pillar2_desc', 'about_pillar2_icon',
        'about_pillar3_title', 'about_pillar3_desc', 'about_pillar3_icon',
        'about_pillar4_title', 'about_pillar4_desc', 'about_pillar4_icon',
        'about_team_badge', 'about_team_title', 'about_team_subtitle',
        'about_programs_badge', 'about_programs_title', 'about_programs_desc',
        'about_leader1_name', 'about_leader1_role', 'about_leader1_initials', 'about_leader1_bio',
        'about_leader2_name', 'about_leader2_role', 'about_leader2_initials', 'about_leader2_bio',
        'about_leader3_name', 'about_leader3_role', 'about_leader3_initials', 'about_leader3_bio',
        'about_leader4_name', 'about_leader4_role', 'about_leader4_initials', 'about_leader4_bio',
    ];

    $updates = [];
    foreach ($allowedFields as $f) {
        if (isset($_POST[$f])) {
            $updates[$f] = trim($_POST[$f]);
        }
    }

    $aboutImagesToDelete = [];
    $newAboutImageFiles = [];
    $aboutImageUploadError = false;
    $aboutImageTypes = [
        'jpg' => IMAGETYPE_JPEG,
        'jpeg' => IMAGETYPE_JPEG,
        'png' => IMAGETYPE_PNG,
        'webp' => IMAGETYPE_WEBP,
    ];
    $aboutUploadDir = __DIR__ . '/../assets/uploads/about/';

    for ($imageIndex = 1; $imageIndex <= 3; $imageIndex++) {
        $imageKey = "about_collage_image{$imageIndex}";
        $currentImage = getSiteSetting($imageKey, '');
        $upload = $_FILES[$imageKey] ?? null;

        if (!empty($_POST["remove_{$imageKey}"])) {
            $updates[$imageKey] = '';
            $aboutImagesToDelete[] = $currentImage;
        }

        if (!is_array($upload)) {
            continue;
        }

        $fileError = $upload['error'] ?? null;
        if ($fileError === UPLOAD_ERR_NO_FILE) {
            continue;
        }
        if (!is_int($fileError) || !is_string($upload['name'] ?? null) || !is_string($upload['tmp_name'] ?? null) || !is_int($upload['size'] ?? null)) {
            $errorMsg = 'The uploaded About page image data was invalid.';
            $aboutImageUploadError = true;
            break;
        }

        $ext = strtolower(pathinfo($upload['name'], PATHINFO_EXTENSION));
        $imageInfo = $upload['tmp_name'] !== '' ? @getimagesize($upload['tmp_name']) : false;
        $isValidImage = isset($aboutImageTypes[$ext])
            && is_array($imageInfo)
            && ($imageInfo[2] ?? null) === $aboutImageTypes[$ext];

        if ($fileError !== UPLOAD_ERR_OK) {
            $errorMsg = 'Could not upload About page image ' . $imageIndex . '. Please try again.';
            $aboutImageUploadError = true;
            break;
        }
        if (!$isValidImage || $upload['size'] > 5 * 1024 * 1024) {
            $errorMsg = 'About page images must be valid JPG, PNG, or WebP files up to 5MB.';
            $aboutImageUploadError = true;
            break;
        }
        if (!is_dir($aboutUploadDir) && !mkdir($aboutUploadDir, 0775, true) && !is_dir($aboutUploadDir)) {
            $errorMsg = 'Could not create the About page image upload folder.';
            $aboutImageUploadError = true;
            break;
        }

        $safeFileName = 'about_' . $imageIndex . '_' . time() . '_' . substr(md5(uniqid(mt_rand(), true)), 0, 8) . '.' . $ext;
        $destination = $aboutUploadDir . $safeFileName;
        if (!move_uploaded_file($upload['tmp_name'], $destination)) {
            $errorMsg = 'Could not save About page image ' . $imageIndex . '. Please check upload-folder permissions.';
            $aboutImageUploadError = true;
            break;
        }

        $newAboutImageFiles[] = $destination;
        if ($currentImage !== '') {
            $aboutImagesToDelete[] = $currentImage;
        }
        $updates[$imageKey] = 'assets/uploads/about/' . $safeFileName;
    }

    // Process editable regional network nodes
    if (isset($_POST['network_nodes_present'])) {
        $cleanNetworkNodes = [];
        if (isset($_POST['network_nodes']) && is_array($_POST['network_nodes'])) {
            foreach ($_POST['network_nodes'] as $node) {
                if (!is_array($node)) continue;
                $title = trim($node['title'] ?? '');
                if ($title === '') continue;
                $cleanNetworkNodes[] = [
                    'title' => $title,
                    'tagline' => trim($node['tagline'] ?? ''),
                    'description' => trim($node['description'] ?? ''),
                    'location' => trim($node['location'] ?? ''),
                    'icon' => trim($node['icon'] ?? 'fa-location-dot'),
                ];
            }
        }
        $updates['network_nodes_json'] = json_encode($cleanNetworkNodes, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    // Process dynamic Stakeholder Capability Matrix rows
    if (isset($_POST['matrix_rows']) && is_array($_POST['matrix_rows'])) {
        $cleanMatrixRows = [];
        foreach ($_POST['matrix_rows'] as $r) {
            $title = trim($r['title'] ?? '');
            if ($title === '') continue;
            $cleanMatrixRows[] = [
                'title'      => $title,
                'icon'       => trim($r['icon'] ?? 'fa-solid fa-cube text-agro-600'),
                'col1'       => trim($r['col1'] ?? ''),
                'col1_check' => !empty($r['col1_check']) ? 1 : 0,
                'col2'       => trim($r['col2'] ?? ''),
                'col2_check' => !empty($r['col2_check']) ? 1 : 0,
                'col3'       => trim($r['col3'] ?? ''),
                'col3_check' => !empty($r['col3_check']) ? 1 : 0,
                'col4'       => trim($r['col4'] ?? ''),
                'col4_check' => !empty($r['col4_check']) ? 1 : 0,
            ];
        }
        $updates['offerings_matrix_json'] = json_encode($cleanMatrixRows, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    // Process dynamic team members with photo upload
    if (!$aboutImageUploadError && isset($_POST['advisors']) && is_array($_POST['advisors'])) {
        $cleanAdvisors = [];
        $targetUploadDir = __DIR__ . '/../assets/uploads/team/';
        if (!is_dir($targetUploadDir)) {
            @mkdir($targetUploadDir, 0777, true);
        }
        $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

        foreach ($_POST['advisors'] as $key => $adv) {
            $name = trim($adv['name'] ?? '');
            if ($name === '') continue;

            $existingImage = trim($adv['existing_image'] ?? '');
            $imagePath = $existingImage;

            // Remove photo request
            if (!empty($adv['remove_image'])) {
                if ($imagePath && strpos($imagePath, 'assets/uploads/team/') === 0) {
                    $oldFullPath = __DIR__ . '/../' . $imagePath;
                    if (file_exists($oldFullPath)) {
                        @unlink($oldFullPath);
                    }
                }
                $imagePath = '';
            }

            // File upload handling
            $fileKey = 'advisor_image_' . $key;
            if (isset($_FILES[$fileKey]) && $_FILES[$fileKey]['error'] === UPLOAD_ERR_OK) {
                $fileTmp = $_FILES[$fileKey]['tmp_name'];
                $origName = $_FILES[$fileKey]['name'];
                $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));

                if (in_array($ext, $allowedExts) && $_FILES[$fileKey]['size'] <= 5 * 1024 * 1024) {
                    $safeFileName = 'advisor_' . time() . '_' . substr(md5(uniqid(mt_rand(), true)), 0, 8) . '.' . $ext;
                    $destPath = $targetUploadDir . $safeFileName;
                    if (move_uploaded_file($fileTmp, $destPath)) {
                        // Delete previous uploaded photo if it existed
                        if ($imagePath && strpos($imagePath, 'assets/uploads/team/') === 0) {
                            $oldFullPath = __DIR__ . '/../' . $imagePath;
                            if (file_exists($oldFullPath)) {
                                @unlink($oldFullPath);
                            }
                        }
                        $imagePath = 'assets/uploads/team/' . $safeFileName;
                    }
                }
            }

            $initials = trim($adv['initials'] ?? '');
            if ($initials === '') {
                $parts = preg_split('/\s+/', $name);
                if (count($parts) >= 2) {
                    $initials = strtoupper(substr($parts[0], 0, 1) . substr(end($parts), 0, 1));
                } else {
                    $initials = strtoupper(substr($name, 0, 2));
                }
            }

            $cleanAdvisors[] = [
                'id'       => is_numeric($key) ? (int)$key : time(),
                'name'     => $name,
                'role'     => trim($adv['role'] ?? ''),
                'initials' => $initials,
                'bio'      => trim($adv['bio'] ?? ''),
                'image'    => $imagePath,
                'color'    => trim($adv['color'] ?? 'from-agro-700 to-agro-900 text-white'),
            ];
        }

        $updates['about_advisors_json'] = json_encode($cleanAdvisors, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        // Keep individual leader keys synced for backward compatibility
        for ($i = 1; $i <= 4; $i++) {
            $idx = $i - 1;
            if (isset($cleanAdvisors[$idx])) {
                $updates["about_leader{$i}_name"] = $cleanAdvisors[$idx]['name'];
                $updates["about_leader{$i}_role"] = $cleanAdvisors[$idx]['role'];
                $updates["about_leader{$i}_initials"] = $cleanAdvisors[$idx]['initials'];
                $updates["about_leader{$i}_bio"] = $cleanAdvisors[$idx]['bio'];
            }
        }
    }

    if (!$aboutImageUploadError && updateSiteSettings($updates)) {
        foreach (array_unique($aboutImagesToDelete) as $oldImage) {
            if (strpos($oldImage, 'assets/uploads/about/') === 0 && strpos($oldImage, '..') === false) {
                $oldFullPath = __DIR__ . '/../' . $oldImage;
                if (is_file($oldFullPath) && basename($oldFullPath) !== 'index.html') {
                    unlink($oldFullPath);
                }
            }
        }
        $successMsg = 'Content across selected pages has been successfully published live!';
    } else {
        foreach ($newAboutImageFiles as $newImage) {
            if (is_file($newImage)) {
                unlink($newImage);
            }
        }
        if (!$aboutImageUploadError) {
            $errorMsg = 'Could not save some settings. Verify database connectivity or fallback-file permissions.';
        }
    }
}

$settings = getAllSiteSettings();
$activeTab = $_GET['tab'] ?? 'home';

renderAdminHeader('content', 'Website Content CMS', 'Content CMS');
?>

<div class="max-w-5xl">
    
    <!-- Page Title & Quick Links -->
    <div class="mb-6 bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Multi-Page Content & CMS Settings</h1>
            <p class="text-xs text-slate-500 mt-0.5">Edit live hero banners, curriculum schedules, FAQs, and capability statistics across all public pages.</p>
        </div>
        <div class="flex items-center space-x-2">
            <a href="../about.php" target="_blank" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold border border-slate-300 transition">
                About Us
            </a>
            <a href="../programs.php" target="_blank" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold border border-slate-300 transition">
                Programs
            </a>
            <a href="../offerings.php" target="_blank" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold border border-slate-300 transition">
                Offerings
            </a>
            <a href="../networking.php" target="_blank" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold border border-slate-300 transition">
                Networking
            </a>
            <a href="../contact.php" target="_blank" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold border border-slate-300 transition">
                Contact
            </a>
        </div>
    </div>

    <!-- Alert Notifications -->
    <?php if ($successMsg): ?>
        <div class="alert-box mb-6 p-4 rounded-lg bg-emerald-50 border border-emerald-300 text-emerald-900 text-xs flex items-center justify-between shadow-sm">
            <div class="flex items-center space-x-2">
                <i class="fa-solid fa-circle-check text-emerald-600 text-base"></i>
                <span class="font-bold"><?= htmlspecialchars($successMsg) ?></span>
            </div>
            <button type="button" class="alert-close-btn text-emerald-700 hover:text-emerald-950">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    <?php endif; ?>

    <?php if ($errorMsg): ?>
        <div class="alert-box mb-6 p-4 rounded-lg bg-red-50 border border-red-300 text-red-900 text-xs flex items-center justify-between shadow-sm">
            <div class="flex items-center space-x-2">
                <i class="fa-solid fa-circle-exclamation text-red-600 text-base"></i>
                <span class="font-bold"><?= htmlspecialchars($errorMsg) ?></span>
            </div>
            <button type="button" class="alert-close-btn text-red-700 hover:text-red-950">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    <?php endif; ?>

    <!-- Navigation Tabs -->
    <div class="flex flex-wrap items-center gap-2 mb-6 border-b border-slate-200 pb-3 text-xs">
        <button type="button" data-tab-target="tab-home" class="cms-tab-btn px-4 py-2 rounded-lg font-bold border transition <?= $activeTab === 'home' ? 'bg-emerald-700 text-white border-emerald-700 shadow-sm' : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-50' ?>">
            <i class="fa-solid fa-house mr-1.5"></i> Homepage & Contact
        </button>
        <button type="button" data-tab-target="tab-about" class="cms-tab-btn px-4 py-2 rounded-lg font-bold border transition <?= $activeTab === 'about' ? 'bg-emerald-700 text-white border-emerald-700 shadow-sm' : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-50' ?>">
            <i class="fa-solid fa-compass mr-1.5"></i> About Us Page
        </button>
        <button type="button" data-tab-target="tab-programs" class="cms-tab-btn px-4 py-2 rounded-lg font-bold border transition <?= $activeTab === 'programs' ? 'bg-emerald-700 text-white border-emerald-700 shadow-sm' : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-50' ?>">
            <i class="fa-solid fa-rocket mr-1.5"></i> Programs Page (Curriculum & FAQs)
        </button>
        <button type="button" data-tab-target="tab-offerings" class="cms-tab-btn px-4 py-2 rounded-lg font-bold border transition <?= $activeTab === 'offerings' ? 'bg-emerald-700 text-white border-emerald-700 shadow-sm' : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-50' ?>">
            <i class="fa-solid fa-layer-group mr-1.5"></i> Core Offerings Page
        </button>
        <button type="button" data-tab-target="tab-networking" class="cms-tab-btn px-4 py-2 rounded-lg font-bold border transition <?= $activeTab === 'networking' ? 'bg-emerald-700 text-white border-emerald-700 shadow-sm' : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-50' ?>">
            <i class="fa-solid fa-network-wired mr-1.5"></i> Networking Page
        </button>
    </div>

    <form method="POST" action="content.php" enctype="multipart/form-data" class="space-y-6">
        <input type="hidden" name="action" value="save_content">

        <!-- ======================================================== -->
        <!-- TAB 1: HOMEPAGE, ANNOUNCEMENTS, METRICS, CONTACT -->
        <!-- ======================================================== -->
        <div id="tab-home" class="cms-tab-pane <?= $activeTab === 'home' ? '' : 'hidden' ?> space-y-6">
            
            <!-- Brand & Logos Quick Management Banner -->
            <div class="bg-gradient-to-r from-emerald-950 via-agro-900 to-slate-900 p-4 sm:p-5 rounded-xl border border-emerald-800/80 text-white shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center space-x-3.5">
                    <div class="w-10 h-10 rounded-lg bg-emerald-500/20 border border-emerald-400/30 text-emerald-300 flex items-center justify-center text-lg shrink-0">
                        <i class="fa-solid fa-palette"></i>
                    </div>
                    <div>
                        <div class="flex items-center space-x-2">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-emerald-300">Brand Logos & Identity Management</h3>
                            <span class="text-[10px] px-2 py-0.5 rounded font-mono font-bold bg-emerald-900/80 text-emerald-200 border border-emerald-700/60">
                                <?= !empty($settings['site_logo']) ? 'Custom Logo Live' : 'Default Brand' ?>
                            </span>
                        </div>
                        <p class="text-[11px] text-slate-300 mt-0.5">Customize the dynamic logo displayed on the website header navbar, footer, admin sidebar, and login page.</p>
                    </div>
                </div>
                <div class="flex items-center space-x-2 shrink-0">
                    <a href="settings.php" class="px-4 py-2 rounded-lg bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold text-xs shadow-md transition flex items-center">
                        <i class="fa-solid fa-gear mr-1.5"></i> Manage Logos in Settings &rarr;
                    </a>
                </div>
            </div>

            <!-- 1. Top Announcement Strip -->
            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
                <div class="flex items-center space-x-2.5 pb-3 border-b border-slate-200">
                    <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-bullhorn"></i>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Top Notification Strip</h2>
                        <p class="text-[11px] text-slate-500">Banner displayed across the top header of all public pages.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Badge Tag</label>
                        <input type="text" name="hero_banner_badge" value="<?= htmlspecialchars($settings['hero_banner_badge'] ?? 'New Call') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-emerald-600">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Announcement Message</label>
                        <input type="text" name="hero_banner_text" value="<?= htmlspecialchars($settings['hero_banner_text'] ?? '') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-emerald-600">
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Banner Link Target</label>
                        <input type="text" name="hero_banner_link" value="<?= htmlspecialchars($settings['hero_banner_link'] ?? '') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs font-mono text-slate-900 focus:outline-none focus:border-emerald-600">
                    </div>
                </div>
            </div>

            <!-- 2. Home Hero Section -->
            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
                <div class="flex items-center space-x-2.5 pb-3 border-b border-slate-200">
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-desktop"></i>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Homepage Hero Section</h2>
                        <p class="text-[11px] text-slate-500">Headlines, taglines, and core proposition on index.php.</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Hero Pill Tagline</label>
                        <input type="text" name="hero_tagline" value="<?= htmlspecialchars($settings['hero_tagline'] ?? '') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-emerald-600">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Main Headline Part 1</label>
                            <input type="text" name="hero_title_main" value="<?= htmlspecialchars($settings['hero_title_main'] ?? '') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-emerald-600">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Headline Part 2 (Green Highlight)</label>
                            <input type="text" name="hero_title_highlight" value="<?= htmlspecialchars($settings['hero_title_highlight'] ?? '') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-emerald-600">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Hero Subtitle</label>
                        <input type="text" name="hero_subtitle" value="<?= htmlspecialchars($settings['hero_subtitle'] ?? '') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-emerald-600">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Full Value Proposition Description</label>
                        <textarea name="hero_description" rows="3" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-emerald-600 leading-relaxed"><?= htmlspecialchars($settings['hero_description'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>

            <!-- 3. Verified Impact & Track Record Metrics -->
            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
                <div class="flex items-center space-x-2.5 pb-3 border-b border-slate-200">
                    <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-chart-simple"></i>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Track Record & Impact Numbers</h2>
                        <p class="text-[11px] text-slate-500">Displayed in the "Track Record" section of homepage and about pages.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-4 bg-slate-50 rounded-lg border border-slate-200 space-y-2">
                        <strong class="text-xs text-slate-800 block">1. Ecosystem Members</strong>
                        <div class="flex space-x-2">
                            <input type="text" name="metric_members" value="<?= htmlspecialchars($settings['metric_members'] ?? '5200') ?>" placeholder="5200" class="w-2/3 px-3 py-1.5 bg-white border border-slate-300 rounded text-xs font-bold text-slate-900">
                            <input type="text" name="metric_members_suffix" value="<?= htmlspecialchars($settings['metric_members_suffix'] ?? '+') ?>" placeholder="+" class="w-1/3 px-3 py-1.5 bg-white border border-slate-300 rounded text-xs font-bold text-slate-900">
                        </div>
                        <textarea name="metric_members_desc" rows="2" class="w-full px-2.5 py-1.5 bg-white border border-slate-300 rounded text-[11px] text-slate-700 leading-relaxed"><?= htmlspecialchars($settings['metric_members_desc'] ?? '') ?></textarea>
                    </div>

                    <div class="p-4 bg-slate-50 rounded-lg border border-slate-200 space-y-2">
                        <strong class="text-xs text-slate-800 block">2. Ventures Accelerated</strong>
                        <div class="flex space-x-2">
                            <input type="text" name="metric_ventures" value="<?= htmlspecialchars($settings['metric_ventures'] ?? '128') ?>" placeholder="128" class="w-2/3 px-3 py-1.5 bg-white border border-slate-300 rounded text-xs font-bold text-slate-900">
                            <input type="text" name="metric_ventures_suffix" value="<?= htmlspecialchars($settings['metric_ventures_suffix'] ?? '+') ?>" placeholder="+" class="w-1/3 px-3 py-1.5 bg-white border border-slate-300 rounded text-xs font-bold text-slate-900">
                        </div>
                        <textarea name="metric_ventures_desc" rows="2" class="w-full px-2.5 py-1.5 bg-white border border-slate-300 rounded text-[11px] text-slate-700 leading-relaxed"><?= htmlspecialchars($settings['metric_ventures_desc'] ?? '') ?></textarea>
                    </div>

                    <div class="p-4 bg-slate-50 rounded-lg border border-slate-200 space-y-2">
                        <strong class="text-xs text-slate-800 block">3. Capital Mobilized</strong>
                        <input type="text" name="metric_capital" value="<?= htmlspecialchars($settings['metric_capital'] ?? '$28.5M+') ?>" placeholder="$28.5M+" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs font-bold text-slate-900">
                        <span class="text-[10px] text-slate-500">Cumulative funding raised by cohort startups</span>
                    </div>

                    <div class="p-4 bg-slate-50 rounded-lg border border-slate-200 space-y-2">
                        <strong class="text-xs text-slate-800 block">4. Partner Institutions</strong>
                        <div class="flex space-x-2">
                            <input type="text" name="metric_organizers" value="<?= htmlspecialchars($settings['metric_organizers'] ?? '48') ?>" placeholder="48" class="w-2/3 px-3 py-1.5 bg-white border border-slate-300 rounded text-xs font-bold text-slate-900">
                            <input type="text" name="metric_organizers_suffix" value="<?= htmlspecialchars($settings['metric_organizers_suffix'] ?? '+') ?>" placeholder="+" class="w-1/3 px-3 py-1.5 bg-white border border-slate-300 rounded text-xs font-bold text-slate-900">
                        </div>
                        <textarea name="metric_organizers_desc" rows="2" class="w-full px-2.5 py-1.5 bg-white border border-slate-300 rounded text-[11px] text-slate-700 leading-relaxed"><?= htmlspecialchars($settings['metric_organizers_desc'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>

            <!-- 4. Contact & Inquiries Coordinates -->
            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
                <div class="flex items-center space-x-2.5 pb-3 border-b border-slate-200">
                    <div class="w-8 h-8 rounded-lg bg-purple-50 text-purple-700 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-address-book"></i>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Public Contact Coordinates</h2>
                        <p class="text-[11px] text-slate-500">Used across contact.php, footer.php, and inquiry confirmation templates.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Headquarters Physical Address</label>
                        <input type="text" name="contact_address" value="<?= htmlspecialchars($settings['contact_address'] ?? '') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-emerald-600">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Telephone / Hotline</label>
                        <input type="text" name="contact_phone" value="<?= htmlspecialchars($settings['contact_phone'] ?? '') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-emerald-600">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">General Inquiries Email</label>
                        <input type="email" name="contact_email" value="<?= htmlspecialchars($settings['contact_email'] ?? '') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-emerald-600">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Startup Admissions Email</label>
                        <input type="email" name="admissions_email" value="<?= htmlspecialchars($settings['admissions_email'] ?? '') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-emerald-600">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Investor Relations Email</label>
                        <input type="email" name="investors_email" value="<?= htmlspecialchars($settings['investors_email'] ?? '') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-emerald-600">
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
                <div class="flex items-center space-x-2.5 pb-3 border-b border-slate-200">
                    <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-envelope-open-text"></i>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Contact Page Content</h2>
                        <p class="text-[11px] text-slate-500">Manage the Contact page introduction, form headings, response details, and contact-card headings.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Intro Badge</label>
                        <input type="text" name="contact_page_badge" value="<?= htmlspecialchars($settings['contact_page_badge'] ?? 'Contact the Hub') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-amber-700">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Page Title</label>
                        <input type="text" name="contact_page_title" value="<?= htmlspecialchars($settings['contact_page_title'] ?? 'Let\'s build a stronger food future together.') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-amber-700">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Introduction</label>
                        <textarea name="contact_page_desc" rows="2" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-amber-700"><?= htmlspecialchars($settings['contact_page_desc'] ?? 'Tell us about your work and how you would like to engage with the NextGen Farming Incubation Hub. Choose the most relevant track and our team will follow up.') ?></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Form Heading</label>
                        <input type="text" name="contact_form_title" value="<?= htmlspecialchars($settings['contact_form_title'] ?? 'Send us an enquiry') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-amber-700">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Submit Button Label</label>
                        <input type="text" name="contact_submit_label" value="<?= htmlspecialchars($settings['contact_submit_label'] ?? 'Send enquiry') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-amber-700">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Step 1 Heading</label>
                        <input type="text" name="contact_form_step1" value="<?= htmlspecialchars($settings['contact_form_step1'] ?? '1. Choose your area of interest') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-amber-700">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Step 2 Heading</label>
                        <input type="text" name="contact_form_step2" value="<?= htmlspecialchars($settings['contact_form_step2'] ?? '2. Your contact details') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-amber-700">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Step 3 Heading</label>
                        <input type="text" name="contact_form_step3" value="<?= htmlspecialchars($settings['contact_form_step3'] ?? '3. Tell us more') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-amber-700">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Privacy Note</label>
                        <input type="text" name="contact_privacy_note" value="<?= htmlspecialchars($settings['contact_privacy_note'] ?? 'Your information will only be used to respond to this enquiry.') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-amber-700">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Response Card Heading</label>
                        <input type="text" name="contact_response_title" value="<?= htmlspecialchars($settings['contact_response_title'] ?? 'What happens next') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-amber-700">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Response Time</label>
                        <input type="text" name="contact_response_time" value="<?= htmlspecialchars($settings['contact_response_time'] ?? 'Within two business days') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-amber-700">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Response Details</label>
                        <textarea name="contact_response_desc" rows="2" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-amber-700"><?= htmlspecialchars($settings['contact_response_desc'] ?? 'We will review your message and direct it to the relevant team.') ?></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Office Card Heading</label>
                        <input type="text" name="contact_office_title" value="<?= htmlspecialchars($settings['contact_office_title'] ?? 'Dhaka operations hub') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-amber-700">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Sector Inboxes Heading</label>
                        <input type="text" name="contact_inboxes_title" value="<?= htmlspecialchars($settings['contact_inboxes_title'] ?? 'Direct sector inboxes') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-amber-700">
                    </div>
                </div>
            </div>

        </div>

        <!-- ======================================================== -->
        <!-- TAB 2: PROGRAMS & COHORTS PAGE (Banner, Curriculum, FAQs) -->
        <!-- ======================================================== -->
        <div id="tab-programs" class="cms-tab-pane <?= $activeTab === 'programs' ? '' : 'hidden' ?> space-y-6">
            
            <!-- Banner Header -->
            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
                <div class="flex items-center space-x-2.5 pb-3 border-b border-slate-200">
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-rocket"></i>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Programs Page Hero Header</h2>
                        <p class="text-[11px] text-slate-500">Banner displayed at the very top of programs.php.</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Badge Tag</label>
                        <input type="text" name="programs_badge" value="<?= htmlspecialchars($settings['programs_badge'] ?? 'Structured Incubation Tracks') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-emerald-600">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Main Headline</label>
                        <input type="text" name="programs_title" value="<?= htmlspecialchars($settings['programs_title'] ?? 'Programs & Founder Residencies') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-emerald-600">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Header Subtext Description</label>
                        <textarea name="programs_desc" rows="3" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-emerald-600 leading-relaxed"><?= htmlspecialchars($settings['programs_desc'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Program Directory & Interaction Copy -->
            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
                <div class="flex items-center space-x-2.5 pb-3 border-b border-slate-200">
                    <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-list-check"></i>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Program Directory Heading</h2>
                        <p class="text-[11px] text-slate-500">The classic program list, search and compare introduction.</p>
                    </div>
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Section Badge</label>
                        <input type="text" name="programs_tracks_badge" value="<?= htmlspecialchars($settings['programs_tracks_badge'] ?? 'Explore Our Cohorts') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Section Heading</label>
                        <input type="text" name="programs_tracks_title" value="<?= htmlspecialchars($settings['programs_tracks_title'] ?? 'Find the right track for your next step') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs font-bold text-slate-900">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Section Description</label>
                        <textarea name="programs_tracks_desc" rows="2" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-700"><?= htmlspecialchars($settings['programs_tracks_desc'] ?? 'Search, filter, and compare our active programs. Expand any track to review eligibility, benefits, and application steps.') ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Curriculum Architecture (4 Phases) -->
            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
                <div class="flex items-center space-x-2.5 pb-3 border-b border-slate-200">
                    <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-timeline"></i>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">16-Week Curriculum Phases</h2>
                        <p class="text-[11px] text-slate-500">The 4 progression steps shown in the curriculum section of programs.php.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Section Badge</label>
                        <input type="text" name="programs_curriculum_badge" value="<?= htmlspecialchars($settings['programs_curriculum_badge'] ?? 'The Programme Journey') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Section Heading</label>
                        <input type="text" name="programs_curriculum_title" value="<?= htmlspecialchars($settings['programs_curriculum_title'] ?? 'A practical path from insight to impact') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs font-bold text-slate-900">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Section Description</label>
                        <textarea name="programs_curriculum_desc" rows="2" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-700"><?= htmlspecialchars($settings['programs_curriculum_desc'] ?? 'Each cohort combines customer discovery, field validation, commercial planning, and a clear next step for growth.') ?></textarea>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <?php for ($i = 1; $i <= 4; $i++): ?>
                        <div class="p-4 bg-slate-50 rounded-lg border border-slate-200 space-y-2">
                            <span class="text-xs font-bold text-emerald-800 bg-emerald-100 px-2 py-0.5 rounded inline-block">Phase <?= $i ?></span>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Weeks Badge</label>
                                <input type="text" name="curriculum_phase<?= $i ?>_weeks" value="<?= htmlspecialchars($settings["curriculum_phase{$i}_weeks"] ?? '') ?>" class="w-full px-2.5 py-1.5 bg-white border border-slate-300 rounded text-xs text-slate-900">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Phase Title</label>
                                <input type="text" name="curriculum_phase<?= $i ?>_title" value="<?= htmlspecialchars($settings["curriculum_phase{$i}_title"] ?? '') ?>" class="w-full px-2.5 py-1.5 bg-white border border-slate-300 rounded text-xs font-bold text-slate-900">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Phase Summary</label>
                                <textarea name="curriculum_phase<?= $i ?>_desc" rows="2" class="w-full px-2.5 py-1.5 bg-white border border-slate-300 rounded text-xs text-slate-700"><?= htmlspecialchars($settings["curriculum_phase{$i}_desc"] ?? '') ?></textarea>
                            </div>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>

            <!-- Frequently Asked Questions -->
            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
                <div class="flex items-center space-x-2.5 pb-3 border-b border-slate-200">
                    <div class="w-8 h-8 rounded-lg bg-purple-50 text-purple-700 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-circle-question"></i>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Frequently Asked Questions (Accordion)</h2>
                        <p class="text-[11px] text-slate-500">Displayed in the interactive FAQ section on programs.php.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Section Badge</label>
                        <input type="text" name="programs_faq_badge" value="<?= htmlspecialchars($settings['programs_faq_badge'] ?? 'Need to Know') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Section Heading</label>
                        <input type="text" name="programs_faq_title" value="<?= htmlspecialchars($settings['programs_faq_title'] ?? 'Frequently Asked Questions') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs font-bold text-slate-900">
                    </div>
                </div>

                <div class="space-y-4">
                    <?php for ($f = 1; $f <= 4; $f++): ?>
                        <div class="p-4 bg-slate-50 rounded-lg border border-slate-200 space-y-2">
                            <span class="text-xs font-bold text-slate-800">FAQ Question #<?= $f ?></span>
                            <input type="text" name="faq<?= $f ?>_q" value="<?= htmlspecialchars($settings["faq{$f}_q"] ?? '') ?>" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs font-bold text-slate-900">
                            <label class="block text-[11px] font-semibold text-slate-600">Answer Explanation</label>
                            <textarea name="faq<?= $f ?>_a" rows="3" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs text-slate-700 leading-relaxed"><?= htmlspecialchars($settings["faq{$f}_a"] ?? '') ?></textarea>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>

        </div>

        <!-- ======================================================== -->
        <!-- TAB 3: CORE OFFERINGS PAGE (Hero Banner & Stats) -->
        <!-- ======================================================== -->
        <div id="tab-offerings" class="cms-tab-pane <?= $activeTab === 'offerings' ? '' : 'hidden' ?> space-y-6">
            
            <!-- Hero Header -->
            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
                <div class="flex items-center space-x-2.5 pb-3 border-b border-slate-200">
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Offerings Page Hero Banner</h2>
                        <p class="text-[11px] text-slate-500">Displayed at the top of offerings.php. Note: Individual offering cards are managed via <a href="offerings.php" class="text-emerald-700 font-bold underline">Core Offerings Manager</a>.</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Badge Tag</label>
                        <input type="text" name="offerings_badge" value="<?= htmlspecialchars($settings['offerings_badge'] ?? 'Venture Studio & Technical Infrastructure') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-emerald-600">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Main Headline Part 1</label>
                            <input type="text" name="offerings_title_main" value="<?= htmlspecialchars($settings['offerings_title_main'] ?? 'Full-Stack Capabilities Built for') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-emerald-600">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Headline Part 2 (Gradient Highlight)</label>
                            <input type="text" name="offerings_title_highlight" value="<?= htmlspecialchars($settings['offerings_title_highlight'] ?? 'Agricultural Transformation') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-emerald-600">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Hero Subtext Description</label>
                        <textarea name="offerings_desc" rows="3" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-emerald-600 leading-relaxed"><?= htmlspecialchars($settings['offerings_desc'] ?? '') ?></textarea>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Primary Button Text</label>
                            <input type="text" name="offerings_hero_primary_text" value="<?= htmlspecialchars($settings['offerings_hero_primary_text'] ?? 'Explore the infrastructure') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Primary Button Link</label>
                            <input type="text" name="offerings_hero_primary_url" value="<?= htmlspecialchars($settings['offerings_hero_primary_url'] ?? 'contact.php?category=Entrepreneur') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Secondary Button Text</label>
                            <input type="text" name="offerings_hero_secondary_text" value="<?= htmlspecialchars($settings['offerings_hero_secondary_text'] ?? 'Compare capabilities') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Secondary Button Link</label>
                            <input type="text" name="offerings_hero_secondary_url" value="<?= htmlspecialchars($settings['offerings_hero_secondary_url'] ?? '#matrix') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900">
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4 Quick Stats Boxes -->
            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
                <div class="flex items-center space-x-2.5 pb-3 border-b border-slate-200">
                    <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-boxes-stacked"></i>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Hero Infrastructure Stats (Dark Box)</h2>
                        <p class="text-[11px] text-slate-500">The 4 capability highlights on the right of the hero banner on offerings.php.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-4 bg-slate-50 rounded-lg border border-slate-200 space-y-2 sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-800">Infrastructure Box Label</label>
                        <input type="text" name="offerings_stats_label" value="<?= htmlspecialchars($settings['offerings_stats_label'] ?? 'Hub Infrastructure') ?>" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs text-slate-900">
                        <label class="block text-xs font-semibold text-slate-700">Status Label</label>
                        <input type="text" name="offerings_stats_status" value="<?= htmlspecialchars($settings['offerings_stats_status'] ?? 'Available by application') ?>" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs text-slate-900">
                    </div>
                    <div class="p-4 bg-slate-50 rounded-lg border border-slate-200 space-y-2">
                        <label class="block text-xs font-bold text-slate-800">1. Farmland Metric</label>
                        <input type="text" name="offering_stat1_num" value="<?= htmlspecialchars($settings['offering_stat1_num'] ?? '500+ Farmland Acres') ?>" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs font-bold text-slate-900">
                        <input type="text" name="offering_stat1_desc" value="<?= htmlspecialchars($settings['offering_stat1_desc'] ?? 'Active living labs in Bogura, Khulna & Rajshahi.') ?>" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs text-slate-700">
                    </div>

                    <div class="p-4 bg-slate-50 rounded-lg border border-slate-200 space-y-2">
                        <label class="block text-xs font-bold text-slate-800">2. Procurement / Off-Take Metric</label>
                        <input type="text" name="offering_stat2_num" value="<?= htmlspecialchars($settings['offering_stat2_num'] ?? '48+ Off-Take Channels') ?>" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs font-bold text-slate-900">
                        <input type="text" name="offering_stat2_desc" value="<?= htmlspecialchars($settings['offering_stat2_desc'] ?? 'Direct procurement bridges with leading agribusinesses.') ?>" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs text-slate-700">
                    </div>

                    <div class="p-4 bg-slate-50 rounded-lg border border-slate-200 space-y-2">
                        <label class="block text-xs font-bold text-slate-800">3. Syndicated Capital Metric</label>
                        <input type="text" name="offering_stat3_num" value="<?= htmlspecialchars($settings['offering_stat3_num'] ?? '$28.5M+ Syndicated Capital') ?>" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs font-bold text-slate-900">
                        <input type="text" name="offering_stat3_desc" value="<?= htmlspecialchars($settings['offering_stat3_desc'] ?? 'Pre-seed, angel syndicate & international VC co-investment.') ?>" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs text-slate-700">
                    </div>

                    <div class="p-4 bg-slate-50 rounded-lg border border-slate-200 space-y-2">
                        <label class="block text-xs font-bold text-slate-800">4. Regulatory Sandbox Metric</label>
                        <input type="text" name="offering_stat4_num" value="<?= htmlspecialchars($settings['offering_stat4_num'] ?? '14-Day Regulatory Sandbox') ?>" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs font-bold text-slate-900">
                        <input type="text" name="offering_stat4_desc" value="<?= htmlspecialchars($settings['offering_stat4_desc'] ?? 'Streamlined DAE, seed certification, and bio-input clearance.') ?>" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs text-slate-700">
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
                <div class="flex items-center space-x-2.5 pb-3 border-b border-slate-200">
                    <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-list"></i>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Offering Directory Heading</h2>
                        <p class="text-[11px] text-slate-500">The introduction above the category filters and live offerings.</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Section Badge</label>
                        <input type="text" name="offerings_directory_badge" value="<?= htmlspecialchars($settings['offerings_directory_badge'] ?? 'Capabilities & Services') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Section Heading</label>
                        <input type="text" name="offerings_directory_title" value="<?= htmlspecialchars($settings['offerings_directory_title'] ?? 'Ways to work with the hub') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs font-bold text-slate-900">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Section Description</label>
                        <textarea name="offerings_directory_desc" rows="2" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-700"><?= htmlspecialchars($settings['offerings_directory_desc'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>

            <!-- 3. Stakeholder Capability Matrix Section -->
            <div id="matrix-cms" class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-slate-200 gap-3">
                    <div class="flex items-center space-x-2.5">
                        <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center text-sm font-bold">
                            <i class="fa-solid fa-table-list"></i>
                        </div>
                        <div>
                            <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Stakeholder Capability Matrix</h2>
                            <p class="text-[11px] text-slate-500">Maintain the cross-stage resource matrix table displayed on offerings.php.</p>
                        </div>
                    </div>
                    <a href="../offerings.php#matrix" target="_blank" class="inline-flex items-center text-xs font-semibold text-emerald-700 hover:text-emerald-900">
                        <i class="fa-solid fa-arrow-up-right-from-square mr-1 text-[11px]"></i> Preview Matrix on Live Page
                    </a>
                </div>

                <!-- Section Header Settings -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Section Badge Tag</label>
                        <input type="text" name="offerings_matrix_badge" value="<?= htmlspecialchars($settings['offerings_matrix_badge'] ?? 'Tailored For Every Stage') ?>" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs text-slate-900">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Section Main Headline</label>
                        <input type="text" name="offerings_matrix_title" value="<?= htmlspecialchars($settings['offerings_matrix_title'] ?? 'Stakeholder Capability Matrix') ?>" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs font-bold text-slate-900">
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Subtitle Description</label>
                        <input type="text" name="offerings_matrix_subtitle" value="<?= htmlspecialchars($settings['offerings_matrix_subtitle'] ?? 'How founders, research spin-offs, corporate partners, and institutional investors engage with NextGen Farming Hub’s core infrastructure.') ?>" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs text-slate-700">
                    </div>
                </div>

                <!-- Column Headers Configuration -->
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-800 uppercase tracking-wider">Matrix Column Headers</label>
                    <div class="grid grid-cols-1 sm:grid-cols-5 gap-3">
                        <div>
                            <span class="block text-[11px] font-semibold text-slate-500 mb-1">Column 1 (Capabilities)</span>
                            <input type="text" name="offerings_matrix_col0" value="<?= htmlspecialchars($settings['offerings_matrix_col0'] ?? 'Capabilities & Resources') ?>" class="w-full px-2.5 py-1.5 bg-white border border-slate-300 rounded text-xs font-semibold text-slate-900">
                        </div>
                        <div>
                            <span class="block text-[11px] font-semibold text-emerald-600 mb-1">Column 2 (Pre-Seed)</span>
                            <input type="text" name="offerings_matrix_col1" value="<?= htmlspecialchars($settings['offerings_matrix_col1'] ?? 'Pre-Seed Startups') ?>" class="w-full px-2.5 py-1.5 bg-white border border-slate-300 rounded text-xs font-semibold text-slate-900">
                        </div>
                        <div>
                            <span class="block text-[11px] font-semibold text-amber-600 mb-1">Column 3 (Growth)</span>
                            <input type="text" name="offerings_matrix_col2" value="<?= htmlspecialchars($settings['offerings_matrix_col2'] ?? 'Scaling Growth Ventures') ?>" class="w-full px-2.5 py-1.5 bg-white border border-slate-300 rounded text-xs font-semibold text-slate-900">
                        </div>
                        <div>
                            <span class="block text-[11px] font-semibold text-sky-600 mb-1">Column 4 (Academic)</span>
                            <input type="text" name="offerings_matrix_col3" value="<?= htmlspecialchars($settings['offerings_matrix_col3'] ?? 'Academic / Science Spin-offs') ?>" class="w-full px-2.5 py-1.5 bg-white border border-slate-300 rounded text-xs font-semibold text-slate-900">
                        </div>
                        <div>
                            <span class="block text-[11px] font-semibold text-slate-600 mb-1">Column 5 (Corporate)</span>
                            <input type="text" name="offerings_matrix_col4" value="<?= htmlspecialchars($settings['offerings_matrix_col4'] ?? 'Corporate Agribusiness') ?>" class="w-full px-2.5 py-1.5 bg-white border border-slate-300 rounded text-xs font-semibold text-slate-900">
                        </div>
                    </div>
                </div>

                <!-- Matrix Rows Container -->
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-bold text-slate-800 uppercase tracking-wider">Matrix Rows & Capability Allocations</label>
                        <button type="button" id="add-matrix-row-btn" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-xs font-bold border border-emerald-300 transition">
                            <i class="fa-solid fa-plus mr-1"></i> Add Matrix Row
                        </button>
                    </div>

                    <div id="matrix-rows-list" class="space-y-4">
                        <?php 
                        $curMatrixRows = getOfferingsMatrixRows();
                        foreach ($curMatrixRows as $idx => $mRow): 
                        ?>
                        <div class="matrix-row-item p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-3">
                            <div class="flex items-center justify-between pb-2 border-b border-slate-200">
                                <span class="text-xs font-bold text-slate-800 flex items-center">
                                    <i class="fa-solid fa-grip-lines text-slate-400 mr-2 cursor-grab"></i>
                                    Row #<span class="matrix-row-num"><?= $idx + 1 ?></span>
                                </span>
                                <button type="button" class="remove-matrix-row-btn text-xs text-red-600 hover:text-red-800 font-semibold flex items-center">
                                    <i class="fa-solid fa-trash-can mr-1"></i> Remove
                                </button>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div class="sm:col-span-2">
                                    <label class="block text-[11px] font-semibold text-slate-700 mb-1">Capability / Resource Title</label>
                                    <input type="text" name="matrix_rows[<?= $idx ?>][title]" value="<?= htmlspecialchars($mRow['title'] ?? '') ?>" placeholder="e.g. Farmland Living Labs Access" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs font-bold text-slate-900">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-700 mb-1">FontAwesome Icon Class</label>
                                    <input type="text" name="matrix_rows[<?= $idx ?>][icon]" value="<?= htmlspecialchars($mRow['icon'] ?? 'fa-solid fa-cube text-agro-600') ?>" placeholder="fa-solid fa-tractor text-agro-600" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs font-mono text-slate-700">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 pt-2">
                                <div class="p-2.5 bg-white rounded-lg border border-slate-200 space-y-1.5">
                                    <label class="block text-[11px] font-semibold text-emerald-700">Col 1 Value (Pre-Seed)</label>
                                    <input type="text" name="matrix_rows[<?= $idx ?>][col1]" value="<?= htmlspecialchars($mRow['col1'] ?? '') ?>" placeholder="Up to 5 Acres" class="w-full px-2 py-1 bg-white border border-slate-300 rounded text-xs text-slate-900">
                                    <label class="inline-flex items-center text-[10px] text-slate-600 font-medium cursor-pointer">
                                        <input type="checkbox" name="matrix_rows[<?= $idx ?>][col1_check]" value="1" <?= !empty($mRow['col1_check']) ? 'checked' : '' ?> class="mr-1.5 rounded text-emerald-600 focus:ring-0">
                                        Green Check & Bold
                                    </label>
                                </div>

                                <div class="p-2.5 bg-white rounded-lg border border-slate-200 space-y-1.5">
                                    <label class="block text-[11px] font-semibold text-amber-700">Col 2 Value (Scaling)</label>
                                    <input type="text" name="matrix_rows[<?= $idx ?>][col2]" value="<?= htmlspecialchars($mRow['col2'] ?? '') ?>" placeholder="25+ Commercial Acres" class="w-full px-2 py-1 bg-white border border-slate-300 rounded text-xs text-slate-900">
                                    <label class="inline-flex items-center text-[10px] text-slate-600 font-medium cursor-pointer">
                                        <input type="checkbox" name="matrix_rows[<?= $idx ?>][col2_check]" value="1" <?= !empty($mRow['col2_check']) ? 'checked' : '' ?> class="mr-1.5 rounded text-emerald-600 focus:ring-0">
                                        Green Check & Bold
                                    </label>
                                </div>

                                <div class="p-2.5 bg-white rounded-lg border border-slate-200 space-y-1.5">
                                    <label class="block text-[11px] font-semibold text-sky-700">Col 3 Value (Academic)</label>
                                    <input type="text" name="matrix_rows[<?= $idx ?>][col3]" value="<?= htmlspecialchars($mRow['col3'] ?? '') ?>" placeholder="Dedicated Trial Plots" class="w-full px-2 py-1 bg-white border border-slate-300 rounded text-xs text-slate-900">
                                    <label class="inline-flex items-center text-[10px] text-slate-600 font-medium cursor-pointer">
                                        <input type="checkbox" name="matrix_rows[<?= $idx ?>][col3_check]" value="1" <?= !empty($mRow['col3_check']) ? 'checked' : '' ?> class="mr-1.5 rounded text-emerald-600 focus:ring-0">
                                        Green Check & Bold
                                    </label>
                                </div>

                                <div class="p-2.5 bg-white rounded-lg border border-slate-200 space-y-1.5">
                                    <label class="block text-[11px] font-semibold text-slate-700">Col 4 Value (Corporate)</label>
                                    <input type="text" name="matrix_rows[<?= $idx ?>][col4]" value="<?= htmlspecialchars($mRow['col4'] ?? '') ?>" placeholder="Bespoke Contract Plots" class="w-full px-2 py-1 bg-white border border-slate-300 rounded text-xs text-slate-900">
                                    <label class="inline-flex items-center text-[10px] text-slate-600 font-medium cursor-pointer">
                                        <input type="checkbox" name="matrix_rows[<?= $idx ?>][col4_check]" value="1" <?= !empty($mRow['col4_check']) ? 'checked' : '' ?> class="mr-1.5 rounded text-emerald-600 focus:ring-0">
                                        Green Check & Bold
                                    </label>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- 4. Offerings & Infrastructure FAQs -->
            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
                <div class="flex items-center space-x-2.5 pb-3 border-b border-slate-200">
                    <div class="w-8 h-8 rounded-lg bg-purple-50 text-purple-700 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-circle-question"></i>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Offerings & Infrastructure FAQs</h2>
                        <p class="text-[11px] text-slate-500">Displayed in the FAQ section at the bottom of offerings.php.</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Section Badge</label>
                            <input type="text" name="offerings_faq_badge" value="<?= htmlspecialchars($settings['offerings_faq_badge'] ?? 'Questions & Answers') ?>" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs text-slate-900">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Section Heading</label>
                            <input type="text" name="offerings_faq_title" value="<?= htmlspecialchars($settings['offerings_faq_title'] ?? 'Offerings and infrastructure FAQs') ?>" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs font-bold text-slate-900">
                        </div>
                    </div>
                    <?php for ($f = 1; $f <= 3; $f++): ?>
                        <div class="p-4 bg-slate-50 rounded-lg border border-slate-200 space-y-2">
                            <span class="text-xs font-bold text-slate-800">Offerings FAQ #<?= $f ?></span>
                            <input type="text" name="offering_faq<?= $f ?>_q" value="<?= htmlspecialchars($settings["offering_faq{$f}_q"] ?? '') ?>" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs font-bold text-slate-900">
                            <label class="block text-[11px] font-semibold text-slate-600">Answer Explanation</label>
                            <textarea name="offering_faq<?= $f ?>_a" rows="3" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs text-slate-700 leading-relaxed"><?= htmlspecialchars($settings["offering_faq{$f}_a"] ?? '') ?></textarea>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>

        </div>

        <!-- ======================================================== -->
        <!-- TAB 4: NETWORKING PAGE (Hero Banner & Quick Stats) -->
        <!-- ======================================================== -->
        <div id="tab-networking" class="cms-tab-pane <?= $activeTab === 'networking' ? '' : 'hidden' ?> space-y-6">
            
            <!-- Hero Header -->
            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
                <div class="flex items-center space-x-2.5 pb-3 border-b border-slate-200">
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-network-wired"></i>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Networking Page Hero Banner</h2>
                        <p class="text-[11px] text-slate-500">Displayed at the top of networking.php. Note: Individual partner cards are managed via <a href="networking.php" class="text-emerald-700 font-bold underline">Network & Partners Manager</a>.</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Badge Tag</label>
                        <input type="text" name="networking_badge" value="<?= htmlspecialchars($settings['networking_badge'] ?? 'Connecting Entrepreneur Ecosystem Builders') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-emerald-600">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Main Headline Part 1</label>
                            <input type="text" name="networking_title_main" value="<?= htmlspecialchars($settings['networking_title_main'] ?? 'A Connected Web of') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-emerald-600">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Headline Part 2 (Gradient Highlight)</label>
                            <input type="text" name="networking_title_highlight" value="<?= htmlspecialchars($settings['networking_title_highlight'] ?? 'Founders, Investors & Scientists') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-emerald-600">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Hero Subtext Description</label>
                        <textarea name="networking_desc" rows="3" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-emerald-600 leading-relaxed"><?= htmlspecialchars($settings['networking_desc'] ?? '') ?></textarea>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Primary Button Text</label>
                            <input type="text" name="networking_hero_primary_text" value="<?= htmlspecialchars($settings['networking_hero_primary_text'] ?? 'Join the ecosystem') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Primary Button Link</label>
                            <input type="text" name="networking_hero_primary_url" value="<?= htmlspecialchars($settings['networking_hero_primary_url'] ?? 'contact.php') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Secondary Button Text</label>
                            <input type="text" name="networking_hero_secondary_text" value="<?= htmlspecialchars($settings['networking_hero_secondary_text'] ?? 'Explore regional nodes') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Secondary Button Link</label>
                            <input type="text" name="networking_hero_secondary_url" value="<?= htmlspecialchars($settings['networking_hero_secondary_url'] ?? '#nodes') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900">
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4 Quick Stats Bar -->
            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
                <div class="flex items-center space-x-2.5 pb-3 border-b border-slate-200">
                    <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Global Network 4-Card Quick Stats Bar</h2>
                        <p class="text-[11px] text-slate-500">The 4 metric cards displayed under the hero on networking.php.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="p-4 bg-slate-50 rounded-lg border border-slate-200 space-y-2">
                        <label class="block text-[11px] font-bold text-slate-800">Stat 1: Members</label>
                        <input type="text" name="network_stat1_num" value="<?= htmlspecialchars($settings['network_stat1_num'] ?? '5,200+') ?>" class="w-full px-2.5 py-1 bg-white border border-slate-300 rounded text-xs font-bold text-slate-900">
                        <input type="text" name="network_stat1_label" value="<?= htmlspecialchars($settings['network_stat1_label'] ?? 'Network Members') ?>" class="w-full px-2.5 py-1 bg-white border border-slate-300 rounded text-xs font-semibold text-slate-700">
                        <input type="text" name="network_stat1_desc" value="<?= htmlspecialchars($settings['network_stat1_desc'] ?? 'Across all 64 agricultural districts') ?>" class="w-full px-2.5 py-1 bg-white border border-slate-300 rounded text-[11px] text-slate-500">
                    </div>

                    <div class="p-4 bg-slate-50 rounded-lg border border-slate-200 space-y-2">
                        <label class="block text-[11px] font-bold text-slate-800">Stat 2: Ventures</label>
                        <input type="text" name="network_stat2_num" value="<?= htmlspecialchars($settings['network_stat2_num'] ?? '128+') ?>" class="w-full px-2.5 py-1 bg-white border border-slate-300 rounded text-xs font-bold text-slate-900">
                        <input type="text" name="network_stat2_label" value="<?= htmlspecialchars($settings['network_stat2_label'] ?? 'Ventures Accelerated') ?>" class="w-full px-2.5 py-1 bg-white border border-slate-300 rounded text-xs font-semibold text-slate-700">
                        <input type="text" name="network_stat2_desc" value="<?= htmlspecialchars($settings['network_stat2_desc'] ?? 'High-impact AgriTech solutions') ?>" class="w-full px-2.5 py-1 bg-white border border-slate-300 rounded text-[11px] text-slate-500">
                    </div>

                    <div class="p-4 bg-slate-50 rounded-lg border border-slate-200 space-y-2">
                        <label class="block text-[11px] font-bold text-slate-800">Stat 3: Partners</label>
                        <input type="text" name="network_stat3_num" value="<?= htmlspecialchars($settings['network_stat3_num'] ?? '48+') ?>" class="w-full px-2.5 py-1 bg-white border border-slate-300 rounded text-xs font-bold text-slate-900">
                        <input type="text" name="network_stat3_label" value="<?= htmlspecialchars($settings['network_stat3_label'] ?? 'Institutional Partners') ?>" class="w-full px-2.5 py-1 bg-white border border-slate-300 rounded text-xs font-semibold text-slate-700">
                        <input type="text" name="network_stat3_desc" value="<?= htmlspecialchars($settings['network_stat3_desc'] ?? 'Universities, corporates & donors') ?>" class="w-full px-2.5 py-1 bg-white border border-slate-300 rounded text-[11px] text-slate-500">
                    </div>

                    <div class="p-4 bg-slate-50 rounded-lg border border-slate-200 space-y-2">
                        <label class="block text-[11px] font-bold text-slate-800">Stat 4: Corridors</label>
                        <input type="text" name="network_stat4_num" value="<?= htmlspecialchars($settings['network_stat4_num'] ?? '18') ?>" class="w-full px-2.5 py-1 bg-white border border-slate-300 rounded text-xs font-bold text-slate-900">
                        <input type="text" name="network_stat4_label" value="<?= htmlspecialchars($settings['network_stat4_label'] ?? 'Global Corridors') ?>" class="w-full px-2.5 py-1 bg-white border border-slate-300 rounded text-xs font-semibold text-slate-700">
                        <input type="text" name="network_stat4_desc" value="<?= htmlspecialchars($settings['network_stat4_desc'] ?? 'South Asia, Netherlands & Africa') ?>" class="w-full px-2.5 py-1 bg-white border border-slate-300 rounded text-[11px] text-slate-500">
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
                <div class="flex items-center space-x-2.5 pb-3 border-b border-slate-200">
                    <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-address-book"></i>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Network Directory Heading</h2>
                        <p class="text-[11px] text-slate-500">The heading and description above the admin-managed partner directory.</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Section Badge</label>
                        <input type="text" name="networking_directory_badge" value="<?= htmlspecialchars($settings['networking_directory_badge'] ?? 'Ecosystem Directory') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Section Heading</label>
                        <input type="text" name="networking_directory_title" value="<?= htmlspecialchars($settings['networking_directory_title'] ?? 'People and partners in our ecosystem') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs font-bold text-slate-900">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Section Description</label>
                        <textarea name="networking_directory_desc" rows="2" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-700"><?= htmlspecialchars($settings['networking_directory_desc'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>

            <?php $networkNodes = getNetworkNodes(); ?>
            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-200">
                    <div class="flex items-center space-x-2.5">
                        <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center text-sm font-bold">
                            <i class="fa-solid fa-map-location-dot"></i>
                        </div>
                        <div>
                            <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Regional Network Nodes</h2>
                            <p class="text-[11px] text-slate-500">Manage the field stations and regional offices displayed on networking.php.</p>
                        </div>
                    </div>
                    <button type="button" id="add-network-node-btn" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-xs font-bold border border-emerald-300">
                        <i class="fa-solid fa-plus mr-1"></i> Add Node
                    </button>
                </div>
                <input type="hidden" name="network_nodes_present" value="1">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-2">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Section Badge</label>
                        <input type="text" name="networking_nodes_badge" value="<?= htmlspecialchars($settings['networking_nodes_badge'] ?? 'Where We Work') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Section Heading</label>
                        <input type="text" name="networking_nodes_title" value="<?= htmlspecialchars($settings['networking_nodes_title'] ?? 'Regional living nodes and field stations') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs font-bold text-slate-900">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Section Description</label>
                        <textarea name="networking_nodes_desc" rows="2" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-700"><?= htmlspecialchars($settings['networking_nodes_desc'] ?? '') ?></textarea>
                    </div>
                </div>
                <div id="network-node-list" class="space-y-4">
                    <?php foreach ($networkNodes as $idx => $node): ?>
                        <div class="network-node-row p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-800">Regional Node</span>
                                <button type="button" class="remove-network-node-btn text-xs text-red-600 hover:text-red-800 font-semibold">
                                    <i class="fa-solid fa-trash-can mr-1"></i> Remove
                                </button>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-700 mb-1">Node Name</label>
                                    <input type="text" name="network_nodes[<?= $idx ?>][title]" value="<?= htmlspecialchars($node['title'] ?? '') ?>" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-700 mb-1">Specialization</label>
                                    <input type="text" name="network_nodes[<?= $idx ?>][tagline]" value="<?= htmlspecialchars($node['tagline'] ?? '') ?>" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-700 mb-1">Location</label>
                                    <input type="text" name="network_nodes[<?= $idx ?>][location]" value="<?= htmlspecialchars($node['location'] ?? '') ?>" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-700 mb-1">Icon Class</label>
                                    <input type="text" name="network_nodes[<?= $idx ?>][icon]" value="<?= htmlspecialchars($node['icon'] ?? 'fa-location-dot') ?>" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs font-mono">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block text-[11px] font-semibold text-slate-700 mb-1">Description</label>
                                    <textarea name="network_nodes[<?= $idx ?>][description]" rows="2" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs"><?= htmlspecialchars($node['description'] ?? '') ?></textarea>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <template id="network-node-template">
                    <div class="network-node-row p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-800">Regional Node</span>
                            <button type="button" class="remove-network-node-btn text-xs text-red-600 hover:text-red-800 font-semibold">
                                <i class="fa-solid fa-trash-can mr-1"></i> Remove
                            </button>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div><label class="block text-[11px] font-semibold text-slate-700 mb-1">Node Name</label><input type="text" name="network_nodes[__INDEX__][title]" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs"></div>
                            <div><label class="block text-[11px] font-semibold text-slate-700 mb-1">Specialization</label><input type="text" name="network_nodes[__INDEX__][tagline]" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs"></div>
                            <div><label class="block text-[11px] font-semibold text-slate-700 mb-1">Location</label><input type="text" name="network_nodes[__INDEX__][location]" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs"></div>
                            <div><label class="block text-[11px] font-semibold text-slate-700 mb-1">Icon Class</label><input type="text" name="network_nodes[__INDEX__][icon]" value="fa-location-dot" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs font-mono"></div>
                            <div class="sm:col-span-2"><label class="block text-[11px] font-semibold text-slate-700 mb-1">Description</label><textarea name="network_nodes[__INDEX__][description]" rows="2" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs"></textarea></div>
                        </div>
                    </div>
                </template>
            </div>

            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
                <div class="flex items-center space-x-2.5 pb-3 border-b border-slate-200">
                    <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-handshake"></i>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Networking Call to Action</h2>
                        <p class="text-[11px] text-slate-500">Edit the closing invitation and its three audience links.</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Badge</label>
                        <input type="text" name="networking_cta_badge" value="<?= htmlspecialchars($settings['networking_cta_badge'] ?? 'A Growing Network') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Heading</label>
                        <input type="text" name="networking_cta_title" value="<?= htmlspecialchars($settings['networking_cta_title'] ?? 'Connect with the NextGen ecosystem') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs font-bold">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Description</label>
                        <textarea name="networking_cta_desc" rows="2" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs"><?= htmlspecialchars($settings['networking_cta_desc'] ?? '') ?></textarea>
                    </div>
                    <?php for ($cta = 1; $cta <= 3; $cta++): ?>
                        <div class="p-3 bg-slate-50 border border-slate-200 space-y-2">
                            <label class="block text-[11px] font-bold text-slate-700">Link <?= $cta ?></label>
                            <input type="text" name="networking_cta<?= $cta ?>_text" value="<?= htmlspecialchars($settings["networking_cta{$cta}_text"] ?? '') ?>" placeholder="Button text" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs">
                            <input type="text" name="networking_cta<?= $cta ?>_url" value="<?= htmlspecialchars($settings["networking_cta{$cta}_url"] ?? '') ?>" placeholder="Link target" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs">
                        </div>
                    <?php endfor; ?>
                </div>
            </div>

        </div>

        <!-- ======================================================== -->
        <!-- TAB 5: ABOUT US PAGE -->
        <!-- ======================================================== -->
        <div id="tab-about" class="cms-tab-pane <?= $activeTab === 'about' ? '' : 'hidden' ?> space-y-6">
            
            <!-- 1. Hero Banner -->
            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
                <div class="flex items-center space-x-2.5 pb-3 border-b border-slate-200">
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-compass"></i>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">About Us Page Hero Banner</h2>
                        <p class="text-[11px] text-slate-500">Intro content and photo collage displayed at the top of about.php.</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Badge Tag</label>
                        <input type="text" name="about_hero_badge" value="<?= htmlspecialchars($settings['about_hero_badge'] ?? 'About Us') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-emerald-600">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Main Headline Part 1</label>
                            <input type="text" name="about_hero_title_main" value="<?= htmlspecialchars($settings['about_hero_title_main'] ?? 'Growing ideas into') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-emerald-600">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Headline Part 2 (Gradient Highlight)</label>
                            <input type="text" name="about_hero_title_highlight" value="<?= htmlspecialchars($settings['about_hero_title_highlight'] ?? 'a stronger food future') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-emerald-600">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Hero Subtext Description</label>
                        <textarea name="about_hero_desc" rows="3" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900 focus:outline-none focus:border-emerald-600 leading-relaxed"><?= htmlspecialchars($settings['about_hero_desc'] ?? '') ?></textarea>
                    </div>

                    <div class="pt-4 border-t border-slate-200">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-800">About Page Photo Collage</h3>
                        <p class="text-[11px] text-slate-500 mt-1">Upload JPG, PNG, or WebP photos up to 5MB. New uploads replace the current photo.</p>
                        <div class="grid md:grid-cols-3 gap-4 mt-3">
                            <?php for ($imageIndex = 1; $imageIndex <= 3; $imageIndex++):
                                $imageKey = "about_collage_image{$imageIndex}";
                                $altKey = "{$imageKey}_alt";
                                $currentImageUrl = !empty($settings[$imageKey]) ? getLogoUrl($settings[$imageKey], true) : '';
                            ?>
                                <div class="p-3 rounded-lg border border-slate-200 bg-slate-50 space-y-2">
                                    <span class="text-[11px] font-bold text-slate-700">Photo <?= $imageIndex ?></span>
                                    <?php if ($currentImageUrl !== ''): ?>
                                        <img src="<?= htmlspecialchars($currentImageUrl) ?>" alt="" class="w-full h-28 object-cover rounded-md bg-slate-200">
                                        <label class="inline-flex items-center text-[10px] text-red-600 cursor-pointer">
                                            <input type="checkbox" name="remove_<?= htmlspecialchars($imageKey) ?>" value="1" class="mr-1 rounded text-red-600 focus:ring-0">
                                            Remove current photo
                                        </label>
                                    <?php endif; ?>
                                    <input type="file" name="<?= htmlspecialchars($imageKey) ?>" accept="image/png,image/jpeg,image/webp" class="w-full text-[11px] text-slate-600 file:mr-2 file:py-1 file:px-2 file:rounded-md file:border-0 file:text-[10px] file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                                    <label class="block text-[10px] font-semibold text-slate-600">Image description (alt text)</label>
                                    <input type="text" name="<?= htmlspecialchars($altKey) ?>" value="<?= htmlspecialchars($settings[$altKey] ?? '') ?>" class="w-full px-2 py-1.5 bg-white border border-slate-300 rounded text-[11px] text-slate-800">
                                </div>
                            <?php endfor; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. What We Do -->
            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
                <div class="flex items-center space-x-2.5 pb-3 border-b border-slate-200">
                    <div class="w-8 h-8 rounded-lg bg-agro-50 text-agro-700 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-earth-asia"></i>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">What We Do</h2>
                        <p class="text-[11px] text-slate-500">The About page overview and four focus areas.</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Context Badge</label>
                            <input type="text" name="about_context_badge" value="<?= htmlspecialchars($settings['about_context_badge'] ?? 'What We Do') ?>" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs text-slate-900">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Main Heading</label>
                            <input type="text" name="about_context_title" value="<?= htmlspecialchars($settings['about_context_title'] ?? 'Backing the next generation of agricultural innovation') ?>" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs font-bold text-slate-900">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Narrative Paragraph 1</label>
                        <textarea name="about_context_p1" rows="2" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs text-slate-700"><?= htmlspecialchars($settings['about_context_p1'] ?? '') ?></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Narrative Paragraph 2</label>
                        <textarea name="about_context_p2" rows="2" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs text-slate-700"><?= htmlspecialchars($settings['about_context_p2'] ?? '') ?></textarea>
                    </div>

                    <div class="pt-2">
                        <label class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">Four Focus Areas</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <?php for ($b = 1; $b <= 4; $b++): ?>
                            <div class="p-3 bg-slate-50 rounded-lg border border-slate-200 space-y-2">
                                <span class="text-[11px] font-bold text-slate-800">Focus Area #<?= $b ?></span>
                                <div class="grid grid-cols-3 gap-2">
                                    <div class="col-span-2">
                                        <input type="text" name="about_bottle<?= $b ?>_title" value="<?= htmlspecialchars($settings["about_bottle{$b}_title"] ?? '') ?>" placeholder="Title" class="w-full px-2 py-1 bg-white border border-slate-300 rounded text-xs font-bold text-slate-900">
                                    </div>
                                    <div>
                                        <input type="text" name="about_bottle<?= $b ?>_icon" value="<?= htmlspecialchars($settings["about_bottle{$b}_icon"] ?? 'fa-circle') ?>" placeholder="FontAwesome" class="w-full px-2 py-1 bg-white border border-slate-300 rounded text-xs font-mono text-slate-700">
                                    </div>
                                </div>
                                <textarea name="about_bottle<?= $b ?>_desc" rows="2" class="w-full px-2 py-1 bg-white border border-slate-300 rounded text-[11px] text-slate-700"><?= htmlspecialchars($settings["about_bottle{$b}_desc"] ?? '') ?></textarea>
                            </div>
                            <?php endfor; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. How We Work -->
            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
                <div class="flex items-center space-x-2.5 pb-3 border-b border-slate-200">
                    <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-arrows-spin"></i>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">How We Work</h2>
                        <p class="text-[11px] text-slate-500">Manage the four steps shown on the About page.</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Section Badge</label>
                            <input type="text" name="about_flywheel_badge" value="<?= htmlspecialchars($settings['about_flywheel_badge'] ?? 'How We Work') ?>" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs text-slate-900">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Section Title</label>
                            <input type="text" name="about_flywheel_title" value="<?= htmlspecialchars($settings['about_flywheel_title'] ?? 'From local insight to lasting impact') ?>" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs font-bold text-slate-900">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                        <?php for ($fw = 1; $fw <= 4; $fw++): ?>
                        <div class="p-3 bg-slate-50 rounded-lg border border-slate-200 space-y-2">
                            <span class="text-xs font-bold text-emerald-800 bg-emerald-100 px-2 py-0.5 rounded inline-block">Flywheel Stage <?= $fw ?></span>
                            <input type="text" name="about_flywheel<?= $fw ?>_title" value="<?= htmlspecialchars($settings["about_flywheel{$fw}_title"] ?? '') ?>" placeholder="Stage Title" class="w-full px-2.5 py-1.5 bg-white border border-slate-300 rounded text-xs font-bold text-slate-900">
                            <textarea name="about_flywheel<?= $fw ?>_desc" rows="2" class="w-full px-2.5 py-1.5 bg-white border border-slate-300 rounded text-xs text-slate-700"><?= htmlspecialchars($settings["about_flywheel{$fw}_desc"] ?? '') ?></textarea>
                        </div>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>

            <!-- 4. Our Contribution -->
            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
                <div class="flex items-center space-x-2.5 pb-3 border-b border-slate-200">
                    <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-shapes"></i>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Our Contribution</h2>
                        <p class="text-[11px] text-slate-500">Four areas of impact highlighted on the About page.</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Section Badge</label>
                            <input type="text" name="about_pillars_badge" value="<?= htmlspecialchars($settings['about_pillars_badge'] ?? 'Our Contribution') ?>" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs text-slate-900">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Headline</label>
                            <input type="text" name="about_pillars_title" value="<?= htmlspecialchars($settings['about_pillars_title'] ?? 'Growing a more resilient agricultural future') ?>" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs font-bold text-slate-900">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Subtitle</label>
                            <input type="text" name="about_pillars_subtitle" value="<?= htmlspecialchars($settings['about_pillars_subtitle'] ?? 'We focus on the partnerships and practical changes that help agriculture thrive.') ?>" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs text-slate-700">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                        <?php for ($p = 1; $p <= 4; $p++): ?>
                        <div class="p-4 bg-slate-50 rounded-lg border border-slate-200 space-y-2">
                            <span class="text-xs font-bold text-slate-800">Contribution #<?= $p ?></span>
                            <div class="grid grid-cols-3 gap-2">
                                <div class="col-span-2">
                                    <input type="text" name="about_pillar<?= $p ?>_title" value="<?= htmlspecialchars($settings["about_pillar{$p}_title"] ?? '') ?>" placeholder="Title" class="w-full px-2.5 py-1.5 bg-white border border-slate-300 rounded text-xs font-bold text-slate-900">
                                </div>
                                <div>
                                    <input type="text" name="about_pillar<?= $p ?>_icon" value="<?= htmlspecialchars($settings["about_pillar{$p}_icon"] ?? 'fa-cube') ?>" placeholder="FontAwesome Icon" class="w-full px-2.5 py-1.5 bg-white border border-slate-300 rounded text-xs font-mono text-slate-700">
                                </div>
                            </div>
                            <textarea name="about_pillar<?= $p ?>_desc" rows="2" class="w-full px-2.5 py-1.5 bg-white border border-slate-300 rounded text-xs text-slate-700"><?= htmlspecialchars($settings["about_pillar{$p}_desc"] ?? '') ?></textarea>
                        </div>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>

            <!-- 5. Meet Our Team -->
            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
                <div class="flex items-center space-x-2.5 pb-3 border-b border-slate-200">
                    <div class="w-8 h-8 rounded-lg bg-purple-50 text-purple-700 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Meet Our Team</h2>
                        <p class="text-[11px] text-slate-500">Manage the people, portraits, and biographies displayed on about.php.</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Section Badge</label>
                            <input type="text" name="about_team_badge" value="<?= htmlspecialchars($settings['about_team_badge'] ?? 'Meet Our Team') ?>" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs text-slate-900">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Section Headline</label>
                            <input type="text" name="about_team_title" value="<?= htmlspecialchars($settings['about_team_title'] ?? 'People growing change together') ?>" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs font-bold text-slate-900">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Subtitle</label>
                            <input type="text" name="about_team_subtitle" value="<?= htmlspecialchars($settings['about_team_subtitle'] ?? 'A team bringing together agricultural knowledge, entrepreneurship, and a commitment to inclusive growth.') ?>" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs text-slate-700">
                        </div>
                    </div>

                    <!-- Dynamic Advisors Header & Add Button -->
                    <div class="flex items-center justify-between pt-4 border-t border-slate-200">
                        <div>
                            <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Advisors & Key Leaders List</h3>
                            <p class="text-[11px] text-slate-500">Manage advisors, upload portraits, or add new members to the leadership board.</p>
                        </div>
                        <button type="button" id="add-advisor-btn" class="px-3.5 py-1.5 bg-purple-700 hover:bg-purple-800 text-white font-bold text-xs rounded-lg transition shadow-sm flex items-center">
                            <i class="fa-solid fa-user-plus mr-1.5"></i> Add New Advisor
                        </button>
                    </div>

                    <div id="advisors-list" class="space-y-4 pt-2">
                        <?php 
                        $aboutAdvisors = getAboutAdvisors();
                        foreach ($aboutAdvisors as $k => $adv): 
                            $hasImg = !empty($adv['image']) && file_exists(__DIR__ . '/../' . $adv['image']);
                            $advNum = $k + 1;
                        ?>
                        <div class="advisor-item p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-3">
                            <div class="flex items-center justify-between pb-2 border-b border-slate-200">
                                <span class="text-xs font-bold text-slate-800 flex items-center">
                                    <i class="fa-solid fa-user-tie text-purple-600 mr-2"></i>
                                    Advisor #<span class="advisor-item-num"><?= $advNum ?></span>: <span class="ml-1 text-slate-900"><?= htmlspecialchars($adv['name'] ?? 'New Advisor') ?></span>
                                </span>
                                <button type="button" class="remove-advisor-btn text-xs text-red-600 hover:text-red-800 font-semibold flex items-center transition">
                                    <i class="fa-solid fa-trash-can mr-1"></i> Remove Advisor
                                </button>
                            </div>

                            <input type="hidden" name="advisors[<?= $k ?>][existing_image]" value="<?= htmlspecialchars($adv['image'] ?? '') ?>">
                            <input type="hidden" name="advisors[<?= $k ?>][color]" value="<?= htmlspecialchars($adv['color'] ?? 'from-agro-700 to-agro-900 text-white') ?>">

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div class="sm:col-span-2">
                                    <label class="block text-[11px] font-semibold text-slate-700 mb-1">Full Name *</label>
                                    <input type="text" name="advisors[<?= $k ?>][name]" value="<?= htmlspecialchars($adv['name'] ?? '') ?>" placeholder="e.g. Dr. Rafiqul Alam" required class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs font-bold text-slate-900">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-700 mb-1">Initials (Badge Fallback)</label>
                                    <input type="text" name="advisors[<?= $k ?>][initials]" value="<?= htmlspecialchars($adv['initials'] ?? '') ?>" placeholder="RA" maxlength="4" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs font-bold text-center text-slate-900">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-700 mb-1">Role / Designation</label>
                                    <input type="text" name="advisors[<?= $k ?>][role]" value="<?= htmlspecialchars($adv['role'] ?? '') ?>" placeholder="e.g. Executive Director & Co-Founder" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs font-semibold text-agro-700">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-700 mb-1">
                                        <i class="fa-solid fa-camera text-agro-600 mr-1"></i> Photo Portrait
                                    </label>
                                    <div class="flex items-center space-x-3 p-2 bg-white border border-slate-300 rounded-lg">
                                        <?php if ($hasImg): ?>
                                            <div class="w-10 h-10 rounded-lg overflow-hidden border border-slate-300 bg-slate-100 shrink-0">
                                                <img src="../<?= htmlspecialchars($adv['image']) ?>" alt="Photo" class="w-full h-full object-cover">
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <span class="text-[11px] text-slate-700 font-medium block truncate"><?= htmlspecialchars(basename($adv['image'])) ?></span>
                                                <label class="inline-flex items-center text-[10px] text-red-600 hover:text-red-700 cursor-pointer">
                                                    <input type="checkbox" name="advisors[<?= $k ?>][remove_image]" value="1" class="mr-1 rounded text-red-600 focus:ring-0">
                                                    Remove photo
                                                </label>
                                            </div>
                                        <?php else: ?>
                                            <div class="w-10 h-10 rounded-lg bg-slate-200 border border-slate-300 flex items-center justify-center text-slate-600 text-xs font-bold shrink-0">
                                                <?= htmlspecialchars(!empty($adv['initials']) ? $adv['initials'] : 'AD') ?>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <span class="text-[11px] text-slate-400 italic">No image (initials badge)</span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="mt-1.5">
                                        <input type="file" name="advisor_image_<?= $k ?>" accept="image/png, image/jpeg, image/webp" class="w-full text-xs text-slate-600 file:mr-2 file:py-1 file:px-2.5 file:rounded-md file:border-0 file:text-[11px] file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100 cursor-pointer">
                                        <span class="text-[10px] text-slate-400 block mt-0.5">JPG, PNG, WebP up to 5MB</span>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label class="block text-[11px] font-semibold text-slate-700 mb-1">Bio / Track Record</label>
                                <textarea name="advisors[<?= $k ?>][bio]" rows="2" class="w-full px-2.5 py-1.5 bg-white border border-slate-300 rounded text-xs text-slate-700" placeholder="Brief background, research experience, or career achievements..."><?= htmlspecialchars($adv['bio'] ?? '') ?></textarea>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- 6. Our Programmes -->
            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
                <div class="flex items-center space-x-2.5 pb-3 border-b border-slate-200">
                    <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-seedling"></i>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Our Programmes</h2>
                        <p class="text-[11px] text-slate-500">Edit this section’s heading here; programme cards are managed in the Programs Manager.</p>
                    </div>
                </div>
                <div class="grid sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Section Badge</label>
                        <input type="text" name="about_programs_badge" value="<?= htmlspecialchars($settings['about_programs_badge'] ?? 'Our Programmes') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-900">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Section Heading</label>
                        <input type="text" name="about_programs_title" value="<?= htmlspecialchars($settings['about_programs_title'] ?? 'Support for every stage of growth') ?>" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs font-bold text-slate-900">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Section Description</label>
                        <textarea name="about_programs_desc" rows="2" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-700"><?= htmlspecialchars($settings['about_programs_desc'] ?? 'Explore the programmes that help founders and researchers turn promising ideas into real-world impact.') ?></textarea>
                    </div>
                </div>
            </div>

        </div>

        <!-- Sticky Submit Button Bar -->
        <div class="sticky bottom-4 z-20 bg-white/95 backdrop-blur-md p-4 rounded-xl border border-slate-300 shadow-lg flex items-center justify-between">
            <span class="text-xs text-slate-500">
                <i class="fa-solid fa-cloud-arrow-up mr-1 text-emerald-600"></i> Uses MySQL when connected; JSON files are the offline fallback
            </span>
            <div class="flex items-center space-x-3">
                <a href="index.php" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-lg transition border border-slate-300">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs rounded-lg shadow-sm transition flex items-center">
                    <i class="fa-solid fa-floppy-disk mr-2"></i> Save & Publish Changes
                </button>
            </div>
        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabButtons = document.querySelectorAll('.cms-tab-btn');
    const tabPanes = document.querySelectorAll('.cms-tab-pane');

    tabButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const target = this.getAttribute('data-tab-target');

            // Reset buttons
            tabButtons.forEach(b => {
                b.classList.remove('bg-emerald-700', 'text-white', 'border-emerald-700', 'shadow-sm');
                b.classList.add('bg-white', 'text-slate-700', 'border-slate-300');
            });

            // Activate clicked button
            this.classList.remove('bg-white', 'text-slate-700', 'border-slate-300');
            this.classList.add('bg-emerald-700', 'text-white', 'border-emerald-700', 'shadow-sm');

            // Toggle panes
            tabPanes.forEach(pane => {
                if (pane.id === target) {
                    pane.classList.remove('hidden');
                } else {
                    pane.classList.add('hidden');
                }
            });
        });
    });

    document.querySelectorAll('.alert-close-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const box = this.closest('.alert-box');
            if (box) box.style.display = 'none';
        });
    });

    // Dynamic Matrix Rows Add & Remove
    const matrixList = document.getElementById('matrix-rows-list');
    const addMatrixRowBtn = document.getElementById('add-matrix-row-btn');

    if (addMatrixRowBtn && matrixList) {
        addMatrixRowBtn.addEventListener('click', function() {
            const rowCount = matrixList.querySelectorAll('.matrix-row-item').length;
            const newIndex = Date.now();
            const newRowNum = rowCount + 1;

            const div = document.createElement('div');
            div.className = 'matrix-row-item p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-3';
            div.innerHTML = `
                <div class="flex items-center justify-between pb-2 border-b border-slate-200">
                    <span class="text-xs font-bold text-slate-800 flex items-center">
                        <i class="fa-solid fa-grip-lines text-slate-400 mr-2 cursor-grab"></i>
                        Row #<span class="matrix-row-num">${newRowNum}</span>
                    </span>
                    <button type="button" class="remove-matrix-row-btn text-xs text-red-600 hover:text-red-800 font-semibold flex items-center">
                        <i class="fa-solid fa-trash-can mr-1"></i> Remove
                    </button>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="sm:col-span-2">
                        <label class="block text-[11px] font-semibold text-slate-700 mb-1">Capability / Resource Title</label>
                        <input type="text" name="matrix_rows[${newIndex}][title]" value="" placeholder="e.g. Cold Chain Storage" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs font-bold text-slate-900">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-700 mb-1">FontAwesome Icon Class</label>
                        <input type="text" name="matrix_rows[${newIndex}][icon]" value="fa-solid fa-cube text-agro-600" placeholder="fa-solid fa-tractor text-agro-600" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs font-mono text-slate-700">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 pt-2">
                    <div class="p-2.5 bg-white rounded-lg border border-slate-200 space-y-1.5">
                        <label class="block text-[11px] font-semibold text-emerald-700">Col 1 Value (Pre-Seed)</label>
                        <input type="text" name="matrix_rows[${newIndex}][col1]" value="" placeholder="Feature details" class="w-full px-2 py-1 bg-white border border-slate-300 rounded text-xs text-slate-900">
                        <label class="inline-flex items-center text-[10px] text-slate-600 font-medium cursor-pointer">
                            <input type="checkbox" name="matrix_rows[${newIndex}][col1_check]" value="1" class="mr-1.5 rounded text-emerald-600 focus:ring-0">
                            Green Check & Bold
                        </label>
                    </div>
                    <div class="p-2.5 bg-white rounded-lg border border-slate-200 space-y-1.5">
                        <label class="block text-[11px] font-semibold text-amber-700">Col 2 Value (Scaling)</label>
                        <input type="text" name="matrix_rows[${newIndex}][col2]" value="" placeholder="Feature details" class="w-full px-2 py-1 bg-white border border-slate-300 rounded text-xs text-slate-900">
                        <label class="inline-flex items-center text-[10px] text-slate-600 font-medium cursor-pointer">
                            <input type="checkbox" name="matrix_rows[${newIndex}][col2_check]" value="1" class="mr-1.5 rounded text-emerald-600 focus:ring-0">
                            Green Check & Bold
                        </label>
                    </div>
                    <div class="p-2.5 bg-white rounded-lg border border-slate-200 space-y-1.5">
                        <label class="block text-[11px] font-semibold text-sky-700">Col 3 Value (Academic)</label>
                        <input type="text" name="matrix_rows[${newIndex}][col3]" value="" placeholder="Feature details" class="w-full px-2 py-1 bg-white border border-slate-300 rounded text-xs text-slate-900">
                        <label class="inline-flex items-center text-[10px] text-slate-600 font-medium cursor-pointer">
                            <input type="checkbox" name="matrix_rows[${newIndex}][col3_check]" value="1" class="mr-1.5 rounded text-emerald-600 focus:ring-0">
                            Green Check & Bold
                        </label>
                    </div>
                    <div class="p-2.5 bg-white rounded-lg border border-slate-200 space-y-1.5">
                        <label class="block text-[11px] font-semibold text-slate-700">Col 4 Value (Corporate)</label>
                        <input type="text" name="matrix_rows[${newIndex}][col4]" value="" placeholder="Feature details" class="w-full px-2 py-1 bg-white border border-slate-300 rounded text-xs text-slate-900">
                        <label class="inline-flex items-center text-[10px] text-slate-600 font-medium cursor-pointer">
                            <input type="checkbox" name="matrix_rows[${newIndex}][col4_check]" value="1" class="mr-1.5 rounded text-emerald-600 focus:ring-0">
                            Green Check & Bold
                        </label>
                    </div>
                </div>
            `;
            matrixList.appendChild(div);
        });

        matrixList.addEventListener('click', function(e) {
            const btn = e.target.closest('.remove-matrix-row-btn');
            if (btn) {
                const item = btn.closest('.matrix-row-item');
                if (item && confirm('Are you sure you want to remove this capability row from the matrix?')) {
                    item.remove();
                    matrixList.querySelectorAll('.matrix-row-item').forEach((row, i) => {
                        const numSpan = row.querySelector('.matrix-row-num');
                        if (numSpan) numSpan.textContent = i + 1;
                    });
                }
            }
        });
    }

    // Dynamic Advisors Add & Remove
    const advisorsList = document.getElementById('advisors-list');
    const addAdvisorBtn = document.getElementById('add-advisor-btn');

    if (addAdvisorBtn && advisorsList) {
        addAdvisorBtn.addEventListener('click', function() {
            const advisorCount = advisorsList.querySelectorAll('.advisor-item').length;
            const newIndex = Date.now();
            const newAdvNum = advisorCount + 1;

            const div = document.createElement('div');
            div.className = 'advisor-item p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-3';
            div.innerHTML = `
                <div class="flex items-center justify-between pb-2 border-b border-slate-200">
                    <span class="text-xs font-bold text-slate-800 flex items-center">
                        <i class="fa-solid fa-user-tie text-purple-600 mr-2"></i>
                        Advisor #<span class="advisor-item-num">${newAdvNum}</span> (New)
                    </span>
                    <button type="button" class="remove-advisor-btn text-xs text-red-600 hover:text-red-800 font-semibold flex items-center transition">
                        <i class="fa-solid fa-trash-can mr-1"></i> Remove Advisor
                    </button>
                </div>

                <input type="hidden" name="advisors[${newIndex}][existing_image]" value="">
                <input type="hidden" name="advisors[${newIndex}][color]" value="from-purple-600 to-purple-800 text-white">

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="sm:col-span-2">
                        <label class="block text-[11px] font-semibold text-slate-700 mb-1">Full Name *</label>
                        <input type="text" name="advisors[${newIndex}][name]" value="" placeholder="e.g. Dr. Jane Doe" required class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs font-bold text-slate-900">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-700 mb-1">Initials (Badge Fallback)</label>
                        <input type="text" name="advisors[${newIndex}][initials]" value="" placeholder="JD" maxlength="4" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs font-bold text-center text-slate-900">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-700 mb-1">Role / Designation</label>
                        <input type="text" name="advisors[${newIndex}][role]" value="" placeholder="e.g. Principal Agritech Fellow" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs font-semibold text-agro-700">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-700 mb-1">
                            <i class="fa-solid fa-camera text-agro-600 mr-1"></i> Upload Photo
                        </label>
                        <input type="file" name="advisor_image_${newIndex}" accept="image/png, image/jpeg, image/webp" class="w-full text-xs text-slate-600 file:mr-2 file:py-1 file:px-2.5 file:rounded-md file:border-0 file:text-[11px] file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100 cursor-pointer">
                        <span class="text-[10px] text-slate-400 block mt-0.5">JPG, PNG, WebP up to 5MB</span>
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-semibold text-slate-700 mb-1">Bio / Track Record</label>
                    <textarea name="advisors[${newIndex}][bio]" rows="2" class="w-full px-2.5 py-1.5 bg-white border border-slate-300 rounded text-xs text-slate-700" placeholder="Brief background, research experience, or career achievements..."></textarea>
                </div>
            `;
            advisorsList.appendChild(div);
        });

        advisorsList.addEventListener('click', function(e) {
            const btn = e.target.closest('.remove-advisor-btn');
            if (btn) {
                const item = btn.closest('.advisor-item');
                if (item && confirm('Are you sure you want to remove this advisor from the board?')) {
                    item.remove();
                    advisorsList.querySelectorAll('.advisor-item').forEach((row, i) => {
                        const numSpan = row.querySelector('.advisor-item-num');
                        if (numSpan) numSpan.textContent = i + 1;
                    });
                }
            }
        });
    }

    const networkNodeList = document.getElementById('network-node-list');
    const addNetworkNodeBtn = document.getElementById('add-network-node-btn');
    const networkNodeTemplate = document.getElementById('network-node-template');

    if (networkNodeList && addNetworkNodeBtn && networkNodeTemplate) {
        let nextNetworkNodeIndex = networkNodeList.querySelectorAll('.network-node-row').length;
        addNetworkNodeBtn.addEventListener('click', function() {
            const node = networkNodeTemplate.content.cloneNode(true);
            node.querySelectorAll('[name]').forEach(function(input) {
                input.name = input.name.replace(/__INDEX__/g, String(nextNetworkNodeIndex));
            });
            nextNetworkNodeIndex++;
            networkNodeList.appendChild(node);
        });

        networkNodeList.addEventListener('click', function(event) {
            const button = event.target.closest('.remove-network-node-btn');
            if (button) {
                const row = button.closest('.network-node-row');
                if (row) row.remove();
            }
        });
    }
});
</script>

<?php renderAdminFooter(); ?>
