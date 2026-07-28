<?php
$title = 'Go On Vacations | Best Holiday Packages & Tour Operators';
$description = 'Explore custom holiday packages, domestic and international tours, adventure trips, and seamless travel booking experiences with Go On Vacations.';
$keywords = 'Go On Vacations, Travel Agency India, Holiday Packages, Tour Operators, Domestic Tours, International Tours, Honeymoon Packages';

ob_start();
?>
<!-- breadcrumb -->
<div class="site-breadcrumb" style="background: url(assets/img/breadcrumb/01.png)">
    <div class="container">
        <h3 class="breadcrumb-title">Hotel Booking</h3>
        <ul class="breadcrumb-menu">
            <li><a href="index.php">Home</a></li>
            <li class="active">Hotel Booking</li>
        </ul>
    </div>
</div>
<!-- breadcrumb end -->

<!-- activity-single -->
<div class="activity-single py-120">
    <div class="container">
        <div class="activity-single-wrap">
            <div class="row g-4 g-lg-5">
                <div class="col-xl-12 col-lg-12">
                    <div class="activity-details">
                       <div class="activity-details-img mb-30">
    <img src="assets/img/visa/hotel.png" alt="thumb" class="activity-img" />
</div>
                        <div class="activity-details">
                            <h3 class="mb-20">Hotel Booking</h3>
                            <h4 class="mb-20">A Unit of Govindama Enterprises: Your Trusted Hotel Booking Service</h4>
                            <p class="mb-20">
                                Planning a vacation should be exciting and stress-free. Go On Vacations – A Unit of Govindama Enterprises ensures that your travel experience is seamless by offering a top-notch hotel booking service tailored to your needs. Whether you are traveling for business or leisure, our platform provides an extensive selection of hotels, resorts, and accommodations to suit every budget and preference.
                            </p>
                            
                            <div class="mt-4">
                                <h3 class="mb-3">Why Book with Go On Vacations?</h3>
                                <p class="mb-3">
                                    At Go On Vacations – A Unit of Govindama Enterprises, we ensure a hassle-free travel experience with:
                                </p>
                                <ul class="activity-single-list mb-4">
                                    <li><i class="far fa-check-double"></i>Customized Itineraries</li>
                                    <li><i class="far fa-check-double"></i>Comfortable Transport & Transfers</li>
                                    <li><i class="far fa-check-double"></i>Best-in-class Accommodation</li>
                                    <li><i class="far fa-check-double"></i>Guided Sightseeing Tours</li>
                                    <li><i class="far fa-check-double"></i>24/7 Travel Assistance</li>
                                </ul>
                            </div>

                            <div class="mt-4">
                                <h3 class="mb-3">Book with Confidence</h3>
                                <p>
                                    At Go On Vacations, we are committed to making travel enjoyable and convenient. Our vast network of hotel partners ensures that you always have access to top-rated accommodations, whether you are looking for a luxurious getaway or a budget-friendly stay.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- activity-single end -->


<?php
$content = ob_get_clean();
include_once 'layout/master.php';
?>