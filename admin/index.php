<?php
/**
 * Admin Dashboard Home - Redesigned
 * Elevate HR Consultancy LLP
 */

require_once 'includes/header.php';

// Get Stats
$db = getDB();

// Recent Enquiries
$enquiriesQuery = "SELECT * FROM contact_submissions ORDER BY created_at DESC LIMIT 5";
$enquiriesResult = $db->query($enquiriesQuery);

// Counts
$enquiryCountGeneral = $db->query("SELECT COUNT(*) as count FROM contact_submissions")->fetch_assoc()['count'];
$enquiryCountCareer = $db->query("SELECT COUNT(*) as count FROM applications")->fetch_assoc()['count'];
$enquiryCount = $enquiryCountGeneral + $enquiryCountCareer;

$serviceCount = $db->query("SELECT COUNT(*) as count FROM services")->fetch_assoc()['count'];

$unreadGeneral = $db->query("SELECT COUNT(*) as count FROM contact_submissions WHERE is_read = 0")->fetch_assoc()['count'];
$unreadCareer = $db->query("SELECT COUNT(*) as count FROM applications WHERE status = 'new'")->fetch_assoc()['count'];
$unreadCount = $unreadGeneral + $unreadCareer;

// Calculate growth percentage (current month vs last month)
$currentMonth = date('Y-m');
$lastMonth = date('Y-m', strtotime('-1 month'));

// Combined Monthly Counts
$currentGeneral = $db->query("SELECT COUNT(*) as count FROM contact_submissions WHERE DATE_FORMAT(created_at, '%Y-%m') = '$currentMonth'")->fetch_assoc()['count'];
$currentCareer = $db->query("SELECT COUNT(*) as count FROM applications WHERE DATE_FORMAT(created_at, '%Y-%m') = '$currentMonth'")->fetch_assoc()['count'];
$currentMonthCount = $currentGeneral + $currentCareer;

$lastGeneral = $db->query("SELECT COUNT(*) as count FROM contact_submissions WHERE DATE_FORMAT(created_at, '%Y-%m') = '$lastMonth'")->fetch_assoc()['count'];
$lastCareer = $db->query("SELECT COUNT(*) as count FROM applications WHERE DATE_FORMAT(created_at, '%Y-%m') = '$lastMonth'")->fetch_assoc()['count'];
$lastMonthCount = $lastGeneral + $lastCareer;

if ($lastMonthCount > 0) {
    $growthPercentage = round((($currentMonthCount - $lastMonthCount) / $lastMonthCount) * 100);
} else {
    $growthPercentage = $currentMonthCount > 0 ? 100 : 0;
}
$isGrowthPositive = $growthPercentage >= 0;
?>

