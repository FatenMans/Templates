<?php defined('AUTOMAD') or die('Direct access not permitted!'); ?>
<@ snippets/header.php @>

 
<?php
 
?>
<@ set {
    bg: @{ imagesbackground | def('/packages/mypw/demo/assets/img/shape/1.jpg') }
} @>

<@ set {
    imageabouts: @{ imagesaboutus | def('/packages/mypw/demo/assets/img/shape/1.jpg') }
} @>
<!-- Start Breadcrumb 
    ============================================= -->
    <div class="breadcrumb-area bg-cover text-center text-light" style="background-image: url('@{ bg }');">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <h1>@{ modalaboutus | def ('À propos') }</h1>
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
                             <img class="wow fadeInUp" src="@{ imageabouts }" alt="@{ :basename }">
							 
                       
                        <div class="contact-card-one wow fadeInLeft" data-wow-delay="200ms">
                            <a href="tel:@{ aboutustel | def ('+473337890') }">
                                <div class="icon">
                                    <i class="fa fa-phone"></i>
                                </div>
                                <div class="info">
                                    <span>@{ aboutusservices | def ('Assistance 24h/24, 7j/7') }</span>
                                    <h4>@{ aboutustel | def ('+473337890') }</h4>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 offset-lg-1">
                    <div class="about-style-one-info">
                        <h4 class="sub-heading">@{ aboutustitre | def ('Notre histoire') }</h4>
                        <h2 class="title split-text">@{ aboutustitreh2 | def ('Jusqu’à ce que je découvre la cuisine, rien ne m’avait vraiment intéressé.') }</h2>
                        <div class="content mt-50">
                            <p class="split-text"> @{ aboutusdescription | def ('On pense que le premier propriétaire de restaurant fut un certain A. Boulanger, un vendeur de soupe, qui ouvrit son établissement à Paris en 1765. L’enseigne au-dessus de sa porte annonçait des “restauratifs”, ou “restaurants”, faisant référence aux soupes et bouillons proposés à l’intérieur.') }
                                
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End About -->
 

<@ snippets/footer.php @>
