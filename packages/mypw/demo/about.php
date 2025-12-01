<?php defined('AUTOMAD') or die('Direct access not permitted!'); ?>
<@ snippets/header.php @>

 
<?php
 
?>
<@ set {
    bg: @{ imagesbackground | def('/packages/mypw/demo/assets/img/shape/1.jpg') }
} @>
<!-- Start Breadcrumb 
    ============================================= -->
    <div class="breadcrumb-area bg-cover text-center text-light" style="background-image: url('@{ bg }');">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <h1>@{ modalaboutus | def ('About Us') }</h1>
                    <ul class="breadcrumb">
                        <li><a href="/"><i class="fas fa-home"></i> Home</a></li>
                        <li>About</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb -->
     <!-- Start About
    ============================================= -->
    <div class="about-style-one-area default-padding">
        <div class="container">
            <div class="row align-center">
                <div class="col-lg-6">
                    <div class="thumb-style-one">
                        <@ filelist { glob: @{ imagesaboutus | def('*.jpg, *.png') }, sort: 'asc' } @>
						<@ foreach in filelist { width: 1000 } @> 
                             <img class="wow fadeInUp" src="@{ :fileResized }" alt="@{ :basename }">
							@{ :caption | markdown }
						<@ end @>

                       
                        <div class="contact-card-one wow fadeInLeft" data-wow-delay="200ms">
                            <a href="tel:@{ aboutustel | def ('+473337890') }">
                                <div class="icon">
                                    <i class="fa fa-phone"></i>
                                </div>
                                <div class="info">
                                    <span>@{ aboutusservices | def ('HOTLINE 24/7') }</span>
                                    <h4>@{ aboutustel | def ('+473337890') }</h4>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 offset-lg-1">
                    <div class="about-style-one-info">
                        <h4 class="sub-heading">@{ aboutustitre | def ('Our Story') }</h4>
                        <h2 class="title split-text">@{ aboutustitreh2 | def ('Until I discovered cooking I was never really interested in anything') }</h2>
                        <div class="content mt-50">
                            <p class="split-text"> @{ aboutusdescription | def ('The first restaurant proprietor is believed to have been one A. Boulanger, a soup vendor, who opened his business in Paris in 1765. The sign above his door advertised restoratives, or restaurants, referring to the soups and broths available within.') }
                                
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End About -->
 

<@ snippets/footer.php @>
