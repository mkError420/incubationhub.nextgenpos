<?php
$currentPage = 'contact';
$pageTitle = 'Apply & Connect | NextGen Farming Incubation Hub';
$pageDescription = 'Apply for incubation, partner as an investor, collaborate as an organization, or mentor agri-founders with NextGen Farming Incubation Hub.';
require_once __DIR__ . '/includes/header.php';

$contactPageBadge = getSiteSetting('contact_page_badge', 'Contact the Hub');
$contactPageTitle = getSiteSetting('contact_page_title', "Let's build a stronger food future together.");
$contactPageDesc = getSiteSetting('contact_page_desc', 'Tell us about your work and how you would like to engage with the NextGen Farming Incubation Hub. Choose the most relevant track and our team will follow up.');
$contactFormTitle = getSiteSetting('contact_form_title', 'Send us an enquiry');
$contactFormStep1 = getSiteSetting('contact_form_step1', '1. Choose your area of interest');
$contactFormStep2 = getSiteSetting('contact_form_step2', '2. Your contact details');
$contactFormStep3 = getSiteSetting('contact_form_step3', '3. Tell us more');
$contactSubmitLabel = getSiteSetting('contact_submit_label', 'Send enquiry');
$contactPrivacyNote = getSiteSetting('contact_privacy_note', 'Your information will only be used to respond to this enquiry.');
$contactResponseTitle = getSiteSetting('contact_response_title', 'What happens next');
$contactResponseTime = getSiteSetting('contact_response_time', 'Within two business days');
$contactResponseDesc = getSiteSetting('contact_response_desc', 'We will review your message and direct it to the relevant team.');
$contactOfficeTitle = getSiteSetting('contact_office_title', 'Dhaka operations hub');
$contactInboxesTitle = getSiteSetting('contact_inboxes_title', 'Direct sector inboxes');
?>

