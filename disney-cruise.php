<?php
$title = 'Go On Vacations | Best Holiday Packages & Tour Operators';
$description = 'Explore custom holiday packages, domestic and international tours, adventure trips, and seamless travel booking experiences with Go On Vacations.';
$keywords = 'Go On Vacations, Travel Agency India, Holiday Packages, Tour Operators, Domestic Tours, International Tours, Honeymoon Packages';

ob_start();
?>

<!-- breadcrumb -->
<div class="site-breadcrumb" style="background: url(assets/img/breadcrumb/01.png)">
    <div class="container">
        <h3 class="breadcrumb-title">Disney Cruise</h3>
        <ul class="breadcrumb-menu">
            <li><a href="index.php">Home</a></li>
            <li class="active">Disney Cruise</li>
        </ul>
    </div>
</div>
<!-- breadcrumb end -->


<?php
$content = ob_get_clean();
include_once 'layout/master.php';
?>