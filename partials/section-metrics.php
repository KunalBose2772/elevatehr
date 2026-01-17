<?php
/**
 * Metrics / Trust Section
 * Premium Design with Sliding Background & Glassmorphism
 * Compact & Animated
 */

// Helper to parse number and suffix for animation
function parseMetric($value) {
    // Extract the very first numeric sequence
    preg_match('/^([\d\.,]+)/', $value, $numberMatches);
    $number = isset($numberMatches[1]) ? str_replace(',', '', $numberMatches[1]) : 0;
    
    // For the suffix, simpler approach: just 'h' or '+' based on context or strip the rest?
    // Let's try to intelligently extract.
    // If it's "24-48 Hrs", we want "Hrs".
    // If it's "8,500+", we want "+".
    
    // Remove the number we found from the string
    $rest = trim(str_replace($numberMatches[0] ?? '', '', $value));
    
    // If the rest starts with '-', remove the range part (e.g. "-48")
    if (strpos($rest, '-') === 0) {
        $rest = preg_replace('/^-\s*[\d\.,]+/', '', $rest);
    }
    
    // Clean up
    $suffix = trim($rest);
    
    return [
        'number' => $number,
        'suffix' => $suffix,
        'original' => $value
    ];
}

$metrics = [
    [
        'value' => !empty($homeContent['metric_candidates']) ? $homeContent['metric_candidates'] : '8,500+',
        'label' => 'Candidates Placed',
        'color' => 'from-white to-blue-200',
        'decor' => 'bg-blue-500/20'
    ],
    [
        'value' => !empty($homeContent['metric_clients']) ? $homeContent['metric_clients'] : '150+',
        'label' => 'Client Companies',
        'color' => 'from-white to-blue-200',
        'decor' => 'bg-purple-500/20'
    ],
    [
        'value' => !empty($homeContent['metric_industries']) ? $homeContent['metric_industries'] : '12+',
        'label' => 'Industries Served',
        'color' => 'from-white to-blue-200',
        'decor' => 'bg-emerald-500/20'
    ],
    [
        // Explicitly set default to 24h to avoid range issues if DB is empty
        'value' => !empty($homeContent['metric_turnaround']) ? $homeContent['metric_turnaround'] : '24h',
        'label' => 'Turnaround Time',
        'color' => 'from-white to-blue-200',
        'decor' => 'bg-amber-500/20'
    ]
];
?>
<section class="relative py-12 md:py-16 overflow-hidden" id="metrics-section">
    <!-- Background Slider -->
    <div class="absolute inset-0 w-full h-full -z-10 bg-gray-900">
        <div class="metrics-slider w-full h-full relative">
            <div class="metrics-slide absolute inset-0 w-full h-full opacity-0 transition-opacity duration-1000 ease-in-out active">
                <img src="assets/images/hero1.jpg" alt="Background 1" class="w-full h-full object-cover">
            </div>
            <div class="metrics-slide absolute inset-0 w-full h-full opacity-0 transition-opacity duration-1000 ease-in-out">
                <img src="assets/images/hero2.jpeg" alt="Background 2" class="w-full h-full object-cover">
            </div>
            <div class="metrics-slide absolute inset-0 w-full h-full opacity-0 transition-opacity duration-1000 ease-in-out">
                <img src="assets/images/hero3.jpeg" alt="Background 3" class="w-full h-full object-cover">
            </div>
            <div class="metrics-slide absolute inset-0 w-full h-full opacity-0 transition-opacity duration-1000 ease-in-out">
                <img src="assets/images/hero4.jpg" alt="Background 4" class="w-full h-full object-cover">
            </div>
        </div>
        <!-- Dark Overlay -->
        <div class="absolute inset-0 bg-black/75 backdrop-blur-[1px]"></div>
    </div>

    <div class="container mx-auto px-6 relative z-10">
        <!-- Header -->
        <div class="text-center mb-10 max-w-3xl mx-auto">
            <span class="inline-block py-0.5 px-2 rounded-full bg-blue-500/20 border border-blue-400/30 text-blue-300 text-[10px] font-bold tracking-widest uppercase mb-3 backdrop-blur-sm">
                Our Impact
            </span>
            <h2 class="text-2xl md:text-3xl font-bold text-white mb-3">
                <?php echo !empty($homeContent['section_trust_title']) ? e($homeContent['section_trust_title']) : 'Delivering Excellence at Scale'; ?>
            </h2>
            <p class="text-gray-400 text-sm md:text-base font-light max-w-2xl mx-auto">
                Empowering businesses with world-class HR solutions backed by proven numbers.
            </p>
        </div>

        <!-- Metrics Grid -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
            <?php foreach ($metrics as $metric): 
                $parsed = parseMetric($metric['value']);
            ?>
            <!-- Metric Card -->
            <div class="group relative p-5 rounded-xl bg-white/5 border border-white/10 backdrop-blur-md overflow-hidden hover:bg-white/10 transition-all duration-300 hover:-translate-y-1 shadow-lg">
                <!-- Hover Gradient Line -->
                <div class="absolute top-0 left-0 w-full h-0.5 bg-gradient-to-r from-transparent via-blue-500 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                
                <div class="relative z-10 text-center">
                    <div class="flex items-center justify-center text-3xl md:text-4xl font-black text-transparent bg-clip-text bg-gradient-to-br <?php echo $metric['color']; ?> mb-1">
                        <span class="counter" data-target="<?php echo $parsed['number']; ?>">0</span>
                        <span class="text-2xl md:text-3xl ml-0.5"><?php echo $parsed['suffix']; ?></span>
                    </div>
                    <div class="h-px w-8 bg-white/20 mx-auto my-3 group-hover:w-16 group-hover:bg-blue-400/50 transition-all duration-300"></div>
                    <p class="text-[10px] md:text-xs font-bold text-blue-200 uppercase tracking-widest"><?php echo $metric['label']; ?></p>
                </div>
                
                <!-- Decorative Glow -->
                <div class="absolute -bottom-4 -right-4 w-16 h-16 <?php echo $metric['decor']; ?> rounded-full blur-xl group-hover:scale-150 transition-transform duration-500"></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <style>
        .metrics-slide.active { opacity: 1; }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Background Slider
            const mSlides = document.querySelectorAll('.metrics-slide');
            if (mSlides.length > 0) {
                let mCurrentSlide = 0;
                setInterval(() => {
                    mSlides[mCurrentSlide].classList.remove('active');
                    mCurrentSlide = (mCurrentSlide + 1) % mSlides.length;
                    mSlides[mCurrentSlide].classList.add('active');
                }, 4000);
            }

            // Number Counter Animation
            const counters = document.querySelectorAll('.counter');
            const speed = 200; // The lower the slower

            const animateCounters = () => {
                counters.forEach(counter => {
                    const updateCount = () => {
                        const target = +counter.getAttribute('data-target');
                        const count = +counter.innerText;
                        
                        // Lower inc for float numbers
                        const isFloat = target % 1 !== 0; 
                        const inc = target / speed;

                        if (count < target) {
                            if(isFloat) {
                                counter.innerText = (count + inc).toFixed(1);
                            } else {
                                counter.innerText = Math.ceil(count + inc);
                            }
                            setTimeout(updateCount, 20);
                        } else {
                            counter.innerText = target;
                        }
                    };
                    updateCount();
                });
            };

            // Intersection Observer to trigger animation when in view
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        animateCounters();
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.5 });

            const section = document.getElementById('metrics-section');
            if (section) {
                observer.observe(section);
            }
        });
    </script>
</section>
