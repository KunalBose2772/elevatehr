<?php
/**
 * Resume Upload Popup Partial
 */
?>
<div id="resume-popup" class="fixed inset-0 z-[100] hidden" role="dialog" aria-modal="true">
    <!-- Backdrop -->
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-[6px] transition-opacity opacity-0" id="resume-popup-backdrop"></div>
    
    <!-- Modal -->
    <div class="absolute inset-0 flex items-center justify-center p-4 sm:p-6">
        <!-- Main Container -->
        <div class="bg-white rounded-2xl md:rounded-[2rem] shadow-2xl w-full max-w-4xl overflow-hidden transform scale-95 opacity-0 transition-all duration-700 ease-out relative flex flex-col md:flex-row shadow-blue-900/20 max-h-[90vh] overflow-y-auto md:overflow-visible" id="resume-popup-content">
            
            <!-- Close Button -->
            <button onclick="closeResumePopup()" class="absolute top-3 right-3 md:top-5 md:right-5 z-30 w-8 h-8 flex items-center justify-center rounded-full bg-slate-100 hover:bg-slate-200 text-slate-400 hover:text-red-500 transition-all duration-300">
                <i class="fas fa-times text-sm md:text-base"></i>
            </button>

            <!-- Left: Image Section (Premium Blue Overlay) -->
            <div class="w-full md:w-5/12 relative hidden md:block">
                <img src="<?php echo asset('images/hero3.jpeg'); ?>" alt="Join Us" class="absolute inset-0 w-full h-full object-cover">
                <!-- Brand Gradient Overlay -->
                <div class="absolute inset-0 bg-gradient-to-tr from-blue-900/95 via-blue-900/80 to-blue-800/40 mix-blend-multiply"></div>
                
                <!-- Content Overlay -->
                <div class="absolute inset-0 flex flex-col justify-end p-10 z-10 text-white">
                    <div class="w-12 h-1 bg-white/30 mb-6 rounded-full"></div>
                    <p class="font-medium tracking-widest text-xs uppercase mb-3 text-blue-200">Career Opportunities</p>
                    <h3 class="text-3xl font-bold leading-tight mb-4 font-sans tracking-tight text-white drop-shadow-md">Elevate Your<br>Potential.</h3>
                    <p class="text-sm text-blue-50/90 leading-relaxed font-light">Join a network of top-tier professionals and let us find the perfect role for your expertise.</p>
                </div>
            </div>

            <!-- Right: Form Section -->
            <div class="w-full md:w-7/12 p-6 md:p-12 relative bg-white">
                <div class="mb-6 md:mb-8 pr-8">
                    <h2 class="text-xl md:text-2xl font-bold text-slate-900 mb-1 font-sans tracking-tight">Quick Resume Drop</h2>
                    <p class="text-slate-500 text-xs md:text-sm">Upload your resume and we'll match you with top employers.</p>
                </div>
                
                <div id="popupMessage" class="hidden mb-4 p-3 rounded-lg text-xs md:text-sm font-medium"></div>

                <form id="resumePopupForm" action="<?php echo SITE_URL; ?>/submit-career.php" method="POST" enctype="multipart/form-data" class="space-y-4 md:space-y-6">
                    <input type="hidden" name="source" value="ajax">
                    
                    <!-- Name -->
                    <div class="group relative">
                        <input type="text" name="name" required 
                               class="peer w-full border-b border-gray-200 py-2.5 md:py-3 text-slate-900 focus:border-blue-700 focus:outline-none placeholder-transparent bg-transparent transition-all font-medium text-sm md:text-base"
                               placeholder="Your Name">
                        <label class="absolute left-0 -top-3.5 text-[10px] md:text-xs font-bold text-slate-400 transition-all peer-placeholder-shown:text-sm md:peer-placeholder-shown:text-base peer-placeholder-shown:font-normal peer-placeholder-shown:text-slate-400 peer-placeholder-shown:top-2.5 md:peer-placeholder-shown:top-3 peer-focus:-top-3.5 peer-focus:text-[10px] md:peer-focus:text-xs peer-focus:font-bold peer-focus:text-blue-700">
                            Full Name
                        </label>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-8">
                        <!-- Phone -->
                        <div class="group relative">
                            <input type="tel" name="phone" required 
                                   class="peer w-full border-b border-gray-200 py-2.5 md:py-3 text-slate-900 focus:border-blue-700 focus:outline-none placeholder-transparent bg-transparent transition-all font-medium text-sm md:text-base"
                                   placeholder="Phone Number">
                            <label class="absolute left-0 -top-3.5 text-[10px] md:text-xs font-bold text-slate-400 transition-all peer-placeholder-shown:text-sm md:peer-placeholder-shown:text-base peer-placeholder-shown:font-normal peer-placeholder-shown:text-slate-400 peer-placeholder-shown:top-2.5 md:peer-placeholder-shown:top-3 peer-focus:-top-3.5 peer-focus:text-[10px] md:peer-focus:text-xs peer-focus:font-bold peer-focus:text-blue-700">
                                Phone
                            </label>
                        </div>

                        <!-- Email -->
                        <div class="group relative">
                            <input type="email" name="email" required 
                                   class="peer w-full border-b border-gray-200 py-2.5 md:py-3 text-slate-900 focus:border-blue-700 focus:outline-none placeholder-transparent bg-transparent transition-all font-medium text-sm md:text-base"
                                   placeholder="Email Address">
                            <label class="absolute left-0 -top-3.5 text-[10px] md:text-xs font-bold text-slate-400 transition-all peer-placeholder-shown:text-sm md:peer-placeholder-shown:text-base peer-placeholder-shown:font-normal peer-placeholder-shown:text-slate-400 peer-placeholder-shown:top-2.5 md:peer-placeholder-shown:top-3 peer-focus:-top-3.5 peer-focus:text-[10px] md:peer-focus:text-xs peer-focus:font-bold peer-focus:text-blue-700">
                                Email
                            </label>
                        </div>
                    </div>

                    <!-- File Upload -->
                    <div class="mt-4 md:mt-6">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 md:mb-3">Resume / CV</label>
                        <label class="flex items-center justify-center w-full px-4 py-6 md:py-8 border-2 border-dashed border-slate-200 rounded-xl cursor-pointer hover:bg-slate-50 hover:border-blue-400 transition-all group relative overflow-hidden">
                            <div class="text-center relative z-10">
                                <i class="fas fa-cloud-upload-alt text-slate-300 group-hover:text-blue-600 text-2xl md:text-3xl mb-2 md:mb-3 transition-colors duration-300"></i>
                                <span class="text-xs md:text-sm font-medium text-slate-600 group-hover:text-blue-800 block transition-colors" id="file-name-display">Tap to upload resume</span>
                                <span class="text-[10px] md:text-xs text-slate-400 mt-1 block">PDF, DOC (Max 5MB)</span>
                            </div>
                            <input type="file" name="resume" class="hidden" accept=".pdf,.doc,.docx" required onchange="updateFileName(this)">
                        </label>
                    </div>

                    <!-- Submit -->
                    <button type="submit" id="popupSubmitBtn" class="w-full py-3 md:py-4 bg-primary text-white font-bold rounded-xl shadow-lg shadow-blue-900/20 hover:shadow-xl hover:shadow-blue-900/30 hover:bg-blue-800 transform hover:-translate-y-0.5 transition-all duration-300 text-xs md:text-sm tracking-widest uppercase flex items-center justify-center gap-2 group">
                        <span id="popupBtnText">Submit Application</span>
                        <span id="popupBtnLoading" class="hidden items-center gap-2">
                             <i class="fas fa-spinner fa-spin"></i> Processing...
                        </span>
                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform" id="popupBtnIcon"></i>
                    </button>
                    
                    <div class="text-center pt-1 md:pt-2">
                         <span class="text-[10px] items-center justify-center text-slate-400 inline-flex gap-1">
                            <i class="fas fa-lock text-[8px]"></i> Confidential
                        </span>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Delay in milliseconds (5 seconds)
