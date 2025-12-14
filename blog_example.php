<?php
/**
 * Real-World Example: Blog Publishing System
 * 
 * This example demonstrates a practical XML-RPC application
 * where a blog client publishes posts to a remote blog server.
 * 
 * Server: Manages blog posts
 * Client: Publishes and retrieves posts
 */

// ===================================
// BLOG SERVER
// ===================================

class BlogXMLRPCServer {
    private $posts = [];
    private $post_id_counter = 1;
    
    public function __construct() {
        // Initialize with sample posts
        $this->posts = [
            1 => [
                'id' => 1,
                'title' => 'Getting Started with XML-RPC',
                'content' => 'XML-RPC is a great way to enable communication between systems...',
                'author' => 'John Doe',
                'created_at' => '2024-01-15',
                'status' => 'published',
            ],
            2 => [
                'id' => 2,
                'title' => 'Advanced XML-RPC Techniques',
                'content' => 'Learn how to build robust XML-RPC services...',
                'author' => 'Jane Smith',
                'created_at' => '2024-01-20',
                'status' => 'published',
            ],
        ];
        $this->post_id_counter = 3;
    }
    
    /**
     * Publish a new blog post
     * Parameters: array with title, content, author, status
     */
    public function blog_publish($params) {
        if (empty($params) || !is_array($params[0])) {
            return ['faultCode' => 1, 'faultString' => 'Post data is required'];
        }
        
        $post_data = $params[0];
        
        // Validate required fields
        $required_fields = ['title', 'content', 'author'];
        foreach ($required_fields as $field) {
            if (empty($post_data[$field])) {
                return ['faultCode' => 2, 'faultString' => "Field '$field' is required"];
            }
        }
        
        // Create new post
        $new_post = [
            'id' => $this->post_id_counter++,
            'title' => htmlspecialchars($post_data['title']),
            'content' => htmlspecialchars($post_data['content']),
            'author' => htmlspecialchars($post_data['author']),
            'created_at' => date('Y-m-d H:i:s'),
            'status' => $post_data['status'] ?? 'draft',
        ];
        
        $this->posts[$new_post['id']] = $new_post;
        
        return [
            'success' => true,
            'post_id' => $new_post['id'],
            'message' => 'Post published successfully',
        ];
    }
    
    /**
     * Get a specific blog post
     * Parameters: int (post_id)
     */
    public function blog_getPost($params) {
        if (empty($params)) {
            return ['faultCode' => 3, 'faultString' => 'Post ID is required'];
        }
        
        $post_id = (int)$params[0];
        
        if (!isset($this->posts[$post_id])) {
            return ['faultCode' => 4, 'faultString' => "Post with ID $post_id not found"];
        }
        
        return $this->posts[$post_id];
    }
    
    /**
     * Get all blog posts
     * Optional parameters: string (status) to filter by status
     */
    public function blog_getPosts($params) {
        $status = isset($params[0]) ? $params[0] : null;
        
        $posts = [];
        foreach ($this->posts as $post) {
            if ($status === null || $post['status'] === $status) {
                // Return summary (without full content)
                $posts[] = [
                    'id' => $post['id'],
                    'title' => $post['title'],
                    'author' => $post['author'],
                    'created_at' => $post['created_at'],
                    'status' => $post['status'],
                ];
            }
        }
        
        return $posts;
    }
    
    /**
     * Update an existing post
     * Parameters: int (post_id), array (post_data)
     */
    public function blog_updatePost($params) {
        if (count($params) < 2) {
            return ['faultCode' => 5, 'faultString' => 'Post ID and data are required'];
        }
        
        $post_id = (int)$params[0];
        $update_data = $params[1];
        
        if (!isset($this->posts[$post_id])) {
            return ['faultCode' => 4, 'faultString' => "Post with ID $post_id not found"];
        }
        
        // Update fields
        $post = &$this->posts[$post_id];
        if (isset($update_data['title'])) {
            $post['title'] = htmlspecialchars($update_data['title']);
        }
        if (isset($update_data['content'])) {
            $post['content'] = htmlspecialchars($update_data['content']);
        }
        if (isset($update_data['status'])) {
            $post['status'] = $update_data['status'];
        }
        
        return [
            'success' => true,
            'message' => 'Post updated successfully',
        ];
    }
    
