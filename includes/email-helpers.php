<?php
/**
 * Email Helper Functions
 * Handles email sending via SMTP using PHPMailer
 */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/**
 * Send email using SMTP configuration
 * 
 * @param string $to Recipient email address
 * @param string $subject Email subject
 * @param string $body Email body (HTML)
 * @param string $altBody Plain text alternative body
 * @return bool Success status
 */
function getSmtpSetting($db, $key, $default = '') {
    $result = $db->query("SELECT setting_value FROM site_settings WHERE setting_key = '$key'");
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc()['setting_value'];
    }
    return $default;
}

function sendEmail($to, $subject, $body, $altBody = '') {
    // Check if PHPMailer is available
    if (!file_exists(ROOT_PATH . '/vendor/autoload.php')) {
        error_log('PHPMailer not installed. Please run: composer install');
        return false;
    }
    
    require_once ROOT_PATH . '/vendor/autoload.php';
    
    // Get SMTP settings from database
    $db = getDB();
    
    $smtpHost = getSmtpSetting($db, 'smtp_host', SMTP_HOST);
    $smtpPort = getSmtpSetting($db, 'smtp_port', SMTP_PORT);
    $smtpUser = getSmtpSetting($db, 'smtp_user', SMTP_USER);
    $smtpPass = getSmtpSetting($db, 'smtp_pass', SMTP_PASS);
    $smtpSecure = getSmtpSetting($db, 'smtp_secure', defined('SMTP_SECURE') ? SMTP_SECURE : 'ssl');
    $fromName = getSmtpSetting($db, 'mail_from_name', SMTP_FROM_NAME);
    $fromAddress = getSmtpSetting($db, 'mail_from_address', SMTP_USER);
    
    $mail = new PHPMailer(true);
    
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = $smtpHost;
        $mail->SMTPAuth   = true;
        $mail->Username   = $smtpUser;
        $mail->Password   = $smtpPass;
        $mail->SMTPSecure = $smtpSecure === 'ssl' ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = $smtpPort;
        
        // Enable verbose debug output (comment out in production)
        // $mail->SMTPDebug = 2; // Uncomment to see detailed SMTP conversation
        
        // Recipients
        $mail->setFrom($fromAddress, $fromName);
        $mail->addAddress($to);
        $mail->addReplyTo($fromAddress, $fromName);
        
        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;
        $mail->AltBody = $altBody ?: strip_tags($body);
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        $errorMsg = "Email sending failed: {$mail->ErrorInfo}";
        error_log($errorMsg);
        error_log("Exception message: " . $e->getMessage());
        error_log("SMTP Debug Info - Host: {$smtpHost}, Port: {$smtpPort}, User: {$smtpUser}");
        
        // Check for common Gmail errors
        if (strpos($mail->ErrorInfo, 'Username and Password not accepted') !== false) {
            error_log("GMAIL AUTH ERROR: You need to use an App Password, not your regular Gmail password.");
            error_log("Instructions: https://support.google.com/accounts/answer/185833");
        }
        
        return false;
    }
}

/**
 * Send contact form notification email
 * 
 * @param array $data Form data (name, email, phone, subject, message)
 * @return bool Success status
 */
function sendContactFormEmail($data) {
    $subject = "New Contact Form Submission: " . $data['subject'];
    
    $body = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: #1e40af; color: white; padding: 20px; text-align: center; }
            .content { background: #f9fafb; padding: 20px; margin: 20px 0; }
            .field { margin-bottom: 15px; }
            .label { font-weight: bold; color: #1e40af; }
            .value { margin-top: 5px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h2>New Contact Form Submission</h2>
            </div>
            <div class='content'>
                <div class='field'>
                    <div class='label'>Name:</div>
                    <div class='value'>{$data['name']}</div>
                </div>
                <div class='field'>
                    <div class='label'>Email:</div>
                    <div class='value'>{$data['email']}</div>
                </div>
                <div class='field'>
                    <div class='label'>Phone:</div>
                    <div class='value'>{$data['phone']}</div>
                </div>
                <div class='field'>
                    <div class='label'>Subject:</div>
                    <div class='value'>{$data['subject']}</div>
                </div>
                <div class='field'>
                    <div class='label'>Message:</div>
                    <div class='value'>" . nl2br($data['message']) . "</div>
                </div>
            </div>
        </div>
    </body>
    </html>
    ";
    
    $altBody = "New Contact Form Submission\n\n" .
               "Name: {$data['name']}\n" .
               "Email: {$data['email']}\n" .
               "Phone: {$data['phone']}\n" .
               "Subject: {$data['subject']}\n" .
               "Message: {$data['message']}";
    
    return sendEmail(SITE_EMAIL, $subject, $body, $altBody);
}

/**
 * Send career application notification email
 * 
 * @param array $data Application data
 * @return bool Success status
 */
function sendCareerApplicationEmail($data) {
    $subject = "New Career Application: " . $data['name'];
    
    $body = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: #1e40af; color: white; padding: 20px; text-align: center; }
            .content { background: #f9fafb; padding: 20px; margin: 20px 0; }
            .field { margin-bottom: 15px; }
            .label { font-weight: bold; color: #1e40af; }
            .value { margin-top: 5px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h2>New Career Application</h2>
            </div>
            <div class='content'>
                <div class='field'>
                    <div class='label'>Name:</div>
                    <div class='value'>{$data['name']}</div>
                </div>
                <div class='field'>
                    <div class='label'>Email:</div>
                    <div class='value'>{$data['email']}</div>
                </div>
                <div class='field'>
                    <div class='label'>Phone:</div>
                    <div class='value'>{$data['phone']}</div>
                </div>
                " . (isset($data['position']) ? "
                <div class='field'>
                    <div class='label'>Position:</div>
                    <div class='value'>{$data['position']}</div>
                </div>
                " : "") . "
                " . (isset($data['resume_path']) && !empty($data['resume_path']) ? "
                <div class='field'>
                    <div class='label'>Resume:</div>
                    <div class='value'>
                        <a href='" . SITE_URL . "/uploads/{$data['resume_path']}' style='color: #1e40af; text-decoration: none; font-weight: bold;'>
                            📎 Download Resume
                        </a>
                        <br><small style='color: #666;'>Or view in admin panel</small>
                    </div>
                </div>
                " : "") . "
            </div>
        </div>
    </body>
    </html>
    ";
    
    $altBody = "New Career Application\n\n" .
               "Name: {$data['name']}\n" .
               "Email: {$data['email']}\n" .
               "Phone: {$data['phone']}\n" .
               (isset($data['position']) ? "Position: {$data['position']}\n" : "");
    
    return sendEmail(SITE_EMAIL, $subject, $body, $altBody);
}

/**
 * Send test email
 * 
 * @param string $to Recipient email
 * @return bool Success status
 */
function sendTestEmail($to) {
    $subject = "Test Email from " . SITE_NAME;
    
    $body = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: #1e40af; color: white; padding: 20px; text-align: center; }
            .content { background: #f9fafb; padding: 20px; margin: 20px 0; text-align: center; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h2>Test Email</h2>
            </div>
            <div class='content'>
                <p>This is a test email from <strong>" . SITE_NAME . "</strong>.</p>
                <p>If you received this email, your SMTP configuration is working correctly!</p>
                <p><small>Sent at: " . date('Y-m-d H:i:s') . "</small></p>
            </div>
        </div>
    </body>
    </html>
    ";
    
    $altBody = "This is a test email from " . SITE_NAME . ". If you received this email, your SMTP configuration is working correctly!";
    
    return sendEmail($to, $subject, $body, $altBody);
}
