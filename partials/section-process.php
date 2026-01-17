<?php
/**
 * Process / How We Work Section Partial
 */
?>
<!-- Process Section (How We Work) -->
<section class="py-24 relative overflow-hidden" style="background-image: url('<?php echo asset('images/texture.webp'); ?>'); background-repeat: repeat;">
    <!-- Overlay: Reduced opacity to allow texture to show through -->
    <div class="absolute inset-0 bg-white/20"></div>

    <div class="container mx-auto px-6 relative z-10">
        <!-- Header -->
        <div class="text-center mb-20 max-w-3xl mx-auto">
            <span class="text-blue-600 font-extrabold tracking-widest uppercase text-xs mb-3 block">Our Process</span>
            <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-6">How We Work</h2>
            <p class="text-gray-600 text-lg leading-relaxed">
                We believe in trust and transparency. Our streamlined process ensures we find the perfect match for both candidates and companies.
            </p>
        </div>

        <!-- Process Steps -->
        <div class="relative">
            <!-- Connecting Line (Desktop) -->
            <div class="hidden md:block absolute top-12 left-0 w-full h-1 bg-gradient-to-r from-blue-100 via-blue-200 to-blue-100 rounded-full z-0"></div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 md:gap-8">
                
                <!-- Step 1: Requirement Analysis -->
                <div class="relative z-10 group">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-24 h-24 rounded-full bg-white border-4 border-blue-100 shadow-lg flex items-center justify-center mb-8 relative group-hover:scale-110 transition-transform duration-500 ease-out">
                            <div class="absolute inset-0 bg-blue-50 rounded-full transform scale-0 group-hover:scale-100 transition-transform duration-500"></div>
                            <i class="fas fa-clipboard-list text-3xl text-blue-600 relative z-10"></i>
                            <div class="absolute -top-3 -right-3 w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-sm border-2 border-white">1</div>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-blue-600 transition-colors">Requirement Analysis</h3>
                        <p class="text-sm text-gray-500 leading-relaxed px-2">
                            We start by understanding your specific needs, organizational culture, and the technical skills required for the role.
                        </p>
                    </div>
                </div>

                <!-- Step 2: Talent Sourcing -->
                <div class="relative z-10 group">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-24 h-24 rounded-full bg-white border-4 border-blue-100 shadow-lg flex items-center justify-center mb-8 relative group-hover:scale-110 transition-transform duration-500 ease-out">
                            <div class="absolute inset-0 bg-blue-50 rounded-full transform scale-0 group-hover:scale-100 transition-transform duration-500"></div>
                            <i class="fas fa-network-wired text-3xl text-blue-600 relative z-10"></i>
                            <div class="absolute -top-3 -right-3 w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-sm border-2 border-white">2</div>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-blue-600 transition-colors">Talent Sourcing</h3>
                        <p class="text-sm text-gray-500 leading-relaxed px-2">
                            Using our extensive database and networks, we identify potential candidates who match your criteria.
                        </p>
                    </div>
                </div>

                <!-- Step 3: Screening & Shortlisting -->
                <div class="relative z-10 group">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-24 h-24 rounded-full bg-white border-4 border-blue-100 shadow-lg flex items-center justify-center mb-8 relative group-hover:scale-110 transition-transform duration-500 ease-out">
                            <div class="absolute inset-0 bg-blue-50 rounded-full transform scale-0 group-hover:scale-100 transition-transform duration-500"></div>
                            <i class="fas fa-user-check text-3xl text-blue-600 relative z-10"></i>
                            <div class="absolute -top-3 -right-3 w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-sm border-2 border-white">3</div>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-blue-600 transition-colors">Screening & Shortlisting</h3>
                        <p class="text-sm text-gray-500 leading-relaxed px-2">
                            We conduct rigorous interviews and skill assessments to shortlist only the most qualified candidates.
                        </p>
                    </div>
                </div>

                <!-- Step 4: Deployment & Support -->
                <div class="relative z-10 group">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-24 h-24 rounded-full bg-white border-4 border-green-100 shadow-lg flex items-center justify-center mb-8 relative group-hover:scale-110 transition-transform duration-500 ease-out">
                            <div class="absolute inset-0 bg-green-50 rounded-full transform scale-0 group-hover:scale-100 transition-transform duration-500"></div>
                            <i class="fas fa-handshake text-3xl text-green-600 relative z-10"></i>
                            <div class="absolute -top-3 -right-3 w-8 h-8 rounded-full bg-green-600 text-white flex items-center justify-center font-bold text-sm border-2 border-white">4</div>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-green-600 transition-colors">Deployment & Support</h3>
                        <p class="text-sm text-gray-500 leading-relaxed px-2">
                            We assist with onboarding and provide continuous support to ensure long-term success.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