    /**
     * Delete a blog post
     * Parameters: int (post_id)
     */
    public function blog_deletePost($params) {
        if (empty($params)) {
            return ['faultCode' => 3, 'faultString' => 'Post ID is required'];
        }
        
        $post_id = (int)$params[0];
        
        if (!isset($this->posts[$post_id])) {
            return ['faultCode' => 4, 'faultString' => "Post with ID $post_id not found"];
        }
        
        unset($this->posts[$post_id]);
        
        return [
            'success' => true,
            'message' => 'Post deleted successfully',
        ];
    }
    
    /**
     * Get blog statistics
     */
    public function blog_getStats($params) {
        $total_posts = count($this->posts);
        $published_count = 0;
        $draft_count = 0;
        
        foreach ($this->posts as $post) {
            if ($post['status'] === 'published') {
                $published_count++;
            } else {
                $draft_count++;
            }
        }
        
        return [
            'total_posts' => $total_posts,
            'published' => $published_count,
            'drafts' => $draft_count,
            'last_updated' => date('Y-m-d H:i:s'),
        ];
    }
    
    /**
     * Handle incoming XML-RPC request
     */
    public function handle_request($raw_request) {
        $params = xmlrpc_decode($raw_request);
        
        if (preg_match('/<methodName>(.*?)<\/methodName>/', $raw_request, $matches)) {
            $method_name = $matches[1];
            $php_method = str_replace('.', '_', $method_name);
            
            if (!method_exists($this, $php_method)) {
                $response = [
                    'faultCode' => 0,
                    'faultString' => 'Method not found: ' . $method_name,
                ];
            } else {
                try {
                    $response = call_user_func([$this, $php_method], $params ?? []);
                } catch (Exception $e) {
                    $response = [
                        'faultCode' => 500,
                        'faultString' => $e->getMessage(),
                    ];
                }
            }
            
            header('Content-Type: text/xml');
            echo xmlrpc_encode_request(null, $response, ['output_type' => 'xml']);
        }
    }
}

// Handle POST requests to the server
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $server = new BlogXMLRPCServer();
    $raw_request = file_get_contents('php://input');
    $server->handle_request($raw_request);
    exit;
}

