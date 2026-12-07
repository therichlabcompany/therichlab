<?php
$adFcList = $ad_fc_list ?? [];
$mainRecommendList = $adFcList;
$productFcList = $product_fc_list ?? [];
$languageFcList = $language_fc_list ?? [];
$reviewList = $review_list ?? [];
$insuranceInList = $insurance_in_list ?? [];
$regionOptions = $region_options ?? [];
$insuranceOptions = $insurance_options ?? [];
$languageOptions = $language_options ?? [];
$topBannerAds = $top_banner_ads ?? [];
$bottomBannerAds = $bottom_banner_ads ?? [];

$mainImageUrl = static function (?string $path, string $fallback = '', string $directory = 'banner'): string {
    $path = trim((string) $path);
    if ($path === '') {
        return $fallback;
    }
    if (preg_match('#^https?://#', $path) === 1) {
        return $path;
    }
    if (strpos($path, '/') === 0) {
        return $path;
    }
    return '/uploads/' . trim($directory, '/') . '/' . $path;
};

$mainProfileImageUrl = static fn (?string $path): string => profile_image_url($path);

$mainFcRegionLabel = static function (array $row): string {
    $regions = array_filter(array_map('trim', explode(',', (string) ($row['region'] ?? ''))));
    if (!$regions) {
        return '-';
    }
    return fc_region_label((string) reset($regions));
};

$mainFcRegionLabels = static function (array $row, int $limit = 3): string {
    $regions = array_filter(array_map('trim', explode(',', (string) ($row['region'] ?? ''))));
    if (!$regions) {
        return '-';
    }
    $labels = array_map(static fn ($item) => fc_region_label($item), array_slice($regions, 0, $limit));
    return implode(', ', $labels);
};

$mainFilterCsv = static function (array $values): string {
    $values = array_values(array_unique(array_filter(array_map(static fn ($value) => trim((string) $value), $values), static fn ($value) => $value !== '')));
    return implode(',', $values);
};

$mainRegionFilterValues = static function (array $row) use ($mainFilterCsv): string {
    $values = [];
    if (!empty($row['region_code'])) {
        $regionCode = trim((string) $row['region_code']);
        return $mainFilterCsv([$regionCode, fc_region_label($regionCode)]);
    }
    foreach (array_filter(array_map('trim', explode(',', (string) ($row['region'] ?? '')))) as $item) {
        $values[] = $item;
        $values[] = fc_region_label($item);
    }
    return $mainFilterCsv($values);
};

$mainInsuranceFilterValues = static function (array $row) use ($mainFilterCsv): string {
    $values = [];
    if (!empty($row['ad_insurance_types'])) {
        foreach (array_filter(array_map('trim', explode(',', (string) $row['ad_insurance_types']))) as $item) {
            $values[] = $item;
            $values[] = fc_insurance_label($item);
        }
        return $mainFilterCsv($values);
    }
    if (!empty($row['insurance_type'])) {
        $insuranceType = trim((string) $row['insurance_type']);
        return $mainFilterCsv([$insuranceType, fc_insurance_label($insuranceType)]);
    }
    foreach (array_filter(array_map('trim', explode(',', (string) ($row['insurance_types'] ?? '')))) as $item) {
        $values[] = $item;
        $values[] = fc_insurance_label($item);
    }
    return $mainFilterCsv($values);
};

$mainLanguageFilterValues = static function (array $row) use ($mainFilterCsv): string {
    $values = [];
    // 언어 광고 FC는 신청·승인된 광고 언어만 노출 필터에 반영한다.
    // 수동 메인 노출 FC만 프로필의 복수 상담 언어를 기준으로 한다.
    $languageSources = !empty($row['ad_id']) && trim((string) ($row['language_code'] ?? '')) !== ''
        ? [(string) $row['language_code']]
        : [(string) ($row['language'] ?? '')];

    foreach ($languageSources as $languageValues) {
        foreach (array_filter(array_map('trim', explode(',', $languageValues))) as $item) {
            $code = fc_language_normalize($item);
            $values[] = $item;
            $values[] = $code !== '' ? $code : $item;
            $values[] = $code !== '' ? fc_language_label($code) : $item;
        }
    }
    return $mainFilterCsv($values);
};

$mainFcCompanies = static function (array $row): string {
    $items = array_filter(array_map('trim', [
        (string) ($row['company'] ?? ''),
        (string) ($row['company_sub'] ?? ''),
        (string) ($row['ga'] ?? ''),
    ]));
    $uniqueItems = [];
    foreach ($items as $item) {
        if (!in_array($item, $uniqueItems, true)) {
            $uniqueItems[] = $item;
        }
    }
    return $uniqueItems ? implode(' · ', array_slice($uniqueItems, 0, 2)) : '-';
};

$mainFcInsuranceTags = static function (array $row): array {
    $items = array_filter(array_map('trim', explode(',', (string) ($row['insurance_types'] ?? ''))));
    $items = array_values(array_unique($items));
    return array_map(static fn ($item) => fc_insurance_label($item), array_slice($items, 0, 6));
};

$mainFcHref = static function (array $row): string {
    if (!empty($row['ad_id'])) {
        return base_url('ad/click/' . (int) $row['ad_id']);
    }
    return base_url('fc/view/?uid=' . rawurlencode((string) ($row['member_uid'] ?? '')));
};

$mainMaskName = static function (?string $name): string {
    $name = trim((string) $name);
    if ($name === '') {
        return '-';
    }
    return mb_substr($name, 0, 1) . '**';
};

$mainChunks = static function (array $rows, int $size): array {
    return array_chunk($rows, $size);
};
?>
<!-- 메인 -->

<!-- 히어로 -->
<section class="hero">
    <!-- 배경 비디오: main-visual.mp4로 대체 -->
    <video class="hero-video" autoplay muted loop playsinline preload="metadata" poster="<?= SITE_IMG_URL ?>images/main-visual.jpg">
        <source src="<?= SITE_IMG_URL ?>images/main-visual.mp4" type="video/mp4" />
    </video>
    <div class="hero-inner">
        <div class="hero-head">
            <h1 class="hero-title">검증된 보험설계사만 있는 곳 MyFC</h1>
            <p class="hero-eyebrow">
                경험과 이력이 검증된 신뢰할 수 있는 <br class="br-mo" />보험설계사와 만나보세요. <br />
                MyFC에서 경험 많은 전문가 정보를<br class="br-mo" />
                투명하게 제공해드립니다.
            </p>
        </div>
        <div class="hero-align">
            <div class="hero-content">
                <p class="hero-desc">검증된 보험설계사를 빠르게 찾아보고, 안전하게 시작해보세요.</p>
            </div>
            <div class="hero-cta">
                <a href="/mypage/favoriteFc" class="btn btn-myfc">나의 FC 보기</a>
                <a href="/fc/list" class="btn btn-fc-list">FC 리스트 보기</a>
            </div>
        </div>
    </div>
