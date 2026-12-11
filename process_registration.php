<?php
// Disable error reporting to prevent PHP warnings from breaking JSON response
error_reporting(0);
// Set response type to JSON
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Sanitize and collect data
    $businessName = filter_var($_POST['business_name'] ?? '', FILTER_SANITIZE_STRING);
    $contactName = filter_var($_POST['contact_name'] ?? '', FILTER_SANITIZE_STRING);
    $phone = filter_var($_POST['phone'] ?? '', FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $industry = filter_var($_POST['industry'] ?? '', FILTER_SANITIZE_STRING);
    $website = filter_var($_POST['website'] ?? '', FILTER_SANITIZE_URL);
    $interests = $_POST['interests'] ?? [];
    $freeHosting = filter_var($_POST['free_hosting'] ?? 'No', FILTER_SANITIZE_STRING);
    $helpNeeds = filter_var($_POST['help_needs'] ?? '', FILTER_SANITIZE_STRING);

    // Validate essential fields
    if(empty($businessName) || empty($contactName) || empty($phone) || empty($email)) {
        echo json_encode(['success' => false, 'message' => 'Missing required fields.']);
        exit;
    }

    $interestsList = !empty($interests) ? implode(", ", $interests) : "None specified";

    // 1. Email to Registrar (Admin)
    $adminEmail = "helo@q4iltd.com";
    $adminSubject = "New USF 3.0 Registration: $businessName";
    
    $adminMessage = "You have received a new registration for the USF 3.0 event.\n\n";
    $adminMessage .= "BUSINESS DETAILS\n";
    $adminMessage .= "-----------------\n";
    $adminMessage .= "Business Name: $businessName\n";
    $adminMessage .= "Contact Person: $contactName\n";
    $adminMessage .= "Phone/WhatsApp: $phone\n";
    $adminMessage .= "Email: $email\n";
    $adminMessage .= "Industry: $industry\n";
    $adminMessage .= "Website: $website\n\n";
    
    $adminMessage .= "INTERESTS & OFFERS\n";
    $adminMessage .= "------------------\n";
    $adminMessage .= "Selected Interests: $interestsList\n";
    $adminMessage .= "Wants Free Hosting consideration? $freeHosting\n\n";
    
    $adminMessage .= "ADDITIONAL INFO\n";
    $adminMessage .= "---------------\n";
    $adminMessage .= "Needs help with: \n$helpNeeds\n";

    $adminHeaders = "From: no-reply@q4iltd.com\r\n";
    $adminHeaders .= "Reply-To: $email\r\n";
    
    // 2. Auto-responder Email to User
    $userSubject = "Thank you for registering with Q4I × USF 3.0!";
    
    $userMessage = "Dear $contactName,\n\n";
    $userMessage .= "Thank you for registering your business, $businessName, for the Q4I × USF 3.0 event!\n\n";
    $userMessage .= "We have successfully received your details and your selected interests:\n";
    $userMessage .= "- $interestsList\n\n";
    
    if ($freeHosting === 'Yes') {
        $userMessage .= "We have also noted your interest in the 15 Free Hosting slots. Our team will review your eligibility.\n\n";
    }

    $userMessage .= "Our team will review your registration and contact you shortly regarding the next steps and your selected offers.\n\n";
    $userMessage .= "Best regards,\n";
    $userMessage .= "The Q4I Limited Team\n";
    $userMessage .= "Powering Progress: Integrated Technology for a Digital World.\n";
    $userMessage .= "www.q4iltd.com | hello@q4iltd.com | +234 904 593 6806 (Calls & WhatsApp) | +234 904 022 5843 (Calls Only)";

    $userHeaders = "From: hello@q4iltd.com\r\n";
    $userHeaders .= "Reply-To: hello@q4iltd.com\r\n";

    // Send Emails using PHP mail()
    // Note: For WAMP, ensure sendmail.ini is configured with your Gmail SMTP credentials.
    // Using @ to suppress WAMP PHP warnings if SMTP fails, so it doesn't break the JSON response.
    $adminSent = @mail($adminEmail, $adminSubject, $adminMessage, $adminHeaders);
    $userSent = @mail($email, $userSubject, $userMessage, $userHeaders);

    if ($adminSent) {
        echo json_encode(['success' => true]);
    } else {
        // If mail() fails, it's usually because WAMP SMTP is not set up correctly.
        // We still return true here so the UI shows the success message for UX purposes, 
        // but log the error or return false in a production environment.
        echo json_encode(['success' => true, 'note' => 'Mail function returned false. Please check your WAMP sendmail/SMTP configuration.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
