<?php
include 'header.php';

// Get the service ID from the URL and decode it
$id = base64_decode($_GET['id']);

// SQL query to fetch the service details based on the ID
$sql = "SELECT * FROM services WHERE id = '$id'";
$results = $conn->query($sql);

// Check if the query was successful and fetch the service details
if ($results->num_rows > 0) {
    $rows = $results->fetch_assoc();
} else {
    echo "Service not found!";
    exit; // Stop further execution if no service is found
}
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
            <h2><?php echo $rows['service_name']; ?></h2>
        </div>
    </div>
</section>
<!--Page Header End-->

<!--Insurance Details Start-->
<section class="insurance-details">
    <div class="container">
        <div class="row">
            <div class="col-xl-4 col-lg-5">
                <div class="insurance-details__left">
                    <div class="insurance-details__services-box">
                        <ul class="insurance-details__services-list list-unstyled">
                            <?php
                            $current = basename($_SERVER['PHP_SELF']); // Get current page name
                            $sql = "SELECT * FROM services";
                            $result = $conn->query($sql);
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    ?>
                                    <li
                                        class="<?php echo
                                            ($current == 'services-details.php?id=' . base64_encode($row['id'])) ? 'current' : ''; ?>">
                                        <a href="services-details.php?id=<?php echo base64_encode($row['id']); ?>"><?php echo $row['service_name']; ?>
                                            <span class="icon-right-arrow1"></span></a>
                                    </li>
                                    <?php
                                }
                            }
                            ?>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-xl-8 col-lg-7">
                <div class="insurance-details__right">
                    <div class="insurance-details__img-1">
                        <img src="<?php echo $rows['service_image']; ?>" alt="">
                    </div>
                    <br>
                    <h1><?php echo $rows['service_name']; ?></h1>
                    <p class="insurance-details__text-2"><?php echo $rows['service_description']; ?></p>
                    <p class="insurance-details__text-3"><?php echo $rows['big_description']; ?></p>
                    <div class="insurance-details__opportunities">
                        <!-- Need Help Section -->
                        <div class="insurance-details__need-help">
                            <div class="insurance-details__need-help-bg"
                                style="background-image: url(assets/images/update-10-02-2023/resources/insurance-details-need-help-bg.jpg)">
                            </div>
                            <div class="insurance-details__need-help-icon">
                                <span class="insur-three-icon-call"></span>
                            </div>
                            <h2 class="insurance-details__need-help-title">
                                Talk to our <br> RTO Consultant
                            </h2>
                            <div class="insurance-details__need-help-contact">
                                <a href="tel:918237313959">+91 82373 13959</a>
                                <p>Call to Our RTO Experts</p>
                            </div>
                        </div>

                        <!-- Opportunities Section -->
                        <div class="insurance-details__opportunities-points-box">
                            <h3 class="insurance-details__opportunities-points-title">RTO Consultancy Services</h3>
                            <p class="insurance-details__opportunities-points-text">At Kriti RTO Consultant, we provide
                                a wide range of services to assist you with all your vehicle and transport needs. Our
                                services include:</p>

                            <ul class="insurance-details__opportunities-list list-unstyled">
                                <li>
                                    <div class="icon">
                                        <span class="fa fa-check"></span>
                                    </div>
                                    <div class="text">
                                        <p>Vehicle Registration Assistance</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="icon">
                                        <span class="fa fa-check"></span>
                                    </div>
                                    <div class="text">
                                        <p>Driving License Application</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="icon">
                                        <span class="fa fa-check"></span>
                                    </div>
                                    <div class="text">
                                        <p>Permit and Fitness Certificate Services</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="icon">
                                        <span class="fa fa-check"></span>
                                    </div>
                                    <div class="text">
                                        <p>RTO Compliance and Documentation Support</p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
<!--Insurance Details End-->


<?php
include 'footer.php';
?>