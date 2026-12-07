<?php
$currentPage = 'networking';
$pageTitle = 'Global AgriTech Network & Ecosystem Partners | NextGen Farming Hub';
$pageDescription = 'Connect with agricultural founders, investors, research institutions, and industry partners across Bangladesh and emerging markets.';
require_once __DIR__ . '/includes/header.php';

$netBadge = getSiteSetting('networking_badge', 'Connecting Entrepreneur Ecosystem Builders');
$netTitleMain = getSiteSetting('networking_title_main', 'A Connected Web of');
$netTitleHighlight = getSiteSetting('networking_title_highlight', 'Founders, Investors & Scientists');
$netDesc = getSiteSetting('networking_desc', '');
$heroPrimaryText = getSiteSetting('networking_hero_primary_text', 'Join the ecosystem');
$heroPrimaryUrl = getSiteSetting('networking_hero_primary_url', 'contact.php');
$heroSecondaryText = getSiteSetting('networking_hero_secondary_text', 'Explore regional nodes');
$heroSecondaryUrl = getSiteSetting('networking_hero_secondary_url', '#nodes');
$directoryBadge = getSiteSetting('networking_directory_badge', 'Ecosystem Directory');
$directoryTitle = getSiteSetting('networking_directory_title', 'People and partners in our ecosystem');
$directoryDesc = getSiteSetting('networking_directory_desc', '');
$nodesBadge = getSiteSetting('networking_nodes_badge', 'Where We Work');
$nodesTitle = getSiteSetting('networking_nodes_title', 'Regional living nodes and field stations');
$nodesDesc = getSiteSetting('networking_nodes_desc', '');
$ctaBadge = getSiteSetting('networking_cta_badge', 'A Growing Network');
$ctaTitle = getSiteSetting('networking_cta_title', 'Connect with the NextGen ecosystem');
$ctaDesc = getSiteSetting('networking_cta_desc', '');

$networkStats = [];
for ($i = 1; $i <= 4; $i++) {
    $networkStats[] = [
        'number' => getSiteSetting("network_stat{$i}_num", ''),
        'label' => getSiteSetting("network_stat{$i}_label", ''),
        'description' => getSiteSetting("network_stat{$i}_desc", ''),
    ];
}
$activePartners = getNetworkPartners(true);
$networkNodes = getNetworkNodes();
$partnerCategories = [
    'founder' => 'Agri-founders',
    'investor' => 'Venture capital',
    'academic' => 'Academic & R&D',
    'corporate' => 'Corporate agribusiness',
    'impact' => 'Multilateral & donors',
];
$partnerCounts = array_fill_keys(array_keys($partnerCategories), 0);
foreach ($activePartners as $partner) {
    $category = $partner['category'] ?? 'founder';
    if (isset($partnerCounts[$category])) {
        $partnerCounts[$category]++;
    }
}
?>

