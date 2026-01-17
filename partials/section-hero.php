<?php
/**
 * Hero Section Partial
 */
?>
<!-- Hero Section -->
<section class="hero-section relative w-full h-screen overflow-hidden bg-gray-900 group">
    
    <!-- Hero Slider -->
    <div class="absolute inset-0 w-full h-full">
        <!-- Slide 1 -->
        <div class="hero-slide absolute inset-0 w-full h-full bg-cover bg-center transition-opacity duration-1000 ease-in-out z-10 opacity-0 active" 
             style="background-image: url('<?php echo asset('images/hero2.jpeg'); ?>');"></div>
        <!-- Slide 2 -->
        <div class="hero-slide absolute inset-0 w-full h-full bg-cover bg-center transition-opacity duration-1000 ease-in-out z-10 opacity-0"
             style="background-image: url('<?php echo asset('images/hero1.jpg'); ?>');"></div>
        <!-- Slide 3 -->
        <div class="hero-slide absolute inset-0 w-full h-full bg-cover bg-center transition-opacity duration-1000 ease-in-out z-10 opacity-0" 
             style="background-image: url('<?php echo asset('images/hero3.jpeg'); ?>');"></div>
    </div>
    
    <!-- Dark Overlay -->
    <div class="absolute inset-0 bg-black/40 z-20"></div>

    <!-- Main Content Container -->
    <div class="absolute inset-0 z-30 flex items-center">
        <!-- Content Aligned Bottom-Left (like Aspire) -->
        <!-- Added pb-32 for mobile to prevent overlap with bottom bar -->
        <div class="container mx-auto px-6 h-full flex flex-col justify-center relative pb-32 md:pb-0">
            
            <!-- Spacer to push content down if needed, or simply centered vertical alignment -->
            <div class="mt-20">
                <h1 class="text-white text-4xl md:text-6xl lg:text-7xl font-bold leading-tight max-w-4xl drop-shadow-lg">
                    Elevate HR Consultancy<br>
                    <span class="block mt-2">Fluent in finding leaders</span>
                </h1>
                
                <!-- CTA Area -->
                <div class="mt-8 md:mt-12 flex flex-col sm:flex-row items-center gap-4 md:gap-6">
                    <a href="<?php echo SITE_URL; ?>/contact" 
                       class="w-full sm:w-auto px-6 py-3 md:px-8 md:py-4 text-sm md:text-base backdrop-blur-md bg-white/10 border border-white/20 rounded-full text-white font-semibold hover:bg-white hover:text-gray-900 transition-all duration-300 flex items-center justify-center gap-3 group">
                        Get Started
                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </a>
                    
                    <a href="<?php echo SITE_URL; ?>/services" 
                       class="w-full sm:w-auto px-6 py-3 md:px-8 md:py-4 text-sm md:text-base backdrop-blur-md bg-blue-600/30 border border-blue-400/30 rounded-full text-white font-semibold hover:bg-blue-600/80 hover:border-blue-500 hover:text-white transition-all duration-300 text-center">
                        Our Services
                    </a>
                </div>
            </div>

            <!-- Bottom Bar (Strictly at bottom) -->
             <!-- Added relative positioning for mobile flow or kept absolute with higher z-index and padding above -->
            <div class="absolute bottom-0 left-0 w-full py-8 border-t border-white/20 bg-gray-900/20 backdrop-blur-sm z-40">
                <div class="flex flex-col md:flex-row justify-between items-center text-white/90 text-sm px-6">
                    <div class="flex flex-wrap justify-center md:justify-start items-center gap-3 md:gap-6">
                        <a href="tel:+919135644983" class="hover:text-white transition-colors whitespace-nowrap">+91 91356 44983</a>
                        <span class="hidden md:inline text-white/40">|</span>
                        <a href="mailto:info@elevate-hrservices.com" class="hover:text-white transition-colors whitespace-nowrap">info@elevate-hrservices.com</a>
                    </div>
                    
                    <div class="flex items-center gap-6 mt-4 md:mt-0">
                        <a href="#" class="hover:text-white transition-colors"><i class="fab fa-linkedin-in text-xl"></i></a>
                        <a href="#" class="hover:text-white transition-colors"><i class="fab fa-twitter text-xl"></i></a>
                        <a href="#" class="hover:text-white transition-colors"><i class="fab fa-facebook-f text-xl"></i></a>
                        <a href="#" class="hover:text-white transition-colors"><i class="fab fa-youtube text-xl"></i></a>
                        <a href="#" class="hover:text-white transition-colors"><i class="fab fa-instagram text-xl"></i></a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
