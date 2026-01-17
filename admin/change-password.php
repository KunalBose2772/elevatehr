<?php
/**
 * Change Password
 * Elevate HR Consultancy LLP
 */

// Logic first
require_once '../config/config.php';
require_once '../includes/helpers.php';
requireLogin();

$db = getDB();
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validate
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $error = "All fields are required.";
    } elseif ($new_password !== $confirm_password) {
        $error = "New passwords do not match.";
    } elseif (strlen($new_password) < 6) {
        $error = "New password must be at least 6 characters long.";
    } else {
        // Verify Current Password
        $admin_id = $_SESSION['admin_id'];
        $stmt = $db->prepare("SELECT password FROM admin_users WHERE id = ?");
        $stmt->bind_param("i", $admin_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();
            if (password_verify($current_password, $row['password'])) {
                // Update Password using consistent hashing (DEFAULT allows upgrade later)
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $update = $db->prepare("UPDATE admin_users SET password = ? WHERE id = ?");
                $update->bind_param("si", $hashed_password, $admin_id);
                
                if ($update->execute()) {
                    $success = "Password changed successfully!";
                } else {
                    $error = "Database error occurred.";
                }
            } else {
                $error = "Incorrect current password.";
            }
        } else {
            // Should not happen if logged in
            $error = "User not found.";
        }
    }
}

// Output Header
require_once 'includes/header.php';
?>

<div class="mb-8">
    <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Change Password</h1>
    <p class="text-slate-500 text-sm">Update your secure access credentials.</p>
</div>

<?php if ($error): ?>
    <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-100 text-red-600 font-medium text-sm flex items-center gap-2">
        <i class="fas fa-exclamation-circle"></i> <?php echo e($error); ?>
    </div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-100 text-green-600 font-medium text-sm flex items-center gap-2">
        <i class="fas fa-check-circle"></i> <?php echo e($success); ?>
    </div>
<?php endif; ?>

<div class="max-w-xl">
    <form method="POST" class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-8 space-y-6">
            
            <div class="space-y-2">
                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Current Password</label>
                <div class="relative">
                     <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                        <i class="fas fa-lock"></i>
                    </span>
                    <input type="password" name="current_password" required class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all text-slate-800 font-medium">
                </div>
            </div>
            
            <div class="pt-4 border-t border-slate-100 space-y-6">
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">New Password</label>
                    <div class="relative">
                         <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                            <i class="fas fa-key"></i>
                        </span>
                        <input type="password" name="new_password" required class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all text-slate-800 font-medium">
                    </div>
                </div>
                
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Confirm New Password</label>
                    <div class="relative">
                         <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                            <i class="fas fa-check-double"></i>
                        </span>
                        <input type="password" name="confirm_password" required class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all text-slate-800 font-medium">
                    </div>
                </div>
            </div>

        </div>

        <!-- Actions -->
        <div class="bg-slate-50 p-6 flex justify-end gap-3 border-t border-slate-200">
            <button type="submit" class="px-8 py-2.5 bg-primary text-white font-bold rounded-xl hover:bg-blue-800 transition-colors shadow-lg shadow-blue-500/20 text-sm">
                Update Password
            </button>
        </div>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>