<section class="bg-[#f7f6f1] border-b border-[#e7e4d8]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-18">
        <div class="max-w-4xl">
            <span class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.16em] text-[#81652a]">
                <span class="w-7 h-px bg-[#a98a4a]"></span><?= htmlspecialchars($netBadge) ?>
            </span>
            <h1 class="mt-4 text-4xl sm:text-5xl lg:text-6xl font-serif font-bold text-[#18332c] tracking-tight leading-[1.08]">
                <?= htmlspecialchars($netTitleMain) ?> <span class="text-[#81652a]"><?= htmlspecialchars($netTitleHighlight) ?></span>
            </h1>
            <p class="mt-5 max-w-3xl text-base sm:text-lg text-slate-600 leading-relaxed"><?= htmlspecialchars($netDesc) ?></p>
            <div class="mt-7 flex flex-wrap gap-3">
                <?php if ($heroPrimaryText !== ''): ?>
                    <a href="<?= htmlspecialchars($heroPrimaryUrl, ENT_QUOTES, 'UTF-8') ?>" class="inline-flex items-center px-5 py-3 bg-[#18332c] text-white text-sm font-semibold hover:bg-[#24483e] transition">
                        <?= htmlspecialchars($heroPrimaryText) ?><i class="fa-solid fa-arrow-right ml-2 text-xs"></i>
                    </a>
                <?php endif; ?>
                <?php if ($heroSecondaryText !== ''): ?>
                    <a href="<?= htmlspecialchars($heroSecondaryUrl, ENT_QUOTES, 'UTF-8') ?>" class="inline-flex items-center px-5 py-3 border border-[#c9c4b5] text-[#18332c] text-sm font-semibold hover:bg-white transition">
                        <?= htmlspecialchars($heroSecondaryText) ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 mt-12 border-t border-[#d8d5ca]">
            <?php foreach ($networkStats as $index => $stat): ?>
                <div class="py-5 pr-5 border-b sm:border-b-0 sm:border-r border-[#d8d5ca] last:border-r-0">
                    <span class="text-3xl font-serif font-bold text-[#18332c]"><?= htmlspecialchars($stat['number']) ?></span>
                    <h2 class="mt-1 text-xs font-bold uppercase tracking-wider text-[#81652a]"><?= htmlspecialchars($stat['label']) ?></h2>
                    <p class="mt-1 text-xs text-slate-600"><?= htmlspecialchars($stat['description']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="network-directory" class="py-14 sm:py-18 bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <header class="max-w-3xl mb-8">
            <span class="text-xs font-bold uppercase tracking-[0.16em] text-[#81652a]"><?= htmlspecialchars($directoryBadge) ?></span>
            <h2 class="mt-2 text-3xl sm:text-4xl font-serif font-bold text-[#18332c]"><?= htmlspecialchars($directoryTitle) ?></h2>
            <p class="mt-3 text-sm sm:text-base text-slate-600 leading-relaxed"><?= htmlspecialchars($directoryDesc) ?></p>
        </header>

        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4 py-5 border-y border-[#d8d5ca]">
            <div id="network-filter-buttons" class="flex flex-wrap gap-2" aria-label="Filter partners by category">
                <button type="button" data-filter="all" aria-pressed="true" class="network-filter px-3 py-2 text-xs font-semibold bg-[#18332c] text-white">
                    All partners <span class="ml-1 text-white/70"><?= count($activePartners) ?></span>
                </button>
                <?php foreach ($partnerCategories as $key => $label): ?>
                    <button type="button" data-filter="<?= htmlspecialchars($key) ?>" aria-pressed="false" class="network-filter px-3 py-2 text-xs font-semibold border border-[#d8d5ca] text-slate-700 hover:bg-[#f7f6f1]">
                        <?= htmlspecialchars($label) ?> <span class="ml-1 text-slate-400"><?= $partnerCounts[$key] ?></span>
                    </button>
                <?php endforeach; ?>
            </div>
            <label class="block w-full lg:w-72">
                <span class="sr-only">Search partners</span>
                <span class="relative block">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input id="network-search" type="search" placeholder="Search people and partners" class="w-full pl-9 pr-3 py-2.5 border border-[#d8d5ca] text-sm text-slate-800 focus:outline-none focus:border-[#81652a]">
                </span>
            </label>
        </div>

        <div id="network-cards-grid" class="grid grid-cols-1 md:grid-cols-2 gap-x-8">
            <?php foreach ($activePartners as $partner):
                $category = $partner['category'] ?? 'founder';
                $searchText = implode(' ', [
                    $partner['name'] ?? '',
                    $partner['badge'] ?? '',
                    $partner['location'] ?? '',
                    $partner['tagline'] ?? '',
                    $partner['description'] ?? '',
                    $partner['meta_label'] ?? '',
                    $partnerCategories[$category] ?? $category,
                ]);
            ?>
                <article class="network-card py-6 border-b border-[#e7e4d8]" data-category="<?= htmlspecialchars($category, ENT_QUOTES, 'UTF-8') ?>" data-search="<?= htmlspecialchars($searchText, ENT_QUOTES, 'UTF-8') ?>">
                    <div class="flex items-start gap-4">
                        <span class="w-11 h-11 flex shrink-0 items-center justify-center bg-[#f7f6f1] text-[#81652a] border border-[#e7e4d8]">
                            <i class="fa-solid <?= htmlspecialchars($partner['icon'] ?? 'fa-seedling') ?>"></i>
                        </span>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2 text-[10px] uppercase tracking-[0.12em] font-bold text-[#81652a]">
                                <span><?= htmlspecialchars($partnerCategories[$category] ?? ucfirst($category)) ?></span>
                                <?php if (!empty($partner['badge'])): ?>
                                    <span class="border-l border-[#d8d5ca] pl-2 text-slate-500"><?= htmlspecialchars($partner['badge']) ?></span>
                                <?php endif; ?>
                            </div>
                            <h3 class="mt-2 font-serif text-xl font-bold text-[#18332c]"><?= htmlspecialchars($partner['name'] ?? '') ?></h3>
                            <?php if (!empty($partner['tagline'])): ?>
                                <p class="mt-1 text-sm font-medium text-slate-600"><?= htmlspecialchars($partner['tagline']) ?></p>
                            <?php endif; ?>
                            <?php if (!empty($partner['location'])): ?>
                                <p class="mt-2 text-xs text-slate-500"><i class="fa-solid fa-location-dot mr-1 text-[#81652a]"></i><?= htmlspecialchars($partner['location']) ?></p>
                            <?php endif; ?>
                            <p class="mt-3 text-sm text-slate-600 leading-relaxed"><?= htmlspecialchars($partner['description'] ?? '') ?></p>
                            <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-[#eeeae0] pt-3">
                                <span class="text-xs text-slate-500"><?= htmlspecialchars($partner['meta_label'] ?? 'Network partner') ?></span>
                                <?php if (!empty($partner['link_text'])): ?>
                                    <a href="<?= htmlspecialchars($partner['link_url'] ?? 'contact.php', ENT_QUOTES, 'UTF-8') ?>" class="text-xs font-bold text-[#18332c] underline underline-offset-4 hover:text-[#81652a]">
                                        <?= htmlspecialchars($partner['link_text']) ?><i class="fa-solid fa-arrow-right ml-2 text-[10px]"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <p id="network-empty-state" class="<?= empty($activePartners) ? '' : 'hidden' ?> py-10 text-center text-sm text-slate-500">No active partners are available or match the selected filters.</p>
    </div>
</section>

<section id="nodes" class="py-14 sm:py-18 bg-[#f7f6f1] border-b border-[#e7e4d8]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <header class="max-w-3xl mb-8">
            <span class="text-xs font-bold uppercase tracking-[0.16em] text-[#81652a]"><?= htmlspecialchars($nodesBadge) ?></span>
            <h2 class="mt-2 text-3xl sm:text-4xl font-serif font-bold text-[#18332c]"><?= htmlspecialchars($nodesTitle) ?></h2>
            <p class="mt-3 text-sm sm:text-base text-slate-600 leading-relaxed"><?= htmlspecialchars($nodesDesc) ?></p>
        </header>
        <?php if (!empty($networkNodes)): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 border-t border-l border-[#d8d5ca]">
                <?php foreach ($networkNodes as $node): ?>
                    <article class="p-6 sm:p-7 bg-white border-r border-b border-[#d8d5ca]">
                        <span class="w-10 h-10 inline-flex items-center justify-center bg-[#f7f6f1] text-[#81652a] border border-[#e7e4d8]">
                            <i class="fa-solid <?= htmlspecialchars($node['icon'] ?? 'fa-location-dot') ?>"></i>
                        </span>
                        <h3 class="mt-4 font-serif text-xl font-bold text-[#18332c]"><?= htmlspecialchars($node['title'] ?? '') ?></h3>
                        <?php if (!empty($node['tagline'])): ?>
                            <p class="mt-1 text-xs font-bold uppercase tracking-wider text-[#81652a]"><?= htmlspecialchars($node['tagline']) ?></p>
                        <?php endif; ?>
                        <?php if (!empty($node['description'])): ?>
                            <p class="mt-3 text-sm text-slate-600 leading-relaxed"><?= htmlspecialchars($node['description']) ?></p>
                        <?php endif; ?>
                        <?php if (!empty($node['location'])): ?>
                            <p class="mt-4 pt-3 border-t border-[#eeeae0] text-xs text-slate-500"><i class="fa-solid fa-location-dot mr-1.5 text-[#81652a]"></i><?= htmlspecialchars($node['location']) ?></p>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="border border-[#d8d5ca] bg-white p-6 text-sm text-slate-500">Regional locations will be listed here as they are added.</p>
        <?php endif; ?>
    </div>
</section>

<section class="py-14 sm:py-18 bg-[#18332c] text-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-bold uppercase tracking-[0.16em] text-[#e2c986]"><?= htmlspecialchars($ctaBadge) ?></span>
        <h2 class="mt-3 text-3xl sm:text-4xl font-serif font-bold tracking-tight"><?= htmlspecialchars($ctaTitle) ?></h2>
        <p class="mt-4 max-w-2xl text-sm sm:text-base text-white/70 leading-relaxed"><?= htmlspecialchars($ctaDesc) ?></p>
        <div class="mt-7 flex flex-wrap gap-3">
            <?php for ($cta = 1; $cta <= 3; $cta++):
                $buttonText = getSiteSetting("networking_cta{$cta}_text", '');
                $buttonUrl = getSiteSetting("networking_cta{$cta}_url", '');
                if ($buttonText === '' || $buttonUrl === '') continue;
            ?>
                <a href="<?= htmlspecialchars($buttonUrl, ENT_QUOTES, 'UTF-8') ?>" class="inline-flex items-center px-4 py-2.5 border border-white/25 text-xs font-semibold text-white hover:bg-white hover:text-[#18332c] transition">
                    <?= htmlspecialchars($buttonText) ?><i class="fa-solid fa-arrow-right ml-2 text-[10px]"></i>
                </a>
            <?php endfor; ?>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterButtons = Array.from(document.querySelectorAll('.network-filter'));
    const cards = Array.from(document.querySelectorAll('.network-card'));
    const search = document.getElementById('network-search');
    const emptyState = document.getElementById('network-empty-state');
    let activeCategory = 'all';

    function updatePartners() {
        const query = search.value.trim().toLocaleLowerCase();
        let visibleCount = 0;
        cards.forEach(function (card) {
            const matches = (activeCategory === 'all' || card.dataset.category === activeCategory)
                && (!query || card.dataset.search.toLocaleLowerCase().includes(query));
            card.hidden = !matches;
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
            updatePartners();
        });
    });

    search.addEventListener('input', updatePartners);
    updatePartners();
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
