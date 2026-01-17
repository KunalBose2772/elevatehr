<?php
/**
 * Compliance Section Partial
 */
?>
<!-- Compliance & Ethics Statement -->
<section class="py-24 bg-slate-50 relative overflow-hidden">
    <!-- Decorative Elements -->
    <div class="absolute top-0 right-0 w-64 h-64 bg-blue-100 rounded-bl-full opacity-50 z-0"></div>
    <div class="absolute bottom-0 left-0 w-64 h-64 bg-green-50 rounded-tr-full opacity-50 z-0"></div>

    <div class="container mx-auto px-6 relative z-10">
        <!-- Header -->
        <div class="text-center mb-16 max-w-2xl mx-auto">
            <span class="text-blue-600 font-bold tracking-wider uppercase text-xs mb-3 block">Corporate Assurance</span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-6">
                <?php 
                if (!empty($homeContent['compliance_title'])) {
                    // Fix double encoding issue by decoding first
                    echo e(htmlspecialchars_decode($homeContent['compliance_title']));
                } else {
                    echo 'Unwavering Commitment to <span class="text-blue-600">Compliance & Ethics</span>';
                }
                ?>
            </h2>
            <p class="text-gray-500 text-lg">
                <?php echo !empty($homeContent['compliance_intro']) ? nl2br(e($homeContent['compliance_intro'])) : 'Setting the benchmark for integrity, transparency, and legal adherence in the innovative workforce solutions industry.'; ?>
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-left">
            
            <!-- Card 1: Ethical Hiring -->
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                <div class="w-14 h-14 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600 mb-6 group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
                    <i class="fas fa-balance-scale text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Ethical Hiring</h3>
                <p class="text-gray-600 leading-relaxed text-sm">
                    We adhere to the highest standards of fairness and equality. Our recruitment processes are designed to eliminate bias, ensuring that every candidate is evaluated solely on merit.
                </p>
            </div>

            <!-- Card 2: Legal Compliance -->
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                <div class="w-14 h-14 rounded-xl bg-green-50 flex items-center justify-center text-green-600 mb-6 group-hover:bg-green-600 group-hover:text-white transition-colors duration-300">
                    <i class="fas fa-gavel text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Legal Compliance</h3>
                <p class="text-gray-600 leading-relaxed text-sm">
                    Our operations are strictly governed by local and international labor laws. From statutory benefits to contract adherence, we ensure 100% compliance, protecting both clients and candidates.
                </p>
            </div>

            <!-- Card 3: Transparent HR Practices -->
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                <div class="w-14 h-14 rounded-xl bg-purple-50 flex items-center justify-center text-purple-600 mb-6 group-hover:bg-purple-600 group-hover:text-white transition-colors duration-300">
                    <i class="fas fa-file-contract text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Transparent Practices</h3>
                <p class="text-gray-600 leading-relaxed text-sm">
                    Trust is built on transparency. We maintain open lines of communication regarding policies, fees, and processes. No hidden clauses, no ambiguity—just honest professional partnerships.
                </p>
            </div>

        </div>
    </div>
</section>