</section>
<main>
    <div class="page-inner">
        <!-- 추천 FC -->
        <section class="section recommend-section">
            <div class="section-head">
                <h3 class="section-title">MyFC가 엄선한 보험설계사 추천 <span class="ad-mark" aria-hidden="true">AD</span></h3>
                <div class="section-head-right">
                    <a href="<?= base_url('fc/list') ?>" class="section-more">전체보기</a>
                    <div class="control-box">
                        <button type="button" class="control-btn swiper-nav-prev" aria-label="이전"></button>
                        <button type="button" class="control-btn swiper-nav-next" aria-label="다음"></button>
                    </div>
                </div>
            </div>
            <div class="chip-scroll">
                <div class="chip-row" data-toggle-group="filter-location">
                    <?php foreach ($regionOptions as $index => $option): ?>
                        <button type="button" class="filter-btn <?= $index === 0 ? 'is-active' : '' ?>" data-toggle-item data-value="<?= esc($option['value']) ?>">
                            <?= esc($option['label']) ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <div id="fcSwiper" class="swiper recommend-list">
                <div class="swiper-wrapper">
                    <?php if (!empty($mainRecommendList)): ?>
                        <?php foreach ($mainRecommendList as $adFc): ?>
                            <?php
                            $tags = $mainFcInsuranceTags($adFc);
                            $profileImage = $mainProfileImageUrl($adFc['profile_image'] ?? '');
                            ?>
                            <div class="swiper-slide" data-filter-values="<?= esc($mainRegionFilterValues($adFc)) ?>">
                                <article class="card">
                                    <div class="card-body">
                                        <a class="card-link" href="<?= esc($mainFcHref($adFc)) ?>">
                                            <div class="profile">
                                                <?php if ($profileImage !== ''): ?>
                                                    <img src="<?= esc($profileImage) ?>" alt="" class="avatar" onerror="this.removeAttribute('src'); this.classList.add('is-empty');" />
                                                <?php else: ?>
                                                    <span class="avatar is-empty" aria-hidden="true"></span>
                                                <?php endif; ?>
                                                <div>
                                                    <p class="profile-name"><?= esc($adFc['name'] ?? '-') ?></p>
                                                    <p class="c-rate">
                                                        <span class="c-rate-star">★</span> <?= number_format((float) ($adFc['rating'] ?? 0), 1) ?>
                                                        <span class="c-rate-count">(<?= number_format((int) ($adFc['rating_count'] ?? 0)) ?>)</span>
                                                    </p>
                                                    <p class="c-dot-line">
                                                        <span><?= esc($mainFcCompanies($adFc)) ?></span><span class="location"><span><?= esc($mainFcRegionLabel($adFc)) ?></span></span>
                                                    </p>
                                                    <div class="list-tags">
                                                        <?php foreach ($tags as $tag): ?>
                                                            <span><?= esc($tag) ?></span>
                                                        <?php endforeach; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </article>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            <div class="main-filter-empty" data-filter-empty="filter-location" hidden aria-hidden="true">
                <p class="favorite-empty">노출 가능한 FC가 없습니다.</p>
            </div>
        </section>

        <?php if (!empty($topBannerAds)): ?>
            <!-- 상황별 프로모션 배너 -->
            <section class="section">
                <div class="situation-banner">
                    <div class="situation-banner-top">
                        <span class="ad-mark" aria-hidden="true">AD</span>
                        <div class="control-box situation-banner-controls">
                            <button type="button" class="control-btn swiper-nav-prev" aria-label="이전"></button>
                            <button type="button" class="control-btn swiper-nav-next" aria-label="다음"></button>
                        </div>
                    </div>
                    <div id="sitAdSwiper" class="swiper situation-banner-list">
                        <div class="swiper-wrapper">
                            <?php foreach ($topBannerAds as $bannerAd): ?>
                                <?php $bannerImage = !empty($bannerAd['id']) ? base_url('ad/banner/' . (int) $bannerAd['id']) : $mainImageUrl($bannerAd['banner_image_url'] ?? '', ''); ?>
                                <div class="swiper-slide">
                                    <a href="<?= base_url('ad/click/' . (int) ($bannerAd['id'] ?? 0)) ?>" class="situation-banner-slide">
                                        <img src="<?= esc($bannerImage) ?>" alt="" class="situation-banner-img" />
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </section>
        <?php endif; ?>

        <!-- 상황별 추천 · 2열 -->
        <section class="section">
            <div class="situation-list">
                <div class="section-head">
                    <h3 class="section-title">내 상황에 맞는 보험설계사 추천 <span class="ad-mark" aria-hidden="true">AD</span></h3>
                    <div class="section-head-right">
                        <a href="<?= base_url('fc/list') ?>" class="section-more">전체보기</a>
                        <div class="control-box">
                            <button type="button" class="control-btn swiper-nav-prev" aria-label="이전"></button>
                            <button type="button" class="control-btn swiper-nav-next" aria-label="다음"></button>
                        </div>
                    </div>
                </div>
                <div class="chip-scroll">
                    <div class="chip-row" data-toggle-group="filter-insurance-situation">
                        <?php foreach ($insuranceOptions as $index => $option): ?>
                            <button type="button" class="filter-btn <?= $index === 0 ? 'is-active' : '' ?>" data-toggle-item data-value="<?= esc($option['value']) ?>">
                                <?= esc($option['label']) ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div id="sitListSwiper" class="swiper situation-list-carousel">
                    <div class="swiper-wrapper">
                        <?php foreach ($mainChunks($productFcList, 6) as $chunk): ?>
                            <div class="swiper-slide list-grid">
                                <?php foreach ($chunk as $row): ?>
                                    <?php
                                    $profileImage = $mainProfileImageUrl($row['profile_image'] ?? '');
                                    $desc = trim((string) ($row['hero_line'] ?? $row['intro'] ?? ''));
                                    ?>
                                    <a href="<?= esc($mainFcHref($row)) ?>" class="list-item" data-filter-values="<?= esc($mainInsuranceFilterValues($row)) ?>">
                                        <div class="list-left">
                                            <?php if ($profileImage !== ''): ?>
                                                <img src="<?= esc($profileImage) ?>" alt="" class="list-avatar" onerror="this.removeAttribute('src'); this.classList.add('is-empty');" />
                                            <?php else: ?>
                                                <span class="list-avatar is-empty" aria-hidden="true"></span>
                                            <?php endif; ?>
                                            <div class="list-text">
                                                <p class="list-title"><?= esc($row['name'] ?? '-') ?></p>
                                                <p class="c-rate"><span class="c-rate-star">★</span> <?= number_format((float) ($row['rating'] ?? 0), 1) ?> <span class="c-rate-count">(<?= number_format((int) ($row['rating_count'] ?? 0)) ?>)</span></p>
                                                <p class="c-dot-line">
                                                    <span><?= esc($mainFcCompanies($row)) ?></span><span class="location"><span><?= esc($mainFcRegionLabels($row)) ?></span></span>
                                                </p>
                                                <p class="list-desc"><?= esc($desc !== '' ? $desc : implode(', ', $mainFcInsuranceTags($row))) ?></p>
                                            </div>
                                        </div>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="main-filter-empty" data-filter-empty="filter-insurance-situation" hidden aria-hidden="true">
                    <p class="favorite-empty">노출 가능한 FC가 없습니다.</p>
                </div>
            </div>
        </section>

        <!-- 고객 후기 -->
        <section class="section review-bleed">
            <div class="review-inner">
                <header>
                    <div class="review-head-top">
                        <span class="review-head-spacer"></span>
                        <h3 class="section-title">믿고 선택한 고객들의 생생한 후기 <span class="ad-mark" aria-hidden="true">AD</span></h3>
                        <div class="section-head-right">
                            <a href="<?= base_url('fc/list') ?>" class="section-more">전체보기</a>
                            <div class="control-box">
                                <button type="button" class="control-btn swiper-nav-prev" aria-label="이전"></button>
                                <button type="button" class="control-btn swiper-nav-next" aria-label="다음"></button>
                            </div>
                        </div>
                    </div>
                    <p class="review-sub-title">MyFC를 통해 상담한 고객님들이 직접 남긴 <br class="br-mo" />신뢰의 이야기 입니다.</p>
                </header>

                <div id="reviewSwiper" class="swiper review-swiper">
                    <div class="swiper-wrapper review-track">
                        <?php $mainReviewIndex = 0; ?>
                        <?php foreach ($reviewList as $review): ?>
                            <?php
                            $fcCompany = !empty($review['fc_ga'])
                                ? $review['fc_ga']
                                : implode(' · ', array_filter([$review['fc_company'] ?? '', $review['fc_company_sub'] ?? '']));
                            $fcRegionLabels = array_filter(array_map('trim', explode(',', (string) ($review['fc_region'] ?? ''))));
                            $fcRegion = implode(' · ', array_map(static fn ($region) => fc_region_label($region), $fcRegionLabels));
                            $fcProfileImage = profile_image_url($review['fc_profile_image'] ?? '');
                            ?>
                            <div class="swiper-slide">
                                <div class="review-card main-review-list-split">
                                    <button type="button" class="main-review-list-review js-main-review-open"
                                        data-review-index="<?= $mainReviewIndex++ ?>"
                                        <?= !empty($review['ad_id']) ? 'data-ad-click-url="' . esc(base_url('ad/click/' . (int) $review['ad_id'])) . '"' : '' ?>>
                                        <span class="main-review-list-label">후기</span>
                                        <p class="review-author"><?= esc($mainMaskName($review['reviewer_name'] ?? '')) ?></p>
                                        <div class="review-card-meta">
                                            <p class="c-rate"><span class="c-rate-star">★</span> <?= number_format((float) ($review['rating'] ?? 0), 1) ?></p>
                                            <time class="review-date"><?= !empty($review['created_at']) ? esc(date('Y.m.d', strtotime($review['created_at']))) : '-' ?></time>
                                        </div>
                                        <h4><?= esc($review['title'] ?? '-') ?></h4>
                                        <p class="review-card-body"><?= esc($review['body'] ?? '') ?></p>
                                        <span class="main-review-list-more">후기 상세 보기 <span aria-hidden="true">›</span></span>
                                    </button>
                                    <div class="main-review-list-company">
                                        <span class="main-review-list-label">상담 담당 FC</span>
                                        <div class="main-review-list-profile-row">
                                            <?php if ($fcProfileImage !== ''): ?>
                                                <img class="main-review-list-avatar" src="<?= esc($fcProfileImage) ?>" alt="" onerror="this.removeAttribute('src'); this.classList.add('is-empty');">
                                            <?php else: ?>
                                                <span class="main-review-list-avatar is-empty" aria-hidden="true"></span>
                                            <?php endif; ?>
                                            <div class="main-review-list-profile-info">
                                                <strong><?= esc($review['fc_name'] ?? '담당 FC') ?></strong>
                                                <span class="main-review-list-rating"><span aria-hidden="true">★</span> <?= number_format((float) ($review['fc_rating'] ?? 0), 1) ?> · 후기 <?= number_format((int) ($review['fc_rating_count'] ?? 0)) ?>건</span>
                                                <span class="main-review-list-company-name"><?= esc($fcCompany !== '' ? $fcCompany : '소속 정보 없음') ?><?= $fcRegion !== '' ? ' · 상담 가능 지역 ' . esc($fcRegion) : '' ?></span>
                                            </div>
                                        </div>
                                        <?php if (!empty($review['fc_member_uid'])): ?>
                                            <div class="main-review-list-actions">
                                                <a href="<?= base_url('fc/view?uid=' . rawurlencode((string) $review['fc_member_uid'])) ?>" target="_blank" rel="noopener">프로필 보기</a>
                                                <a href="<?= base_url('fc/counsel?uid=' . rawurlencode((string) $review['fc_member_uid'])) ?>">상담 신청</a>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- 최근 등록된 보험IN -->
        <section class="section insurance-in-section">
            <div class="section-head">
                <h3 class="section-title">최근 등록된 보험IN</h3>
                <div class="section-head-right">
                    <a href="<?= base_url('insurance-in') ?>" class="section-more insurance-in-more-desktop">전체보기</a>
                    <div class="control-box">
                        <button type="button" class="control-btn swiper-nav-prev" aria-label="이전"></button>
                        <button type="button" class="control-btn swiper-nav-next" aria-label="다음"></button>
                    </div>
                </div>
            </div>

            <div id="insuranceInSwiper" class="swiper insurance-in-swiper">
                <div class="swiper-wrapper">
                    <?php if (empty($insuranceInList)): ?>
                        <div class="swiper-slide">
                            <div class="swiper-page-grid">
                                <div class="insurance-in-card">
                                    <h4>노출 가능한 게시글이 없습니다.</h4>
                                    <p></p>
                                    <div class="insurance-in-foot">
                                        <div class="insurance-in-meta">
                                            <span>-</span>
                                            <span>-</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                    <?php foreach ($mainChunks($insuranceInList, 4) as $chunk): ?>
                        <div class="swiper-slide">
                            <div class="swiper-page-grid">
                                <?php foreach ($chunk as $row): ?>
                                    <a href="<?= base_url('insurance-in/' . (int) ($row['question_id'] ?? 0)) ?>" class="insurance-in-card">
                                        <h4><?= esc($row['title'] ?? '-') ?></h4>
                                        <p><?= esc($row['body'] ?? '') ?></p>
                                        <div class="insurance-in-foot">
                                            <div class="insurance-in-meta">
                                                <span>조회수 <?= number_format((int) ($row['view_count'] ?? 0)) ?></span>
                                                <span><?= !empty($row['created_at']) ? esc(date('Y.m.d', strtotime($row['created_at']))) : '-' ?></span>
                                            </div>
                                            <p class="insurance-in-author"><?= (int) ($row['answer_count'] ?? 0) > 0 ? '답변 ' . esc($row['first_fc_name'] ?? '') . ' FC · ' . (int) $row['answer_count'] . '건' : '답변을 기다리고 있어요' ?></p>
                                        </div>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <a href="<?= base_url('insurance-in') ?>" class="section-more insurance-in-more-bottom">전체보기</a>
        </section>

        <!-- 언어별 FC 추천 -->
        <section class="section">
            <div class="language-section">
                <div class="section-head">
                    <h3 class="section-title">상담가능한 언어별 보험설계사 추천 <span class="ad-mark" aria-hidden="true">AD</span></h3>
                    <div class="section-head-right">
                        <div class="control-box">
                            <button type="button" class="control-btn swiper-nav-prev" aria-label="이전"></button>
                            <button type="button" class="control-btn swiper-nav-next" aria-label="다음"></button>
                        </div>
                    </div>
                </div>

                <div class="chip-scroll">
                    <div class="chip-row" data-toggle-group="filter-language">
                        <?php foreach ($languageOptions as $index => $option): ?>
                            <button type="button" class="language-filter <?= $index === 0 ? 'is-active' : '' ?>" data-toggle-item data-value="<?= esc($option['value']) ?>">
                                <?php if (!empty($option['icon'])): ?>
                                    <img class="language-filter-flag <?= $option['icon'] === 'ic-flag-jp.png' ? 'language-filter-flag--ring' : '' ?>" src="<?= SITE_IMG_URL ?>images/<?= esc($option['icon']) ?>" alt="" />
                                <?php endif; ?>
                                <?= esc((string) $option['label']) ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div id="consultSwiper" class="swiper language-list">
                    <div class="swiper-wrapper">
                        <?php foreach ($mainChunks($languageFcList, 6) as $chunk): ?>
                            <div class="swiper-slide">
                                <div class="language-list-grid">
                                    <?php foreach ($chunk as $row): ?>
                                        <?php
                                        $profileImage = $mainProfileImageUrl($row['profile_image'] ?? '');
                                        $tags = array_slice($mainFcInsuranceTags($row), 0, 3);
                                        ?>
                                        <a href="<?= esc($mainFcHref($row)) ?>" class="language-card" data-filter-values="<?= esc($mainLanguageFilterValues($row)) ?>">
                                            <?php if ($profileImage !== ''): ?>
                                                <img src="<?= esc($profileImage) ?>" alt="" class="avatar" onerror="this.removeAttribute('src'); this.classList.add('is-empty');" />
                                            <?php else: ?>
                                                <span class="avatar is-empty" aria-hidden="true"></span>
                                            <?php endif; ?>
                                            <div class="language-body">
                                                <p class="list-title"><?= esc($row['name'] ?? '-') ?></p>
                                                <p class="c-rate"><span class="c-rate-star">★</span> <?= number_format((float) ($row['rating'] ?? 0), 1) ?> <span class="c-rate-count">(<?= number_format((int) ($row['rating_count'] ?? 0)) ?>)</span></p>
                                                <p class="c-dot-line">
                                                    <span><?= esc($mainFcCompanies($row)) ?></span><span class="location"><span><?= esc($mainFcRegionLabels($row, 5)) ?></span></span>
                                                </p>
                                                <div class="language-tags">
                                                    <?php foreach ($tags as $tag): ?>
                                                        <span><?= esc($tag) ?></span>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                        </a>
                                    <?php endforeach; ?>
                                    <?php if (count($languageFcList) <= 1): ?>
                                        <a href="mailto:help@myfc.co.kr" class="language-card language-promo" aria-label="광고·고객센터 문의">
                                            <img src="<?= SITE_IMG_URL ?>images/ic-megaphone.svg" alt="" class="language-promo-ico" aria-hidden="true" />
                                            <div class="language-body">
                                                <p>언어별 상담이 가능하신 FC님!</p>
                                                <p>광고문의 주세요</p>
                                                <p>E-mail : help@myfc.co.kr</p>
                                            </div>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="main-filter-empty" data-filter-empty="filter-language" hidden aria-hidden="true">
                    <p class="favorite-empty">노출 가능한 FC가 없습니다.</p>
                </div>
            </div>
        </section>

        <?php if (!empty($bottomBannerAds)): ?>
            <!-- 상황별 프로모션 배너 -->
            <section class="section">
                <div class="situation-banner">
                    <div class="situation-banner-top">
                        <span class="ad-mark" aria-hidden="true">AD</span>
                        <div class="control-box situation-banner-controls">
                            <button type="button" class="control-btn swiper-nav-prev" aria-label="이전"></button>
                            <button type="button" class="control-btn swiper-nav-next" aria-label="다음"></button>
                        </div>
                    </div>
                    <div id="sitAdSwiperBelowLang" class="swiper situation-banner-list">
                        <div class="swiper-wrapper">
                            <?php foreach ($bottomBannerAds as $bannerAd): ?>
                                <?php $bannerImage = !empty($bannerAd['id']) ? base_url('ad/banner/' . (int) $bannerAd['id']) : $mainImageUrl($bannerAd['banner_image_url'] ?? '', ''); ?>
                                <div class="swiper-slide">
                                    <a href="<?= base_url('ad/click/' . (int) ($bannerAd['id'] ?? 0)) ?>" class="situation-banner-slide">
                                        <img src="<?= esc($bannerImage) ?>" alt="" class="situation-banner-img" />
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </section>
        <?php endif; ?>
    </div>
