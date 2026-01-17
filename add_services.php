<?php
require_once 'config/config.php';
require_once 'includes/helpers.php';

$db = getDB();

// 1. Check current count
$result = $db->query("SELECT COUNT(*) as count FROM services");
$row = $result->fetch_assoc();
$count = $row['count'];

echo "Current Service Count: " . $count . "\n";

if ($count < 6) {
    // Add "Corporate Training"
    $slug5 = 'corporate-training';
    $chk5 = $db->query("SELECT id FROM services WHERE slug = '$slug5'");
    if ($chk5->num_rows == 0) {
        $stmt = $db->prepare("INSERT INTO services (title, slug, icon, short_description, full_description, is_active, display_order) VALUES (?, ?, ?, ?, ?, 1, 5)");
        $title = "Corporate Training";
        $icon = "icon-corporate.svg"; // Reuse existing
        $short = "Customized training programs to enhance employee skills and leadership capabilities.";
        $full = "We offer comprehensive training and development programs designed to upskill your workforce. From soft skills to leadership workshops, our training modules are tailored to meet your organizational goals.";
        $stmt->bind_param("sssss", $title, $slug5, $icon, $short, $full);
        $stmt->execute();
        echo "Added Corporate Training.\n";
    }

    // Add "Background Verification"
    $slug6 = 'background-verification';
    $chk6 = $db->query("SELECT id FROM services WHERE slug = '$slug6'");
    if ($chk6->num_rows == 0) {
        $stmt = $db->prepare("INSERT INTO services (title, slug, icon, short_description, full_description, is_active, display_order) VALUES (?, ?, ?, ?, ?, 1, 6)");
        $title = "Background Verification";
        $icon = "icon-compliance.svg"; // Reuse existing
        $short = "Comprehensive background checks ensuring you hire trustworthy and verified professionals.";
        $full = "Mitigate risk with our thorough background verification services. We verify education, employment history, and criminal records to ensure you build a safe and compliant workforce.";
        $stmt->bind_param("sssss", $title, $slug6, $icon, $short, $full);
        $stmt->execute();
        echo "Added Background Verification.\n";
    }
} else {
    echo "Already have 6 or more services.\n";
}
?>
