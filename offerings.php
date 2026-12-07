<?php
$currentPage = 'offerings';
$pageTitle = 'Core Offerings & Incubation Infrastructure | NextGen Farming Hub';
$pageDescription = 'Explore the venture studio, living farmland testbeds, technical labs, catalytic capital, regulatory support, and market partnerships available through NextGen Farming Incubation Hub.';
require_once __DIR__ . '/includes/header.php';

$offBadge = getSiteSetting('offerings_badge', 'Venture Studio & Technical Infrastructure');
$offTitleMain = getSiteSetting('offerings_title_main', 'Full-Stack Capabilities Built for');
$offTitleHighlight = getSiteSetting('offerings_title_highlight', 'Agricultural Transformation');
$offDesc = getSiteSetting('offerings_desc', '');
$primaryText = getSiteSetting('offerings_hero_primary_text', 'Explore the infrastructure');
$primaryUrl = getSiteSetting('offerings_hero_primary_url', 'contact.php?category=Entrepreneur');
$secondaryText = getSiteSetting('offerings_hero_secondary_text', 'Compare capabilities');
$secondaryUrl = getSiteSetting('offerings_hero_secondary_url', '#matrix');
$statsLabel = getSiteSetting('offerings_stats_label', 'Hub Infrastructure');
$statsStatus = getSiteSetting('offerings_stats_status', 'Available by application');
$directoryBadge = getSiteSetting('offerings_directory_badge', 'Capabilities & Services');
$directoryTitle = getSiteSetting('offerings_directory_title', 'Ways to work with the hub');
$directoryDesc = getSiteSetting('offerings_directory_desc', '');
$faqBadge = getSiteSetting('offerings_faq_badge', 'Questions & Answers');
$faqTitle = getSiteSetting('offerings_faq_title', 'Offerings and infrastructure FAQs');

$offeringStats = [];
for ($i = 1; $i <= 4; $i++) {
    $offeringStats[] = [
        'number' => getSiteSetting("offering_stat{$i}_num", ''),
        'description' => getSiteSetting("offering_stat{$i}_desc", ''),
    ];
}
$activeOfferings = getOfferings(true);
$matrixRows = getOfferingsMatrixRows();

$offeringCategories = [
    'field' => 'Farmland living labs',
    'capital' => 'Capital & syndicates',
    'commercial' => 'Corporate off-take',
    'tech' => 'Hardware & bio labs',
    'regulatory' => 'Policy & standards',
];
$offeringCounts = array_fill_keys(array_keys($offeringCategories), 0);
foreach ($activeOfferings as $offering) {
    $category = $offering['category'] ?? 'field';
    if (isset($offeringCounts[$category])) {
        $offeringCounts[$category]++;
    }
}
?>