</main>
<?php if (!empty($reviewList)): ?>
    <div class="c-modal <?= !empty($show_review_fc_profile) ? 'lg main-review-profile-test' : 'md' ?>" id="mainReviewModal" aria-hidden="true">
        <button type="button" class="c-modal-backdrop" data-main-review-close aria-label="닫기"></button>
        <div class="c-modal-panel" role="dialog" aria-modal="true" aria-labelledby="mainReviewModalTitle">
            <div class="c-modal-head">
                <h2 class="c-modal-title" id="mainReviewModalTitle">후기 상세</h2>
                <button type="button" class="c-modal-close" data-main-review-close aria-label="닫기"></button>
            </div>
            <div class="c-modal-body">
                <div class="story-detail-wrap">
                    <button type="button" class="control-btn swiper-nav-prev" aria-label="이전 후기"></button>
                    <div class="swiper main-review-detail-swiper"><div class="swiper-wrapper">
                        <?php foreach ($reviewList as $review): ?>
                            <div class="swiper-slide"><article class="story-detail-card">
                                <div class="main-review-story-content">
                                    <h3><?= esc($review['title'] ?? '') ?></h3>
                                    <div class="story-detail-meta">
                                        <p class="c-rate"><span class="c-rate-star">★</span> <?= number_format((float) ($review['rating'] ?? 0), 1) ?></p>
                                        <p><?= esc($mainMaskName($review['reviewer_name'] ?? '')) ?></p>
                                        <time><?= !empty($review['created_at']) ? esc(date('Y.m.d', strtotime($review['created_at']))) : '-' ?></time>
                                    </div>
                                    <div class="story-detail-body"><p><?= nl2br(esc($review['body'] ?? '')) ?></p></div>
                                </div>
                                <?php if (!empty($show_review_fc_profile)): ?>
                                    <?php
                                    $fcCompany = !empty($review['fc_ga'])
                                        ? $review['fc_ga']
                                        : implode(' · ', array_filter([$review['fc_company'] ?? '', $review['fc_company_sub'] ?? '']));
                                    $fcRegionLabels = array_filter(array_map('trim', explode(',', (string) ($review['fc_region'] ?? ''))));
                                    $fcRegion = implode(' · ', array_map(static fn ($region) => fc_region_label($region), $fcRegionLabels));
                                    $fcProfileImage = profile_image_url($review['fc_profile_image'] ?? '');
                                    ?>
                                    <section class="main-review-fc-profile" aria-label="상담을 진행한 보험설계사">
                                        <?php if ($fcProfileImage !== ''): ?>
                                            <img class="main-review-fc-profile-image" src="<?= esc($fcProfileImage) ?>" alt="" onerror="this.removeAttribute('src'); this.classList.add('is-empty');">
                                        <?php else: ?>
                                            <span class="main-review-fc-profile-image is-empty" aria-hidden="true"></span>
                                        <?php endif; ?>
                                        <div class="main-review-fc-profile-info">
                                            <span class="main-review-fc-profile-label">상담을 진행한 보험설계사</span>
                                            <strong><?= esc($review['fc_name'] ?? 'FC 프로필 정보 없음') ?></strong>
                                            <span><?= esc($fcCompany !== '' ? $fcCompany : '소속 정보 없음') ?><?= $fcRegion !== '' ? ' · 상담 가능 지역 ' . esc($fcRegion) : '' ?></span>
                                            <span class="main-review-fc-profile-rating">★ <?= number_format((float) ($review['fc_rating'] ?? 0), 1) ?> · 후기 <?= number_format((int) ($review['fc_rating_count'] ?? 0)) ?>건</span>
                                        </div>
                                        <?php if (!empty($review['fc_member_uid'])): ?>
                                            <div class="main-review-fc-profile-actions">
                                                <a class="main-review-fc-profile-link" href="<?= base_url('fc/view?uid=' . rawurlencode((string) $review['fc_member_uid'])) ?>" target="_blank" rel="noopener">프로필 보기</a>
                                                <a class="main-review-fc-counsel-link" href="<?= base_url('fc/counsel?uid=' . rawurlencode((string) $review['fc_member_uid'])) ?>">상담 신청하기</a>
                                            </div>
                                        <?php endif; ?>
                                    </section>
                                <?php endif; ?>
                            </article></div>
                        <?php endforeach; ?>
                    </div></div>
                    <button type="button" class="control-btn swiper-nav-next" aria-label="다음 후기"></button>
                </div>
            </div>
            <div class="c-modal-foot"><button type="button" class="btn btn-line" data-main-review-close>닫기</button></div>
        </div>
    </div>
