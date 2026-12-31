<?php
require '../vendor/vendor/autoload.php';

use Aws\Ses\SesClient;
use Aws\Exception\AwsException;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Script accessed directly without form submission
    http_response_code(403);
    echo json_encode(['message' => 'Invalid request.']);
    exit;
}

// Get form data
$name = trim(str_replace(["\r", "\n"], ' ', strip_tags($_POST['name'] ?? '')));
$email = trim($_POST['email'] ?? '');
$phone = trim(str_replace(["\r", "\n"], ' ', strip_tags($_POST['phone'] ?? '')));

// Check the required fields
if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['message' => 'Please complete the form and try again.']);
    exit;
}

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

// Set up email content
$subject = "Career enquiry from $name";
$body = "Name: $name\nEmail: $email\nPhone Number: " . ($phone !== '' ? $phone : 'Not provided') . "\n";

$senderEmail = 'elavarasan5193@gmail.com';
$recipientEmail = 'asquaredigitalsolutions@gmail.com';

try {
    $sesClient->sendEmail([
        'Destination' => [
            'ToAddresses' => [$recipientEmail],
        ],
        'Message' => [
            'Body' => [
                'Text' => [
                    'Charset' => 'UTF-8',
                    'Data' => $body,
                ],
            ],
            'Subject' => [
                'Charset' => 'UTF-8',
                'Data' => $subject,
            ],
        ],
        'Source' => $senderEmail,
        'ReplyToAddresses' => [$email], // Specify Reply-To header
    ]);

    // Prepare JSON response
    echo json_encode(['message' => 'Thank You! Your details have been sent.']);
} catch (AwsException $e) {
    // Keep the technical details in the server log, not on the page
    error_log('careermailer.php: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['message' => "Oops! Something went wrong and we couldn't send your details."]);
}