const POPUP_DELAY = 5000;
// Storage key
const POPUP_STORAGE_KEY = 'elevate_resume_popup_seen_v1';
// Cache duration in milliseconds (15 days)
const CACHE_DURATION = 15 * 24 * 60 * 60 * 1000;

document.addEventListener('DOMContentLoaded', function() {
    checkAndShowPopup();
    initPopupAjax();
});

function initPopupAjax() {
    const form = document.getElementById('resumePopupForm');
    if (!form) return;

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const btn = document.getElementById('popupSubmitBtn');
        const text = document.getElementById('popupBtnText');
        const loading = document.getElementById('popupBtnLoading');
        const icon = document.getElementById('popupBtnIcon');
        const messageDiv = document.getElementById('popupMessage');
        
        // UI states
        btn.disabled = true;
        text.classList.add('hidden');
        icon.classList.add('hidden');
        loading.classList.remove('hidden');
        loading.classList.add('flex');

        fetch(this.action, {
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
                messageDiv.className = 'mb-4 p-4 rounded-xl text-xs md:text-sm font-medium bg-green-50 text-green-700 border border-green-200 flex items-center gap-3';
                messageDiv.innerHTML = '<i class="fas fa-check-circle text-lg"></i> <div><p class="font-bold">Successfully Submitted!</p><p class="opacity-90">Thank you! Our team will review your resume.</p></div>';
                messageDiv.classList.remove('hidden');
                form.reset();
                document.getElementById('file-name-display').textContent = 'Tap to upload resume';
                
                // Close popup after delay
                setTimeout(() => {
                    closeResumePopup();
                }, 3000);
            } else {
                throw new Error(data.message || 'Submission failed');
            }
        })
        .catch(err => {
            messageDiv.className = 'mb-4 p-4 rounded-xl text-xs md:text-sm font-medium bg-red-50 text-red-700 border border-red-200 flex items-center gap-3';
            messageDiv.innerHTML = `<i class="fas fa-exclamation-circle text-lg"></i> <span>Error: ${err.message}</span>`;
            messageDiv.classList.remove('hidden');
        })
        .finally(() => {
            btn.disabled = false;
            text.classList.remove('hidden');
            icon.classList.remove('hidden');
            loading.classList.add('hidden');
            loading.classList.remove('flex');
        });
    });
}

