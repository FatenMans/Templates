<?php defined('AUTOMAD') or die('Direct access not permitted!'); ?>
<@ snippets/header.php @>

    <@ set { @{ listSlider | json } @{ menuList | json } } @>
        <?php
        $slideData = $Automad->Context->get()->get('listSlider');
        $slides = array();

        if ($slideData) {
            $decodedSlides = json_decode(trim($slideData), true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($decodedSlides)) {
                $slides = $decodedSlides;
            }
        }

        $menuData = [];
        $dataFile = AM_BASE_DIR . AM_DIR_SHARED . '/dataMenu.json';

        if (is_readable($dataFile)) {
            $menuJson = @file_get_contents($dataFile);
            $decoded = json_decode(trim($menuJson), true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $menuData = $decoded;
            }
        }
        ?>


        <!-- Start Banner Area 
    ============================================= -->
        <div class="banner-area banner-style-four navigation-circle overflow-hidden bg-theme text-light bg-cover"
            style="background-image: url(/packages/mypw/demo/assets/img/shape/1.jpg);">
            <?php if (!empty($slides)): ?>

                <!-- Slider main container -->
                <div class="banner-fade">

                    <div class="swiper-wrapper">

                        <?php foreach ($slides as $slide): ?>

                            <div class="swiper-slide">
                                <div class="container">
                                    <div class="content">

                                        <div class="shape">
                                            <img src="<?= $slide["imageShape1"] ?>" alt="Image Not Found">
                                            <img src="<?= $slide["imageShape2"] ?>" alt="Image Not Found">
                                        </div>

                                        <div class="row align-center">

                                            <div class="col-lg-6">

                                                <h4><?= $slide["titleSmall"] ?> <strong><?= $slide["price"] ?></strong></h4>

                                                <h2><?= $slide["title"] ?></h2>

                                                <p><?= $slide["description"] ?></p>

                                                <div class="button mt-40">
                                                    <a class="btn btn-theme btn-md animation"
                                                        href="<?= $slide["buttonUrl"] ?>">
                                                        <?= $slide["buttonText"] ?>
                                                    </a>
                                                </div>

                                            </div>

                                            <div class="col-lg-6">
                                                <div class="thumb">
                                                    <img src="<?= $slide["imageMain"] ?>" alt="Image Not Found">
                                                </div>
                                            </div>

                                        </div>

                                    </div>
                                </div>
                            </div>

                        <?php endforeach; ?>

                    </div>

                    <!-- Navigation -->
                    <div class="swiper-nav-left">
                        <div class="swiper-button-prev"></div>
                        <div class="swiper-button-next"></div>
                    </div>

                </div>

            <?php endif; ?>


        </div>
        <!-- End Banner -->
        <div class="menu-style-five-area default-padding bg-cover"
            style="background-image: url(/packages/mypw/demo/assets/img/shape/3.jpg);">
            <div class="container">
                <div class="row">
                    <div class="col-xl-5 col-lg-6">
                        <div class="thumb-style-two">
                            <div class="fun-fact-style-two mb-40">
                                <div class="icon">
                                    <@ filelist { glob: @{ images1homesection2 | def('*.jpg, *.png') }, sort: 'asc' } @>
                                        <@ foreach in filelist { width: 1000 } @>
                                            <img src="@{ :fileResized }" alt="@{ :basename }">
                                            @{ :caption | markdown }
                                            <@ end @>
                                </div>
                                <div class="fun-fact">
                                    <div class="counter">
                                        <div class="timer" data-to="@{ homecountitema | def ('500') }"
                                            data-speed="2000">@{ homecountitema | def ('500') }</div>
                                        <div class="operator">+</div>
                                    </div>
                                    <span class="medium">@{ homesection2titre | def ('Menu and Dishes') }</span>
                                </div>
                            </div>
                            <@ filelist { glob: @{ images2homesection2 | def('*.jpg, *.png') }, sort: 'asc' } @>
                                <@ foreach in filelist { width: 1000 } @>
                                    <img class="wow fadeInLeft" src="@{ :fileResized }" alt="@{ :basename }">
                                    @{ :caption | markdown }
                                    <@ end @>

                        </div>
                    </div>
                    <div class="col-xl-6 offset-xl-1 col-lg-6">
                        <h4 class="sub-heading">@{ homesection3titre | def ('Food Items') }</h4>
                        <h2 class="title split-text">@{ homesection4titre | def ('Starters & Main Dishes') }</h2>
                        <div class="food-menu-style-five-items mt-65 wow fadeInUp">

                            <!-- Tabs -->
                            <ul class="nav nav-tabs food-menu-five-navs">
                                <?php foreach ($menuData as $index => $cat): ?>
                                    <li class="nav-item">
                                        <button class="nav-link <?= $index === 0 ? 'active' : '' ?>" data-bs-toggle="tab"
                                            data-bs-target="#tab_<?= $index ?>">
                                            <?= $cat["category"] ?>
                                        </button>
                                    </li>
                                <?php endforeach; ?>
                            </ul>

                            <!-- Content -->
                            <div class="tab-content">
                                <?php foreach ($menuData as $index => $cat): ?>

                                    <div class="tab-pane fade <?= $index === 0 ? 'show active' : '' ?>"
                                        id="tab_<?= $index ?>">

                                        <ul class="meal-items style-two">
                                            <?php foreach ($cat["items"] as $item): ?>
                                                <?php
                                                    $description = $item["description"] ?? '';
                                                    $extra = $item["extra"] ?? '';
                                                    $price1 = $item["prices"]["option1"] ?? '';
                                                    $price2 = $item["prices"]["option2"] ?? '';
                                                ?>
                                                <li>
                                                    <div class="content">

                                                        <div class="top">
                                                            <div class="title">
                                                                <h4><?= $item["title"] ?></h4>
                                                            </div>
                                                            <div class="price">
                                                                <?php if ($price1): ?>
                                                                    <span><?= $price1 ?></span>
                                                                <?php endif; ?>
                                                                <?php if ($price2): ?>
                                                                    <span><?= $price2 ?></span>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>

                                                        <div class="bottom">
                                                            <div class="left">
                                                                <?php if ($description): ?>
                                                                    <p><?= $description ?></p>
                                                                <?php endif; ?>
                                                            </div>
                                                            <div class="right">
                                                                <?php if ($extra): ?>
                                                                    <p><?= $extra ?></p>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>

                                    </div>

                                <?php endforeach; ?>
                            </div>


                        </div>
                    </div>
                </div>
            </div>
        </div>

        <@ snippets/footer.php @>
