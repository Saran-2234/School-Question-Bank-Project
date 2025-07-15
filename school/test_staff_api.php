<?php
// Simple test script to check staff management API

// Start session to simulate logged in school admin
session_start();

// Set session data to simulate logged in school admin
$_SESSION['logged_in'] = true;
$_SESSION['role'] = 'schooladmin';
$_SESSION['school_id'] = 1; // First school
$_SESSION['user_id'] = 1;
$_SESSION['name'] = 'School Admin';
$_SESSION['email'] = 'admin@school.com';

// Test the getStaff API endpoint
$url = 'http://localhost:8080/schooladmin/getStaff';

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'X-Requested-With: XMLHttpRequest',
    'Content-Type: application/json'
]);

// Include session cookies
curl_setopt($ch, CURLOPT_COOKIEJAR, 'cookies.txt');
curl_setopt($ch, CURLOPT_COOKIEFILE, 'cookies.txt');

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code: " . $httpCode . "\n";
echo "Response: " . $response . "\n";

// Parse JSON response
$data = json_decode($response, true);
if ($data) {
    echo "\nParsed Response:\n";
    echo "Success: " . ($data['success'] ? 'true' : 'false') . "\n";
    
    if (isset($data['staff'])) {
        echo "Staff Count: " . count($data['staff']) . "\n";
        
        if (!empty($data['staff'])) {
            echo "\nFirst Staff Member:\n";
            $firstStaff = $data['staff'][0];
            echo "ID: " . $firstStaff['id'] . "\n";
            echo "Name: " . $firstStaff['name'] . "\n";
            echo "Email: " . $firstStaff['email'] . "\n";
            echo "Designation: " . $firstStaff['designation'] . "\n";
            echo "Phone: " . $firstStaff['phone'] . "\n";
            echo "Status: " . $firstStaff['status'] . "\n";
        }
    }
    
    if (isset($data['message'])) {
        echo "Message: " . $data['message'] . "\n";
    }
} else {
    echo "Failed to parse JSON response\n";
}
?>
