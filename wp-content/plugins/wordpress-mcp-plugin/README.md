# Claude WordPress MCP Bridge Plugin

A comprehensive WordPress plugin that provides direct programmatic access to WordPress, Elementor, and WooCommerce functionality through a Model Context Protocol (MCP) bridge. This plugin enables Claude to create, modify, and manage WordPress websites with full administrative control.

## 🚀 Features

### WordPress Core Integration
- Complete site information access
- Page and post creation/editing/deletion
- Media management and uploads
- Plugin activation and management
- Theme switching and customization
- User management and permissions

### Elementor Integration
- Browse and import Elementor templates
- Access Elementor library templates
- Real-time page editing with Elementor
- Widget management and customization
- Template creation and modification

### WooCommerce Integration
- Product creation, editing, and management
- Category and inventory management
- Order processing and tracking
- Payment gateway integration
- Bulk product operations

### Security Features
- API key authentication
- Rate limiting protection
- Request origin validation
- Comprehensive audit logging
- IP blocking capabilities
- Encrypted data storage

## 📦 Installation

1. **Upload Plugin Files**
   ```bash
   # Copy the plugin to your WordPress plugins directory
   cp -r wordpress-mcp-plugin /path/to/wordpress/wp-content/plugins/claude-wp-mcp
   ```

2. **Activate the Plugin**
   - Go to WordPress Admin → Plugins
   - Find "Claude WordPress MCP Bridge"
   - Click "Activate"

3. **Configure API Access**
   - Go to Settings → Claude MCP Bridge
   - Generate a new API key
   - Configure allowed origins (e.g., localhost, your development domain)
   - Test the connection

## ⚙️ Configuration

### Initial Setup

1. **Generate API Key**
   ```php
   // The plugin automatically generates secure API keys
   // Access via Settings → Claude MCP Bridge → Generate API Key
   ```

2. **Set Allowed Origins**
   ```php
   $allowed_origins = array(
       'localhost',
       '127.0.0.1',
       'your-development-domain.com'
   );
   update_option('claude_wp_mcp_allowed_origins', $allowed_origins);
   ```

3. **Configure Security Settings**
   - Rate limiting: 100 requests per minute (default)
   - Log retention: 30 days (configurable)
   - IP blocking: Automatic for suspicious activity

### Environment Variables

Create a `.env` file in your plugin directory (optional):

```bash
# Security settings
CLAUDE_MCP_DEBUG=false
CLAUDE_MCP_LOG_LEVEL=info
CLAUDE_MCP_RATE_LIMIT=100

# Integration settings
ELEMENTOR_API_ENABLED=true
WOOCOMMERCE_API_ENABLED=true
```

## 🔌 API Endpoints

All endpoints are available at: `https://your-site.com/wp-json/claude-wp-mcp/v1/`

### Authentication

Include the API key in request headers:
```http
X-Claude-API-Key: your_generated_api_key
```

### WordPress Core Endpoints

#### Site Information
```http
GET /site-info
```

#### Pages Management
```http
GET /pages                    # List all pages
POST /pages                   # Create new page
PUT /pages/{id}              # Update page
DELETE /pages/{id}           # Delete page
```

#### Posts Management
```http
GET /posts                    # List all posts
POST /posts                   # Create new post
PUT /posts/{id}              # Update post
DELETE /posts/{id}           # Delete post
```

#### Media Management
```http
GET /media                    # List media files
POST /media/upload           # Upload new media
DELETE /media/{id}           # Delete media file
```

### Elementor Endpoints

#### Templates
```http
GET /elementor/templates                    # Get local templates
GET /elementor/library-templates           # Get library templates
POST /elementor/import-template            # Import template
PUT /elementor/page/{id}/elementor-data    # Update page Elementor data
```

#### Widgets
```http
GET /elementor/widgets                     # Get available widgets
POST /elementor/convert-page/{id}          # Convert page to Elementor
```

### WooCommerce Endpoints

#### Products
```http
GET /woocommerce/products                  # List products
POST /woocommerce/products                 # Create product
PUT /woocommerce/products/{id}             # Update product
DELETE /woocommerce/products/{id}          # Delete product
```

