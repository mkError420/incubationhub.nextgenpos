<?php
$currentPage = 'programs';
$pageTitle = 'Accelerator Programs & Residencies | NextGen Farming Incubation Hub';
$pageDescription = 'Discover NextGen Farming Incubation Hub accelerator cohorts, deep-tech founder residencies, seed capital, and farmland living labs in Bangladesh and emerging markets.';
require_once __DIR__ . '/includes/header.php';

$progBadge = getSiteSetting('programs_badge', 'Structured Incubation Tracks');
$progTitle = getSiteSetting('programs_title', 'Programs & Founder Residencies');
$progDesc = getSiteSetting('programs_desc', 'From early lab prototypes to multi-district commercial scale, our specialized tracks provide catalytic risk capital, empirical farmland living labs, and global venture guidance.');
$tracksBadge = getSiteSetting('programs_tracks_badge', 'Explore Our Cohorts');
$tracksTitle = getSiteSetting('programs_tracks_title', 'Find the right track for your next step');
$tracksDesc = getSiteSetting('programs_tracks_desc', 'Search, filter, and compare our active programs. Expand any track to review eligibility, benefits, and application steps.');
$curriculumBadge = getSiteSetting('programs_curriculum_badge', 'The Programme Journey');
$curriculumTitle = getSiteSetting('programs_curriculum_title', 'A practical path from insight to impact');
$curriculumDesc = getSiteSetting('programs_curriculum_desc', 'Each cohort combines customer discovery, field validation, commercial planning, and a clear next step for growth.');
$faqBadge = getSiteSetting('programs_faq_badge', 'Need to Know');
$faqTitle = getSiteSetting('programs_faq_title', 'Frequently Asked Questions');
$activePrograms = getPrograms(true);

$formatProgramDate = static function ($value) {
    if (empty($value)) {
        return 'To be announced';
    }
    $timestamp = strtotime($value);
    return $timestamp === false ? $value : date('j M Y', $timestamp);
};

$programStages = [];
$programAvailability = [];
foreach ($activePrograms as $program) {
    $stage = trim(explode('•', $program['stage_tag'] ?? '')[0]);
    $availability = trim($program['badge_status'] ?? '');
    if ($stage !== '') {
        $programStages[$stage] = $stage;
    }
    if ($availability !== '') {
        $programAvailability[$availability] = $availability;
    }
}
?>