<section class="bg-[#f7f6f1] border-b border-[#e7e4d8]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-18">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">
            <div class="lg:col-span-7">
                <span class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.16em] text-[#81652a]">
                    <span class="w-7 h-px bg-[#a98a4a]"></span><?= htmlspecialchars($offBadge) ?>
                </span>
                <h1 class="mt-4 text-4xl sm:text-5xl lg:text-6xl font-serif font-bold text-[#18332c] tracking-tight leading-[1.08]">
                    <?= htmlspecialchars($offTitleMain) ?> <span class="text-[#81652a]"><?= htmlspecialchars($offTitleHighlight) ?></span>
                </h1>
                <p class="mt-5 max-w-2xl text-base sm:text-lg text-slate-600 leading-relaxed">
                    <?= htmlspecialchars($offDesc) ?>
                </p>
                <div class="mt-7 flex flex-wrap gap-3">
                    <?php if ($primaryText !== ''): ?>
                        <a href="<?= htmlspecialchars($primaryUrl, ENT_QUOTES, 'UTF-8') ?>" class="inline-flex items-center px-5 py-3 bg-[#18332c] text-white text-sm font-semibold hover:bg-[#24483e] transition">
                            <?= htmlspecialchars($primaryText) ?><i class="fa-solid fa-arrow-right ml-2 text-xs"></i>
                        </a>
                    <?php endif; ?>
                    <?php if ($secondaryText !== ''): ?>
                        <a href="<?= htmlspecialchars($secondaryUrl, ENT_QUOTES, 'UTF-8') ?>" class="inline-flex items-center px-5 py-3 border border-[#c9c4b5] text-[#18332c] text-sm font-semibold hover:bg-white transition">
                            <?= htmlspecialchars($secondaryText) ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <aside class="lg:col-span-5 bg-[#18332c] text-white p-6 sm:p-7">
                <div class="flex items-center justify-between gap-3 pb-4 border-b border-white/20">
                    <span class="text-xs font-bold uppercase tracking-[0.14em] text-[#e2c986]"><?= htmlspecialchars($statsLabel) ?></span>
                    <span class="text-[10px] uppercase tracking-wider text-white/70"><?= htmlspecialchars($statsStatus) ?></span>
                </div>
                <div class="divide-y divide-white/15">
                    <?php foreach ($offeringStats as $index => $stat): ?>
                        <div class="flex gap-4 py-4">
                            <span class="w-7 shrink-0 text-xs font-bold text-[#e2c986]">0<?= $index + 1 ?></span>
                            <div>
                                <h2 class="font-serif font-bold text-lg"><?= htmlspecialchars($stat['number']) ?></h2>
                                <p class="mt-1 text-xs text-white/70 leading-relaxed"><?= htmlspecialchars($stat['description']) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </aside>
        </div>
    </div>
</section>

<section id="offerings" class="py-14 sm:py-18 bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <header class="max-w-3xl mb-8">
            <span class="text-xs font-bold uppercase tracking-[0.16em] text-[#81652a]"><?= htmlspecialchars($directoryBadge) ?></span>
            <h2 class="mt-2 text-3xl sm:text-4xl font-serif font-bold text-[#18332c]"><?= htmlspecialchars($directoryTitle) ?></h2>
            <p class="mt-3 text-sm sm:text-base text-slate-600 leading-relaxed"><?= htmlspecialchars($directoryDesc) ?></p>
        </header>

        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4 py-5 border-y border-[#d8d5ca]">
            <div id="offering-filter-buttons" class="flex flex-wrap gap-2" aria-label="Filter offerings by category">
                <button type="button" data-filter="all" aria-pressed="true" class="offering-filter px-3 py-2 text-xs font-semibold bg-[#18332c] text-white">
                    All offerings <span class="ml-1 text-white/70"><?= count($activeOfferings) ?></span>
                </button>
                <?php foreach ($offeringCategories as $key => $label): ?>
                    <button type="button" data-filter="<?= htmlspecialchars($key) ?>" aria-pressed="false" class="offering-filter px-3 py-2 text-xs font-semibold border border-[#d8d5ca] text-slate-700 hover:bg-[#f7f6f1]">
                        <?= htmlspecialchars($label) ?> <span class="ml-1 text-slate-400"><?= $offeringCounts[$key] ?></span>
                    </button>
                <?php endforeach; ?>
            </div>
            <label class="block w-full lg:w-72">
                <span class="sr-only">Search offerings</span>
                <span class="relative block">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input id="offering-search" type="search" placeholder="Search capabilities" class="w-full pl-9 pr-3 py-2.5 border border-[#d8d5ca] text-sm text-slate-800 focus:outline-none focus:border-[#81652a]">
                </span>
            </label>
        </div>

        <div id="offerings-grid" class="grid grid-cols-1 md:grid-cols-2 gap-x-8">
            <?php foreach ($activeOfferings as $offering):
                $category = $offering['category'] ?? 'field';
                $features = preg_split('/\r\n|\r|\n/', trim($offering['features'] ?? ''), -1, PREG_SPLIT_NO_EMPTY);
                $searchText = implode(' ', [
                    $offering['title'] ?? '',
                    $offering['badge'] ?? '',
                    $offering['description'] ?? '',
                    $offering['features'] ?? '',
                    $offeringCategories[$category] ?? $category,
                ]);
            ?>
                <article class="offering-row py-7 border-b border-[#e7e4d8]" data-category="<?= htmlspecialchars($category, ENT_QUOTES, 'UTF-8') ?>" data-search="<?= htmlspecialchars($searchText, ENT_QUOTES, 'UTF-8') ?>">
                    <div class="flex items-start gap-4">
                        <span class="w-11 h-11 flex shrink-0 items-center justify-center bg-[#f7f6f1] text-[#81652a] border border-[#e7e4d8]">
                            <i class="fa-solid <?= htmlspecialchars($offering['icon'] ?? 'fa-wheat-awn') ?>"></i>
                        </span>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-[10px] uppercase tracking-[0.14em] font-bold text-[#81652a]"><?= htmlspecialchars($offeringCategories[$category] ?? ucfirst($category)) ?></span>
                                <?php if (!empty($offering['badge'])): ?>
                                    <span class="text-[10px] text-slate-500 border-l border-[#d8d5ca] pl-2"><?= htmlspecialchars($offering['badge']) ?></span>
                                <?php endif; ?>
                            </div>
                            <h3 class="mt-2 font-serif text-xl sm:text-2xl font-bold text-[#18332c]"><?= htmlspecialchars($offering['title'] ?? '') ?></h3>
                            <p class="mt-2 text-sm text-slate-600 leading-relaxed"><?= htmlspecialchars($offering['description'] ?? '') ?></p>
                            <?php if (!empty($features)): ?>
                                <ul class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-x-5 gap-y-2 text-xs text-slate-600">
                                    <?php foreach ($features as $feature): ?>
                                        <li class="flex gap-2">
                                            <i class="fa-solid fa-check text-[#81652a] mt-0.5"></i>
                                            <span><?= htmlspecialchars($feature) ?></span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                            <?php if (!empty($offering['button_text'])): ?>
                                <a href="<?= htmlspecialchars($offering['button_url'] ?? 'contact.php', ENT_QUOTES, 'UTF-8') ?>" class="inline-flex items-center mt-5 text-xs font-bold text-[#18332c] underline underline-offset-4 hover:text-[#81652a]">
                                    <?= htmlspecialchars($offering['button_text']) ?><i class="fa-solid fa-arrow-right ml-2 text-[10px]"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <p id="offerings-empty-state" class="<?= empty($activeOfferings) ? '' : 'hidden' ?> py-10 text-center text-sm text-slate-500">No active offerings are available or match the selected filters.</p>
    </div>
</section>

<section id="matrix" class="py-14 sm:py-18 bg-[#f7f6f1] border-b border-[#e7e4d8]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <header class="max-w-3xl mb-8">
            <span class="text-xs font-bold uppercase tracking-[0.16em] text-[#81652a]"><?= htmlspecialchars(getSiteSetting('offerings_matrix_badge', 'Tailored For Every Stage')) ?></span>
            <h2 class="mt-2 text-3xl sm:text-4xl font-serif font-bold text-[#18332c]"><?= htmlspecialchars(getSiteSetting('offerings_matrix_title', 'Stakeholder Capability Matrix')) ?></h2>
            <p class="mt-3 text-sm sm:text-base text-slate-600 leading-relaxed"><?= htmlspecialchars(getSiteSetting('offerings_matrix_subtitle', '')) ?></p>
        </header>
        <?php if (!empty($matrixRows)): ?>
            <div class="overflow-x-auto border border-[#d8d5ca] bg-white">
                <table class="w-full min-w-[760px] border-collapse text-left text-xs sm:text-sm">
                    <thead class="bg-[#18332c] text-white">
                        <tr>
                            <th class="p-4 font-semibold"><?= htmlspecialchars(getSiteSetting('offerings_matrix_col0', 'Capabilities & Resources')) ?></th>
                            <?php for ($column = 1; $column <= 4; $column++): ?>
                                <th class="p-4 font-semibold"><?= htmlspecialchars(getSiteSetting("offerings_matrix_col{$column}", '')) ?></th>
                            <?php endfor; ?>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#e7e4d8]">
                        <?php foreach ($matrixRows as $row): ?>
                            <tr class="hover:bg-[#fbfaf6]">
                                <th scope="row" class="p-4 font-semibold text-[#18332c]">
                                    <i class="<?= htmlspecialchars($row['icon'] ?? 'fa-solid fa-cube') ?> mr-2 text-[#81652a]"></i><?= htmlspecialchars($row['title'] ?? '') ?>
                                </th>
                                <?php for ($column = 1; $column <= 4; $column++):
                                    $valueKey = 'col' . $column;
                                    $checkKey = $valueKey . '_check';
                                    $checked = !empty($row[$checkKey]);
                                ?>
                                    <td class="p-4 text-slate-600">
                                        <?php if ($checked): ?><i class="fa-solid fa-check text-[#81652a] mr-1"></i><?php endif; ?>
                                        <?= htmlspecialchars($row[$valueKey] ?? '') ?>
                                    </td>
                                <?php endfor; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="border border-[#d8d5ca] bg-white p-6 text-sm text-slate-500">Capability information is being updated.</p>
        <?php endif; ?>
    </div>
</section>

<section class="py-14 sm:py-18 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <header class="mb-7">
            <span class="text-xs font-bold uppercase tracking-[0.16em] text-[#81652a]"><?= htmlspecialchars($faqBadge) ?></span>
            <h2 class="mt-2 text-3xl sm:text-4xl font-serif font-bold text-[#18332c]"><?= htmlspecialchars($faqTitle) ?></h2>
        </header>
        <div class="divide-y divide-[#e7e4d8] border-y border-[#d8d5ca]">
            <?php for ($f = 1; $f <= 3; $f++):
                $faqQuestion = getSiteSetting("offering_faq{$f}_q", '');
                $faqAnswer = getSiteSetting("offering_faq{$f}_a", '');
                if ($faqQuestion === '') continue;
            ?>
                <details class="group">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 py-5 font-semibold text-[#18332c] text-sm">
                        <?= htmlspecialchars($faqQuestion) ?>
                        <i class="fa-solid fa-plus text-xs text-[#81652a] transition group-open:rotate-45"></i>
                    </summary>
                    <p class="pb-5 text-sm text-slate-600 leading-relaxed"><?= nl2br(htmlspecialchars($faqAnswer)) ?></p>
                </details>
            <?php endfor; ?>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterButtons = Array.from(document.querySelectorAll('.offering-filter'));
    const rows = Array.from(document.querySelectorAll('.offering-row'));
    const search = document.getElementById('offering-search');
    const emptyState = document.getElementById('offerings-empty-state');
    let activeCategory = 'all';

    function updateOfferings() {
        const query = search.value.trim().toLocaleLowerCase();
        let visibleCount = 0;
        rows.forEach(function (row) {
            const matches = (activeCategory === 'all' || row.dataset.category === activeCategory)
                && (!query || row.dataset.search.toLocaleLowerCase().includes(query));
            row.hidden = !matches;
            if (matches) visibleCount++;
        });
        emptyState.classList.toggle('hidden', visibleCount > 0);
    }

    filterButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            activeCategory = button.dataset.filter;
            filterButtons.forEach(function (item) {
                const selected = item === button;
                item.setAttribute('aria-pressed', selected ? 'true' : 'false');
                item.classList.toggle('bg-[#18332c]', selected);
                item.classList.toggle('text-white', selected);
                item.classList.toggle('border', !selected);
                item.classList.toggle('border-[#d8d5ca]', !selected);
            });
            updateOfferings();
        });
    });

    search.addEventListener('input', updateOfferings);
    updateOfferings();
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