#### Categories
```http
GET /woocommerce/categories                # List categories
POST /woocommerce/categories               # Create category
```

#### Orders
```http
GET /woocommerce/orders                    # List orders
GET /woocommerce/orders/{id}               # Get order details
```

## 💻 Usage Examples

### Create a New Page with Elementor

```javascript
// Create page
const pageResponse = await fetch('/wp-json/claude-wp-mcp/v1/pages', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'X-Claude-API-Key': 'your_api_key'
    },
    body: JSON.stringify({
        title: 'New Landing Page',
        status: 'publish'
    })
});

const page = await pageResponse.json();

// Import Elementor template
const templateResponse = await fetch('/wp-json/claude-wp-mcp/v1/elementor/import-template', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'X-Claude-API-Key': 'your_api_key'
    },
    body: JSON.stringify({
        template_id: '12345',
        target_page_id: page.post.id
    })
});
```

### Create WooCommerce Product

```javascript
const productResponse = await fetch('/wp-json/claude-wp-mcp/v1/woocommerce/products', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'X-Claude-API-Key': 'your_api_key'
    },
    body: JSON.stringify({
        name: 'Wireless Earbuds Pro',
        description: 'High-quality wireless earbuds with noise cancellation',
        regular_price: '99.99',
        categories: ['Electronics', 'Audio'],
        manage_stock: true,
        stock_quantity: 50,
        images: [
            {
                url: 'https://example.com/earbuds-image.jpg',
                featured: true
            }
        ]
    })
});
```

### Upload and Set Featured Image

```javascript
const formData = new FormData();
formData.append('file', imageFile);
formData.append('post_id', pageId);

const uploadResponse = await fetch('/wp-json/claude-wp-mcp/v1/media/upload', {
    method: 'POST',
    headers: {
        'X-Claude-API-Key': 'your_api_key'
    },
    body: formData
});
```

## 🔧 Advanced Features

### Real-time Preview Updates

The plugin supports real-time preview updates for development:

```javascript
// Enable preview mode
document.body.classList.add('claude-mcp-preview');

// Listen for updates
document.addEventListener('claude_mcp_content_updated', function(event) {
    console.log('Content updated:', event.detail);
});
```

### Bulk Operations

```javascript
// Bulk update posts
const bulkResponse = await fetch('/wp-json/claude-wp-mcp/v1/posts/bulk-update', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'X-Claude-API-Key': 'your_api_key'
    },
    body: JSON.stringify({
        post_ids: [1, 2, 3, 4, 5],
        update_data: {
            status: 'publish',
            categories: ['Tech News']
        }
    })
});
```

### Security Monitoring

```javascript
// Get security logs
const logsResponse = await fetch('/wp-json/claude-wp-mcp/v1/security/logs', {
    method: 'GET',
    headers: {
        'X-Claude-API-Key': 'your_api_key'
    }
});

// Block suspicious IP
const blockResponse = await fetch('/wp-json/claude-wp-mcp/v1/security/block-ip', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'X-Claude-API-Key': 'your_api_key'
    },
    body: JSON.stringify({
        ip_address: '192.168.1.100',
        reason: 'Suspicious activity detected',
        duration: 3600 // 1 hour
    })
});
```

## 🛡️ Security Considerations

### API Key Management
- API keys are generated using cryptographically secure random functions
- Keys are stored in encrypted format in the WordPress options table
- Regular rotation is recommended

### Rate Limiting
- Default: 100 requests per minute per IP address
- Configurable in plugin settings
- Automatic IP blocking for excessive requests

### Request Validation
- All requests are validated for origin and authentication
- CSRF protection through nonces
- Input sanitization and validation

### Logging and Monitoring
- All API requests are logged with timestamps and IP addresses
- Failed authentication attempts are tracked
- Suspicious activity triggers automatic responses

## 🧪 Testing

### Unit Tests

Run the plugin test suite:

```bash
# Install testing dependencies
composer install --dev

# Run PHP unit tests
vendor/bin/phpunit tests/

# Run JavaScript tests
npm install
npm test
```

