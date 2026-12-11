<?php
// Enable error reporting for debugging during development
// ini_set('display_errors', 1);
// error_reporting(E_ALL);

header('Content-Type: application/json');

// Include PHPMailer autoloader (installed via Composer)
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

// ==========================================
// CONFIGURATION: UPDATE THESE SETTINGS
// ==========================================
$smtp_host = 'smtp.gmail.com';             // Google Workspace SMTP server
$smtp_user = 'hello@q4iltd.com'; // e.g., you@yourdomain.com
$smtp_pass = 'ufhjgxnlijlmvtij';           // App Password generated in Google Account
$recipient_email = 'michael.a@q4iltd.com';  // Where should the form submissions go?
$from_name = 'Website Discovery Form';      // Name shown on the email
// ==========================================

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Anti-Spam Honeypot Check
    if (!empty($_POST['website_url_check'])) {
        // A bot filled out the hidden field. Return a fake success message without sending the email.
        echo json_encode(['success' => true, 'message' => 'Message has been sent']);
        exit;
    }

    // Helper function to safely get and sanitize POST data
    function getPostData($key, $default = 'Not provided') {
        if (!isset($_POST[$key])) return $default;
        
        if (is_array($_POST[$key])) {
            return implode(', ', array_map('htmlspecialchars', $_POST[$key]));
        }
        
        $val = trim($_POST[$key]);
        return empty($val) ? $default : htmlspecialchars($val);
    }

    // 1. Business Overview
    $businessName = getPostData('businessName');
    $businessDescription = getPostData('businessDescription');

    // 2. Training & School
    $courseDetails = getPostData('courseDetails');
    $courseFormat = getPostData('courseFormat');
    $studentExperience = getPostData('studentExperience');
    $enrollmentDetails = getPostData('enrollmentDetails');

    // 3. Shop & E-commerce
    $productsToSell = getPostData('productsToSell');
    $materialsToolsInfo = getPostData('materialsToolsInfo');
    $finishedJewelryInfo = getPostData('finishedJewelryInfo');
    $productReadiness = getPostData('productReadiness');

    // 4. Payment & Fulfillment
    $paymentGateways = getPostData('paymentGateways');
    $paymentGatewayOther = getPostData('paymentGatewayOther');
    if (strpos($paymentGateways, 'Other') !== false && $paymentGatewayOther !== 'Not provided') {
        $paymentGateways = str_replace('Other', 'Other (' . $paymentGatewayOther . ')', $paymentGateways);
    }
    $fulfillmentOptions = getPostData('fulfillmentOptions');
    $policiesInfo = getPostData('policiesInfo');

    // 5. Vision & Launch
    $primaryGoal = getPostData('primaryGoal');
    $requiredPages = getPostData('requiredPages');
    $inspirationLinks = getPostData('inspirationLinks');
    $technicalSetup = getPostData('technicalSetup');
    $timeline = getPostData('timeline');

    // 6. Brand Assets
    $brandAssets = getPostData('brandAssets');

    // 7. Additional Requirements
    $socialMediaService = getPostData('socialMediaService', 'No');
    $additionalInfo = getPostData('additionalInfo');

    // Build the HTML Email Template
    $emailBody = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            h2 { color: #8a2be2; border-bottom: 2px solid #8a2be2; padding-bottom: 5px; }
            table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
            th, td { padding: 10px; text-align: left; border: 1px solid #ddd; }
            th { background-color: #f8f9fa; width: 30%; }
        </style>
    </head>
    <body>
        <div style='max-width: 800px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1);'>
            <h1 style='text-align: center; color: #8a2be2;'>New Website Discovery Form Submission</h1>
            
            <h2>1. Business Overview</h2>
            <table>
                <tr><th>Business Name</th><td>{$businessName}</td></tr>
                <tr><th>Description</th><td>" . nl2br($businessDescription) . "</td></tr>
            </table>

            <h2>2. Training & School Section</h2>
            <table>
                <tr><th>Course Details</th><td>" . nl2br($courseDetails) . "</td></tr>
                <tr><th>Course Format</th><td>{$courseFormat}</td></tr>
                <tr><th>Student Experience</th><td>{$studentExperience}</td></tr>
                <tr><th>Enrollment Details</th><td>" . nl2br($enrollmentDetails) . "</td></tr>
            </table>

            <h2>3. Shop & E-commerce</h2>
            <table>
                <tr><th>Products to Sell</th><td>{$productsToSell}</td></tr>
                <tr><th>Materials & Tools Info</th><td>" . nl2br($materialsToolsInfo) . "</td></tr>
                <tr><th>Finished Jewelry Info</th><td>" . nl2br($finishedJewelryInfo) . "</td></tr>
                <tr><th>Product Readiness</th><td>{$productReadiness}</td></tr>
            </table>

            <h2>4. Payment & Fulfillment</h2>
            <table>
                <tr><th>Payment Gateways</th><td>{$paymentGateways}</td></tr>
                <tr><th>Fulfillment Options</th><td>{$fulfillmentOptions}</td></tr>
                <tr><th>Policies</th><td>" . nl2br($policiesInfo) . "</td></tr>
            </table>

            <h2>5. Website Vision & Technical Launch</h2>
            <table>
                <tr><th>Primary Goal</th><td>" . nl2br($primaryGoal) . "</td></tr>
                <tr><th>Required Pages</th><td>{$requiredPages}</td></tr>
                <tr><th>Inspiration Links</th><td>" . nl2br($inspirationLinks) . "</td></tr>
                <tr><th>Technical Setup</th><td>" . nl2br($technicalSetup) . "</td></tr>
                <tr><th>Timeline</th><td>{$timeline}</td></tr>
            </table>

            <h2>6. Brand Assets</h2>
            <table>
                <tr><th>Available Assets</th><td>{$brandAssets}</td></tr>
            </table>

            <h2>7. Additional Requirements</h2>
            <table>
                <tr><th>Interested in Social Media Content Creation?</th><td>{$socialMediaService}</td></tr>
                <tr><th>Additional Info</th><td>" . nl2br($additionalInfo) . "</td></tr>
            </table>
            
            <p style='text-align: center; margin-top: 30px; font-size: 0.9em; color: #777;'>
                Submitted on " . date('Y-m-d H:i:s') . "
            </p>
        </div>
    </body>
    </html>
    ";

    // Initialize PHPMailer
    $mail = new PHPMailer(true);

    try {
        // Server settings
        // $mail->SMTPDebug = SMTP::DEBUG_SERVER;      // Enable verbose debug output (uncomment for debugging)
        $mail->isSMTP();                             // Send using SMTP
        $mail->Host       = $smtp_host;              // Set the SMTP server to send through
        $mail->SMTPAuth   = true;                    // Enable SMTP authentication
        $mail->Username   = $smtp_user;              // SMTP username
        $mail->Password   = $smtp_pass;              // SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Enable TLS encryption
        $mail->Port       = 587;                     // TCP port to connect to

        // Recipients
        $mail->setFrom($smtp_user, $from_name);
        $mail->addAddress($recipient_email);         // Add a recipient
        $mail->addReplyTo($smtp_user, $from_name);

        // Content
        $mail->isHTML(true);                         // Set email format to HTML
        $mail->Subject = 'New Discovery Form: ' . $businessName;
        $mail->Body    = $emailBody;
        $mail->AltBody = strip_tags(str_replace(['<br>', '</th>', '</td></tr>'], ["\n", ': ', "\n"], $emailBody));

        // If placeholders are not filled, don't attempt to send to avoid hard errors
        if ($smtp_user == 'YOUR_GOOGLE_WORKSPACE_EMAIL' || $smtp_pass == 'YOUR_APP_PASSWORD') {
            echo json_encode([
                'success' => false,
                'message' => 'Server configuration error: SMTP credentials not set. Please update process_bead_form.php with your Google Workspace credentials.'
            ]);
            exit;
        }

        $mail->send();
        echo json_encode(['success' => true, 'message' => 'Message has been sent']);
        
    } catch (Exception $e) {
        echo json_encode([
            'success' => false, 
            'message' => "Message could not be sent. Mailer Error: {$mail->ErrorInfo}"
        ]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>
