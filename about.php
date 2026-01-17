<?php
/**
 * About Us Page
 * Elevate HR Consultancy LLP
 */

require_once 'config/config.php';
require_once 'includes/helpers.php';

// Get Home Page Content (reusing for "About" text if needed, or we can add specific about content later)
$db = getDB();
$homeQuery = "SELECT * FROM home_content LIMIT 1";
$homeResult = $db->query($homeQuery);
$homeContent = $homeResult->fetch_assoc() ?: [];

// Page Metadata
$pageTitle = "About Us";
$pageSubtitle = "We are a team of passionate HR professionals dedicated to connecting talent with opportunity and driving organizational success.";
require_once 'includes/header.php';

// 1. Page Header
$backgroundImage = asset('images/hero3.jpeg');
include 'partials/page-header.php';
?>

<?php 
// 2. Main About Content (Reuse Partial)
include 'partials/section-about.php';
?>

<!-- Mission & Vision Cards -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <!-- Mission -->
            <div class="bg-blue-50/50 rounded-3xl p-10 border border-blue-100 flex gap-6 hover:shadow-xl transition-shadow duration-300">
                <div class="w-16 h-16 rounded-2xl bg-blue-600 text-white flex items-center justify-center shrink-0 shadow-lg text-2xl">
                    <i class="fas fa-rocket"></i>
                </div>
                <div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Our Mission</h3>
                    <p class="text-gray-600 leading-relaxed">
                        To empower businesses by providing exceptional human resource solutions that drive growth, efficiency, and innovation, while offering candidates meaningful career opportunities that align with their aspirations.
                    </p>
                </div>
            </div>

             <!-- Vision -->
             <div class="bg-indigo-50/50 rounded-3xl p-10 border border-indigo-100 flex gap-6 hover:shadow-xl transition-shadow duration-300">
                <div class="w-16 h-16 rounded-2xl bg-indigo-600 text-white flex items-center justify-center shrink-0 shadow-lg text-2xl">
                    <i class="fas fa-eye"></i>
                </div>
                <div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Our Vision</h3>
                    <p class="text-gray-600 leading-relaxed">
                        To be the most trusted and preferred global partner in HR consultancy, recognized for our commitment to excellence, integrity, and transformative workforce strategies.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php 
// 3. Stats/Metrics (Reuse Partial)
include 'partials/section-metrics.php'; 

// 4. Core Values (New Custom Section for About Page)
?>
<section class="py-24 bg-gray-900 text-white relative overflow-hidden">
    <!-- Abstract Background Shapes -->
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-blue-600/20 rounded-full blur-3xl opacity-30 mix-blend-screen pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-purple-600/20 rounded-full blur-3xl opacity-30 mix-blend-screen pointer-events-none"></div>
    
    <div class="container mx-auto px-6 relative z-10">
        <div class="text-center mb-20 max-w-3xl mx-auto">
            <span class="inline-block py-1 px-3 rounded-full bg-blue-500/10 border border-blue-500/20 text-blue-300 text-xs font-bold tracking-widest uppercase mb-4 backdrop-blur-sm">
                Our Culture
            </span>
            <h2 class="text-4xl md:text-5xl font-bold mb-6 text-white tracking-tight">
                Driven by <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-purple-400">Values</span>
            </h2>
            <p class="text-gray-400 text-lg md:text-xl font-light leading-relaxed">
                The core principles that shape our interactions, define our decisions, and drive our success.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Value 1: Integrity -->
            <div class="group relative bg-white/5 border border-white/10 p-8 rounded-2xl hover:bg-white/10 transition-all duration-300 hover:-translate-y-2">
                <div class="absolute inset-x-0 -top-px h-px bg-gradient-to-r from-transparent via-blue-500/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                
                <div class="w-14 h-14 rounded-xl bg-blue-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 text-blue-400 group-hover:text-blue-300">
                    <i class="fas fa-handshake text-2xl"></i>
                </div>
                
                <h3 class="text-xl font-bold mb-3 text-white group-hover:text-blue-200 transition-colors">Integrity</h3>
                <p class="text-gray-400 text-sm leading-relaxed border-t border-white/5 pt-4 mt-2">
                    We operate with absolute honesty and transparency in all our dealings, building trust with every interaction.
                </p>
            </div>

            <!-- Value 2: Excellence -->
            <div class="group relative bg-white/5 border border-white/10 p-8 rounded-2xl hover:bg-white/10 transition-all duration-300 hover:-translate-y-2">
                <div class="absolute inset-x-0 -top-px h-px bg-gradient-to-r from-transparent via-purple-500/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                
                <div class="w-14 h-14 rounded-xl bg-purple-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 text-purple-400 group-hover:text-purple-300">
                    <i class="fas fa-star text-2xl"></i>
                </div>
                
                <h3 class="text-xl font-bold mb-3 text-white group-hover:text-purple-200 transition-colors">Excellence</h3>
                <p class="text-gray-400 text-sm leading-relaxed border-t border-white/5 pt-4 mt-2">
                    We relentlessly strive for the highest quality in every placement, project, and partnership we undertake.
                </p>
            </div>

            <!-- Value 3: People First -->
            <div class="group relative bg-white/5 border border-white/10 p-8 rounded-2xl hover:bg-white/10 transition-all duration-300 hover:-translate-y-2">
                <div class="absolute inset-x-0 -top-px h-px bg-gradient-to-r from-transparent via-emerald-500/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                
                <div class="w-14 h-14 rounded-xl bg-emerald-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 text-emerald-400 group-hover:text-emerald-300">
                    <i class="fas fa-users text-2xl"></i>
                </div>
                
                <h3 class="text-xl font-bold mb-3 text-white group-hover:text-emerald-200 transition-colors">People First</h3>
                <p class="text-gray-400 text-sm leading-relaxed border-t border-white/5 pt-4 mt-2">
                    We value human potential above all else, treating every candidate and client with dignity and respect.
                </p>
            </div>

            <!-- Value 4: Innovation -->
            <div class="group relative bg-white/5 border border-white/10 p-8 rounded-2xl hover:bg-white/10 transition-all duration-300 hover:-translate-y-2">
                <div class="absolute inset-x-0 -top-px h-px bg-gradient-to-r from-transparent via-amber-500/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                
                <div class="w-14 h-14 rounded-xl bg-amber-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 text-amber-400 group-hover:text-amber-300">
                    <i class="fas fa-lightbulb text-2xl"></i>
                </div>
                
                <h3 class="text-xl font-bold mb-3 text-white group-hover:text-amber-200 transition-colors">Innovation</h3>
                <p class="text-gray-400 text-sm leading-relaxed border-t border-white/5 pt-4 mt-2">
                    We minimize complexity by embracing new technologies and modern methods to solve HR challenges.
                </p>
            </div>
        </div>
    </div>
</section>

<?php
// 5. Compliance 
include 'partials/section-compliance.php'; 

// 6. Final CTA
include 'partials/section-cta.php'; 

require_once 'includes/footer.php'; 
?>