<section class="border-b border-[#e7e4d8] bg-[#f7f6f1]">
    <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 sm:py-18 lg:px-8">
        <div class="max-w-3xl">
            <span class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.16em] text-[#81652a]">
                <span class="h-px w-7 bg-[#a98a4a]"></span><?= htmlspecialchars($contactPageBadge) ?>
            </span>
            <h1 class="mt-4 text-4xl font-bold leading-tight tracking-tight text-[#18332c] sm:text-5xl">
                <?= htmlspecialchars($contactPageTitle) ?>
            </h1>
            <p class="mt-5 max-w-2xl text-base leading-relaxed text-slate-600 sm:text-lg">
                <?= htmlspecialchars($contactPageDesc) ?>
            </p>
        </div>
    </div>
</section>

<section class="bg-white py-12 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12 lg:gap-10">
            
            <div class="lg:col-span-7">
                
                <div class="relative border border-[#d8d5ca] bg-white p-5 shadow-sm sm:p-8">
                    
                    <!-- Alert Message Container for AJAX feedback -->
                    <div id="form-alert-container"></div>
                    <div class="mb-7 border-b border-[#e7e4d8] pb-5">
                        <span class="text-xs font-bold uppercase tracking-[0.14em] text-[#81652a]">NextGen Farming Incubation Hub</span>
                        <h2 class="mt-2 text-2xl font-bold text-[#18332c]"><?= htmlspecialchars($contactFormTitle) ?></h2>
                    </div>

                    <!-- Category Selector Pills -->
                    <div class="mb-8">
                        <label class="mb-3 block text-xs font-bold uppercase tracking-wider text-slate-700">
                            <?= htmlspecialchars($contactFormStep1) ?> <span class="text-red-600">*</span>
                        </label>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                            
                            <button type="button" data-category="Entrepreneur" class="category-pill-btn contact-category-active flex flex-col items-center justify-center space-y-1.5 border border-[#d8d5ca] bg-white p-3.5 text-center text-slate-700 transition">
                                <i class="fa-solid fa-seedling text-lg"></i>
                                <span class="text-xs font-bold">Entrepreneur</span>
                            </button>

                            <button type="button" data-category="Investor" class="category-pill-btn flex flex-col items-center justify-center space-y-1.5 border border-[#d8d5ca] bg-white p-3.5 text-center text-slate-700 transition hover:border-[#a98a4a]">
                                <i class="fa-solid fa-chart-line text-lg"></i>
                                <span class="text-xs font-bold">Investor</span>
                            </button>

                            <button type="button" data-category="Support Organisation" class="category-pill-btn flex flex-col items-center justify-center space-y-1.5 border border-[#d8d5ca] bg-white p-3.5 text-center text-slate-700 transition hover:border-[#a98a4a]">
                                <i class="fa-solid fa-building-columns text-lg"></i>
                                <span class="text-xs font-bold">Organisation</span>
                            </button>

                            <button type="button" data-category="Mentor" class="category-pill-btn flex flex-col items-center justify-center space-y-1.5 border border-[#d8d5ca] bg-white p-3.5 text-center text-slate-700 transition hover:border-[#a98a4a]">
                                <i class="fa-solid fa-user-graduate text-lg"></i>
                                <span class="text-xs font-bold">Mentor</span>
                            </button>

                        </div>
                    </div>

                    <!-- Main Form (Handled via jQuery AJAX to api/submit.php) -->
                    <form id="hub-contact-form" class="space-y-6">
                        
                        <!-- Hidden category input bound to pills -->
                        <input type="hidden" name="category" id="selected-category-input" value="Entrepreneur">
                        
                        <!-- Anti-spam Honeypot -->
                        <div class="hidden">
                            <label>Leave this empty</label>
                            <input type="text" name="website_trap" tabindex="-1" autocomplete="off">
                        </div>

                        <!-- Step 2: Information Fields -->
                        <div class="border-t border-[#e7e4d8] pt-6">
                            <span class="mb-4 block text-xs font-bold uppercase tracking-wider text-slate-700">
                                <?= htmlspecialchars($contactFormStep2) ?>
                            </span>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                
                                <div>
                                    <label for="full_name" class="block text-xs font-bold text-slate-700 mb-1">
                                        Full Name <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" id="full_name" name="full_name" required placeholder="e.g. Tanvir Ahmed" class="w-full border border-[#d8d5ca] bg-[#fbfaf6] px-4 py-3 text-sm text-slate-900 form-input-focus transition">
                                </div>

                                <div>
                                    <label for="email" class="block text-xs font-bold text-slate-700 mb-1">
                                        Email Address <span class="text-red-500">*</span>
                                    </label>
                                    <input type="email" id="email" name="email" required placeholder="e.g. tanvir@krishisense.bd" class="w-full border border-[#d8d5ca] bg-[#fbfaf6] px-4 py-3 text-sm text-slate-900 form-input-focus transition">
                                </div>

                                <div>
                                    <label for="phone" class="block text-xs font-bold text-slate-700 mb-1">
                                        Phone / WhatsApp Number
                                    </label>
                                    <input type="tel" id="phone" name="phone" placeholder="+880 1712-000000" class="w-full border border-[#d8d5ca] bg-[#fbfaf6] px-4 py-3 text-sm text-slate-900 form-input-focus transition">
                                </div>

                                <div>
                                    <label for="organization" class="block text-xs font-bold text-slate-700 mb-1">
                                        Venture / Firm / Institution Name
                                    </label>
                                    <input type="text" id="organization" name="organization" placeholder="e.g. KrishiSense Technologies Ltd." class="w-full border border-[#d8d5ca] bg-[#fbfaf6] px-4 py-3 text-sm text-slate-900 form-input-focus transition">
                                </div>

                            </div>
                        </div>

                        <!-- Step 3: Track Specific Details -->
                        <div class="space-y-5 border-t border-[#e7e4d8] pt-6">
                            <span class="mb-2 block text-xs font-bold uppercase tracking-wider text-slate-700">
                                <?= htmlspecialchars($contactFormStep3) ?>
                            </span>

                            <div>
                                <label for="sub_interest" class="block text-xs font-bold text-slate-700 mb-1">
                                    Specific Program or Engagement Track
                                </label>
                                <select id="sub_interest" name="sub_interest" class="w-full border border-[#d8d5ca] bg-[#fbfaf6] px-4 py-3 text-sm text-slate-900 form-input-focus transition">
                                    <!-- Options populated dynamically by jQuery -->
                                    <option value="AgriTech Ignite Accelerator (Early Stage)">AgriTech Ignite Accelerator (Early Stage)</option>
                                    <option value="HarvestScale Growth Cohort (Series Seed/A)">HarvestScale Growth Cohort (Series Seed/A)</option>
                                    <option value="Seed Fundraising & Investor Matching">Seed Fundraising & Investor Matching</option>
                                    <option value="Farmland Pilot Testing & Lab Access">Farmland Pilot Testing & Lab Access</option>
                                    <option value="Export Market & Value Chain Linkages">Export Market & Value Chain Linkages</option>
                                </select>
                            </div>

                            <div>
                                <label id="extra-field-label" for="pitch_url" class="block text-xs font-bold text-slate-700 mb-1">
                                    Pitch Deck URL or Venture Website
                                </label>
                                <input type="url" id="pitch_url" name="pitch_url" placeholder="https://krishisense.bd or Google Drive link" class="w-full border border-[#d8d5ca] bg-[#fbfaf6] px-4 py-3 text-sm text-slate-900 form-input-focus transition">
                                <span id="extra-field-help" class="text-[11px] text-slate-400 mt-1 block">Link to your pitch deck, MVP demo video, or company overview</span>
                            </div>

                            <div>
                                <label for="message" class="block text-xs font-bold text-slate-700 mb-1">
                                    Brief Overview & Objectives <span class="text-red-500">*</span>
                                </label>
                                <textarea id="message" name="message" rows="5" required placeholder="Please tell us about your agribusiness model, the farming challenge you solve in Bangladesh or emerging markets, your traction, and how the hub can support you..." class="w-full border border-[#d8d5ca] bg-[#fbfaf6] px-4 py-3 text-sm text-slate-900 form-input-focus transition leading-relaxed"></textarea>
                            </div>

                        </div>

                        <!-- Submission Action -->
                        <div class="pt-4">
                            <button id="btn-submit-form" type="submit" data-default-text="<?= htmlspecialchars($contactSubmitLabel, ENT_QUOTES, 'UTF-8') ?>" class="flex w-full items-center justify-center space-x-2 border border-[#18332c] bg-[#18332c] px-6 py-4 text-sm font-bold text-white transition hover:bg-[#24483e] sm:text-base">
                                <i class="fa-solid fa-spinner fa-spin hidden btn-spinner"></i>
                                <span class="btn-text"><?= htmlspecialchars($contactSubmitLabel) ?></span>
                                <i class="fa-solid fa-paper-plane text-[#e2c986] text-xs"></i>
                            </button>
                            <p class="mt-3 flex items-center justify-center text-center text-xs text-slate-500">
                                <i class="fa-solid fa-lock mr-1.5 text-[#81652a]"></i>
                                <?= htmlspecialchars($contactPrivacyNote) ?>
                            </p>
                        </div>

                    </form>

                </div>

            </div>

            <!-- Contact details -->
            <div class="space-y-5 lg:col-span-5">
                
                <!-- Response SLA Box -->
                <div class="border border-[#d8d5ca] bg-[#f7f6f1] p-6">
                    <span class="text-xs font-bold uppercase tracking-[0.14em] text-[#81652a]">Response</span>
                    <h3 class="mt-2 text-lg font-bold text-[#18332c]"><?= htmlspecialchars($contactResponseTitle) ?></h3>
                    <p class="mt-2 text-sm font-semibold text-[#705622]"><?= htmlspecialchars($contactResponseTime) ?></p>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600"><?= htmlspecialchars($contactResponseDesc) ?></p>
                </div>

                <!-- Office Contact Card -->
                <div class="space-y-4 border border-[#d8d5ca] bg-white p-6">
                    <h3 class="border-l-2 border-[#81652a] pl-3 text-sm font-bold uppercase tracking-wider text-[#18332c]">
                        <?= htmlspecialchars($contactOfficeTitle) ?>
                    </h3>

                    <div class="space-y-3 text-xs text-slate-600">
                        <div class="flex items-start space-x-3">
                            <i class="fa-solid fa-location-dot mt-1 text-[#81652a]"></i>
                            <div>
                                <strong class="text-slate-800 block">Headquarters:</strong>
                                <span><?= htmlspecialchars(getSiteSetting('contact_address', 'Level 7, Venture Tower, Road 11, Gulshan-2, Dhaka 1212, Bangladesh')) ?></span>
                            </div>
                        </div>

                        <div class="flex items-start space-x-3">
                            <i class="fa-solid fa-envelope mt-1 text-[#81652a]"></i>
                            <div>
                                <strong class="text-slate-800 block">General Inquiries:</strong>
                                <span><?= htmlspecialchars(getSiteSetting('contact_email', 'connect@nextgenfarminghub.bd')) ?></span>
                            </div>
                        </div>

                        <div class="flex items-start space-x-3">
                            <i class="fa-solid fa-phone mt-1 text-[#81652a]"></i>
                            <div>
                                <strong class="text-slate-800 block">Telephone:</strong>
                                <span><?= htmlspecialchars(getSiteSetting('contact_phone', '+880 2 988-5544 / +880 1711-002233')) ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dedicated Inboxes -->
                <div class="space-y-3 border border-[#d8d5ca] bg-white p-6 text-xs">
                    <h4 class="font-bold uppercase tracking-wider text-[#18332c]"><?= htmlspecialchars($contactInboxesTitle) ?></h4>
                    
                    <div class="flex items-center justify-between border border-[#e7e4d8] bg-[#fbfaf6] p-3">
                        <div>
                            <span class="font-bold text-slate-800 block">Startup Admissions</span>
                            <span class="text-slate-500"><?= htmlspecialchars(getSiteSetting('admissions_email', 'accelerate@nextgenfarminghub.bd')) ?></span>
                        </div>
                        <i class="fa-solid fa-seedling text-[#81652a]"></i>
                    </div>

                    <div class="flex items-center justify-between border border-[#e7e4d8] bg-[#fbfaf6] p-3">
                        <div>
                            <span class="font-bold text-slate-800 block">Investor Relations</span>
                            <span class="text-slate-500"><?= htmlspecialchars(getSiteSetting('investors_email', 'investors@nextgenfarminghub.bd')) ?></span>
                        </div>
                        <i class="fa-solid fa-chart-line text-[#81652a]"></i>
                    </div>

                    <div class="flex items-center justify-between border border-[#e7e4d8] bg-[#fbfaf6] p-3">
                        <div>
                            <span class="font-bold text-slate-800 block">Institutional Alliances</span>
                            <span class="text-slate-500"><?= htmlspecialchars(getSiteSetting('contact_email', 'partners@nextgenfarminghub.bd')) ?></span>
                        </div>
                        <i class="fa-solid fa-handshake text-[#81652a]"></i>
                    </div>
                </div>

            </div>

        </div>

    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
