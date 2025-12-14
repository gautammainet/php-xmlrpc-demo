<?php
/**
 * Advanced XML-RPC Server
 * 
 * Demonstrates advanced features including:
 * - Complex data types (arrays, structs)
 * - Error handling
 * - Method introspection
 * - Fault codes
 */

class AdvancedXMLRPCServer {
    private $methods = [];
    
    public function __construct() {
        $this->register_methods();
    }
    
    private function register_methods() {
        $this->methods = [
            'system.listMethods' => 'Get list of available methods',
            'system.methodHelp' => 'Get help for a specific method',
            'data.getArray' => 'Return a simple array',
            'data.getStruct' => 'Return a structure (associative array)',
            'data.processData' => 'Process and return complex data',
            'math.calculate' => 'Perform calculation operations',
            'string.process' => 'Process string operations',
        ];
    }
    
    /**
     * List all available methods
     */
    public function system_listMethods($params) {
        $methods = [];
        foreach ($this->methods as $method => $description) {
            $methods[] = $method;
        }
        return $methods;
    }
    
    /**
     * Get help for a method
     */
    public function system_methodHelp($params) {
        $method = $params[0];
        return $this->methods[$method] ?? 'Method not found';
    }
    
    /**
     * Return a simple array
     */
    public function data_getArray($params) {
        $count = isset($params[0]) ? (int)$params[0] : 5;
        $array = [];
        
        for ($i = 1; $i <= $count; $i++) {
            $array[] = $i * 10;
        }
        
        return $array;
    }
    
    /**
     * Return a struct (associative array)
     */
    public function data_getStruct($params) {
        $user_id = isset($params[0]) ? (int)$params[0] : 1;
        
        $struct = [
            'id' => $user_id,
            'name' => 'User ' . $user_id,
            'email' => 'user' . $user_id . '@example.com',
            'active' => true,
            'joined' => '2024-01-15',
            'balance' => 1234.56,
        ];
        
        return $struct;
    }
    
    /**
     * Process complex data
     */
    public function data_processData($params) {
        if (empty($params)) {
            return ['faultCode' => 1, 'faultString' => 'No data provided'];
        }
        
        $input = $params[0];
        
        $result = [
            'input' => $input,
            'type' => gettype($input),
            'length' => is_array($input) ? count($input) : strlen($input),
            'processed_at' => date('Y-m-d H:i:s'),
            'statistics' => [
                'uppercase' => is_string($input) ? strlen(preg_replace('/[^A-Z]/', '', $input)) : null,
                'digits' => is_string($input) ? strlen(preg_replace('/[^0-9]/', '', $input)) : null,
            ],
        ];
        
        return $result;
    }
    
    /**
     * Perform mathematical calculations
     */
    public function math_calculate($params) {
        if (count($params) < 3) {
            return ['faultCode' => 2, 'faultString' => 'Requires 3 parameters: a, b, operation'];
        }
        
        $a = (float)$params[0];
        $b = (float)$params[1];
        $operation = $params[2];
        
        $result = [
            'a' => $a,
            'b' => $b,
            'operation' => $operation,
            'result' => null,
        ];
        
        switch ($operation) {
            case 'add':
                $result['result'] = $a + $b;
                break;
            case 'subtract':
                $result['result'] = $a - $b;
                break;
            case 'multiply':
                $result['result'] = $a * $b;
                break;
            case 'divide':
                if ($b == 0) {
                    return ['faultCode' => 3, 'faultString' => 'Division by zero'];
                }
                $result['result'] = $a / $b;
                break;
            default:
                return ['faultCode' => 4, 'faultString' => 'Unknown operation'];
        }
        
        return $result;
    }
    
    /**
     * Process string operations
     */
    public function string_process($params) {
        if (empty($params)) {
            return ['faultCode' => 5, 'faultString' => 'No string provided'];
        }
        
        $string = $params[0];
        $operation = isset($params[1]) ? $params[1] : 'analyze';
        
        $result = [
            'original' => $string,
            'operation' => $operation,
            'length' => strlen($string),
            'word_count' => str_word_count($string),
        ];
        
        switch ($operation) {
            case 'uppercase':
                $result['result'] = strtoupper($string);
                break;
            case 'lowercase':
                $result['result'] = strtolower($string);
                break;
            case 'reverse':
                $result['result'] = strrev($string);
                break;
            case 'analyze':
                $result['result'] = [
                    'lowercase_count' => strlen(preg_replace('/[^a-z]/', '', $string)),
                    'uppercase_count' => strlen(preg_replace('/[^A-Z]/', '', $string)),
                    'digit_count' => strlen(preg_replace('/[^0-9]/', '', $string)),
                    'special_count' => strlen(preg_replace('/[a-zA-Z0-9\s]/', '', $string)),
                ];
                break;
            default:
                return ['faultCode' => 6, 'faultString' => 'Unknown string operation'];
        }
        
        return $result;
    }
    
