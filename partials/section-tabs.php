<?php
/**
 * Modern Day Staffing / Tabs Section Partial
 */
?>
<!-- Modern Day Staffing Agency Section -->
<section class="py-24 relative overflow-hidden bg-cover bg-no-repeat bg-center" style="background-image: url('<?php echo asset('images/bg.png'); ?>');">
    <!-- Overlay -->
    <div class="absolute inset-0 bg-white/20"></div>

    <div class="container mx-auto px-6 relative z-10">
        <!-- Header -->
        <div class="text-center mb-12">
            <span class="text-blue-600 font-bold tracking-wider uppercase text-sm mb-2 block">Welcome to Elevate</span>
            <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-8">Modern Day Staffing Agency</h2>
            
            <!-- Tabs Navigation -->
            <div class="inline-flex bg-white rounded-full p-1.5 shadow-lg border border-gray-100 relative">
                <button onclick="switchProcessTab('talents')" id="tab-btn-talents" class="px-8 py-3 rounded-full text-sm font-bold transition-all duration-300 flex items-center gap-2 bg-primary text-white shadow-md">
                    <i class="far fa-user"></i> For Talents
                </button>
                <button onclick="switchProcessTab('business')" id="tab-btn-business" class="px-8 py-3 rounded-full text-sm font-bold transition-all duration-300 flex items-center gap-2 text-gray-500 hover:text-gray-900">
                    <i class="fas fa-briefcase"></i> For Business
                </button>
            </div>
        </div>

        <!-- Tab Content: Talents -->
        <div id="tab-content-talents" class="process-tab-content transition-all duration-500 opacity-100 translate-y-0">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <!-- Text Content -->
                <div class="space-y-8">
                    <div>
                        <h3 class="text-3xl font-bold text-gray-900 mb-4 leading-tight">
                            Smart Talent Solutions Backed by <span class="text-primary">12+ years</span> of Expertise
                        </h3>
                        <p class="text-gray-600 text-lg leading-relaxed">
                            Elevate HR Consultancy delivers end-to-end recruitment services to help you build high-performing teams with speed and precision.
                        </p>
                    </div>

                    <!-- Features Grid -->
                    <div class="grid grid-cols-2 gap-6">
                        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                            <div class="w-12 h-12 rounded-full bg-blue-50 flex items-center justify-center text-primary text-xl mb-4">
                                <i class="fas fa-bolt"></i>
                            </div>
                            <h4 class="font-bold text-gray-900 mb-1">Fast Processing</h4>
                            <span class="text-xs text-gray-500 font-medium">Quick Turnaround</span>
                        </div>
                        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                            <div class="w-12 h-12 rounded-full bg-blue-50 flex items-center justify-center text-primary text-xl mb-4">
                                <i class="fas fa-heart"></i>
                            </div>
                            <h4 class="font-bold text-gray-900 mb-1">Users Love Us</h4>
                            <span class="text-xs text-gray-500 font-medium">Top Rated</span>
                        </div>
                        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                            <div class="w-12 h-12 rounded-full bg-blue-50 flex items-center justify-center text-primary text-xl mb-4">
                                <i class="fas fa-crown"></i>
                            </div>
                            <h4 class="font-bold text-gray-900 mb-1">Market Leader</h4>
                            <span class="text-xs text-gray-500 font-medium">Proven Success</span>
                        </div>
                        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                            <div class="w-12 h-12 rounded-full bg-blue-50 flex items-center justify-center text-primary text-xl mb-4">
                                <i class="fas fa-headset"></i>
                            </div>
                            <h4 class="font-bold text-gray-900 mb-1">Best Support</h4>
                            <span class="text-xs text-gray-500 font-medium">24/7 Assistance</span>
                        </div>
                    </div>
                </div>

                <!-- Image Collage -->
                <div class="relative">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-4 mt-12">
                             <img src="<?php echo asset('images/hero1.jpg'); ?>" class="rounded-2xl shadow-xl w-full h-64 object-cover transform hover:scale-105 transition-transform duration-500 hover:rotate-2">
                        </div>
                        <div class="space-y-4">
                            <!-- Support Badge -->
                            <div class="bg-white p-4 rounded-2xl shadow-lg border border-gray-100 flex items-center gap-3 animate-pulse">
                                <div class="w-10 h-10 rounded-full bg-green-500 flex items-center justify-center text-white">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div>
                                    <p class="text-[10px] text-gray-500 font-bold uppercase">Online Support</p>
                                    <p class="text-sm font-bold text-gray-900">+91 91356 44983</p>
                                </div>
                            </div>
                            <img src="<?php echo asset('images/hero2.jpeg'); ?>" class="rounded-2xl shadow-xl w-full h-64 object-cover transform hover:scale-105 transition-transform duration-500 hover:-rotate-2">
                        </div>
                    </div>
                    
                    <!-- Floating Experience Badge -->
                    <div class="absolute bottom-10 left-10 bg-secondary text-white p-6 rounded-full shadow-2xl border-4 border-white flex flex-col items-center justify-center w-32 h-32 text-center transform hover:scale-110 transition-transform">
                        <span class="text-3xl font-extrabold block leading-none">12+</span>
                        <span class="text-[10px] uppercase font-bold tracking-wider mt-1">Years of<br>Experience</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab Content: Business -->
        <div id="tab-content-business" class="process-tab-content hidden opacity-0 translate-y-4 transition-all duration-500">
             <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <!-- Text Content -->
                <div class="space-y-8">
                    <div>
                        <h3 class="text-3xl font-bold text-gray-900 mb-4 leading-tight">
                            An Award Winning Hiring Agency for <span class="text-primary">12 years</span>
                        </h3>
                        <p class="text-gray-600 text-lg leading-relaxed">
                            Voted the fastest solution to implement the easiest to administer your employee & business needs efficiently and effectively.
                        </p>
                    </div>

                    <!-- Features Grid -->
                    <div class="grid grid-cols-2 gap-6">
                        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                            <div class="w-12 h-12 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-600 text-xl mb-4">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <h4 class="font-bold text-gray-900 mb-1">Quality Hire</h4>
                            <span class="text-xs text-gray-500 font-medium">Vetted Candidates</span>
                        </div>
                        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                            <div class="w-12 h-12 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-600 text-xl mb-4">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <h4 class="font-bold text-gray-900 mb-1">Scalable</h4>
                            <span class="text-xs text-gray-500 font-medium">Growth Ready</span>
                        </div>
                        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                            <div class="w-12 h-12 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-600 text-xl mb-4">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <h4 class="font-bold text-gray-900 mb-1">Compliant</h4>
                            <span class="text-xs text-gray-500 font-medium">100% Legal</span>
                        </div>
                        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                            <div class="w-12 h-12 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-600 text-xl mb-4">
                                <i class="fas fa-clock"></i>
                            </div>
                            <h4 class="font-bold text-gray-900 mb-1">Time Saver</h4>
                            <span class="text-xs text-gray-500 font-medium">Efficient Process</span>
                        </div>
                    </div>
                </div>

                <!-- Image Collage (Mirrored Layout for Variety) -->
                <div class="relative">
                    <div class="grid grid-cols-2 gap-4">
                         <div class="space-y-4">
                            <!-- Support Badge -->
                            <div class="bg-white p-4 rounded-2xl shadow-lg border border-gray-100 flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-indigo-500 flex items-center justify-center text-white">
                                    <i class="fas fa-briefcase"></i>
                                </div>
                                <div>
                                    <p class="text-[10px] text-gray-500 font-bold uppercase">Hiring Support</p>
                                    <p class="text-sm font-bold text-gray-900">Expert Team</p>
                                </div>
                            </div>
                            <img src="<?php echo asset('images/hero3.jpeg'); ?>" class="rounded-2xl shadow-xl w-full h-64 object-cover transform hover:scale-105 transition-transform duration-500 hover:-rotate-2">
                        </div>
                        <div class="space-y-4 mt-12">
                             <img src="<?php echo asset('images/hero1.jpg'); ?>" class="rounded-2xl shadow-xl w-full h-64 object-cover transform hover:scale-105 transition-transform duration-500 hover:rotate-2">
                        </div>
                    </div>
                    
                    <!-- Floating Experience Badge -->
                    <div class="absolute bottom-10 right-10 bg-indigo-900 text-white p-6 rounded-full shadow-2xl border-4 border-white flex flex-col items-center justify-center w-32 h-32 text-center transform hover:scale-110 transition-transform">
                        <span class="text-3xl font-extrabold block leading-none">12+</span>
                        <span class="text-[10px] uppercase font-bold tracking-wider mt-1">Years of<br>Service</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<script>
