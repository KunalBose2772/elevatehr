<?php
/**
 * Industries Section Partial
 */
?>
<!-- Industries Section -->
<section class="py-24 relative overflow-hidden bg-gradient-to-br from-blue-900 via-primary to-blue-900 rounded-t-[3rem] -mt-8 z-30">
    <!-- Background Effects -->
    <div class="absolute inset-0 w-full h-full overflow-hidden pointer-events-none">
        <!-- Subtle Pattern -->
        <div class="absolute inset-0 opacity-10" 
             style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 30px 30px;">
        </div>
        
        <!-- Glowing Orbs -->
        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-blue-500/30 rounded-full blur-[120px] -translate-y-1/2 translate-x-1/2 mix-blend-overlay"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-indigo-500/30 rounded-full blur-[100px] translate-y-1/2 -translate-x-1/2 mix-blend-overlay"></div>
    </div>

    <div class="container mx-auto px-6 relative z-10">
        <!-- Section Header -->
        <div class="text-center mb-16 max-w-4xl mx-auto">
            <span class="inline-block py-1 px-3 rounded-full bg-white/10 border border-white/20 text-blue-100 text-xs font-bold tracking-widest uppercase mb-4 backdrop-blur-md">
                Industries We Serve
            </span>
            <!-- Single Line Heading -->
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">
                Specialized Expertise Across Only Key Sectors
            </h2>
            <p class="text-blue-100 text-lg leading-relaxed max-w-2xl mx-auto">
                We bring deep industry knowledge and tailored HR strategies to help businesses thrive in their specific domains.
            </p>
        </div>
        
        <!-- Premium Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php 
            // Reset pointer to ensure we iterate from start
            if(isset($industriesResult) && $industriesResult->num_rows > 0) {
                $industriesResult->data_seek(0);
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
            <div class="group relative bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/10 hover:bg-white/20 transition-all duration-500 hover:-translate-y-2 hover:shadow-xl hover:shadow-black/10 overflow-hidden">
                
                <!-- Icon -->
                <div class="relative w-14 h-14 mb-6 rounded-2xl bg-white/10 flex items-center justify-center group-hover:bg-white group-hover:scale-110 transition-all duration-500 shadow-lg border border-white/10">
                    <i class="fas fa-<?php echo $icon; ?> text-2xl text-white group-hover:text-primary transition-colors duration-300"></i>
                </div>
                
                <!-- Content -->
                <h3 class="text-xl font-bold text-white mb-3 tracking-wide">
                    <?php echo e($industry['name']); ?>
                </h3>
                
                <p class="text-sm text-blue-100 leading-relaxed mb-6 line-clamp-2 opacity-80 group-hover:opacity-100 transition-opacity">
                   Tailored recruitment and workforce solutions for the <?php echo e($industry['name']); ?> sector.
                </p>

                <!-- Link/Action -->
                <a href="<?php echo SITE_URL; ?>/industries#<?php echo $industry['slug']; ?>" class="flex items-center text-white font-semibold text-sm group-hover:text-blue-100 transition-colors w-fit">
                    <span>Explore</span>
                    <i class="fas fa-arrow-right ml-2 transform group-hover:translate-x-1 transition-transform"></i>
                </a>
            </div>
            <?php 
                endwhile; 
            }
            ?>
            
        </div>
        
        <div class="mt-12 text-center">
            <a href="<?php echo SITE_URL; ?>/industries" class="inline-flex items-center justify-center px-8 py-3.5 bg-white text-blue-900 font-bold rounded-full hover:bg-blue-50 transition-all shadow-[0_0_20px_rgba(255,255,255,0.3)] hover:shadow-[0_0_30px_rgba(255,255,255,0.5)] transform hover:-translate-y-1 group text-base">
                View All Industries
                <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
            </a>
        </div>
    </div>
</section>
