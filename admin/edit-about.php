<?php
/**
 * Edit About Page - Corrected Headers
 * Elevate HR Consultancy LLP
 */

// Load Config & Helpers first (No Output)
require_once '../config/config.php';
require_once '../includes/helpers.php';

// Enforce Login (Redirects if needed, no output)
requireLogin();

$db = getDB();
$error = '';

// Compatibility Check
$checkTable = $db->query("SHOW TABLES LIKE 'about_content'");
if ($checkTable->num_rows == 0) {
    // Create Table
    $db->query("CREATE TABLE about_content (
        id INT PRIMARY KEY,
        mission_title VARCHAR(255), mission_text TEXT,
        vision_title VARCHAR(255), vision_text TEXT,
        values_title VARCHAR(255), values_content TEXT,
        about_title VARCHAR(255), about_text TEXT,
        about_image VARCHAR(255),
        meta_title VARCHAR(255), meta_description TEXT
    )");
}

// Check Row
$checkRow = $db->query("SELECT id FROM about_content WHERE id = 1");
if ($checkRow->num_rows == 0) {
    $db->query("INSERT INTO about_content (id, mission_title) VALUES (1, 'Our Mission')");
}

// Handle Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize with default empty strings to avoid null issues
    $mission_title = sanitize($_POST['mission_title'] ?? '');
    $mission_text = sanitize($_POST['mission_text'] ?? '');
    
    $vision_title = sanitize($_POST['vision_title'] ?? '');
    $vision_text = sanitize($_POST['vision_text'] ?? '');
    
    $values_title = sanitize($_POST['values_title'] ?? '');
    $values_content = sanitize($_POST['values_content'] ?? '');
    
    $about_title = sanitize($_POST['about_title'] ?? '');
    $about_text = sanitize($_POST['about_text'] ?? '');
    
    // SEO
    $meta_title = sanitize($_POST['meta_title'] ?? '');
    $meta_description = sanitize($_POST['meta_description'] ?? '');
    $meta_keywords = sanitize($_POST['meta_keywords'] ?? '');
    $og_title = sanitize($_POST['og_title'] ?? '');
    $og_description = sanitize($_POST['og_description'] ?? '');
    
    // Handle Image Uploads
    $image_sql = "";
    if (isset($_FILES['about_image']) && $_FILES['about_image']['error'] === UPLOAD_ERR_OK) {
        $upload = uploadFile($_FILES['about_image'], 'about');
        if ($upload['success']) {
            $image_sql = ", about_image = '" . $db->real_escape_string($upload['path']) . "'";
        } else {
            $error = $upload['message'];
        }
    }

    $og_image = '';
    if (isset($_FILES['og_image']) && $_FILES['og_image']['error'] === UPLOAD_ERR_OK) {
        $upload = uploadFile($_FILES['og_image'], 'seo');
        if ($upload['success']) {
            $og_image = $upload['path'];
        }
    }
    
    if (empty($error)) {
        // 1. Update About Content Table
        $query = "UPDATE about_content SET 
                  mission_title = ?, mission_text = ?,
                  vision_title = ?, vision_text = ?,
                  values_title = ?, values_content = ?,
                  about_title = ?, about_text = ?,
                  meta_title = ?, meta_description = ?
                  $image_sql
                  WHERE id = 1";
                  
        $stmt = $db->prepare($query);
        $stmt->bind_param("ssssssssss", 
            $mission_title, $mission_text,
            $vision_title, $vision_text,
            $values_title, $values_content,
            $about_title, $about_text,
            $meta_title, $meta_description
        );
        $stmt->execute();

        // 2. Synchronize with Central SEO Table
        $checkSeo = $db->query("SELECT id FROM seo_settings WHERE page_slug = 'about'");
        if ($checkSeo->num_rows > 0) {
            $og_image_sql = $og_image ? ", og_image = '$og_image'" : "";
            $stmt_seo = $db->prepare("UPDATE seo_settings SET meta_title=?, meta_description=?, meta_keywords=?, og_title=?, og_description=? $og_image_sql WHERE page_slug='about'");
            $stmt_seo->bind_param("sssss", $meta_title, $meta_description, $meta_keywords, $og_title, $og_description);
            $stmt_seo->execute();
        } else {
            $stmt_seo = $db->prepare("INSERT INTO seo_settings (page_slug, meta_title, meta_description, meta_keywords, og_title, og_description, og_image) VALUES ('about', ?, ?, ?, ?, ?, ?)");
            $stmt_seo->bind_param("ssssss", $meta_title, $meta_description, $meta_keywords, $og_title, $og_description, $og_image);
            $stmt_seo->execute();
        }
        
        setFlashMessage('About page content and SEO updated successfully!', 'success');
        redirect('edit-about.php');
    }
}