// Display server information for GET requests
?>
<!DOCTYPE html>
<html>
<head>
    <title>Blog Server - XML-RPC</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f4f4f4; }
        .container { background: white; padding: 30px; border-radius: 8px; max-width: 900px; margin: 0 auto; }
        h1 { color: #333; border-bottom: 3px solid #007bff; padding-bottom: 10px; }
        h2 { color: #0056b3; margin-top: 30px; }
        .method { background: #e7f3ff; padding: 15px; margin: 10px 0; border-left: 4px solid #0088cc; border-radius: 4px; }
        .method h3 { margin-top: 0; color: #0056b3; }
        code { background: #f0f0f0; padding: 2px 6px; border-radius: 3px; font-family: monospace; }
        pre { background: #f0f0f0; padding: 10px; border-radius: 4px; overflow-x: auto; }
        .info { background: #fff3cd; padding: 15px; border-left: 4px solid #ffc107; margin: 20px 0; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>📝 Blog Server - XML-RPC API</h1>
        <p>This is a blog publishing system using XML-RPC. You can publish, retrieve, update, and delete blog posts.</p>
        
        <div class="info">
            <strong>Server URL:</strong> <code>http://localhost/php-xml-rpc/blog_example.php</code>
        </div>
        
        <h2>Available Methods</h2>
        
        <div class="method">
            <h3>blog.publish</h3>
            <p>Publish a new blog post</p>
            <p><strong>Parameters:</strong> struct with fields: title, content, author, status (optional, default: 'draft')</p>
            <p><strong>Returns:</strong> struct with success flag and post_id</p>
            <pre>
{
    'title': 'My First Post',
    'content': 'This is the content',
    'author': 'John Doe',
    'status': 'published'
}
            </pre>
        </div>
        
        <div class="method">
            <h3>blog.getPost</h3>
            <p>Get a specific blog post</p>
            <p><strong>Parameters:</strong> int (post_id)</p>
            <p><strong>Returns:</strong> struct with post details</p>
        </div>
        
        <div class="method">
            <h3>blog.getPosts</h3>
            <p>Get all blog posts (optionally filtered by status)</p>
            <p><strong>Parameters:</strong> string (status) - optional ('published' or 'draft')</p>
            <p><strong>Returns:</strong> array of post summaries</p>
        </div>
        
        <div class="method">
            <h3>blog.updatePost</h3>
            <p>Update an existing blog post</p>
            <p><strong>Parameters:</strong> int (post_id), struct (update_data)</p>
            <p><strong>Returns:</strong> struct with success flag</p>
        </div>
        
        <div class="method">
            <h3>blog.deletePost</h3>
            <p>Delete a blog post</p>
            <p><strong>Parameters:</strong> int (post_id)</p>
            <p><strong>Returns:</strong> struct with success flag</p>
        </div>
        
        <div class="method">
            <h3>blog.getStats</h3>
            <p>Get blog statistics</p>
            <p><strong>Parameters:</strong> (none)</p>
            <p><strong>Returns:</strong> struct with statistics</p>
        </div>
        
        <h2>Testing with cURL</h2>
        
        <h3>Publish a post:</h3>
        <pre>
curl -X POST http://localhost/php-xml-rpc/blog_example.php \
  -H "Content-Type: application/xml" \
  -d "&lt;?xml version='1.0'?&gt;&lt;methodCall&gt;&lt;methodName&gt;blog.publish&lt;/methodName&gt;&lt;params&gt;&lt;param&gt;&lt;value&gt;&lt;struct&gt;&lt;member&gt;&lt;name&gt;title&lt;/name&gt;&lt;value&gt;&lt;string&gt;My New Post&lt;/string&gt;&lt;/value&gt;&lt;/member&gt;&lt;member&gt;&lt;name&gt;content&lt;/name&gt;&lt;value&gt;&lt;string&gt;Great content here&lt;/string&gt;&lt;/value&gt;&lt;/member&gt;&lt;member&gt;&lt;name&gt;author&lt;/name&gt;&lt;value&gt;&lt;string&gt;Alice&lt;/string&gt;&lt;/value&gt;&lt;/member&gt;&lt;member&gt;&lt;name&gt;status&lt;/name&gt;&lt;value&gt;&lt;string&gt;published&lt;/string&gt;&lt;/value&gt;&lt;/member&gt;&lt;/struct&gt;&lt;/value&gt;&lt;/param&gt;&lt;/params&gt;&lt;/methodCall&gt;"
        </pre>
        
        <h3>Get all posts:</h3>
        <pre>
curl -X POST http://localhost/php-xml-rpc/blog_example.php \
  -H "Content-Type: application/xml" \
  -d "&lt;?xml version='1.0'?&gt;&lt;methodCall&gt;&lt;methodName&gt;blog.getPosts&lt;/methodName&gt;&lt;params&gt;&lt;/params&gt;&lt;/methodCall&gt;"
        </pre>
        
        <h3>Get blog stats:</h3>
        <pre>
curl -X POST http://localhost/php-xml-rpc/blog_example.php \
  -H "Content-Type: application/xml" \
  -d "&lt;?xml version='1.0'?&gt;&lt;methodCall&gt;&lt;methodName&gt;blog.getStats&lt;/methodName&gt;&lt;params&gt;&lt;/params&gt;&lt;/methodCall&gt;"
        </pre>
    </div>
</body>
</html>
