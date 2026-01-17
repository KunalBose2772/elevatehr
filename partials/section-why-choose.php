<?php
/**
 * Why Choose Us / What We Offer Partial
 */
?>
<!-- Why Choose Us / What We Offer -->
<section class="py-16 bg-white overflow-hidden relative z-20 rounded-t-[3rem] -mt-8 shadow-[0_-20px_60px_rgba(0,0,0,0.1)]">
    <div class="container relative">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            
            <!-- Left Column: Image -->
            <div class="relative">
                <!-- Decorative Backdrops -->
                <div class="absolute top-0 right-0 -mr-12 -mt-12 w-64 h-64 bg-blue-50 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob"></div>
                <div class="absolute bottom-0 left-0 -ml-12 -mb-12 w-64 h-64 bg-indigo-50 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-2000"></div>
                
                <div class="relative rounded-3xl overflow-hidden shadow-2xl border-4 border-white">
                    <img src="<?php echo asset('images/happy-indian-man-raising-fist-watching-game-on-lap-QGXZNRH.webp'); ?>" alt="Happy Professional" class="w-full h-auto object-cover transform hover:scale-105 transition-transform duration-700">
                    
                    <!-- Floating Badge -->
                    <div class="absolute bottom-8 left-8 bg-white/95 backdrop-blur-sm p-4 rounded-xl shadow-lg border-l-4 border-primary">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-primary">
                                <i class="fas fa-trophy"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-gray-500 uppercase">Success Rate</p>
                                <p class="text-xl font-bold text-gray-900">98%</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Content & Timeline -->
            <div class="relative z-10">
                <div class="mb-10">
                    <span class="inline-block py-1 px-3 rounded-full bg-blue-50 text-primary text-xs font-bold tracking-wider uppercase mb-4 border border-blue-100">
                        What We Offer
                    </span>
                    <h2 class="text-3xl md:text-4xl font-bold text-secondary mb-4 leading-tight">
                        How Do You Find <br> <span class="text-primary">Suitable Work?</span>
                    </h2>
                    <p class="text-gray-600 text-base leading-relaxed">
                        At Elevate HR, we bridge the gap between talent and opportunity with precision, professionalism, and a people-first approach.
                    </p>
                </div>

                <!-- Timeline List -->
                <div class="space-y-8 relative">
                    <!-- Vertical Line -->
                    <div class="absolute left-6 top-4 bottom-4 w-0.5 bg-gray-100"></div>

                    <!-- Item 1 -->
                    <div class="relative flex gap-6 group">
                        <div class="w-12 h-12 rounded-xl bg-blue-600 text-white flex items-center justify-center shadow-lg transform group-hover:scale-110 transition-transform duration-300 relative z-10 shrink-0">
                            <i class="fas fa-search"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">Talent Acquisition</h3>
                            <p class="text-sm text-gray-500 leading-relaxed">We help companies hire top talent through a streamlined and targeted recruitment process.</p>
                        </div>
                    </div>

                    <!-- Item 2 -->
                    <div class="relative flex gap-6 group">
                        <div class="w-12 h-12 rounded-xl bg-blue-500 text-white flex items-center justify-center shadow-lg transform group-hover:scale-110 transition-transform duration-300 relative z-10 shrink-0">
                            <i class="fas fa-briefcase"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">Job Placement Services</h3>
                            <p class="text-sm text-gray-500 leading-relaxed">We connect qualified candidates with the right roles in reputable organizations.</p>
                        </div>
                    </div>

                    <!-- Item 3 -->
                    <div class="relative flex gap-6 group">
                        <div class="w-12 h-12 rounded-xl bg-indigo-600 text-white flex items-center justify-center shadow-lg transform group-hover:scale-110 transition-transform duration-300 relative z-10 shrink-0">
                            <i class="fas fa-medal"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">HR Outsourcing</h3>
                            <p class="text-sm text-gray-500 leading-relaxed">Let us manage your HR functions — from payroll to compliance — so you can focus on your core business.</p>
                        </div>
                    </div>
                 
                     <!-- Item 4 -->
                    <div class="relative flex gap-6 group">
                        <div class="w-12 h-12 rounded-xl bg-blue-400 text-white flex items-center justify-center shadow-lg transform group-hover:scale-110 transition-transform duration-300 relative z-10 shrink-0">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">Career Guidance</h3>
                            <p class="text-sm text-gray-500 leading-relaxed">We support job seekers with resume building, interview preparation, and professional advice.</p>
                        </div>
                    </div>

                </div>

                <!-- Bottom CTA -->
                <div class="mt-10 flex flex-col sm:flex-row items-center gap-4 border-t border-gray-100 pt-8">
                    <a href="mailto:info@elevate-hrservices.com" class="inline-flex items-center px-6 py-3 bg-primary text-white rounded-lg font-semibold transition-colors shadow-lg text-sm">
                        <i class="fas fa-envelope mr-2"></i> info@elevate-hrservices.com
                    </a>
                    <span class="text-sm font-semibold text-gray-500">
                        Looking For More Information? <a href="<?php echo SITE_URL; ?>/contact" class="text-primary hover:underline">Contact Us</a>
                    </span>
                </div>

            </div>
        </div>
    </div>
</section>