### API Testing

Test API endpoints using curl:

```bash
# Test site info endpoint
curl -H "X-Claude-API-Key: your_api_key" \
     http://localhost/wp-json/claude-wp-mcp/v1/site-info

# Test Elementor templates
curl -H "X-Claude-API-Key: your_api_key" \
     http://localhost/wp-json/claude-wp-mcp/v1/elementor/templates

# Test WooCommerce products
curl -H "X-Claude-API-Key: your_api_key" \
     http://localhost/wp-json/claude-wp-mcp/v1/woocommerce/products
```

### Integration Testing

```bash
# Test with your existing WordPress site
cd /path/to/your/wordpress/site

# Check if containers are running
docker-compose ps

# Test API connectivity
curl -H "X-Claude-API-Key: $(wp option get claude_wp_mcp_api_key --allow-root)" \
     http://localhost:8080/wp-json/claude-wp-mcp/v1/site-info
```

## 📊 Performance Optimization

### Caching
- API responses are cached for improved performance
- Elementor template data is cached to reduce load times
- WooCommerce product data uses transient caching

### Database Optimization
- Efficient query structures for large datasets
- Indexed columns for frequently accessed data
- Automatic cleanup of old log entries

### Resource Management
- Lazy loading of plugin components
- Conditional loading based on active integrations
- Memory usage optimization for large operations

## 🚨 Troubleshooting

### Common Issues

**Plugin Activation Fails**
```bash
# Check file permissions
chmod -R 755 wp-content/plugins/claude-wp-mcp/

# Check PHP error log
tail -f wp-content/debug.log
```

**API Key Not Working**
```bash
# Regenerate API key through WordPress admin
# Or via WP-CLI
wp option update claude_wp_mcp_api_key $(openssl rand -base64 32) --allow-root
```

**Elementor Integration Not Working**
- Ensure Elementor is activated and updated
- Check if Elementor Pro is required for certain templates
- Verify Elementor database tables exist

**WooCommerce Integration Failing**
- Confirm WooCommerce is activated
- Check WooCommerce API settings
- Verify product table structure

### Debug Mode

Enable debug mode in `wp-config.php`:

```php
define('CLAUDE_WP_MCP_DEBUG', true);
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
```

### Log Analysis

Check plugin logs:

```bash
# WordPress debug log
tail -f wp-content/debug.log | grep "Claude MCP"

# Plugin-specific logs (if configured)
tail -f wp-content/uploads/claude-mcp-logs/debug.log
```

## 🔄 Updates and Maintenance

### Automatic Updates
- Plugin includes auto-update functionality
- Security patches are applied automatically
- Major version updates require manual approval

### Manual Updates
```bash
# Backup current installation
cp -r wp-content/plugins/claude-wp-mcp wp-content/plugins/claude-wp-mcp-backup

# Download and install update
# Follow installation instructions above
```

### Database Maintenance
```sql
-- Clean up old logs (run monthly)
DELETE FROM wp_claude_mcp_logs WHERE timestamp < DATE_SUB(NOW(), INTERVAL 30 DAY);

-- Optimize tables
OPTIMIZE TABLE wp_claude_mcp_logs;
```

## 📈 Monitoring and Analytics

### Performance Metrics
- API response times
- Request success/failure rates
- Resource usage statistics

### Usage Analytics
- Most frequently used endpoints
- Popular Elementor templates
- WooCommerce integration usage

### Security Metrics
- Authentication failure rates
- Blocked IP addresses
- Suspicious activity patterns

## 🤝 Contributing

We welcome contributions to improve the plugin:

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests for new functionality
5. Submit a pull request

## 📄 License

This plugin is licensed under the GPL v2 or later.

## 🆘 Support

For support and questions:

- Documentation: [Link to docs]
- Issues: [GitHub issues link]
- Community: [Forum/Discord link]

---

**Version:** 1.0.0  
**Tested up to:** WordPress 6.4  
**Requires PHP:** 7.4+  
**License:** GPL v2+

*Built for seamless WordPress automation and Claude integration.*