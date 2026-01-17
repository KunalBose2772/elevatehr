<?php
/**
 * Edit Home Page - Styled & Compatible
 * Elevate HR Consultancy LLP
 */

// Load Config & Helpers first (No Output)
require_once '../config/config.php';
require_once '../includes/helpers.php';

// Enforce Login (No Output, just redirect if needed)
requireLogin();

$db = getDB();
$message = '';
$error = '';

// Check if home_content table needs to be created or data inserted for ID 1
// This ensures "compatibility" if the table is fresh/empty
$checkTable = $db->query("SHOW TABLES LIKE 'home_content'");
if ($checkTable->num_rows == 0) {
    // Basic Schema creation just in case
    $db->query("CREATE TABLE home_content (
        id INT PRIMARY KEY,
        hero_title VARCHAR(255), hero_subtitle TEXT, hero_image VARCHAR(255),
        cta_primary_text VARCHAR(100), cta_primary_link VARCHAR(255),
        section_trust_title VARCHAR(255),
        metric_candidates VARCHAR(50), metric_clients VARCHAR(50), metric_industries VARCHAR(50), metric_turnaround VARCHAR(50),
        about_title VARCHAR(255), about_content TEXT,
        compliance_title VARCHAR(255), compliance_intro TEXT,
        faq_intro_title VARCHAR(255), faq_intro_text TEXT,
        meta_title VARCHAR(255), meta_description TEXT
    )");
}

// Check if row 1 exists
$checkRow = $db->query("SELECT id FROM home_content WHERE id = 1");
if ($checkRow->num_rows == 0) {
    // Insert dummy default content
    $db->query("INSERT INTO home_content (id, hero_title) VALUES (1, 'Welcome to Elevate HR')");
}


// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize Basic Fields
    $hero_title = sanitize($_POST['hero_title']);
    $hero_subtitle = sanitize($_POST['hero_subtitle']);
    $cta_primary_text = sanitize($_POST['cta_primary_text']);
    $cta_primary_link = sanitize($_POST['cta_primary_link']);
    
    // Metrics
    $section_trust_title = sanitize($_POST['section_trust_title']); // Impact Title
    $metric_candidates = sanitize($_POST['metric_candidates']);
    $metric_clients = sanitize($_POST['metric_clients']);
    $metric_industries = sanitize($_POST['metric_industries']);
    $metric_turnaround = sanitize($_POST['metric_turnaround']);
    
    // About
    $about_title = sanitize($_POST['about_title']);
    $about_content = sanitize($_POST['about_content']);
    
    // Compliance
    $compliance_title = sanitize($_POST['compliance_title']);
    $compliance_intro = sanitize($_POST['compliance_intro']);
    
    // FAQ
    $faq_intro_title = sanitize($_POST['faq_intro_title']);
    $faq_intro_text = sanitize($_POST['faq_intro_text']);
    
    // SEO
    $meta_title = sanitize($_POST['meta_title']);
    $meta_description = sanitize($_POST['meta_description']);
    $meta_keywords = sanitize($_POST['meta_keywords'] ?? '');
    $og_title = sanitize($_POST['og_title'] ?? '');
    $og_description = sanitize($_POST['og_description'] ?? '');
    
    // Handle Image Uploads
    $hero_image_sql = "";
    if (isset($_FILES['hero_image']) && $_FILES['hero_image']['error'] === UPLOAD_ERR_OK) {
        $upload = uploadFile($_FILES['hero_image'], 'hero');
        if ($upload['success']) {
            $hero_image_sql = ", hero_image = '" . $db->real_escape_string($upload['path']) . "'";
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
        // 1. Update Home Content Table
        $query = "UPDATE home_content SET 
                  hero_title = ?, hero_subtitle = ?, 
                  cta_primary_text = ?, cta_primary_link = ?, 
                  section_trust_title = ?, 
                  metric_candidates = ?, metric_clients = ?, metric_industries = ?, metric_turnaround = ?,
                  about_title = ?, about_content = ?,
                  compliance_title = ?, compliance_intro = ?,
                  faq_intro_title = ?, faq_intro_text = ?,
                  meta_title = ?, meta_description = ?
                  $hero_image_sql 
                  WHERE id = 1";
                  
        $stmt = $db->prepare($query);
        $stmt->bind_param("sssssssssssssssss", 
            $hero_title, $hero_subtitle, 
            $cta_primary_text, $cta_primary_link,
            $section_trust_title,
            $metric_candidates, $metric_clients, $metric_industries, $metric_turnaround,
            $about_title, $about_content,
            $compliance_title, $compliance_intro,
            $faq_intro_title, $faq_intro_text,
            $meta_title, $meta_description
        );
        $stmt->execute();

        // 2. Synchronize with Central SEO Table
        $checkSeo = $db->query("SELECT id FROM seo_settings WHERE page_slug = 'home'");
        if ($checkSeo->num_rows > 0) {
            $og_image_sql = $og_image ? ", og_image = '$og_image'" : "";
            $stmt_seo = $db->prepare("UPDATE seo_settings SET meta_title=?, meta_description=?, meta_keywords=?, og_title=?, og_description=? $og_image_sql WHERE page_slug='home'");
            $stmt_seo->bind_param("sssss", $meta_title, $meta_description, $meta_keywords, $og_title, $og_description);
            $stmt_seo->execute();
        } else {
            $stmt_seo = $db->prepare("INSERT INTO seo_settings (page_slug, meta_title, meta_description, meta_keywords, og_title, og_description, og_image) VALUES ('home', ?, ?, ?, ?, ?, ?)");
            $stmt_seo->bind_param("ssssss", $meta_title, $meta_description, $meta_keywords, $og_title, $og_description, $og_image);
            $stmt_seo->execute();
        }
        
        setFlashMessage('Homepage content and SEO updated successfully!', 'success');
        redirect('edit-home.php');
    }
}

