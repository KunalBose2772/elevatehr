<?php
/**
 * Add/Edit Industry
 * Elevate HR Consultancy LLP
 */

// Logic First
require_once '../config/config.php';
require_once '../includes/helpers.php';
// Enforce Login (Redirects if needed, no output)
requireLogin();

$db = getDB();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$industry = null;
$error = '';

// Check Tables if not exists (Safety check for this specific feature if fresh install)
$db->query("CREATE TABLE IF NOT EXISTS industries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL,
    icon VARCHAR(50) DEFAULT 'fas fa-city',
    description TEXT,
    display_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// If ID is set, fetch existing data
if ($id > 0) {
    $stmt = $db->prepare("SELECT * FROM industries WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $industry = $result->fetch_assoc();
    } else {
        redirect('industries.php');
    }
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $slug = sanitize($_POST['slug'] ?? '');
    $description = sanitize($_POST['description'] ?? ''); // Plain text description is fine here
    $icon = sanitize($_POST['icon'] ?? 'fas fa-city');
    $display_order = (int)($_POST['display_order'] ?? 0);
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    if (empty($name)) {
        $error = "Name is required.";
    } else {
        // Generate slug if empty
        if (empty($slug)) {
            $slug = generateSlug($name);
        }

        if ($id > 0) {
            // Update
            $stmt = $db->prepare("UPDATE industries SET name=?, slug=?, description=?, icon=?, display_order=?, is_active=? WHERE id=?");
            $stmt->bind_param("ssssiii", $name, $slug, $description, $icon, $display_order, $is_active, $id);
        } else {
            // Insert
            $stmt = $db->prepare("INSERT INTO industries (name, slug, description, icon, display_order, is_active) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssii", $name, $slug, $description, $icon, $display_order, $is_active);
        }

        if ($stmt->execute()) {
            setFlashMessage("Industry saved successfully!", "success");
            redirect('industries.php');
        } else {
            $error = "Database Error: " . $db->error;
        }
    }
}

// Header Output
require_once 'includes/header.php';
?>

<div class="mb-8">
    <a href="industries.php" class="inline-flex items-center text-sm text-slate-500 hover:text-primary mb-2 transition-colors">
        <i class="fas fa-arrow-left mr-2"></i> Back to Industries
    </a>
    <h1 class="text-2xl font-bold text-slate-800 tracking-tight">
        <?php echo $id > 0 ? 'Edit Industry' : 'Add New Industry'; ?>
    </h1>
</div>

<?php if ($error): ?>
    <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-100 text-red-600 font-medium text-sm flex items-center gap-2">
        <i class="fas fa-exclamation-circle"></i> <?php echo e($error); ?>
    </div>
<?php endif; ?>

<form method="POST" class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden max-w-3xl">
    <div class="p-8 space-y-8">
        
        <!-- Basic Info -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="space-y-2">
                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Industry Name *</label>
                <input type="text" name="name" value="<?php echo e($industry['name'] ?? ''); ?>" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all font-medium text-slate-800" placeholder="e.g. Healthcare">
            </div>
            
            <div class="space-y-2">
                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">URL Slug</label>
                <input type="text" name="slug" value="<?php echo e($industry['slug'] ?? ''); ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all font-mono text-sm text-slate-600" placeholder="Auto-generated if left empty">
            </div>
        </div>

        <!-- Description -->
        <div class="space-y-2">
            <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Short Description (Optional)</label>
            <textarea name="description" rows="3" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all text-sm text-slate-700 leading-relaxed"><?php echo e($industry['description'] ?? ''); ?></textarea>
        </div>

        <!-- Meta -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-6 border-t border-slate-100">
             <div class="space-y-2">
                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Icon Class (FontAwesome)</label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                        <i class="fas fa-icons"></i>
                    </span>
                    <input type="text" name="icon" value="<?php echo e($industry['icon'] ?? 'fas fa-city'); ?>" class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all font-mono text-sm text-slate-600" placeholder="fas fa-city">
                </div>
                 <p class="text-[10px] text-slate-400 mt-1">
                    Use <a href="https://fontawesome.com/icons" target="_blank" class="text-primary hover:underline">FontAwesome Free</a> classes (e.g., 'fas fa-hospital', 'fas fa-industry').
                </p>
            </div>
            
            <div class="space-y-2">
                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Display Order</label>
                <input type="number" name="display_order" value="<?php echo e($industry['display_order'] ?? 0); ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-primary focus:ring-4 focus:ring-blue-50 outline-none transition-all text-sm">
            </div>
        </div>
        
        <div class="pt-2">
             <label class="flex items-center gap-3 cursor-pointer group w-fit">
                <div class="relative">
                    <input type="checkbox" name="is_active" class="sr-only peer" <?php echo ($industry['is_active'] ?? 1) ? 'checked' : ''; ?>>
                    <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-100 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
                </div>
                <span class="text-sm font-bold text-slate-600 group-hover:text-slate-800 transition-colors">Active / Visible</span>
            </label>
        </div>

    </div>

    <!-- Actions -->
    <div class="bg-slate-50 p-6 flex justify-end gap-3 border-t border-slate-200">
        <a href="industries.php" class="px-6 py-2.5 bg-white border border-slate-300 text-slate-700 font-bold rounded-xl hover:bg-slate-100 transition-colors text-sm">
            Cancel
        </a>
        <button type="submit" class="px-8 py-2.5 bg-primary text-white font-bold rounded-xl hover:bg-blue-800 transition-colors shadow-lg shadow-blue-500/20 text-sm">
            <?php echo $id > 0 ? 'Update Industry' : 'Create Industry'; ?>
        </button>
    </div>
</form>

<?php require_once 'includes/footer.php'; ?>
