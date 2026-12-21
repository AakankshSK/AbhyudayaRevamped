<?php
// Shared site footer, floating controls, and page-specific scripts.
if (!isset($currentPage, $isServicePage)) {
    http_response_code(404);
    exit;
}
?>

    <footer class="site-footer" id="contact">
        <div class="container-xl">
            <div class="footer-columns">
                <section class="footer-about">
                    <a class="brand footer-brand" href="index.php"><img alt="" height="54" src="assets/images/logo.webp" width="64" /><span><strong>Abhyudaya <em>CMS</em></strong><small>Consultants &amp; Management Services</small></span></a>
                    <p class="footer-tagline">Your Single-Window <span>Growth Partner</span></p>
                    <p>End-to-end business consulting, operational management, and specialized advisory solutions for sustainable growth.</p>
                    <div class="footer-actions">
                        <a aria-label="Call us – go to the Contact Us page" href="contact.php#enquiry"><i class="bi bi-telephone-fill"></i></a>
                        <a aria-label="WhatsApp – go to the Contact Us page" href="contact.php#enquiry"><i class="bi bi-whatsapp"></i></a>
                        <a aria-label="Email Abhyudaya CMS" href="mailto:abhyudayacms@gmail.com"><i class="bi bi-envelope-fill"></i></a>
                    </div>
                </section>
                <section>
                    <h3>Quick Links</h3>
                    <ul class="footer-links" id="footerNav"><li><a<?= $currentPage === 'index.php' ? ' class=" active"' : '' ?> href="<?= $currentPage === 'index.php' ? '#home' : 'index.php' ?>"<?= $currentPage === 'index.php' ? ' aria-current="page"' : '' ?>>Home</a></li><li><a<?= $currentPage === 'about.php' ? ' class=" active"' : '' ?> href="about.php"<?= $currentPage === 'about.php' ? ' aria-current="page"' : '' ?>>About Us</a></li><li><a href="<?= $currentPage === 'index.php' ? '#services' : 'index.php#services' ?>">Services</a></li><li><a href="<?= $currentPage === 'index.php' ? '#turnkey-projects' : 'index.php#turnkey-projects' ?>">Turnkey Projects</a></li><li><a href="<?= $currentPage === 'index.php' ? '#why-us' : 'index.php#why-us' ?>">Why Choose Us</a></li><li><a href="<?= $currentPage === 'index.php' ? '#industries' : 'index.php#industries' ?>">Industries</a></li><li><a href="<?= $currentPage === 'index.php' ? '#community-values' : 'index.php#community-values' ?>">Community &amp; Values</a></li><li><a href="<?= $currentPage === 'index.php' ? '#reviews' : 'index.php#reviews' ?>">Reviews</a></li><li><a<?= $currentPage === 'contact.php' ? ' class=" active"' : '' ?> href="contact.php"<?= $currentPage === 'contact.php' ? ' aria-current="page"' : '' ?>>Contact Us</a></li></ul>
                </section>
                <section>
                    <h3>What We Do</h3>
                    <ul class="footer-links" id="footerServices"><li><a<?= $currentPage === 'strategic-business-engineering.php' ? ' class=" active"' : '' ?> href="strategic-business-engineering.php"<?= $currentPage === 'strategic-business-engineering.php' ? ' aria-current="page"' : '' ?>>Strategic Business Engineering</a></li><li><a<?= $currentPage === 'operational-institution-management.php' ? ' class=" active"' : '' ?> href="operational-institution-management.php"<?= $currentPage === 'operational-institution-management.php' ? ' aria-current="page"' : '' ?>>Operational &amp; Institution Management</a></li><li><a<?= $currentPage === 'financial-investment-advisory.php' ? ' class=" active"' : '' ?> href="financial-investment-advisory.php"<?= $currentPage === 'financial-investment-advisory.php' ? ' aria-current="page"' : '' ?>>Financial &amp; Investment Advisory</a></li><li><a<?= $currentPage === 'renewable-energy-solutions.php' ? ' class=" active"' : '' ?> href="renewable-energy-solutions.php"<?= $currentPage === 'renewable-energy-solutions.php' ? ' aria-current="page"' : '' ?>>Renewable Energy Solutions</a></li><li><a<?= $currentPage === 'soil-health-agricultural-advisory.php' ? ' class=" active"' : '' ?> href="soil-health-agricultural-advisory.php"<?= $currentPage === 'soil-health-agricultural-advisory.php' ? ' aria-current="page"' : '' ?>>Soil Health &amp; Agricultural Advisory</a></li><li><a<?= $currentPage === 'agri-tourism-farm-development.php' ? ' class=" active"' : '' ?> href="agri-tourism-farm-development.php"<?= $currentPage === 'agri-tourism-farm-development.php' ? ' aria-current="page"' : '' ?>>Agri-Tourism &amp; Farm Development</a></li><li><a<?= $currentPage === 'advertisement-brand-promotion.php' ? ' class=" active"' : '' ?> href="advertisement-brand-promotion.php"<?= $currentPage === 'advertisement-brand-promotion.php' ? ' aria-current="page"' : '' ?>>Advertisement &amp; Brand Promotion</a></li></ul>
                </section>
                <section>
                    <h3>Contact Information</h3>
                    <address class="footer-contact">
                        <div><i aria-hidden="true" class="bi bi-telephone-fill"></i><span><small>Phone</small><a href="contact.php#enquiry">+91 82962 39898</a></span></div>
                        <div><i aria-hidden="true" class="bi bi-envelope-fill"></i><span><small>Email</small><a href="mailto:abhyudayacms@gmail.com">abhyudayacms@gmail.com</a></span></div>
                        <div><i aria-hidden="true" class="bi bi-geo-alt-fill"></i><span><small>Location</small>Bengaluru, Karnataka, India</span></div>
                        <div><i aria-hidden="true" class="bi bi-clock-fill"></i><span><small>Business Hours</small>Mon&ndash;Sat: 9:00 AM &ndash; 6:00 PM</span></div>
                    </address>
                </section>
            </div>
            <div class="footer-bottom">&copy; <span id="year">2026</span> Abhyudaya Consultants &amp; Management Services. All rights reserved. | Designed By <a href="https://www.nextwavecreators.com/" class="text-white" target="_blank" rel="noopener noreferrer">Nextwave Creators.</a></div>
        </div>
    </footer>

    <div class="floating-contact"><a aria-label="Call us – go to the Contact Us page" class="float-call" data-label="Call Us" href="contact.php#enquiry"><i class="bi bi-telephone-fill"></i></a><a aria-label="WhatsApp – go to the Contact Us page" class="float-whatsapp" data-label="WhatsApp" href="contact.php#enquiry"><i class="bi bi-whatsapp"></i></a></div>
    <button aria-label="Back to top" class="float-top" hidden type="button"><i class="bi bi-arrow-up"></i></button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js?v=22"></script>
    <script src="assets/js/motion.js?v=21"></script>
<?php if ($isServicePage): ?>
    <script src="assets/js/strategic.js?v=4"></script>
<?php endif; ?>
</body>

</html>