// Get Current Content
$content = $db->query("SELECT * FROM home_content LIMIT 1")->fetch_assoc();
// Fetch extra SEO data from seo_settings if exists
$seo_res = $db->query("SELECT * FROM seo_settings WHERE page_slug = 'home'");
$seo_data = $seo_res->num_rows > 0 ? $seo_res->fetch_assoc() : [];

// NOW include the Header which outputs HTML
require_once 'includes/header.php';
?>

<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Edit Home Page</h1>
        <p class="text-slate-500 text-sm">Manage the content of your landing page.</p>
    </div>
    <a href="../" target="_blank" class="px-5 py-2 bg-white border border-slate-300 text-slate-700 font-bold rounded-xl hover:bg-slate-50 transition-colors text-sm flex items-center gap-2">
        <i class="fas fa-external-link-alt"></i> View Live Site
    </a>
</div>

<?php if ($error): ?>
<div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-100 text-red-600 font-medium text-sm flex items-center gap-2">
    <i class="fas fa-exclamation-circle"></i> <?php echo e($error); ?>
</div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" class="space-y-8 pb-10">
    
    <!-- Hero Section -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="bg-slate-50 px-8 py-4 border-b border-slate-200 flex items-center justify-between">
            <h3 class="font-bold text-slate-800 flex items-center gap-2">
                <i class="fas fa-image text-slate-400"></i> Hero Section
            </h3>
            <span class="text-xs font-bold bg-blue-100 text-blue-700 px-2 py-1 rounded">Visual Top Area</span>
        </div>
        
        <div class="p-8 space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Hero Title</label>
                    <input type="text" name="hero_title" value="<?php echo e($content['hero_title']); ?>" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all font-bold text-lg text-slate-800">
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Background Image</label>
                    <input type="file" name="hero_image" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-all cursor-pointer bg-slate-50 border border-slate-200 rounded-xl" accept="image/*">
                    <p class="text-[10px] text-slate-400">Recommended: 1920x1080px (JPG/PNG)</p>
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Hero Subtitle</label>
                <textarea name="hero_subtitle" rows="3" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all text-sm text-slate-700 leading-relaxed"><?php echo e($content['hero_subtitle']); ?></textarea>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 pt-4 border-t border-slate-100">
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">CTA Button Text</label>
                    <input type="text" name="cta_primary_text" value="<?php echo e($content['cta_primary_text']); ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all text-sm font-medium">
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">CTA Link</label>
                    <input type="text" name="cta_primary_link" value="<?php echo e($content['cta_primary_link']); ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all text-sm font-mono text-slate-600">
                </div>
            </div>
        </div>
    </div>
    
    <!-- Impact & Metrics -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="bg-slate-50 px-8 py-4 border-b border-slate-200">
            <h3 class="font-bold text-slate-800 flex items-center gap-2">
                <i class="fas fa-chart-line text-slate-400"></i> Impact & Metrics
            </h3>
        </div>
        
        <div class="p-8 space-y-6">
            <div class="space-y-2">
                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Section Title</label>
                <input type="text" name="section_trust_title" value="<?php echo e($content['section_trust_title']); ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all font-medium">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Candidates</label>
                    <input type="text" name="metric_candidates" value="<?php echo e($content['metric_candidates']); ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all text-sm font-bold text-center">
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Clients</label>
                    <input type="text" name="metric_clients" value="<?php echo e($content['metric_clients']); ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all text-sm font-bold text-center">
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Industries</label>
                    <input type="text" name="metric_industries" value="<?php echo e($content['metric_industries']); ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all text-sm font-bold text-center">
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Turnaround</label>
                    <input type="text" name="metric_turnaround" value="<?php echo e($content['metric_turnaround']); ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all text-sm font-bold text-center">
                </div>
            </div>
        </div>
    </div>

    <!-- About Section -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="bg-slate-50 px-8 py-4 border-b border-slate-200">
            <h3 class="font-bold text-slate-800 flex items-center gap-2">
                 <i class="fas fa-info-circle text-slate-400"></i> About Section (Homepage Snippet)
            </h3>
        </div>
        <div class="p-8 space-y-6">
            <div class="space-y-2">
                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Section Title</label>
                <input type="text" name="about_title" value="<?php echo e($content['about_title']); ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all font-medium">
            </div>
            <div class="space-y-2">
                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">About Content</label>
                <textarea name="about_content" rows="4" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all text-sm text-slate-700 leading-relaxed"><?php echo e($content['about_content']); ?></textarea>
            </div>
        </div>
    </div>

    <!-- Compliance Section -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
         <div class="bg-slate-50 px-8 py-4 border-b border-slate-200">
            <h3 class="font-bold text-slate-800 flex items-center gap-2">
                 <i class="fas fa-shield-alt text-slate-400"></i> Compliance Section
            </h3>
        </div>
        <div class="p-8 space-y-6">
            <div class="space-y-2">
                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Section Title</label>
                <input type="text" name="compliance_title" value="<?php echo e($content['compliance_title']); ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all font-medium">
            </div>
            <div class="space-y-2">
                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Intro Text</label>
                <textarea name="compliance_intro" rows="3" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all text-sm text-slate-700 leading-relaxed"><?php echo e($content['compliance_intro']); ?></textarea>
            </div>
        </div>
    </div>

    <!-- FAQ Section -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="bg-slate-50 px-8 py-4 border-b border-slate-200">
             <h3 class="font-bold text-slate-800 flex items-center gap-2">
                 <i class="fas fa-question-circle text-slate-400"></i> FAQ Section Header
            </h3>
        </div>
        <div class="p-8 space-y-6">
            <div class="space-y-2">
                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Section Title</label>
                <input type="text" name="faq_intro_title" value="<?php echo e($content['faq_intro_title']); ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all font-medium">
            </div>
            <div class="space-y-2">
                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Intro Text</label>
                <textarea name="faq_intro_text" rows="3" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all text-sm text-slate-700 leading-relaxed"><?php echo e($content['faq_intro_text']); ?></textarea>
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
                        <input type="text" name="meta_title" value="<?php echo e($seo_data['meta_title'] ?? $content['meta_title']); ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all font-medium">
                        <p class="text-[10px] text-slate-400">Appears in browser tab and search results. (Ideal: 50-60 chars)</p>
                    </div>
                    
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Meta Description</label>
                        <textarea name="meta_description" rows="3" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all text-sm text-slate-700 leading-relaxed"><?php echo e($seo_data['meta_description'] ?? $content['meta_description']); ?></textarea>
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
