<?php
/**
 * Basic XML-RPC Server
 * 
 * This server exposes simple functions for remote calls
 * Access: http://localhost/php-xml-rpc/server.php
 */

// Create an XML-RPC server
$server = xmlrpc_server_create();

// Define a simple function to add two numbers
function add_numbers($method_params) {
    $a = $method_params->me['params'][0]['int'];
    $b = $method_params->me['params'][1]['int'];
    $result = $a + $b;
    
    return $result;
}

// Define a function to greet a user
function greet_user($method_params) {
    $name = $method_params->me['params'][0]['string'];
    $greeting = "Hello, " . htmlspecialchars($name) . "! Welcome to XML-RPC.";
    
    return $greeting;
}

// Define a function that returns an array
function get_user_info($method_params) {
    $user_id = $method_params->me['params'][0]['int'];
    
    // Simulated user database
    $users = [
        1 => ['name' => 'Alice', 'email' => 'alice@example.com', 'role' => 'admin'],
        2 => ['name' => 'Bob', 'email' => 'bob@example.com', 'role' => 'user'],
        3 => ['name' => 'Charlie', 'email' => 'charlie@example.com', 'role' => 'user'],
    ];
    
    if (isset($users[$user_id])) {
        return $users[$user_id];
    } else {
        return ['error' => 'User not found'];
    }
}

// Define a function to check if a number is prime
function is_prime($method_params) {
    $num = $method_params->me['params'][0]['int'];
    
    if ($num < 2) return false;
    for ($i = 2; $i <= sqrt($num); $i++) {
        if ($num % $i == 0) return false;
    }
    return true;
}

// Register the methods with the server
// Syntax: xmlrpc_server_register_introspection_function()
// We'll manually register using dispatch
xmlrpc_server_register_introspection_function($server);

// Set up the dispatch map
$dispatch_map = [
    'math.add' => 'add_numbers',
    'user.greet' => 'greet_user',
    'user.info' => 'get_user_info',
    'math.isPrime' => 'is_prime',
];

// Handle the XML-RPC request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $request = file_get_contents('php://input');
    
    // Parse the XML-RPC request
    $response = xmlrpc_server_add_dispatched_data($server, $request);
    $response = xmlrpc_server_call_method($server, $request, null);
    
    // Find the method being called
    preg_match('/<methodName>(.*?)<\/methodName>/', $request, $matches);
    $method_name = isset($matches[1]) ? $matches[1] : 'unknown';
    
    // Check if method exists in dispatch map
    if (isset($dispatch_map[$method_name])) {
        $function_name = $dispatch_map[$method_name];
        
        // Decode the XML-RPC request
        $params = xmlrpc_decode($request);
        
        // Call the appropriate function
        if (is_array($params) && count($params) > 0) {
            // Create a mock method_params object for compatibility
            $method_params = new stdClass();
            $method_params->me = ['params' => []];
            
            // Convert params to the expected format
            foreach ($params as $i => $param) {
                if (is_int($param)) {
                    $method_params->me['params'][$i] = ['int' => $param];
                } elseif (is_string($param)) {
                    $method_params->me['params'][$i] = ['string' => $param];
                } elseif (is_bool($param)) {
                    $method_params->me['params'][$i] = ['boolean' => $param];
                } elseif (is_array($param)) {
                    $method_params->me['params'][$i] = ['array' => $param];
                }
            }
            
            $result = call_user_func($function_name, $method_params);
        } else {
            $result = call_user_func($function_name, new stdClass());
        }
        
        // Encode the response as XML-RPC
        header('Content-Type: text/xml');
        echo xmlrpc_encode_request(null, $result, ['output_type' => 'xml']);
    } else {
        // Unknown method
        header('Content-Type: text/xml');
        echo xmlrpc_encode(['faultCode' => 1, 'faultString' => 'Method not found']);
    }
    
    xmlrpc_server_destroy($server);
    exit;
}

// If GET request, display server information
?>
<!DOCTYPE html>
<html>
<head>
    <title>XML-RPC Server</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f4f4; }
        .container { background: white; padding: 20px; border-radius: 5px; max-width: 800px; margin: 0 auto; }
        h1 { color: #333; }
        .method { background: #e8f4f8; padding: 15px; margin: 10px 0; border-left: 4px solid #0088cc; }
        .method h3 { margin-top: 0; color: #0088cc; }
        code { background: #f0f0f0; padding: 2px 6px; border-radius: 3px; }
        pre { background: #f0f0f0; padding: 10px; border-radius: 3px; overflow-x: auto; }
    </style>
</head>
<body>
    <div class="container">
        <h1>XML-RPC Server</h1>
        <p>This is an XML-RPC server. Send POST requests to call remote methods.</p>
        
        <h2>Available Methods:</h2>
        
        <div class="method">
            <h3>math.add</h3>
            <p><strong>Parameters:</strong> int (a), int (b)</p>
            <p><strong>Returns:</strong> int (sum of a and b)</p>
            <p><strong>Example:</strong> Add 5 and 3 to get 8</p>
        </div>
        
        <div class="method">
            <h3>user.greet</h3>
            <p><strong>Parameters:</strong> string (name)</p>
            <p><strong>Returns:</strong> string (greeting message)</p>
            <p><strong>Example:</strong> Greet "Alice" to get "Hello, Alice! Welcome to XML-RPC."</p>
        </div>
        
        <div class="method">
            <h3>user.info</h3>
            <p><strong>Parameters:</strong> int (user_id)</p>
            <p><strong>Returns:</strong> struct (user information)</p>
            <p><strong>Example:</strong> Get info for user 1 to retrieve their details</p>
        </div>
        
        <div class="method">
            <h3>math.isPrime</h3>
            <p><strong>Parameters:</strong> int (number)</p>
            <p><strong>Returns:</strong> boolean (true if prime, false otherwise)</p>
            <p><strong>Example:</strong> Check if 17 is prime to get true</p>
        </div>
        
        <h2>Server Details:</h2>
        <ul>
            <li><strong>URL:</strong> http://localhost/php-xml-rpc/server.php</li>
            <li><strong>Method:</strong> POST</li>
            <li><strong>Content-Type:</strong> application/xml</li>
        </ul>
        
        <h2>Test with curl:</h2>
        <pre>curl -X POST http://localhost/php-xml-rpc/server.php \
  -H "Content-Type: application/xml" \
  -d "&lt;?xml version='1.0'?&gt;&lt;methodCall&gt;&lt;methodName&gt;math.add&lt;/methodName&gt;&lt;params&gt;&lt;param&gt;&lt;value&gt;&lt;int&gt;5&lt;/int&gt;&lt;/value&gt;&lt;/param&gt;&lt;param&gt;&lt;value&gt;&lt;int&gt;3&lt;/int&gt;&lt;/value&gt;&lt;/param&gt;&lt;/params&gt;&lt;/methodCall&gt;"</pre>
    </div>
</body>
</html>