    /**
     * Handle incoming XML-RPC requests
     */
    public function handle_request($raw_request) {
        // Decode the XML-RPC request
        $params = xmlrpc_decode($raw_request);
        
        // Extract method name from XML
        if (preg_match('/<methodName>(.*?)<\/methodName>/', $raw_request, $matches)) {
            $method_name = $matches[1];
            
            // Convert method name to PHP method name
            $php_method = str_replace('.', '_', $method_name);
            
            // Check if method exists
            if (!method_exists($this, $php_method)) {
                $response = [
                    'faultCode' => 0,
                    'faultString' => 'Method not found: ' . $method_name,
                ];
            } else {
                // Call the method
                try {
                    $response = call_user_func([$this, $php_method], $params ?? []);
                } catch (Exception $e) {
                    $response = [
                        'faultCode' => 7,
                        'faultString' => $e->getMessage(),
                    ];
                }
            }
            
            // Encode and return the response
            header('Content-Type: text/xml');
            echo xmlrpc_encode_request(null, $response, ['output_type' => 'xml']);
        }
    }
}

// Handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $server = new AdvancedXMLRPCServer();
    $raw_request = file_get_contents('php://input');
    $server->handle_request($raw_request);
    exit;
}

// Display server information for GET requests
?>
<!DOCTYPE html>
<html>
<head>
    <title>Advanced XML-RPC Server</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; margin: 0; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .container { max-width: 900px; margin: 0 auto; padding: 30px 20px; }
        .header { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); margin-bottom: 30px; }
        h1 { color: #333; margin: 0 0 10px 0; }
        .subtitle { color: #666; margin: 0; }
        .method-grid { display: grid; gap: 20px; }
        .method-card { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); border-left: 4px solid #667eea; }
        .method-name { font-family: 'Courier New', monospace; color: #667eea; font-weight: bold; font-size: 16px; }
        .method-desc { color: #666; margin: 10px 0; }
        .params { background: #f5f5f5; padding: 12px; border-radius: 4px; margin: 10px 0; font-family: 'Courier New', monospace; font-size: 12px; }
        .info-box { background: #e8f4f8; border-left: 4px solid #0288d1; padding: 15px; margin: 20px 0; border-radius: 4px; }
        code { background: #f0f0f0; padding: 2px 6px; border-radius: 3px; font-family: 'Courier New', monospace; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Advanced XML-RPC Server</h1>
            <p class="subtitle">Demonstrates complex data types, error handling, and method introspection</p>
        </div>
        
        <div class="info-box">
            <strong>Server URL:</strong> <code>http://localhost/php-xml-rpc/advanced_server.php</code><br>
            <strong>Method:</strong> POST<br>
            <strong>Content-Type:</strong> application/xml
        </div>
        
        <div class="method-grid">
            <div class="method-card">
                <div class="method-name">system.listMethods</div>
                <div class="method-desc">Get a list of all available methods on this server</div>
                <div class="params">Parameters: (none)<br>Returns: array of method names</div>
            </div>
            
            <div class="method-card">
                <div class="method-name">system.methodHelp</div>
                <div class="method-desc">Get description for a specific method</div>
                <div class="params">Parameters: string (method name)<br>Returns: string (description)</div>
            </div>
            
            <div class="method-card">
                <div class="method-name">data.getArray</div>
                <div class="method-desc">Return an array of numbers multiplied by 10</div>
                <div class="params">Parameters: int (count) - optional, default 5<br>Returns: array of integers</div>
            </div>
            
            <div class="method-card">
                <div class="method-name">data.getStruct</div>
                <div class="method-desc">Return a struct (associative array) with user information</div>
                <div class="params">Parameters: int (user_id) - optional, default 1<br>Returns: struct with user details</div>
            </div>
            
            <div class="method-card">
                <div class="method-name">data.processData</div>
                <div class="method-desc">Process and analyze data, returning statistics</div>
                <div class="params">Parameters: any (data to process)<br>Returns: struct with analysis results</div>
            </div>
            
            <div class="method-card">
                <div class="method-name">math.calculate</div>
                <div class="method-desc">Perform mathematical operations (add, subtract, multiply, divide)</div>
                <div class="params">Parameters: double (a), double (b), string (operation)<br>Returns: struct with calculation results</div>
            </div>
            
            <div class="method-card">
                <div class="method-name">string.process</div>
                <div class="method-desc">Process strings with operations: uppercase, lowercase, reverse, analyze</div>
                <div class="params">Parameters: string (text), string (operation)<br>Returns: struct with results</div>
            </div>
        </div>
    </div>
</body>
</html>
