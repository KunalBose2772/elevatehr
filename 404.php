<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found | Elevate HR Consultancy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .float-animation { animation: float 3s ease-in-out infinite; }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
    </style>
</head>
<body class="gradient-bg min-h-screen flex items-center justify-center p-4">
    <div class="max-w-2xl w-full">
        <div class="bg-white rounded-3xl shadow-2xl p-12 text-center">
            <!-- 404 Icon -->
            <div class="float-animation mb-8">
                <div class="w-32 h-32 mx-auto bg-gradient-to-br from-blue-100 to-purple-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-search text-6xl text-blue-600"></i>
                </div>
            </div>
            
            <!-- Error Code -->
            <h1 class="text-8xl font-black text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-purple-600 mb-4">
                404
            </h1>
            
            <!-- Message -->
            <h2 class="text-3xl font-bold text-gray-800 mb-4">
                Page Not Found
            </h2>
            <p class="text-gray-600 text-lg mb-8 max-w-md mx-auto">
                Oops! The page you're looking for seems to have wandered off. Let's get you back on track.
            </p>
            
            <!-- Actions -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <a href="<?php echo defined('SITE_URL') ? SITE_URL : '/elevate'; ?>" 
                   class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-bold rounded-xl hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-300">
                    <i class="fas fa-home mr-2"></i>
                    Back to Homepage
                </a>
                <a href="<?php echo defined('SITE_URL') ? SITE_URL : '/elevate'; ?>/contact" 
                   class="inline-flex items-center px-8 py-4 bg-white border-2 border-gray-300 text-gray-700 font-bold rounded-xl hover:border-blue-600 hover:text-blue-600 transition-all duration-300">
                    <i class="fas fa-envelope mr-2"></i>
                    Contact Support
                </a>
            </div>
            
            <!-- Quick Links -->
            <div class="mt-12 pt-8 border-t border-gray-200">
                <p class="text-sm text-gray-500 mb-4 font-semibold">Quick Links:</p>
                <div class="flex flex-wrap gap-4 justify-center">
                    <a href="<?php echo defined('SITE_URL') ? SITE_URL : '/elevate'; ?>/services" class="text-blue-600 hover:underline text-sm font-medium">Services</a>
                    <span class="text-gray-300">|</span>
                    <a href="<?php echo defined('SITE_URL') ? SITE_URL : '/elevate'; ?>/about" class="text-blue-600 hover:underline text-sm font-medium">About Us</a>
                    <span class="text-gray-300">|</span>
                    <a href="<?php echo defined('SITE_URL') ? SITE_URL : '/elevate'; ?>/industries" class="text-blue-600 hover:underline text-sm font-medium">Industries</a>
                    <span class="text-gray-300">|</span>
                    <a href="<?php echo defined('SITE_URL') ? SITE_URL : '/elevate'; ?>/contact" class="text-blue-600 hover:underline text-sm font-medium">Contact</a>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="text-center mt-8 text-white">
            <p class="text-sm opacity-90">
                &copy; <?php echo date('Y'); ?> Elevate HR Consultancy LLP. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>