function checkAndShowPopup() {
    const lastSeen = localStorage.getItem(POPUP_STORAGE_KEY);
    const now = new Date().getTime();

    // If never seen OR (now - lastSeen) > 15 days
    if (!lastSeen || (now - parseInt(lastSeen)) > CACHE_DURATION) {
        setTimeout(showResumePopup, POPUP_DELAY);
    }
}

function showResumePopup() {
    const popup = document.getElementById('resume-popup');
    const backdrop = document.getElementById('resume-popup-backdrop');
    const content = document.getElementById('resume-popup-content');
    
    popup.classList.remove('hidden');
    // Allow display:block to apply
    requestAnimationFrame(() => {
        backdrop.classList.remove('opacity-0');
        content.classList.remove('scale-95', 'opacity-0');
        content.classList.add('scale-100', 'opacity-100');
    });
    
    // Mark as seen with current timestamp
    localStorage.setItem(POPUP_STORAGE_KEY, new Date().getTime().toString());
}

function closeResumePopup() {
    const popup = document.getElementById('resume-popup');
    const backdrop = document.getElementById('resume-popup-backdrop');
    const content = document.getElementById('resume-popup-content');
    
    backdrop.classList.add('opacity-0');
    content.classList.remove('scale-100', 'opacity-100');
    content.classList.add('scale-95', 'opacity-0');
    
    setTimeout(() => {
        popup.classList.add('hidden');
    }, 500);
}

function updateFileName(input) {
    const display = document.getElementById('file-name-display');
    if (input.files && input.files[0]) {
        display.textContent = input.files[0].name;
        display.classList.add('text-indigo-600', 'font-medium');
    } else {
        display.textContent = 'Select File';
        display.classList.remove('text-indigo-600', 'font-medium');
    }
}

function handlePopupSubmit(event) {
    // Return true to allow normal form submission
    return true; 
}
</script>
