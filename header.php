<?php
include 'config.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kirti Auto Consultant</title>
    <!-- favicons Icons -->
    <link rel="icon" href="assets/images/favi.jpg" type="image/x-icon">
    <meta name="description" content="Kirti Auto Consultant">

    <!-- fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&amp;display=swap"
        rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <link rel="stylesheet" href="assets/vendors/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/vendors/animate/animate.min.css">
    <link rel="stylesheet" href="assets/vendors/animate/custom-animate.css">
    <link rel="stylesheet" href="assets/vendors/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="assets/vendors/jarallax/jarallax.css">
    <link rel="stylesheet" href="assets/vendors/jquery-magnific-popup/jquery.magnific-popup.css">
    <link rel="stylesheet" href="assets/vendors/nouislider/nouislider.min.css">
    <link rel="stylesheet" href="assets/vendors/nouislider/nouislider.pips.css">
    <link rel="stylesheet" href="assets/vendors/odometer/odometer.min.css">
    <link rel="stylesheet" href="assets/vendors/swiper/swiper.min.css">
    <link rel="stylesheet" href="assets/vendors/insur-icons/style.css">
    <link rel="stylesheet" href="assets/vendors/insur-two-icon/style.css">
    <link rel="stylesheet" href="assets/vendors/insur-four-icon/style.css">
    <link rel="stylesheet" href="assets/vendors/tiny-slider/tiny-slider.min.css">
    <link rel="stylesheet" href="assets/vendors/reey-font/stylesheet.css">
    <link rel="stylesheet" href="assets/vendors/owl-carousel/owl.carousel.min.css">
    <link rel="stylesheet" href="assets/vendors/owl-carousel/owl.theme.default.min.css">
    <link rel="stylesheet" href="assets/vendors/bxslider/jquery.bxslider.css">
    <link rel="stylesheet" href="assets/vendors/bootstrap-select/css/bootstrap-select.min.css">
    <link rel="stylesheet" href="assets/vendors/vegas/vegas.min.css">
    <link rel="stylesheet" href="assets/vendors/jquery-ui/jquery-ui.css">
    <link rel="stylesheet" href="assets/vendors/timepicker/timePicker.css">
    <link rel="stylesheet" href="assets/vendors/ion.rangeSlider/css/ion.rangeSlider.min.css">

    <!-- template styles -->
    <link rel="stylesheet" id="langLtr" href="assets/css/insur.css">
    <link rel="stylesheet" href="assets/css/color-7.css">
</head>

<body class="custom-cursor ">

    <div class="custom-cursor__cursor"></div>
    <div class="custom-cursor__cursor-two"></div>




    <div class="preloader">
        <div class="preloader__image"></div>
    </div>
    <!-- /.preloader -->


    <div class="page-wrapper">
        <header class="main-header-nine">
            <div class="main-header-nine__shape"
                style="background-image: url(assets/images/update-15-2-2024/shapes/header-shape-1.png);"></div>
            <div class="main-header-nine__top">
                <div class="container">
                    <div class="main-header-nine__inner">
                        <ul class="list-unstyled main-header-nine__info">
                            <li>
                                <span class="main-header-nine__info__icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </span>
                                Kapil Towers, A Wing, 2nd Floor, Office
                                No.201.Nr. RTO, Pune - 411001
                            </li>
                            <li>
                                <span class="main-header-nine__info__icon">
                                    <i class="fas fa-envelope"></i>
                                </span>
                                <a href="mailto:info@kirtiautoconsultant.in">info@kirtiautoconsultant.in</a>
                            </li>
                        </ul>
                        <div class="main-header-nine__social">
                            <a href="https://www.facebook.com/"><i class="fab fa-facebook-f"></i></a>
                            <a href="https://twitter.com/"><i class="fab fa-twitter"></i></a>
                            <a href="https://www.pinterest.com/"><i class="fab fa-pinterest-p"></i></a>
                            <a href="https://www.youtube.com/"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <nav class="main-menu main-menu-nine">
                <div class="main-menu-nine__shape"
                    style="background-image: url(assets/images/update-15-2-2024/shapes/header-shape-2.png);"></div>
                <div class="main-menu-nine__wrapper">
                    <div class="main-menu-nine__logo">
                        <a href="index.php">
                            <img src="assets/images/logo-l.png" width="150" alt="Awesome Image">
                        </a>
                    </div>
                    <div class="main-menu-nine__left">
                        <div class="main-menu-nine__main-menu-box">
                            <a href="#" class="mobile-nav__toggler"><i class="fa fa-bars"></i></a>
                            <ul class="main-menu__list">
                                <?php $current = basename($_SERVER['PHP_SELF']); ?>

                                <li class="<?php echo ($current == 'index.php') ? 'current' : ''; ?>">
                                    <a href="index.php">Home</a>
                                </li>
                                <li class="<?php echo ($current == 'about.php') ? 'current' : ''; ?>">
                                    <a href="about.php">About</a>
                                </li>
                                <li class="<?php echo ($current == 'services.php' ) ? 'current' : ''; ?>">
                                    <a href="services.php">Services</a>
                                </li>
                                <li class="<?php echo ($current == 'faq.php') ? 'current' : ''; ?>">
                                    <a href="faq.php">FAQs</a>
                                </li>
                                <li class="<?php echo ($current == 'contact.php') ? 'current' : ''; ?>">
                                    <a href="contact.php">Contact</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="main-menu-nine__right">
                        <a href="#" class="main-menu-nine__search search-toggler"><i
                                class="icon-magnifying-glass"></i></a>
                        <div class="main-menu-nine__call">
                            <div class="main-menu-nine__call__icon"><i class="fas fa-phone-alt"></i></div>
                            <div class="main-menu-nine__call__title">Emergency call</div>
                            <a class="main-menu-nine__call__text" href="tel:918237313959">+91 82373 13959</a>
                        </div>
                        <a href="contact.php" class="thm-btn thm-btn--eight">Get a Quote</a>
                    </div>
                </div>
            </nav>
        </header>

        <div class="stricky-header stricked-menu main-menu main-menu-nine">
            <div class="sticky-header__content"></div><!-- /.sticky-header__content -->
        </div><!-- /.stricky-header -->