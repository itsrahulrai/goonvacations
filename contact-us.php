<?php
$title = 'Contact Us | Go On Vacations';
$description = 'Get in touch with Go On Vacations for holiday packages, tour bookings, visa services, and travel assistance. Call, email, or WhatsApp us today.';
$keywords = 'Contact Go On Vacations, Travel Agency Contact, Book Holiday Package, Travel Assistance India';

ob_start();
?>

<!-- breadcrumb -->
<div class="site-breadcrumb" style="background: url(assets/img/breadcrumb/01.png)">
    <div class="container">
        <h3 class="breadcrumb-title">Contact Us</h3>
        <ul class="breadcrumb-menu">
            <li><a href="index.php">Home</a></li>
            <li class="active">Contact Us</li>
        </ul>
    </div>
</div>
<!-- breadcrumb end -->

<!-- contact area -->
<div class="contact-area py-120">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="contact-content">
                    <div class="site-heading mb-3">
                        <span class="site-title-tagline"><i class="far fa-backpack"></i>Contact Us</span>
                        <h3 class="site-title">Travel With Confidence</h3>
                        <p class="about-text">
                            Explore the world's hidden gems with seasoned experts who turn every journey into an unforgettable adventure.
                        </p>
                    </div>

                    <div class="contact-info">
                        <div class="icon">
                            <img src="assets/img/icon/address.svg" alt="" />
                        </div>
                        <div class="content">
                            <h4>Office Address</h4>
                            <p>H-120 , LG 05 A DR business park , Sector 63 , Noida -201301</p>
                        </div>
                    </div>
                    <div class="contact-info">
                        <div class="icon">
                            <img src="assets/img/icon/call.svg" alt="" />
                        </div>
                        <div class="content">
                            <h4>Call Us</h4>
                            <p><a href="tel:01204907904">– 01204907904</a></p>
                            <p><a href="tel:+919289985380">+91-9289985380</a></p>
                        </div>
                    </div>
                    <div class="contact-info">
                        <div class="icon">
                            <img src="assets/img/icon/email.svg" alt="" />
                        </div>
                        <div class="content">
                            <h4>Email Us</h4>
                            <p><a href="mailto:sales@goonvacations.in">sales@goonvacations.in</a></p>
                        </div>
                    </div>

                </div>
            </div>
            <div class="col-lg-7">
                <div class="contact-form">
                    <div class="contact-form-header">
                        <h3>Get In Touch</h3>
                        <p>
                            Your dream escape is just a message away. Let's make it happen!
                        </p>
                    </div>
                    <div class="form-message"></div>
                    <form method="post" action="/touria/assets/php/contact.php" id="contact-form">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="form-icon">
                                        <i class="far fa-user-tie"></i>
                                        <input type="text" class="form-control" name="name" id="contact-name" placeholder="Your Name" required />
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="form-icon">
                                        <i class="far fa-envelope"></i>
                                        <input type="email" class="form-control" name="email" id="contact-email" placeholder="Your Email" required />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="form-icon">
                                <i class="far fa-pen"></i>
                                <input type="text" class="form-control" name="subject" id="contact-subject" placeholder="Your Subject" required />
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="form-icon">
                                <i class="far fa-comment-lines"></i>
                                <textarea name="message" id="contact-message" cols="30" rows="5" class="form-control" placeholder="Write Your Message" required></textarea>
                            </div>
                        </div>
                        <button type="submit" class="theme-btn">Send Message <i class="far fa-paper-plane"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- end contact area -->

<!-- map -->
<div class="contact-map">
    <div class="container-fluid px-0">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3502.0655186418735!2d77.37611757457266!3d28.627798384297325!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390cef616e6eb7cb%3A0xdf2b21503cafea1a!2sGO%20ON%20VACATIONS!5e0!3m2!1sen!2sin!4v1785171558030!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
    </div>
</div>
<!-- map end -->

<!-- WhatsApp Redirect Script -->
<script>
document.getElementById('contact-form').addEventListener('submit', function(e) {

    var name = document.getElementById('contact-name').value;
    var email = document.getElementById('contact-email').value;
    var subject = document.getElementById('contact-subject').value;
    var message = document.getElementById('contact-message').value;

    var whatsappNumber = '7050690034'; 

    var whatsappText = "*New Contact Inquiry - Go On Vacations*%0a" +
                       "*Name:* " + encodeURIComponent(name) + "%0a" +
                       "*Email:* " + encodeURIComponent(email) + "%0a" +
                       "*Subject:* " + encodeURIComponent(subject) + "%0a" +
                       "*Message:* " + encodeURIComponent(message);

    // Open WhatsApp in a new tab/window
    window.open('https://wa.me/' + whatsappNumber + '?text=' + whatsappText, '_blank');
});
</script>

<?php
$content = ob_get_clean();
include_once 'layout/master.php';
?>