<?php endif; ?>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<style>
    #reviewSwiper.review-swiper.swiper-grid { min-height: 0; }
    #reviewSwiper .swiper-slide > .review-card.main-review-list-split { display: grid; grid-template-columns: minmax(0, 1fr); grid-template-rows: 2fr 1fr; height: 480px; min-height: 480px; overflow: hidden; padding: 0; border: 1px solid #e1e4e8; border-radius: 12px; box-shadow: 0 1px 4px rgba(16, 24, 40, .04); }
    .main-review-list-company { display: flex; flex-direction: column; align-items: stretch; justify-content: center; gap: 6px; min-width: 0; overflow: hidden; margin: 4px 12px 10px; padding: 9px 13px; border: 0; border-radius: 10px; background: #f2f3f4; text-align: left; }
    .main-review-list-label { display: inline-flex; align-items: center; width: fit-content; padding: 2px 7px; border-radius: 5px; background: #f0f1f2; color: #626b75; font-size: 11px; font-weight: 700; }
    .main-review-list-company > .main-review-list-label { grid-column: 1 / -1; }
    .main-review-list-profile-row { display: flex; align-items: center; gap: 11px; min-width: 0; }
    .main-review-list-avatar { display: block; flex: 0 0 48px; width: 48px; height: 48px; border-radius: 50%; object-fit: cover; background: #e8edf3; }
    .main-review-list-avatar.is-empty { background: #e8edf3; }
    .main-review-list-profile-info { display: flex; flex-direction: column; gap: 2px; min-width: 0; }
    .main-review-list-profile-info strong { max-width: 100%; overflow: hidden; color: #182230; font-size: 14px; text-overflow: ellipsis; white-space: nowrap; }
    .main-review-list-rating { color: #354256; font-size: 13px; font-weight: 700; }
    .main-review-list-company > .main-review-list-profile-row .main-review-list-rating { grid-column: auto; }
    .main-review-list-rating > span { color: #f6c445; }
    .main-review-list-company-name, .main-review-list-region { max-width: 100%; overflow: hidden; color: #667085; font-size: 12px; line-height: 1.4; text-overflow: ellipsis; white-space: nowrap; }
    .main-review-list-actions { display: flex; width: 100%; gap: 8px; margin-top: 2px; }
    .main-review-list-actions a { display: inline-flex; flex: 1 1 0; align-items: center; justify-content: center; min-width: 0; min-height: 34px; padding: 6px 7px; box-sizing: border-box; border: 1px solid #cbd5e1; border-radius: 8px; background: #fff; color: #344054; font-size: 12px; font-weight: 700; text-align: center; text-decoration: none; white-space: nowrap; }
    .main-review-list-actions a:last-child { border-color: #d8dce1; background: #e9ebed; color: #344054; }
    .main-review-list-review { display: flex; flex-direction: column; align-items: stretch; min-width: 0; overflow: hidden; margin: 10px 12px 4px; padding: 14px 16px 10px; border: 0; border-radius: 10px; background: #fff; color: inherit; font: inherit; text-align: left; cursor: pointer; }
    .main-review-list-review:focus-visible { outline: 2px solid var(--primary); outline-offset: -3px; }
    .main-review-list-review .main-review-list-label { margin-bottom: 8px; background: #f4f4f4; color: #5f6670; }
    .main-review-list-review .review-author { font-size: 14px; }
    .main-review-list-review .review-card-meta { justify-content: flex-start; gap: 8px 12px; margin-bottom: 8px; }
    .main-review-list-review h4 { display: -webkit-box; min-height: 0 !important; max-height: 2.7em; overflow: hidden; margin: 2px 0 9px !important; color: #182230; font-size: 19px !important; font-weight: 800; line-height: 1.35; -webkit-box-orient: vertical; -webkit-line-clamp: 2; }
    .main-review-list-review .review-card-body { display: -webkit-box; flex: 0 0 auto; min-height: 0; height: 6em; max-height: 6em; overflow: hidden; font-size: 14px; line-height: 1.5; -webkit-box-orient: vertical; -webkit-line-clamp: 4; line-clamp: 4; text-overflow: ellipsis; }
    .main-review-list-more { align-self: flex-end; margin-top: auto; padding-top: 8px; color: #667085; font-size: 12px; font-weight: 700; }
    .main-filter-empty[hidden] {
        display: none !important;
    }

    .main-filter-empty {
        width: 100%;
        border: 1px solid #d6dde8;
        border-radius: 8px;
        background: #f8fafc;
        padding: 28px 16px;
        min-height: 140px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-sizing: border-box;
    }

    .main-filter-empty .favorite-empty {
        margin: 0;
        text-align: center;
        color: #5f6b7a;
        font-size: 15px;
        font-weight: 600;
        line-height: 1.5;
    }
</style>
<script>
    (function() {
        'use strict';

        var hasSwiper = typeof MyFC !== 'undefined' && typeof Swiper !== 'undefined';

        function csvHasValue(source, value) {
            if (!value || value === 'all') return true;
            return String(source || '')
                .split(',')
                .map(function(item) { return item.trim(); })
                .filter(Boolean)
                .indexOf(value) !== -1;
        }

        function updateSwiper(swiperEl) {
            if (swiperEl && swiperEl.swiper && typeof swiperEl.swiper.update === 'function') {
                swiperEl.swiper.update();
            }
        }

        function setMainVisible(node, visible) {
            if (!node) {
                return;
            }

            node.hidden = !visible;
            node.style.setProperty('display', visible ? '' : 'none', 'important');
        }

        function applyMainFilter(itemSelector, value, emptySelector, swiperSelector, showEmpty) {
            if (typeof showEmpty === 'undefined') {
                showEmpty = true;
            }
            var nodes = document.querySelectorAll(itemSelector);
            var i;
            var seen = [];
            var visibleCount = 0;

            for (i = 0; i < nodes.length; i++) {
                var node = nodes[i];
                var visible = csvHasValue(node.getAttribute('data-filter-values'), value);
                var slide = node.closest('.swiper-slide');

                setMainVisible(node, visible);
                if (visible) {
                    visibleCount++;
                }

                if (slide) {
                    if (seen.indexOf(slide) === -1) {
                        seen.push(slide);
                    }
                    if (visible) {
                        slide.__mainFilterVisible = true;
                    } else if (typeof slide.__mainFilterVisible === 'undefined') {
                        slide.__mainFilterVisible = false;
                    }
                }
            }

            for (i = 0; i < seen.length; i++) {
                var filterSlide = seen[i];
                setMainVisible(filterSlide, !!filterSlide.__mainFilterVisible);
                delete filterSlide.__mainFilterVisible;
            }

            var swiperEl = swiperSelector ? document.querySelector(swiperSelector) : null;
            if (swiperEl) {
                swiperEl.hidden = visibleCount === 0;
                updateSwiper(swiperEl);
            }

            var emptyEl = emptySelector ? document.querySelector(emptySelector) : null;
            if (emptyEl) {
                setMainVisible(emptyEl, showEmpty && visibleCount === 0);
                emptyEl.setAttribute('aria-hidden', emptyEl.hidden ? 'true' : 'false');
            }
        }

        function bindMainFilter(groupName, itemSelector, emptySelector, swiperSelector) {
            var group = document.querySelector('[data-toggle-group="' + groupName + '"]');
            if (!group) return;

            var items = group.querySelectorAll('[data-toggle-item]');
            var active = group.querySelector('[data-toggle-item].is-active') || items[0];
            var initialized = false;
            if (active) {
                applyMainFilter(itemSelector, active.getAttribute('data-value') || 'all', emptySelector, swiperSelector, true);
                initialized = true;
            }

            group.addEventListener('click', function(e) {
                var btn = e.target.closest('[data-toggle-item]');
                if (!btn) return;
                if (btn.classList.contains('is-active')) return;
                var value = btn.getAttribute('data-value') || 'all';
                applyMainFilter(itemSelector, value, emptySelector, swiperSelector, true);
                var i;
                for (i = 0; i < items.length; i++) {
                    items[i].classList.remove('is-active');
                }
                btn.classList.add('is-active');
            });

        }

        bindMainFilter('filter-location', '#fcSwiper .swiper-slide[data-filter-values]', '.main-filter-empty[data-filter-empty="filter-location"]', '#fcSwiper');
        bindMainFilter('filter-insurance-situation', '#sitListSwiper .list-item[data-filter-values]', '.main-filter-empty[data-filter-empty="filter-insurance-situation"]', '#sitListSwiper');
        bindMainFilter('filter-language', '#consultSwiper .language-card[data-filter-values]', '.main-filter-empty[data-filter-empty="filter-language"]', '#consultSwiper');

        if (!hasSwiper) {
            return;
        }

        // 추천 FC 캐러셀
        var fcRoot = document.getElementById('fcSwiper');
        var fcSection = fcRoot && fcRoot.closest ? fcRoot.closest('section') : null;

        MyFC.initSwiper('#fcSwiper', fcSection, {
            speed: 450,
            slidesPerView: 1.3,
            spaceBetween: 12,
            grabCursor: true,
            watchOverflow: true,
            breakpointsBase: 'container',
            autoplay: {
                delay: 3500,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            },
            loop: false,
            rewind: true,
            breakpoints: {
                481: {
                    slidesPerView: 2,
                    spaceBetween: 12
                },
                641: {
                    slidesPerView: 3,
                    spaceBetween: 12
                },
                801: {
                    slidesPerView: 4,
                    spaceBetween: 12
                },
                900: {
                    slidesPerView: 4,
                    spaceBetween: 12
                },
            },
        });

        // 상황별 AD 롤링 배너 (상단·하단)
        document.querySelectorAll('.situation-banner').forEach(function(bannerRoot) {
            var sitEl = bannerRoot.querySelector('.situation-banner-list.swiper');
            if (!sitEl) {
                return;
            }
            var slideCount = sitEl.querySelectorAll('.swiper-slide').length;
            MyFC.initSwiper(sitEl, bannerRoot, {
                speed: 450,
                slidesPerView: 1,
                spaceBetween: 0,
                loop: slideCount > 1,
                grabCursor: true,
                autoplay: {
                    delay: 4500,
                    disableOnInteraction: false,
                    pauseOnMouseEnter: true,
                },
            });
        });

        // 상황별 추천 · 2열 리스트
        (function initSitListSwiper() {
            var listEl = document.getElementById('sitListSwiper');
            var listScope = document.querySelector('.situation-list');
            if (!listEl || !listScope) {
                return;
            }
            MyFC.initSwiper('#sitListSwiper', listScope, {
                speed: 450,
                slidesPerView: 1,
                spaceBetween: 0,
                grabCursor: true,
                watchOverflow: true,
                loop: false,
                rewind: true,
            });
        })();

        // 최근 등록된 보험IN
        (function initInsuranceInSwiper() {
            var insuranceEl = document.getElementById('insuranceInSwiper');
            var insuranceScope = document.querySelector('.insurance-in-section');
            if (!insuranceEl || !insuranceScope) {
                return;
            }
            var swiper = MyFC.initSwiper('#insuranceInSwiper', insuranceScope, {
                navigation: false,
                speed: 450,
                slidesPerView: 1,
                spaceBetween: 12,
                autoHeight: true,
                grabCursor: true,
                watchOverflow: true,
                loop: false,
                rewind: true,
            });
            var prevBtn = insuranceScope.querySelector('.swiper-nav-prev');
            var nextBtn = insuranceScope.querySelector('.swiper-nav-next');
            if (swiper && prevBtn && nextBtn) {
                prevBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    swiper.slidePrev();
                });
                nextBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    swiper.slideNext();
                });
            }
        })();

        // 언어별 FC 추천
        (function initConsultSwiper() {
            var consultEl = document.getElementById('consultSwiper');
            var consultScope = document.querySelector('.language-section');
            if (!consultEl || !consultScope) {
                return;
            }
            MyFC.initSwiper('#consultSwiper', consultScope, {
                speed: 450,
                slidesPerView: 1,
                spaceBetween: 0,
                grabCursor: true,
                watchOverflow: true,
                loop: false,
                rewind: true,
            });
        })();

        // 고객 후기
        (function initReviewSwiper() {
            var reviewEl = document.getElementById('reviewSwiper');
            var reviewScope = document.querySelector('.review-inner');
            if (!reviewEl || !reviewScope) {
                return;
            }
            var swiper = MyFC.initSwiper('#reviewSwiper', reviewScope, {
                navigation: false,
                speed: 450,
                grid: {
                    rows: 1,
                    fill: 'row',
                },
                slidesPerView: 1,
                slidesPerGroup: 1,
                spaceBetween: 12,
                grabCursor: true,
                watchOverflow: true,
                autoplay: {
                    delay: 4000,
                    disableOnInteraction: false,
                    pauseOnMouseEnter: true,
                },
                loop: false,
                rewind: true,
                breakpoints: {
                    641: {
                        grid: {
                            rows: 1,
                            fill: 'row',
                        },
                        slidesPerView: 2,
                        slidesPerGroup: 1,
                        spaceBetween: 12,
                    },
                    1024: {
                        grid: {
                            rows: 1,
                            fill: 'row',
                        },
                        slidesPerView: 3,
                        slidesPerGroup: 1,
                        spaceBetween: 16,
                    },
                },
            });
            var prevBtn = reviewScope.querySelector('.swiper-nav-prev');
            var nextBtn = reviewScope.querySelector('.swiper-nav-next');
            if (swiper && prevBtn && nextBtn) {
                prevBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    swiper.slidePrev();
                });
                nextBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    swiper.slideNext();
                });
            }
        })();

        (function initMainReviewModal() {
            var modal = document.getElementById('mainReviewModal');
            var triggers = document.querySelectorAll('.js-main-review-open');
            if (!modal || !triggers.length) return;

            var swiper = null;
            var scope = modal.querySelector('.story-detail-wrap');
            var element = modal.querySelector('.main-review-detail-swiper');
            triggers.forEach(function(trigger) {
                trigger.addEventListener('click', function(event) {
                    event.preventDefault();
                    var adClickUrl = this.getAttribute('data-ad-click-url');
                    if (adClickUrl && window.fetch) {
                        window.fetch(adClickUrl, { credentials: 'same-origin', redirect: 'manual' }).catch(function() {});
                    }
                    modal.classList.add('is-open');
                    modal.setAttribute('aria-hidden', 'false');
                    document.body.classList.add('modal-open');
                    if (!swiper) {
                        swiper = MyFC.initSwiper(element, scope, { slidesPerView: 1, loop: false, autoHeight: true });
                    }
                    if (swiper) {
                        swiper.slideTo(Number(this.getAttribute('data-review-index') || 0), 0);
                        swiper.update();
                    }
                });
            });
            modal.querySelectorAll('[data-main-review-close]').forEach(function(button) {
                button.addEventListener('click', function() {
                    modal.classList.remove('is-open');
                    modal.setAttribute('aria-hidden', 'true');
                    document.body.classList.remove('modal-open');
                });
            });
        })();
    })();
</script>
<?php if (!empty($show_review_fc_profile)): ?>
<style>
    #mainReviewModal.main-review-profile-test { padding: 20px; }
    #mainReviewModal.main-review-profile-test .c-modal-panel { width: min(920px, 100%); max-height: min(90vh, 860px); }
    #mainReviewModal.main-review-profile-test .c-modal-body { min-width: 0; padding: 20px clamp(14px, 3vw, 30px); }
    #mainReviewModal.main-review-profile-test .story-detail-wrap { width: 100%; max-width: 760px; margin-inline: auto; }
    #mainReviewModal.main-review-profile-test .story-detail-card { display: flex; flex-direction: column; min-width: 0; }
    #mainReviewModal.main-review-profile-test .main-review-story-content { margin-bottom: 12px; padding: 20px; border-radius: 12px; background: #fff; }
    #mainReviewModal.main-review-profile-test .c-modal-foot > button { display: block; width: 100%; max-width: none; margin: 0; box-sizing: border-box; }
    #mainReviewModal.main-review-profile-test .main-review-story-content > h3 { margin: 0 0 10px; color: #182230; font-size: clamp(22px, 3vw, 28px); font-weight: 800; line-height: 1.35; }
    #mainReviewModal.main-review-profile-test .main-review-story-content .story-detail-body { margin-bottom: 0; }
    #mainReviewModal.main-review-profile-test .main-review-fc-profile { display: flex; align-items: center; gap: 14px; width: 100%; box-sizing: border-box; margin: 0; padding: 16px; border: 0; border-radius: 12px; background: #f1f2f3; }
    .main-review-fc-profile-image { display: block; flex: 0 0 58px; width: 58px; height: 58px; border-radius: 50%; object-fit: cover; background: #e8edf3; }
    .main-review-fc-profile-image.is-empty { background: #e8edf3; }
    .main-review-fc-profile-info { display: flex; flex: 1 1 auto; flex-direction: column; min-width: 0; gap: 3px; }
    .main-review-fc-profile-label { color: #607080; font-size: 12px; font-weight: 700; }
    .main-review-fc-profile-info strong { overflow-wrap: anywhere; color: #182230; font-size: 16px; }
    .main-review-fc-profile-info > span:last-child { overflow-wrap: anywhere; color: #667085; font-size: 13px; line-height: 1.45; }
    .main-review-fc-profile-info .main-review-fc-profile-rating { color: #354256; font-size: 13px; font-weight: 700; }
    .main-review-fc-profile-actions { display: flex; flex: 0 0 auto; flex-wrap: wrap; justify-content: flex-end; gap: 8px; }
    .main-review-fc-profile-link, .main-review-fc-counsel-link { display: inline-flex; align-items: center; justify-content: center; min-height: 38px; box-sizing: border-box; padding: 8px 13px; border: 1px solid #cbd5e1; border-radius: 9px; background: #fff; color: #243247; font-size: 13px; font-weight: 700; text-decoration: none; white-space: nowrap; }
    .main-review-fc-counsel-link { border-color: #cbd1d8; background: #e9ebed; color: #344054; }
    @media (max-width: 640px) {
        .review-bleed .review-card.main-review-list-split { grid-template-rows: auto auto; min-height: 0; }
        .main-review-list-company { gap: 5px; margin: 3px 9px 8px; padding: 8px 10px; }
        .main-review-list-company .main-review-list-label { grid-column: 1 / -1; }
        .main-review-list-avatar { flex-basis: 42px; width: 42px; height: 42px; }
        .main-review-list-actions { width: 100%; margin-top: 0; }
        .main-review-list-review { margin: 8px 9px 3px; padding: 12px 12px 9px; }
        .main-review-list-review .review-card-body { -webkit-line-clamp: 3; line-clamp: 3; }
        #mainReviewModal.main-review-profile-test { align-items: center; padding: 14px; }
        #mainReviewModal.main-review-profile-test .c-modal-panel { width: 100%; max-height: 90vh; border-radius: 16px; }
        #mainReviewModal.main-review-profile-test .c-modal-body { padding: 14px; }
        #mainReviewModal.main-review-profile-test .main-review-story-content { padding: 15px; }
        #mainReviewModal.main-review-profile-test .main-review-fc-profile { align-items: flex-start; flex-wrap: wrap; gap: 10px 12px; padding: 13px; }
        .main-review-fc-profile-image { flex-basis: 48px; width: 48px; height: 48px; }
        .main-review-fc-profile-info { flex-basis: calc(100% - 62px); }
        .main-review-fc-profile-actions { flex: 1 1 100%; justify-content: flex-start; margin-left: 60px; }
    }
</style>
<?php endif; ?>
