<?php
/**
 * Blog Client Example
 * 
 * Demonstrates how to interact with the Blog Server
 * using XML-RPC method calls
 * 
 * Run: php blog_client.php
 */

echo "╔════════════════════════════════════════════════════════╗\n";
echo "║          Blog Server XML-RPC Client Demo               ║\n";
echo "╚════════════════════════════════════════════════════════╝\n\n";

$server_url = 'http://localhost/php-xml-rpc/blog_example.php';

/**
 * Make an XML-RPC call to the blog server
 */
function blog_call($url, $method, $params = []) {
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
 * Pretty print blog data
 */
function print_blog_result($title, $result) {
    echo "─ $title\n";
    
    if (is_array($result) && isset($result['faultCode'])) {
        echo "  ✗ Error: [" . $result['faultCode'] . "] " . $result['faultString'] . "\n";
    } else {
        echo "  ✓ " . json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n";
    }
    echo "\n";
}

// ============================================
// 1. Get Current Statistics
// ============================================
echo "╔ 1. GET BLOG STATISTICS\n";
echo "╠════════════════════════════════════════════════════════\n\n";

$result = blog_call($server_url, 'blog.getStats');
print_blog_result("1.1 Current blog statistics", $result);

// ============================================
// 2. Get All Posts
// ============================================
echo "╔ 2. RETRIEVE POSTS\n";
echo "╠════════════════════════════════════════════════════════\n\n";

$result = blog_call($server_url, 'blog.getPosts');
print_blog_result("2.1 Get all posts", $result);

$result = blog_call($server_url, 'blog.getPosts', ['published']);
print_blog_result("2.2 Get only published posts", $result);

// ============================================
// 3. Get Specific Post
// ============================================
echo "╔ 3. GET SPECIFIC POST\n";
echo "╠════════════════════════════════════════════════════════\n\n";

$result = blog_call($server_url, 'blog.getPost', [1]);
print_blog_result("3.1 Get post with ID 1", $result);

// ============================================
// 4. Publish New Posts
// ============================================
echo "╔ 4. PUBLISH NEW POSTS\n";
echo "╠════════════════════════════════════════════════════════\n\n";

$new_post1 = [
    'title' => 'Understanding XML-RPC Architecture',
    'content' => 'XML-RPC provides a simple yet powerful way to enable communication between distributed systems. In this post, we explore the architecture and best practices.',
    'author' => 'Alice Johnson',
    'status' => 'published',
];

$result = blog_call($server_url, 'blog.publish', [$new_post1]);
print_blog_result("4.1 Publish first new post", $result);

$new_post2 = [
    'title' => 'Building Scalable APIs with XML-RPC',
    'content' => 'Learn how to design scalable XML-RPC APIs that can handle millions of requests. We discuss caching, load balancing, and performance optimization.',
    'author' => 'Bob Smith',
    'status' => 'published',
];

$result = blog_call($server_url, 'blog.publish', [$new_post2]);
print_blog_result("4.2 Publish second new post", $result);

$draft_post = [
    'title' => 'Draft: Advanced Security Patterns',
    'content' => 'Still working on this article about implementing advanced security patterns in XML-RPC systems...',
    'author' => 'Charlie Brown',
    'status' => 'draft',
];

$result = blog_call($server_url, 'blog.publish', [$draft_post]);
print_blog_result("4.3 Publish draft post", $result);

// ============================================
// 5. Update Post
// ============================================
echo "╔ 5. UPDATE EXISTING POST\n";
echo "╠════════════════════════════════════════════════════════\n\n";

$update_data = [
    'title' => 'Advanced Security Patterns (Revised)',
    'status' => 'published',
];

$result = blog_call($server_url, 'blog.updatePost', [5, $update_data]);
print_blog_result("5.1 Update post 5 with new title and status", $result);

// ============================================
// 6. Get Updated Statistics
// ============================================
echo "╔ 6. UPDATED STATISTICS\n";
echo "╠════════════════════════════════════════════════════════\n\n";

$result = blog_call($server_url, 'blog.getStats');
print_blog_result("6.1 Blog statistics after publishing new posts", $result);

// ============================================
// 7. Get Posts by Status
// ============================================
echo "╔ 7. FILTER POSTS BY STATUS\n";
echo "╠════════════════════════════════════════════════════════\n\n";

$result = blog_call($server_url, 'blog.getPosts', ['published']);
print_blog_result("7.1 All published posts", $result);

$result = blog_call($server_url, 'blog.getPosts', ['draft']);
print_blog_result("7.2 All draft posts", $result);

// ============================================
// 8. Error Handling Examples
// ============================================
echo "╔ 8. ERROR HANDLING\n";
echo "╠════════════════════════════════════════════════════════\n\n";

$result = blog_call($server_url, 'blog.getPost', [999]);
print_blog_result("8.1 Get non-existent post (error)", $result);

$result = blog_call($server_url, 'blog.publish', [['author' => 'Test']]);
print_blog_result("8.2 Publish without required fields (error)", $result);

// ============================================
// 9. Final Statistics
// ============================================
echo "╔ 9. FINAL BLOG STATE\n";
echo "╠════════════════════════════════════════════════════════\n\n";

$result = blog_call($server_url, 'blog.getStats');
print_blog_result("9.1 Final blog statistics", $result);

$result = blog_call($server_url, 'blog.getPosts');
print_blog_result("9.2 All posts (final state)", $result);

// ============================================
// Summary
// ============================================
echo "╔════════════════════════════════════════════════════════\n";
echo "║                     Demo Complete!                     ║\n";
echo "╚════════════════════════════════════════════════════════\n\n";

echo "Key Points Demonstrated:\n";
echo "  ✓ Publishing blog posts with complex data (structs)\n";
echo "  ✓ Retrieving posts with optional filtering\n";
echo "  ✓ Updating existing posts\n";
echo "  ✓ Getting blog statistics\n";
echo "  ✓ Error handling for invalid operations\n";
echo "  ✓ Status-based queries\n";
echo "\nThis example shows how XML-RPC can be used for real-world\n";
echo "applications like content management and blogging platforms.\n\n";
?>
