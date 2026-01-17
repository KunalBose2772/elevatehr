<?php
/**
 * Footer Component
 * Elevate HR Consultancy LLP
 */

// Get contact information
$db = getDB();
$contactQuery = "SELECT * FROM contact_info LIMIT 1";
$contactResult = $db->query($contactQuery);
$contactInfo = $contactResult->fetch_assoc();

// Get services for footer
$servicesQuery = "SELECT title, slug FROM services WHERE is_active = 1 ORDER BY display_order ASC LIMIT 5";
$servicesResult = $db->query($servicesQuery);
?>
    </main>
    
    <!-- Footer -->
    <footer class="site-footer">
        <div class="container">
            <div class="footer-main">
                <!-- About Column -->
                <div class="footer-column footer-about">
                    <a href="<?php echo SITE_URL; ?>" class="footer-logo" style="display: block; margin-bottom: 1rem;" title="Elevate HR Consultancy LLP - Home">
                        <img src="<?php echo asset('images/elevate.png'); ?>" alt="Elevate HR Consultancy LLP Logo" title="Elevate HR - Professional HR Solutions" style="height: 40px; width: auto;">
                    </a>
                    <h3>Elevate HR Consultancy LLP</h3>
                    <p>
                        Strategic HR solutions for modern businesses. We partner with organizations 
                        to build high-performing teams and create sustainable HR frameworks.
                    </p>
                    <div class="footer-contact-item">
                        <i class="fas fa-envelope"></i>
                        <a href="mailto:<?php echo e($contactInfo['email'] ?? SITE_EMAIL); ?>" title="Email Elevate HR Consultancy">
                            <?php echo e($contactInfo['email'] ?? SITE_EMAIL); ?>
                        </a>
                    </div>
                    <div class="footer-contact-item">
                        <i class="fas fa-phone"></i>
                        <a href="tel:+919135644983" title="Call Elevate HR Consultancy">
                            +91 91356 44983
                        </a>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div class="footer-column">
                    <h3>Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="<?php echo SITE_URL; ?>" title="Home - Elevate HR Consultancy">Home</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/about" title="About Us - Learn More About Elevate HR">About Us</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/services" title="Our Services - HR Solutions & Recruitment">Services</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/industries" title="Industries We Serve - Specialized HR Solutions">Industries</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/contact" title="Contact Us - Get in Touch with Elevate HR">Contact</a></li>
                    </ul>
                </div>
                
                <!-- Services -->
                <div class="footer-column">
                    <h3>Our Services</h3>
                    <ul class="footer-links">
                        <?php while ($service = $servicesResult->fetch_assoc()): ?>
                        <li>
                            <a href="<?php echo SITE_URL; ?>/services#<?php echo e($service['slug']); ?>">
                                <?php echo e($service['title']); ?>
                            </a>
                        </li>
                        <?php endwhile; ?>
                    </ul>
                </div>
                
                <!-- Contact Info -->
                <div class="footer-column">
                    <h3>Get In Touch</h3>
                        <!-- <div class="footer-contact-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                <?php echo nl2br(e($contactInfo['address'] ?? 'Address to be updated')); ?>
                            </div>
                        </div> -->
                    <?php if (!empty($contactInfo['working_hours'])): ?>
                    <div class="footer-contact-item">
                        <i class="fas fa-clock"></i>
                        <div><?php echo e($contactInfo['working_hours']); ?></div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Footer Bottom -->
            <div class="footer-bottom">
                <div class="footer-bottom-content">
                    <p class="footer-copyright">
                        &copy; <?php echo date('Y'); ?> Elevate HR Consultancy LLP. All rights reserved.
                        <span style="margin: 0 10px;">|</span>
                        Powered by <a href="https://globalwebify.com" target="_blank" rel="noopener noreferrer" title="Global Webify - Web Development & Digital Solutions" style="color: inherit; text-decoration: none;">Global Webify</a>
                    </p>
                    
                    <div class="footer-social">
                        <a href="#" class="social-link" aria-label="LinkedIn" title="Follow Elevate HR on LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="Facebook" title="Follow Elevate HR on Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="Twitter" title="Follow Elevate HR on Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="Instagram" title="Follow Elevate HR on Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- JavaScript -->
    
    <?php
    // Include Resume Popup (Frontend Only)
    // Check if we are NOT in the admin directory
    $isAdmin = strpos($_SERVER['REQUEST_URI'], '/admin/') !== false;
    if (!$isAdmin) {
        // Use absolute path or relative to root, since this file is included by root files
        $popupPath = __DIR__ . '/../partials/resume-popup.php';
        if (file_exists($popupPath)) {
            include $popupPath;
        }
    }
    ?><script src="<?php echo asset('js/main.js'); ?>"></script>

</body>
</html>
