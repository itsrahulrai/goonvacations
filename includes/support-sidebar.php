<!-- Sidebar Column -->
<div class="col-lg-4 order-2 order-lg-2">
    <div class="sidebar shadow-sm rounded-4 bg-white p-3 p-md-4 border">
        <!-- Header / Title -->
        <div class="sidebar-header p-3 mb-3 rounded-4 text-white d-flex align-items-center justify-content-between shadow-sm position-relative overflow-hidden" style="background: linear-gradient(135deg, #0A2F73 0%, #05193B 100%);">
            <div style="z-index: 2;">
                <span class="badge bg-success text-white px-2.5 py-1 rounded mb-1 fw-bold shadow-sm" style="font-size: 0.68rem; letter-spacing: 0.5px;">
                    <i class="fas fa-headset me-1"></i> QUICK TRIP BOOKING
                </span>
                <h5 class="mb-0 fw-bold text-white" style="font-size: 1.1rem; letter-spacing: 0.2px;">Plan Your Trip With Us</h5>
            </div>
            <div class="support-icon-badge bg-white rounded-circle p-2 text-success d-flex align-items-center justify-content-center shadow-sm" style="width: 42px; height: 42px; z-index: 2;">
                <i class="fab fa-whatsapp fs-4"></i>
            </div>
            <!-- Decorative background glow effect -->
            <div style="position: absolute; right: -20px; bottom: -20px; width: 80px; height: 80px; background: rgba(255, 255, 255, 0.08); border-radius: 50%; z-index: 1;"></div>
        </div>

        <!-- Booking Form -->
        <div class="booking-form mt-0">
            <div class="booking-form-wrap">
                <form id="whatsapp-booking-form" onsubmit="sendToWhatsApp(event)">
                    <div class="row g-2 g-md-3">
                        <div class="col-12">
                            <div class="form-group">
                                <div class="form-icon position-relative">
                                    <i class="far fa-user position-absolute top-50 start-0 translate-middle-y ms-3 text-muted" style="font-size: 0.85rem;"></i>
                                    <input type="text" class="form-control form-control-sm ps-5 py-2 rounded-3 border-light-subtle shadow-none bg-light bg-opacity-50" id="wa-name" name="name" placeholder="Full Name" required style="font-size: 0.9rem;" />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <div class="form-icon position-relative">
                                    <i class="far fa-envelope position-absolute top-50 start-0 translate-middle-y ms-3 text-muted" style="font-size: 0.85rem;"></i>
                                    <input type="email" class="form-control form-control-sm ps-5 py-2 rounded-3 border-light-subtle shadow-none bg-light bg-opacity-50" id="wa-email" name="email" placeholder="Email Address" required style="font-size: 0.9rem;" />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <div class="form-icon position-relative">
                                    <i class="far fa-phone position-absolute top-50 start-0 translate-middle-y ms-3 text-muted" style="font-size: 0.85rem;"></i>
                                    <input type="tel" class="form-control form-control-sm ps-5 py-2 rounded-3 border-light-subtle shadow-none bg-light bg-opacity-50" id="wa-phone" name="phone" placeholder="Phone Number" required style="font-size: 0.9rem;" />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <div class="form-icon position-relative">
                                    <i class="far fa-comment-alt position-absolute top-0 start-0 mt-2 ms-3 text-muted" style="font-size: 0.85rem;"></i>
                                    <textarea class="form-control form-control-sm ps-5 py-2 rounded-3 border-light-subtle shadow-none bg-light bg-opacity-50" id="wa-message" name="message" rows="2" placeholder="Your requirements or questions..." style="font-size: 0.9rem; resize: none;"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="theme-btn w-100 text-center py-2 px-3 shadow-sm d-flex align-items-center justify-content-center" style="border: none; cursor: pointer; background: linear-gradient(135deg, #25d366 0%, #128c7e 100%); color: #fff; font-weight: 600; border-radius: 8px; font-size: 0.925rem; transition: all 0.3s ease;">
                                <i class="fab fa-whatsapp me-2 fs-5"></i>Book on WhatsApp
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Trust Badges -->
        <div class="sidebar-trust-card mt-4">
            <div class="trust-header">
                <div class="trust-item">
                    <div class="trust-icon">
                        <i class="far fa-shield-check"></i>
                    </div>
                    <div class="trust-content">
                        <h6>Verified Documentation</h6>
                        <p>Accurate filing to minimize rejection rates.</p>
                    </div>
                </div>
                <div class="trust-item">
                    <div class="trust-icon">
                        <i class="far fa-receipt"></i>
                    </div>
                    <div class="trust-content">
                        <h6>Transparent Process</h6>
                        <p>Clear guidance with no hidden consultancy fees.</p>
                    </div>
                </div>
            </div>
            <div class="trust-footer-note">
                <p><i class="far fa-circle-info"></i> *Visa approval is solely at the discretion of the respective embassy or consulate.</p>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for WhatsApp form submission -->
<script>
    function sendToWhatsApp(event) {
        event.preventDefault();

        let name = document.getElementById('wa-name').value;
        let email = document.getElementById('wa-email').value;
        let phone = document.getElementById('wa-phone').value;
        let message = document.getElementById('wa-message').value;

       let text = "* New Visa Inquiry - Go On Vacations*%0A" +
           "----------------------------------------%0A" +
           "  *Name:* " + encodeURIComponent(name) + "%0A" +
           "  *Email:* " + encodeURIComponent(email) + "%0A" +
           "  *Phone:* " + encodeURIComponent(phone) + "%0A" +
           "  *Message:* " + encodeURIComponent(message);

        let whatsappUrl = "https://wa.me/7050690034?text=" + text;
        window.open(whatsappUrl, '_blank');
    }
</script>