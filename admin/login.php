<?php
/**
 * Admin Login - Redesigned
 * Elevate HR Consultancy LLP
 */

require_once '../config/config.php';
require_once '../includes/helpers.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect('index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    } else {
        $db = getDB();
        $stmt = $db->prepare("SELECT id, username, password FROM admin_users WHERE username = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                // Login Success
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_username'] = $user['username'];
                // Clean output buffer to ensure redirect headers work if needed
                ob_clean();
                
                // Update last login
                $updateStmt = $db->prepare("UPDATE admin_users SET last_login = NOW() WHERE id = ?");
                $updateStmt->bind_param("i", $user['id']);
                $updateStmt->execute();
                
                redirect('index.php');
            } else {
                $error = 'Invalid credentials. Please try again.';
            }
        } else {
            $error = 'Account not found.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Elevate HR</title>
    <!-- Tailwind CSS (CDN for admin usage is fine) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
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
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 h-screen w-full overflow-hidden flex items-center justify-center font-sans">

    <!-- Main Container Card -->
    <div class="w-full h-full md:h-auto md:max-w-[1200px] md:aspect-video bg-white shadow-2xl rounded-none md:rounded-3xl overflow-hidden flex flex-col md:flex-row relative">
        
        <!-- Left Half: Login Form -->
        <div class="w-full md:w-[45%] lg:w-[40%] text-gray-800 p-10 md:p-16 flex flex-col justify-center relative z-20 bg-white">
            
            <!-- Logo Area (Strictly Logo Only) -->
            <div class="mb-12">
                <a href="../" class="inline-block">
                    <img src="<?php echo asset('images/elevate.png'); ?>" alt="Elevate HR" class="h-12 w-auto object-contain">
                </a>
                <div class="mt-6">
                    <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Welcome Back</h1>
                    <p class="text-slate-500 mt-2 text-sm">Please enter your details to sign in.</p>
                </div>
            </div>

            <!-- Error Message -->
            <?php if ($error): ?>
                <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-100 flex items-center gap-3 text-red-600 text-sm font-medium animate-pulse">
                     <i class="fas fa-exclamation-circle text-lg"></i>
                     <?php echo e($error); ?>
                </div>
            <?php endif; ?>

            <!-- Login Form -->
            <form method="POST" class="space-y-6">
                <div class="space-y-2">
                    <label class="text-xs font-bold text-gray-500 uppercase tracking-wider ml-1">Username</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                            <i class="far fa-user"></i>
                        </span>
                        <input type="text" name="username" class="w-full pl-11 pr-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all font-medium text-gray-700 placeholder-gray-400" placeholder="admin" required autofocus>
                    </div>
                </div>

                <div class="space-y-2">
                    <div class="flex justify-between items-center ml-1">
                        <label class="text-xs font-bold text-gray-500 uppercase tracking-wider">Password</label>
                        <!-- Optional Forgot Password link could go here -->
                    </div>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                            <i class="fas fa-lock"></i>
                        </span>
                        <input type="password" name="password" class="w-full pl-11 pr-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all font-medium text-gray-700 placeholder-bullet" placeholder="••••••••" required>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full py-3.5 bg-primary text-white font-bold rounded-xl shadow-lg shadow-blue-900/20 hover:bg-blue-800 hover:shadow-xl hover:-translate-y-0.5 transition-all text-sm tracking-wide">
                        Sign In to Dashboard
                    </button>
                </div>
            </form>

            <div class="mt-auto pt-8 text-center md:text-left">
                <p class="text-xs text-gray-400">
                    &copy; <?php echo date('Y'); ?> Elevate HR Consultancy. <br class="md:hidden">Protected System.
                </p>
            </div>
        </div>

        <!-- Right Half: Visual Image -->
        <div class="hidden md:block w-[55%] lg:w-[60%] relative overflow-hidden bg-slate-900">
            <!-- Background Image -->
            <div class="absolute inset-0 w-full h-full">
                <img src="<?php echo asset('images/hero1.jpg'); ?>" alt="Office" class="w-full h-full object-cover opacity-60 mix-blend-overlay">
            </div>
            
            <!-- Gradient Overlay -->
            <div class="absolute inset-0 bg-gradient-to-br from-blue-900/90 via-slate-900/80 to-slate-900/90 z-10"></div>

            <!-- Content Overlay -->
            <div class="absolute inset-0 z-20 flex flex-col justify-center px-16 text-white">
                <div class="w-16 h-1 w-16 mb-8 bg-blue-500 rounded-full"></div>
                <h2 class="text-4xl lg:text-5xl font-extrabold leading-tight mb-6 text-transparent bg-clip-text bg-gradient-to-r from-white to-blue-200">
                    Manage Your <br> Workforce Vision
                </h2>
                <p class="text-lg text-blue-100/70 max-w-md leading-relaxed">
                    Access the complete suite of tools to manage candidates, track applications, and update your digital presence securely.
                </p>

                <!-- Decorative Pattern -->
                <div class="absolute bottom-0 right-0 opacity-10">
                    <svg width="400" height="400" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                        <path fill="#FFFFFF" d="M44.7,-76.4C58.9,-69.2,71.8,-59.1,81.6,-46.6C91.4,-34.1,98.1,-19.2,95.8,-4.9C93.5,9.3,82.1,22.9,71.3,34.6C60.5,46.3,50.3,56.1,38.6,63.1C26.9,70.1,13.7,74.3,-0.7,75.5C-15.1,76.7,-29,74.9,-41.4,68.4C-53.8,61.9,-64.7,50.7,-73.2,37.8C-81.7,24.9,-87.8,10.3,-86.3,-3.8C-84.8,-17.9,-75.7,-31.5,-64.9,-42.6C-54.1,-53.7,-41.6,-62.3,-28.7,-70.2C-15.8,-78.1,-2.5,-85.3,11.5,-84.9C25.5,-84.5,51,-76.6,44.7,-76.4Z" transform="translate(100 100)" />
                    </svg>
                </div>
            </div>
        </div>

    </div>

</body>
</html>
