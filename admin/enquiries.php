<?php
/**
 * Admin Enquiries List - Unified (General & Career)
 * Elevate HR Consultancy LLP
 */

require_once 'includes/header.php';

$db = getDB();

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Filter Logic setup
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$status = isset($_GET['status']) ? sanitize($_GET['status']) : '';
$type_filter = isset($_GET['type']) ? sanitize($_GET['type']) : ''; // 'general' or 'career'

// Build Where Clauses separate for each table for optimization (or just basic string hacking)
// For Union, it's easier to wrap the Union in a subquery or apply filters inside each select. 
// Let's use string building for each part.

// General Restrictions
$general_where = "1=1";
$career_where = "1=1";

if (!empty($search)) {
    $general_where .= " AND (name LIKE '%$search%' OR email LIKE '%$search%' OR subject LIKE '%$search%')";
    $career_where .= " AND (name LIKE '%$search%' OR email LIKE '%$search%')";
}

if (!empty($status)) {
    if ($status === 'read') {
        $general_where .= " AND is_read = 1";
        $career_where .= " AND status != 'new'";
    }
    if ($status === 'unread') {
        $general_where .= " AND is_read = 0";
        $career_where .= " AND status = 'new'";
    }
}

// Construct Query Parts
$select_general = "SELECT id, name, email, phone, subject, message, created_at, is_read as read_status, 'general' as type, NULL as cv_link FROM contact_submissions WHERE $general_where";

$select_career = "SELECT id, name, email, phone, 'Career Application' as subject, 'Application Submitted' as message, created_at, (CASE WHEN status='new' THEN 0 ELSE 1 END) as read_status, 'career' as type, resume_path as cv_link FROM applications WHERE $career_where";

// Final combined query
if ($type_filter === 'general') {
    $union_query = $select_general;
} elseif ($type_filter === 'career') {
    $union_query = $select_career;
} else {
    $union_query = "($select_general) UNION ALL ($select_career)";
}

// Get Total Count (Need to wrap in subquery for accurate count of UNION)
$countResult = $db->query("SELECT COUNT(*) as count FROM ($union_query) as combined_table");
$total = $countResult ? $countResult->fetch_assoc()['count'] : 0;
$totalPages = ceil($total / $limit);

// Get Data
$final_query = "$union_query ORDER BY created_at DESC LIMIT $offset, $limit";
$result = $db->query($final_query);
?>

<div class="mb-8 flex flex-col md:flex-row justify-between items-center gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Inbox & Applications</h1>
        <p class="text-slate-500 text-sm">Manage general enquiries and career applications.</p>
    </div>
</div>

<!-- Filters -->
<div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200 mb-6">
    <form method="GET" class="flex flex-col md:flex-row gap-4">
        <div class="flex-1">
            <input type="text" name="search" value="<?php echo e($search); ?>" placeholder="Search sender, email..." class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-primary text-sm">
        </div>
        <div class="w-full md:w-48">
            <select name="type" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-primary text-sm text-slate-600">
                <option value="">All Types</option>
                <option value="general" <?php echo $type_filter === 'general' ? 'selected' : ''; ?>>General Enquiry</option>
                <option value="career" <?php echo $type_filter === 'career' ? 'selected' : ''; ?>>Job Application</option>
            </select>
        </div>
        <div class="w-full md:w-48">
            <select name="status" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-primary text-sm text-slate-600">
                <option value="">All Status</option>
                <option value="read" <?php echo $status === 'read' ? 'selected' : ''; ?>>Read / Reviewed</option>
                <option value="unread" <?php echo $status === 'unread' ? 'selected' : ''; ?>>Unread (New)</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="px-6 py-2 bg-primary text-white font-bold rounded-lg hover:bg-blue-800 transition-colors text-sm">
                Filter
            </button>
            <?php if(!empty($search) || !empty($status) || !empty($type_filter)): ?>
            <a href="enquiries.php" class="px-6 py-2 bg-slate-100 text-slate-600 font-bold rounded-lg hover:bg-slate-200 transition-colors text-sm flex items-center justify-center">
                Reset
            </a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Table -->
