<?php
/**
 * Admin Industries List
 * Elevate HR Consultancy LLP
 */

require_once 'includes/header.php';

$db = getDB();

// Fetch Data
$query = "SELECT * FROM industries ORDER BY display_order ASC, created_at DESC";
$result = $db->query($query);
?>

<div class="mb-8 flex flex-col md:flex-row justify-between items-center gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Industries</h1>
        <p class="text-slate-500 text-sm">Manage the industries where you provide services.</p>
    </div>
    <a href="edit-industry.php" class="px-6 py-2.5 bg-primary text-white font-bold rounded-xl hover:bg-blue-800 transition-colors shadow-lg shadow-blue-500/20 flex items-center gap-2">
        <i class="fas fa-plus"></i> Add New Industry
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden flex flex-col group hover:shadow-lg transition-all duration-300">
                
                <!-- Status Bar -->
                <div class="h-1.5 w-full <?php echo $row['is_active'] ? 'bg-indigo-500' : 'bg-slate-200'; ?>"></div>
                
                <div class="p-6 flex-1 flex flex-col text-center items-center">
                    <div class="w-14 h-14 rounded-full bg-slate-50 border border-slate-100 text-indigo-600 flex items-center justify-center text-2xl mb-4 group-hover:scale-110 transition-transform">
                             <!-- Icon Handling -->
                             <?php
                             $iconClass = 'fas fa-city'; // Default
                             if (strpos($row['icon'], 'fa-') !== false) {
                                 // Stored as class string
                                 $iconClass = $row['icon'];
                             }  
                             // Note: In real setup, you might image-base it, but standardizing to FontAwesome here for simplicity
                             ?>
                            <i class="<?php echo $iconClass; ?>"></i>
                    </div>
                    
                    <h3 class="text-lg font-bold text-slate-900 mb-1">
                        <?php echo e($row['name']); ?>
                    </h3>
                    
                    <p class="text-xs text-slate-500 mb-6">
                        /<?php echo e($row['slug']); ?>
                    </p>
                    
                    <div class="mt-auto w-full flex items-center justify-between pt-4 border-t border-slate-50">
                        <div class="flex gap-2">
                             <a href="edit-industry.php?id=<?php echo $row['id']; ?>" class="w-8 h-8 rounded-lg bg-slate-50 text-slate-500 hover:text-primary hover:bg-blue-50 flex items-center justify-center transition-colors shadow-sm" title="Edit">
                                <i class="fas fa-pen text-xs"></i>
                            </a>
                            <form action="delete-industry.php" method="POST" onsubmit="return confirm('Delete this industry?');">
                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                <button type="submit" class="w-8 h-8 rounded-lg bg-slate-50 text-slate-500 hover:text-red-600 hover:bg-red-50 flex items-center justify-center transition-colors shadow-sm" title="Delete">
                                    <i class="fas fa-trash-alt text-xs"></i>
                                </button>
                            </form>
                        </div>

                        <?php if($row['is_active']): ?>
                            <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-green-50 text-green-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Active
                            </span>
                        <?php else: ?>
                            <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500">
                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Inactive
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="col-span-full py-12 text-center bg-white rounded-2xl border border-dashed border-slate-300">
            <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-400">
                <i class="fas fa-city text-2xl"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-800 mb-2">No Industries Found</h3>
            <p class="text-slate-500 text-sm mb-6">Start defining your target markets.</p>
             <a href="edit-industry.php" class="px-6 py-2 bg-primary text-white font-bold rounded-lg hover:bg-blue-800 transition-colors text-sm">
                Add Industry
            </a>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
