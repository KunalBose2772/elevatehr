<?php
/**
 * View Enquiry / Application Details
 * Elevate HR Consultancy LLP
 */

require_once 'includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
// Default to general if not specified
$type = isset($_GET['type']) ? sanitize($_GET['type']) : 'general'; 

$db = getDB();

if ($id === 0) {
    redirect('enquiries.php');
}

$enquiry = [];

if ($type === 'general') {
    // Mark as read
    $updateStmt = $db->prepare("UPDATE contact_submissions SET is_read = 1 WHERE id = ?");
    $updateStmt->bind_param("i", $id);
    $updateStmt->execute();

    // Fetch Enquiry
    $stmt = $db->prepare("SELECT * FROM contact_submissions WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        redirect('enquiries.php');
    }

    $row = $result->fetch_assoc();
    // Normalize
    $enquiry = $row;
    $enquiry['id'] = $row['id'];
    $enquiry['name'] = $row['name'];
    $enquiry['type_label'] = 'General Enquiry';
    $enquiry['read_status'] = $row['is_read'];
    $enquiry['message_content'] = $row['message'];
    $enquiry['is_cv'] = false;
} elseif ($type === 'career') {
    // Mark as reviewed (if new)
    $stmtCheck = $db->prepare("SELECT status FROM applications WHERE id = ?");
    $stmtCheck->bind_param("i", $id);
    $stmtCheck->execute();
    $resCheck = $stmtCheck->get_result();
    
    if ($resCheck->num_rows > 0) {
        $currStatus = $resCheck->fetch_assoc()['status'];
        if ($currStatus === 'new') {
            $updateStmt = $db->prepare("UPDATE applications SET status = 'reviewed' WHERE id = ?");
            $updateStmt->bind_param("i", $id);
            $updateStmt->execute();
            $enquiry['read_status'] = 1; // Just marked as read
        } else {
            $enquiry['read_status'] = 1; // Already reviewed/contacted
        }
    }

    // Fetch Application
    $stmt = $db->prepare("SELECT * FROM applications WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        redirect('enquiries.php');
    }

    $row = $result->fetch_assoc();
    // Normalize
    $enquiry = $row;
    $enquiry['id'] = $row['id'];
    $enquiry['name'] = $row['name'];
    $enquiry['subject'] = 'Job Application';
    $enquiry['type_label'] = 'Job Application';
    $enquiry['message_content'] = 'Application submitted. Please review the attached resume.';
    $enquiry['is_cv'] = true;
    $enquiry['cv_link'] = $row['resume_path'];
} else {
    redirect('enquiries.php');
}
?>

<!-- Header -->
<div class="mb-8 flex items-center justify-between">
    <div>
         <a href="enquiries.php" class="inline-flex items-center text-sm text-slate-500 hover:text-primary mb-2 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i> Back to List
        </a>
        <h1 class="text-2xl font-bold text-slate-800 flex items-center gap-3">
            <?php echo $enquiry['type_label']; ?> Details
            <?php if ($enquiry['read_status']): ?>
                <span class="text-xs font-medium bg-slate-100 text-slate-600 px-2 py-1 rounded">Read/Reviewed</span>
            <?php else: ?>
                <span class="text-xs font-medium bg-red-100 text-red-600 px-2 py-1 rounded">New</span>
            <?php endif; ?>
        </h1>
    </div>
    
    <div class="flex gap-3">
        <a href="mailto:<?php echo e($enquiry['email']); ?>" class="px-6 py-2 bg-primary text-white font-bold rounded-lg hover:bg-blue-800 transition-colors shadow-lg shadow-blue-500/20 flex items-center gap-2">
            <i class="fas fa-reply"></i> Reply via Email
        </a>
        <form action="delete-enquiry.php" method="POST" onsubmit="return confirm('Delete this record permanently?');">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <input type="hidden" name="type" value="<?php echo $type; ?>">
            <button type="submit" class="px-4 py-2 bg-white border border-red-200 text-red-600 font-bold rounded-lg hover:bg-red-50 transition-colors flex items-center gap-2">
                <i class="fas fa-trash-alt"></i> Delete
            </button>
        </form>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <!-- Left: Message Content -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 h-full">
             <div class="flex items-center justify-between mb-6 pb-6 border-b border-slate-100">
                <div>
                     <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-2">Subject</span>
                     <h2 class="text-xl font-bold text-slate-900"><?php echo e($enquiry['subject'] ?: 'No Subject Provided'); ?></h2>
                </div>
             </div>
             
             <div>
                 <?php if($enquiry['is_cv']): ?>
                    <div class="bg-blue-50 border border-blue-100 rounded-xl p-6 flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600">
                             <i class="fas fa-file-pdf text-2xl"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-800">Attached Resume/CV</h4>
                            <a href="<?php echo upload($enquiry['cv_link']); ?>" target="_blank" class="text-sm text-primary font-bold hover:underline">
                                View / Download Document &rarr;
                            </a>
                        </div>
                    </div>
                 <?php endif; ?>

                 <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-4">Message / Notes</span>
                 <div class="prose prose-slate max-w-none text-slate-700 leading-loose">
                     <?php echo nl2br(e($enquiry['message_content'])); ?>
                 </div>
             </div>
        </div>
    </div>
    
    <!-- Right: Sender Info -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sticky top-24">
            <h3 class="text-lg font-bold text-slate-800 mb-6 border-b border-slate-100 pb-4">Sender Information</h3>
            
            <div class="space-y-6">
                <!-- Name -->
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 shrink-0">
                        <i class="fas fa-user"></i>
                    </div>
                    <div>
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wide block mb-1">Full Name</span>
                        <p class="font-bold text-slate-900"><?php echo e($enquiry['name']); ?></p>
                    </div>
                </div>
                
                <!-- Email -->
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 shrink-0">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div>
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wide block mb-1">Email Address</span>
                        <a href="mailto:<?php echo e($enquiry['email']); ?>" class="font-bold text-primary hover:underline break-all"><?php echo e($enquiry['email']); ?></a>
                    </div>
                </div>
                
                 <!-- Phone -->
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 shrink-0">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div>
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wide block mb-1">Phone Number</span>
                         <?php if(!empty($enquiry['phone'])): ?>
                            <a href="tel:<?php echo e($enquiry['phone']); ?>" class="font-bold text-slate-900 hover:text-primary"><?php echo e($enquiry['phone']); ?></a>
                        <?php else: ?>
                            <span class="text-slate-400 italic">Not Provided</span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Date -->
                <div class="flex items-start gap-4 pt-4 border-t border-slate-100">
                    <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 shrink-0">
                        <i class="far fa-clock"></i>
                    </div>
                    <div>
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wide block mb-1">Received On</span>
                        <p class="font-medium text-slate-700 text-sm">
                            <?php echo date('F j, Y', strtotime($enquiry['created_at'])); ?> <br>
                            <span class="text-xs text-slate-500"><?php echo date('g:i A', strtotime($enquiry['created_at'])); ?></span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