<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-100">
                    <th class="py-4 px-6 text-xs font-bold uppercase tracking-wider text-slate-500">Date</th>
                    <th class="py-4 px-6 text-xs font-bold uppercase tracking-wider text-slate-500">Type</th>
                    <th class="py-4 px-6 text-xs font-bold uppercase tracking-wider text-slate-500">Sender</th>
                    <th class="py-4 px-6 text-xs font-bold uppercase tracking-wider text-slate-500">Details</th>
                    <th class="py-4 px-6 text-xs font-bold uppercase tracking-wider text-slate-500">Status</th>
                    <th class="py-4 px-6 text-xs font-bold uppercase tracking-wider text-slate-500 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="py-4 px-6 align-top whitespace-nowrap">
                            <div class="font-bold text-slate-700 text-sm"><?php echo date('M d, Y', strtotime($row['created_at'])); ?></div>
                            <div class="text-xs text-slate-400"><?php echo date('h:i A', strtotime($row['created_at'])); ?></div>
                        </td>
                        <td class="py-4 px-6 align-top">
                            <?php if ($row['type'] === 'career'): ?>
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[10px] font-bold bg-indigo-50 text-indigo-600 uppercase tracking-wide">
                                    <i class="fas fa-briefcase"></i> Career
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-600 uppercase tracking-wide">
                                    <i class="fas fa-comment-alt"></i> Enquiry
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="py-4 px-6 align-top">
                            <div class="font-bold text-slate-800 text-sm mb-0.5"><?php echo e($row['name']); ?></div>
                            <div class="text-xs text-slate-500 flex items-center gap-1">
                                <i class="far fa-envelope"></i> <?php echo e($row['email']); ?>
                            </div>
                            <?php if(!empty($row['phone'])): ?>
                            <div class="text-xs text-slate-500 flex items-center gap-1 mt-0.5">
                                <i class="fas fa-phone-alt text-[10px]"></i> <?php echo e($row['phone']); ?>
                            </div>
                            <?php endif; ?>
                        </td>
                        <td class="py-4 px-6 align-top">
                            <span class="text-sm text-slate-700 font-medium block mb-1"><?php echo e($row['subject'] ?: 'No Subject'); ?></span>
                            <?php if($row['type'] === 'career'): ?>
                                <?php if($row['cv_link']): ?>
                                    <a href="<?php echo upload($row['cv_link']); ?>" target="_blank" class="text-xs text-blue-600 hover:underline flex items-center gap-1">
                                        <i class="fas fa-paperclip"></i> View Resume
                                    </a>
                                <?php endif; ?>
                            <?php else: ?>
                                <p class="text-xs text-slate-500 line-clamp-1 max-w-[200px]"><?php echo substr(strip_tags($row['message']), 0, 80); ?>...</p>
                            <?php endif; ?>
                        </td>
                        <td class="py-4 px-6 align-top">
                             <?php if ($row['read_status']): ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-600">
                                    Read/Seen
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-600 border border-red-200">
                                    New
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="py-4 px-6 align-top text-right whitespace-nowrap">
                            <a href="view-enquiry.php?id=<?php echo $row['id']; ?>&type=<?php echo $row['type']; ?>" class="inline-flex items-center gap-2 px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-slate-600 hover:text-primary hover:border-primary text-xs font-bold transition-all shadow-sm">
                                <i class="fas fa-eye"></i> View
                            </a>
                            <form action="delete-enquiry.php" method="POST" class="inline-block ml-2" onsubmit="return confirm('Are you sure you want to delete this record?');">
                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                <input type="hidden" name="type" value="<?php echo $row['type']; ?>">
                                <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-red-400 hover:bg-red-50 hover:text-red-600 transition-colors">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="py-12 text-center text-slate-400">
                            <i class="fas fa-inbox text-4xl mb-3 block opacity-20"></i>
                            No inbox items found matching your criteria.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
    <div class="px-6 py-4 border-t border-slate-100 flex justify-between items-center bg-slate-50">
        <span class="text-xs text-slate-500">Showing page <?php echo $page; ?> of <?php echo $totalPages; ?></span>
        <div class="flex gap-2">
            <?php if ($page > 1): ?>
            <a href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo urlencode($status); ?>&type=<?php echo urlencode($type_filter); ?>" class="px-3 py-1 bg-white border border-slate-200 rounded text-slate-600 text-xs font-bold hover:bg-slate-100">Previous</a>
            <?php endif; ?>
            
            <?php for($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo urlencode($status); ?>&type=<?php echo urlencode($type_filter); ?>" class="px-3 py-1 rounded text-xs font-bold <?php echo $i == $page ? 'bg-primary text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-100'; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
            
            <?php if ($page < $totalPages): ?>
            <a href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo urlencode($status); ?>&type=<?php echo urlencode($type_filter); ?>" class="px-3 py-1 bg-white border border-slate-200 rounded text-slate-600 text-xs font-bold hover:bg-slate-100">Next</a>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
