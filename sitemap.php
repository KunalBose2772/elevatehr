<?php
/**
 * Dynamic Sitemap Generator
 * Generates XML sitemap for search engines
 */

require_once 'config/config.php';
require_once 'includes/helpers.php';

// Set XML header
header('Content-Type: application/xml; charset=utf-8');

$db = getDB();
$baseUrl = SITE_URL;
$currentDate = date('Y-m-d');

echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
    
    <!-- Homepage -->
    <url>
        <loc><?php echo $baseUrl; ?>/</loc>
        <lastmod><?php echo $currentDate; ?></lastmod>
        <changefreq>daily</changefreq>
        <priority>1.0</priority>
    </url>
    
    <!-- About Page -->
    <url>
        <loc><?php echo $baseUrl; ?>/about</loc>
        <lastmod><?php echo $currentDate; ?></lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    
    <!-- Services Page -->
    <url>
        <loc><?php echo $baseUrl; ?>/services</loc>
        <lastmod><?php echo $currentDate; ?></lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.9</priority>
    </url>
    
    <!-- Industries Page -->
    <url>
        <loc><?php echo $baseUrl; ?>/industries</loc>
        <lastmod><?php echo $currentDate; ?></lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    
    <!-- Contact Page -->
    <url>
        <loc><?php echo $baseUrl; ?>/contact</loc>
        <lastmod><?php echo $currentDate; ?></lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>
    
    <?php
    // Get all active services from database
    $servicesQuery = "SELECT slug, updated_at FROM services WHERE status = 'active' ORDER BY id ASC";
    $servicesResult = $db->query($servicesQuery);
    
    if ($servicesResult && $servicesResult->num_rows > 0) {
        while ($service = $servicesResult->fetch_assoc()) {
            $lastmod = !empty($service['updated_at']) ? date('Y-m-d', strtotime($service['updated_at'])) : $currentDate;
            ?>
    <url>
        <loc><?php echo $baseUrl; ?>/service/<?php echo htmlspecialchars($service['slug']); ?></loc>
        <lastmod><?php echo $lastmod; ?></lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
            <?php
        }
    }
    ?>
    
</urlset>
