<?php defined('AUTOMAD') or die('Direct access not permitted!'); ?>
<?php
use Automad\System\Mail;

$feedback = '';
$response = [
    'success' => false,
    'message' => ''
];
$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
$configPath = AM_BASE_DIR . '/config/config.php';
$config = [];

if (is_readable($configPath)) {
    $config = json_decode(include($configPath), true) ?? [];
}

// The handler below works for both classic POSTs and AJAX calls:
//  * `Mail::send()` reads your transport settings from config/config.php
//    (MAIL_METHOD, MAIL_FROM_ADDRESS/NAME, MAIL_SMTP_HOST/PORT/USERNAME/PASSWORD/SECURE).
//    You can change those values to `smtp` and fill in the SMTP credentials there.
//  * If you ever want a more dynamic source than config.php, load a JSON/config block
//    before calling `Mail::send()` and override the same keys (`method`, `smtp.host`, …)
//    on the fly so that this endpoint always uses the latest configuration.
//  * When an AJAX request hits this endpoint (fetch sets X-Requested-With), we return
//    JSON (`success`/`message`). The inline JS consumes that response and displays feedback.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $replyAddress = $config['MAIL_FROM_ADDRESS'] ?? 'support@validtheme.com';
    $data = (object) [
        'to' => $replyAddress,
        'from' => $replyAddress,
        'success' => 'Merci ! Votre message a été envoyé. ',
        'error' => ' Veuillez remplir tous les champs obligatoires! '
    ];

    $feedback = Mail::send($data, $Automad);
    $response['message'] = $feedback ?: $data->error;
    $response['success'] = $feedback === $data->success;

    if ($isAjax) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($response);
        exit;
    }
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
                    <h1>@{ titrecontact | def ('Contactez-nous') }</h1>
                    <ul class="breadcrumb">
                        <li><a href="/"><i class="fas fa-home"></i> Accueil</a></li>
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
                                <h2>@{ contacttitre1 | def ('Trouver un espace de restauration') }</h2>
                                <p>
                                    @{ contactdescription | def ('Prévoir, et pourtant la manière d’obtenir un endroit froid cette semaine demeure. Je fais presque ou dépasse les limites du cœur. Elle règle les affaires, mais pourquoi montre-t-elle ainsi ?') } 
                                </p>
                                <ul>
                                    <li class="wow fadeInUp">
                                        <div class="icon">
                                            <i class="fas fa-phone-alt"></i>
                                        </div>
                                        <div class="content">
                                            <h5 class="title">Assistance</h5>
                                            <a href="">@{ modalContact | def ('+44-20-7328-4499') }</a>
                                        </div>
                                    </li>
                                    <li class="wow fadeInUp" data-wow-delay="100ms">
                                        <div class="icon">
                                            <i class="fas fa-map-marker-alt"></i>
                                        </div>
                                        <div class="info">
                                            <h5 class="title">Notre emplacement</h5>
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
                                            <h5 class="title">Email officiel</h5>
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
                            <h5 class="sub-title"> @{ contacttitresection2titre | def ('Restez en contact') }</h5>
                            <h2 class="heading">@{ contacttitresection2titre2 | def ('Envoyez-nous un message') }</h2>
                        </div>
                        <form action="" method="POST" class="contact-form contact-form">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <input class="form-control" id="name" name="name" placeholder="Nom" type="text">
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
                                        <input class="form-control" id="subject" name="subject" placeholder="Sujet" type="text" required>
                                        <span class="alert-error"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <input class="form-control" id="phone" name="phone" placeholder="Téléphone" type="text">
                                        <span class="alert-error"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group comments">
                                        <textarea class="form-control" id="message" name="message" placeholder="Votre message *" required></textarea>
                                    </div>
                                </div>
                            </div>
                            <input type="text" name="human" value="" style="display:none !important;" autocomplete="off" tabindex="-1">
                            <div class="row">
                                <div class="col-lg-12">
                                    <button type="submit" name="submit" id="submit">
                                        <i class="fa fa-paper-plane"></i> Contactez-nous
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
<script>
    (function () {
        var form = document.querySelector('.contact-form');
        var statusEl = document.querySelector('.alert-msg');
        var submitBtn = document.getElementById('submit');
        var defaultBtnContent = submitBtn ? submitBtn.innerHTML : '';

        if (!form || !statusEl) {
            return;
        }

        var clearStatus = function () {
            statusEl.textContent = '';
            statusEl.classList.remove('success', 'error');
        };

        var setStatus = function (message, success) {
            statusEl.textContent = message;
            statusEl.classList.toggle('success', !!success);
            statusEl.classList.toggle('error', !success);
        };

        form.addEventListener('submit', function (event) {
            event.preventDefault();

            var formData = new FormData(form);
            formData.set('ajax', '1');

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Sending...';
            }

            clearStatus();

            fetch(form.getAttribute('action') || window.location.href, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
            .then(function (response) {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(function (data) {
                setStatus(data.message || 'No response.', !!data.success);
            })
            .catch(function () {
                setStatus('Unable to send message right now. Please try again later.', false);
            })
            .finally(function () {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = defaultBtnContent;
                }
            });
        });
    })();
</script>

<style>
    .alert-msg.success {
        color: #008000;
    }

    .alert-msg.error {
        color: #c00;
    }
</style>

 

<?php

// $data = $Automad->Context->get() ;
// echo "<hr><pre>".print_r($data , JSON_PRETTY_PRINT)."</pre><hr>";


?>
 

<@ snippets/footer.php @>
