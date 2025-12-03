<?php defined('AUTOMAD') or die('Direct access not permitted!'); ?>
<?php
use Automad\System\Mail;

$feedback = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = (object) [
        'to' => '@{ modalEmail | def (\'support@validtheme.com\') }',
        'success' => '@{ mailSuccess | def (\'Thank you! Your message has been sent.\') }',
        'error' => '@{ mailError | def (\'Please fill in all required fields!\') }'
    ];
    $feedback = Mail::send($data, $Automad);
}
?>
<@ snippets/header.php @>
<@ set {
    bg: @{ imagesbackground | def('/packages/mypw/demo/assets/img/shape/1.jpg') }
} @>
<!-- Start Breadcrumb 
    ============================================= -->
    <div class="breadcrumb-area bg-cover text-center text-light" style="background-image: url('@{ bg }');">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <h1>@{ titrecontact | def ('Contact Us') }</h1>
                    <ul class="breadcrumb">
                        <li><a href="/"><i class="fas fa-home"></i> Home</a></li>
                        <li>Contact</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb -->
 

       <!-- Start Map 
    ============================================= -->
    <div class="maps-area overflow-hidden">
        <div class="google-maps">
            <iframe 
            src="@{ mapUrl | def('https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d48388.929990966964!2d-74.00332!3d40.711233!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c24fa5d33f083b%3A0xc80b8f06e177fe62!2sNew%20York%2C%20NY!5e0!3m2!1sen!2sus!4v1653598669477!5m2!1sen!2sus') }" 
            style="border:0;" 
            allowfullscreen="" 
            loading="lazy">
        </iframe> 
        </div>
        <div class="contact-style-one-items">
            <div class="container">
                <div class="contact-style-one-box">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="contact-style-one-info">
                                <h2>@{ contacttitre1 | def ('Find Food Lounge') }</h2>
                                <p>
                                    @{ contactdescription | def ('Plan upon yet way get cold spot its week. Almost do am or limits hearts. Resolve parties but why she shewing.') } 
                                </p>
                                <ul>
                                    <li class="wow fadeInUp">
                                        <div class="icon">
                                            <i class="fas fa-phone-alt"></i>
                                        </div>
                                        <div class="content">
                                            <h5 class="title">Hotline</h5>
                                            <a href="">@{ modalContact | def ('+44-20-7328-4499') }</a>
                                        </div>
                                    </li>
                                    <li class="wow fadeInUp" data-wow-delay="100ms">
                                        <div class="icon">
                                            <i class="fas fa-map-marker-alt"></i>
                                        </div>
                                        <div class="info">
                                            <h5 class="title">Our Location</h5>
                                            <p>
                                               @{ modalAddress | def ('California, TX 70240') }
                                            </p>
                                        </div>
                                    </li>
                                    <li class="wow fadeInUp" data-wow-delay="200ms">
                                        <div class="icon">
                                            <i class="fas fa-envelope-open-text"></i>
                                        </div>
                                        <div class="info">
                                            <h5 class="title">Official Email</h5>
                                            <a href="mailto:@{ modalEmail | def ('support@validtheme.com') }">@{ modalEmail | def ('support@validtheme.com') }</a>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Map -->

    <!-- Start Contact Us 
    ============================================= -->
    <div class="contact-style-one-area default-padding overflow-hidden">

        <div class="container">
            <div class="row align-center">
                <div class="col-lg-12">
                    <div class="contact-form-style-one">
                        <div class="heading text-center">
                            <h5 class="sub-title"> @{ contacttitresection2titre | def ('Keep in Touch') }</h5>
                            <h2 class="heading">@{ contacttitresection2titre2 | def ('Send us a Massage') }</h2>
                        </div>
                        <form action="" method="POST" class="contact-form contact-form">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <input class="form-control" id="name" name="name" placeholder="Name" type="text">
                                        <span class="alert-error"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <input class="form-control" id="email" name="from" placeholder="Email*" type="email" required>
                                        <span class="alert-error"></span>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <input class="form-control" id="subject" name="subject" placeholder="Subject" type="text" required>
                                        <span class="alert-error"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <input class="form-control" id="phone" name="phone" placeholder="Phone" type="text">
                                        <span class="alert-error"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group comments">
                                        <textarea class="form-control" id="message" name="message" placeholder="Your Message *" required></textarea>
                                    </div>
                                </div>
                            </div>
                            <input type="text" name="human" value="" style="display:none !important;" autocomplete="off" tabindex="-1">
                            <div class="row">
                                <div class="col-lg-12">
                                    <button type="submit" name="submit" id="submit">
                                        <i class="fa fa-paper-plane"></i> Get in Touch
                                    </button>
                                </div>
                            </div>
                            <!-- Alert Message -->
                            <div class="col-lg-12 alert-notification">
                                <?php if ($feedback): ?>
                                    <div id="message" class="alert-msg">
                                        <?= htmlspecialchars($feedback, ENT_QUOTES) ?>
                                    </div>
                                <?php else: ?>
                                    <div id="message" class="alert-msg"></div>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- End Contact -->
 

<?php

// $data = $Automad->Context->get() ;
// echo "<hr><pre>".print_r($data , JSON_PRETTY_PRINT)."</pre><hr>";


?>
 

<@ snippets/footer.php @>
