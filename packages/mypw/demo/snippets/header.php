<!DOCTYPE html>
<html lang="fr">

<head>
    <!-- ========== Meta Tags ==========-->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1"> 
    <?php if (substr(AM_VERSION, 0, 1) == '1') { ?>
		<@ set {
			metaTitle: "@{ sitename } / @{ title | def ('404') }"
		} @>
		<title>@{ metaTitle | stripTags }</title>
		<@ Automad/MetaTags {
			description: @{ textTeaser | stripTags },
			ogTitle: @{ metaTitle | stripTags },
			ogDescription: @{ textTeaser | stripTags },
			ogImage: @{ ogImage },
			twitterCard: 'summary_large_image'
		} @>
	<?php } ?>
    <!-- ========== Page Title ========== -->
    <title>@{ sitename }</title> 
     <!-- ========== Favicon Icon ========== -->
    

    <!-- ========== Start Stylesheet ========== -->
    <link href="/packages/mypw/demo/assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="/packages/mypw/demo/assets/css/font-awesome.min.css" rel="stylesheet">
    <link href="/packages/mypw/demo/assets/css/flaticon-set.css" rel="stylesheet">
    <link href="/packages/mypw/demo/assets/css/magnific-popup.css" rel="stylesheet">
    <link href="/packages/mypw/demo/assets/css/swiper-bundle.min.css" rel="stylesheet">
    <link href="/packages/mypw/demo/assets/css/animate.min.css" rel="stylesheet">
    <link href="/packages/mypw/demo/assets/css/bootstrap-datepicker3.css" rel="stylesheet">
    <link href="/packages/mypw/demo/assets/css/validnavs.css" rel="stylesheet">
    <link href="/packages/mypw/demo/assets/css/helper.css" rel="stylesheet">
    <link href="/packages/mypw/demo/assets/css/unit-test.css" rel="stylesheet">
    <link href="/packages/mypw/demo/assets/css/shop.css" rel="stylesheet">
    <link href="/packages/mypw/demo/assets/css/style.css" rel="stylesheet">
    <link href="/packages/mypw/demo/assets/style.css" rel="stylesheet">
    <!-- ========== End Stylesheet ========== -->

      

</head>

