<?php
// Travel Management System - API Test Script
// This file tests all API endpoints to ensure they're working correctly

echo "<h1>API Endpoint Tests</h1>";
echo "<style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    .test { margin: 10px 0; padding: 10px; border: 1px solid #ddd; }
    .pass { background: #d4edda; border-color: #c3e6cb; }
    .fail { background: #f8d7da; border-color: #f5c6cb; }
    pre { background: #f8f9fa; padding: 10px; overflow-x: auto; }
</style>";

// Test function
function testAPI($name, $url, $method = 'GET', $data = null) {
    echo "<div class='test'>";
    echo "<h3>$name</h3>";
    echo "<p><strong>URL:</strong> $url</p>";
    echo "<p><strong>Method:</strong> $method</p>";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    
    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        if ($data) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        }
    }
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($error) {
        echo "<div class='fail'>";
        echo "<p><strong>Error:</strong> $error</p>";
        echo "</div>";
    } else {
        $result = json_decode($response, true);
        if ($httpCode >= 200 && $httpCode < 300 && $result) {
            echo "<div class='pass'>";
            echo "<p><strong>Status:</strong> Success (HTTP $httpCode)</p>";
            echo "<p><strong>Response:</strong></p>";
            echo "<pre>" . htmlspecialchars($response) . "</pre>";
            echo "</div>";
        } else {
            echo "<div class='fail'>";
            echo "<p><strong>Status:</strong> Failed (HTTP $httpCode)</p>";
            echo "<p><strong>Response:</strong></p>";
            echo "<pre>" . htmlspecialchars($response) . "</pre>";
            echo "</div>";
        }
    }
    
    echo "</div>";
}

// Test all endpoints
$baseUrl = 'http://localhost/travel management/api/';

// Test Hotels API
testAPI('Get All Hotels', $baseUrl . 'hotels.php');
testAPI('Search Hotels', $baseUrl . 'hotels.php?search=1&location=New York&check_in=2024-02-15&check_out=2024-02-17&guests=2');

// Test Flights API
testAPI('Get All Flights', $baseUrl . 'flights.php');
testAPI('Search Flights', $baseUrl . 'flights.php?search=1&departure=JFK&arrival=LAX&departure_date=2024-02-15&passengers=1');

// Test Contact API
testAPI('Get Contact Messages', $baseUrl . 'contact.php');
testAPI('Submit Contact Form', $baseUrl . 'contact.php', 'POST', [
    'name' => 'Test User',
    'email' => 'test@example.com',
    'phone' => '123-456-7890',
    'country' => 'USA',
    'state' => 'NY',
    'subject' => 'Test Message',
    'message' => 'This is a test message from the API test script.'
]);

// Test Pricing API
testAPI('Get Pricing Plans', $baseUrl . 'pricing.php');
testAPI('Get Offers', $baseUrl . 'pricing.php?offers=1');

echo "<h2>Test Complete!</h2>";
echo "<p>If all tests show green (pass), your API is working correctly.</p>";
echo "<p>If any tests show red (fail), check the error messages and ensure your database is properly set up.</p>";
?>


