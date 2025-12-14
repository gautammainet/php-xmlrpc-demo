# XML-RPC in PHP - Complete Tutorial

## What is XML-RPC?

XML-RPC is a remote procedure call (RPC) protocol that uses XML to encode its calls and HTTP as a transport mechanism. It allows you to call functions/methods on remote servers as if they were local, making it easy to build distributed systems.

### Key Concepts:
- **Protocol**: Uses HTTP for transport
- **Encoding**: Uses XML for data serialization
- **Purpose**: Enables procedure calls across networks
- **Simplicity**: Simpler than SOAP, more standardized than JSON-RPC

## Supported Data Types

- **int** - 32-bit integer
- **boolean** - true/false
- **double** - floating-point number
- **string** - text data
- **dateTime.iso8601** - ISO 8601 formatted date
- **base64** - base64-encoded binary data
- **array** - ordered collection of values
- **struct** - named collection of values (like associative arrays)

## XML-RPC Request/Response Format

### XML-RPC Method Call:
```xml
<?xml version="1.0"?>
<methodCall>
  <methodName>examples.getStateName</methodName>
  <params>
    <param><value><i4>41</i4></value></param>
  </params>
</methodCall>
```

### XML-RPC Response:
```xml
<?xml version="1.0"?>
<methodResponse>
  <params>
    <param><value><string>South Dakota</string></value></param>
  </params>
</methodResponse>
```

## Setting Up XML-RPC in PHP

PHP has built-in XML-RPC functions. Check if the xml-rpc extension is installed:

```php
<?php
echo extension_loaded('xmlrpc') ? 'XML-RPC is available' : 'XML-RPC is not available';
?>
```

## Usage Patterns

### 1. Server-Side (RPC Server)
Create a server that exposes methods for remote calls.

### 2. Client-Side (RPC Client)
Make remote procedure calls to an XML-RPC server.

## Files in This Tutorial

1. **server.php** - XML-RPC server that exposes methods
2. **client.php** - XML-RPC client that calls remote methods
3. **advanced_server.php** - Advanced server with complex data types
4. **advanced_client.php** - Advanced client demonstrating all features

## Running the Tutorial

1. Place all files in your XAMPP htdocs directory
2. Start Apache in XAMPP Control Panel
3. In one terminal/browser, run the server
4. In another, run the client to see the RPC calls in action

## Security Considerations

- Always validate input on the server side
- Use HTTPS for production environments
- Implement authentication/authorization
- Sanitize all user inputs
- Use firewall rules to restrict access
- Consider XML bomb attacks with XML parsing

## Complete XML-RPC Tutorial Contents
- Files Created:
- README.md - Overview of XML-RPC concepts, setup instructions, and security considerations

guide.html - Interactive web-based guide covering:

Introduction to XML-RPC
Data types and formats
Request/response structure
PHP functions reference
Server & client implementation
Error handling and fault codes
Security best practices
Real-world applications
server.php - Basic XML-RPC Server with:

Math operations (add numbers, check prime)
User greeting service
User information retrieval
Web interface showing available methods
client.php - Basic Client demonstrating:

Making RPC calls
Handling responses
Parsing different data types
Run via: php client.php
advanced_server.php - Advanced Server with:

Complex data types (arrays, structs)
System introspection methods
Error handling with fault codes
Multiple operations
advanced_client.php - Advanced Client showing:

All data types
Error handling
Formatted output display
Run via: php advanced_client.php
blog_example.php - Real-world Blog Publishing System:

Publish, retrieve, update, delete posts
Filter by status
Get statistics
Complete CRUD operations
blog_client.php - Blog Client demonstrating:

Publishing blog posts
Retrieving and filtering posts
Updating posts
Error scenarios
Run via: php blog_client.php
🚀 Quick Start
View the web guide:

Open http://localhost/php-xml-rpc/guide.html in your browser
Test basic examples:

Server: http://localhost/php-xml-rpc/server.php
Client: Run php client.php from command line
Try the blog example:

Server: http://localhost/php-xml-rpc/blog_example.php
Client: Run php blog_client.php
All files include detailed comments, error handling, and practical examples ready to run!

