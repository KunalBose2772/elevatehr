<?php
/**
 * Admin Services List
 * Elevate HR Consultancy LLP
 */

require_once 'includes/header.php';

$db = getDB();

// Fetch Data
$query = "SELECT * FROM services ORDER BY display_order ASC, created_at DESC";
$result = $db->query($query);
?>

<div class="mb-8 flex flex-col md:flex-row justify-between items-center gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Services</h1>
        <p class="text-slate-500 text-sm">Manage the services displayed on your website.</p>
    </div>
    <a href="edit-service.php" class="px-6 py-2.5 bg-primary text-white font-bold rounded-xl hover:bg-blue-800 transition-colors shadow-lg shadow-blue-500/20 flex items-center gap-2">
        <i class="fas fa-plus"></i> Add New Service
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden flex flex-col group hover:shadow-lg transition-all duration-300">
                
                <!-- Status Bar -->
                <div class="h-1.5 w-full <?php echo $row['is_active'] ? 'bg-green-500' : 'bg-slate-200'; ?>"></div>
                
                <div class="p-6 flex-1 flex flex-col">
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-12 h-12 rounded-xl bg-blue-50 text-primary flex items-center justify-center text-xl shrink-0">
                             <!-- Using a generic icon if null, or assume class stored in DB -->
                             <!-- If you stored full 'fas fa-icon', use it. If stored filename 'icon.svg', use mapping. -->
                             <!-- We will just show a generic placeholder or try to use what's there purely for visuals -->
                            <i class="fas fa-briefcase"></i>
                        </div>
                        <div class="flex gap-2">
                             <a href="edit-service.php?id=<?php echo $row['id']; ?>" class="w-8 h-8 rounded-lg bg-slate-50 text-slate-500 hover:text-primary hover:bg-blue-50 flex items-center justify-center transition-colors" title="Edit">
                                <i class="fas fa-pen text-xs"></i>
                            </a>
                            <form action="delete-service.php" method="POST" onsubmit="return confirm('Delete this service?');">
                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                <button type="submit" class="w-8 h-8 rounded-lg bg-slate-50 text-slate-500 hover:text-red-600 hover:bg-red-50 flex items-center justify-center transition-colors" title="Delete">
                                    <i class="fas fa-trash-alt text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    <h3 class="text-lg font-bold text-slate-900 mb-2 truncate" title="<?php echo e($row['title']); ?>">
                        <?php echo e($row['title']); ?>
                    </h3>
                    
                    <p class="text-sm text-slate-500 line-clamp-3 mb-6 flex-1">
                        <?php echo e($row['short_description']); ?>
                    </p>
                    
                    <div class="mt-auto flex items-center justify-between pt-4 border-t border-slate-50">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">
                            Order: #<?php echo $row['display_order']; ?>
                        </span>
                        
                        <?php if($row['is_active']): ?>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-green-50 text-green-700 border border-green-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Active
                            </span>
                        <?php else: ?>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-200">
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
                <i class="fas fa-briefcase text-2xl"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-800 mb-2">No Services Found</h3>
            <p class="text-slate-500 text-sm mb-6">Get started by adding your first service offering.</p>
             <a href="edit-service.php" class="px-6 py-2 bg-primary text-white font-bold rounded-lg hover:bg-blue-800 transition-colors text-sm">
                Add Service
            </a>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
