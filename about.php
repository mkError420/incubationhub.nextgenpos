<?php
$currentPage = 'about';
$pageTitle = 'About Us | NextGen Farming Incubation Hub';
$pageDescription = 'Learn how NextGen Farming Incubation Hub supports agricultural innovators, strengthens rural economies, and scales climate-smart farming solutions.';
require_once __DIR__ . '/includes/header.php';

$collageImages = [
    [
        'src' => getSiteSetting('about_collage_image1', 'https://images.unsplash.com/photo-1586771107445-d3ca888129ff?auto=format&fit=crop&w=1200&q=85'),
        'alt' => getSiteSetting('about_collage_image1_alt', 'Green agricultural fields and crops'),
        'layout' => 'row-span-2',
    ],
    [
        'src' => getSiteSetting('about_collage_image2', 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=900&q=85'),
        'alt' => getSiteSetting('about_collage_image2_alt', 'Farming landscape in the countryside'),
        'layout' => '',
    ],
    [
        'src' => getSiteSetting('about_collage_image3', 'https://images.unsplash.com/photo-1464226184884-fa280b87c399?auto=format&fit=crop&w=900&q=85'),
        'alt' => getSiteSetting('about_collage_image3_alt', 'People working with fresh produce'),
        'layout' => '',
    ],
];
$aboutPrograms = getPrograms(true);
?>

<section class="relative overflow-hidden bg-[#f5f8f2]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20 lg:py-24">
        <div class="grid lg:grid-cols-2 gap-10 lg:gap-16 items-center">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-[0.2em] text-agro-700">
                    <span class="w-8 h-px bg-amber-500"></span>
                    <?= htmlspecialchars(getSiteSetting('about_hero_badge', 'About Us')) ?>
                </span>
                <h1 class="mt-5 text-4xl sm:text-5xl lg:text-6xl font-extrabold text-agro-950 tracking-tight leading-[1.08]">
                    <?= htmlspecialchars(getSiteSetting('about_hero_title_main', 'Growing ideas into')) ?>
                    <span class="text-gradient-emerald"><?= htmlspecialchars(getSiteSetting('about_hero_title_highlight', 'a stronger food future')) ?></span>
                </h1>
                <p class="mt-6 max-w-xl text-base sm:text-lg text-slate-600 leading-relaxed">
                    <?= htmlspecialchars(getSiteSetting('about_hero_desc', 'We back the people and ideas making agriculture more productive, resilient, and rewarding for farming communities.')) ?>
                </p>
                <a href="#what-we-do" class="inline-flex items-center gap-2 mt-8 px-5 py-3 rounded-full bg-agro-900 text-white text-sm font-bold hover:bg-agro-800 transition">
                    Discover our work <i class="fa-solid fa-arrow-down text-xs"></i>
                </a>
            </div>

            <div class="grid grid-cols-2 grid-rows-2 gap-3 sm:gap-4 h-[340px] sm:h-[440px] lg:h-[500px]" aria-label="Agriculture and community at work">
                <?php foreach ($collageImages as $index => $image): ?>
                    <?php $imageUrl = getLogoUrl($image['src']); ?>
                    <figure class="<?= $image['layout'] ?> relative overflow-hidden rounded-[1.5rem] sm:rounded-[2rem] bg-gradient-to-br from-emerald-100 via-agro-100 to-amber-100 shadow-sm">
                        <?php if ($imageUrl !== ''): ?>
                            <img src="<?= htmlspecialchars($imageUrl) ?>" alt="<?= htmlspecialchars($image['alt']) ?>" class="absolute inset-0 w-full h-full object-cover <?= $index === 0 ? 'object-center' : '' ?>" loading="<?= $index === 0 ? 'eager' : 'lazy' ?>">
                        <?php else: ?>
                            <div class="absolute inset-0 flex items-center justify-center text-agro-700">
                                <i class="fa-solid fa-seedling text-5xl"></i>
                            </div>
                        <?php endif; ?>
                        <div class="absolute inset-0 bg-gradient-to-t from-agro-950/25 to-transparent"></div>
                    </figure>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section id="what-we-do" class="py-16 sm:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-8 lg:gap-16 items-start">
            <div class="lg:col-span-5">
                <span class="text-xs font-extrabold uppercase tracking-[0.18em] text-agro-700"><?= htmlspecialchars(getSiteSetting('about_context_badge', 'What We Do')) ?></span>
                <h2 class="mt-3 text-3xl sm:text-4xl font-extrabold tracking-tight text-agro-950 leading-tight">
                    <?= htmlspecialchars(getSiteSetting('about_context_title', 'Backing the next generation of agricultural innovation')) ?>
                </h2>
            </div>
            <div class="lg:col-span-7 space-y-4 text-sm sm:text-base leading-relaxed text-slate-600">
                <p><?= htmlspecialchars(getSiteSetting('about_context_p1', 'We connect founders, researchers, farmers, investors, and industry partners to turn practical agricultural ideas into solutions that can grow.')) ?></p>
                <p><?= htmlspecialchars(getSiteSetting('about_context_p2', 'From field testing and technical guidance to market access and investment readiness, our support helps promising ventures respond to the needs of farming communities across Bangladesh and beyond.')) ?></p>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-11">
            <?php
            $focusColors = [
                'bg-emerald-50 text-emerald-800 border-emerald-100',
                'bg-amber-50 text-amber-800 border-amber-100',
                'bg-sky-50 text-sky-800 border-sky-100',
                'bg-lime-50 text-lime-800 border-lime-100',
            ];
            for ($focus = 1; $focus <= 4; $focus++):
            ?>
                <article class="group h-full p-5 sm:p-6 rounded-2xl border border-slate-200 bg-white hover:-translate-y-1 hover:shadow-lg transition duration-200">
                    <div class="w-11 h-11 flex items-center justify-center rounded-xl <?= $focusColors[$focus - 1] ?> border text-lg">
                        <i class="fa-solid <?= htmlspecialchars(getSiteSetting("about_bottle{$focus}_icon", 'fa-seedling')) ?>"></i>
                    </div>
                    <h3 class="mt-5 text-base font-extrabold text-agro-950"><?= htmlspecialchars(getSiteSetting("about_bottle{$focus}_title", 'Building stronger food systems')) ?></h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600"><?= htmlspecialchars(getSiteSetting("about_bottle{$focus}_desc", 'Practical support helps innovators test and grow solutions that matter to farmers.')) ?></p>
                </article>
            <?php endfor; ?>
        </div>
    </div>
</section>

<section class="py-16 sm:py-20 bg-[#f5f8f2]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mb-10">
            <span class="text-xs font-extrabold uppercase tracking-[0.18em] text-agro-700"><?= htmlspecialchars(getSiteSetting('about_flywheel_badge', 'How We Work')) ?></span>
            <h2 class="mt-3 text-3xl sm:text-4xl font-extrabold tracking-tight text-agro-950"><?= htmlspecialchars(getSiteSetting('about_flywheel_title', 'From local insight to lasting impact')) ?></h2>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-0 border-y border-agro-200">
            <?php for ($step = 1; $step <= 4; $step++): ?>
                <article class="relative py-6 sm:px-5 lg:px-6 border-b sm:border-b-0 sm:border-r last:border-0 border-agro-200">
                    <span class="text-sm font-extrabold tracking-widest text-amber-600">0<?= $step ?></span>
                    <h3 class="mt-3 text-base font-extrabold text-agro-950"><?= htmlspecialchars(getSiteSetting("about_flywheel{$step}_title", 'Build, test, and grow')) ?></h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600"><?= htmlspecialchars(getSiteSetting("about_flywheel{$step}_desc", 'We bring the right people and practical expertise together to move good ideas forward.')) ?></p>
                </article>
            <?php endfor; ?>
        </div>
    </div>
</section>

<section class="py-16 sm:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mx-auto text-center mb-11">
            <span class="text-xs font-extrabold uppercase tracking-[0.18em] text-agro-700"><?= htmlspecialchars(getSiteSetting('about_team_badge', 'Meet Our Team')) ?></span>
            <h2 class="mt-3 text-3xl sm:text-4xl font-extrabold tracking-tight text-agro-950"><?= htmlspecialchars(getSiteSetting('about_team_title', 'People growing change together')) ?></h2>
            <p class="mt-3 text-sm sm:text-base text-slate-600 leading-relaxed"><?= htmlspecialchars(getSiteSetting('about_team_subtitle', 'A team bringing together agricultural knowledge, entrepreneurship, and a commitment to inclusive growth.')) ?></p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <?php
            $advisors = getAboutAdvisors();
            foreach ($advisors as $advisor):
                $imagePath = trim($advisor['image'] ?? '');
                $hasImage = $imagePath !== '' && file_exists(__DIR__ . '/' . $imagePath);
                $initials = $advisor['initials'] ?? strtoupper(substr($advisor['name'] ?? 'NG', 0, 2));
            ?>
                <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white group">
                    <div class="aspect-[4/3] overflow-hidden bg-gradient-to-br from-agro-100 via-emerald-50 to-amber-100">
                        <?php if ($hasImage): ?>
                            <img src="<?= htmlspecialchars(getLogoUrl($imagePath)) ?>" alt="<?= htmlspecialchars($advisor['name'] ?? '') ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" loading="lazy">
                        <?php else: ?>
                            <div class="w-full h-full flex items-center justify-center text-4xl font-extrabold text-agro-800"><?= htmlspecialchars($initials) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="p-5">
                        <h3 class="text-base font-extrabold text-agro-950"><?= htmlspecialchars($advisor['name'] ?? '') ?></h3>
                        <p class="mt-1 text-xs font-bold uppercase tracking-wide text-emerald-700"><?= htmlspecialchars($advisor['role'] ?? '') ?></p>
                        <?php if (!empty($advisor['bio'])): ?>
                            <p class="mt-3 text-sm leading-relaxed text-slate-600"><?= htmlspecialchars($advisor['bio']) ?></p>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="py-16 sm:py-20 bg-agro-950 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mb-10">
            <span class="text-xs font-extrabold uppercase tracking-[0.18em] text-emerald-300"><?= htmlspecialchars(getSiteSetting('about_pillars_badge', 'Our Contribution')) ?></span>
            <h2 class="mt-3 text-3xl sm:text-4xl font-extrabold tracking-tight"><?= htmlspecialchars(getSiteSetting('about_pillars_title', 'Growing a more resilient agricultural future')) ?></h2>
            <p class="mt-3 text-sm sm:text-base text-emerald-50/75 leading-relaxed"><?= htmlspecialchars(getSiteSetting('about_pillars_subtitle', 'We focus on the partnerships and practical changes that help agriculture thrive.')) ?></p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <?php for ($pillar = 1; $pillar <= 4; $pillar++): ?>
                <article class="p-5 sm:p-6 rounded-2xl bg-white/5 border border-white/10">
                    <span class="inline-flex w-11 h-11 items-center justify-center rounded-xl bg-amber-400 text-agro-950 text-lg">
                        <i class="fa-solid <?= htmlspecialchars(getSiteSetting("about_pillar{$pillar}_icon", 'fa-seedling')) ?>"></i>
                    </span>
                    <h3 class="mt-5 text-base font-extrabold"><?= htmlspecialchars(getSiteSetting("about_pillar{$pillar}_title", 'Inclusive innovation')) ?></h3>
                    <p class="mt-2 text-sm leading-relaxed text-emerald-50/75"><?= htmlspecialchars(getSiteSetting("about_pillar{$pillar}_desc", 'Working across sectors to help practical ideas create lasting benefits.')) ?></p>
                </article>
            <?php endfor; ?>
        </div>
    </div>
</section>

<section class="py-16 sm:py-20 bg-[#f8faf8]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-10">
            <div class="max-w-2xl">
                <span class="text-xs font-extrabold uppercase tracking-[0.18em] text-agro-700"><?= htmlspecialchars(getSiteSetting('about_programs_badge', 'Our Programmes')) ?></span>
                <h2 class="mt-3 text-3xl sm:text-4xl font-extrabold tracking-tight text-agro-950"><?= htmlspecialchars(getSiteSetting('about_programs_title', 'Support for every stage of growth')) ?></h2>
                <p class="mt-3 text-sm sm:text-base text-slate-600 leading-relaxed"><?= htmlspecialchars(getSiteSetting('about_programs_desc', 'Explore the programmes that help founders and researchers turn promising ideas into real-world impact.')) ?></p>
            </div>
            <a href="programs.php" class="inline-flex items-center gap-2 shrink-0 text-sm font-bold text-agro-800 hover:text-amber-700 transition">
                All programmes <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>

        <?php if (!empty($aboutPrograms)): ?>
            <div class="grid md:grid-cols-2 xl:grid-cols-4 gap-5">
                <?php foreach ($aboutPrograms as $program): ?>
                    <article class="flex flex-col rounded-2xl overflow-hidden border border-slate-200 bg-white shadow-sm hover:shadow-lg transition">
                        <div class="min-h-36 p-6 bg-gradient-to-br from-agro-900 via-agro-800 to-emerald-700 text-white relative overflow-hidden">
                            <div class="absolute -right-7 -bottom-12 w-36 h-36 rounded-full border-[18px] border-white/10"></div>
                            <span class="relative z-10 inline-flex w-11 h-11 items-center justify-center rounded-xl bg-amber-400 text-agro-950 text-lg">
                                <i class="fa-solid <?= htmlspecialchars($program['icon'] ?? 'fa-seedling') ?>"></i>
                            </span>
                            <?php if (!empty($program['stage_tag'])): ?>
                                <p class="relative z-10 mt-5 text-[10px] font-bold uppercase tracking-wider text-emerald-100"><?= htmlspecialchars($program['stage_tag']) ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="flex flex-1 flex-col p-5">
                            <h3 class="text-lg font-extrabold leading-snug text-agro-950"><?= htmlspecialchars($program['title'] ?? '') ?></h3>
                            <p class="mt-3 text-sm leading-relaxed text-slate-600"><?= htmlspecialchars($program['description'] ?? '') ?></p>
                            <a href="programs.php" class="mt-auto pt-5 inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-wide text-agro-800 hover:text-amber-700 transition">
                                Learn more <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="rounded-2xl border border-slate-200 bg-white p-6 text-sm text-slate-600">Programme details are being updated. Please visit the programmes page soon.</p>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
