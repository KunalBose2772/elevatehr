<?php
/**
 * FAQ Section Partial
 */
?>
<!-- FAQ Section -->
<section class="py-24 bg-white border-t border-gray-100">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            <!-- Header Column -->
            <div class="lg:col-span-4">
                <span class="text-blue-600 font-bold tracking-wider uppercase text-sm mb-3 block">Common Queries</span>
                <h2 class="text-4xl font-extrabold text-gray-900 mb-6 leading-tight">
                    <?php 
                    if (!empty($homeContent['faq_intro_title'])) {
                        echo e($homeContent['faq_intro_title']);
                    } else {
                        echo 'Frequently Asked <br> <span class="text-blue-600">Questions</span>';
                    }
                    ?>
                </h2>
                <p class="text-gray-500 text-lg mb-8">
                    <?php echo !empty($homeContent['faq_intro_text']) ? nl2br(e($homeContent['faq_intro_text'])) : 'Everything you need to know about our recruitment process, compliance standards, and workforce solutions.'; ?>
                </p>
                <a href="<?php echo SITE_URL; ?>/contact" class="text-blue-600 font-bold hover:text-blue-800 transition-colors inline-flex items-center gap-2">
                    Have more questions? Contact us <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <!-- Accordion Column -->
            <div class="lg:col-span-8">
                <div class="space-y-4">
                    <!-- FAQ Item 1 -->
                    <div class="border border-gray-100 rounded-xl overflow-hidden hover:border-blue-100 transition-colors">
                        <button onclick="toggleFaq(this)" class="w-full px-8 py-6 text-left bg-white flex items-center justify-between group">
                            <span class="font-bold text-gray-900 text-lg group-hover:text-blue-600 transition-colors">How quickly can you fill a position?</span>
                            <span class="material-icons transform transition-transform duration-300 text-gray-400 group-hover:text-blue-600">
                                <i class="fas fa-chevron-down"></i>
                            </span>
                        </button>
                        <div class="hidden bg-slate-50 px-8 py-6 text-gray-600 leading-relaxed border-t border-gray-100">
                            Our turnaround time typically ranges from 24 to 48 hours for initial candidate shortlisting, depending on the complexity of the role. We prioritize speed without compromising on quality.
                        </div>
                    </div>

                    <!-- FAQ Item 2 -->
                    <div class="border border-gray-100 rounded-xl overflow-hidden hover:border-blue-100 transition-colors">
                        <button onclick="toggleFaq(this)" class="w-full px-8 py-6 text-left bg-white flex items-center justify-between group">
                            <span class="font-bold text-gray-900 text-lg group-hover:text-blue-600 transition-colors">Do you handle compliance for contract staff?</span>
                            <span class="material-icons transform transition-transform duration-300 text-gray-400 group-hover:text-blue-600">
                                <i class="fas fa-chevron-down"></i>
                            </span>
                        </button>
                        <div class="hidden bg-slate-50 px-8 py-6 text-gray-600 leading-relaxed border-t border-gray-100">
                            Yes, absolutely. We manage 100% of the statutory compliance (PF, ESIC, Tax) for all contract staffing deployments, ensuring you are fully protected from legal liabilities.
                        </div>
                    </div>

                    <!-- FAQ Item 3 -->
                    <div class="border border-gray-100 rounded-xl overflow-hidden hover:border-blue-100 transition-colors">
                        <button onclick="toggleFaq(this)" class="w-full px-8 py-6 text-left bg-white flex items-center justify-between group">
                            <span class="font-bold text-gray-900 text-lg group-hover:text-blue-600 transition-colors">What industries do you specialize in?</span>
                            <span class="material-icons transform transition-transform duration-300 text-gray-400 group-hover:text-blue-600">
                                <i class="fas fa-chevron-down"></i>
                            </span>
                        </button>
                        <div class="hidden bg-slate-50 px-8 py-6 text-gray-600 leading-relaxed border-t border-gray-100">
                            We have specialized teams for IT/Tech, Manufacturing, Healthcare, Retail, and BFSI sectors. This domain expertise allows us to understand technical requirements better than generalist agencies.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function toggleFaq(button) {
    const content = button.nextElementSibling;
    const icon = button.querySelector('.material-icons');
    
    // Close other open faqs
    const allContents = document.querySelectorAll('.hidden'); 
    // This simple logic might close others, but let's just toggle current for simplicity
    
    if (content.classList.contains('hidden')) {
        content.classList.remove('hidden');
        icon.classList.add('rotate-180');
        button.classList.add('bg-gray-50');
    } else {
        content.classList.add('hidden');
        icon.classList.remove('rotate-180');
        button.classList.remove('bg-gray-50');
    }
}
</script>
