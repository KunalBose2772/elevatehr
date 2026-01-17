<?php
/**
 * Contact Page
 * Elevate HR Consultancy LLP
 */

require_once 'config/config.php';
require_once 'includes/helpers.php';

// Page Metadata
$pageTitle = "Contact Us";
$pageSubtitle = "Ready to transform your workforce? Get in touch with our expert team today.";
require_once 'includes/header.php';

// 1. Page Header
$backgroundImage = asset('images/hero1.jpg');
include 'partials/page-header.php';

// Check for success message (simple version)
$success = isset($_GET['success']);
?>

<section class="py-20 bg-white relative">
     <!-- Decorative Elements -->
    <div class="absolute top-0 right-0 w-1/3 h-full bg-slate-50 z-0 hidden lg:block"></div>

    <div class="container mx-auto px-6 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
            
            <!-- Left Column: Contact Info -->
            <div class="space-y-12">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-6">Let's Start a Conversation</h2>
                    <p class="text-gray-600 text-lg leading-relaxed">
                        Whether you are a company looking for top talent or a candidate seeking your next career move, we are here to help you achieve your goals.
                    </p>
                </div>

                <div class="space-y-8">
                     <!-- Phone -->
                    <div class="flex items-start gap-6">
                        <div class="w-14 h-14 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 shrink-0 text-xl">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">Call Us</h3>
                            <p class="text-gray-600 mb-1">We are available Mon-Fri, 9am - 6pm</p>
                            <a href="tel:+919135644983" class="text-xl font-bold text-blue-600 hover:text-blue-800 transition-colors">+91 91356 44983</a>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="flex items-start gap-6">
                         <div class="w-14 h-14 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 shrink-0 text-xl">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">Email Us</h3>
                            <p class="text-gray-600 mb-1">For general inquiries and support</p>
                            <a href="mailto:info@elevate-hrservices.com" class="text-xl font-bold text-blue-600 hover:text-blue-800 transition-colors">info@elevate-hrservices.com</a>
                        </div>
                    </div>

                    <!-- Address -->
                    <!-- <div class="flex items-start gap-6">
                         <div class="w-14 h-14 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 shrink-0 text-xl">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">Visit Our Office</h3>
                            <p class="text-gray-600 leading-relaxed max-w-xs">
                                123 Business Park, Sector 62,<br>
                                Noida, Uttar Pradesh, India - 201301
                            </p>
                             <a href="#" class="inline-flex items-center text-sm font-bold text-blue-600 mt-3 hover:underline">
                                Get Directions <i class="fas fa-arrow-right ml-2 text-xs"></i>
                            </a>
                        </div>
                    </div> -->
                </div>

                <!-- Map (Embed) -->
                <!-- <div class="rounded-2xl overflow-hidden shadow-lg border border-gray-200 h-64 mt-8 relative">
                     <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d224345.8396700445!2d77.06889984999999!3d28.527582!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390cfd5b347eb62d%3A0x52c2b7494e204dce!2sNew%20Delhi%2C%20Delhi!5e0!3m2!1sen!2sin!4v1709140000000!5m2!1sen!2sin" 
                             width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div> -->
            </div>

            <!-- Right Column: Form -->
            <div class="bg-white rounded-3xl p-8 md:p-10 shadow-2xl border border-gray-100 lg:mt-0 mt-8 relative">
                 <?php if($success): ?>
                    <div class="bg-green-50 border border-green-200 text-green-700 px-6 py-4 rounded-xl mb-6 flex items-center gap-3">
                        <i class="fas fa-check-circle text-xl"></i>
                        <div>
                            <p class="font-bold">Message Sent!</p>
                            <p class="text-sm">Thank you for contacting us. We will get back to you shortly.</p>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Success/Error Message (Ajax) -->
                <div id="formMessage" class="hidden mb-6"></div>

                <h3 class="text-2xl font-bold text-gray-900 mb-6">Send us a Message</h3>
                
                <form id="contactForm" action="submit-contact.php" method="POST" class="space-y-6">
                    <input type="hidden" name="source" value="ajax">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-gray-500 uppercase tracking-wider">Your Name *</label>
                            <input type="text" name="name" class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition-all" required placeholder="John Doe">
                        </div>
                        <div class="space-y-2">
                             <label class="text-xs font-bold text-gray-500 uppercase tracking-wider">Phone Number *</label>
                            <input type="tel" name="phone" class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition-all" required placeholder="+91...">
                        </div>
                    </div>

                    <div class="space-y-2">
                         <label class="text-xs font-bold text-gray-500 uppercase tracking-wider">Email Address *</label>
                        <input type="email" name="email" class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition-all" required placeholder="john@example.com">
                    </div>

                    <div class="space-y-2">
                         <label class="text-xs font-bold text-gray-500 uppercase tracking-wider">Subject</label>
                         <select name="subject" class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition-all cursor-pointer">
                            <option value="General Inquiry">General Inquiry</option>
                            <option value="Hiring Services">I'm looking to hire</option>
                            <option value="Job Application">I'm looking for a job</option>
                            <option value="Partnership">Partnership Opportunities</option>
                            <option value="Other">Other</option>
                         </select>
                    </div>

                    <div class="space-y-2">
                         <label class="text-xs font-bold text-gray-500 uppercase tracking-wider">Message *</label>
                        <textarea name="message" rows="5" class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition-all resize-none" required placeholder="How can we help you?"></textarea>
                    </div>

                    <button type="submit" id="submitBtn" class="w-full py-4 bg-primary text-white font-bold rounded-lg hover:bg-blue-800 shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all text-sm tracking-wide">
                        <span id="btnText">SEND MESSAGE</span>
                        <span id="btnLoading" class="hidden">
                            <i class="fas fa-spinner fa-spin mr-2"></i> SENDING...
                        </span>
                    </button>
                </form>

                <script>
                document.getElementById('contactForm').addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const form = this;
                    const formData = new FormData(form);
                    const submitBtn = document.getElementById('submitBtn');
                    const btnText = document.getElementById('btnText');
                    const btnLoading = document.getElementById('btnLoading');
                    const messageDiv = document.getElementById('formMessage');
                    
                    // Disable button and show loading
                    submitBtn.disabled = true;
                    btnText.classList.add('hidden');
                    btnLoading.classList.remove('hidden');
                    
                    fetch('submit-contact.php', {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => {
                        if (!response.ok) {
                            return response.text().then(text => {
                                throw new Error('Server error (' + response.status + '). Check console for details.');
                            });
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.status === 'success') {
                            // Show success message
                            messageDiv.className = 'bg-green-50 border border-green-200 text-green-700 px-6 py-4 rounded-xl mb-6 flex items-center gap-3';
                            messageDiv.innerHTML = `
                                <i class="fas fa-check-circle text-xl"></i>
                                <div>
                                    <p class="font-bold">Message Sent Successfully!</p>
                                    <p class="text-sm">Thank you for contacting us. We'll get back to you shortly.</p>
                                </div>
                            `;
                            messageDiv.classList.remove('hidden');
                            
                            // Reset form
                            form.reset();
                            
                            // Scroll to message
                            messageDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            
                            // Hide message after 5 seconds
                            setTimeout(() => {
                                messageDiv.classList.add('hidden');
                            }, 5000);
                        } else {
                            throw new Error(data.message || 'Submission failed');
                        }
                    })
                    .catch(error => {
                        // Show error message
                        messageDiv.className = 'bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-xl mb-6 flex items-center gap-3';
                        messageDiv.innerHTML = `
                            <i class="fas fa-exclamation-circle text-xl"></i>
                            <div>
                                <p class="font-bold">Error!</p>
                                <p class="text-sm">Something went wrong. Please try again.</p>
                            </div>
                        `;
                        messageDiv.classList.remove('hidden');
                    })
                    .finally(() => {
                        // Re-enable button
                        submitBtn.disabled = false;
                        btnText.classList.remove('hidden');
                        btnLoading.classList.add('hidden');
                    });
                });
                </script>
            </div>
        </div>
    </div>
</section>

<?php 
// 2. FAQ (Reuse)
include 'partials/section-faq.php'; 

require_once 'includes/footer.php'; 
?>
