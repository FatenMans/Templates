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

$slugify = function ($value) {
    $value = mb_strtolower(trim($value));
    $value = preg_replace('/[^a-z0-9]+/u', '-', $value);
    $value = trim($value, '-');

    return $value ?: 'category';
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

                    <!-- FILTERS -->
                    <?php if ($menuData): ?>
                    <div class="mix-item-menu">
                        <button class="active" data-filter="*">All</button>
                        <?php foreach ($menuData as $cat): ?>
                            <?php $filterClass = 'cat-' . $slugify($cat['category'] ?? ''); ?>
                            <button data-filter=".<?= $filterClass ?>">
                                <?= htmlspecialchars($cat['category'] ?? 'Category') ?>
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
                                            $description = $item['description'] ?? '';
                                        ?>
                                        <div class="food-menu-style-one pf-item <?= $catClass ?>">
                                            <div class="item wow fadeInUp">
                                                <?php if ($itemImage): ?>
                                                <div class="thumb">
                                                    <img src="<?= htmlspecialchars($itemImage) ?>" alt="<?= htmlspecialchars($item['title'] ?? '') ?>">
                                                </div>
                                                <?php endif; ?>
                                                <div class="info">
                                                    <h4><a href="#"><?= htmlspecialchars($item['title'] ?? '') ?></a></h4>
                                                    <?php if ($description): ?>
                                                        <p><?= htmlspecialchars($description) ?></p>
                                                    <?php else: ?>
                                                        <p><?= htmlspecialchars($item['title'] ?? '') ?></p>
                                                    <?php endif; ?>
                                                    <?php if (!empty($item['extra'])): ?>
                                                        <div class="food-cats"><?= htmlspecialchars($item['extra']) ?></div>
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
