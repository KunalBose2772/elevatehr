<?php
/**
 * Career / Inquiry Form Section Partial
 */
?>
<!-- Career / Inquiry Section -->
<section class="py-16 bg-slate-50 relative overflow-hidden" id="career-form">
    <!-- Premium Background Patterns -->
    <div class="absolute inset-0 w-full h-full pointer-events-none">
        <!-- Soft Blue Gradient Base -->
        <div class="absolute inset-0 bg-gradient-to-br from-blue-50 via-white to-blue-50/50"></div>
        
        <!-- Geometric Grid Pattern -->
        <div class="absolute inset-0 opacity-[0.03]" 
             style="background-image: radial-gradient(#1e40af 1px, transparent 1px); background-size: 30px 30px;">
        </div>

        <!-- Abstract Shapes -->
        <svg class="absolute top-0 right-0 w-[800px] h-[800px] text-blue-100/40 transform translate-x-1/3 -translate-y-1/4" viewBox="0 0 100 100" fill="currentColor">
            <path d="M50 0 C77.6 0 100 22.4 100 50 C100 77.6 77.6 100 50 100 C22.4 100 0 77.6 0 50 C0 22.4 22.4 0 50 0 Z" />
        </svg>
        
        <svg class="absolute bottom-0 left-0 w-[600px] h-[600px] text-blue-50 transform -translate-x-1/3 translate-y-1/4" viewBox="0 0 100 100" fill="currentColor">
            <rect x="0" y="0" width="100" height="100" rx="20" transform="rotate(45 50 50)" />
        </svg>
    </div>

    <div class="container mx-auto px-6 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <!-- Image Collage (Left - Spans 5 cols) -->
            <div class="relative order-2 lg:order-1 lg:col-span-5">
                <div class="grid grid-cols-2 gap-4">
                    <!-- Column 1 -->
                    <div class="space-y-4 mt-8">
                        <div class="overflow-hidden rounded-t-[3rem] rounded-b-2xl shadow-2xl shadow-blue-900/10 group bg-white p-1">
                            <img src="<?php echo asset('images/hero1.jpg'); ?>" alt="Professional" class="w-full h-64 object-cover rounded-t-[2.8rem] rounded-b-xl transform group-hover:scale-105 transition-transform duration-700">
                        </div>
                        <div class="overflow-hidden rounded-2xl shadow-2xl shadow-blue-900/10 group bg-white p-1">
                            <img src="<?php echo asset('images/hero2.jpeg'); ?>" alt="Meeting" class="w-full h-48 object-cover rounded-xl transform group-hover:scale-105 transition-transform duration-700">
                        </div>
                    </div>
                    
                    <!-- Column 2 -->
                    <div class="space-y-4">
                        <div class="overflow-hidden rounded-2xl shadow-2xl shadow-blue-900/10 group bg-white p-1">
                            <img src="<?php echo asset('images/hero3.jpeg'); ?>" alt="Team" class="w-full h-48 object-cover rounded-xl transform group-hover:scale-105 transition-transform duration-700">
                        </div>
                        <div class="overflow-hidden rounded-b-[3rem] rounded-t-2xl shadow-2xl shadow-blue-900/10 group bg-white p-1">
                            <img src="<?php echo asset('images/hero2.jpeg'); ?>" alt="Office" class="w-full h-64 object-cover rounded-b-[2.8rem] rounded-t-xl transform group-hover:scale-105 transition-transform duration-700">
                        </div>
                    </div>
                </div>

                <!-- Floating Center Logo -->
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-24 h-24 bg-white rounded-full shadow-2xl flex items-center justify-center z-20 p-5 border border-blue-50">
                     <img src="<?php echo asset('images/elevate.png'); ?>" alt="Icon" class="w-full h-auto">
                </div>
            </div>

            <!-- Inquiry Form (Right - Spans 7 cols) -->
            <div class="relative order-1 lg:order-2 lg:col-span-7">
                <div class="bg-white/90 backdrop-blur-md rounded-3xl shadow-2xl border border-white/60 p-10 md:p-12 relative overflow-hidden">
                    <!-- Top accent line -->
                    <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-primary via-blue-500 to-blue-300"></div>

                    <!-- Ajax Message Container -->
                    <div id="inquiryFormMessage" class="hidden mb-6"></div>

                    <div id="inquiryFormContent">
                        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10">
                            <div>
                                <h2 class="text-3xl font-extrabold text-primary uppercase tracking-wide">Partner With Us</h2>
                                <p class="text-gray-500 text-sm mt-2 font-medium">Share your details and we'll connect shortly.</p>
                            </div>
                            <div class="hidden md:block">
                                <span class="inline-flex items-center px-4 py-1.5 rounded-full bg-blue-50 text-primary text-xs font-bold tracking-wide border border-blue-100">
                                    <i class="fas fa-bolt mr-2"></i> FAST RESPONSE
                                </span>
                            </div>
                        </div>

                        <form id="inquiryForm" action="<?php echo SITE_URL; ?>/submit-career.php" method="POST" enctype="multipart/form-data" class="space-y-6">
                            <input type="hidden" name="source" value="ajax">
                            <!-- Compact Grid -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Name Fields -->
                                <div class="space-y-2">
                                    <label class="text-xs font-bold text-gray-500 ml-1 uppercase tracking-wider">First Name</label>
                                    <input type="text" name="first_name" class="w-full px-5 py-3.5 rounded-xl bg-gray-50 border border-gray-200 focus:border-primary focus:ring-2 focus:ring-blue-100 outline-none transition-all text-sm font-medium" placeholder="John" required>
                                </div>
                                <div class="space-y-2">
                                    <label class="text-xs font-bold text-gray-500 ml-1 uppercase tracking-wider">Last Name</label>
                                    <input type="text" name="last_name" class="w-full px-5 py-3.5 rounded-xl bg-gray-50 border border-gray-200 focus:border-primary focus:ring-2 focus:ring-blue-100 outline-none transition-all text-sm font-medium" placeholder="Doe" required>
                                </div>

                                <!-- Contact Fields -->
                                <div class="space-y-2">
                                    <label class="text-xs font-bold text-gray-500 ml-1 uppercase tracking-wider">Email</label>
                                    <input type="email" name="email" class="w-full px-5 py-3.5 rounded-xl bg-gray-50 border border-gray-200 focus:border-primary focus:ring-2 focus:ring-blue-100 outline-none transition-all text-sm font-medium" placeholder="john@company.com" required>
                                </div>
                                <div class="space-y-2">
                                    <label class="text-xs font-bold text-gray-500 ml-1 uppercase tracking-wider">Phone</label>
                                    <input type="tel" name="phone" class="w-full px-5 py-3.5 rounded-xl bg-gray-50 border border-gray-200 focus:border-primary focus:ring-2 focus:ring-blue-100 outline-none transition-all text-sm font-medium" placeholder="+91 91356 44983" required>
                                </div>
                            </div>

                            <!-- Resume Upload (Compact Row) -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-center mt-4">
                                <div class="md:col-span-2 relative">
                                    <label class="flex items-center justify-center w-full px-6 py-3.5 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer hover:bg-blue-50/50 hover:border-primary transition-all group">
                                        <div class="flex items-center space-x-3">
                                            <div class="p-2 bg-blue-100 text-primary rounded-lg group-hover:scale-110 transition-transform shadow-sm">
                                                <i class="fas fa-cloud-upload-alt text-sm"></i>
                                            </div>
                                            <div class="text-left">
                                                <p class="text-sm font-bold text-gray-700 group-hover:text-primary transition-colors" id="inquiry-file-name">Upload Resume</p>
                                                <p class="text-[10px] uppercase font-semibold text-gray-400">PDF/DOCX (Max 5MB)</p>
                                            </div>
                                        </div>
                                        <input type="file" name="resume" class="hidden" accept=".pdf,.doc,.docx" required onchange="document.getElementById('inquiry-file-name').textContent = this.files[0] ? this.files[0].name : 'Upload Resume'">
                                    </label>
                                </div>
                                
                                <div class="md:col-span-1">
                                    <button type="submit" id="inquirySubmitBtn" class="w-full py-4 bg-primary text-white font-bold rounded-xl hover:bg-blue-800 shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all text-sm tracking-wide flex items-center justify-center gap-2">
                                        <span id="inquiryBtnText">SUBMIT</span>
                                        <span id="inquiryBtnLoading" class="hidden items-center gap-2">
                                            <i class="fas fa-spinner fa-spin"></i>
                                        </span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <script>
                    document.getElementById('inquiryForm').addEventListener('submit', function(e) {
                        e.preventDefault();
                        
                        const form = this;
                        const formData = new FormData(form);
                        const btn = document.getElementById('inquirySubmitBtn');
                        const text = document.getElementById('inquiryBtnText');
                        const loading = document.getElementById('inquiryBtnLoading');
                        const messageDiv = document.getElementById('inquiryFormMessage');
                        const contentDiv = document.getElementById('inquiryFormContent');
                        
                        btn.disabled = true;
                        text.classList.add('hidden');
                        loading.classList.remove('hidden');
                        loading.classList.add('flex');

                        fetch(form.action, {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                        .then(response => {
                            if (!response.ok) {
                                return response.text().then(text => {
                                    throw new Error('Server error (' + response.status + ').');
                                });
                            }
                            return response.json();
                        })
                        .then(data => {
                            if (data.status === 'success') {
                                messageDiv.className = 'p-8 text-center bg-green-50 rounded-2xl border border-green-100';
                                messageDiv.innerHTML = `
                                    <div class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <i class="fas fa-check text-2xl"></i>
                                    </div>
                                    <h3 class="text-xl font-bold text-gray-900 mb-2">Application Received!</h3>
                                    <p class="text-gray-600">Thank you for your interest. Our recruitment team will review your application and get back to you shortly.</p>
                                    <button onclick="location.reload()" class="mt-6 text-primary font-bold hover:underline text-sm">Submit another application</button>
                                `;
                                messageDiv.classList.remove('hidden');
                                contentDiv.classList.add('hidden');
                            } else {
                                throw new Error(data.message || 'Submission failed');
                            }
                        })
                        .catch(err => {
                            alert('Error: ' + err.message);
                            btn.disabled = false;
                            text.classList.remove('hidden');
                            loading.classList.add('hidden');
                        });
                    });
                    </script>
                </div>
            </div>

        </div>
    </div>
</section>
