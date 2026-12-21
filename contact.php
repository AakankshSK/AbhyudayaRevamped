<?php
$currentPage = 'contact.php';
$pageTitle = 'Contact Us | Abhyudaya CMS';
$pageDescription = 'Contact Abhyudaya CMS in Bengaluru for consulting, management and turnkey project enquiries.';
$pageKey = 'contact';
$isServicePage = false;
require __DIR__ . '/header.php';
?>
    <main class="inner-page">
        <section class="inner-banner contact-banner" aria-labelledby="contact-title">
            <img src="assets/images/contact-banner-premium.webp" alt="Illustrative modern corporate reception and meeting space" width="1254" height="625" fetchpriority="high" />
            <div class="container-xl inner-banner-copy contact-banner-copy"><h1 id="contact-title">Contact Us</h1><p>Let's discuss your business goals and project requirements.</p></div>
        </section>
        <section class="contact-cards-section" aria-label="Contact information">
            <div class="container-xl contact-cards">
                <article class="contact-info-card">
                    <span class="premium-icon"><i class="bi bi-telephone" aria-hidden="true"></i></span>
                    <div><h2>Phone</h2><a href="#enquiry">+91 82962 39898</a></div>
                </article>
                <article class="contact-info-card">
                    <span class="premium-icon"><i class="bi bi-envelope" aria-hidden="true"></i></span>
                    <div><h2>Email</h2><a href="mailto:abhyudayacms@gmail.com">abhyudayacms@gmail.com</a></div>
                </article>
                <article class="contact-info-card">
                    <span class="premium-icon"><i class="bi bi-geo-alt" aria-hidden="true"></i></span>
                    <div><h2>Location</h2><a href="#location">Bengaluru, Karnataka, India</a></div>
                </article>
            </div>
        </section>
        <section class="page-section contact-form-section" id="enquiry">
            <div class="container-xl">
                <div class="contact-panel">
                    <div class="contact-consultant-photo">
                        <img src="assets/images/contact-consultant.webp" alt="Illustrative welcoming business consultant in a modern office" width="887" height="887" loading="lazy" />
                    </div>
                    <div class="contact-form-box">
                        <h2>Send Us an Enquiry</h2>
                        <p>Share your requirements and contact details.</p>
                        <form id="contactForm" action="send-enquiry.php" method="post">
                            <div style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden" aria-hidden="true"><label for="website">Website</label><input type="text" id="website" name="website" tabindex="-1" autocomplete="off" /></div>
                            <div class="enquiry-fields">
                                <div class="field"><label for="fullName">Full Name <span aria-hidden="true">*</span></label><div class="input-with-icon"><i class="bi bi-person" aria-hidden="true"></i><input class="form-control" id="fullName" name="Name" autocomplete="name" placeholder="Your full name" required maxlength="120" /></div></div>
                                <div class="field"><label for="emailAddress">Email Address <span aria-hidden="true">*</span></label><div class="input-with-icon"><i class="bi bi-envelope" aria-hidden="true"></i><input class="form-control" id="emailAddress" name="Email" type="email" autocomplete="email" placeholder="you@example.com" required maxlength="180" /></div></div>
                                <div class="field"><label for="phoneNumber">Phone Number <span aria-hidden="true">*</span></label><div class="input-with-icon"><i class="bi bi-telephone" aria-hidden="true"></i><input class="form-control" id="phoneNumber" name="Phone" type="tel" inputmode="numeric" autocomplete="tel-national" placeholder="10-digit mobile number" required minlength="10" maxlength="10" pattern="[0-9]{10}" title="Enter a 10-digit phone number (numbers only)" /></div></div>
                                <div class="field"><label for="companyName">Company Name</label><div class="input-with-icon"><i class="bi bi-building" aria-hidden="true"></i><input class="form-control" id="companyName" name="Company" autocomplete="organization" placeholder="Your company name" maxlength="160" /></div></div>
                                <div class="field field-full"><label for="serviceInterest">Service Interested In <span aria-hidden="true">*</span></label><div class="input-with-icon"><i class="bi bi-briefcase" aria-hidden="true"></i><select class="form-select" id="serviceInterest" name="Service" required><option value="">Select a service</option><option>Strategic Business Engineering</option><option>Operational &amp; Institution Management</option><option>Financial &amp; Investment Advisory</option><option>Renewable Energy Solutions</option><option>Soil Health &amp; Agricultural Advisory</option><option>Agri-Tourism &amp; Farm Development</option><option>Advertisement &amp; Brand Promotion</option><option>Turnkey Projects</option><option>Other Enquiry</option></select></div></div>
                                <div class="field field-full"><label for="message">Your Message <span aria-hidden="true">*</span></label><div class="input-with-icon"><i class="bi bi-chat-left-text" aria-hidden="true"></i><textarea class="form-control" id="message" name="Message" rows="4" placeholder="Tell us about your requirements" required maxlength="1600"></textarea></div></div>
                            </div>
                            <button class="btn-brand btn-navy" type="submit">Send Enquiry <i class="bi bi-arrow-right" aria-hidden="true"></i></button>
                            <p class="form-help" id="enquiryStatus" role="status"><?php
                                if (isset($_GET['sent'])) {
                                    echo $_GET['sent'] === '1' ? 'Thank you. Your enquiry has been sent. We will get back to you soon.' : 'Sorry, your enquiry could not be sent. Please call +91 82962 39898.';
                                } else {
                                    echo 'We usually respond within one business day.';
                                }
                            ?></p>
                        </form>
                    </div>
                </div>
            </div>
        </section>
        <section class="page-section location-section" id="location">
            <div class="container-xl">
                <div class="location-heading"><span class="eyebrow">Our Location</span><h2>Bengaluru, <span class="accent">Karnataka</span></h2><p>Contact us for our exact office address and appointment details.</p></div>
                <div class="map-frame"><iframe title="Map of Bengaluru, Karnataka, India (city-level area)" src="https://maps.google.com/maps?q=Bengaluru%2C%20Karnataka%2C%20India&amp;t=&amp;z=11&amp;ie=UTF8&amp;iwloc=&amp;output=embed" width="1200" height="400" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe></div>
            </div>
        </section>
    </main>
<?php require __DIR__ . '/footer.php'; ?>
