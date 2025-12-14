<?php
/**
 * Advanced XML-RPC Client
 * 
 * Demonstrates all features including:
 * - Complex data types (arrays, structs)
 * - Error handling
 * - Method introspection
 * - Fault code handling
 * 
 * Run: php advanced_client.php
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "╔════════════════════════════════════════════════════════╗\n";
echo "║          Advanced XML-RPC Client Demo                  ║\n";
echo "╚════════════════════════════════════════════════════════╝\n\n";

$server_url = 'http://localhost/php-xml-rpc/advanced_server.php';

/**
 * Make an XML-RPC call to the server
 */
function xmlrpc_call($url, $method, $params = []) {
    $request = xmlrpc_encode_request($method, $params);
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $request);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/xml']);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($error) {
        return ['faultCode' => -1, 'faultString' => "Connection error: $error"];
    }
    
    if ($http_code !== 200) {
        return ['faultCode' => -2, 'faultString' => "HTTP Error: $http_code"];
    }
    
    $result = xmlrpc_decode($response);
    
    return $result;
}

/**
 * Pretty print a result
 */
function print_result($title, $result) {
    echo "─ $title\n";
    
    if (is_array($result) && isset($result['faultCode'])) {
        echo "  ✗ Error: [" . $result['faultCode'] . "] " . $result['faultString'] . "\n";
    } else {
        echo "  ✓ " . format_output($result) . "\n";
    }
    
    echo "\n";
}

/**
 * Format output for display
 */
function format_output($value, $indent = 2) {
    $spaces = str_repeat(' ', $indent);
    
    if (is_array($value)) {
        if (empty($value)) return "[]";
        
        $is_assoc = array_keys($value) !== range(0, count($value) - 1);
        
        if ($is_assoc) {
            $lines = [];
            foreach ($value as $k => $v) {
                $lines[] = "$k: " . format_output($v, $indent + 2);
            }
            return "{\n" . $spaces . implode(",\n" . $spaces, $lines) . "\n" . str_repeat(' ', $indent - 2) . "}";
        } else {
            $lines = array_map(fn($v) => format_output($v, $indent + 2), $value);
            return "[\n" . $spaces . implode(",\n" . $spaces, $lines) . "\n" . str_repeat(' ', $indent - 2) . "]";
        }
    } elseif (is_bool($value)) {
        return $value ? 'true' : 'false';
    } elseif (is_null($value)) {
        return 'null';
    } else {
        return var_export($value, true);
    }
}

// ============================================
// 1. System Methods
// ============================================
echo "╔ 1. SYSTEM METHODS\n";
echo "╠════════════════════════════════════════════════════════\n\n";

$result = xmlrpc_call($server_url, 'system.listMethods');
print_result("1.1 List all available methods", $result);

$result = xmlrpc_call($server_url, 'system.methodHelp', ['data.getArray']);
print_result("1.2 Get help for 'data.getArray'", $result);

// ============================================
// 2. Array Operations
// ============================================
echo "╔ 2. ARRAY OPERATIONS\n";
echo "╠════════════════════════════════════════════════════════\n\n";

$result = xmlrpc_call($server_url, 'data.getArray', [10]);
print_result("2.1 Get array with 10 elements", $result);

$result = xmlrpc_call($server_url, 'data.getArray');
print_result("2.2 Get array with default count (5)", $result);

// ============================================
// 3. Struct Operations
// ============================================
echo "╔ 3. STRUCT OPERATIONS\n";
echo "╠════════════════════════════════════════════════════════\n\n";

$result = xmlrpc_call($server_url, 'data.getStruct', [1]);
print_result("3.1 Get user struct for ID 1", $result);

$result = xmlrpc_call($server_url, 'data.getStruct', [5]);
print_result("3.2 Get user struct for ID 5", $result);

// ============================================
// 4. Data Processing
// ============================================
echo "╔ 4. DATA PROCESSING\n";
echo "╠════════════════════════════════════════════════════════\n\n";

$result = xmlrpc_call($server_url, 'data.processData', ['Hello World']);
print_result("4.1 Process string 'Hello World'", $result);

$result = xmlrpc_call($server_url, 'data.processData', [[1, 2, 3, 4, 5]]);
print_result("4.2 Process array [1, 2, 3, 4, 5]", $result);

// ============================================
// 5. Mathematical Calculations
// ============================================
echo "╔ 5. MATHEMATICAL CALCULATIONS\n";
echo "╠════════════════════════════════════════════════════════\n\n";

$result = xmlrpc_call($server_url, 'math.calculate', [10, 5, 'add']);
print_result("5.1 Calculate 10 + 5", $result);

$result = xmlrpc_call($server_url, 'math.calculate', [10, 5, 'subtract']);
print_result("5.2 Calculate 10 - 5", $result);

$result = xmlrpc_call($server_url, 'math.calculate', [10, 5, 'multiply']);
print_result("5.3 Calculate 10 * 5", $result);

$result = xmlrpc_call($server_url, 'math.calculate', [10, 5, 'divide']);
print_result("5.4 Calculate 10 / 5", $result);

// ============================================
// 6. Error Handling - Division by Zero
// ============================================
echo "╔ 6. ERROR HANDLING\n";
echo "╠════════════════════════════════════════════════════════\n\n";

$result = xmlrpc_call($server_url, 'math.calculate', [10, 0, 'divide']);
print_result("6.1 Attempt division by zero (error)", $result);

$result = xmlrpc_call($server_url, 'math.calculate', [10, 5]);
print_result("6.2 Missing required parameter (error)", $result);

// ============================================
// 7. String Processing
// ============================================
echo "╔ 7. STRING PROCESSING\n";
echo "╠════════════════════════════════════════════════════════\n\n";

$result = xmlrpc_call($server_url, 'string.process', ['Hello World', 'uppercase']);
print_result("7.1 Convert to UPPERCASE", $result);

$result = xmlrpc_call($server_url, 'string.process', ['Hello World', 'lowercase']);
print_result("7.2 Convert to lowercase", $result);

$result = xmlrpc_call($server_url, 'string.process', ['Hello World', 'reverse']);
print_result("7.3 Reverse string", $result);

$result = xmlrpc_call($server_url, 'string.process', ['Test123!@#', 'analyze']);
print_result("7.4 Analyze string 'Test123!@#'", $result);

// ============================================
// Summary
// ============================================
echo "╔════════════════════════════════════════════════════════\n";
echo "║                     Demo Complete!                     ║\n";
echo "╚════════════════════════════════════════════════════════\n\n";

echo "Key Takeaways:\n";
echo "  • XML-RPC allows remote procedure calls over HTTP\n";
echo "  • Supports various data types: int, string, array, struct, boolean, double\n";
echo "  • Fault codes indicate errors on the server side\n";
echo "  • Methods are called by name with parameters encoded in XML\n";
echo "  • Responses are also XML-encoded for easy parsing\n";
echo "  • Perfect for inter-system communication\n\n";
?>
