<?php
/**
 * Testimonials Section Partial
 */
?>
<!-- Testimonials Section -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

<section class="py-24 bg-white overflow-hidden">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <!-- Left Column: Content & Testimonials Slider (70% Width) -->
            <div class="lg:col-span-8 relative">
                <!-- Header -->
                <div class="mb-12">
                     <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-600 shadow-sm">
                            <i class="fas fa-quote-right"></i>
                        </div>
                        <span class="text-green-800 font-bold tracking-wider uppercase text-sm">Our Testimonials</span>
                    </div>
                    <h2 class="text-4xl font-extrabold text-blue-900 leading-tight">
                        Best Reviews From <span class="text-green-600">Our Users</span>
                    </h2>
                </div>

                <!-- Swiper Carousel -->
                <div class="swiper testimonialSwiper !pb-20 px-4">
                    <div class="swiper-wrapper">
                        <!-- Testimonial 1 -->
                        <div class="swiper-slide h-auto pt-4"> 
                           <div class="group h-full"> 
                                <!-- Outer Box -->
                                <div class="bg-white border border-blue-100 rounded-2xl p-8 relative shadow-sm hover:shadow-md transition-shadow duration-300">
                                    <!-- Inner Grey Text Box -->
                                    <div class="bg-slate-50 border border-slate-100 rounded-xl p-8 text-left h-full flex flex-col justify-center">
                                        <p class="text-gray-600 text-base leading-relaxed font-medium italic">
                                            "The team at Grene HR Consultancy LLP guided us through complex HR compliance requirements with ease. Their expert advice gave us confidence and peace of mind."
                                        </p>
                                    </div>

                                    <!-- Overlapping Profile Image (Left Aligned) -->
                                    <div class="absolute -bottom-10 left-12">
                                        <img src="<?php echo asset('images/hero2.jpeg'); ?>" alt="Andrira Hens" class="w-20 h-20 rounded-full object-cover border-4 border-white shadow-lg">
                                    </div>
                                </div>
                                
                                <!-- Profile Details (Left Aligned) -->
                                <div class="mt-14 text-left pl-12">
                                    <div class="flex text-yellow-400 text-xs mb-2 gap-1">
                                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                                    </div>
                                    <h4 class="font-bold text-gray-900 text-lg mb-0.5">Andrira Hens</h4>
                                    <p class="text-sm text-gray-500 font-medium">UI/UX Designer</p>
                                </div>
                           </div>
                        </div>

                         <!-- Testimonial 2 -->
                        <div class="swiper-slide h-auto pt-4">
                           <div class="group h-full">
                                <!-- Outer Box -->
                                <div class="bg-white border border-blue-100 rounded-2xl p-8 relative shadow-sm hover:shadow-md transition-shadow duration-300">
                                    <!-- Inner Grey Text Box -->
                                    <div class="bg-slate-50 border border-slate-100 rounded-xl p-8 text-left h-full flex flex-col justify-center">
                                        <p class="text-gray-600 text-base leading-relaxed font-medium italic">
                                            "The search filters allowed me to customize my search based on location, industry, and job type, enabling me to narrow down the results effectively."
                                        </p>
                                    </div>

                                    <!-- Overlapping Profile Image -->
                                    <div class="absolute -bottom-10 left-12">
                                        <img src="<?php echo asset('images/hero1.jpg'); ?>" alt="Michael Doe" class="w-20 h-20 rounded-full object-cover border-4 border-white shadow-lg">
                                    </div>
                                </div>
                                
                                <!-- Profile Details -->
                                <div class="mt-14 text-left pl-12">
                                    <div class="flex text-yellow-400 text-xs mb-2 gap-1">
                                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                    </div>
                                    <h4 class="font-bold text-gray-900 text-lg mb-0.5">Michael Doe</h4>
                                    <p class="text-sm text-gray-500 font-medium">Full Stack Developer</p>
                                </div>
                           </div>
                        </div>

                        <!-- Testimonial 3 -->
                        <div class="swiper-slide h-auto pt-4">
                           <div class="group h-full">
                                <!-- Outer Box -->
                                <div class="bg-white border border-blue-100 rounded-2xl p-8 relative shadow-sm hover:shadow-md transition-shadow duration-300">
                                    <!-- Inner Grey Text Box -->
                                    <div class="bg-slate-50 border border-slate-100 rounded-xl p-8 text-left h-full flex flex-col justify-center">
                                        <p class="text-gray-600 text-base leading-relaxed font-medium italic">
                                           "Thanks to Flexjob, I was able to find the perfect job that aligns with my skills and career aspirations. I am truly grateful for the platform's support."
                                        </p>
                                    </div>
                                    
                                    <!-- Overlapping Profile Image -->
                                    <div class="absolute -bottom-10 left-12">
                                        <img src="<?php echo asset('images/hero3.jpeg'); ?>" alt="Christin Jerre" class="w-20 h-20 rounded-full object-cover border-4 border-white shadow-lg">
                                    </div>
                                </div>
                                
                                <!-- Profile Details -->
                                <div class="mt-14 text-left pl-12">
                                    <div class="flex text-yellow-400 text-xs mb-2 gap-1">
                                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                    </div>
                                    <h4 class="font-bold text-gray-900 text-lg mb-0.5">Christin Jerre</h4>
                                    <p class="text-sm text-gray-500 font-medium">Graphic Designer</p>
                                </div>
                           </div>
                        </div>
                        
                         <!-- Testimonial 4 -->
                        <div class="swiper-slide h-auto pt-4">
                           <div class="group h-full">
                                <!-- Outer Box -->
                                <div class="bg-white border border-blue-100 rounded-2xl p-8 relative shadow-sm hover:shadow-md transition-shadow duration-300">
                                    <!-- Inner Grey Text Box -->
                                    <div class="bg-slate-50 border border-slate-100 rounded-xl p-8 text-left h-full flex flex-col justify-center">
                                        <p class="text-gray-600 text-base leading-relaxed font-medium italic">
                                            "Elevate HR Consultancy LLP helped us streamline our hiring process and find the right talent faster than we ever expected. Their proactive approach is amazing."
                                        </p>
                                    </div>

                                    <!-- Overlapping Profile Image -->
                                    <div class="absolute -bottom-10 left-12">
                                        <img src="<?php echo asset('images/hero1.jpg'); ?>" alt="Arjun K." class="w-20 h-20 rounded-full object-cover border-4 border-white shadow-lg">
                                    </div>
                                </div>
                                
                                <!-- Profile Details -->
                                <div class="mt-14 text-left pl-12">
                                    <div class="flex text-yellow-400 text-xs mb-2 gap-1">
                                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                    </div>
                                    <h4 class="font-bold text-gray-900 text-lg mb-0.5">Arjun K.</h4>
                                    <p class="text-sm text-gray-500 font-medium">React Developer</p>
                                </div>
                           </div>
                        </div>

                    </div>
                    <div class="swiper-pagination !bottom-0"></div>
                </div>
            </div>

            <!-- Right Column: Image (30% Width) -->
            <div class="lg:col-span-4 relative h-full min-h-[600px] hidden lg:block rounded-l-[3rem] overflow-hidden shadow-2xl group ml-auto w-full">
                <div class="absolute inset-0 bg-blue-900/10 group-hover:bg-transparent transition-colors duration-500 z-10"></div>
                <img src="<?php echo asset('images/testimonial.webp'); ?>" alt="Client Success" class="absolute inset-0 w-full h-full object-cover transform scale-100 group-hover:scale-105 transition-transform duration-700">
            </div>

        </div>
    </div>
</section>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<!-- Initialize Swiper -->
<script>
    var swiper = new Swiper(".testimonialSwiper", {
        slidesPerView: 1,
        spaceBetween: 40,
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
            dynamicBullets: true,
        },
        breakpoints: {
            640: {
                slidesPerView: 1,
                spaceBetween: 20,
            },
            768: {
                slidesPerView: 2,
                spaceBetween: 30,
            },
            1024: {
                slidesPerView: 2,
                spaceBetween: 40,
            },
        },
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },
    });
</script>
