<!--Site Footer Four Start-->
<footer class="site-footer-five site-footer-five--home-nine">
    <div class="site-footer-five__shape-one"
        style="background-image: url(assets/images/update-15-2-2024/shapes/footer-shape-1.png);"></div>
    <div class="site-footer-five__shape-two"
        style="background-image: url(assets/images/update-15-2-2024/shapes/footer-shape-2.png);"></div>
    <div class="site-footer-five__top">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="00ms">
                    <div class="site-footer-five__column site-footer-five__about">
                        <h3 class="site-footer-five__title">About</h3>
                        <p class="site-footer-five__about__text">
                            Kirti Auto Consultant is your one-stop solution for all vehicle-related services...
                        </p>
                        <form class="site-footer-five__about__form">
                            <input type="email" placeholder="Email Address" name="email">
                            <button type="submit"><i class="insur-four-icon-right-arrow"></i></button>
                        </form>
                        <div class="site-footer-five__about__social">
                            <a href="https://facebook.com/">
                                <i class="fab fa-facebook-f" aria-hidden="true"></i>
                                <span class="sr-only">Facebook</span>
                            </a>
                            <a href="https://twitter.com/">
                                <i class="fab fa-twitter" aria-hidden="true"></i>
                                <span class="sr-only">Twitter</span>
                            </a>
                            <a href="https://pinterest.com/">
                                <i class="fab fa-pinterest-p" aria-hidden="true"></i>
                                <span class="sr-only">Pinterest</span>
                            </a>
                            <a href="https://instagram.com/">
                                <i class="fab fa-instagram" aria-hidden="true"></i>
                                <span class="sr-only">Instagram</span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 col-md-6 wow fadeInUp" data-wow-delay="100ms">
                    <div class="site-footer-five__column site-footer-five__contact">
                        <a href="index.php" class="site-footer-five__contact__logo"><img
                                src="assets/images/logo-l.png" width="159"
                                alt="insur"></a>
                        <ul class="site-footer-five__contact__list list-unstyled">
                            <li>
                                <div class="site-footer-five__contact__icon">
                                    <i class="fas fa-globe"></i>
                                </div>
                                <div class="site-footer-five__contact__content">
                                    <p class="site-footer-five__contact__text"><a
                                            href="mailto:info@kirtiautoconsultant.in">info@kirtiautoconsultant.in</a>
                                    </p>
                                    <p class="site-footer-five__contact__text"><a
                                            href="www.kirtiautoconsultant.in">www.kirtiautoconsultant.in</a></p>
                                </div>
                            </li>
                            <li>
                                <div class="site-footer-five__contact__icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div class="site-footer-five__contact__content">
                                    <p class="site-footer-five__contact__text">Kapil Towers, A Wing, 2nd <br> Floor,
                                        Office
                                        No.201.Nr. <br>RTO, Pune - 411001</p>
                                </div>
                            </li>
                        </ul>
                        <div class="site-footer-five__contact__call">
                            <div class="site-footer-five__contact__call__icon"><i class="fas fa-phone-alt"></i></div>
                            <div class="site-footer-five__contact__call__title">Emergency call</div>
                            <a class="site-footer-five__contact__call__text" href="tel:918237313959">+91 82373 13959</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 wow fadeInUp" data-wow-delay="200ms">
                    <div class="site-footer-five__column site-footer-five__links clearfix">
                        <h3 class="site-footer-five__title">Explore</h3>
                        <ul class="site-footer-five__links__list list-unstyled clearfix">
                            <li>
                                <a href="about.php">About Us</a>
                            </li>
                            <li>
                                <a href="services.php">Our Services</a>
                            </li>
                            <li>
                                <a href="faq.php">Our Faqs</a>
                            </li>
                            <li>
                                <a href="contact.php">Contact Us</a>
                            </li>
                            <li>
                                <a href="contact.php">Get in Touch</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 wow fadeInUp" data-wow-delay="200ms">
                    <div class="site-footer-five__column site-footer-five__links clearfix">
                        <h3 class="site-footer-five__title">Services</h3>
                        <ul class="site-footer-five__links__list list-unstyled clearfix">
                            <?php 

                            $sql = "SELECT id,service_name FROM services ORDER BY RAND() LIMIT 5";
                            $result = $conn->query($sql);

                            if ($result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                                    echo '<li><a href="services-details.php?id=' . base64_encode($row['id']) . '">' . $row['service_name'] . '</a></li>';
                                }
                            } else {
                                echo "No services found";
                            }
                            ?>
                            
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="site-footer-five__bottom">
        <div class="container">
            <p class="site-footer-five__bottom__text">Desgin & Developed by <a
                    href="https://www.radhakrishnawebsolution.in/">RadhaKrishna Web Solution</a></p>
        </div>
    </div>