$content_res = $db->query("SELECT * FROM about_content LIMIT 1");
if ($content_res->num_rows > 0) {
    $content = $content_res->fetch_assoc();
} else {
    $content = [];
}

// Fetch extra SEO data from seo_settings if exists
$seo_res = $db->query("SELECT * FROM seo_settings WHERE page_slug = 'about'");
$seo_data = $seo_res->num_rows > 0 ? $seo_res->fetch_assoc() : [];

// output Header
require_once 'includes/header.php';
?>

<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Edit About Page</h1>
        <p class="text-slate-500 text-sm">Manage company information, mission, and vision.</p>
    </div>
    <a href="../about" target="_blank" class="px-5 py-2 bg-white border border-slate-300 text-slate-700 font-bold rounded-xl hover:bg-slate-50 transition-colors text-sm flex items-center gap-2">
        <i class="fas fa-external-link-alt"></i> View Live Page
    </a>
</div>

<?php if ($error): ?>
<div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-100 text-red-600 font-medium text-sm flex items-center gap-2">
    <i class="fas fa-exclamation-circle"></i> <?php echo e($error); ?>
</div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" class="space-y-8 pb-10">

    <!-- Mission & Vision -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Mission -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
             <div class="bg-slate-50 px-6 py-4 border-b border-slate-200">
                <h3 class="font-bold text-slate-800 flex items-center gap-2">
                     <i class="fas fa-bullseye text-slate-400"></i> Mission Statement
                </h3>
            </div>
            <div class="p-6 space-y-4">
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Title</label>
                    <input type="text" name="mission_title" value="<?php echo e($content['mission_title'] ?? ''); ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all font-medium">
                </div>
                 <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Content</label>
                    <textarea name="mission_text" rows="4" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all text-sm text-slate-700 leading-relaxed"><?php echo e($content['mission_text'] ?? ''); ?></textarea>
                </div>
            </div>
        </div>
        
        <!-- Vision -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
             <div class="bg-slate-50 px-6 py-4 border-b border-slate-200">
                <h3 class="font-bold text-slate-800 flex items-center gap-2">
                     <i class="fas fa-eye text-slate-400"></i> Vision Statement
                </h3>
            </div>
            <div class="p-6 space-y-4">
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Title</label>
                    <input type="text" name="vision_title" value="<?php echo e($content['vision_title'] ?? ''); ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all font-medium">
                </div>
                 <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Content</label>
                    <textarea name="vision_text" rows="4" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all text-sm text-slate-700 leading-relaxed"><?php echo e($content['vision_text'] ?? ''); ?></textarea>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Main About Content -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="bg-slate-50 px-8 py-4 border-b border-slate-200">
             <h3 class="font-bold text-slate-800 flex items-center gap-2">
                 <i class="fas fa-info-circle text-slate-400"></i> Main Content & Image
            </h3>
        </div>
        <div class="p-8 space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                 <div class="space-y-4">
                     <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">About Title</label>
                        <input type="text" name="about_title" value="<?php echo e($content['about_title'] ?? ''); ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all font-medium">
                    </div>
                     <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Full Text</label>
                        <textarea name="about_text" rows="8" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all text-sm text-slate-700 leading-relaxed"><?php echo e($content['about_text'] ?? ''); ?></textarea>
                    </div>
                 </div>
                 
                 <div class="space-y-4">
                     <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Featured Image</label>
                        <input type="file" name="about_image" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-all cursor-pointer bg-slate-50 border border-slate-200 rounded-xl" accept="image/*">
                    </div>
                    <?php if(!empty($content['about_image'])): ?>
                    <div class="p-2 border border-slate-200 rounded-xl">
                        <img src="<?php echo upload($content['about_image']); ?>" class="w-full h-48 object-cover rounded-lg">
                        <p class="text-xs text-center text-slate-400 mt-2">Current Image</p>
                    </div>
                    <?php endif; ?>
                 </div>
            </div>
        </div>
    </div>
    
    <!-- Core Values -->
     <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="bg-slate-50 px-8 py-4 border-b border-slate-200">
             <h3 class="font-bold text-slate-800 flex items-center gap-2">
                 <i class="fas fa-gem text-slate-400"></i> Core Values
            </h3>
        </div>
        <div class="p-8 space-y-6">
            <div class="space-y-2">
                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Section Title</label>
                <input type="text" name="values_title" value="<?php echo e($content['values_title'] ?? ''); ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all font-medium">
            </div>
            <div class="space-y-2">
                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Values Content</label>
                <textarea name="values_content" rows="4" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all text-sm text-slate-700 leading-relaxed"><?php echo e($content['values_content'] ?? ''); ?></textarea>
                <p class="text-[10px] text-slate-400">This content is displayed in the Core Values section.</p>
            </div>
        </div>
    </div>

    <!-- SEO Settings -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="bg-slate-50 px-8 py-4 border-b border-slate-200">
             <h3 class="font-bold text-slate-800 flex items-center gap-2">
                 <i class="fas fa-search text-slate-400"></i> Search Engine Optimization (SEO)
             </h3>
        </div>
        
        <div class="p-8 space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="space-y-4">
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Page Meta Title</label>
                        <input type="text" name="meta_title" value="<?php echo e($seo_data['meta_title'] ?? $content['meta_title'] ?? ''); ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all font-medium">
                        <p class="text-[10px] text-slate-400">Appears in browser tab and search results. (Ideal: 50-60 chars)</p>
                    </div>
                    
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Meta Description</label>
                        <textarea name="meta_description" rows="3" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all text-sm text-slate-700 leading-relaxed"><?php echo e($seo_data['meta_description'] ?? $content['meta_description'] ?? ''); ?></textarea>
                        <p class="text-[10px] text-slate-400">Summarize the page content for search engines. (Ideal: 150-160 chars)</p>
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Meta Keywords</label>
                        <input type="text" name="meta_keywords" value="<?php echo e($seo_data['meta_keywords'] ?? ''); ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all text-sm" placeholder="keyword1, keyword2, keyword3">
                    </div>
                </div>

                <div class="space-y-4 bg-slate-50/50 p-6 rounded-2xl border border-slate-100">
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-2 flex items-center gap-2">
                        <i class="fas fa-share-alt"></i> Social Media (Open Graph)
                    </p>
                    
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">OG Title</label>
                        <input type="text" name="og_title" value="<?php echo e($seo_data['og_title'] ?? ''); ?>" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all text-sm" placeholder="Title for Social Sharing">
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">OG Description</label>
                        <textarea name="og_description" rows="2" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all text-sm text-slate-700" placeholder="Brief summary for Facebook/LinkedIn"><?php echo e($seo_data['og_description'] ?? ''); ?></textarea>
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">OG Share Image</label>
                        <input type="file" name="og_image" class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-[10px] file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-all cursor-pointer bg-white border border-slate-200 rounded-xl" accept="image/*">
                        <?php if(!empty($seo_data['og_image'])): ?>
                            <div class="mt-2 flex items-center gap-3">
                                <img src="<?php echo upload($seo_data['og_image']); ?>" class="w-12 h-12 rounded object-cover border border-slate-200">
                                <span class="text-[10px] text-slate-400">Current Share Image</span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sticky Save Bar -->
    <div class="fixed bottom-0 left-0 lg:left-72 right-0 bg-white border-t border-slate-200 p-4 shadow-2xl z-40 flex justify-end px-8">
        <button type="submit" class="px-8 py-3 bg-primary text-white font-bold rounded-xl hover:bg-blue-800 transition-colors shadow-lg shadow-blue-500/20 text-sm flex items-center gap-2 transform hover:-translate-y-1">
            <i class="fas fa-save"></i> Save All Changes
        </button>
    </div>

</form>

<?php require_once 'includes/footer.php'; ?>
