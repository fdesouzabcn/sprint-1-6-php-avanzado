<?php
declare(strict_types=1);
// Start the session
session_start();
error_reporting(E_ALL);


// Only process POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo "⛔ No data submitted. Please return to the <a href='index.php'>form</a>.";
    exit;
}


// Sanitize and Collect Data
$name = htmlspecialchars($_POST['fname'] ?? '');
$lastName = htmlspecialchars($_POST['lname'] ?? '');
$email = htmlspecialchars($_POST['email'] ?? '');

$entryData = [
    'name' => $name,
    'lastName' => $lastName,
    'email' => $email
];

// Validate Data 
if (!checkEntryData($entryData)) {
    echo "⚠️ <strong>Submission Failed:</strong> One or more fields are empty or invalid.";
    echo " Please check the <a href='index.php'>form</a> and try again.<br>";
    exit;
}

// Store date in $_SESSION
// Store user data
$_SESSION['user_name'] = $name;
$_SESSION['user_lastName'] = $lastName;
$_SESSION['user_email'] = $email;

// Store submission metadata
$_SESSION['end_timestamp'] = date('Y-m-d H:i:s');
$_SESSION['submission_count'] = ($_SESSION['submission_count'] ?? 0) + 1;
$_SESSION['user_ip'] = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
$_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';

// Where is this processing file located? (Magic Constants)
$_SESSION['handler_filepath'] = __FILE__;
$_SESSION['handler_directory'] = __DIR__;

// Validation Passed - Success Message 
echo "✅ <strong>Validation Successful!</strong> The submitted data is valid.<br><br>";


// Method to ensure form entry data are non-empty strings (not numbers)
function checkEntryData(array $data): bool 
{
    foreach ($data as $key => $value) {
        if (!is_string($value) ||is_numeric($value)|| trim($value) === '') {
            return false;
        }
    }
    return true;
}
?>
