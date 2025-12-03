<?php defined('AUTOMAD') or die('Direct access not permitted!'); ?>
<@ snippets/header.php @>

<?php
$menuData = [];
$dataFile = AM_BASE_DIR . AM_DIR_SHARED . '/dataMenu.json';

if (is_readable($dataFile)) {
    $menuJson = @file_get_contents($dataFile);
    $decoded = json_decode(trim($menuJson), true);

    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
        $menuData = $decoded;
    }
}

$languageConfigFile = AM_BASE_DIR . AM_DIR_SHARED . '/menuLanguages.json';
$languageDefinitions = [
    ['code' => 'fr', 'label' => 'Fran' . chr(231) . 'ais'],
    ['code' => 'en', 'label' => 'English']
];

if (is_readable($languageConfigFile)) {
    $languageJson = @file_get_contents($languageConfigFile);
    $decodedLanguages = json_decode($languageJson, true);

    if (is_array($decodedLanguages)) {
        $filteredLanguages = [];

        foreach ($decodedLanguages as $entry) {
            if (isset($entry['code']) && isset($entry['label'])) {
                $filteredLanguages[] = [
                    'code' => $entry['code'],
                    'label' => $entry['label']
                ];
            }
        }

        if ($filteredLanguages) {
            $languageDefinitions = $filteredLanguages;
        }
    }
}

$languages = [];
foreach ($languageDefinitions as $definition) {
    $code = trim((string) ($definition['code'] ?? ''));
    $label = $definition['label'] ?? $code;

    if ($code === '') {
        continue;
    }

    $languages[$code] = $label;
}

if (!$languages) {
    $languages = [
        'fr' => 'Fran' . chr(231) . 'ais',
        'en' => 'English'
    ];
}

$languageCodes = array_keys($languages);
$defaultLanguage = $languageCodes[0] ?? 'fr';
$lang = $_GET['lang'] ?? $defaultLanguage;
if (!isset($languages[$lang])) {
    $lang = $defaultLanguage;
}
$translate = function ($value) use ($lang, $languageCodes) {
    if (is_array($value)) {
        if (isset($value[$lang]) && $value[$lang] !== '') {
            return $value[$lang];
        }
        foreach ($languageCodes as $code) {
            if (!empty($value[$code])) {
                return $value[$code];
            }
        }
        return '';
    }
    return $value ?? '';
};
/**
 * Normalize the input for slug generation: if an array is given, pick first non-empty value.
 */
$slugify = function ($value) use ($languageCodes) {
    if (is_array($value)) {
        foreach ($languageCodes as $code) {
            if (isset($value[$code]) && strlen($value[$code])) {
                $value = $value[$code];
                break;
            }
        }
        if (is_array($value)) {
            $value = reset($value) ?: '';
        }
    }

    $value = mb_strtolower(trim((string) $value));
    $value = preg_replace('/[^a-z0-9]+/u', '-', $value);
    $value = trim($value, '-');

    return $value ?: 'category';
};

$slugSource = function ($value) use ($slugify, $languageCodes) {
    if (is_array($value)) {
        foreach ($languageCodes as $code) {
            if (!empty($value[$code])) {
                return $slugify($value[$code]);
            }
        }
    }
    return $slugify($value ?? '');
};
?>

<@ set {
  bg: @{ imagesbackgroundMenu | def('/packages/mypw/demo/assets/img/shape/1.jpg') }
} @>
<div class="breadcrumb-area bg-cover text-center text-light" style="background-image: url('@{ bg }');">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12">
                <h1>@{ modalmenu | def ('Menu') }</h1>
                <ul class="breadcrumb">
                    <li><a href="/"><i class="fas fa-home"></i> Home</a></li>
                    <li>Menu</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- FOOD MENU -->
<div class="food-menu-area inc-isotop bg-gray default-padding">
    <div class="container">
        <div class="food-menu-area">
            <div class="row">
                    <div class="col-md-12 food-menu-content text-center">

                    <?php if (count($languages) > 1): ?>
                        <div class="language-switcher mb-3">
                            <?php foreach ($languages as $code => $label): ?>
                                <?php $activeClass = $code === $lang ? ' active' : ''; ?>
                                <a href="?lang=<?= htmlspecialchars($code, ENT_QUOTES) ?>" class="btn btn-sm btn-outline-dark<?= $activeClass ?>">
                                    <?= htmlspecialchars($label, ENT_QUOTES) ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <!-- FILTERS -->
                    <?php if ($menuData): ?>
                    <div class="mix-item-menu">
                        <button class="active" data-filter="*">All</button>
                        <?php foreach ($menuData as $cat): ?>
                            <?php
                                $categoryLabel = $translate($cat['category'] ?? 'Category');
                                $filterClass = 'cat-' . ($slugSource($cat['category'] ?? '') ?: 'category');
                            ?>
                            <button data-filter=".<?= $filterClass ?>">
                                <?= htmlspecialchars($categoryLabel, ENT_QUOTES) ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>

                    <div class="masonary">
                        <div id="portfolio-grid" class="food-menu-lists colums-3">
                            <?php if ($menuData): ?>
                                <?php foreach ($menuData as $category): ?>
                                    <?php
                                        $catClass = 'cat-' . $slugify($category['category'] ?? '');
                                        $categoryImage = $category['image'] ?? '';
                                        $items = $category['items'] ?? [];
                                    ?>

                                    <?php foreach ($items as $item): ?>
                                        <?php
                                            $itemImage = $item['image'] ?? $categoryImage;
                                            $price1 = $item['prices']['option1'] ?? '';
                                            $price2 = $item['prices']['option2'] ?? '';
                                            $title = $translate($item['title'] ?? '');
                                            $description = $translate($item['description'] ?? '');
                                            $extra = $translate($item['extra'] ?? '');
                                        ?>
                                        <div class="food-menu-style-one pf-item <?= $catClass ?>">
                                            <div class="item wow fadeInUp">
                                                <?php if ($itemImage): ?>
                                                <div class="thumb">
                                                    <img src="<?= htmlspecialchars($itemImage) ?>" alt="<?= htmlspecialchars($title, ENT_QUOTES) ?>">
                                                </div>
                                                <?php endif; ?>
                                                <div class="info">
                                                    <h4><a href="#"><?= htmlspecialchars($title, ENT_QUOTES) ?></a></h4>
                                                    <?php if ($description): ?>
                                                        <p><?= htmlspecialchars($description, ENT_QUOTES) ?></p>
                                                    <?php else: ?>
                                                        <p><?= htmlspecialchars($title, ENT_QUOTES) ?></p>
                                                    <?php endif; ?>
                                                    <?php if ($extra !== ''): ?>
                                                        <div class="food-cats"><?= htmlspecialchars($extra, ENT_QUOTES) ?></div>
                                                    <?php endif; ?>
                                                    <div class="item-price">
                                                        <div class="left">
                                                            <span>Price</span>
                                                            <h5>
                                                                <?= htmlspecialchars($price1) ?>
                                                                <?php if ($price2): ?>
                                                                    / <?= htmlspecialchars($price2) ?>
                                                                <?php endif; ?>
                                                            </h5>
                                                        </div>
                                                        <div class="right">
                                                            <a href="#"><i class="fa fa-heart"></i></a>
                                                        </div>
                                                    </div>
                                                    <div class="button">
                                                        <a href="#">Order Now</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="text-center">Menu data is not available.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

 
 

<@ snippets/footer.php @>