<section class="bg-[#f7f6f1] border-b border-[#e7e4d8]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
        <div class="max-w-3xl">
            <span class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.16em] text-[#81652a]">
                <span class="w-7 h-px bg-[#a98a4a]"></span><?= htmlspecialchars($progBadge) ?>
            </span>
            <h1 class="mt-4 text-4xl sm:text-5xl font-serif font-bold text-[#18332c] tracking-tight leading-tight">
                <?= htmlspecialchars($progTitle) ?>
            </h1>
            <p class="mt-5 max-w-2xl text-base sm:text-lg text-slate-600 leading-relaxed">
                <?= htmlspecialchars($progDesc) ?>
            </p>
        </div>
    </div>
</section>

<section id="program-directory" class="py-16 sm:py-20 bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <header class="max-w-3xl mb-9">
            <span class="text-xs font-bold uppercase tracking-[0.16em] text-[#81652a]"><?= htmlspecialchars($tracksBadge) ?></span>
            <h2 class="mt-2 text-3xl sm:text-4xl font-serif font-bold text-[#18332c]"><?= htmlspecialchars($tracksTitle) ?></h2>
            <p class="mt-3 text-sm sm:text-base text-slate-600 leading-relaxed"><?= htmlspecialchars($tracksDesc) ?></p>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 p-4 bg-[#f7f6f1] border border-[#e7e4d8]">
            <label class="md:col-span-1">
                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1.5">Search programs</span>
                <input id="program-search" type="search" placeholder="Name, stage, or support" class="w-full px-3 py-2.5 bg-white border border-slate-300 text-sm text-slate-800 focus:outline-none focus:border-[#81652a]">
            </label>
            <label>
                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1.5">Stage</span>
                <select id="program-stage-filter" class="w-full px-3 py-2.5 bg-white border border-slate-300 text-sm text-slate-800 focus:outline-none focus:border-[#81652a]">
                    <option value="">All stages</option>
                    <?php foreach ($programStages as $stage): ?>
                        <option value="<?= htmlspecialchars($stage) ?>"><?= htmlspecialchars($stage) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>
                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1.5">Availability</span>
                <select id="program-availability-filter" class="w-full px-3 py-2.5 bg-white border border-slate-300 text-sm text-slate-800 focus:outline-none focus:border-[#81652a]">
                    <option value="">All availability</option>
                    <?php foreach ($programAvailability as $availability): ?>
                        <option value="<?= htmlspecialchars($availability) ?>"><?= htmlspecialchars($availability) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 py-4 border-b border-slate-300">
            <p id="program-result-count" class="text-xs text-slate-600" aria-live="polite"></p>
            <p id="compare-notice" class="text-xs text-[#81652a]" aria-live="polite">Select up to three programs to compare.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] border-collapse text-left">
                <thead>
                    <tr class="bg-[#18332c] text-white text-[10px] uppercase tracking-[0.12em]">
                        <th class="px-4 py-3 font-semibold w-[28%]">Program</th>
                        <th class="px-4 py-3 font-semibold">Stage & duration</th>
                        <th class="px-4 py-3 font-semibold">Funding & field access</th>
                        <th class="px-4 py-3 font-semibold">Intake</th>
                        <th class="px-4 py-3 font-semibold">Availability</th>
                        <th class="px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody id="program-list" class="divide-y divide-slate-200">
                    <?php foreach ($activePrograms as $idx => $program):
                        $programId = 'program-' . (int)($program['id'] ?? $idx);
                        $stage = trim(explode('•', $program['stage_tag'] ?? '')[0]);
                        $intakeDate = $formatProgramDate($program['intake_date'] ?? '');
                        $deadline = $formatProgramDate($program['deadline'] ?? '');
                        $searchText = implode(' ', [
                            $program['title'] ?? '',
                            $program['stage_tag'] ?? '',
                            $program['duration'] ?? '',
                            $program['funding_text'] ?? '',
                            $program['field_access'] ?? '',
                            $program['description'] ?? '',
                            $program['eligibility'] ?? '',
                            $program['benefits'] ?? '',
                            $program['badge_status'] ?? ''
                        ]);
                        $steps = preg_split('/\r\n|\r|\n/', trim($program['application_steps'] ?? ''), -1, PREG_SPLIT_NO_EMPTY);
                    ?>
                        <tr class="program-row align-top hover:bg-[#fbfaf6]"
                            data-search="<?= htmlspecialchars($searchText, ENT_QUOTES, 'UTF-8') ?>"
                            data-stage="<?= htmlspecialchars($stage, ENT_QUOTES, 'UTF-8') ?>"
                            data-availability="<?= htmlspecialchars($program['badge_status'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                            data-expanded="false">
                            <td class="px-4 py-5">
                                <div class="flex items-start gap-3">
                                    <span class="mt-0.5 text-[#81652a]"><i class="fa-solid <?= htmlspecialchars($program['icon'] ?? 'fa-seedling') ?>"></i></span>
                                    <div>
                                        <h3 class="font-serif font-bold text-[#18332c]"><?= htmlspecialchars($program['title'] ?? '') ?></h3>
                                        <p class="mt-1 text-xs text-slate-600 leading-relaxed"><?= htmlspecialchars($program['description'] ?? '') ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-5 text-xs text-slate-700">
                                <span class="block font-semibold text-slate-900"><?= htmlspecialchars($stage) ?></span>
                                <span class="block mt-1"><?= htmlspecialchars($program['duration'] ?? 'Duration not specified') ?></span>
                            </td>
                            <td class="px-4 py-5 text-xs text-slate-700">
                                <span class="block font-semibold text-slate-900"><?= htmlspecialchars($program['funding_text'] ?? 'Details on request') ?></span>
                                <span class="block mt-1"><?= htmlspecialchars($program['field_access'] ?? 'Field access details on request') ?></span>
                            </td>
                            <td class="px-4 py-5 text-xs text-slate-700 whitespace-nowrap">
                                <span class="block">Opens: <?= htmlspecialchars($intakeDate) ?></span>
                                <span class="block mt-1">Deadline: <?= htmlspecialchars($deadline) ?></span>
                            </td>
                            <td class="px-4 py-5 text-xs">
                                <span class="inline-block px-2 py-1 border border-[#d9c99f] bg-[#f7f2e5] text-[#705622] font-semibold">
                                    <?= htmlspecialchars($program['badge_status'] ?? 'Availability not specified') ?>
                                </span>
                            </td>
                            <td class="px-4 py-5">
                                <div class="flex flex-col items-start gap-3 text-xs">
                                    <label class="inline-flex items-center gap-2 text-slate-700 cursor-pointer">
                                        <input class="program-compare accent-[#18332c]" type="checkbox" value="<?= htmlspecialchars($programId) ?>"
                                            data-title="<?= htmlspecialchars($program['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                            data-stage="<?= htmlspecialchars($stage, ENT_QUOTES, 'UTF-8') ?>"
                                            data-duration="<?= htmlspecialchars($program['duration'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                            data-funding="<?= htmlspecialchars($program['funding_text'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                            data-field="<?= htmlspecialchars($program['field_access'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                            data-intake="<?= htmlspecialchars($intakeDate, ENT_QUOTES, 'UTF-8') ?>"
                                            data-deadline="<?= htmlspecialchars($deadline, ENT_QUOTES, 'UTF-8') ?>"
                                            data-eligibility="<?= htmlspecialchars($program['eligibility'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                            data-benefits="<?= htmlspecialchars($program['benefits'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                        Compare
                                    </label>
                                    <button type="button" class="program-detail-toggle font-semibold text-[#18332c] underline underline-offset-2" aria-expanded="false" aria-controls="<?= htmlspecialchars($programId) ?>-details">
                                        View details
                                    </button>
                                    <a class="font-semibold text-[#81652a] underline underline-offset-2" href="contact.php?category=Entrepreneur&amp;program=<?= rawurlencode($program['title'] ?? '') ?>">Enquire</a>
                                </div>
                            </td>
                        </tr>
                        <tr id="<?= htmlspecialchars($programId) ?>-details" class="program-detail-row bg-[#f7f6f1]" hidden>
                            <td colspan="6" class="px-5 py-6 sm:px-8">
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-sm">
                                    <div>
                                        <h4 class="text-xs font-bold uppercase tracking-wider text-[#81652a]">Who should apply</h4>
                                        <p class="mt-2 text-slate-700 leading-relaxed"><?= nl2br(htmlspecialchars($program['eligibility'] ?? 'Contact our team for eligibility details.')) ?></p>
                                    </div>
                                    <div>
                                        <h4 class="text-xs font-bold uppercase tracking-wider text-[#81652a]">Benefits & support</h4>
                                        <p class="mt-2 text-slate-700 leading-relaxed"><?= nl2br(htmlspecialchars($program['benefits'] ?? 'Contact our team for program support details.')) ?></p>
                                    </div>
                                    <div>
                                        <h4 class="text-xs font-bold uppercase tracking-wider text-[#81652a]">Application steps</h4>
                                        <?php if (!empty($steps)): ?>
                                            <ol class="mt-2 list-decimal list-inside space-y-1 text-slate-700">
                                                <?php foreach ($steps as $step): ?><li><?= htmlspecialchars($step) ?></li><?php endforeach; ?>
                                            </ol>
                                        <?php else: ?>
                                            <p class="mt-2 text-slate-700">Contact our team for application instructions.</p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p id="program-empty-state" class="hidden py-10 text-center text-sm text-slate-500">No programs match these filters.</p>

        <section id="program-comparison" class="mt-10 border border-[#d8d5ca] bg-[#fbfaf6]" aria-labelledby="program-comparison-title" hidden>
            <div class="px-4 py-3 border-b border-[#d8d5ca]">
                <h3 id="program-comparison-title" class="font-serif font-bold text-lg text-[#18332c]">Program comparison</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[720px] text-left text-xs">
                    <thead id="program-comparison-head" class="bg-white"></thead>
                    <tbody id="program-comparison-body" class="divide-y divide-[#e7e4d8]"></tbody>
                </table>
            </div>
        </section>
    </div>
</section>

<section id="curriculum" class="py-16 sm:py-20 bg-[#f7f6f1] border-b border-[#e7e4d8]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <header class="max-w-3xl mb-10">
            <span class="text-xs font-bold uppercase tracking-[0.16em] text-[#81652a]"><?= htmlspecialchars($curriculumBadge) ?></span>
            <h2 class="mt-2 text-3xl sm:text-4xl font-serif font-bold text-[#18332c]"><?= htmlspecialchars($curriculumTitle) ?></h2>
            <p class="mt-3 text-sm sm:text-base text-slate-600 leading-relaxed"><?= htmlspecialchars($curriculumDesc) ?></p>
        </header>
        <div class="grid grid-cols-1 md:grid-cols-4 border-t border-l border-[#d8d5ca]">
            <?php for ($i = 1; $i <= 4; $i++):
                $weeks = getSiteSetting("curriculum_phase{$i}_weeks", 'Weeks ' . (($i - 1) * 4 + 1) . ' - ' . ($i * 4));
                $title = getSiteSetting("curriculum_phase{$i}_title", "Phase {$i}");
                $desc = getSiteSetting("curriculum_phase{$i}_desc", '');
            ?>
                <article class="p-6 bg-white border-r border-b border-[#d8d5ca]">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#81652a]"><?= htmlspecialchars($weeks) ?></span>
                    <h3 class="mt-3 font-serif font-bold text-lg text-[#18332c]"><?= htmlspecialchars($title) ?></h3>
                    <p class="mt-2 text-sm text-slate-600 leading-relaxed"><?= htmlspecialchars($desc) ?></p>
                </article>
            <?php endfor; ?>
        </div>
    </div>
</section>

<section class="py-16 sm:py-20 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <header class="mb-8">
            <span class="text-xs font-bold uppercase tracking-[0.16em] text-[#81652a]"><?= htmlspecialchars($faqBadge) ?></span>
            <h2 class="mt-2 text-3xl sm:text-4xl font-serif font-bold text-[#18332c]"><?= htmlspecialchars($faqTitle) ?></h2>
        </header>
        <div class="divide-y divide-slate-200 border-y border-slate-200">
            <?php for ($f = 1; $f <= 4; $f++):
                $faqQ = getSiteSetting("faq{$f}_q", '');
                $faqA = getSiteSetting("faq{$f}_a", '');
                if (empty($faqQ)) continue;
            ?>
                <div>
                    <button type="button" class="w-full text-left py-5 flex items-center justify-between gap-4 font-semibold text-slate-900 text-sm faq-question-btn">
                        <span><?= htmlspecialchars($faqQ) ?></span>
                        <i class="fa-solid fa-chevron-down text-xs text-[#81652a] transition-transform duration-200 faq-chevron"></i>
                    </button>
                    <div class="pb-5 text-sm text-slate-600 leading-relaxed hidden faq-answer-content">
                        <?= nl2br(htmlspecialchars($faqA)) ?>
                    </div>
                </div>
            <?php endfor; ?>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const list = document.getElementById('program-list');
    if (!list) return;

    const rows = Array.from(list.querySelectorAll('.program-row'));
    const search = document.getElementById('program-search');
    const stageFilter = document.getElementById('program-stage-filter');
    const availabilityFilter = document.getElementById('program-availability-filter');
    const resultCount = document.getElementById('program-result-count');
    const emptyState = document.getElementById('program-empty-state');
    const comparePanel = document.getElementById('program-comparison');
    const compareHead = document.getElementById('program-comparison-head');
    const compareBody = document.getElementById('program-comparison-body');
    const compareNotice = document.getElementById('compare-notice');
    const compareFields = [
        ['Stage', 'stage'],
        ['Duration', 'duration'],
        ['Funding', 'funding'],
        ['Field access', 'field'],
        ['Intake opens', 'intake'],
        ['Application deadline', 'deadline'],
        ['Eligibility', 'eligibility'],
        ['Benefits & support', 'benefits']
    ];

    function filterPrograms() {
        const query = search.value.trim().toLocaleLowerCase();
        const stage = stageFilter.value;
        const availability = availabilityFilter.value;
        let visibleCount = 0;

        rows.forEach(function (row) {
            const matches = (!query || row.dataset.search.toLocaleLowerCase().includes(query))
                && (!stage || row.dataset.stage === stage)
                && (!availability || row.dataset.availability === availability);
            row.hidden = !matches;
            const detailRow = document.getElementById(row.querySelector('.program-detail-toggle').getAttribute('aria-controls'));
            if (detailRow) detailRow.hidden = !matches || row.dataset.expanded !== 'true';
            if (matches) visibleCount++;
        });

        resultCount.textContent = visibleCount + (visibleCount === 1 ? ' program shown' : ' programs shown');
        emptyState.classList.toggle('hidden', visibleCount > 0);
    }

    rows.forEach(function (row) {
        const detailButton = row.querySelector('.program-detail-toggle');
        const detailRow = document.getElementById(detailButton.getAttribute('aria-controls'));
        detailButton.addEventListener('click', function () {
            const expanded = row.dataset.expanded !== 'true';
            row.dataset.expanded = expanded ? 'true' : 'false';
            detailButton.setAttribute('aria-expanded', expanded ? 'true' : 'false');
            detailButton.textContent = expanded ? 'Hide details' : 'View details';
            detailRow.hidden = !expanded || row.hidden;
        });
    });

    [search, stageFilter, availabilityFilter].forEach(function (control) {
        control.addEventListener('input', filterPrograms);
        control.addEventListener('change', filterPrograms);
    });

    function updateComparison() {
        const checkboxes = Array.from(list.querySelectorAll('.program-compare'));
        const selected = checkboxes.filter(function (checkbox) { return checkbox.checked; });
        checkboxes.forEach(function (checkbox) {
            checkbox.disabled = selected.length >= 3 && !checkbox.checked;
        });
        compareNotice.textContent = selected.length >= 3
            ? 'Three programs selected. Unselect one to compare another.'
            : 'Select up to three programs to compare.';
        comparePanel.hidden = selected.length === 0;
        compareHead.replaceChildren();
        compareBody.replaceChildren();
        if (selected.length === 0) return;

        const heading = document.createElement('tr');
        const labelHeading = document.createElement('th');
        labelHeading.className = 'px-4 py-3 font-semibold text-slate-700';
        labelHeading.textContent = 'Program detail';
        heading.appendChild(labelHeading);
        selected.forEach(function (checkbox) {
            const cell = document.createElement('th');
            cell.className = 'px-4 py-3 font-serif text-sm text-[#18332c]';
            cell.textContent = checkbox.dataset.title;
            heading.appendChild(cell);
        });
        compareHead.appendChild(heading);

        compareFields.forEach(function (field) {
            const row = document.createElement('tr');
            const label = document.createElement('th');
            label.className = 'px-4 py-3 font-semibold text-slate-700 align-top';
            label.textContent = field[0];
            row.appendChild(label);
            selected.forEach(function (checkbox) {
                const cell = document.createElement('td');
                cell.className = 'px-4 py-3 text-slate-600 align-top';
                cell.textContent = checkbox.dataset[field[1]] || 'Not specified';
                row.appendChild(cell);
            });
            compareBody.appendChild(row);
        });
    }

    list.addEventListener('change', function (event) {
        if (event.target.matches('.program-compare')) updateComparison();
    });

    filterPrograms();
    updateComparison();
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