<body> 
 
 <div class="radio-btn-light">
        <div class="radio-inner-light"></div>
    </div>

    <!-- Start Preloader 
    ============================================= -->
    <div id="preloader">
        <div id="restan-preloader" class="restan-preloader">
            <div class="animation-preloader">
                <div class="spinner"></div>
            </div>
            <div class="loader">
                <div class="row">
                    <div class="col-3 loader-section section-left">
                        <div class="bg"></div>
                    </div>
                    <div class="col-3 loader-section section-left">
                        <div class="bg"></div>
                    </div>
                    <div class="col-3 loader-section section-right">
                        <div class="bg"></div>
                    </div>
                    <div class="col-3 loader-section section-right">
                        <div class="bg"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Preloader -->

    <!-- Header 
    ============================================= -->
    <header>
        <!-- Start Navigation -->
        <nav class="navbar mobile-sidenav navbar-box navbar-default validnavs navbar-sticky">

            <!-- Start Top Search -->
            <div class="top-search">
                <div class="container-xl">
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-search"></i></span>
                        <input type="text" class="form-control" placeholder="Search">
                        <span class="input-group-addon close-search"><i class="fa fa-times"></i></span>
                    </div>
                </div>
            </div>
            <!-- End Top Search -->


            <div class="container nav-box d-flex justify-content-between align-items-center">            

                <!-- Start Header Navigation -->
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navbar-menu">
                        <i class="fa fa-bars"></i>
                    </button>
                    <a class="navbar-brand" href="/">
                        <@ with @{ logo | def ('/shared/logo*.*') } @>
                            <img 
                            src="<@ with @{ :file } { height: @{ logoHeight | def (35) } } @>@{ :fileResized }<@ end @>" 
                            srcset="<@ with @{ :file } { height: @{ logoHeight | def (35) | *2 } } @>@{ :fileResized } 2x<@ end @>"
                            alt="@{ :basename }"
                            >
                        <@ else @>
                            @{ brand | def (@{ sitename })}
                        <@ end @>
                    </a>
                </div>
                <!-- End Header Navigation -->

                <!-- Collect the nav links, forms, and other content for toggling -->
                <div class="collapse navbar-collapse" id="navbar-menu">

                    <@ with @{ logo | def ('/shared/logo*.*') } @>
                        <img 
                        src="<@ with @{ :file } { height: @{ logoHeight | def (35) } } @>@{ :fileResized }<@ end @>" 
                        srcset="<@ with @{ :file } { height: @{ logoHeight | def (35) | *2 } } @>@{ :fileResized } 2x<@ end @>"
                        alt="@{ :basename }"
                        >
                    <@ else @>
                        @{ brand | def (@{ sitename })}
                    <@ end @>
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navbar-menu">
                        <i class="fa fa-times"></i>
                    </button>
                    
                    <ul class="nav navbar-nav navbar-right">

                        <@ pagelist {
                            type: 'all',
                            context: '/',
                            excludeHidden: false
                        } @>

                        <@ foreach in pagelist @>
                            <li class="dropdown @{ ?children }">
                                <a href="@{ url }" class=" @{ :isCurrent }">
                                    @{ title }
                                </a>

                                <@ if @{ children } @>
                                    <ul class="dropdown-menu">
                                        <@ with children @>
                                            <@ foreach in pagelist @>
                                                <li><a href="@{ url }">@{ title }</a></li>
                                            <@ end @>
                                        <@ end @>
                                    </ul>
                                <@ end @>
                            </li>
                        <@ end @>

                    </ul>

                    <!-- <ul class="nav navbar-nav navbar-right" data-in="fadeInDown" data-out="fadeOutUp">
                        <li class="dropdown">
                            <a href="#" class="dropdown-toggle active" data-toggle="dropdown" >Home</a>
                            <ul class="dropdown-menu">
                                <li><a href="index.html">Home Version One</a></li>
                                <li><a href="index-2.html">Home Version Two</a></li>
                                <li><a href="index-3.html">Home Version Three</a></li>
                                <li><a href="index-4.html">Home Version Four</a></li>
                                <li><a href="index-5.html">Home Version Five</a></li>
                                <li><a href="index-6.html">Home Version Six</a></li>
                                <li class="dropdown">
                                    <a href="#" class="dropdown-toggle dark" data-toggle="dropdown" >Dark Version</a>
                                    <ul class="dropdown-menu">
                                        <li><a href="index-dark.html">Home Version One</a></li>
                                        <li><a href="index-dark-2.html">Home Version Two</a></li>
                                        <li><a href="index-dark-3.html">Home Version Three</a></li>
                                        <li><a href="index-dark-4.html">Home Version Four</a></li>
                                        <li><a href="index-dark-5.html">Home Version Five</a></li>
                                        <li><a href="index-dark-6.html">Home Version Six</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                        <li class="dropdown">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown" >Pages</a>
                            <ul class="dropdown-menu">
                                <li><a href="about-us.html">About Us</a></li>
                                <li class="dropdown">
                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" >Our Chef</a>
                                    <ul class="dropdown-menu">
                                        <li><a href="chef.html">Chef Style One</a></li>
                                        <li><a href="chef-details.html">Chef Details</a></li>
                                    </ul>
                                </li>
                                <li><a href="reservation.html">Reservation</a></li>
                                <li><a href="contact.html">Contact Us</a></li>
                                <li><a href="404.html">Error Page</a></li>
                            </ul>
                        </li>
                        <li class="dropdown">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown" >Menu</a>
                            <ul class="dropdown-menu">
                                <li><a href="food-menu.html">Menu Style One</a></li>
                                <li><a href="food-menu-2.html">Menu Style Two</a></li>
                                <li><a href="food-menu-3.html">Menu Style Three</a></li>
                            </ul>
                        </li>
                        <li class="dropdown">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown" >Blog</a>
                            <ul class="dropdown-menu">
                                <li><a href="blog-standard.html">Blog Standard</a></li>
                                <li><a href="blog-with-sidebar.html">Blog With Sidebar</a></li>
                                <li><a href="blog-2-colum.html">Blog Grid Two Colum</a></li>
                                <li><a href="blog-3-colum.html">Blog Grid Three Colum</a></li>
                                <li><a href="blog-single.html">Blog Single</a></li>
                                <li><a href="blog-single-with-sidebar.html">Blog Single With Sidebar</a></li>
                            </ul>
                        </li>
                        <li class="dropdown">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown" >Shop</a>
                            <ul class="dropdown-menu">
                                <li><a href="shop.html">Shop</a></li>
                                <li><a href="shop-single.html">Shop Single</a></li>
                                <li><a href="shop-single-thumb-only.html">Shop Single Two</a></li>
                                <li><a href="cart.html">Cart</a></li>
                                <li><a href="checkout.html">Checkout</a></li>
                                <li><a href="login.html">Login</a></li>
                                <li><a href="register.html">Register</a></li>
                            </ul>
                        </li>
                    </ul> -->
                </div><!-- /.navbar-collapse -->

                <div class="attr-right">
                    <!-- Start Atribute Navigation -->
                    <div class="attr-nav attr-box">
                        <ul>
                            <!-- <li class="dropdown">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown" >
                                    <i class="far fa-shopping-cart"></i>
                                    <span class="badge">3</span>
                                </a>
                                <ul class="dropdown-menu cart-list">
                                    <li>
                                        <div class="thumb">
                                            <a href="#" class="photo">
                                                <img src="/packages/mypw/demo/assets/img/shop/1.png" alt="Thumb">
                                            </a>
                                            <a href="#" class="remove-product">
                                                <i class="fas fa-times"></i>
                                            </a>
                                        </div>
                                        <div class="info">
                                            <h6><a href="#">Delica omtantur </a></h6>
                                            <p>2x - <span class="price">$99.99</span></p>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="thumb">
                                            <a href="#" class="photo">
                                                <img src="/packages/mypw/demo/assets/img/shop/2.png" alt="Thumb">
                                            </a>
                                            <a href="#" class="remove-product">
                                                <i class="fas fa-times"></i>
                                            </a>
                                        </div>
                                        <div class="info">
                                            <h6><a href="#">Omnes ocurreret</a></h6>
                                            <p>1x - <span class="price">$33.33</span></p>
                                        </div>
                                    </li>
                                    <li class="total">
                                        <span class="pull-right"><strong>Total</strong>: $0.00</span>
                                        <a href="#" class="btn btn-default btn-cart">Cart</a>
                                        <a href="#" class="btn btn-default btn-cart">Checkout</a>
                                    </li>
                                </ul>
                            </li> -->
                            <li class="side-menu">
                                <a href="#">
                                    <span class="bar-1"></span>
                                    <span class="bar-2"></span>
                                    <span class="bar-3"></span>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <!-- End Atribute Navigation -->
                </div>

                <!-- Start Side Menu -->
                <div class="side">
                    <a href="#" class="close-side"><i class="fas fa-times"></i></a>
                    <div class="widget">
                        <div class="logo">
                             <@ with @{ logo | def ('/shared/logo*.*') } @>
                               <img 
                                    src="<@ with @{ :file } { height: @{ logoHeight | def (35) } } @>@{ :fileResized }<@ end @>" 
                                    srcset="<@ with @{ :file } { height: @{ logoHeight | def (35) | *2 } } @>@{ :fileResized } 2x<@ end @>"
                                    alt="@{ :basename }"
                                    >
                                <@ else @>
                                    @{ brand | def (@{ sitename })}
                                <@ end @>
                            
                        </div>
                        <p> @{ modalDescription | def ('Arrivé, la boussole se prépare comme prévu. Un aspect particulier raisonnable me fait compatir. La taille rend maintenant facile de manger à la main ainsi. Il répugnait à partir ailleurs, accablé de découragement. Le cœur, vaste, semble pouvoir se consacrer à quelques aveugles.') }
                            
                        </p>
                    </div>
                    <div class="widget address">
                        <div>
                            <ul>
                                <li>
                                    <div class="content">
                                        <p>Address</p> 
                                        <strong>@{ modalAddress | def ('California, TX 70240') }</strong>
                                    </div>
                                </li>
                                <li>
                                    <div class="content">
                                        <p>Email</p> 
                                        <strong>@{ modalEmail | def ('support@validtheme.com') }</strong>
                                    </div>
                                </li>
                                <li>
                                    <div class="content">
                                        <p>Contact</p> 
                                        <strong>@{ modalContact | def ('+44-20-7328-4499') }</strong>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="widget newsletter">
                    
                    </div>
                    <div class="widget social">
                        <ul class="link">
                            <li><a href="@{ socialFacebook }"><i class="fab fa-facebook-f"></i></a></li>
                            <li><a href="@{ socialTwitter }"><i class="fab fa-twitter"></i></a></li>
                            <li><a href="@{ socialLinkedIn }"><i class="fab fa-linkedin-in"></i></a></li>
                            <li><a href="@{ socialBehance }"><i class="fab fa-behance"></i></a></li>
                        </ul>
                    </div>

                </div>
                <!-- End Side Menu -->

            </div>   
            <!-- Overlay screen for menu -->
            <div class="overlay-screen"></div>
            <!-- End Overlay screen for menu -->

        </nav>
        <!-- End Navigation -->
    </header>
    <!-- End Header -->
