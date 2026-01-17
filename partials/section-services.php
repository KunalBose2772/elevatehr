<?php
/**
 * Services Section Partial
 */
?>
<!-- Services Section -->
<section class="py-16 relative bg-fixed bg-center bg-cover" style="background-image: url('<?php echo asset('images/service-bg.png'); ?>');">
    <!-- White Overlay for readability -->
    <div class="absolute inset-0 bg-white/80"></div>

    <div class="container relative z-10">
        <!-- Consistent Section Header -->
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-secondary mb-4">Our Expertise</h2>
            <div class="w-16 h-1 bg-primary mx-auto rounded-full mb-6"></div> <!-- Decorative line for consistency -->
            <p class="text-gray-600 max-w-2xl mx-auto text-base">
                Delivering integrated, technology-driven HR solutions across the entire value chain.
            </p>
        </div>

        <!-- Services Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php 
            // Icon Mapping Helper
            function getIconClass($dbIcon) {
                // Map DB values to FontAwesome classes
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
                return $map[$dbIcon] ?? 'check-circle';
            }

            // Reset pointer if needed or ensuring we loop from start
            if(isset($servicesResult) && $servicesResult->num_rows > 0) {
                $servicesResult->data_seek(0); 
                while ($service = $servicesResult->fetch_assoc()): 
                    $iconClass = getIconClass($service['icon'] ?? '');
            ?>
            <div class="group bg-white rounded-xl p-6 border border-gray-100 shadow-sm hover:shadow-lg transition-all duration-300 hover:-translate-y-1 relative overflow-hidden">
                <!-- Top Blue Accent Line -->
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-blue-400 to-blue-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left"></div>
                
                <div class="flex items-start gap-5">
                    <!-- Icon Box -->
                    <div class="w-12 h-12 flex items-center justify-center rounded-lg bg-blue-50 text-blue-700 group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300 shrink-0">
                        <i class="fas fa-<?php echo $iconClass; ?> text-xl"></i>
                    </div>
                    
                    <!-- Content -->
                    <div class="space-y-2">
                        <h3 class="text-lg font-bold text-gray-800 group-hover:text-primary transition-colors">
                            <?php echo e($service['title']); ?>
                        </h3>
                        <p class="text-sm text-gray-500 leading-relaxed line-clamp-2">
                            <?php echo strip_tags((string)($service['short_description'] ?? '')); ?>
                        </p>
                        <a href="<?php echo SITE_URL; ?>/service/<?php echo $service['slug']; ?>" class="inline-flex items-center text-xs font-bold text-blue-600 uppercase tracking-wide mt-2 hover:text-blue-800 transition-colors">
                            Explore <i class="fas fa-arrow-right ml-1.5 text-[10px]"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php 
                endwhile;
            }
            ?>
        </div>

        <div class="text-center mt-10">
            <a href="<?php echo SITE_URL; ?>/services" class="inline-block px-8 py-3 rounded-full border border-gray-300 text-gray-600 font-semibold hover:bg-primary hover:text-white hover:border-primary transition-all duration-300 text-sm">
                View All Services
            </a>
        </div>
    </div>
</section>
