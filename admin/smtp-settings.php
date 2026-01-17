<?php
/**
 * SMTP & Email Settings
 * Elevate HR Consultancy LLP
 */

// Logic First
require_once '../config/config.php';
require_once '../includes/helpers.php';
// Enforce Login (Redirects if needed, no output)
requireLogin();

$db = getDB();

// Handle Post
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Only update if key starts with setting_
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'setting_smtp_') === 0 || strpos($key, 'setting_mail_from') === 0) {
            $keyName = substr($key, 8); // remove setting_ prefix
            $val = sanitize($value);
            
            // Check if exists
            $check = $db->query("SELECT id FROM site_settings WHERE setting_key = '$keyName'");
            if ($check->num_rows > 0) {
                $stmt = $db->prepare("UPDATE site_settings SET setting_value = ? WHERE setting_key = ?");
                $stmt->bind_param("ss", $val, $keyName);
                $stmt->execute();
            } else {
                $stmt = $db->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?)");
                $stmt->bind_param("ss", $keyName, $val);
                $stmt->execute();
            }
        }
    }
    
    
    // Test Email Logic
    if (isset($_POST['send_test_email'])) {
        $test_to = sanitize($_POST['test_email_recipient']);
        if (!empty($test_to)) {
            require_once '../includes/email-helpers.php';
            
            if (sendTestEmail($test_to)) {
                setFlashMessage("Test email sent successfully to {$test_to}! Please check your inbox.", "success");
            } else {
                setFlashMessage("Failed to send test email. Please check your SMTP settings and ensure PHPMailer is installed (run 'composer install').", "error");
            }
        } else {
            setFlashMessage("Please enter a recipient email address.", "warning");
        }
    } else {
        setFlashMessage("SMTP Settings updated successfully!", "success");
    }
    
    redirect('smtp-settings.php');
}

function getSetting($key) {
    global $db;
    $res = $db->query("SELECT setting_value FROM site_settings WHERE setting_key = '$key'");
    if ($res->num_rows > 0) return $res->fetch_assoc()['setting_value'];
    return '';
}

// Output Header
require_once 'includes/header.php';
?>

<div class="mb-8">
    <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Email & SMTP Configuration</h1>
    <p class="text-slate-500 text-sm">Configure how system emails are sent.</p>
</div>

<form method="POST" class="max-w-3xl space-y-8 pb-10">
    
    <!-- Sender Info -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="bg-slate-50 px-8 py-4 border-b border-slate-200">
             <h3 class="font-bold text-slate-800 flex items-center gap-2">
                 <i class="fas fa-paper-plane text-slate-400"></i> Sender Identity
            </h3>
        </div>
        <div class="p-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">From Name</label>
                    <input type="text" name="setting_mail_from_name" value="<?php echo e(getSetting('mail_from_name')); ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all font-medium" placeholder="Elevate HR">
                </div>
                 <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">From Email</label>
                    <input type="email" name="setting_mail_from_address" value="<?php echo e(getSetting('mail_from_address')); ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all font-medium" placeholder="noreply@elevatehr.com">
                </div>
            </div>
        </div>
    </div>
    
    <!-- SMTP Settings -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="bg-slate-50 px-8 py-4 border-b border-slate-200">
             <h3 class="font-bold text-slate-800 flex items-center gap-2">
                 <i class="fas fa-server text-slate-400"></i> SMTP Server Details
            </h3>
        </div>
        <div class="p-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">SMTP Host</label>
                    <input type="text" name="setting_smtp_host" value="<?php echo e(getSetting('smtp_host')); ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all font-mono text-sm" placeholder="smtp.gmail.com">
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">SMTP Port</label>
                    <input type="text" name="setting_smtp_port" value="<?php echo e(getSetting('smtp_port')); ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all font-mono text-sm" placeholder="587">
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">SMTP Username</label>
                    <input type="text" name="setting_smtp_user" value="<?php echo e(getSetting('smtp_user')); ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all font-mono text-sm">
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">SMTP Password</label>
                    <input type="password" name="setting_smtp_pass" value="<?php echo e(getSetting('smtp_pass')); ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all font-mono text-sm">
                </div>
                 <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Encryption</label>
                    <select name="setting_smtp_secure" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all text-sm">
                        <option value="tls" <?php echo getSetting('smtp_secure') == 'tls' ? 'selected' : ''; ?>>TLS</option>
                        <option value="ssl" <?php echo getSetting('smtp_secure') == 'ssl' ? 'selected' : ''; ?>>SSL</option>
                        <option value="none" <?php echo getSetting('smtp_secure') == 'none' ? 'selected' : ''; ?>>None</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Test Email -->
    <div class="bg-indigo-50 rounded-2xl border border-indigo-100 p-6 flex flex-col md:flex-row gap-4 items-end">
        <div class="flex-1 w-full text-indigo-900">
             <label class="text-xs font-bold text-indigo-400 uppercase tracking-wider mb-2 block">Send Test Email To</label>
            <input type="email" name="test_email_recipient" class="w-full px-4 py-3 bg-white border border-indigo-200 rounded-xl focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all" placeholder="Enter your email to test">
        </div>
        <button type="submit" name="send_test_email" value="1" class="px-6 py-3 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 transition-colors shadow-lg shadow-indigo-500/20 text-sm whitespace-nowrap">
            <i class="fas fa-paper-plane mr-2"></i> Save & Send Test
        </button>
    </div>

    <!-- Sticky Save Bar -->
    <div class="fixed bottom-0 left-0 lg:left-72 right-0 bg-white border-t border-slate-200 p-4 shadow-2xl z-40 flex justify-end px-8">
        <button type="submit" class="px-8 py-3 bg-primary text-white font-bold rounded-xl hover:bg-blue-800 transition-colors shadow-lg shadow-blue-500/20 text-sm flex items-center gap-2 transform hover:-translate-y-1">
            <i class="fas fa-save"></i> Save Settings
        </button>
    </div>

</form>

<?php require_once 'includes/footer.php'; ?>
