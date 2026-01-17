<?php
/**
 * Admin Header - Redesigned
 * Elevate HR Consultancy LLP
 */

require_once '../config/config.php';
require_once '../includes/helpers.php';

// Enforce Login
requireLogin();

$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$username = $_SESSION['admin_username'] ?? 'Admin';

// Calculate Unread Count (Unified)
$db = getDB();
$unreadGeneral = $db->query("SELECT COUNT(*) as c FROM contact_submissions WHERE is_read = 0")->fetch_assoc()['c'];
// Assuming 'status' = 'new' is unread for applications
$unreadCareerResult = $db->query("SELECT COUNT(*) as c FROM applications WHERE status = 'new'");
// Check if table exists (safety, in case this runs before career script setup, though unlikely)
$unreadCareer = $unreadCareerResult ? $unreadCareerResult->fetch_assoc()['c'] : 0;
$totalUnread = $unreadGeneral + $unreadCareer;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Elevate HR</title>
    
    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind CSS (CDN for internal admin tool is acceptable) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        primary: '#1e40af', // Deep Blue
                        secondary: '#0f172a', // Slate 900
                    }
                }
            }
        }
    </script>
    
    <style>
        /* Custom Scrollbar for Sidebar */
        .sidebar-scroll::-webkit-scrollbar {
            width: 5px;
        }
        .sidebar-scroll::-webkit-scrollbar-track {
            background: #0f172a; 
        }
        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: #334155; 
            border-radius: 10px;
        }
        .sidebar-scroll::-webkit-scrollbar-thumb:hover {
            background: #475569; 
        }
        
        /* Table Styles Adjustment */
        .table-auto th { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 600; color: #64748b; background-color: #f8fafc; padding: 1rem 1.5rem; text-align: left; border-bottom: 1px solid #e2e8f0; }
        .table-auto td { padding: 1rem 1.5rem; border-bottom: 1px solid #f1f5f9; color: #334155; font-size: 0.9rem; }
        .table-auto tr:last-child td { border-bottom: none; }
        .table-auto tr:hover td { background-color: #f8fafc; }
    </style>
</head>
<body class="bg-slate-50 font-sans text-slate-800 antialiased flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <aside class="w-72 bg-slate-900 flex-shrink-0 flex flex-col h-full transition-all duration-300 transform md:translate-x-0 -translate-x-full fixed md:relative z-50" id="sidebar">
        
        <!-- Sidebar Header (Logo) -->
        <div class="h-20 flex items-center px-8 border-b border-slate-800/50">
            <a href="index.php" class="flex items-center gap-3 group">
                <!-- Use actual logo image if available, or icon fall back strictly as company logo representative -->
                <div class="w-8 h-8 rounded bg-white flex items-center justify-center p-1.5 shadow-lg group-hover:scale-105 transition-transform">
                    <img src="<?php echo asset('images/elevate.png'); ?>" alt="Logo" class="w-full h-full object-contain">
                </div>
                <div>
                   <span class="text-white font-bold text-lg tracking-tight block leading-none">Elevate HR</span>
                   <span class="text-slate-500 text-[10px] uppercase tracking-wider font-semibold">Admin Panel</span>
                </div>
            </a>
        </div>
        
        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto sidebar-scroll py-6 px-4 space-y-8">
            
            <!-- Group: Main -->
            <div>
                <h3 class="px-4 text-[11px] font-extrabold text-slate-500 uppercase tracking-widest mb-3">Dashboard</h3>
                <div class="space-y-1">
                    <a href="index.php" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 <?php echo $currentPage == 'index' ? 'bg-primary text-white shadow-lg shadow-blue-900/50' : 'text-slate-400 hover:bg-slate-800 hover:text-white'; ?>">
                        <i class="fas fa-th-large w-5 text-center"></i>
                        <span class="font-medium text-sm">Overview</span>
                    </a>
                    <a href="enquiries.php" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 <?php echo $currentPage == 'enquiries' ? 'bg-primary text-white shadow-lg shadow-blue-900/50' : 'text-slate-400 hover:bg-slate-800 hover:text-white'; ?>">
                        <div class="relative">
                            <i class="fas fa-inbox w-5 text-center"></i>
                            <?php if($totalUnread > 0): ?>
                             <span class="absolute -top-1 -right-1 w-2 h-2 bg-red-500 rounded-full border-2 border-slate-900"></span>
                            <?php endif; ?>
                        </div>
                        <span class="font-medium text-sm">Inbox & Applications</span>
                    </a>
                </div>
            </div>

            <!-- Group: Content -->
            <div>
                <h3 class="px-4 text-[11px] font-extrabold text-slate-500 uppercase tracking-widest mb-3">Content</h3>
                <div class="space-y-1">
                    <a href="services.php" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 <?php echo $currentPage == 'services' || $currentPage == 'edit-service' ? 'bg-primary text-white shadow-lg shadow-blue-900/50' : 'text-slate-400 hover:bg-slate-800 hover:text-white'; ?>">
                        <i class="fas fa-briefcase w-5 text-center"></i>
                        <span class="font-medium text-sm">Services</span>
                    </a>
                    <a href="industries.php" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 <?php echo $currentPage == 'industries' ? 'bg-primary text-white shadow-lg shadow-blue-900/50' : 'text-slate-400 hover:bg-slate-800 hover:text-white'; ?>">
                         <i class="fas fa-city w-5 text-center"></i>
                        <span class="font-medium text-sm">Industries</span>
                    </a>
                    <a href="edit-home.php" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 <?php echo $currentPage == 'edit-home' ? 'bg-primary text-white shadow-lg shadow-blue-900/50' : 'text-slate-400 hover:bg-slate-800 hover:text-white'; ?>">
                         <i class="fas fa-home w-5 text-center"></i>
                        <span class="font-medium text-sm">Homepage</span>
                    </a>
                    <a href="edit-about.php" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 <?php echo $currentPage == 'edit-about' ? 'bg-primary text-white shadow-lg shadow-blue-900/50' : 'text-slate-400 hover:bg-slate-800 hover:text-white'; ?>">
                         <i class="fas fa-info-circle w-5 text-center"></i>
                        <span class="font-medium text-sm">About Page</span>
                    </a>
                </div>
            </div>

            <!-- Group: System -->
            <div>
                <h3 class="px-4 text-[11px] font-extrabold text-slate-500 uppercase tracking-widest mb-3">System</h3>
                <div class="space-y-1">
                    <a href="settings.php" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 <?php echo $currentPage == 'settings' ? 'bg-primary text-white shadow-lg shadow-blue-900/50' : 'text-slate-400 hover:bg-slate-800 hover:text-white'; ?>">
                        <i class="fas fa-cog w-5 text-center"></i>
                        <span class="font-medium text-sm">Settings</span>
                    </a>
                     <a href="smtp-settings.php" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 <?php echo $currentPage == 'smtp-settings' ? 'bg-primary text-white shadow-lg shadow-blue-900/50' : 'text-slate-400 hover:bg-slate-800 hover:text-white'; ?>">
                        <i class="fas fa-envelope w-5 text-center"></i>
                        <span class="font-medium text-sm">SMTP Setup</span>
                    </a>
                     <a href="change-password.php" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 <?php echo $currentPage == 'change-password' ? 'bg-primary text-white shadow-lg shadow-blue-900/50' : 'text-slate-400 hover:bg-slate-800 hover:text-white'; ?>">
                        <i class="fas fa-key w-5 text-center"></i>
                        <span class="font-medium text-sm">Change Password</span>
                    </a>
                </div>
            </div>

        </nav>

        <!-- Sidebar Footer -->
        <div class="p-4 border-t border-slate-800/50">
            <a href="logout.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-red-400 hover:bg-red-500/10 hover:text-red-300 transition-all font-medium text-sm">
                <i class="fas fa-sign-out-alt w-5 text-center"></i>
                <span>Sign Out</span>
            </a>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col h-full overflow-hidden relative">
        
        <!-- Header -->
        <header class="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-8 z-20">
            <!-- Mobile Toggle -->
            <button onclick="document.getElementById('sidebar').classList.toggle('-translate-x-full')" class="md:hidden text-slate-500 hover:text-primary focus:outline-none">
                <i class="fas fa-bars text-xl"></i>
            </button>

            <!-- Breadcrumb / Page Title -->
            <div>
                <h2 class="text-xl font-bold text-slate-800 tracking-tight">
                    <?php 
                        $titles = [
                            'index' => 'Dashboard Overview',
                            'enquiries' => 'Inbox & Applications',
                            'view-enquiry' => 'Enquiry Details',
                            'services' => 'Manage Services',
                            'industries' => 'Manage Industries',
                            'edit-home' => 'Homepage Content',
                            'edit-about' => 'About Content',
                            'settings' => 'System Settings',
                            'smtp-settings' => 'SMTP Configuration',
                            'change-password' => 'Security Settings'
                        ];
                        echo $titles[$currentPage] ?? ucfirst($currentPage);
                    ?>
                </h2>
            </div>
            
            <!-- User Profile -->
            <div class="flex items-center gap-4">
                <a href="enquiries.php" class="relative w-10 h-10 rounded-full bg-white border border-slate-200 flex items-center justify-center text-slate-500 hover:text-primary hover:bg-slate-50 transition-colors mr-2">
                    <i class="fas fa-bell"></i>
                    <?php if($totalUnread > 0): ?>
                        <span class="absolute top-0 right-0 w-3 h-3 bg-red-500 rounded-full border-2 border-white"></span>
                    <?php endif; ?>
                </a>
                
                 <div class="hidden md:flex flex-col items-end">
                    <span class="text-sm font-bold text-slate-700"><?php echo e($username); ?></span>
                    <span class="text-xs text-slate-500">Administrator</span>
                </div>
                <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 border border-slate-200">
                    <i class="fas fa-user"></i>
                </div>
            </div>
        </header>

        <!-- Main Content Scrollable -->
        <main class="flex-1 overflow-y-auto p-8 z-10">
            <?php
            $flash = getFlashMessage();
            if ($flash): 
            ?>
            <div class="mb-6 p-4 rounded-xl border flex items-center gap-3 font-medium text-sm <?php echo $flash['type'] === 'success' ? 'bg-green-50 border-green-200 text-green-700' : 'bg-red-50 border-red-200 text-red-700'; ?>">
                <i class="fas <?php echo $flash['type'] === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle'; ?> text-lg"></i>
                <?php echo $flash['message']; ?>
            </div>
            <?php endif; ?>
