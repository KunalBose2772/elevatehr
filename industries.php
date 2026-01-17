<?php
/**
 * Industries Page
 * Elevate HR Consultancy LLP
 */

require_once 'config/config.php';
require_once 'includes/helpers.php';

$db = getDB();

// Get ALL Industries
$industriesQuery = "SELECT * FROM industries WHERE is_active = 1 ORDER BY display_order ASC";
$industriesResult = $db->query($industriesQuery);

// Page Metadata
$pageTitle = "Industries We Serve";
$pageSubtitle = "Deep domain expertise across key sectors to ensure we find the right talent for your specific needs.";
require_once 'includes/header.php';

// 1. Page Header
$backgroundImage = asset('images/hero2.jpeg');
include 'partials/page-header.php';
?>

<!-- Intro -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-6 text-center max-w-4xl">
        <h2 class="text-3xl font-bold text-gray-900 mb-6">Specialized Knowledge, Superior Results</h2>
        <p class="text-gray-600 text-lg leading-relaxed">
            Every industry has its own lexicon, regulations, and skill requirements. Our sector-focused teams understand these nuances, allowing us to screen candidates more effectively and provide talent that is truly job-ready from day one.
        </p>
    </div>
</section>

<!-- Industries Grid -->
<section class="py-12 bg-slate-50 relative">
    <div class="container mx-auto px-6 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php 
            if($industriesResult->num_rows > 0) {
                while ($industry = $industriesResult->fetch_assoc()): 
                    // Icon Logic
                    $slug = strtolower($industry['slug']);
                    $icon = 'building';
                    if (strpos($slug, 'tech') !== false || strpos($slug, 'it') !== false || strpos($slug, 'software') !== false) $icon = 'microchip';
                    elseif (strpos($slug, 'manufact') !== false || strpos($slug, 'factory') !== false) $icon = 'industry';
                    elseif (strpos($slug, 'health') !== false || strpos($slug, 'medical') !== false) $icon = 'heartbeat';
                    elseif (strpos($slug, 'financ') !== false || strpos($slug, 'bank') !== false) $icon = 'chart-line';
                    elseif (strpos($slug, 'retail') !== false || strpos($slug, 'ecom') !== false) $icon = 'shopping-bag';
                    elseif (strpos($slug, 'educat') !== false || strpos($slug, 'school') !== false) $icon = 'graduation-cap';
                    elseif (strpos($slug, 'construct') !== false || strpos($slug, 'real') !== false) $icon = 'hard-hat';
                    elseif (strpos($slug, 'logist') !== false || strpos($slug, 'transport') !== false) $icon = 'truck-fast';
                    elseif (strpos($slug, 'hospitality') !== false || strpos($slug, 'hotel') !== false) $icon = 'concierge-bell';
                    elseif (strpos($slug, 'legal') !== false || strpos($slug, 'law') !== false) $icon = 'balance-scale';
                    elseif (strpos($slug, 'bpo') !== false || strpos($slug, 'customer') !== false) $icon = 'headset';
            ?>
            <div id="<?php echo $industry['slug']; ?>" class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group h-full">
                <!-- Top Color Bar -->
                <div class="h-2 w-full bg-gradient-to-r from-blue-500 to-indigo-600"></div>
                
                <div class="p-8 flex flex-col h-full">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-14 h-14 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600 shrink-0 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                            <i class="fas fa-<?php echo $icon; ?> text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 group-hover:text-indigo-600 transition-colors">
                            <?php echo e($industry['name']); ?>
                        </h3>
                    </div>

                    <div class="text-gray-600 leading-relaxed mb-6 flex-grow">
                         <p>We provide comprehensive staffing solutions for the <?php echo e($industry['name']); ?> sector, ranging from entry-level positions to executive leadership roles.</p>
                    </div>

                    <a href="<?php echo SITE_URL; ?>/contact?industry=<?php echo urlencode($industry['name']); ?>" 
                       class="mt-auto block w-full py-3 text-center border border-indigo-100 rounded-lg text-indigo-600 font-bold hover:bg-indigo-600 hover:text-white transition-all text-sm uppercase tracking-wide">
                        Hire Talent
                    </a>
                </div>
            </div>
            <?php 
                endwhile; 
            } else {
                echo '<p class="col-span-3 text-center text-gray-500">No industries found.</p>';
            }
            ?>
        </div>
    </div>
</section>

<?php 
// 2. Metrics (Trust)
include 'partials/section-metrics.php'; 

// 3. CTA
include 'partials/section-cta.php'; 

require_once 'includes/footer.php'; 
?>
