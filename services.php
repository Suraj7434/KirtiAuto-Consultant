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
                <li>Services</li>
            </ul>
            <h2>Services</h2>
        </div>
    </div>
</section>
<!--Page Header End-->

<!--Insurance Page One Start-->
<section class="insurance-page-one">
    <div class="services-one__container">
        <div class="row">
            <?php
            $sql = "SELECT * FROM services";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    ?>
                    <!--Services One Single Start-->
                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="100ms">
                        <div class="services-one__single">
                            <div class="service-one__img">
                                <img src="<?php echo $row['service_image']; ?>" alt=""style="height: 180px;">
                            </div>
                            <div class="service-one__content">
                                <div class="services-one__icon">
                                    <span class="icon-drive"></span>
                                </div>
                                <h2 class="service-one__title"><a
                                        href="services-details.php?id=<?php echo base64_encode($row['id']); ?>"><?php echo $row['service_name']; ?></a>
                                </h2>
                                <p class="service-one__text"><?php echo $row['service_description']; ?></p>
                            </div>
                        </div>
                    </div>
                    <!--Services One Single End-->
                    <?php
                }
            }
            ?>
        </div>
    </div>
</section>
<!--Insurance Page One End-->

<?php
include 'footer.php';
?>