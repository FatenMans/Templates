  <!-- Start Footer 
    ============================================= -->
    <footer class="bg-dark footer-style-one text-light">
        <div class="container">
            <div class="row">
                <!-- Singel Item -->
                <div class="col-lg-3 col-md-6 footer-item mt-50">
                    <div class="f-item about">
                         <@ with @{ logo | def ('/shared/logo*.*') } @>
                               <img 
                                    src="<@ with @{ :file } { height: @{ logoHeight | def (35) } } @>@{ :fileResized }<@ end @>" 
                                    srcset="<@ with @{ :file } { height: @{ logoHeight | def (35) | *2 } } @>@{ :fileResized } 2x<@ end @>"
                                    alt="@{ :basename }"
                                    >
                                <@ else @>
                                    @{ brand | def (@{ sitename })}
                                <@ end @> 
                        <p>
                            @{ footerdescrption | def ('Découvrez des délices culinaires, des recettes et de l’inspiration dans notre havre gourmand.') }
                            
                        </p>
                        <ul class="opening-list">
                            <li>@{ footeroptiontitre1 | def ('Lun  -  Ven ') }
                                <span class="text-end">@{ footerdate1 | def ('8:00 AM  -  6:00 PM') }</span>
                            </li>
                            <li>@{ footeroptiontitre2 | def ('Samedi') }
                                 <span class="text-end">@{ footerdate2 | def ('9:00 AM  -  5:00 PM') }</span>
                            </li>
                        </ul>                  
                    </div>
                </div>
                <!-- End Singel Item -->

                <!-- Singel Item -->
                <div class="col-lg-2 col-md-6 mt-50 footer-item pl-50 pl-md-15 pl-xs-15">
                    <div class="f-item link">
                        <h4 class="widget-title">Explorez</h4>
                        <@ pagelist {
                            type: 'all',
                            context: '/',
                            excludeHidden: false
                        } @>
                        <ul>
                            <@ foreach in pagelist @>
                                <li>
                                    <a href="@{ url }">@{ title }</a>
                                </li>
                            <@ end @>
                        </ul>
                    </div>
                </div>
                <!-- End Singel Item -->

                <!-- Singel Item -->
                <div class="col-lg-3 col-md-6 footer-item  mt-50">
                    <div class="f-item contact">
                        <h4 class="widget-title">Infos de contact</h4>
                        <ul class="contact-widget">
                            <li>
                                <div class="icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div class="content">
                                   @{ modalAddress | def ('California, TX 70240') }
                                </div>
                            </li>
                            <li>
                                <div class="icon">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div class="content">
                                    <a href="tel:@{ modalContact | def ('+44-20-7328-4499') }">@{ modalContact | def ('+44-20-7328-4499') }</a> <br> <a href="tel:@{ modalContact | def ('+44-20-7328-4499') }">@{ modalContact | def ('+44-20-7328-4499') }</a>
                                </div>
                            </li>
                            <li>
                                <div class="icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div class="content">
                                    <a href="mailto:@{ modalEmail | def ('support@validtheme.com') }">@{ modalEmail | def ('support@validtheme.com') }</a>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
                <!-- End Singel Item -->

                <!-- Singel Item -->
                <div class="col-lg-4 col-md-6 footer-item mt-50">
                    <div class="f-item newsletter">
                         
                        <div class="footer-socila-items mt-30">
                            <h4>Réseaux sociaux: </h4>
                            <ul class="footer-social">
                                
                                <li><a href="@{ socialFacebook }"><i class="fab fa-facebook-f"></i></a></li>
                                <li><a href="@{ socialTwitter }"><i class="fab fa-twitter"></i></a></li>
                                <li><a href="@{ socialLinkedIn }"><i class="fab fa-linkedin-in"></i></a></li> 
                                 
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- End Singel Item -->


            </div>

            <!-- Footer Bottom -->
            <div class="footer-bottom">
                <div class="row align-center">
                    <div class="col-lg-6">
                        <p>
                            &copy; @{ :now | dateFormat('Y') } <strong>@{ sitename }</strong>
                        </p>
                    </div>
                </div>
            </div>
            <!-- End Footer Bottom -->
        </div>
    </footer>
    <!-- End Footer -->
     
    
    <!-- jQuery Frameworks
    ============================================= -->
    <script src="/packages/mypw/demo/assets/js/jquery-3.6.0.min.js"></script>
    <script src="/packages/mypw/demo/assets/js/bootstrap.bundle.min.js"></script>
    <script src="/packages/mypw/demo/assets/js/jquery.appear.js"></script>
    <script src="/packages/mypw/demo/assets/js/swiper-bundle.min.js"></script>
    <script src="/packages/mypw/demo/assets/js/progress-bar.min.js"></script>
    <script src="/packages/mypw/demo/assets/js/wow.min.js"></script>
    <script src="/packages/mypw/demo/assets/js/isotope.pkgd.min.js"></script>
    <script src="/packages/mypw/demo/assets/js/imagesloaded.pkgd.min.js"></script>
    <script src="/packages/mypw/demo/assets/js/magnific-popup.min.js"></script>
    <script src="/packages/mypw/demo/assets/js/count-to.js"></script>
    <script src="/packages/mypw/demo/assets/js/jquery.nice-select.min.js"></script>
    <script src="/packages/mypw/demo/assets/js/YTPlayer.min.js"></script>
    <script src="/packages/mypw/demo/assets/js/loopcounter.js"></script>
    <script src="/packages/mypw/demo/assets/js/validnavs.js"></script>
    <script src="/packages/mypw/demo/assets/js/bootstrap-datepicker.js"></script>
    <script src="/packages/mypw/demo/assets/js/gsap.js"></script>
    <script src="/packages/mypw/demo/assets/js/ScrollTrigger.min.js"></script>
    <script src="/packages/mypw/demo/assets/js/SplitText.min.js"></script>
    <script src="/packages/mypw/demo/assets/js/main.js"></script>
    
    </body>
</html>
