<?php

require '../vendor/vendor/autoload.php';
use Aws\Ses\SesClient;
use Aws\Exception\AwsException;

// Function to sanitize input data
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Only process POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Not a POST request, set a 403 (forbidden) response code.
    http_response_code(403);
    echo json_encode(['message' => 'Invalid request method.']);
    exit;
}

// Get the form fields and remove whitespace
$name = sanitize_input($_POST["name"]);
$name = str_replace(array("\r", "\n"), array(" ", " "), $name);
$email = filter_var(sanitize_input($_POST["email"]), FILTER_SANITIZE_EMAIL);
$message = sanitize_input($_POST["message"]);
$subject = "Query from $name";

// Check that data was sent to the mailer
if (empty($name) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    // Set a 400 (bad request) response code and exit.
    http_response_code(400);
    echo json_encode(['message' => 'Please complete the form and try again.']);
    exit;
}

// Load AWS configuration
$config = require '../vendor/config.php';
$awsKey = $config['aws']['key'];
$awsSecret = $config['aws']['secret'];
$awsRegion = $config['aws']['region'];

$sesClient = new SesClient([
    'version' => 'latest',
    'region' => $awsRegion,
    'credentials' => [
        'key' => $awsKey,
        'secret' => $awsSecret,
    ],
]);

// Set the recipient email address
$recipient = "asquaredigitalsolutions@gmail.com";

// Set up email content
$email_content = "Name: $name\n";
$email_content .= "Email: $email\n\n";
$email_content .= "Message:\n$message\n";

// Set up email headers
$email_headers = "From: elavarasan5193@gmail.com\r\n";
$email_headers .= "Reply-To: $email\r\n";

try {
    $result = $sesClient->sendEmail([
        'Destination' => [
            'ToAddresses' => [$recipient],
        ],
        'Message' => [
            'Body' => [
                'Text' => [
                    'Charset' => 'UTF-8',
                    'Data' => $email_content,
                ],
            ],
            'Subject' => [
                'Charset' => 'UTF-8',
                'Data' => $subject,
            ],
        ],
        'Source' => 'elavarasan5193@gmail.com',
        'ReplyToAddresses' => [$email],
    ]);

    // Set a 200 (okay) response code and return success message
    http_response_code(200);
    echo json_encode(['message' => 'Thank You! Your message has been sent.']);
} catch (AwsException $e) {
    // Set a 500 (internal server error) response code and return error message
    http_response_code(500);
    echo json_encode(['message' => 'Oops! Something went wrong and we couldn\'t send your message.', 'error' => $e->getAwsErrorMessage()]);
}

?>