</footer>
<!--Site Footer Four End-->

</div><!-- /.page-wrapper -->

<div class="mobile-nav__wrapper">
    <div class="mobile-nav__overlay mobile-nav__toggler"></div>
    <!-- /.mobile-nav__overlay -->
    <div class="mobile-nav__content">
        <span class="mobile-nav__close mobile-nav__toggler"><i class="fa fa-times"></i></span>

        <div class="logo-box">
            <a href="index.php" aria-label="logo image"><img src="assets/images/logo-l.png" width="143" alt=""></a>
        </div>
        <!-- /.logo-box -->
        <div class="mobile-nav__container"></div>
        <!-- /.mobile-nav__container -->

        <ul class="mobile-nav__contact list-unstyled">
            <li>
                <i class="fa fa-envelope"></i>
                <a href="mailto:info@kirtiautoconsultant.in">
                    info@kirtiautoconsultant.in</a>
            </li>
            <li>
                <i class="fa fa-phone-alt"></i>
                <a href="tel:918237313959">+91 82373 13959</a>
            </li>
        </ul><!-- /.mobile-nav__contact -->
        <div class="mobile-nav__top">
            <div class="mobile-nav__social">
                <a href="#" class="fab fa-twitter"></a>
                <a href="#" class="fab fa-facebook-square"></a>
                <a href="#" class="fab fa-pinterest-p"></a>
                <a href="#" class="fab fa-instagram"></a>
            </div><!-- /.mobile-nav__social -->
        </div><!-- /.mobile-nav__top -->



    </div>
    <!-- /.mobile-nav__content -->
</div>
<!-- /.mobile-nav__wrapper -->

<div class="search-popup">
    <div class="search-popup__overlay search-toggler"></div>
    <!-- /.search-popup__overlay -->
    <div class="search-popup__content">
        <form action="#">
            <label for="search" class="sr-only">search here</label><!-- /.sr-only -->
            <input type="text" id="search" placeholder="Search Here...">
            <button type="submit" aria-label="search submit" class="thm-btn thm-btn--eight">
                <i class="icon-magnifying-glass"></i>
            </button>
        </form>
    </div>
    <!-- /.search-popup__content -->
</div>
<!-- /.search-popup -->


<a href="#" data-target="html" class="scroll-to-target scroll-to-top"><i class="fa fa-angle-up"></i></a>


<script src="assets/vendors/jquery/jquery-3.6.0.min.js"></script>
<script src="assets/vendors/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendors/jarallax/jarallax.min.js"></script>
<script src="assets/vendors/jquery-ajaxchimp/jquery.ajaxchimp.min.js"></script>
<script src="assets/vendors/jquery-appear/jquery.appear.min.js"></script>
<script src="assets/vendors/jquery-circle-progress/jquery.circle-progress.min.js"></script>
<script src="assets/vendors/jquery-magnific-popup/jquery.magnific-popup.min.js"></script>
<script src="assets/vendors/jquery-validate/jquery.validate.min.js"></script>
<script src="assets/vendors/nouislider/nouislider.min.js"></script>
<script src="assets/vendors/odometer/odometer.min.js"></script>
<script src="assets/vendors/swiper/swiper.min.js"></script>
<script src="assets/vendors/tiny-slider/tiny-slider.min.js"></script>
<script src="assets/vendors/wnumb/wNumb.min.js"></script>
<script src="assets/vendors/wow/wow.js"></script>
<script src="assets/vendors/isotope/isotope.js"></script>
<script src="assets/vendors/countdown/countdown.min.js"></script>
<script src="assets/vendors/owl-carousel/owl.carousel.min.js"></script>
<script src="assets/vendors/bxslider/jquery.bxslider.min.js"></script>
<script src="assets/vendors/bootstrap-select/js/bootstrap-select.min.js"></script>
<script src="assets/vendors/vegas/vegas.min.js"></script>
<script src="assets/vendors/jquery-ui/jquery-ui.js"></script>
<script src="assets/vendors/timepicker/timePicker.js"></script>
<script src="assets/vendors/circleType/jquery.circleType.js"></script>
<script src="assets/vendors/circleType/jquery.lettering.min.js"></script>
<script src="assets/vendors/ion.rangeSlider/js/ion.rangeSlider.min.js"></script>



<!-- template js -->
<script src="assets/js/insur.js"></script>
</body>

</html>