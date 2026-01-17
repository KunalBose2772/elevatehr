<?php
/**
 * Dual CTA Cards Section Partial
 */
?>
<!-- Dual CTA Cards Section -->
<section class="py-24 bg-white">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <!-- Card 1: Jobs Waiting for You -->
            <a href="<?php echo SITE_URL; ?>/contact?type=candidate" class="relative overflow-hidden rounded-3xl group h-64 md:h-80 flex items-center shadow-lg transition-transform transform hover:-translate-y-1">
                <!-- Background -->
                <div class="absolute inset-0 bg-gradient-to-r from-slate-900 to-slate-800"></div>
                <!-- Circle Decor -->
                <div class="absolute -left-10 top-1/2 transform -translate-y-1/2 w-64 h-64 bg-slate-700/30 rounded-full mix-blend-overlay"></div>
                
                <!-- Image (Left Bottom) -->
                <div class="absolute bottom-0 left-4 md:left-8 w-40 md:w-56 h-auto z-10">
                    <img src="<?php echo asset('images/hero2.jpeg'); ?>" alt="Candidate" class="w-full h-full object-contain drop-shadow-2xl grayscale group-hover:grayscale-0 transition-all duration-500">
                </div>

                <!-- Content (Right) -->
                 <div class="relative z-20 ml-auto mr-8 md:mr-12 text-right">
                    <h3 class="text-2xl md:text-3xl font-bold text-white mb-2 leading-tight">
                        Jobs Waiting <br> for You
                    </h3>
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white text-slate-900 transform group-hover:translate-x-2 transition-transform duration-300">
                        <i class="fas fa-arrow-right"></i>
                    </span>
                </div>
            </a>

            <!-- Card 2: Let's Find the Right Talent -->
            <a href="<?php echo SITE_URL; ?>/contact?type=employer" class="relative overflow-hidden rounded-3xl group h-64 md:h-80 flex items-center shadow-lg transition-transform transform hover:-translate-y-1">
                <!-- Background -->
                <div class="absolute inset-0 bg-gradient-to-r from-blue-900 to-blue-700"></div>
                <!-- Circle Decor -->
                <div class="absolute -left-10 top-1/2 transform -translate-y-1/2 w-64 h-64 bg-blue-950/30 rounded-full mix-blend-overlay"></div>

                <!-- Image (Left Bottom) -->
                <div class="absolute bottom-0 left-4 md:left-8 w-40 md:w-56 h-auto z-10">
                    <img src="<?php echo asset('images/hero1.jpg'); ?>" alt="Employer" class="w-full h-full object-contain drop-shadow-2xl grayscale group-hover:grayscale-0 transition-all duration-500">
                </div>

                <!-- Content (Right) -->
                <div class="relative z-20 ml-auto mr-8 md:mr-12 text-right">
                    <h3 class="text-2xl md:text-3xl font-bold text-white mb-2 leading-tight">
                        Let's Find the <br> Right Talent
                    </h3>
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white text-blue-700 transform group-hover:translate-x-2 transition-transform duration-300">
                        <i class="fas fa-arrow-right"></i>
                    </span>
                </div>
            </a>

        </div>
    </div>
</section>
