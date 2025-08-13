<?php
// Set the content type to application/json so the browser knows how to handle the response
header('Content-Type: application/json');

// --- CONFIGURATION ---
// IMPORTANT: Replace "your-email@example.com" with the email address where you want to receive messages.
$recipient_email = "your-email@example.com"; 
$subject = "New Message from RAFU101 Security Website";


// --- SCRIPT LOGIC ---

// We only want to process the form data if the request method is POST.
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Sanitize and Validate Inputs
    // trim() removes whitespace from the beginning and end of the string.
    // filter_var() with FILTER_SANITIZE_STRING removes tags and special characters to prevent security issues.
    $name = filter_var(trim($_POST["name"]), FILTER_SANITIZE_STRING);
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $message = filter_var(trim($_POST["message"]), FILTER_SANITIZE_STRING);

    // 2. Basic Validation Check
    // Check if the name or message is empty, or if the email address is not a valid format.
    if (empty($name) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Set an HTTP response code to indicate a client error (Bad Request).
        http_response_code(400); 
        // Send a JSON response back to the JavaScript with an error status and message.
        echo json_encode([
            'status' => 'error',
            'message' => 'Please fill out all fields correctly and provide a valid email address.'
        ]);
        exit; // Stop the script
    }

    // 3. Build the Email
    // Create the body of the email that you will receive.
    $email_content = "Name: $name\n";
    $email_content .= "Email: $email\n\n";
    $email_content .= "Message:\n$message\n";

    // Create the email headers. The "From" header is important for mail servers.
    $email_headers = "From: $name <$email>";

    // 4. Send the Email
    // The mail() function attempts to send the email. It returns true on success and false on failure.
    // Note: This requires your web server to be configured to send emails.
    if (mail($recipient_email, $subject, $email_content, $email_headers)) {
        // Set an HTTP response code for success.
        http_response_code(200);
        // Send a success JSON response.
        echo json_encode([
            'status' => 'success',
            'message' => 'Thank you! Your message has been sent successfully.'
        ]);
    } else {
        // Set an HTTP response code for a server error.
        http_response_code(500); 
        // Send an error JSON response.
        echo json_encode([
            'status' => 'error',
            'message' => 'Oops! Something went wrong and we couldn\'t send your message.'
        ]);
    }

} else {
    // 5. Handle non-POST requests
    // If someone tries to access this file directly in their browser, send an error.
    http_response_code(403); // Forbidden
    echo json_encode([
        'status' => 'error',
        'message' => 'There was a problem with your submission. Please try again.'
    ]);
}
?>