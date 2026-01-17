<?php
/**
 * Global Settings
 * Elevate HR Consultancy LLP
 */

// Load logic without output
require_once '../config/config.php';
require_once '../includes/helpers.php';
requireLogin();

$db = getDB();
$message = '';
$error = '';

// Check Table
$checkTable = $db->query("SHOW TABLES LIKE 'site_settings'");
if ($checkTable->num_rows == 0) {
    $db->query("CREATE TABLE site_settings (
        id INT PRIMARY KEY AUTO_INCREMENT,
        setting_key VARCHAR(100) UNIQUE,
        setting_value TEXT
    )");
    
    // Default Values
    $defaults = [
        'site_title' => 'Elevate HR',
        'contact_email' => 'info@elevate-hrservices.com',
        'contact_phone' => '+91 12345 67890',
        'address' => 'Andheri East, Mumbai, India',
        'facebook_url' => '#',
        'twitter_url' => '#',
        'linkedin_url' => '#',
        'instagram_url' => '#'
    ];
    
    foreach ($defaults as $key => $val) {
        $db->query("INSERT INTO site_settings (setting_key, setting_value) VALUES ('$key', '$val')");
    }
}

// Handle POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'setting_') === 0) {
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
    setFlashMessage("Settings updated successfully!", "success");
    redirect('settings.php');
}

// Helper to get value
function getSetting($key) {
    global $db;
    $res = $db->query("SELECT setting_value FROM site_settings WHERE setting_key = '$key'");
    if ($res->num_rows > 0) return $res->fetch_assoc()['setting_value'];
    return '';
}

// Output Header after logic
require_once 'includes/header.php';
?>

<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold text-slate-800 tracking-tight">System Settings</h1>
        <p class="text-slate-500 text-sm">Configure global website parameters.</p>
    </div>
</div>