<div class="mb-10">
    <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight mb-2">Welcome back, <?php echo e($username); ?> 👋</h1>
    <p class="text-slate-500 font-medium">Here's what's happening with your business today.</p>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
    
    <!-- Enquiries Card -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-lg transition-all duration-300">
        <div class="absolute right-0 top-0 opacity-5 w-32 h-32 bg-blue-500 rounded-full blur-2xl transform translate-x-1/2 -translate-y-1/2 group-hover:opacity-10 transition-opacity"></div>
        <div class="flex justify-between items-start">
             <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Total Enquiries</p>
                <h3 class="text-3xl font-extrabold text-slate-800"><?php echo $enquiryCount; ?></h3>
             </div>
             <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl shadow-sm">
                 <i class="fas fa-envelope"></i>
             </div>
        </div>
        <div class="mt-4 flex items-center text-xs font-medium <?php echo $isGrowthPositive ? 'text-emerald-600 bg-emerald-50' : 'text-red-600 bg-red-50'; ?> w-fit px-2 py-1 rounded-lg">
             <i class="fas fa-arrow-<?php echo $isGrowthPositive ? 'up' : 'down'; ?> mr-1"></i> 
             <?php echo abs($growthPercentage); ?>% <?php echo $isGrowthPositive ? 'increase' : 'decrease'; ?>
        </div>
    </div>
    
    <!-- Unread Messages Card -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-lg transition-all duration-300">
         <div class="absolute right-0 top-0 opacity-5 w-32 h-32 bg-red-500 rounded-full blur-2xl transform translate-x-1/2 -translate-y-1/2 group-hover:opacity-10 transition-opacity"></div>
        <div class="flex justify-between items-start">
             <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Unread Messages</p>
                <h3 class="text-3xl font-extrabold text-slate-800"><?php echo $unreadCount; ?></h3>
             </div>
             <div class="w-12 h-12 rounded-xl bg-red-50 text-red-600 flex items-center justify-center text-xl shadow-sm">
                 <i class="fas fa-bell"></i>
             </div>
        </div>
        <div class="mt-4 flex items-center text-xs font-medium text-slate-500">
             <span class="w-2 h-2 rounded-full bg-red-500 mr-2 animate-pulse"></span> Requires attention
        </div>
    </div>
    
    <!-- Services Card -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-lg transition-all duration-300">
         <div class="absolute right-0 top-0 opacity-5 w-32 h-32 bg-emerald-500 rounded-full blur-2xl transform translate-x-1/2 -translate-y-1/2 group-hover:opacity-10 transition-opacity"></div>
        <div class="flex justify-between items-start">
             <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Total Services</p>
                <h3 class="text-3xl font-extrabold text-slate-800"><?php echo $serviceCount; ?></h3>
             </div>
             <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shadow-sm">
                 <i class="fas fa-briefcase"></i>
             </div>
        </div>
         <div class="mt-4 flex items-center text-xs font-medium text-slate-500">
             Published on website
        </div>
    </div>

</div>

<!-- Recent Activity / Enquiries -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="px-8 py-6 border-b border-slate-100 flex justify-between items-center">
        <div>
            <h3 class="text-lg font-bold text-slate-800">Recent Enquiries</h3>
            <p class="text-sm text-slate-500">Latest messages from potential clients and candidates.</p>
        </div>
        <a href="enquiries.php" class="text-sm font-bold text-primary hover:text-blue-900 transition-colors">View All</a>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse table-auto">
            <thead>
                <tr>
                    <th class="bg-slate-50">Date</th>
                    <th class="bg-slate-50">Name</th>
                    <th class="bg-slate-50">Subject</th>
                    <th class="bg-slate-50">Status</th>
                    <th class="bg-slate-50 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php if ($enquiriesResult->num_rows > 0): ?>
                    <?php while ($row = $enquiriesResult->fetch_assoc()): ?>
                    <tr class="hover:bg-slate-50/50 transition-colors group">
                        <td class="py-4 px-6">
                            <div class="font-bold text-slate-700 text-sm"><?php echo date('M d, Y', strtotime($row['created_at'])); ?></div>
                            <div class="text-xs text-slate-400"><?php echo date('h:i A', strtotime($row['created_at'])); ?></div>
                        </td>
                        <td class="py-4 px-6">
                            <div class="font-bold text-slate-800"><?php echo e($row['name']); ?></div>
                            <div class="text-xs text-slate-500"><?php echo e($row['email']); ?></div>
                        </td>
                        <td class="py-4 px-6">
                            <span class="text-sm text-slate-600 font-medium"><?php echo e($row['subject'] ?: 'No Subject'); ?></span>
                        </td>
                        <td class="py-4 px-6">
                            <?php if ($row['is_read']): ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-600">
                                    Read
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-600 border border-red-200">
                                    New
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="py-4 px-6 text-right">
                            <a href="view-enquiry.php?id=<?php echo $row['id']; ?>" class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-white border border-slate-200 text-slate-400 hover:text-primary hover:border-primary transition-all shadow-sm">
                                <i class="fas fa-eye text-xs"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="py-12 text-center text-slate-400">
                            <i class="fas fa-inbox text-4xl mb-3 block opacity-20"></i>
                            No enquiries found recently.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
