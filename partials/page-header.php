<?php
/**
 * Page Header Partial
 * 
 * Variables expected:
 * $pageTitle (string) - Title of the page
 * $pageSubtitle (string) - Subtitle of the page (Optional)
 * $backgroundImage (string) - URL of the background image (Optional)
 */

$bgImage = $backgroundImage ?? asset('images/hero1.jpg');
?>
<section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
    <!-- Background Image -->
    <div class="absolute inset-0 bg-cover bg-center bg-no-repeat fixed-bg" 
         style="background-image: url('<?php echo $bgImage; ?>');">
    </div>
    
    <!-- Dark Overlay -->
    <div class="absolute inset-0 bg-slate-900/80"></div>

    <!-- Decorative Elements -->
    <div class="absolute top-0 right-0 w-full h-full overflow-hidden pointer-events-none">
         <div class="absolute -top-24 -right-24 w-96 h-96 bg-blue-500/20 rounded-full blur-3xl mix-blend-screen"></div>
         <div class="absolute bottom-0 left-0 w-64 h-64 bg-indigo-500/20 rounded-full blur-2xl mix-blend-screen"></div>
    </div>

    <div class="container mx-auto px-6 relative z-10 text-center">
        <!-- Breadcrumbs (Simple) -->
        <nav class="flex justify-center mb-6" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3 bg-white/5 backdrop-blur-sm px-4 py-2 rounded-full border border-white/10">
                <li class="inline-flex items-center">
                    <a href="<?php echo SITE_URL; ?>" class="inline-flex items-center text-xs font-medium text-gray-300 hover:text-white transition-colors">
                        <i class="fas fa-home mr-2"></i>
                        Home
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-500 text-[10px] mx-1"></i>
                        <span class="ml-1 text-xs font-bold text-blue-400 md:ml-2"><?php echo $pageTitle; ?></span>
                    </div>
                </li>
            </ol>
        </nav>

        <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-white mb-6 tracking-tight leading-tight">
            <?php echo $pageTitle; ?>
        </h1>
        
        <?php if (!empty($pageSubtitle)): ?>
        <p class="text-lg md:text-xl text-gray-300 max-w-2xl mx-auto leading-relaxed font-light">
            <?php echo $pageSubtitle; ?>
        </p>
        <?php endif; ?>
    </div>
</section>
