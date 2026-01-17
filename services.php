<?php
/**
 * Services Page
 * Elevate HR Consultancy LLP
 */

require_once 'config/config.php';
require_once 'includes/helpers.php';

$db = getDB();

// Get ALL Services
$servicesQuery = "SELECT * FROM services WHERE is_active = 1 ORDER BY display_order ASC";
$servicesResult = $db->query($servicesQuery);

// Page Metadata
$pageTitle = "Our Services";
$pageSubtitle = "Comprehensive HR solutions designed to streamline your operations and maximize workforce potential.";
require_once 'includes/header.php';

// 1. Page Header
$backgroundImage = asset('images/hero1.jpg'); // Or a dedicated services banner
include 'partials/page-header.php';
?>

<!-- Introduction -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-6 text-center max-w-4xl">
        <h2 class="text-3xl font-bold text-gray-900 mb-6">Tailored Solutions for Your Business</h2>
        <p class="text-gray-600 text-lg leading-relaxed">
            At Elevate HR, we understand that every organization is unique. That's why we offer a diverse range of services, from strategic recruitment to comprehensive payroll management, all customized to meet your specific goals and challenges.
        </p>
    </div>
</section>

<!-- Detailed Services Grid -->
<section class="py-12 bg-slate-50 relative">
    <div class="container mx-auto px-6 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php 
            if($servicesResult->num_rows > 0) {
                while ($service = $servicesResult->fetch_assoc()): 
                    // Icon Logic (Reuse logic or make a helper, simplifying here for speed)
                     $map = [
                        'icon-consultancy.svg' => 'briefcase',
                        'icon-staffing.svg' => 'users',
                        'icon-recruitment.svg' => 'user-plus',
                        'icon-compliance.svg' => 'file-contract',
                        'icon-it.svg' => 'laptop-code',
                        'icon-manufacturing.svg' => 'industry',
                        'icon-healthcare.svg' => 'heartbeat',
                        'icon-retail.svg' => 'store',
                        'icon-corporate.svg' => 'building'
                    ];
                    $iconClass = $map[$service['icon'] ?? ''] ?? 'check-circle';
            ?>
            <div id="<?php echo $service['slug']; ?>" class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group flex flex-col h-full">
                
                <!-- Icon -->
                <div class="w-16 h-16 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600 mb-6 group-hover:bg-primary group-hover:text-white transition-colors duration-300 shadow-sm">
                    <i class="fas fa-<?php echo $iconClass; ?> text-3xl"></i>
                </div>

                <!-- Content -->
                <h3 class="text-2xl font-bold text-gray-900 mb-4 group-hover:text-primary transition-colors">
                    <?php echo e($service['title']); ?>
                </h3>
                
                <div class="text-gray-600 leading-relaxed mb-6 flex-grow prose prose-sm max-w-none">
                    <?php echo $service['full_description'] ? nl2br($service['full_description']) : $service['short_description']; ?>
                </div>

                <!-- CTA -->
                <div class="mt-auto pt-6 border-t border-gray-100">
                    <a href="<?php echo SITE_URL; ?>/contact?service=<?php echo urlencode($service['title']); ?>" 
                       class="inline-flex items-center text-primary font-bold hover:text-blue-800 transition-colors">
                        Enquire About This <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
            <?php 
                endwhile; 
            } else {
                echo '<p class="col-span-3 text-center text-gray-500">No services found.</p>';
            }
            ?>
        </div>
    </div>
</section>

<?php 
// 2. Industries
include 'partials/section-industries.php'; 

// 3. Process
include 'partials/section-process.php';

// 4. FAQ
include 'partials/section-faq.php'; 

// 5. Final CTA
include 'partials/section-cta.php'; 

require_once 'includes/footer.php'; 
?>
