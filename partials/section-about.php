<?php
/**
 * About Section Partial
 */
?>
<!-- About Elevate HR (Short) -->
<section class="py-24 bg-white relative overflow-hidden">
    <!-- Decorative Left Background Block (Blue) -->
    <!-- Mobile: h-[28rem] to just cover image area, Desktop: h-full -->
    <div class="absolute top-0 left-0 w-full lg:w-[35%] h-[28rem] lg:h-full bg-blue-700 z-0 rounded-br-[4rem]"></div>

    <div class="container mx-auto px-6 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            
            <!-- Left Column: Image -->
            <div class="relative pl-4 pt-4">
                <div class="relative z-10 p-2 bg-white rounded-lg shadow-xl">
                    <img src="<?php echo asset('images/hero3.jpeg'); ?>" alt="Team Elevate" class="w-full h-auto rounded-lg object-cover grayscale hover:grayscale-0 transition-all duration-500">
                </div>
                <!-- Decorative Border/Frame Effect -->
                <div class="absolute top-0 left-0 w-full h-full border-2 border-white/20 rounded-lg transform -translate-x-2 -translate-y-2 z-0"></div>
            </div>

            <!-- Right Column: Content -->
            <div class="lg:pl-8">
                <!-- Heading: White on Mobile (bg-blue), Dark on Desktop (bg-white) -->
                <h2 class="text-4xl lg:text-5xl font-extrabold text-white lg:text-gray-900 mb-8 leading-tight">
                    <?php 
                    if (!empty($homeContent['about_title'])) {
                        echo e($homeContent['about_title']);
                    } else {
                        echo 'About Elevate HR <br> <span class="text-white lg:text-blue-700">Consultancy</span>';
                    }
                    ?>
                </h2>
                
                <!-- Content: White/Gray mix on Mobile? No, the background is only behind the image now on mobile (h-28rem). 
                     Wait, if h-28rem covers the image, the text is below it on white background?
                     The user originally complained "About section looks like this" showing text ON BLUE.
                     My previous fix REDUCED the blue height to 28rem.
                     If the blue height is REDUCED, then the text is on WHITE background.
                     BUT the user JUST ASKED "heading on mobile should be white".
                     This implies the heading MIGHT still be on the blue part or overlapping?
                     OR the user WANTS the blue background to cover the whole section on mobile?
                     
                     Looking at the screenshot provided in Step 34:
                     The blue background covers the top part (image + title).
                     The text "Established in the year..." is on white.
                     The Title "About Elevate HR Consultancy" is on Blue.
                     
                     So YES, the Title IS on the blue background. 
                     So I must make the Title WHITE on mobile.
                     The Body text is on white, so it should stay gray.
                -->
                <div class="space-y-6 text-gray-600 text-lg leading-relaxed">
                    <?php if (!empty($homeContent['about_content'])): ?>
                        <?php echo nl2br(e($homeContent['about_content'])); ?>
                    <?php else: ?>
                    <p>
                        Established in the year 2024, at <span class="font-bold text-gray-800">Elevate HR Consultancy</span>, we are a renowned service provider based in India. We specialize in Recruitment Consultancy, HR Advisory, Payroll Processing and Management, Manpower Staffing Services, and Compliance Services.
                    </p>
                    <p>
                        Our team works on the diversified workforce need model; full-time and part-time which includes contractual or project-based services. We work to line up our staffing service with your business aims. No matter how you wish to treat your business processes, we make sure your business brings on-board the suitable people to meet your goals.
                    </p>
                    <?php endif; ?>
                </div>

                <div class="mt-10">
                    <a href="<?php echo SITE_URL; ?>/about" class="inline-flex items-center gap-3 text-blue-800 font-bold text-lg hover:gap-4 transition-all group">
                        <span class="w-12 h-12 rounded-full bg-blue-800 text-white flex items-center justify-center group-hover:bg-blue-700 transition-colors">
                            <i class="fas fa-play text-sm ml-1"></i>
                        </span>
                        View more
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>
