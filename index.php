<?php
/**
 * Home Page
 * Elevate HR Consultancy LLP
 */

require_once 'config/config.php';
require_once 'includes/helpers.php';

// Get Home Page Content
$db = getDB();
$homeQuery = "SELECT * FROM home_content LIMIT 1";
$homeResult = $db->query($homeQuery);
$homeContent = $homeResult->fetch_assoc() ?: [];

// Get Services - increased limit to ensure we have enough for the grid
$servicesQuery = "SELECT * FROM services WHERE is_active = 1 ORDER BY display_order ASC LIMIT 6";
$servicesResult = $db->query($servicesQuery);

// Get Industries
$industriesQuery = "SELECT * FROM industries WHERE is_active = 1 ORDER BY display_order ASC LIMIT 4";
$industriesResult = $db->query($industriesQuery);

// Include Header
require_once 'includes/header.php';
?>

<?php 
// 1. Hero: First impression
include 'partials/section-hero.php'; 

// 2. About: Who we are (Introduction)
include 'partials/section-about.php'; 

// 3. Services: What we do (Core Offering)
include 'partials/section-services.php'; 

// 4. Metrics: Social proof/Authority immediately after Hero
include 'partials/section-metrics.php';

// 5. Process: How we work (Methodology)
include 'partials/section-process.php';

// 6. Industries: Who we serve (Scope) - Has visual overlap style
include 'partials/section-industries.php';  

// 7. Why Choose Us: Value Prop - Has visual overlap style
include 'partials/section-why-choose.php'; 

// 8. Tabs: Detailed Segmentation for Candidates vs Business
include 'partials/section-tabs.php'; 

// 9. Testimonials: Social Proof
include 'partials/section-testimonials.php'; 

// 10. Compliance: Trust & Safety
include 'partials/section-compliance.php'; 

// 12. FAQ: Handling Objections
include 'partials/section-faq.php'; 

// 11. Inquiry Form: "Partner With Us" - Primary Conversion Action
// Moved lower to capture interest after educating the user
include 'partials/section-inquiry.php'; 

// 12. CTA: Final Exit Paths
include 'partials/section-cta.php';             
?>

<?php require_once 'includes/footer.php'; ?>
