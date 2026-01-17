<?php
/**
 * Header Component
 * Elevate HR Consultancy LLP
 */

// Get current page for active nav
$currentPage = getCurrentPage();
$seoMeta = getSEOMeta($currentPage);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <!-- SEO Meta Tags -->
    <title><?php echo e($seoMeta['meta_title'] ?? SITE_NAME); ?></title>
    <meta name="description" content="<?php echo e($seoMeta['meta_description'] ?? ''); ?>">
    <?php if (!empty($seoMeta['meta_keywords'])): ?>
    <meta name="keywords" content="<?php echo e($seoMeta['meta_keywords']); ?>">
    <?php endif; ?>
    <meta name="author" content="<?php echo e(getSiteSetting('meta_author', 'Elevate HR Consultancy LLP')); ?>">
    <meta name="publisher" content="<?php echo e(getSiteSetting('meta_publisher', 'Elevate HR Consultancy LLP')); ?>">
    <meta name="robots" content="<?php echo e(getSiteSetting('meta_robots', 'index, follow')); ?>">
    
    <!-- Google Site Verification -->
    <?php $googleVerification = getSiteSetting('google_site_verification'); ?>
    <?php if (!empty($googleVerification)): ?>
    <meta name="google-site-verification" content="<?php echo e($googleVerification); ?>">
    <?php endif; ?>
    
    <!-- Canonical URL -->
    <?php if (getSiteSetting('canonical_url_enabled', '1') === '1'): ?>
    <?php 
        // Fix canonical URL - avoid duplicate segments
        $canonicalUrl = SITE_URL;
        if ($currentPage && $currentPage !== 'home' && $currentPage !== 'index.php') {
            $canonicalUrl .= '/' . $currentPage;
        }
        $canonicalUrl = rtrim($canonicalUrl, '/'); // Remove trailing slash
    ?>
    <link rel="canonical" href="<?php echo e($canonicalUrl); ?>">
    <?php endif; ?>
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:site_name" content="<?php echo e(getSiteSetting('og_site_name', SITE_NAME)); ?>">
    <meta property="og:title" content="<?php echo e($seoMeta['og_title'] ?? $seoMeta['meta_title'] ?? SITE_NAME); ?>">
    <meta property="og:description" content="<?php echo e($seoMeta['og_description'] ?? $seoMeta['meta_description'] ?? ''); ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo e(SITE_URL . '/' . $currentPage); ?>">
    <?php if (!empty($seoMeta['og_image'])): ?>
    <meta property="og:image" content="<?php echo e(upload($seoMeta['og_image'])); ?>">
    <?php else: ?>
    <meta property="og:image" content="<?php echo asset('images/elevate.png'); ?>">
    <?php endif; ?>
    <meta property="og:locale" content="en_US">
    
    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="<?php echo e(getSiteSetting('twitter_card', 'summary_large_image')); ?>">
    <meta name="twitter:site" content="<?php echo e(getSiteSetting('twitter_site', '@elevate')); ?>">
    <meta name="twitter:title" content="<?php echo e($seoMeta['og_title'] ?? $seoMeta['meta_title'] ?? SITE_NAME); ?>">
    <meta name="twitter:description" content="<?php echo e($seoMeta['og_description'] ?? $seoMeta['meta_description'] ?? ''); ?>">
    <?php if (!empty($seoMeta['og_image'])): ?>
    <meta name="twitter:image" content="<?php echo e(upload($seoMeta['og_image'])); ?>">
    <?php else: ?>
    <meta name="twitter:image" content="<?php echo asset('images/elevate.png'); ?>">
    <?php endif; ?>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?php echo asset('images/favicon.ico'); ?>">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Stylesheets -->
    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">
    <link rel="stylesheet" href="<?php echo asset('css/header.css'); ?>">
    <link rel="stylesheet" href="<?php echo asset('css/footer.css'); ?>">
    <link rel="stylesheet" href="<?php echo asset('css/pages.css'); ?>">
    
    <!-- Google Tag Manager -->
    <?php $gtmId = getSiteSetting('google_tag_manager_id'); ?>
    <?php if (!empty($gtmId)): ?>
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','<?php echo e($gtmId); ?>');</script>
    <?php endif; ?>
    
    <!-- Google Analytics -->
    <?php $gaId = getSiteSetting('google_analytics_id'); ?>
    <?php if (!empty($gaId)): ?>
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo e($gaId); ?>"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '<?php echo e($gaId); ?>');
    </script>
    <?php endif; ?>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1e40af',
                        secondary: '#0f172a',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    container: {
                        center: true,
                        padding: '2rem',
                        screens: {
                            sm: '640px',
                            md: '768px',
                            lg: '1024px',
                            xl: '1280px',
                            '2xl': '1400px', // Wider container for boxed feel
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Structured Data (JSON-LD) -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Organization",
      "name": "<?php echo SITE_NAME; ?>",
      "alternateName": "Elevate HR",
      "url": "<?php echo SITE_URL; ?>",
      "logo": "<?php echo asset('images/elevate.png'); ?>",
      "description": "Professional HR Consultancy Services - Recruitment, Payroll, Compliance, and HR Solutions",
      "email": "<?php echo SITE_EMAIL; ?>",
      "telephone": "+91-91356-44983",
      "address": {
        "@type": "PostalAddress",
        "addressCountry": "IN",
        "addressLocality": "India"
      },
      "contactPoint": [{
        "@type": "ContactPoint",
        "telephone": "+91-91356-44983",
        "contactType": "customer service",
        "email": "<?php echo SITE_EMAIL; ?>",
        "availableLanguage": ["English", "Hindi"]
      }],
      "sameAs": [
        "https://linkedin.com/company/elevate",
        "https://twitter.com/elevate",
        "https://facebook.com/elevate"
      ]
    }
    </script>
</head>
<body>
    <?php
    // Simple check for home to determine if we start transparent
    $isHome = ($currentPage === 'home' || $currentPage === '' || $currentPage === 'index.php');
    ?>
    
    <!-- Header -->
    <header id="site-header" class="fixed top-0 w-full z-50 transition-all duration-300 <?php echo $isHome ? 'bg-transparent text-white' : 'bg-white text-gray-900 shadow-md'; ?>">
        <div class="container mx-auto px-6 h-20 flex items-center justify-between">
            
            <!-- Logo -->
            <a href="<?php echo SITE_URL; ?>" class="flex items-center gap-3 group" title="Elevate HR Consultancy LLP - Home">
                <img src="<?php echo asset('images/elevate.png'); ?>" alt="Elevate HR Consultancy LLP Logo" title="Elevate HR - Professional HR Solutions" class="<?php echo $isHome ? 'brightness-0 invert' : ''; ?> transition-all duration-300 h-14 w-auto" id="header-logo">
            </a>

            <!-- Desktop Nav -->
            <nav class="hidden md:flex items-center gap-6">
                <a href="<?php echo SITE_URL; ?>" class="text-sm font-medium hover:text-primary transition-colors" title="Home - Elevate HR Consultancy">Home</a>
                <a href="<?php echo SITE_URL; ?>/about" class="text-sm font-medium hover:text-primary transition-colors" title="About Us - Learn More About Elevate HR">About Us</a>
                <a href="<?php echo SITE_URL; ?>/services" class="text-sm font-medium hover:text-primary transition-colors" title="Our Services - HR Solutions & Recruitment">Services</a>
                <a href="<?php echo SITE_URL; ?>/industries" class="text-sm font-medium hover:text-primary transition-colors" title="Industries We Serve - Specialized HR Solutions">Industries</a>
                
                <!-- Social Icons (Visible on Scroll) -->
                <div id="header-socials" class="hidden items-center gap-4 border-l border-gray-300 pl-6 ml-2 transition-all duration-300">
                    <a href="#" class="text-gray-600 hover:text-primary transition-colors"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" class="text-gray-600 hover:text-primary transition-colors"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-gray-600 hover:text-primary transition-colors"><i class="fab fa-instagram"></i></a>
                </div>

                <a href="<?php echo SITE_URL; ?>/contact" id="header-contact-btn" 
                   class="px-6 py-2.5 rounded-lg text-sm font-bold transition-all shadow-lg transform hover:-translate-y-0.5 ml-2 border border-primary
                   bg-primary text-white hover:bg-white hover:text-primary">
                   Contact Us
                </a>
            </nav>

            <!-- Mobile Menu Button -->
            <button class="md:hidden text-2xl focus:outline-none" id="mobile-menu-btn">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </header>

    <!-- Mobile Menu Overlay -->
    <div id="mobile-menu-overlay" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-[60] opacity-0 pointer-events-none transition-opacity duration-300 md:hidden"></div>
    
    <!-- Mobile Menu Sidebar -->
    <div id="mobile-menu-sidebar" class="fixed top-0 right-0 w-[85%] max-w-[320px] h-full bg-white z-[70] transform translate-x-full transition-transform duration-300 shadow-2xl flex flex-col md:hidden font-sans">
        
        <!-- Header -->
        <div class="p-6 flex justify-between items-center border-b border-gray-100 bg-gray-50/50">
            <span class="text-lg font-bold text-secondary tracking-tight">Menu</span>
            <button id="close-menu-btn" class="w-8 h-8 flex items-center justify-center rounded-full bg-white text-gray-400 hover:text-red-500 hover:bg-red-50 transition-all shadow-sm border border-gray-200">
                <i class="fas fa-times text-sm"></i>
            </button>
        </div>

        <!-- Scrollable Links -->
        <nav class="flex-1 overflow-y-auto py-6 px-4 space-y-1">
            <a href="<?php echo SITE_URL; ?>" class="block px-4 py-3 text-base font-medium text-gray-700 hover:text-primary hover:bg-blue-50/50 rounded-xl transition-all flex items-center gap-3">
                <i class="fas fa-home w-5 text-center text-gray-400"></i> Home
            </a>
            <a href="<?php echo SITE_URL; ?>/about" class="block px-4 py-3 text-base font-medium text-gray-700 hover:text-primary hover:bg-blue-50/50 rounded-xl transition-all flex items-center gap-3">
                <i class="fas fa-info-circle w-5 text-center text-gray-400"></i> About Us
            </a>
            <a href="<?php echo SITE_URL; ?>/services" class="block px-4 py-3 text-base font-medium text-gray-700 hover:text-primary hover:bg-blue-50/50 rounded-xl transition-all flex items-center gap-3">
                <i class="fas fa-briefcase w-5 text-center text-gray-400"></i> Services
            </a>
            <a href="<?php echo SITE_URL; ?>/industries" class="block px-4 py-3 text-base font-medium text-gray-700 hover:text-primary hover:bg-blue-50/50 rounded-xl transition-all flex items-center gap-3">
                <i class="fas fa-industry w-5 text-center text-gray-400"></i> Industries
            </a>
            <a href="<?php echo SITE_URL; ?>/contact" class="block px-4 py-3 text-base font-medium text-gray-700 hover:text-primary hover:bg-blue-50/50 rounded-xl transition-all flex items-center gap-3">
                <i class="fas fa-envelope w-5 text-center text-gray-400"></i> Contact
            </a>
        </nav>

        <!-- Footer / Socials -->
        <div class="p-6 bg-gray-50 border-t border-gray-100">
            <div class="mb-6">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3 text-center">Connect With Us</p>
                <div class="flex gap-4 justify-center">
                    <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full bg-white text-gray-600 hover:bg-blue-600 hover:text-white border border-gray-200 shadow-sm transition-all duration-300">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                    <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full bg-white text-gray-600 hover:bg-blue-400 hover:text-white border border-gray-200 shadow-sm transition-all duration-300">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full bg-white text-gray-600 hover:bg-pink-600 hover:text-white border border-gray-200 shadow-sm transition-all duration-300">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full bg-white text-gray-600 hover:bg-blue-800 hover:text-white border border-gray-200 shadow-sm transition-all duration-300">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                </div>
            </div>
            
            <a href="mailto:info@elevate-hrservices.com" class="block w-full py-3.5 bg-secondary text-white text-center rounded-xl font-semibold shadow-lg hover:bg-primary transition-colors text-sm">
                <i class="fas fa-paper-plane mr-2"></i> info@elevate-hrservices.com
            </a>
        </div>
    </div>

    <!-- Main Content Wrapper -->
    <!-- We remove ALL automatic margins. We will handle spacing per-page via CSS if needed. 
         The detailed hero slides will take absolute positioning control. -->
    <main class="w-full">
