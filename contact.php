<?php
include 'header.php';
?>
<!--Page Header Start-->
<section class="page-header">
    <div class="page-header-bg" style="background-image: url(assets/images/banner/banner-2.jpg);">
    </div>
    <div class="page-header-shape-1"><img src="assets/images/shapes/page-header-shape-1.png" alt=""></div>
    <div class="container">
        <div class="page-header__inner">
            <ul class="thm-breadcrumb list-unstyled">
                <li><a href="index.php">Home</a></li>
                <li><span>/</span></li>
                <li>Contact</li>
            </ul>
            <h2>Contact</h2>
        </div>
    </div>
</section>
<!--Page Header End-->

<!--Contact Page Start-->
<section class="contact-page">
    <div class="container">
        <div class="row">
            <div class="col-xl-4 col-lg-5">
                <div class="contact-page__left">
                    <div class="section-title text-left">
                        <div class="section-sub-title-box">
                            <p class="section-sub-title">Contact us</p>
                            <div class="section-title-shape-1">
                                <img src="assets/images/shapes/section-title-shape-1.png" alt="">
                            </div>
                            <div class="section-title-shape-2">
                                <img src="assets/images/shapes/section-title-shape-2.png" alt="">
                            </div>
                        </div>
                        <h2 class="section-title__title">Feel free to get in touch with experts</h2>
                    </div>
                    <div class="contact-page__call-email">
                        <div class="contact-page__call-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="contact-page__call-email-content">
                            <h4>
                                <a href="tel:918237313959" class="contact-page__call-number">+91 82373 13959</a>
                                <a href="tel:917757905955" class="contact-page__call-number">+91 77579 05955</a>
                                <a href="mailto:info@kirtiautoconsultant.in"
                                    class="contact-page__email">info@kirtiautoconsultant.in</a>
                            </h4>
                        </div>
                    </div>
                    <p class="contact-page__location-text">Kapil Towers, A Wing, 2nd Floor, Office<br>
                        No.201.Nr. RTO, Pune - 411001</p>
                </div>
            </div>
            <div class="col-xl-8 col-lg-7">
                <div class="contact-page__right">
                    <div class="contact-page__form">
                        <form id="contactForm" method="POST" class="comment-one__form contact-form-validated"
                            novalidate="novalidate">
                            <div class="row">
                                <div class="col-xl-6">
                                    <div class="comment-form__input-box">
                                        <input type="text" placeholder="Your name" name="name" required>
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="comment-form__input-box">
                                        <input type="email" placeholder="Email address" name="email" required>
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="comment-form__input-box">
                                        <input type="text" placeholder="Phone number" name="phone" required>
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="comment-form__input-box">
                                        <input type="text" placeholder="Subject" name="subject" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="comment-form__input-box text-message-box">
                                        <textarea name="message" placeholder="Write a message" required></textarea>
                                    </div>
                                    <div class="comment-form__btn-box">
                                        <button type="submit" class="thm-btn comment-form__btn">Send a Message</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div id="responseMessage"></div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--Contact Page End-->

<!--CTA One Start-->
<section class="cta-one cta-three">
    <div class="container">
        <div class="cta-one__content">
            <div class="cta-one__inner">
                <div class="cta-one__left">
                    <h3 class="cta-one__title">We are always ready to help you</h3>
                </div>
                <div class="cta-one__right">
                    <div class="cta-one__call">
                        <div class="cta-one__call-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="cta-one__call-number">
                            <a href="tel:918237313959">+91 82373 13959</a>
                            <p>Call to Our Experts</p>
                        </div>
                    </div>
                    <div class="cta-one__btn-box">
                        <a href="contact.php" class="thm-btn cta-one__btn">Get a Quote</a>
                    </div>
                </div>
                <div class="cta-one__img">
                    <img src="assets/images/resources/cta-one-img.png" alt="">
                </div>
            </div>
        </div>
    </div>
</section>
<!--CTA One End-->

<!--Google Map Start-->
<section class="google-map-two">
    <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3782.966779972731!2d73.85993597552752!3d18.53040328256506!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2c08a8008d5ff%3A0x767632b5dd65f05c!2sKapil%20Towers%20&#39;C&#39;%20Wing!5e0!3m2!1sen!2sin!4v1734938022669!5m2!1sen!2sin"
        class="google-map__two" allowfullscreen></iframe>

</section>
<!--Google Map End-->


<script>
    $(document).ready(function() {
    // Handle form submission with AJAX
    $('#contactForm').submit(function(e) {
        e.preventDefault(); // Prevent the default form submission

        // Serialize the form data
        var formData = $(this).serialize();

        // Perform the AJAX request
        $.ajax({
            url: 'contact_form.php', // PHP script to handle form submission
            type: 'POST',
            data: formData,
            success: function(response) {
                // Show a success message
                $('#responseMessage').html('<div class="alert alert-success">' + response + '</div>');

                // Optionally, clear the form after submission
                $('#contactForm')[0].reset();
            },
            error: function() {
                // Show an error message
                $('#responseMessage').html('<div class="alert alert-danger">There was an error submitting your message. Please try again later.</div>');
            }
        });
    });
});

</script>
<?php
include 'footer.php';
?>