<form method="POST" class="space-y-8 pb-10">
    
    <!-- General Settings -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="bg-slate-50 px-8 py-4 border-b border-slate-200">
             <h3 class="font-bold text-slate-800 flex items-center gap-2">
                 <i class="fas fa-globe text-slate-400"></i> General Information
            </h3>
        </div>
        <div class="p-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Website Name</label>
                    <input type="text" name="setting_site_title" value="<?php echo e(getSetting('site_title')); ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all font-medium">
                </div>
                 <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Admin Email</label>
                    <input type="email" name="setting_admin_email" value="<?php echo e(getSetting('admin_email')); ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all font-medium">
                </div>
            </div>
        </div>
    </div>
    
    <!-- Contact Info -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="bg-slate-50 px-8 py-4 border-b border-slate-200">
             <h3 class="font-bold text-slate-800 flex items-center gap-2">
                 <i class="fas fa-address-book text-slate-400"></i> Contact Details
            </h3>
        </div>
        <div class="p-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Public Email</label>
                    <input type="email" name="setting_contact_email" value="<?php echo e(getSetting('contact_email')); ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all font-medium">
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Phone Number</label>
                    <input type="text" name="setting_contact_phone" value="<?php echo e(getSetting('contact_phone')); ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all font-medium">
                </div>
                <div class="col-span-full space-y-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Office Address</label>
                    <textarea name="setting_address" rows="3" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all text-sm text-slate-700 leading-relaxed"><?php echo e(getSetting('address')); ?></textarea>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Global SEO & Tracking -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="bg-slate-50 px-8 py-4 border-b border-slate-200">
             <h3 class="font-bold text-slate-800 flex items-center gap-2">
                 <i class="fas fa-search text-slate-400"></i> Global SEO & Tracking
            </h3>
        </div>
        <div class="p-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Google Site Verification</label>
                    <input type="text" name="setting_google_site_verification" value="<?php echo e(getSetting('google_site_verification')); ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all text-sm font-mono" placeholder="jnqqjMAzRFf1...">
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Google Analytics ID (GA4)</label>
                    <input type="text" name="setting_google_analytics_id" value="<?php echo e(getSetting('google_analytics_id')); ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all text-sm font-mono" placeholder="G-XXXXXXXXXX">
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Google Tag Manager ID</label>
                    <input type="text" name="setting_google_tag_manager_id" value="<?php echo e(getSetting('google_tag_manager_id')); ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all text-sm font-mono" placeholder="GTM-XXXXXXX">
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Canonical URLs</label>
                    <select name="setting_canonical_url_enabled" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all text-sm">
                        <option value="1" <?php echo getSetting('canonical_url_enabled') == '1' ? 'selected' : ''; ?>>Enabled</option>
                        <option value="0" <?php echo getSetting('canonical_url_enabled') == '0' ? 'selected' : ''; ?>>Disabled</option>
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Meta Author</label>
                    <input type="text" name="setting_meta_author" value="<?php echo e(getSetting('meta_author')); ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all text-sm">
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Default Robots</label>
                    <input type="text" name="setting_meta_robots" value="<?php echo e(getSetting('meta_robots')); ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all text-sm" placeholder="index, follow">
                </div>
            </div>

            <div class="pt-6 border-t border-slate-100">
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-4">Default Social Metadata</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-2">
                         <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">OG Site Name</label>
                         <input type="text" name="setting_og_site_name" value="<?php echo e(getSetting('og_site_name')); ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all text-sm">
                    </div>
                    <div class="space-y-2">
                         <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Twitter Card Type</label>
                         <select name="setting_twitter_card" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all text-sm">
                            <option value="summary" <?php echo getSetting('twitter_card') == 'summary' ? 'selected' : ''; ?>>Summary</option>
                            <option value="summary_large_image" <?php echo getSetting('twitter_card') == 'summary_large_image' ? 'selected' : ''; ?>>Summary Large Image</option>
                         </select>
                    </div>
                    <div class="space-y-2">
                         <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Twitter Site Handle</label>
                         <input type="text" name="setting_twitter_site" value="<?php echo e(getSetting('twitter_site')); ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all text-sm" placeholder="@elevate">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Social Media -->
     <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="bg-slate-50 px-8 py-4 border-b border-slate-200">
             <h3 class="font-bold text-slate-800 flex items-center gap-2">
                 <i class="fas fa-share-alt text-slate-400"></i> Social Media Links
            </h3>
        </div>
        <div class="p-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Facebook URL</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"><i class="fab fa-facebook"></i></span>
                        <input type="text" name="setting_facebook_url" value="<?php echo e(getSetting('facebook_url')); ?>" class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all font-medium text-sm">
                    </div>
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Twitter / X URL</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"><i class="fab fa-twitter"></i></span>
                        <input type="text" name="setting_twitter_url" value="<?php echo e(getSetting('twitter_url')); ?>" class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all font-medium text-sm">
                    </div>
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">LinkedIn URL</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"><i class="fab fa-linkedin"></i></span>
                        <input type="text" name="setting_linkedin_url" value="<?php echo e(getSetting('linkedin_url')); ?>" class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all font-medium text-sm">
                    </div>
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Instagram URL</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"><i class="fab fa-instagram"></i></span>
                        <input type="text" name="setting_instagram_url" value="<?php echo e(getSetting('instagram_url')); ?>" class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all font-medium text-sm">
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Sticky Save Bar -->
    <div class="fixed bottom-0 left-0 lg:left-72 right-0 bg-white border-t border-slate-200 p-4 shadow-2xl z-40 flex justify-end px-8">
        <button type="submit" class="px-8 py-3 bg-primary text-white font-bold rounded-xl hover:bg-blue-800 transition-colors shadow-lg shadow-blue-500/20 text-sm flex items-center gap-2 transform hover:-translate-y-1">
            <i class="fas fa-save"></i> Save Settings
        </button>
    </div>

</form>

<?php require_once 'includes/footer.php'; ?>
