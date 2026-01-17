<?php
/**
 * Add/Edit Service
 * Elevate HR Consultancy LLP
 */

// Logic First
require_once '../config/config.php';
require_once '../includes/helpers.php';
// Enforce Login (Redirects if needed, no output)
requireLogin();

$db = getDB();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$service = null;
$error = '';

// If ID is set, fetch existing data
if ($id > 0) {
    $stmt = $db->prepare("SELECT * FROM services WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $service = $result->fetch_assoc();
    } else {
        redirect('services.php');
    }
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title'] ?? '');
    $slug = sanitize($_POST['slug'] ?? '');
    $short_desc = sanitize($_POST['short_description'] ?? '');
    $full_desc = $_POST['full_description'] ?? ''; // Allow HTML, sanitize carefully or trust admin
    $icon = sanitize($_POST['icon'] ?? 'icon-consultancy.svg');
    $display_order = (int)($_POST['display_order'] ?? 0);
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    if (empty($title)) {
        $error = "Title is required.";
    } else {
        // Generate slug if empty
        if (empty($slug)) {
            $slug = generateSlug($title);
        }

        if ($id > 0) {
            // Update
            $stmt = $db->prepare("UPDATE services SET title=?, slug=?, short_description=?, full_description=?, icon=?, display_order=?, is_active=? WHERE id=?");
            $stmt->bind_param("sssssiii", $title, $slug, $short_desc, $full_desc, $icon, $display_order, $is_active, $id);
        } else {
            // Insert
            $stmt = $db->prepare("INSERT INTO services (title, slug, short_description, full_description, icon, display_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssssi", $title, $slug, $short_desc, $full_desc, $icon, $display_order, $is_active);
        }

        if ($stmt->execute()) {
            setFlashMessage("Service saved successfully!", "success");
            redirect('services.php');
        } else {
            $error = "Database Error: " . $db->error;
        }
    }
}

// Header Output
require_once 'includes/header.php';
?>

<div class="mb-8">
    <a href="services.php" class="inline-flex items-center text-sm text-slate-500 hover:text-primary mb-2 transition-colors">
        <i class="fas fa-arrow-left mr-2"></i> Back to Services
    </a>
    <h1 class="text-2xl font-bold text-slate-800 tracking-tight">
        <?php echo $id > 0 ? 'Edit Service' : 'Add New Service'; ?>
    </h1>
</div>

<?php if ($error): ?>
    <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-100 text-red-600 font-medium text-sm flex items-center gap-2">
        <i class="fas fa-exclamation-circle"></i> <?php echo e($error); ?>
    </div>
<?php endif; ?>

<form method="POST" class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="p-8 space-y-8">
        
        <!-- Basic Info -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="space-y-2">
                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Service Title *</label>
                <input type="text" name="title" value="<?php echo e($service['title'] ?? ''); ?>" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all font-medium text-slate-800" placeholder="e.g. Recruitment Planning">
            </div>
            
            <div class="space-y-2">
                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">URL Slug</label>
                <input type="text" name="slug" value="<?php echo e($service['slug'] ?? ''); ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all font-mono text-sm text-slate-600" placeholder="Auto-generated if left empty">
                <p class="text-[10px] text-slate-400">Unique identifier for the URL (e.g. recruitment-planning)</p>
            </div>
        </div>

        <!-- Description -->
        <div class="space-y-2">
            <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Short Description</label>
            <textarea name="short_description" rows="3" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all text-sm text-slate-700 leading-relaxed"><?php echo e($service['short_description'] ?? ''); ?></textarea>
            <p class="text-[10px] text-slate-400">Shown on the cards in listing pages.</p>
        </div>

        <div class="space-y-2">
             <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Full Content</label>
             <textarea name="full_description" rows="10" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all text-sm text-slate-700 leading-relaxed font-mono"><?php echo $service['full_description'] ?? ''; ?></textarea>
             <p class="text-[10px] text-slate-400">Accepts HTML content. This is shown on the detail page.</p>
        </div>

        <!-- Meta -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 pt-6 border-t border-slate-100">
             <div class="space-y-2">
                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Icon</label>
                <select name="icon" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all text-sm">
                    <?php 
                    $icons = [
                        'icon-consultancy.svg' => 'Consultancy',
                        'icon-staffing.svg' => 'Staffing',
                        'icon-recruitment.svg' => 'Recruitment',
                        'icon-compliance.svg' => 'Compliance',
                        'icon-it.svg' => 'IT / Tech',
                        'icon-manufacturing.svg' => 'Manufacturing',
                        'icon-healthcare.svg' => 'Healthcare',
                        'icon-retail.svg' => 'Retail',
                        'icon-corporate.svg' => 'Corporate'
                    ];
                    foreach($icons as $val => $label):
                        $selected = ($service['icon'] ?? '') == $val ? 'selected' : '';
                        echo "<option value='$val' $selected>$label</option>";
                    endforeach;
                    ?>
                </select>
            </div>
            
            <div class="space-y-2">
                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Display Order</label>
                <input type="number" name="display_order" value="<?php echo e($service['display_order'] ?? 0); ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all text-sm">
            </div>

            <div class="flex items-center pt-8">
                 <label class="flex items-center gap-3 cursor-pointer group">
                    <div class="relative">
                        <input type="checkbox" name="is_active" class="sr-only peer" <?php echo ($service['is_active'] ?? 1) ? 'checked' : ''; ?>>
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-100 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
                    </div>
                    <span class="text-sm font-bold text-slate-600 group-hover:text-slate-800 transition-colors">Active / Visible</span>
                </label>
            </div>
        </div>

    </div>

    <!-- Actions -->
    <div class="bg-slate-50 p-6 flex justify-end gap-3 border-t border-slate-200">
        <a href="services.php" class="px-6 py-2.5 bg-white border border-slate-300 text-slate-700 font-bold rounded-xl hover:bg-slate-100 transition-colors text-sm">
            Cancel
        </a>
        <button type="submit" class="px-8 py-2.5 bg-primary text-white font-bold rounded-xl hover:bg-blue-800 transition-colors shadow-lg shadow-blue-500/20 text-sm">
            <?php echo $id > 0 ? 'Update Service' : 'Create Service'; ?>
        </button>
    </div>
</form>

<?php require_once 'includes/footer.php'; ?>
