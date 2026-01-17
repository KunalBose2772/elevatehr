<?php
/**
 * Service Detail Page
 * Elevate HR Consultancy LLP
 */

require_once 'config/config.php';
require_once 'includes/helpers.php';

$db = getDB();

// Get Slug from URL
$slug = isset($_GET['slug']) ? sanitize($_GET['slug']) : '';

if (empty($slug)) {
    // Fallback or Redirect
    redirect('services');
}

// Fetch Service Data
$stmt = $db->prepare("SELECT * FROM services WHERE slug = ? AND is_active = 1 LIMIT 1");
$stmt->bind_param("s", $slug);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    // 404 Not Found
    http_response_code(404);
    include '404.php'; // Ensure you have a 404 page, or just redirect
    exit;
}

$service = $result->fetch_assoc();

// Meta Logic (If DB has meta fields, use them, else fallback)
$seoMeta = [
    'meta_title' => $service['title'] . " - Elevate HR Services",
    'meta_description' => strip_tags($service['short_description']),
    // 'og_image' => ...
];

// Page Metadata
$pageTitle = $service['title'];
$pageSubtitle = $service['short_description']; // Use short desc as subtitle
$backgroundImage = asset('images/service-bg.png'); 

require_once 'includes/header.php';

// 1. Page Header
include 'partials/page-header.php';
?>

<!-- Service Overview -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            
            <!-- Sidebar (Left) -->
            <div class="lg:col-span-4 space-y-8 order-2 lg:order-1">
                
                <!-- Quick Navigation -->
                <div class="bg-slate-50 border border-gray-100 rounded-2xl p-6">
                    <h3 class="font-bold text-gray-900 mb-4 text-lg">Our Services</h3>
                    <ul class="space-y-3">
                        <?php
                        $allServices = $db->query("SELECT title, slug FROM services WHERE is_active = 1 ORDER BY display_order ASC");
                        while($s = $allServices->fetch_assoc()):
                            $isActive = ($s['slug'] === $slug);
                        ?>
                        <li>
                            <a href="<?php echo SITE_URL; ?>/service/<?php echo $s['slug']; ?>" 
                               class="block px-4 py-3 rounded-lg transition-all text-sm font-medium flex items-center justify-between group
                               <?php echo $isActive ? 'bg-primary text-white shadow-md' : 'bg-white text-gray-600 hover:bg-blue-50 hover:text-primary border border-gray-100'; ?>">
                                <?php echo $s['title']; ?>
                                <i class="fas fa-chevron-right text-xs <?php echo $isActive ? 'text-white' : 'text-gray-300 group-hover:text-primary'; ?>"></i>
                            </a>
                        </li>
                        <?php endwhile; ?>
                    </ul>
                </div>

                <!-- Contact Widget -->
                <div class="bg-blue-900 rounded-2xl p-8 text-white relative overflow-hidden text-center">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-fullblur-2xl -mr-10 -mt-10"></div>
                     <div class="relative z-10">
                        <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-6 text-2xl backdrop-blur-md">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h3 class="text-xl font-bold mb-2">Need Expert Help?</h3>
                        <p class="text-blue-200 text-sm mb-6">Speak with our HR specialists today to get a custom quote.</p>
                        <a href="<?php echo SITE_URL; ?>/contact?service=<?php echo urlencode($service['title']); ?>" class="block w-full py-3 bg-white text-blue-900 font-bold rounded-lg hover:bg-blue-50 transition-colors">
                            Contact Us Now
                        </a>
                     </div>
                </div>

            </div>

            <!-- Main Content (Right) -->
            <div class="lg:col-span-8 order-1 lg:order-2">
                <!-- Main Image -->
                <div class="rounded-3xl overflow-hidden shadow-lg mb-10 h-64 md:h-96 w-full relative group">
                     <!-- Fallback Hero Image if no specific service image in DB yet -->
                    <img src="<?php echo asset('images/hero1.jpg'); ?>" alt="<?php echo e($service['title']); ?>" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                    <div class="absolute bottom-6 left-6 md:bottom-10 md:left-10 text-white">
                        <span class="bg-blue-600 px-3 py-1 rounded text-xs font-bold uppercase tracking-wider mb-2 inline-block">Service</span>
                        <h2 class="text-3xl font-bold"><?php echo e($service['title']); ?></h2>
                    </div>
                </div>

                <!-- Rich Text Content -->
                <div class="prose prose-lg prose-blue max-w-none text-gray-600 leading-relaxed">
                    <?php 
                    if (!empty($service['full_description'])) {
                        echo nl2br($service['full_description']); 
                        // Note: If you store HTML in DB, use $service['full_description'] directly without nl2br/e() if trusted, 
                        // or use a purification library. For now assuming plain text/basic formatting.
                    } else {
                        // Fallback Content Structure if DB is emptyish
                        echo '<p class="lead text-xl text-gray-800 font-medium mb-6">' . $service['short_description'] . '</p>';
                        echo '<p>Detailed description coming soon. Please contact us for more information about ' . strtolower($service['title']) . '.</p>';
                    }
                    ?>
                </div>

                <!-- Static "Key Benefits" Section (Enhancement) -->
                <div class="mt-12">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Why Choose Our <?php echo $service['title']; ?>?</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="flex gap-4">
                            <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-600 shrink-0">
                                <i class="fas fa-check"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 mb-1">Expert Handling</h4>
                                <p class="text-sm text-gray-500">Managed by senior HR professionals with domain expertise.</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-600 shrink-0">
                                <i class="fas fa-check"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 mb-1">Cost Effective</h4>
                                <p class="text-sm text-gray-500">Optimized processes to reduce your operational overheads.</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-600 shrink-0">
                                <i class="fas fa-check"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 mb-1">Compliance Guaranteed</h4>
                                <p class="text-sm text-gray-500">100% adherence to legal and statutory norms.</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-600 shrink-0">
                                <i class="fas fa-check"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 mb-1">Fast Turnaround</h4>
                                <p class="text-sm text-gray-500">Speedy execution without compromising quality.</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>

<?php 
// 2. Process (How We Work) - Relevant for Services
include 'partials/section-process.php';

// 3. CTA
include 'partials/section-cta.php'; 

require_once 'includes/footer.php'; 
?>
