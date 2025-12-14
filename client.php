<?php
// if (extension_loaded('xmlrpc')) 
// { 
//     echo "âœ“ XML-RPC extension is enabled"; 
// } else { 
//     echo "âœ— XML-RPC extension is not enabled"; 
// } 
// die();
/**
 * Basic XML-RPC Client
 * 
 * This client makes remote procedure calls to the XML-RPC server
 * Run: php client.php from command line
 */

echo "=== XML-RPC Client Demo ===\n\n";

// XML-RPC Server URL
$server_url = 'http://localhost/php-xml-rpc/server.php';

/**
 * Helper function to make XML-RPC calls
 */
function xmlrpc_call($url, $method, $params = []) {
    // Build the XML-RPC request
    $request = xmlrpc_encode_request($method, $params);
    
    // Initialize cURL
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $request);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/xml']);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    
    // Send the request
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    // Check for errors
    if (!$response) {
        return ['error' => 'Failed to connect to server'];
    }
    
    if ($http_code !== 200) {
        return ['error' => "HTTP Error: $http_code"];
    }
    
    // Decode the XML-RPC response
    $result = xmlrpc_decode($response);
    
    return $result;
}

// Example 1: Add two numbers
echo "1. Calling math.add(5, 3):\n";
$result = xmlrpc_call($server_url, 'math.add', [5, 3]);
echo "   Result: " . var_export($result, true) . "\n\n";

// Example 2: Greet a user
echo "2. Calling user.greet('Alice'):\n";
$result = xmlrpc_call($server_url, 'user.greet', ['Alice']);
echo "   Result: " . var_export($result, true) . "\n\n";

// Example 3: Get user information
echo "3. Calling user.info(1):\n";
$result = xmlrpc_call($server_url, 'user.info', [1]);
echo "   Result: " . var_export($result, true) . "\n\n";

// Example 4: Check if a number is prime
echo "4. Calling math.isPrime(17):\n";
$result = xmlrpc_call($server_url, 'math.isPrime', [17]);
echo "   Result: " . ($result ? 'true' : 'false') . "\n\n";

echo "5. Calling math.isPrime(16):\n";
$result = xmlrpc_call($server_url, 'math.isPrime', [16]);
echo "   Result: " . ($result ? 'true' : 'false') . "\n\n";

// Example 5: Multiple user info calls
echo "6. Getting all users:\n";
for ($i = 1; $i <= 3; $i++) {
    $result = xmlrpc_call($server_url, 'user.info', [$i]);
    echo "   User $i: " . json_encode($result) . "\n";
}

echo "\n=== Demo Complete ===\n";
?>