function switchProcessTab(tabName) {
    // Buttons
    const btnTalents = document.getElementById('tab-btn-talents');
    const btnBusiness = document.getElementById('tab-btn-business');
    
    // Content
    const contentTalents = document.getElementById('tab-content-talents');
    const contentBusiness = document.getElementById('tab-content-business');
    
    // Classes for Active vs Inactive State
    const activeBtnClasses = ['bg-primary', 'text-white', 'shadow-md'];
    const inactiveBtnClasses = ['text-gray-500', 'hover:text-gray-900'];
    
    // Reset all
    btnTalents.classList.remove(...activeBtnClasses);
    btnTalents.classList.add(...inactiveBtnClasses);
    
    btnBusiness.classList.remove(...activeBtnClasses);
    btnBusiness.classList.add(...inactiveBtnClasses);
    
    contentTalents.classList.add('hidden', 'opacity-0', 'translate-y-4');
    contentBusiness.classList.add('hidden', 'opacity-0', 'translate-y-4');
    contentTalents.classList.remove('opacity-100', 'translate-y-0');
    contentBusiness.classList.remove('opacity-100', 'translate-y-0');
    
    // Activate selected
    if (tabName === 'talents') {
        btnTalents.classList.add(...activeBtnClasses);
        btnTalents.classList.remove(...inactiveBtnClasses);
        
        contentTalents.classList.remove('hidden');
        // Small delay to allow display:block to apply before transition
        setTimeout(() => {
            contentTalents.classList.remove('opacity-0', 'translate-y-4');
            contentTalents.classList.add('opacity-100', 'translate-y-0');
        }, 20);
        
    } else {
        btnBusiness.classList.add(...activeBtnClasses);
        btnBusiness.classList.remove(...inactiveBtnClasses);
        
        contentBusiness.classList.remove('hidden');
        setTimeout(() => {
            contentBusiness.classList.remove('opacity-0', 'translate-y-4');
            contentBusiness.classList.add('opacity-100', 'translate-y-0');
        }, 20);
    }
}
</script>
